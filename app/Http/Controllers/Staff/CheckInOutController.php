<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckInOutController extends Controller
{
    public function checkInList(Request $request): View
    {
        $today = Carbon::today()->format('Y-m-d');

        $query = Booking::with(['user', 'accommodation.location', 'payment'])
            ->whereIn('booking_status', ['Confirmed', 'Checked In']);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('booking_code', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                  });
            });
        }

        $bookings = $query->orderBy('check_in', 'asc')->paginate(12)->withQueryString();

        return view('staff.check-in.index', compact('bookings', 'today'));
    }

    public function processCheckIn(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        if ($booking->booking_status !== 'Confirmed') {
            return back()->with('error', 'Hanya reservasi berstatus Confirmed yang dapat di-check-in.');
        }

        $booking->update([
            'booking_status' => 'Checked In',
            'check_in_at' => now(),
        ]);

        ActivityLog::log(
            'Proses Check-in Pengunjung',
            "Petugas " . Auth::user()->name . " memproses check-in untuk booking {$booking->booking_code} ({$booking->user->name})."
        );

        return back()->with('success', "Pengunjung {$booking->user->name} berhasil check-in pada pukul " . now()->format('H:i') . " WIB.");
    }

    public function checkOutList(Request $request): View
    {
        $today = Carbon::today()->format('Y-m-d');

        $query = Booking::with(['user', 'accommodation.location', 'payment'])
            ->whereIn('booking_status', ['Checked In', 'Checked Out']);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('booking_code', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                  });
            });
        }

        $bookings = $query->orderBy('check_out', 'asc')->paginate(12)->withQueryString();

        return view('staff.check-out.index', compact('bookings', 'today'));
    }

    public function processCheckOut(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        if ($booking->booking_status !== 'Checked In') {
            return back()->with('error', 'Hanya tamu berstatus Checked In yang dapat di-check-out.');
        }

        $booking->update([
            'booking_status' => 'Checked Out',
            'check_out_at' => now(),
        ]);

        ActivityLog::log(
            'Proses Check-out Pengunjung',
            "Petugas " . Auth::user()->name . " memproses check-out untuk booking {$booking->booking_code} ({$booking->user->name})."
        );

        return back()->with('success', "Tamu {$booking->user->name} berhasil check-out pada pukul " . now()->format('H:i') . " WIB. Unit kembali siap dibersihkan.");
    }
}
