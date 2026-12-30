<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\RentalFine;
use App\Models\SpotBooking;
use App\Models\User;
use App\Services\CampOperationsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(protected CampOperationsService $operations) {}

    public function index(Request $request): View
    {
        $activeTab = $request->input('tab', 'orders');
        $statusFilter = $request->input('status', 'all');
        $search = $request->input('q');

        $orders = $this->operations->getUnifiedOrders($search, $statusFilter);

        $finesQuery = Schema::hasTable('rental_fines') ? RentalFine::latest() : null;
        if ($finesQuery && $search) {
            $needle = trim($search);
            $finesQuery->where(function ($q) use ($needle) {
                $q->where('fine_code', 'like', "%{$needle}%")
                    ->orWhere('order_code', 'like', "%{$needle}%")
                    ->orWhere('customer_name', 'like', "%{$needle}%")
                    ->orWhere('reason', 'like', "%{$needle}%");
            });
        }
        $fines = $finesQuery ? $finesQuery->get() : collect();

        $customersQuery = User::where('role', 'user')->withCount('bookings')->latest();
        if ($search) {
            $needle = trim($search);
            $customersQuery->where(function ($q) use ($needle) {
                $q->where('name', 'like', "%{$needle}%")
                    ->orWhere('email', 'like', "%{$needle}%")
                    ->orWhere('phone', 'like', "%{$needle}%");
            });
        }
        $customers = $customersQuery->get();

        return view('admin.orders.index', compact(
            'activeTab',
            'statusFilter',
            'search',
            'orders',
            'fines',
            'customers'
        ));
    }

    public function verifyPayment(string $type, int $id): RedirectResponse
    {
        $code = '';

        if ($type === 'rental') {
            $rental = EquipmentRental::findOrFail($id);
            $rental->update(['status' => 'Checked In']);
            $code = $rental->rental_code;

            if (Schema::hasTable('equipments')) {
                foreach ($rental->items ?? [] as $item) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $eq = Equipment::where('slug', $item['id'] ?? '')->first();
                    if ($eq) {
                        $eq->increment('rented_stock', min($qty, $eq->ready_stock));
                    }
                }
            }
        } elseif ($type === 'spot') {
            $spotBooking = SpotBooking::findOrFail($id);
            $spotBooking->update(['status' => 'Checked In']);
            $code = $spotBooking->booking_code;

            if (Schema::hasTable('camping_spots')) {
                CampingSpot::where('code', $spotBooking->spot_code)->update([
                    'status' => 'occupied',
                    'current_guest_name' => $spotBooking->customer_name,
                ]);
            }
        } elseif ($type === 'booking') {
            $booking = Booking::with('payment')->findOrFail($id);
            $booking->update([
                'booking_status' => 'Checked In',
                'check_in_at' => $booking->check_in_at ?? now(),
            ]);
            if ($booking->payment) {
                $booking->payment->update([
                    'payment_status' => 'Paid',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                ]);
            }
            $code = $booking->booking_code;
        } else {
            abort(404);
        }

        ActivityLog::log('Verifikasi Pembayaran', "Admin memverifikasi pembayaran dan mengaktifkan transaksi {$code}.");

        return back()->with('success', "Pembayaran untuk {$code} berhasil diverifikasi dan berstatus Check-In.");
    }

    public function processReturn(Request $request, string $type, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'late_option' => ['required', 'in:0,1,2,3,4+'],
            'condition_option' => ['required', 'in:good,dirty,minor_damage,major_damage,lost'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $fineCalc = $this->operations->calculateInspectionFine(
            $validated['late_option'],
            $validated['condition_option']
        );

        $orderCode = '';
        $customerName = '';
        $whatsapp = null;
        $itemSummary = '';

        if ($type === 'rental') {
            $rental = EquipmentRental::findOrFail($id);
            $rental->update(['status' => 'Completed']);
            $orderCode = $rental->rental_code;
            $customerName = $rental->customer_name;
            $whatsapp = $rental->whatsapp_number;
            $itemSummary = collect($rental->items ?? [])
                ->map(fn ($i) => ($i['qty'] ?? 1).'x '.($i['name'] ?? 'Alat'))
                ->implode(', ');

            if (Schema::hasTable('equipments')) {
                $isDamaged = in_array($validated['condition_option'], ['minor_damage', 'major_damage', 'lost'], true);
                foreach ($rental->items ?? [] as $item) {
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $eq = Equipment::where('slug', $item['id'] ?? '')->first();
                    if ($eq) {
                        $dec = min($qty, $eq->rented_stock);
                        if ($dec > 0) {
                            $eq->decrement('rented_stock', $dec);
                        }
                        if ($isDamaged) {
                            $eq->increment('damaged_stock', 1);
                            $eq->update([
                                'damage_notes' => trim(($validated['notes'] ?? '') !== '' ? $validated['notes'] : $fineCalc['condition_label']),
                            ]);
                        }
                    }
                }
            }
        } elseif ($type === 'spot') {
            $spotBooking = SpotBooking::findOrFail($id);
            $spotBooking->update(['status' => 'Checked Out']);
            $orderCode = $spotBooking->booking_code;
            $customerName = $spotBooking->customer_name;
            $whatsapp = $spotBooking->whatsapp_number;
            $itemSummary = "Kavling {$spotBooking->spot_code} (Area {$spotBooking->area_code})";

            if (Schema::hasTable('camping_spots')) {
                CampingSpot::where('code', $spotBooking->spot_code)->update([
                    'status' => 'available',
                    'current_guest_name' => null,
                ]);
            }
        } elseif ($type === 'booking') {
            $booking = Booking::with(['user', 'accommodation'])->findOrFail($id);
            $booking->update([
                'booking_status' => 'Checked Out',
                'check_out_at' => now(),
            ]);
            $orderCode = $booking->booking_code;
            $customerName = $booking->user?->name ?? 'Tamu';
            $whatsapp = $booking->user?->phone;
            $itemSummary = $booking->accommodation?->name ?? 'Unit Glamping';
        } else {
            abort(404);
        }

        if ($fineCalc['total_fine'] > 0 && Schema::hasTable('rental_fines')) {
            $reasons = [];
            if ($fineCalc['late_days'] > 0) {
                $reasons[] = "Keterlambatan {$fineCalc['late_days']} Hari";
            }
            if ($fineCalc['damage_fee'] > 0) {
                $reasons[] = $fineCalc['condition_label'];
            }

            RentalFine::create([
                'fine_code' => 'FN-'.strtoupper(Str::random(5)),
                'order_type' => $type,
                'order_id' => $id,
                'order_code' => $orderCode,
                'customer_name' => $customerName,
                'whatsapp_number' => $whatsapp,
                'item_summary' => $itemSummary !== '' ? $itemSummary : $orderCode,
                'late_days' => $fineCalc['late_days'],
                'late_fee' => $fineCalc['late_fee'],
                'condition_status' => $fineCalc['condition_label'],
                'damage_fee' => $fineCalc['damage_fee'],
                'total_fine' => $fineCalc['total_fine'],
                'reason' => implode(' & ', $reasons),
                'notes' => $validated['notes'] ?? null,
                'status' => 'unpaid',
                'inspected_by' => Auth::id(),
            ]);
        }

        $fineMessage = $fineCalc['total_fine'] > 0
            ? ' dengan total denda Rp '.number_format($fineCalc['total_fine'], 0, ',', '.')
            : ' tanpa denda';

        ActivityLog::log(
            'Inspeksi Pengembalian Barang',
            "Admin menyelesaikan inspeksi pengembalian {$orderCode} ({$customerName}){$fineMessage}."
        );

        return back()->with('success', "Pengembalian {$orderCode} berhasil dikonfirmasi{$fineMessage}.");
    }

    public function settleFine(int $id): RedirectResponse
    {
        $fine = RentalFine::findOrFail($id);
        $fine->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        ActivityLog::log(
            'Pelunasan Denda',
            "Admin menandai denda {$fine->fine_code} ({$fine->customer_name}) sebesar Rp ".number_format((float) $fine->total_fine, 0, ',', '.').' sebagai Lunas.'
        );

        return back()->with('success', "Denda {$fine->fine_code} ({$fine->customer_name}) berhasil ditandai Lunas.");
    }

    public function cancel(string $type, int $id): RedirectResponse
    {
        $cancellable = ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Confirmed'];
        $code = '';

        if ($type === 'rental') {
            $rental = EquipmentRental::findOrFail($id);
            if (! in_array($rental->status, $cancellable, true)) {
                return back()->with('error', "Pesanan {$rental->rental_code} berstatus {$rental->status} dan tidak dapat dibatalkan.");
            }
            $rental->update(['status' => 'Cancelled']);
            if (! empty($rental->midtrans_order_id) && Schema::hasTable('spot_bookings')) {
                SpotBooking::where('midtrans_order_id', $rental->midtrans_order_id)
                    ->whereIn('status', $cancellable)
                    ->update(['status' => 'Cancelled']);
            }
            $code = $rental->rental_code;
        } elseif ($type === 'spot') {
            $spotBooking = SpotBooking::findOrFail($id);
            if (! in_array($spotBooking->status, $cancellable, true)) {
                return back()->with('error', "Reservasi {$spotBooking->booking_code} berstatus {$spotBooking->status} dan tidak dapat dibatalkan.");
            }
            $spotBooking->update(['status' => 'Cancelled']);
            if (! empty($spotBooking->midtrans_order_id) && Schema::hasTable('equipment_rentals')) {
                EquipmentRental::where('midtrans_order_id', $spotBooking->midtrans_order_id)
                    ->whereIn('status', $cancellable)
                    ->update(['status' => 'Cancelled']);
            }
            $code = $spotBooking->booking_code;
        } elseif ($type === 'booking') {
            $booking = Booking::with('payment')->findOrFail($id);
            if (! in_array($booking->booking_status, $cancellable, true)) {
                return back()->with('error', "Booking {$booking->booking_code} berstatus {$booking->booking_status} dan tidak dapat dibatalkan.");
            }
            $booking->update(['booking_status' => 'Cancelled']);
            if ($booking->payment) {
                $booking->payment->update(['payment_status' => 'Rejected']);
            }
            $code = $booking->booking_code;
        } else {
            abort(404);
        }

        ActivityLog::log('Pembatalan Pesanan Admin', "Admin membatalkan pesanan {$code}.");

        return back()->with('success', "Pesanan {$code} berhasil dibatalkan.");
    }
}
