<?php

namespace App\Http\Controllers;

use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MidtransController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Handle incoming Midtrans HTTP payment notification webhook.
     */
    public function notification(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');
        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = $request->filled('fraud_status') ? (string) $request->input('fraud_status') : null;
        $paymentType = $request->filled('payment_type') ? (string) $request->input('payment_type') : null;

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $transactionStatus === '') {
            return response()->json(['ok' => false, 'message' => 'Payload tidak lengkap.'], 400);
        }

        if (! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans webhook signature mismatch', ['order_id' => $orderId]);

            return response()->json(['ok' => false, 'message' => 'Signature tidak valid.'], 403);
        }

        $result = $this->midtrans->syncOrderStatus(
            $orderId,
            $transactionStatus,
            $fraudStatus,
            $paymentType
        );

        return response()->json([
            'ok' => true,
            'order_id' => $orderId,
            'updated' => $result['updated'],
            'status' => $result['status'],
        ]);
    }

    /**
     * Verify transaction status directly with Midtrans Core API for the logged-in customer.
     */
    public function syncStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:80'],
        ]);

        $orderId = trim($validated['order_id']);
        $userId = Auth::id();
        $sessionOrderId = (string) session('payment_waiting.midtrans_order_id', '');

        $ownsOrder = ($sessionOrderId !== '' && hash_equals($sessionOrderId, $orderId));

        if (! $ownsOrder && Schema::hasTable('spot_bookings')) {
            $ownsOrder = SpotBooking::where('midtrans_order_id', $orderId)
                ->where('user_id', $userId)
                ->exists();
        }

        if (! $ownsOrder && Schema::hasTable('equipment_rentals')) {
            $ownsOrder = EquipmentRental::where('midtrans_order_id', $orderId)
                ->where('user_id', $userId)
                ->exists();
        }

        if (! $ownsOrder) {
            return response()->json(['ok' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $midtransData = $this->midtrans->getTransactionStatus($orderId);
        if (! $midtransData || empty($midtransData['transaction_status'])) {
            return response()->json([
                'ok' => true,
                'status' => 'Pending',
                'transaction_status' => 'pending',
                'payment_type' => null,
                'redirect_url' => route('guest.payment.waiting'),
            ]);
        }

        $transactionStatus = (string) $midtransData['transaction_status'];
        $fraudStatus = isset($midtransData['fraud_status']) ? (string) $midtransData['fraud_status'] : null;
        $paymentType = isset($midtransData['payment_type']) ? (string) $midtransData['payment_type'] : null;

        $result = $this->midtrans->syncOrderStatus(
            $orderId,
            $transactionStatus,
            $fraudStatus,
            $paymentType
        );

        $redirectUrl = route('guest.payment.waiting');
        if ($result['status'] === 'Confirmed') {
            session()->forget('payment_waiting');
            session()->flash('success', "Pembayaran pesanan {$orderId} berhasil dikonfirmasi!");
            $redirectUrl = route('booking.index');
        } elseif ($result['status'] === 'Cancelled') {
            session()->forget('payment_waiting');
            session()->flash('error', "Pembayaran pesanan {$orderId} dibatalkan atau kedaluwarsa.");
            $redirectUrl = route('booking.index');
        }

        return response()->json([
            'ok' => true,
            'status' => $result['status'],
            'transaction_status' => $transactionStatus,
            'payment_type' => $paymentType,
            'redirect_url' => $redirectUrl,
        ]);
    }
}
