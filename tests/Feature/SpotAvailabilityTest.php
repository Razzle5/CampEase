<?php

namespace Tests\Feature;

use App\Models\CampingSpot;
use App\Models\SpotBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpotAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_future_booking_does_not_block_spot_today_or_on_non_overlapping_dates(): void
    {
        $user = User::factory()->create(['role' => 'user', 'status' => 'active']);

        CampingSpot::create([
            'code' => 'A-002',
            'area_code' => 'A',
            'area_name' => 'Area Camping A',
            'subtitle' => 'Sunrise Ridge',
            'price_per_night' => 150000,
            'pos_x' => 73.5,
            'pos_y' => 18.0,
            'status' => 'available',
        ]);

        // Booked next month (30 to 32 days ahead).
        $bookedIn = now()->addDays(30)->toDateString();
        $bookedOut = now()->addDays(32)->toDateString();

        SpotBooking::create([
            'booking_code' => 'CMP-NEXTMO',
            'user_id' => $user->id,
            'area_code' => 'A',
            'spot_code' => 'A-002',
            'check_in' => $bookedIn,
            'check_out' => $bookedOut,
            'duration_nights' => 2,
            'customer_name' => 'Tamu Bulan Depan',
            'whatsapp_number' => '081200000001',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 380000,
            'status' => 'Confirmed',
        ]);

        // Tonight is NOT occupied, and booking dates are passed to the map/calendar JS.
        $this->actingAs($user)
            ->get(route('guest.booking'))
            ->assertOk()
            ->assertSee('SPOT_SCHEDULES', false)
            ->assertSee($bookedIn, false)
            ->assertSee($bookedOut, false)
            ->assertDontSee('cdn.tailwindcss.com', false);

        // Non-overlapping booking (today -> +2 days) MUST succeed.
        $this->actingAs($user)
            ->post(route('guest.spot-booking.store'), [
                'spot_code' => 'A-002',
                'check_in' => now()->addDays(2)->toDateString(),
                'check_out' => now()->addDays(4)->toDateString(),
                'customer_name' => 'Tamu Minggu Ini',
                'whatsapp_number' => '081200000002',
                'adult_count' => 2,
                'child_count' => 0,
            ])
            ->assertRedirect(route('guest.booking'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('pending_spot_draft.spot_code', 'A-002');

        // Same-day handoff (check-out on bookedIn) MUST succeed.
        $this->actingAs($user)
            ->post(route('guest.spot-booking.store'), [
                'spot_code' => 'A-002',
                'check_in' => now()->addDays(28)->toDateString(),
                'check_out' => $bookedIn,
                'customer_name' => 'Tamu Sebelumnya',
                'whatsapp_number' => '081200000003',
                'adult_count' => 2,
                'child_count' => 0,
            ])
            ->assertRedirect(route('guest.booking'))
            ->assertSessionMissing('error');

        // Overlapping booking (day 31 -> day 33) MUST be rejected.
        $this->actingAs($user)
            ->post(route('guest.spot-booking.store'), [
                'spot_code' => 'A-002',
                'check_in' => now()->addDays(31)->toDateString(),
                'check_out' => now()->addDays(33)->toDateString(),
                'customer_name' => 'Tamu Bentrok',
                'whatsapp_number' => '081200000004',
                'adult_count' => 2,
                'child_count' => 0,
            ])
            ->assertSessionHas('error');
    }

    public function test_layouts_do_not_load_tailwind_cdn(): void
    {
        $this->get(route('guest.home'))
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com', false);

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com', false);

        $staff = User::factory()->create(['role' => 'staff', 'status' => 'active']);
        $this->actingAs($staff)
            ->get(route('staff.dashboard'))
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com', false);
    }
}
