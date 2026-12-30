<?php

namespace Tests\Feature;

use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CatalogDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_hides_map_and_shows_empty_states_when_database_is_empty(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('images/camping-map.jpg')
            ->assertSee('Belum ada data galeri camping yang tersedia')
            ->assertSee('Belum ada peralatan camping yang tersedia')
            ->assertDontSee('Kompor Camping Lipat')
            ->assertDontSee('Sleeping Bag Polar')
            ->assertDontSee('4.8 (128)');
    }

    public function test_booking_exposes_all_25_camping_zones_and_allows_input_on_map(): void
    {
        $user = User::create([
            'name' => 'Penyewa Uji',
            'email' => 'uji@example.com',
            'phone' => '081234567890',
            'role' => 'user',
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => Hash::make('Secret123!'),
        ]);

        $response = $this->actingAs($user)->get('/booking')->assertOk();
        $response->assertSee('images/camping-map.jpg', false)
            ->assertSee('id="spot-hover-preview"', false)
            ->assertSee('bindSpotHoverPreview', false)
            ->assertSee('id="date-range-popover"', false)
            ->assertSee('id="guests-picker-popover"', false)
            ->assertSee('Kapasitas maksimal 3 orang dewasa dalam 1 tenda')
            ->assertSee('zona-e-1.jpg', false);

        foreach (['A', 'B', 'C', 'D', 'E'] as $area) {
            $response->assertSee("Area Camping {$area}");
            for ($i = 1; $i <= 5; $i++) {
                $code = sprintf('%s-%03d', $area, $i);
                $response->assertSee($code);
            }
        }

        $response->assertSee('Belum ada peralatan camping tersedia')
            ->assertDontSee('Kompor Camping Lipat')
            ->assertDontSee('4.8 (128)');

        $rejected = $this->actingAs($user)->post('/booking-tempat', [
            'spot_code' => 'B-004',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Penyewa Uji',
            'whatsapp_number' => '081234567890',
            'adult_count' => 4,
            'child_count' => 0,
        ]);
        $rejected->assertSessionHasErrors('adult_count');

        $bookRes = $this->actingAs($user)->post('/booking-tempat', [
            'spot_code' => 'B-004',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Penyewa Uji',
            'whatsapp_number' => '081234567890',
            'adult_count' => 3,
            'child_count' => 1,
        ]);

        $bookRes->assertRedirect(route('guest.booking'));
        $bookRes->assertSessionHas('pending_spot_draft.spot_code', 'B-004');
        $bookRes->assertSessionHas('pending_spot_draft.adult_count', 3);
        $bookRes->assertSessionHas('pending_spot_draft.guest_count', 4);
    }

    public function test_home_catalog_renders_camping_a_to_d_gallery_cards_with_modal_and_real_equipment(): void
    {
        foreach (['A', 'B', 'C', 'D', 'E'] as $area) {
            CampingSpot::create([
                'area_code' => $area,
                'area_name' => "Area Camping {$area}",
                'area_subtitle' => "Panorama {$area}",
                'code' => "{$area}-001",
                'price_per_night' => 150000,
                'status' => 'available',
                'pos_x' => 50,
                'pos_y' => 50,
            ]);
        }

        Equipment::create([
            'code' => 'EQ-99',
            'slug' => 'lentera-gunung-pro',
            'name' => 'Lentera Gunung Pro',
            'category' => 'Penerangan',
            'specs' => 'Baterai 24 Jam',
            'price_per_day' => 65000,
            'total_stock' => 12,
            'rented_stock' => 2,
            'damaged_stock' => 0,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('images/camping-map.jpg')
            ->assertSee('Camping A')
            ->assertSee('Camping B')
            ->assertSee('Camping C')
            ->assertSee('Camping D')
            ->assertDontSee('Camping E')
            ->assertSee('openZoneGalleryModal', false)
            ->assertSee('id="zone-gallery-modal"', false)
            ->assertSee('images/gallery/zona-a/zona-a-1.jpg', false)
            ->assertSee('zona-a-4.jpg', false)
            ->assertSee('images/gallery/zona-b/zona-b-1.jpg', false)
            ->assertSee('zona-b-4.jpg', false)
            ->assertSee('images/gallery/zona-c/zona-c-1.jpg', false)
            ->assertSee('zona-c-4.jpg', false)
            ->assertSee('images/gallery/zona-d/zona-d-1.jpg', false)
            ->assertSee('zona-d-4.jpg', false)
            ->assertSee('4 Foto')
            ->assertSee('Lentera Gunung Pro')
            ->assertSee('Penerangan')
            ->assertSee('Stok: 10')
            ->assertSee('Rp 65.000')
            ->assertDontSee('Kompor Camping Lipat');
    }
}
