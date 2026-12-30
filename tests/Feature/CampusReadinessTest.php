<?php

namespace Tests\Feature;

use App\Mail\PaymentConfirmationMail;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Models\User;
use App\Services\QrCodeService;
use Database\Seeders\DemoEquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CampusReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.midtrans.server_key', 'SB-Mid-server-test-key');
        config()->set('services.midtrans.client_key', 'Mid-client-test-key');
        config()->set('services.midtrans.signature_key', 'Mid-server-test-sig');
        config()->set('services.midtrans.is_production', false);
    }

    public function test_expire_pending_command_confirms_paid_and_cancels_expired_orders(): void
    {
        Mail::fake();

        $user = User::factory()->create(['role' => 'user', 'status' => 'active', 'email' => 'camper@example.com']);

        $paidLate = SpotBooking::create([
            'booking_code' => 'CMP-LATEOK',
            'user_id' => $user->id,
            'area_code' => 'A',
            'spot_code' => 'A-001',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Late Paid',
            'whatsapp_number' => '081200000001',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'midtrans_order_id' => 'CMP-LATEOK',
            'status' => 'Pending',
        ]);
        $paidLate->forceFill(['created_at' => now()->subMinutes(25)])->saveQuietly();

        $expired = SpotBooking::create([
            'booking_code' => 'CMP-EXPPEN',
            'user_id' => $user->id,
            'area_code' => 'A',
            'spot_code' => 'A-002',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Expired Guest',
            'whatsapp_number' => '081200000002',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'midtrans_order_id' => 'CMP-EXPPEN',
            'status' => 'Pending',
        ]);
        $expired->forceFill(['created_at' => now()->subMinutes(30)])->saveQuietly();

        $expiredRental = EquipmentRental::create([
            'rental_code' => 'RNT-EXPPEN',
            'user_id' => $user->id,
            'zone_code' => 'A-002',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 1,
            'customer_name' => 'Expired Guest',
            'whatsapp_number' => '081200000002',
            'pickup_date' => now()->addDays(2)->toDateString(),
            'return_date' => now()->addDays(3)->toDateString(),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [['id' => 'tenda-dome', 'name' => 'Tenda', 'price' => 50000, 'qty' => 1]],
            'equipment_subtotal' => 50000,
            'zone_total' => 190000,
            'grand_total' => 240000,
            'midtrans_order_id' => 'CMP-EXPPEN',
            'status' => 'Pending',
        ]);
        $expiredRental->forceFill(['created_at' => now()->subMinutes(30)])->saveQuietly();

        $fresh = SpotBooking::create([
            'booking_code' => 'CMP-FRESH1',
            'user_id' => $user->id,
            'area_code' => 'A',
            'spot_code' => 'A-003',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Fresh Guest',
            'whatsapp_number' => '081200000003',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'midtrans_order_id' => 'CMP-FRESH1',
            'status' => 'Pending',
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/CMP-LATEOK/status' => Http::response([
                'status_code' => '200',
                'order_id' => 'CMP-LATEOK',
                'transaction_status' => 'settlement',
                'payment_type' => 'qris',
            ], 200),
            'api.sandbox.midtrans.com/v2/CMP-EXPPEN/status' => Http::response([
                'status_code' => '201',
                'order_id' => 'CMP-EXPPEN',
                'transaction_status' => 'pending',
            ], 200),
        ]);

        $this->artisan('bookings:expire-pending --minutes=20')->assertSuccessful();

        $this->assertSame('Confirmed', $paidLate->fresh()->status);
        $this->assertNotNull($paidLate->fresh()->confirmation_sent_at);
        $this->assertSame('Cancelled', $expired->fresh()->status);
        $this->assertSame('Cancelled', $expiredRental->fresh()->status);
        $this->assertSame('Pending', $fresh->fresh()->status);

        Mail::assertSent(PaymentConfirmationMail::class, 1);
    }

    public function test_equipment_stock_validation_checks_rental_date_overlap(): void
    {
        $user = User::factory()->create(['role' => 'user', 'status' => 'active']);

        Equipment::create([
            'code' => 'EQ-TST',
            'slug' => 'tenda-uji',
            'name' => 'Tenda Uji',
            'category' => 'Tenda & Shelter',
            'price_per_day' => 50000,
            'total_stock' => 3,
            'rented_stock' => 0,
            'damaged_stock' => 1,
            'is_active' => true,
        ]);

        EquipmentRental::create([
            'rental_code' => 'RNT-EXIST',
            'user_id' => $user->id,
            'zone_code' => 'A-001',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 2,
            'customer_name' => 'Renter 1',
            'whatsapp_number' => '081200000010',
            'pickup_date' => now()->addDays(10)->toDateString(),
            'return_date' => now()->addDays(12)->toDateString(),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [['id' => 'tenda-uji', 'name' => 'Tenda Uji', 'price' => 50000, 'qty' => 2]],
            'equipment_subtotal' => 200000,
            'zone_total' => 380000,
            'grand_total' => 580000,
            'status' => 'Confirmed',
        ]);

        // Non-overlapping range allows renting both usable units.
        $this->actingAs($user)
            ->post(route('guest.booking.checkout'), [
                'customer_name' => 'Renter 2',
                'whatsapp_number' => '081200000011',
                'pickup_date' => now()->addDays(2)->toDateString(),
                'return_date' => now()->addDays(4)->toDateString(),
                'pickup_method' => 'basecamp',
                'zone_code' => 'A-002',
                'zone_price' => 150000,
                'guest_count' => 2,
                'items_json' => json_encode([['id' => 'tenda-uji', 'qty' => 2]]),
            ])
            ->assertRedirect(route('guest.payment.show'));

        // Same-day handoff (returns day 10 when existing starts day 10) also succeeds.
        $this->actingAs($user)
            ->post(route('guest.booking.checkout'), [
                'customer_name' => 'Renter 3',
                'whatsapp_number' => '081200000012',
                'pickup_date' => now()->addDays(8)->toDateString(),
                'return_date' => now()->addDays(10)->toDateString(),
                'pickup_method' => 'basecamp',
                'zone_code' => 'A-003',
                'zone_price' => 150000,
                'guest_count' => 2,
                'items_json' => json_encode([['id' => 'tenda-uji', 'qty' => 2]]),
            ])
            ->assertRedirect(route('guest.payment.show'));

        // Overlapping range (day 11 -> day 13) rejects even 1 unit because 2/2 usable units are booked.
        $this->actingAs($user)
            ->post(route('guest.booking.checkout'), [
                'customer_name' => 'Renter 4',
                'whatsapp_number' => '081200000013',
                'pickup_date' => now()->addDays(11)->toDateString(),
                'return_date' => now()->addDays(13)->toDateString(),
                'pickup_method' => 'basecamp',
                'zone_code' => 'A-004',
                'zone_price' => 150000,
                'guest_count' => 2,
                'items_json' => json_encode([['id' => 'tenda-uji', 'qty' => 1]]),
            ])
            ->assertSessionHas('error');
    }

    public function test_confirmation_email_is_idempotent_and_qr_check_in_flow_works(): void
    {
        Mail::fake();

        $guest = User::factory()->create(['role' => 'user', 'status' => 'active', 'email' => 'guest-qr@example.com']);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'active']);

        CampingSpot::create([
            'code' => 'A-005',
            'area_code' => 'A',
            'area_name' => 'Area Camping A',
            'subtitle' => 'Sunrise Ridge',
            'price_per_night' => 150000,
            'pos_x' => 78.0,
            'pos_y' => 23.0,
            'status' => 'available',
        ]);

        $spot = SpotBooking::create([
            'booking_code' => 'CMP-QRTEST',
            'user_id' => $guest->id,
            'area_code' => 'A',
            'spot_code' => 'A-005',
            'check_in' => now()->toDateString(),
            'check_out' => now()->addDay()->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'QR Camper',
            'whatsapp_number' => '081299990000',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'payment_method' => 'other_qris',
            'midtrans_order_id' => 'CMP-QRTEST',
            'status' => 'Pending',
        ]);

        $sig = hash('sha512', 'CMP-QRTEST'.'200'.'190000.00'.'Mid-server-test-sig');
        $payload = [
            'order_id' => 'CMP-QRTEST',
            'status_code' => '200',
            'gross_amount' => '190000.00',
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ];

        // First and duplicate webhooks send confirmation email exactly once.
        $this->postJson(route('midtrans.notification'), $payload)->assertOk();
        $this->postJson(route('midtrans.notification'), $payload)->assertOk();
        Mail::assertSent(PaymentConfirmationMail::class, 1);

        // Signed QR PNG image rejects bad signature and returns valid PNG on valid signature.
        $qrService = app(QrCodeService::class);
        $this->get(route('booking.qr-image', ['code' => 'CMP-QRTEST', 'sig' => 'bad']))->assertStatus(403);
        $pngRes = $this->get($qrService->signedPngUrl('CMP-QRTEST'))->assertOk();
        $this->assertSame('image/png', $pngRes->headers->get('Content-Type'));
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $pngRes->getContent());

        // Guest detail page displays QR Check-In card.
        $this->actingAs($guest)
            ->get(route('booking.show', 'CMP-QRTEST'))
            ->assertOk()
            ->assertSee('QR Code Check-In');

        // Regular guest cannot access staff QR verification endpoint.
        $this->actingAs($guest)
            ->get(route('checkin.qr.verify', 'CMP-QRTEST'))
            ->assertStatus(403);

        // Staff scans QR -> views verification card -> confirms check-in.
        $this->actingAs($staff)
            ->get(route('checkin.qr.verify', 'CMP-QRTEST'))
            ->assertOk()
            ->assertSee('QR Camper')
            ->assertSee('Konfirmasi Check-In Sekarang');

        $this->actingAs($staff)
            ->post(route('checkin.qr.confirm', 'CMP-QRTEST'))
            ->assertSessionHas('success');

        $this->assertSame('Checked In', $spot->fresh()->status);
        $this->assertSame('occupied', CampingSpot::where('code', 'A-005')->value('status'));
    }

    public function test_demo_equipment_seeder_and_info_page(): void
    {
        $this->seed(DemoEquipmentSeeder::class);
        $this->assertSame(8, Equipment::count());
        foreach (Equipment::all() as $eq) {
            $this->assertFileExists(public_path(ltrim($eq->image, '/')));
        }

        $this->get(route('guest.info'))
            ->assertOk()
            ->assertSee('Syarat Pembatalan &amp; Refund', false)
            ->assertSee('Aturan Camping Gunung Lestari')
            ->assertSee('Pertanyaan yang Sering Diajukan (FAQ)')
            ->assertSee('Chat WhatsApp CS')
            ->assertSee('wa.me/6281234567890');
    }
}
