<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\Booking;
use App\Models\ExtensionRequest;
use App\Models\Location;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampEaseIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected User $user;
    protected Location $location;
    protected AccommodationCategory $category;
    protected Accommodation $accommodation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'phone' => '0811111111',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $this->staff = User::create([
            'name' => 'Staff Test',
            'email' => 'staff@test.com',
            'phone' => '0822222222',
            'role' => 'staff',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $this->user = User::create([
            'name' => 'User Test',
            'email' => 'user@test.com',
            'phone' => '0833333333',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $this->location = Location::create([
            'name' => 'Lembang Test Highland',
            'slug' => 'lembang-test-highland',
            'address' => 'Jl. Lembang No. 123',
            'status' => 'active',
        ]);

        $this->category = AccommodationCategory::create([
            'name' => 'Glamping Tent',
            'slug' => 'glamping-tent',
        ]);

        $this->accommodation = Accommodation::create([
            'location_id' => $this->location->id,
            'category_id' => $this->category->id,
            'name' => 'Sunrise Safari Test Tent',
            'slug' => 'sunrise-safari-test-tent',
            'capacity' => 4,
            'price_per_night' => 500000,
            'stock' => 1, // Only 1 stock unit to strictly test date collision!
            'check_in_time' => '14:00',
            'check_out_time' => '12:00',
            'status' => 'available',
        ]);
    }

    /**
     * 1. Test registration & login.
     */
    public function test_user_can_register_and_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Visitor',
            'email' => 'new@visitor.com',
            'phone' => '0899999999',
            'address' => 'Jakarta Barat',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('guest.home'));
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect(route('guest.home'));
        $this->assertGuest();

        // Login
        $loginRes = $this->post('/login', [
            'email' => 'new@visitor.com',
            'password' => 'secret123',
        ]);
        $loginRes->assertRedirect(route('guest.home'));
        $this->assertAuthenticated();
    }

    /**
     * 2. Test Role Middleware access restrictions.
     */
    public function test_role_access_control(): void
    {
        // User cannot access admin dashboard (403)
        $this->actingAs($this->user);
        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/staff/dashboard')->assertStatus(403);

        // Staff can access staff dashboard
        $this->actingAs($this->staff);
        $this->get('/staff/dashboard')->assertStatus(200);
        $this->get('/admin/dashboard')->assertStatus(403);

        // Admin can access admin & staff dashboards
        $this->actingAs($this->admin);
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/staff/dashboard')->assertStatus(200);
    }

    /**
     * 3. Test Booking creation and automatic price calculation.
     */
    public function test_booking_creation_and_price_calculation(): void
    {
        $this->actingAs($this->user);

        $checkIn = Carbon::now()->addDays(5)->format('Y-m-d');
        $checkOut = Carbon::now()->addDays(8)->format('Y-m-d'); // 3 nights

        $response = $this->post("/booking/{$this->accommodation->slug}", [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_count' => 3,
            'payment_method' => 'Bank Transfer BCA',
            'phone' => '0833333333',
            'notes' => 'Tolong sediakan matras ekstra.',
        ]);

        $booking = Booking::first();
        $this->assertNotNull($booking);
        $response->assertRedirect(route('booking.show', $booking->booking_code));

        $this->assertEquals(3, $booking->nights_count);
        $this->assertEquals(1500000, $booking->total_price); // 3 nights * 500.000
        $this->assertEquals('Menunggu Pembayaran', $booking->booking_status);
        $this->assertNotNull($booking->payment);
        $this->assertEquals('Unpaid', $booking->payment->payment_status);
    }

    /**
     * 4. Test Date Collision (double booking prevention).
     */
    public function test_prevents_overlapping_double_booking(): void
    {
        // First booking for day 10 to day 13
        $checkIn1 = Carbon::now()->addDays(10)->format('Y-m-d');
        $checkOut1 = Carbon::now()->addDays(13)->format('Y-m-d');

        Booking::create([
            'user_id' => $this->user->id,
            'accommodation_id' => $this->accommodation->id,
            'booking_code' => 'CE-TEST-001',
            'check_in' => $checkIn1,
            'check_out' => $checkOut1,
            'guest_count' => 2,
            'total_price' => 1500000,
            'booking_status' => 'Confirmed',
        ]);

        $this->actingAs($this->user);

        // Attempt second booking overlapping with first booking (Day 11 to 14)
        $checkIn2 = Carbon::now()->addDays(11)->format('Y-m-d');
        $checkOut2 = Carbon::now()->addDays(14)->format('Y-m-d');

        $response = $this->post("/booking/{$this->accommodation->slug}", [
            'check_in' => $checkIn2,
            'check_out' => $checkOut2,
            'guest_count' => 2,
            'payment_method' => 'Bank Transfer BCA',
            'phone' => '0833333333',
        ]);

        // Must fail with error session because stock is 1 and date overlaps
        $response->assertSessionHas('error');
        $this->assertEquals(1, Booking::count()); // No new booking created!
    }

    /**
     * 5. Test Payment proof upload & Staff verification.
     */
    public function test_payment_proof_upload_and_staff_approval(): void
    {
        Storage::fake('public');

        $booking = Booking::create([
            'user_id' => $this->user->id,
            'accommodation_id' => $this->accommodation->id,
            'booking_code' => 'CE-PAY-001',
            'check_in' => Carbon::now()->addDays(20)->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(22)->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 1000000,
            'booking_status' => 'Menunggu Pembayaran',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'Bank Transfer BCA',
            'payment_amount' => 1000000,
            'payment_status' => 'Unpaid',
        ]);

        // User uploads payment proof
        $this->actingAs($this->user);
        $file = UploadedFile::fake()->image('bukti_transfer.jpg');
        $this->post("/my-bookings/{$booking->id}/payment", [
            'payment_proof' => $file,
        ])->assertSessionHas('success');

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals('Menunggu Verifikasi', $booking->booking_status);
        $this->assertEquals('Waiting Verification', $payment->payment_status);

        // Staff approves payment
        $this->actingAs($this->staff);
        $this->post("/staff/payments/{$payment->id}/verify", [
            'payment_status' => 'Paid',
        ])->assertSessionHas('success');

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals('Confirmed', $booking->booking_status);
        $this->assertEquals('Paid', $payment->payment_status);
    }

    /**
     * 6. Test Check-in and Check-out flow.
     */
    public function test_check_in_and_check_out_flow(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'accommodation_id' => $this->accommodation->id,
            'booking_code' => 'CE-INOUT-001',
            'check_in' => Carbon::today()->format('Y-m-d'),
            'check_out' => Carbon::tomorrow()->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 500000,
            'booking_status' => 'Confirmed',
        ]);

        $this->actingAs($this->staff);

        // Process Check-in
        $this->post("/staff/check-in/{$booking->id}")->assertSessionHas('success');
        $booking->refresh();
        $this->assertEquals('Checked In', $booking->booking_status);
        $this->assertNotNull($booking->check_in_at);

        // Process Check-out
        $this->post("/staff/check-out/{$booking->id}")->assertSessionHas('success');
        $booking->refresh();
        $this->assertEquals('Checked Out', $booking->booking_status);
        $this->assertNotNull($booking->check_out_at);
    }

    /**
     * 7. Test Stay Extension Request & Staff Approval.
     */
    public function test_stay_extension_request_and_approval(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'accommodation_id' => $this->accommodation->id,
            'booking_code' => 'CE-EXT-001',
            'check_in' => Carbon::today()->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 1000000,
            'booking_status' => 'Checked In',
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'Bank Transfer BCA',
            'payment_amount' => 1000000,
            'payment_status' => 'Paid',
        ]);

        // User submits extension request for 1 extra day
        $this->actingAs($this->user);
        $newCheckOut = Carbon::now()->addDays(3)->format('Y-m-d');
        $this->post("/my-bookings/{$booking->id}/extend", [
            'new_check_out' => $newCheckOut,
        ])->assertSessionHas('success');

        $ext = ExtensionRequest::first();
        $this->assertNotNull($ext);
        $this->assertEquals(500000, $ext->additional_price);
        $this->assertEquals('Pending', $ext->status);

        // Staff approves extension
        $this->actingAs($this->staff);
        $this->post("/staff/extensions/{$ext->id}/verify", [
            'status' => 'Approved',
        ])->assertSessionHas('success');

        $booking->refresh();
        $ext->refresh();
        $this->assertEquals('Approved', $ext->status);
        $this->assertEquals($newCheckOut, $booking->check_out->format('Y-m-d'));
        $this->assertEquals(1500000, $booking->total_price);
    }

    /**
     * 8. Test Review submission after checkout.
     */
    public function test_user_can_submit_review_after_checkout(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'accommodation_id' => $this->accommodation->id,
            'booking_code' => 'CE-REV-001',
            'check_in' => Carbon::now()->subDays(3)->format('Y-m-d'),
            'check_out' => Carbon::now()->subDay()->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 1000000,
            'booking_status' => 'Checked Out',
        ]);

        $this->actingAs($this->user);

        $response = $this->post("/my-bookings/{$booking->id}/review", [
            'rating' => 5,
            'comment' => 'Tempat glamping sangat bersih, udara dingin dan api unggunnya hangat!',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', [
            'user_id' => $this->user->id,
            'booking_id' => $booking->id,
            'rating' => 5,
        ]);
    }
}
