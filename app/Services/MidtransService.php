<?php

namespace App\Services;

use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class MidtransService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function serverKey(): string
    {
        return (string) config('services.midtrans.server_key', '');
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key', '');
    }

    public function signatureSecretKey(): string
    {
        $sigKey = trim((string) config('services.midtrans.signature_key', ''));

        return $sigKey !== '' ? $sigKey : $this->serverKey();
    }

    public function isConfigured(): bool
    {
        return trim($this->serverKey()) !== '' && trim($this->clientKey()) !== '';
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function snapJsUrl(): string
    {
        return $this->snapBaseUrl().'/snap/snap.js';
    }

    /**
     * Create a Midtrans Snap transaction and return token + redirect_url.
     *
     * @param  array<string, mixed>  $payload
     * @return array{token: string, redirect_url: string}
     */
    public function createSnapTransaction(array $payload): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans belum dikonfigurasi.');
        }

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post($this->snapBaseUrl().'/snap/v1/transactions', $payload);

        if (! $response->successful()) {
            $errorMessages = $response->json('error_messages');
            $detail = is_array($errorMessages) ? implode('; ', $errorMessages) : $response->body();

            throw new RuntimeException('Gagal membuat transaksi Midtrans: '.($detail ?: 'HTTP '.$response->status()));
        }

        $token = (string) $response->json('token', '');
        $redirectUrl = (string) $response->json('redirect_url', '');

        if ($token === '' || $redirectUrl === '') {
            throw new RuntimeException('Respons Midtrans tidak memuat token pembayaran yang valid.');
        }

        return [
            'token' => $token,
            'redirect_url' => $redirectUrl,
        ];
    }

    /**
     * Fetch authoritative transaction status directly from Midtrans Core API.
     *
     * @return array<string, mixed>|null
     */
    public function getTransactionStatus(string $orderId): ?array
    {
        if (trim($this->serverKey()) === '') {
            return null;
        }

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(15)
            ->get($this->apiBaseUrl().'/v2/'.rawurlencode($orderId).'/status');

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }

    /**
     * Verify Midtrans HTTP notification SHA-512 signature.
     * Uses exact string payload fields (including trailing decimals on gross_amount).
     */
    public function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $receivedSignature
    ): bool {
        $secret = $this->signatureSecretKey();
        if ($secret === '' || $receivedSignature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$secret);

        return hash_equals($expected, $receivedSignature);
    }

    public function mapStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        $status = strtolower(trim($transactionStatus));
        $fraud = $fraudStatus !== null ? strtolower(trim($fraudStatus)) : null;

        if ($status === 'capture') {
            return ($fraud === 'challenge') ? 'Pending' : 'Confirmed';
        }

        return match ($status) {
            'settlement' => 'Confirmed',
            'pending' => 'Pending',
            'deny', 'cancel', 'expire', 'failure' => 'Cancelled',
            default => 'Pending',
        };
    }

    /**
     * Sync Midtrans status to matching SpotBooking and EquipmentRental records.
     *
     * @return array{updated: bool, status: string}
     */
    public function syncOrderStatus(
        string $orderId,
        string $transactionStatus,
        ?string $fraudStatus = null,
        ?string $paymentType = null
    ): array {
        $mappedStatus = $this->mapStatus($transactionStatus, $fraudStatus);
        $protectedStatuses = ['Checked In', 'Checked Out', 'Completed', 'Selesai'];
        $updated = false;

        $buildUpdate = function (string $currentStatus, ?string $currentPaidAt) use ($mappedStatus, $transactionStatus, $paymentType, $protectedStatuses): array {
            $attrs = [
                'midtrans_transaction_status' => $transactionStatus,
            ];

            if ($paymentType !== null && $paymentType !== '') {
                $attrs['midtrans_payment_type'] = $paymentType;
            }

            if (! in_array($currentStatus, $protectedStatuses, true)) {
                $attrs['status'] = $mappedStatus;
            }

            if ($mappedStatus === 'Confirmed' && empty($currentPaidAt)) {
                $attrs['paid_at'] = now();
            }

            return $attrs;
        };

        if (Schema::hasTable('spot_bookings')) {
            $spots = SpotBooking::where('midtrans_order_id', $orderId)->get();
            foreach ($spots as $spot) {
                $spot->update($buildUpdate($spot->status, $spot->paid_at?->toDateTimeString()));
                $updated = true;
            }
        }

        if (Schema::hasTable('equipment_rentals')) {
            $rentals = EquipmentRental::where('midtrans_order_id', $orderId)->get();
            foreach ($rentals as $rental) {
                $rental->update($buildUpdate($rental->status, $rental->paid_at?->toDateTimeString()));
                $updated = true;
            }
        }

        return [
            'updated' => $updated,
            'status' => $mappedStatus,
        ];
    }
}
