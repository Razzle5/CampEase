<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['booking.user', 'booking.accommodation', 'verifier']);

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        $payments = $query->latest()->paginate(12)->withQueryString();

        return view('staff.payments.index', compact('payments'));
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $payment = Payment::with('booking')->findOrFail($id);

        $request->validate([
            'payment_status' => ['required', 'in:Paid,Rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $status = $request->payment_status;

        $payment->update([
            'payment_status' => $status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => $status === 'Rejected' ? $request->rejection_reason : null,
        ]);

        if ($status === 'Paid') {
            $payment->booking->update(['booking_status' => 'Confirmed']);
            $msg = "Pembayaran untuk booking {$payment->booking->booking_code} berhasil disetujui (Lunas).";
        } else {
            $payment->booking->update(['booking_status' => 'Rejected']);
            $msg = "Pembayaran untuk booking {$payment->booking->booking_code} telah ditolak.";
        }

        ActivityLog::log(
            'Verifikasi Pembayaran',
            "Petugas " . Auth::user()->name . " memverifikasi pembayaran {$payment->booking->booking_code}: {$status}."
        );

        return back()->with('success', $msg);
    }
}
