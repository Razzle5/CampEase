<?php

namespace App\Services;

use App\Mail\PaymentConfirmationMail;
use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
     * All Midtrans Snap payment methods grouped for the checkout selector.
     *
     * @return array<int, array{id: string, title: string, description: string, methods: array<int, array<string, mixed>>}>
     */
    public function paymentMethodGroups(): array
    {
        return [
            [
                'id' => 'ewallet_qris',
                'title' => 'QRIS & E-Wallet',
                'description' => 'Bayar instan lewat scan QR atau aplikasi dompet digital.',
                'methods' => [
                    [
                        'key' => 'other_qris',
                        'name' => 'QRIS',
                        'subtitle' => 'Scan dari semua bank & e-wallet',
                        'logo' => '/images/payments/qris.png',
                        'tag' => 'Populer',
                        'enabled_payments' => ['other_qris'],
                    ],
                    [
                        'key' => 'gopay',
                        'name' => 'GoPay',
                        'subtitle' => 'Bayar instan via aplikasi Gojek & GoPay',
                        'logo' => '/images/payments/gopay.svg',
                        'enabled_payments' => ['gopay'],
                    ],
                    [
                        'key' => 'shopeepay',
                        'name' => 'ShopeePay',
                        'subtitle' => 'Bayar instan via aplikasi Shopee',
                        'logo' => '/images/payments/shopeepay.png',
                        'enabled_payments' => ['shopeepay'],
                    ],
                    [
                        'key' => 'ovo',
                        'name' => 'OVO',
                        'subtitle' => 'Bayar dengan nomor OVO',
                        'logo' => '/images/payments/ovo.svg',
                        'enabled_payments' => ['ovo'],
                    ],
                    [
                        'key' => 'dana',
                        'name' => 'DANA',
                        'subtitle' => 'Aplikasi DANA Indonesia',
                        'logo' => '/images/payments/dana.svg',
                        'enabled_payments' => ['dana'],
                    ],
                ],
            ],
            [
                'id' => 'virtual_account',
                'title' => 'Virtual Account (Transfer Bank)',
                'description' => 'Verifikasi otomatis tanpa perlu unggah bukti transfer.',
                'methods' => [
                    [
                        'key' => 'bca_va',
                        'name' => 'BCA Virtual Account',
                        'subtitle' => 'm-BCA, myBCA, KlikBCA, ATM BCA',
                        'logo' => '/images/payments/bca.png',
                        'enabled_payments' => ['bca_va'],
                    ],
                    [
                        'key' => 'echannel',
                        'name' => 'Mandiri Bill Payment',
                        'subtitle' => "Livin' by Mandiri & ATM Mandiri",
                        'logo' => '/images/payments/mandiri.png',
                        'enabled_payments' => ['echannel'],
                    ],
                    [
                        'key' => 'bni_va',
                        'name' => 'BNI Virtual Account',
                        'subtitle' => 'BNI Mobile Banking & ATM BNI',
                        'logo' => '/images/payments/bni.png',
                        'enabled_payments' => ['bni_va'],
                    ],
                    [
                        'key' => 'bri_va',
                        'name' => 'BRI Virtual Account',
                        'subtitle' => 'BRImo & ATM BRI',
                        'logo' => '/images/payments/bri.png',
                        'enabled_payments' => ['bri_va'],
                    ],
                    [
                        'key' => 'permata_va',
                        'name' => 'Permata Virtual Account',
                        'subtitle' => 'PermataMobile X & ATM Permata',
                        'logo' => '/images/payments/permata.png',
                        'enabled_payments' => ['permata_va'],
                    ],
                    [
                        'key' => 'cimb_va',
                        'name' => 'CIMB Niaga VA',
                        'subtitle' => 'OCTO Mobile & ATM CIMB',
                        'logo' => '/images/payments/cimb.png',
                        'enabled_payments' => ['cimb_va'],
                    ],
                    [
                        'key' => 'bsi_va',
                        'name' => 'BSI Virtual Account',
                        'subtitle' => 'BYOND / BSI Mobile & ATM BSI',
                        'logo' => '/images/payments/bsi.svg',
                        'enabled_payments' => ['bsi_va'],
                    ],
                    [
                        'key' => 'other_va',
                        'name' => 'Bank Lainnya (VA)',
                        'subtitle' => 'Transfer via jaringan ATM Bersama / Prima',
                        'logo' => '/images/payments/other_va.png',
                        'enabled_payments' => ['other_va'],
                    ],
                ],
            ],
            [
                'id' => 'card_global',
                'title' => 'Kartu & Google Pay',
                'description' => 'Pembayaran terenkripsi dengan proteksi 3DS.',
                'methods' => [
                    [
                        'key' => 'credit_card',
                        'name' => 'Kartu Kredit / Debit',
                        'subtitle' => 'Visa, Mastercard, JCB, Amex',
                        'logo' => '/images/payments/visa.png',
                        'logos' => ['/images/payments/visa.png', '/images/payments/mastercard.png'],
                        'enabled_payments' => ['credit_card'],
                        'require_secure_card' => true,
                    ],
                    [
                        'key' => 'google_pay',
                        'name' => 'Google Pay',
                        'subtitle' => 'Kartu tersimpan di akun Google',
                        'logo' => '/images/payments/google_pay.svg',
                        'enabled_payments' => ['google_pay'],
                        'require_secure_card' => true,
                    ],
                ],
            ],
            [
                'id' => 'retail',
                'title' => 'Gerai Retail (Minimarket)',
                'description' => 'Bayar tunai atau debit di kasir minimarket terdekat.',
                'methods' => [
                    [
                        'key' => 'alfamart',
                        'name' => 'Alfamart',
                        'subtitle' => 'Alfamart, Alfamidi, DAN+DAN',
                        'logo' => '/images/payments/alfamart.png',
                        'enabled_payments' => ['alfamart'],
                    ],
                    [
                        'key' => 'indomaret',
                        'name' => 'Indomaret',
                        'subtitle' => 'Indomaret & i.saku',
                        'logo' => '/images/payments/indomaret.png',
                        'enabled_payments' => ['indomaret'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function paymentMethodMap(): array
    {
        $map = [];
        foreach ($this->paymentMethodGroups() as $group) {
            foreach ($group['methods'] as $method) {
                $map[$method['key']] = $method;
            }
        }

        return $map;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPaymentMethod(string $key): ?array
    {
        return $this->paymentMethodMap()[$key] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public function validPaymentMethodKeys(): array
    {
        return array_keys($this->paymentMethodMap());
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

        $confirmedSpots = [];

        if (Schema::hasTable('spot_bookings')) {
            $spots = SpotBooking::with('user')->where('midtrans_order_id', $orderId)->get();
            foreach ($spots as $spot) {
                $spot->update($buildUpdate($spot->status, $spot->paid_at?->toDateTimeString()));
                $updated = true;
                if ($mappedStatus === 'Confirmed' && empty($spot->confirmation_sent_at)) {
                    $confirmedSpots[] = $spot->fresh(['user']);
                }
            }
        }

        $linkedRental = null;
        if (Schema::hasTable('equipment_rentals')) {
            $rentals = EquipmentRental::where('midtrans_order_id', $orderId)->get();
            foreach ($rentals as $rental) {
                $rental->update($buildUpdate($rental->status, $rental->paid_at?->toDateTimeString()));
                $updated = true;
                $linkedRental ??= $rental->fresh();
            }
        }

        if (count($confirmedSpots) > 0) {
            $this->sendConfirmationEmails($confirmedSpots, $linkedRental);
        }

        return [
            'updated' => $updated,
            'status' => $mappedStatus,
        ];
    }

    /**
     * Send payment confirmation email with QR check-in once per booking.
     *
     * @param  array<int, SpotBooking|null>  $spots
     */
    private function sendConfirmationEmails(array $spots, ?EquipmentRental $linkedRental): void
    {
        if (! Schema::hasColumn('spot_bookings', 'confirmation_sent_at')) {
            return;
        }

        $qr = app(QrCodeService::class);

        foreach ($spots as $spot) {
            if (! $spot || ! empty($spot->confirmation_sent_at)) {
                continue;
            }

            $email = $spot->user?->email;
            if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $methodInfo = ! empty($spot->payment_method) ? $this->findPaymentMethod($spot->payment_method) : null;
            $methodLabel = $methodInfo['name']
                ?? ($spot->midtrans_payment_type ? strtoupper(str_replace('_', ' ', $spot->midtrans_payment_type)) : 'Midtrans');

            try {
                Mail::to($email)->send(new PaymentConfirmationMail(
                    spotBooking: $spot,
                    linkedRental: $linkedRental,
                    qrPngUrl: $qr->signedPngUrl($spot->booking_code),
                    detailUrl: route('booking.show', $spot->booking_code),
                    paymentMethodLabel: $methodLabel,
                ));

                $spot->update(['confirmation_sent_at' => now()]);
            } catch (\Throwable $e) {
                // Keep webhook returning 200 so Midtrans does not retry endlessly on mail hiccups.
                Log::warning('Failed sending payment confirmation email', [
                    'booking_code' => $spot->booking_code,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
