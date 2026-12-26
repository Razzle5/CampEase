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

    public function test_home_and_booking_show_no_dummy_cards_or_spots_when_database_is_empty(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Denah area camping belum tersedia')
            ->assertSee('Belum ada peralatan camping yang tersedia')
            ->assertDontSee('Kompor Camping Lipat')
            ->assertDontSee('Sleeping Bag Polar')
            ->assertDontSee('4.8 (128)')
            ->assertDontSee('A-001');

        $user = User::create([
            'name' => 'Penyewa Uji',
            'email' => 'uji@example.com',
            'phone' => '081234567890',
            'role' => 'user',
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => Hash::make('Secret123!'),
        ]);

        $this->actingAs($user)
            ->get('/booking')
            ->assertOk()
            ->assertSee('Denah Area Camping Belum Tersedia')
            ->assertSee('Belum ada peralatan camping tersedia')
            ->assertDontSee('Kompor Camping Lipat')
            ->assertDontSee('4.8 (128)');
    }

    public function test_home_catalog_renders_real_map_spots_and_real_equipment_from_database(): void
    {
        CampingSpot::create([
            'area_code' => 'A',
            'area_name' => 'Camping A',
            'area_subtitle' => 'Sunrise Ridge',
            'code' => 'A-001',
            'price_per_night' => 175000,
            'status' => 'available',
            'pos_x' => 73.2,
            'pos_y' => 18.0,
        ]);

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
            ->assertSee('Camping A')
            ->assertSee('A-001')
            ->assertSee('Rp 175.000 / malam')
            ->assertSee('Lentera Gunung Pro')
            ->assertSee('Penerangan')
            ->assertSee('Stok: 10')
            ->assertSee('Rp 65.000')
            ->assertDontSee('Kompor Camping Lipat');
    }
}
