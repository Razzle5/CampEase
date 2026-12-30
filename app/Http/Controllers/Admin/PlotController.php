<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CampingSpot;
use App\Models\SpotBooking;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlotController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $spotsQuery = CampingSpot::orderBy('area_code')->orderBy('code');
        if ($search !== '') {
            $spotsQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('area_name', 'like', "%{$search}%")
                    ->orWhere('current_guest_name', 'like', "%{$search}%");
            });
        }

        $areas = $spotsQuery->get()->groupBy('area_code')->map(function ($spots, $areaCode) {
            return [
                'area_code' => $areaCode,
                'area_name' => $spots->first()->area_name ?? "Area Camping {$areaCode}",
                'ready_count' => $spots->where('status', 'available')->count(),
                'spots' => $spots,
            ];
        });

        return view('admin.plots.index', compact('areas', 'search'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $spot = CampingSpot::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:available,occupied,maintenance'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'current_guest_name' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $guestName = $validated['status'] === 'occupied'
            ? ($validated['current_guest_name'] ?: $spot->current_guest_name)
            : null;

        $spot->update([
            'status' => $validated['status'],
            'price_per_night' => $validated['price_per_night'],
            'current_guest_name' => $guestName,
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::log(
            'Update Kavling Denah',
            "Admin memperbarui kavling {$spot->code}: status={$validated['status']}, tarif=Rp ".number_format((float) $validated['price_per_night'], 0, ',', '.').'.'
        );

        return back()->with('success', "Kavling {$spot->code} berhasil diperbarui.");
    }

    public function directBooking(Request $request, int $id): RedirectResponse
    {
        $spot = CampingSpot::findOrFail($id);

        if ($spot->status === 'maintenance') {
            return back()->with('error', "Kavling {$spot->code} sedang dalam status Perawatan dan tidak dapat dibooking.");
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'customer_name.required' => 'Nama penyewa wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'check_out.after' => 'Tanggal check-out harus setelah check-in.',
        ]);

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $hasConflict = SpotBooking::where('spot_code', $spot->code)
            ->whereNotIn('status', ['Cancelled', 'Rejected', 'Checked Out', 'Completed', 'Selesai'])
            ->whereDate('check_in', '<', $checkOut->toDateString())
            ->whereDate('check_out', '>', $checkIn->toDateString())
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->with('error', "Kavling {$spot->code} sudah memiliki jadwal booking yang bentrok pada {$checkIn->format('d M Y')} s/d {$checkOut->format('d M Y')}.");
        }

        $nights = max(1, $checkIn->diffInDays($checkOut));

        $spotPrice = (float) $spot->price_per_night;
        $guestFee = 20000;
        $guestCount = (int) $validated['guest_count'];
        $totalPrice = ($spotPrice * $nights) + ($guestCount * $guestFee * $nights);

        $bookingCode = 'CE-'.strtoupper(Str::random(6));

        SpotBooking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'area_code' => $spot->area_code,
            'spot_code' => $spot->code,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'duration_nights' => $nights,
            'customer_name' => $validated['customer_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'guest_count' => $guestCount,
            'spot_price_per_night' => $spotPrice,
            'guest_fee_per_person' => $guestFee,
            'total_price' => $totalPrice,
            'status' => 'Checked In',
        ]);

        $spot->update([
            'status' => 'occupied',
            'current_guest_name' => $validated['customer_name'],
        ]);

        ActivityLog::log(
            'Booking Langsung Admin',
            "Admin membuat booking langsung {$bookingCode} untuk kavling {$spot->code} atas nama {$validated['customer_name']}."
        );

        return back()->with('success', "Booking langsung {$bookingCode} untuk kavling {$spot->code} berhasil dicatat.");
    }
}
