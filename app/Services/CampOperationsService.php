<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\RentalFine;
use App\Models\SpotBooking;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class CampOperationsService
{
    /**
     * Collect normalized transactions across EquipmentRental, SpotBooking, and Booking.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getUnifiedOrders(?string $search = null, ?string $statusFilter = null): Collection
    {
        $orders = collect();
        $midtrans = app(MidtransService::class);
        $hasSpotMidtransCols = Schema::hasTable('spot_bookings') && Schema::hasColumn('spot_bookings', 'midtrans_order_id');
        $hasRentalMidtransCols = Schema::hasTable('equipment_rentals') && Schema::hasColumn('equipment_rentals', 'midtrans_order_id');
        $cancellableStatuses = ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Confirmed'];

        if (Schema::hasTable('equipment_rentals')) {
            $rentals = EquipmentRental::with('user')->latest()->get();
            foreach ($rentals as $rental) {
                $itemsText = collect($rental->items ?? [])
                    ->map(fn ($item) => ($item['qty'] ?? 1).'x '.($item['name'] ?? 'Alat'))
                    ->implode(', ');

                $normalized = $this->normalizeOrderStatus($rental->status);
                $paymentMethodLabel = null;
                if ($hasRentalMidtransCols && ! empty($rental->payment_method)) {
                    $paymentMethodLabel = $midtrans->findPaymentMethod($rental->payment_method)['name']
                        ?? strtoupper(str_replace('_', ' ', (string) $rental->payment_method));
                }

                $orders->push([
                    'order_type' => 'rental',
                    'order_id' => $rental->id,
                    'code' => $rental->rental_code,
                    'customer_name' => $rental->customer_name,
                    'whatsapp_number' => $rental->whatsapp_number,
                    'category_label' => 'Sewa Alat',
                    'detail_summary' => $itemsText !== '' ? $itemsText : ('Zona '.$rental->zone_code),
                    'date_label' => $rental->pickup_date ? $rental->pickup_date->format('d M Y') : $rental->created_at->format('d M Y'),
                    'sort_at' => $rental->created_at?->timestamp ?? 0,
                    'date_raw' => $rental->created_at,
                    'total_amount' => (float) $rental->grand_total,
                    'raw_status' => $rental->status,
                    'normalized_status' => $normalized,
                    'payment_method_label' => $paymentMethodLabel,
                    'midtrans_order_id' => $hasRentalMidtransCols ? $rental->midtrans_order_id : null,
                    'midtrans_transaction_status' => $hasRentalMidtransCols ? $rental->midtrans_transaction_status : null,
                    'paid_at_label' => ($hasRentalMidtransCols && $rental->paid_at) ? $rental->paid_at->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB' : null,
                    'can_cancel' => in_array($rental->status, $cancellableStatuses, true),
                    'detail_url' => null,
                    'qr_verify_url' => null,
                ]);
            }
        }

        if (Schema::hasTable('spot_bookings')) {
            $spots = SpotBooking::with('user')->latest()->get();
            foreach ($spots as $spot) {
                $normalized = $this->normalizeOrderStatus($spot->status);
                $paymentMethodLabel = null;
                if ($hasSpotMidtransCols && ! empty($spot->payment_method)) {
                    $paymentMethodLabel = $midtrans->findPaymentMethod($spot->payment_method)['name']
                        ?? strtoupper(str_replace('_', ' ', (string) $spot->payment_method));
                }

                $orders->push([
                    'order_type' => 'spot',
                    'order_id' => $spot->id,
                    'code' => $spot->booking_code,
                    'customer_name' => $spot->customer_name,
                    'whatsapp_number' => $spot->whatsapp_number,
                    'category_label' => 'Glamping',
                    'detail_summary' => "Kavling {$spot->spot_code} (Area {$spot->area_code})",
                    'date_label' => $spot->check_in ? $spot->check_in->format('d M Y') : $spot->created_at->format('d M Y'),
                    'sort_at' => $spot->created_at?->timestamp ?? 0,
                    'date_raw' => $spot->created_at,
                    'total_amount' => (float) $spot->total_price,
                    'raw_status' => $spot->status,
                    'normalized_status' => $normalized,
                    'payment_method_label' => $paymentMethodLabel,
                    'midtrans_order_id' => $hasSpotMidtransCols ? $spot->midtrans_order_id : null,
                    'midtrans_transaction_status' => $hasSpotMidtransCols ? $spot->midtrans_transaction_status : null,
                    'paid_at_label' => ($hasSpotMidtransCols && $spot->paid_at) ? $spot->paid_at->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB' : null,
                    'can_cancel' => in_array($spot->status, $cancellableStatuses, true),
                    'detail_url' => route('booking.show', $spot->booking_code),
                    'qr_verify_url' => route('checkin.qr.verify', $spot->booking_code),
                ]);
            }
        }

        if (Schema::hasTable('bookings')) {
            $bookings = Booking::with(['user', 'accommodation', 'payment'])->latest()->get();
            foreach ($bookings as $booking) {
                $normalized = $this->normalizeOrderStatus($booking->booking_status, $booking->payment?->payment_status);

                $orders->push([
                    'order_type' => 'booking',
                    'order_id' => $booking->id,
                    'code' => $booking->booking_code,
                    'customer_name' => $booking->user?->name ?? 'Tamu',
                    'whatsapp_number' => $booking->user?->phone ?? '-',
                    'category_label' => 'Glamping',
                    'detail_summary' => $booking->accommodation?->name ?? 'Unit Glamping',
                    'date_label' => $booking->check_in ? $booking->check_in->format('d M Y') : $booking->created_at->format('d M Y'),
                    'sort_at' => $booking->created_at?->timestamp ?? 0,
                    'date_raw' => $booking->created_at,
                    'total_amount' => (float) $booking->total_price,
                    'raw_status' => $booking->booking_status,
                    'normalized_status' => $normalized,
                    'payment_method_label' => $booking->payment?->payment_method,
                    'midtrans_order_id' => null,
                    'midtrans_transaction_status' => $booking->payment?->payment_status,
                    'paid_at_label' => $booking->payment?->verified_at ? $booking->payment->verified_at->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB' : null,
                    'can_cancel' => in_array($booking->booking_status, $cancellableStatuses, true),
                    'detail_url' => route('booking.show', $booking->booking_code),
                    'qr_verify_url' => null,
                ]);
            }
        }

        $orders = $orders->sortByDesc('sort_at')->values();

        if ($statusFilter && $statusFilter !== 'all') {
            $orders = $orders->filter(fn (array $row) => $row['normalized_status'] === $statusFilter)->values();
        }

        if ($search !== null && trim($search) !== '') {
            $needle = mb_strtolower(trim($search));
            $orders = $orders->filter(function (array $row) use ($needle) {
                return str_contains(mb_strtolower($row['code']), $needle)
                    || str_contains(mb_strtolower($row['customer_name']), $needle)
                    || str_contains(mb_strtolower($row['detail_summary']), $needle)
                    || str_contains(mb_strtolower($row['whatsapp_number'] ?? ''), $needle)
                    || str_contains(mb_strtolower($row['midtrans_order_id'] ?? ''), $needle);
            })->values();
        }

        return $orders;
    }

    /**
     * Normalize heterogeneous booking/rental statuses into the 3 operational states.
     */
    public function normalizeOrderStatus(string $status, ?string $paymentStatus = null): string
    {
        if (in_array($status, ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi'], true)) {
            return 'waiting';
        }

        if ($status === 'Confirmed' && $paymentStatus === 'Waiting Verification') {
            return 'waiting';
        }

        if (in_array($status, ['Confirmed', 'Checked In', 'Sedang Disewa'], true)) {
            return 'active';
        }

        if (in_array($status, ['Checked Out', 'Completed', 'Selesai'], true)) {
            return 'completed';
        }

        if (in_array($status, ['Cancelled', 'Rejected'], true)) {
            return 'cancelled';
        }

        return 'waiting';
    }

    /**
     * Count orders waiting payment verification or active handling for the sidebar badge.
     */
    public function getPendingOrdersCount(): int
    {
        try {
            return $this->getUnifiedOrders()->where('normalized_status', 'waiting')->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Get camping spot occupancy grouped by area A..E.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAreaOccupancyStats(): array
    {
        if (! Schema::hasTable('camping_spots') || CampingSpot::count() === 0) {
            return [];
        }

        $barColors = [
            'A' => '#2d6a4f',
            'B' => '#f59e0b',
            'C' => '#10b981',
            'D' => '#eab308',
            'E' => '#ef4444',
        ];

        return CampingSpot::orderBy('area_code')
            ->orderBy('code')
            ->get()
            ->groupBy('area_code')
            ->map(function (Collection $spots, string $areaCode) use ($barColors) {
                $total = $spots->count();
                $occupied = $spots->where('status', 'occupied')->count();
                $available = $spots->where('status', 'available')->count();
                $maintenance = $spots->where('status', 'maintenance')->count();
                $pct = $total > 0 ? (int) round(($occupied / $total) * 100) : 0;

                return [
                    'area_code' => $areaCode,
                    'area_name' => $spots->first()->area_name ?? "Area Camping {$areaCode}",
                    'total' => $total,
                    'occupied' => $occupied,
                    'available' => $available,
                    'maintenance' => $maintenance,
                    'percentage' => $pct,
                    'color' => $barColors[$areaCode] ?? '#2d6a4f',
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Calculate fine fee from late selection and condition selection.
     *
     * @return array{late_days: int, late_fee: int, condition_label: string, damage_fee: int, total_fine: int}
     */
    public function calculateInspectionFine(string $lateOption, string $conditionOption): array
    {
        $lateMap = [
            '0' => ['days' => 0, 'fee' => 0],
            '1' => ['days' => 1, 'fee' => 50000],
            '2' => ['days' => 2, 'fee' => 100000],
            '3' => ['days' => 3, 'fee' => 150000],
            '4+' => ['days' => 4, 'fee' => 250000],
        ];

        $conditionMap = [
            'good' => ['label' => 'Lengkap & Bagus', 'fee' => 0],
            'dirty' => ['label' => 'Kotor Berat / Cuci Khusus', 'fee' => 35000],
            'minor_damage' => ['label' => 'Rusak Ringan / Komponen Kurang', 'fee' => 75000],
            'major_damage' => ['label' => 'Rusak Berat', 'fee' => 150000],
            'lost' => ['label' => 'Hilang / Tidak Dapat Dipakai', 'fee' => 300000],
        ];

        $late = $lateMap[$lateOption] ?? $lateMap['0'];
        $cond = $conditionMap[$conditionOption] ?? $conditionMap['good'];

        return [
            'late_days' => $late['days'],
            'late_fee' => $late['fee'],
            'condition_label' => $cond['label'],
            'damage_fee' => $cond['fee'],
            'total_fine' => $late['fee'] + $cond['fee'],
        ];
    }

    /**
     * Build combined financial audit log rows for Laporan Admin and CSV export.
     *
     * @return array{rows: Collection<int, array<string, mixed>>, summary: array<string, float>}
     */
    public function getFinancialReport(string $period = 'this_month', string $reportType = 'all', ?string $search = null): array
    {
        $now = Carbon::now();
        $startDate = match ($period) {
            '7_days' => $now->copy()->subDays(6)->startOfDay(),
            'last_month' => $now->copy()->subMonthNoOverflow()->startOfMonth(),
            'all_time' => null,
            default => $now->copy()->startOfMonth(),
        };
        $endDate = match ($period) {
            'last_month' => $now->copy()->subMonthNoOverflow()->endOfMonth(),
            'all_time' => null,
            default => $now->copy()->endOfDay(),
        };

        $rows = collect();

        $inRange = function (?Carbon $date) use ($startDate, $endDate): bool {
            if ($date === null) {
                return false;
            }
            if ($startDate && $date->lt($startDate)) {
                return false;
            }
            if ($endDate && $date->gt($endDate)) {
                return false;
            }

            return true;
        };

        // 1. Equipment Rentals (paid / confirmed / completed)
        if (Schema::hasTable('equipment_rentals')) {
            $rentals = EquipmentRental::whereIn('status', ['Confirmed', 'Checked In', 'Completed', 'Selesai'])
                ->latest()
                ->get();

            foreach ($rentals as $rental) {
                if (! $inRange($rental->created_at)) {
                    continue;
                }
                $itemsText = collect($rental->items ?? [])
                    ->map(fn ($item) => $item['name'] ?? 'Alat')
                    ->take(2)
                    ->implode(' & ');
                $rows->push([
                    'date' => $rental->created_at->format('d/m/Y'),
                    'sort_at' => $rental->created_at->timestamp,
                    'code' => $rental->rental_code,
                    'category' => 'Sewa Alat',
                    'type_key' => 'rental',
                    'description' => 'Pembayaran Sewa '.($itemsText !== '' ? $itemsText : 'Perlengkapan Camping'),
                    'amount' => (float) $rental->grand_total,
                ]);
            }
        }

        // 2. Spot Bookings (Glamping / Kavling)
        if (Schema::hasTable('spot_bookings')) {
            $spots = SpotBooking::whereIn('status', ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'])
                ->latest()
                ->get();

            foreach ($spots as $spot) {
                if (! $inRange($spot->created_at)) {
                    continue;
                }
                $rows->push([
                    'date' => $spot->created_at->format('d/m/Y'),
                    'sort_at' => $spot->created_at->timestamp,
                    'code' => $spot->booking_code,
                    'category' => 'Glamping',
                    'type_key' => 'glamping',
                    'description' => "Booking Kavling {$spot->spot_code} (Area {$spot->area_code})",
                    'amount' => (float) $spot->total_price,
                ]);
            }
        }

        // 3. Accommodation Bookings (Paid)
        if (Schema::hasTable('bookings')) {
            $bookings = Booking::with('accommodation', 'payment')
                ->whereHas('payment', fn ($q) => $q->where('payment_status', 'Paid'))
                ->latest()
                ->get();

            foreach ($bookings as $booking) {
                $refDate = $booking->payment?->verified_at ?? $booking->created_at;
                if (! $inRange($refDate)) {
                    continue;
                }
                $rows->push([
                    'date' => $refDate->format('d/m/Y'),
                    'sort_at' => $refDate->timestamp,
                    'code' => $booking->booking_code,
                    'category' => 'Glamping',
                    'type_key' => 'glamping',
                    'description' => 'Booking '.($booking->accommodation?->name ?? 'Unit Glamping'),
                    'amount' => (float) $booking->total_price,
                ]);
            }
        }

        // 4. Rental Fines (Paid)
        if (Schema::hasTable('rental_fines')) {
            $fines = RentalFine::where('status', 'paid')->latest()->get();
            foreach ($fines as $fine) {
                $refDate = $fine->paid_at ?? $fine->updated_at ?? $fine->created_at;
                if (! $inRange($refDate)) {
                    continue;
                }
                $rows->push([
                    'date' => $refDate->format('d/m/Y'),
                    'sort_at' => $refDate->timestamp,
                    'code' => $fine->fine_code,
                    'category' => 'Denda',
                    'type_key' => 'fine',
                    'description' => $fine->reason.' ('.$fine->customer_name.')',
                    'amount' => (float) $fine->total_fine,
                ]);
            }
        }

        $glampingTotal = (float) $rows->where('type_key', 'glamping')->sum('amount');
        $rentalTotal = (float) $rows->where('type_key', 'rental')->sum('amount');
        $fineTotal = (float) $rows->where('type_key', 'fine')->sum('amount');
        $grossTotal = $glampingTotal + $rentalTotal + $fineTotal;

        if ($reportType !== 'all') {
            $rows = $rows->where('type_key', $reportType)->values();
        }

        if ($search !== null && trim($search) !== '') {
            $needle = mb_strtolower(trim($search));
            $rows = $rows->filter(function (array $row) use ($needle) {
                return str_contains(mb_strtolower($row['code']), $needle)
                    || str_contains(mb_strtolower($row['category']), $needle)
                    || str_contains(mb_strtolower($row['description']), $needle);
            })->values();
        }

        $rows = $rows->sortByDesc('sort_at')->values();

        return [
            'rows' => $rows,
            'summary' => [
                'gross_total' => $grossTotal,
                'glamping_total' => $glampingTotal,
                'rental_total' => $rentalTotal,
                'fine_total' => $fineTotal,
            ],
        ];
    }
}
