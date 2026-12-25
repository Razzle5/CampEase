<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppCloudService
{
    /**
     * Normalize Indonesian phone numbers (08xx / +628xx -> 628xx).
     */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Send a 6-digit OTP via official Meta WhatsApp Cloud API.
     *
     * @return array{ok: bool, message: string}
     */
    public function sendOtp(string $recipientPhone, string $otp): array
    {
        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $templateName = config('services.whatsapp.template_name', 'otp_reset_password');
        $templateLang = config('services.whatsapp.template_lang', 'id');
        $apiVersion = config('services.whatsapp.api_version', 'v21.0');

        $to = self::normalizePhone($recipientPhone);

        if ((empty($token) || empty($phoneNumberId)) && app()->environment('local')) {
            // Local testing only: OTP is written to storage/logs/laravel.log instead of being sent.
            Log::info("[DEV] OTP WhatsApp untuk {$to}: {$otp}");

            return [
                'ok' => true,
                'message' => 'Mode lokal: OTP dicatat di storage/logs/laravel.log.',
            ];
        }

        if (empty($token) || empty($phoneNumberId)) {
            Log::warning('WhatsApp Cloud API belum dikonfigurasi di .env (WHATSAPP_TOKEN / WHATSAPP_PHONE_NUMBER_ID kosong).', [
                'to' => $to,
            ]);

            return [
                'ok' => false,
                'message' => 'WhatsApp Cloud API (Meta) belum dikonfigurasi. Isi WHATSAPP_TOKEN dan WHATSAPP_PHONE_NUMBER_ID di file .env.',
            ];
        }

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => [
                    'code' => $templateLang,
                ],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => $otp,
                            ],
                        ],
                    ],
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'index' => '0',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => $otp,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(15)
                ->post($endpoint, $payload);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Kode OTP berhasil dikirim ke WhatsApp Anda.',
                ];
            }

            $errorDetail = $response->json('error.message') ?? $response->body();
            Log::error('Meta WhatsApp Cloud API error', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return [
                'ok' => false,
                'message' => 'Gagal mengirim OTP WhatsApp via Meta API: '.$errorDetail,
            ];
        } catch (\Throwable $e) {
            Log::error('Meta WhatsApp Cloud API exception: '.$e->getMessage());

            return [
                'ok' => false,
                'message' => 'Tidak dapat terhubung ke server WhatsApp Cloud API Meta.',
            ];
        }
    }
}
