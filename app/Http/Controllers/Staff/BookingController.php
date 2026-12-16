<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'accommodation.location', 'payment']);

        if ($request->filled('status')) {
            $query->where('booking_status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('booking_code', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                  });
            });
        }

        $bookings = $query->latest()->paginate(12)->withQueryString();

        return view('staff.bookings.index', compact('bookings'));
    }

    public function show(int $id): View
    {
        $booking = Booking::with([
            'user',
            'accommodation.location',
            'accommodation.category',
            'accommodation.facilities',
            'payment',
            'extensionRequests'
        ])->findOrFail($id);

        return view('staff.bookings.show', compact('booking'));
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:Confirmed,Rejected,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $booking->update([
            'booking_status' => $request->status,
        ]);

        if ($request->status === 'Confirmed' && $booking->payment) {
            $booking->payment->update([
                'payment_status' => 'Paid',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);
        }

        ActivityLog::log(
            'Verifikasi Booking oleh Petugas',
            "Petugas " . Auth::user()->name . " mengubah status booking {$booking->booking_code} menjadi {$request->status}."
        );

        return back()->with('success', "Status reservasi {$booking->booking_code} berhasil diperbarui menjadi {$request->status}.");
    }
}
