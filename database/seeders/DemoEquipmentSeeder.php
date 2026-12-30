<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class DemoEquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'code' => 'EQ-001',
                'slug' => 'tenda-camping-dome-4-orang',
                'name' => 'Tenda Camping Dome 4 Orang',
                'category' => 'Tenda & Shelter',
                'specs' => 'Double layer tahan air, frame fiberglass, mudah dipasang',
                'price_per_day' => 75000,
                'total_stock' => 8,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/tenda-dome.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-002',
                'slug' => 'sleeping-bag-polar-tebal',
                'name' => 'Sleeping Bag Polar Tebal',
                'category' => 'Alat Tidur',
                'specs' => 'Bahan polar hangat, ringan, cocok suhu pegunungan',
                'price_per_day' => 25000,
                'total_stock' => 15,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/sleeping-bag.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-003',
                'slug' => 'matras-camping-foil',
                'name' => 'Matras Camping Foil',
                'category' => 'Alat Tidur',
                'specs' => 'Lapisan aluminium foil anti lembap, gulung ringkas',
                'price_per_day' => 15000,
                'total_stock' => 15,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/matras-foil.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-004',
                'slug' => 'kompor-camping-portable',
                'name' => 'Kompor Camping Portable',
                'category' => 'Masak & Logistik',
                'specs' => 'Kompor lipat angin stabil, include tas penyimpanan',
                'price_per_day' => 30000,
                'total_stock' => 10,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/kompor-camping.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-005',
                'slug' => 'nesting-cooking-set',
                'name' => 'Nesting Cooking Set',
                'category' => 'Masak & Logistik',
                'specs' => 'Panci, wajan, teko aluminium anodized, anti lengket',
                'price_per_day' => 35000,
                'total_stock' => 10,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/nesting-set.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-006',
                'slug' => 'lampu-lentera-led-camping',
                'name' => 'Lampu Lentera LED Camping',
                'category' => 'Penerangan & Furnitur',
                'specs' => 'Rechargeable USB, 3 mode cahaya, tahan hingga 10 jam',
                'price_per_day' => 20000,
                'total_stock' => 12,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/lampu-camping.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-007',
                'slug' => 'kursi-lipat-outdoor',
                'name' => 'Kursi Lipat Outdoor',
                'category' => 'Penerangan & Furnitur',
                'specs' => 'Rangka aluminium kokoh, kain oxford, beban maks 120 kg',
                'price_per_day' => 20000,
                'total_stock' => 12,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/kursi-lipat.jpg',
                'is_active' => true,
            ],
            [
                'code' => 'EQ-008',
                'slug' => 'meja-lipat-camping',
                'name' => 'Meja Lipat Camping',
                'category' => 'Penerangan & Furnitur',
                'specs' => 'Permukaan anti air, lipat ringkas dalam tas jinjing',
                'price_per_day' => 40000,
                'total_stock' => 6,
                'rented_stock' => 0,
                'damaged_stock' => 0,
                'image' => '/images/equipment/meja-lipat.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Equipment::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
