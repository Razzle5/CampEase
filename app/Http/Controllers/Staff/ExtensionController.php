<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ExtensionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExtensionController extends Controller
{
    public function index(Request $request): View
    {
        $query = ExtensionRequest::with(['booking.user', 'booking.accommodation', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $extensions = $query->latest()->paginate(12)->withQueryString();

        return view('staff.extensions.index', compact('extensions'));
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $ext = ExtensionRequest::with('booking.payment')->findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:Approved,Rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $status = $request->status;

        $ext->update([
            'status' => $status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => $status === 'Rejected' ? $request->rejection_reason : null,
        ]);

        if ($status === 'Approved') {
            $booking = $ext->booking;
            $booking->update([
                'check_out' => $ext->new_check_out,
                'total_price' => $booking->total_price + $ext->additional_price,
            ]);

            if ($booking->payment) {
                $booking->payment->update([
                    'payment_amount' => $booking->payment->payment_amount + $ext->additional_price,
                ]);
            }

            $msg = "Permintaan perpanjangan menginap booking {$booking->booking_code} disetujui hingga " . $ext->new_check_out->format('d/m/Y') . ".";
        } else {
            $msg = "Permintaan perpanjangan booking {$ext->booking->booking_code} ditolak.";
        }

        ActivityLog::log(
            'Verifikasi Perpanjangan Menginap',
            "Petugas " . Auth::user()->name . " {$status} perpanjangan booking {$ext->booking->booking_code}."
        );

        return back()->with('success', $msg);
    }
}
