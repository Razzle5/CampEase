<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.midtrans.server_key', 'SB-Mid-server-test-key');
        config()->set('services.midtrans.client_key', 'Mid-client-test-key');
        config()->set('services.midtrans.signature_key', 'Mid-server-test-signature-secret');
        config()->set('services.midtrans.is_production', false);
    }

    public function test_checkout_creates_pending_orders_and_requests_midtrans_snap_token(): void
    {
        $capturedPayload = null;
        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => function ($request) use (&$capturedPayload) {
                $capturedPayload = $request->data();

                return Http::response([
                    'token' => 'snap-token-12345',
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-12345',
                ], 201);
            },
        ]);

        $user = User::factory()->create(['role' => 'user', 'email' => 'buyer@example.com']);

        Equipment::create([
            'code' => 'EQ-DOME',
            'slug' => 'tenda-dome',
            'name' => 'Tenda Dome 4P',
            'category' => 'Tenda & Shelter',
            'price_per_day' => 50000,
            'total_stock' => 5,
            'rented_stock' => 0,
            'damaged_stock' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'pending_checkout' => [
                    'area_code' => 'A',
                    'area_name' => 'Area Camping A',
                    'spot_code' => 'A-001',
                    'zone_price_per_night' => 150000,
                    'guest_count' => 2,
                    'guest_fee_per_person' => 20000,
                    'nights' => 2,
                    'spot_total' => 300000,
                    'guest_total' => 80000,
                    'zone_total' => 380000,
                    'customer_name' => 'Budi Santoso',
                    'whatsapp_number' => '081234567890',
                    'pickup_date_raw' => now()->addDays(2)->toDateString(),
                    'return_date_raw' => now()->addDays(4)->toDateString(),
                    'pickup_date' => now()->addDays(2)->format('d M Y'),
                    'return_date' => now()->addDays(4)->format('d M Y'),
                    'pickup_method' => 'delivery',
                    'pickup_method_label' => 'Antar ke Area Camping',
                    'items' => [
                        ['id' => 'tenda-dome', 'name' => 'Tenda Dome 4P', 'price' => 50000, 'qty' => 1],
                    ],
                    'equipment_subtotal' => 100000,
                    'delivery_fee' => 25000,
                    'rental_subtotal' => 125000,
                    'grand_total' => 505000,
                ],
            ])
            ->postJson(route('guest.payment.process'), [
                'payment_method' => 'midtrans_snap',
            ]);

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'snap_token' => 'snap-token-12345',
            ]);

        $orderId = $response->json('order_id');
        $this->assertNotEmpty($orderId);

        $this->assertNotNull($capturedPayload);
        $itemsSum = array_sum(array_map(
            fn (array $item): int => $item['price'] * $item['quantity'],
            $capturedPayload['item_details']
        ));
        $this->assertSame($capturedPayload['transaction_details']['gross_amount'], $itemsSum);
        $this->assertSame(505000, $itemsSum);

        $spot = SpotBooking::where('midtrans_order_id', $orderId)->firstOrFail();
        $rental = EquipmentRental::where('midtrans_order_id', $orderId)->firstOrFail();

        $this->assertSame('Pending', $spot->status);
        $this->assertSame('snap-token-12345', $spot->midtrans_snap_token);
        $this->assertSame('Pending', $rental->status);
        $this->assertSame('midtrans_snap', $rental->payment_method);
    }

    public function test_webhook_rejects_invalid_signature_and_confirms_valid_settlement(): void
    {
        $spot = SpotBooking::create([
            'booking_code' => 'CMP-HOOK01',
            'area_code' => 'A',
            'spot_code' => 'A-002',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Siti Aminah',
            'whatsapp_number' => '081299998888',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'payment_method' => 'midtrans_snap',
            'midtrans_order_id' => 'CMP-HOOK01',
            'midtrans_transaction_status' => 'pending',
            'status' => 'Pending',
        ]);

        $rental = EquipmentRental::create([
            'rental_code' => 'RNT-HOOK01',
            'zone_code' => 'A-002',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 1,
            'customer_name' => 'Siti Aminah',
            'whatsapp_number' => '081299998888',
            'pickup_date' => now()->addDay()->toDateString(),
            'return_date' => now()->addDays(2)->toDateString(),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [['id' => 'tenda', 'name' => 'Tenda', 'price' => 50000, 'qty' => 1]],
            'equipment_subtotal' => 50000,
            'zone_total' => 190000,
            'grand_total' => 240000,
            'payment_method' => 'midtrans_snap',
            'midtrans_order_id' => 'CMP-HOOK01',
            'midtrans_transaction_status' => 'pending',
            'status' => 'Pending',
        ]);

        // Invalid signature must be rejected
        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'CMP-HOOK01',
            'status_code' => '200',
            'gross_amount' => '240000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        $this->assertSame('Pending', $spot->fresh()->status);

        // Valid SHA-512 signature using Signature Secret Key
        $validSignature = hash('sha512', 'CMP-HOOK01'.'200'.'240000.00'.'Mid-server-test-signature-secret');

        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'CMP-HOOK01',
            'status_code' => '200',
            'gross_amount' => '240000.00',
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ])->assertOk()->assertJson([
            'ok' => true,
            'updated' => true,
            'status' => 'Confirmed',
        ]);

        $this->assertSame('Confirmed', $spot->fresh()->status);
        $this->assertSame('qris', $spot->fresh()->midtrans_payment_type);
        $this->assertNotNull($spot->fresh()->paid_at);
        $this->assertSame('Confirmed', $rental->fresh()->status);
    }

    public function test_webhook_marks_expired_order_cancelled_without_downgrading_checked_in(): void
    {
        $checkedIn = SpotBooking::create([
            'booking_code' => 'CMP-IN0001',
            'area_code' => 'B',
            'spot_code' => 'B-001',
            'check_in' => now()->toDateString(),
            'check_out' => now()->addDay()->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Andi',
            'whatsapp_number' => '081200000001',
            'guest_count' => 2,
            'spot_price_per_night' => 125000,
            'guest_fee_per_person' => 20000,
            'total_price' => 165000,
            'midtrans_order_id' => 'CMP-IN0001',
            'status' => 'Checked In',
        ]);

        $pending = SpotBooking::create([
            'booking_code' => 'CMP-EXP001',
            'area_code' => 'B',
            'spot_code' => 'B-002',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Dewi',
            'whatsapp_number' => '081200000002',
            'guest_count' => 2,
            'spot_price_per_night' => 125000,
            'guest_fee_per_person' => 20000,
            'total_price' => 165000,
            'midtrans_order_id' => 'CMP-EXP001',
            'status' => 'Pending',
        ]);

        $sigCheckedIn = hash('sha512', 'CMP-IN0001'.'202'.'165000.00'.'Mid-server-test-signature-secret');
        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'CMP-IN0001',
            'status_code' => '202',
            'gross_amount' => '165000.00',
            'signature_key' => $sigCheckedIn,
            'transaction_status' => 'expire',
        ])->assertOk();

        $sigExpired = hash('sha512', 'CMP-EXP001'.'202'.'165000.00'.'Mid-server-test-signature-secret');
        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'CMP-EXP001',
            'status_code' => '202',
            'gross_amount' => '165000.00',
            'signature_key' => $sigExpired,
            'transaction_status' => 'expire',
        ])->assertOk();

        $this->assertSame('Checked In', $checkedIn->fresh()->status);
        $this->assertSame('Cancelled', $pending->fresh()->status);
    }

    public function test_status_sync_enforces_ownership_and_updates_from_midtrans_api(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);

        $spot = SpotBooking::create([
            'booking_code' => 'CMP-SYNC01',
            'user_id' => $owner->id,
            'area_code' => 'C',
            'spot_code' => 'C-001',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => $owner->name,
            'whatsapp_number' => '081211112222',
            'guest_count' => 2,
            'spot_price_per_night' => 135000,
            'guest_fee_per_person' => 20000,
            'total_price' => 175000,
            'midtrans_order_id' => 'CMP-SYNC01',
            'status' => 'Pending',
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/CMP-SYNC01/status' => Http::response([
                'status_code' => '200',
                'order_id' => 'CMP-SYNC01',
                'transaction_status' => 'settlement',
                'payment_type' => 'bank_transfer',
            ], 200),
        ]);

        $this->actingAs($other)
            ->postJson(route('midtrans.status'), ['order_id' => 'CMP-SYNC01'])
            ->assertStatus(404);

        $this->actingAs($owner)
            ->postJson(route('midtrans.status'), ['order_id' => 'CMP-SYNC01'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'status' => 'Confirmed',
                'payment_type' => 'bank_transfer',
            ]);

        $this->assertSame('Confirmed', $spot->fresh()->status);
    }

    public function test_spot_only_checkout_without_equipment_proceeds_to_payment_and_midtrans_snap(): void
    {
        $capturedPayload = null;
        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => function ($request) use (&$capturedPayload) {
                $capturedPayload = $request->data();

                return Http::response([
                    'token' => 'snap-spot-only-token',
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-spot-only-token',
                ], 201);
            },
        ]);

        $user = User::factory()->create(['role' => 'user', 'email' => 'spotonly@example.com']);

        $this->actingAs($user)
            ->post(route('guest.booking.checkout'), [
                'customer_name' => 'Farros Althaf',
                'whatsapp_number' => '081297093583',
                'pickup_date' => now()->addDays(2)->toDateString(),
                'return_date' => now()->addDays(4)->toDateString(),
                'pickup_method' => 'delivery',
                'zone_code' => 'A-003',
                'zone_price' => 150000,
                'guest_count' => 5,
                'items_json' => '[]',
            ])
            ->assertRedirect(route('guest.payment.show'));

        $this->actingAs($user)
            ->get(route('guest.payment.show'))
            ->assertOk()
            ->assertSee('Tanpa sewa peralatan tambahan');

        $payRes = $this->actingAs($user)
            ->postJson(route('guest.payment.process'), ['payment_method' => 'midtrans_snap'])
            ->assertOk()
            ->assertJson(['ok' => true, 'snap_token' => 'snap-spot-only-token']);

        $orderId = $payRes->json('order_id');
        $this->assertSame(500000, $capturedPayload['transaction_details']['gross_amount']);
        $this->assertSame(1, SpotBooking::where('midtrans_order_id', $orderId)->count());
        $this->assertSame(0, EquipmentRental::where('midtrans_order_id', $orderId)->count());
    }

    public function test_specific_payment_method_selection_sends_enabled_payments_and_google_pay_secure(): void
    {
        $capturedPayloads = [];
        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => function ($request) use (&$capturedPayloads) {
                $capturedPayloads[] = $request->data();

                return Http::response([
                    'token' => 'snap-token-method-'.count($capturedPayloads),
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/test-'.count($capturedPayloads),
                ], 201);
            },
        ]);

        $user = User::factory()->create(['role' => 'user']);
        $checkoutSession = [
            'area_code' => 'A',
            'area_name' => 'Area Camping A',
            'spot_code' => 'A-003',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'nights' => 1,
            'spot_total' => 150000,
            'guest_total' => 40000,
            'zone_total' => 190000,
            'customer_name' => 'Farros',
            'whatsapp_number' => '081200000000',
            'pickup_date_raw' => now()->addDay()->toDateString(),
            'return_date_raw' => now()->addDays(2)->toDateString(),
            'pickup_date' => now()->addDay()->format('d M Y'),
            'return_date' => now()->addDays(2)->format('d M Y'),
            'pickup_method' => 'basecamp',
            'pickup_method_label' => 'Ambil di Basecamp',
            'items' => [],
            'equipment_subtotal' => 0,
            'delivery_fee' => 0,
            'rental_subtotal' => 0,
            'grand_total' => 190000,
        ];

        $this->actingAs($user)
            ->withSession(['pending_checkout' => $checkoutSession])
            ->get(route('guest.payment.show'))
            ->assertOk()
            ->assertSee('GoPay')
            ->assertSee('BCA Virtual Account')
            ->assertSee('ShopeePay')
            ->assertSee('OVO')
            ->assertSee('DANA')
            ->assertSee('Alfamart')
            ->assertSee('Indomaret')
            ->assertSee('Google Pay')
            ->assertDontSee('Buka Semua Pilihan di Midtrans')
            ->assertDontSee('Akulaku PayLater')
            ->assertDontSee('Kredivo')
            ->assertDontSee('GoPay Later')
            ->assertDontSee('SPayLater');

        $this->actingAs($user)
            ->withSession(['pending_checkout' => $checkoutSession])
            ->postJson(route('guest.payment.process'), ['payment_method' => 'bca_va'])
            ->assertOk();

        $checkoutSession['spot_code'] = 'A-004';
        $this->actingAs($user)
            ->withSession(['pending_checkout' => $checkoutSession])
            ->postJson(route('guest.payment.process'), ['payment_method' => 'google_pay'])
            ->assertOk();

        $this->assertSame(['bca_va'], $capturedPayloads[0]['enabled_payments']);
        $this->assertArrayNotHasKey('credit_card', $capturedPayloads[0]);

        $this->assertSame(['google_pay'], $capturedPayloads[1]['enabled_payments']);
        $this->assertSame(['secure' => true], $capturedPayloads[1]['credit_card']);
    }

    public function test_spot_booking_detail_displays_payment_proof_receipt_and_linked_rental(): void
    {
        $owner = User::factory()->create(['role' => 'user', 'status' => 'active']);

        $spot = SpotBooking::create([
            'booking_code' => 'CMP-RCPT01',
            'user_id' => $owner->id,
            'area_code' => 'A',
            'spot_code' => 'A-003',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'duration_nights' => 2,
            'customer_name' => 'Farros Althaf',
            'whatsapp_number' => '081297093583',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 380000,
            'payment_method' => 'cimb_va',
            'midtrans_order_id' => 'CMP-RCPT01',
            'midtrans_transaction_status' => 'settlement',
            'midtrans_payment_type' => 'bank_transfer',
            'paid_at' => now(),
            'status' => 'Confirmed',
        ]);

        EquipmentRental::create([
            'rental_code' => 'RNT-RCPT01',
            'user_id' => $owner->id,
            'zone_code' => 'A-003',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 2,
            'customer_name' => 'Farros Althaf',
            'whatsapp_number' => '081297093583',
            'pickup_date' => now()->addDay()->toDateString(),
            'return_date' => now()->addDays(3)->toDateString(),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [['id' => 'tenda', 'name' => 'Tenda Dome 4P', 'price' => 50000, 'qty' => 1]],
            'equipment_subtotal' => 100000,
            'zone_total' => 380000,
            'grand_total' => 480000,
            'payment_method' => 'cimb_va',
            'midtrans_order_id' => 'CMP-RCPT01',
            'midtrans_transaction_status' => 'settlement',
            'midtrans_payment_type' => 'bank_transfer',
            'paid_at' => now(),
            'status' => 'Confirmed',
        ]);

        $this->actingAs($owner)
            ->get(route('booking.show', $spot->booking_code))
            ->assertOk()
            ->assertSee('Informasi Tempat &amp; Jadwal', false)
            ->assertSee('Data Pemesan')
            ->assertSee('Rincian Biaya')
            ->assertSee('Bukti Transaksi')
            ->assertSee('Pembayaran Berhasil')
            ->assertSee('CAMPEASE')
            ->assertSee('CIMB Niaga VA')
            ->assertSee('/images/payments/cimb.png')
            ->assertSee('CMP-RCPT01')
            ->assertSee('Settlement (Berhasil)')
            ->assertSee('Tenda Dome 4P')
            ->assertSee('480.000')
            ->assertSee('Download PNG')
            ->assertDontSee('Cetak Bukti');
    }
}
