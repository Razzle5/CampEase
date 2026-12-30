<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CheckInQrController extends Controller
{
    public function __construct(protected QrCodeService $qr) {}

    /**
     * Serve HMAC-signed PNG QR code so email clients display it reliably without GD/Imagick.
     */
    public function image(Request $request, string $code): Response
    {
        $sig = (string) $request->query('sig', '');
        if (! $this->qr->verifySignature($code, $sig)) {
            abort(403, 'Tanda tangan QR tidak valid.');
        }

        $booking = SpotBooking::where('booking_code', strtoupper(trim($code)))->firstOrFail();
        $png = $this->qr->renderPng($this->qr->checkInUrl($booking->booking_code), 8, 2);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Staff/admin landing page opened when scanning a guest check-in QR code.
     */
    public function verify(string $code): View
    {
        $booking = SpotBooking::where('booking_code', strtoupper(trim($code)))->firstOrFail();
        $linkedRental = null;
        if (! empty($booking->midtrans_order_id) && Schema::hasTable('equipment_rentals')) {
            $linkedRental = EquipmentRental::where('midtrans_order_id', $booking->midtrans_order_id)->first();
        }

        return view('staff.checkin-verify', compact('booking', 'linkedRental'));
    }

    /**
     * Mark a paid spot booking (and linked equipment rental) as Checked In.
     */
    public function confirm(string $code): RedirectResponse
    {
        $booking = SpotBooking::where('booking_code', strtoupper(trim($code)))->firstOrFail();

        if (! in_array($booking->status, ['Confirmed', 'Checked In'], true)) {
            return back()->with('error', "Reservasi {$booking->booking_code} berstatus {$booking->status} dan belum dapat di-check-in.");
        }

        if ($booking->status === 'Checked In') {
            return back()->with('info', "Reservasi {$booking->booking_code} sudah pernah check-in sebelumnya.");
        }

        $booking->update(['status' => 'Checked In']);

        if (Schema::hasTable('camping_spots')) {
            CampingSpot::where('code', $booking->spot_code)->update([
                'status' => 'occupied',
                'current_guest_name' => $booking->customer_name,
            ]);
        }

        if (! empty($booking->midtrans_order_id) && Schema::hasTable('equipment_rentals')) {
            $rental = EquipmentRental::where('midtrans_order_id', $booking->midtrans_order_id)->first();
            if ($rental && $rental->status === 'Confirmed') {
                $rental->update(['status' => 'Checked In']);
                if (Schema::hasTable('equipments')) {
                    foreach ($rental->items ?? [] as $item) {
                        $qty = max(1, (int) ($item['qty'] ?? 1));
                        $eq = Equipment::where('slug', $item['id'] ?? '')->first();
                        if ($eq) {
                            $eq->increment('rented_stock', min($qty, $eq->ready_stock));
                        }
                    }
                }
            }
        }

        ActivityLog::log(
            'Check-In via QR Code',
            "Petugas melakukan check-in untuk reservasi {$booking->booking_code} ({$booking->spot_code}) atas nama {$booking->customer_name}."
        );

        return back()->with('success', "Check-in berhasil dikonfirmasi untuk {$booking->customer_name} di spot {$booking->spot_code}.");
    }
}
