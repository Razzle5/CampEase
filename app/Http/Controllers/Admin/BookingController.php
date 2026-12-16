<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(int $id): View
    {
        $booking = Booking::with([
            'user',
            'accommodation.location',
            'accommodation.category',
            'payment.verifier',
            'extensionRequests.verifier',
            'review'
        ])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'booking_status' => ['required', 'string'],
        ]);

        $oldStatus = $booking->booking_status;
        $newStatus = $request->booking_status;

        $booking->update(['booking_status' => $newStatus]);

        if ($newStatus === 'Confirmed' && $booking->payment) {
            $booking->payment->update(['payment_status' => 'Paid']);
        } elseif ($newStatus === 'Cancelled' && $booking->payment) {
            $booking->payment->update(['payment_status' => 'Rejected']);
        }

        ActivityLog::log(
            'Ubah Status Reservasi',
            "Admin mengubah status booking {$booking->booking_code} dari {$oldStatus} ke {$newStatus}."
        );

        return back()->with('success', "Status reservasi {$booking->booking_code} berhasil diubah ke {$newStatus}.");
    }
}
