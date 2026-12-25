<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\AccommodationImage;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\ExtensionRequest;
use App\Models\Facility;
use App\Models\Location;
use App\Models\Payment;
use App\Models\RentalFine;
use App\Models\Review;
use App\Models\SpotBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $adminPassword = env('ADMIN_DEFAULT_PASSWORD', 'password');
        $admin = User::firstOrCreate(['email' => 'admin@campease.com'], [
            'name' => 'Admin CampEase',
            'phone' => '081234567890',
            'address' => 'Jl. Pinus Bukit No. 1, Lembang, Bandung',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make($adminPassword),
        ]);

        $staff = User::firstOrCreate(['email' => 'petugas@campease.com'], [
            'name' => 'Rian Petugas Camp',
            'phone' => '081298765432',
            'address' => 'Dusun Cikole RT 02/05, Lembang',
            'role' => 'staff',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $user1 = User::firstOrCreate(['email' => 'pengunjung@gmail.com'], [
            'name' => 'Budi Santoso',
            'phone' => '085678901234',
            'address' => 'Jl. Tebet Barat Raya No. 45, Jakarta Selatan',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::firstOrCreate(['email' => 'siti@gmail.com'], [
            'name' => 'Siti Rahmawati',
            'phone' => '087812345678',
            'address' => 'Jl. Dipati Ukur No. 88, Bandung',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate(['email' => 'user1@gmail.com'], [
            'name' => 'User 1',
            'phone' => '081234567891',
            'address' => 'Bandung, Jawa Barat',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('user123132'),
        ]);

        // 2. Locations
        $loc1 = Location::create([
            'name' => 'Bukit Bintang Highland',
            'slug' => 'bukit-bintang-highland',
            'description' => 'Kawasan perkemahan premium di ketinggian 1.450 mdpl dengan panorama lembah kota Bandung berkabut di pagi hari dan gemerlap lampu malam yang mempesona.',
            'address' => 'Jl. Kolonel Masturi Km. 9, Lembang, Kabupaten Bandung Barat',
            'latitude' => -6.812345,
            'longitude' => 107.612345,
            'main_image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=1200&q=80',
            'status' => 'active',
        ]);

        $loc2 = Location::create([
            'name' => 'Pinus Asri Mountain Valley',
            'slug' => 'pinus-asri-mountain-valley',
            'description' => 'Suasana asri di tengah rindangnya hutan pinus alami Kota Wisata Batu dengan udara sejuk pegunungan serta gemericik aliran sungai jernih.',
            'address' => 'Kawasan Hutan Lindung Songgoriti, Kota Batu, Jawa Timur',
            'latitude' => -7.865432,
            'longitude' => 112.512345,
            'main_image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=80',
            'status' => 'active',
        ]);

        $loc3 = Location::create([
            'name' => 'Puncak Lembah Halimun',
            'slug' => 'puncak-lembah-halimun',
            'description' => 'Spot camping eksklusif dengan view megah Gunung Salak dan kabut pagi nan dramatis. Cocok untuk healing keluarga dan komunitas pecinta alam.',
            'address' => 'Kecamatan Pamijahan, Kawasan TN Gunung Halimun Salak, Bogor',
            'latitude' => -6.701234,
            'longitude' => 106.691234,
            'main_image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1200&q=80',
            'status' => 'active',
        ]);

        $loc4 = Location::create([
            'name' => 'Kintamani Eco Sunrise Park',
            'slug' => 'kintamani-eco-sunrise-park',
            'description' => 'Camping di bibir kaldera Danau Batur dengan pemandangan sunrise emas terbaik di Bali, diiringi kabut magis dan siluet Gunung Batur.',
            'address' => 'Jl. Raya Penelokan, Kintamani, Kabupaten Bangli, Bali',
            'latitude' => -8.243210,
            'longitude' => 115.356789,
            'main_image' => 'https://images.unsplash.com/photo-1492648272180-61e45a8d98a7?auto=format&fit=crop&w=1200&q=80',
            'status' => 'active',
        ]);

        // 3. Accommodation Categories
        $cat1 = AccommodationCategory::create([
            'name' => 'Glamping Tent',
            'slug' => 'glamping-tent',
            'description' => 'Tenda safari premium berkubah mewah dengan springbed empuk, deck kayu estetik, dan pemandangan terbuka langsung ke alam.',
            'icon' => 'fa-campground',
        ]);

        $cat2 = AccommodationCategory::create([
            'name' => 'Cabin',
            'slug' => 'cabin',
            'description' => 'Kabin kayu gaya scandinavian bernuansa hangat, dilengkapi jendela kaca panorama besar dan teras santai.',
            'icon' => 'fa-house-chimney-window',
        ]);

        $cat3 = AccommodationCategory::create([
            'name' => 'Villa Mountain',
            'slug' => 'villa-mountain',
            'description' => 'Villa lereng bukit berarsitektur modern dengan fasilitas privat lengkap, cocok untuk rombongan keluarga besar.',
            'icon' => 'fa-hotel',
        ]);

        $cat4 = AccommodationCategory::create([
            'name' => 'Camping Ground',
            'slug' => 'camping-ground',
            'description' => 'Kavling camping di atas hamparan rumput hijau alami dengan view lembah terbuka untuk pengunjung berjiwa petualang.',
            'icon' => 'fa-mountain-sun',
        ]);

        $cat5 = AccommodationCategory::create([
            'name' => 'Private Camping Area',
            'slug' => 'private-camping-area',
            'description' => 'Area perkemahan privat terpisah dengan api unggun pribadi dan privasi maksimal untuk grup atau pasangan.',
            'icon' => 'fa-tree',
        ]);

        // 4. Facilities
        $facilitiesData = [
            ['name' => 'Wi-Fi Cepat Area Camp', 'icon' => 'fa-solid fa-wifi', 'description' => 'Koneksi internet stabil untuk tetap terhubung'],
            ['name' => 'Kamar Mandi Air Hangat', 'icon' => 'fa-solid fa-shower', 'description' => 'Water heater bersih 24 jam dengan sabun alami'],
            ['name' => 'Api Unggun & Alat BBQ', 'icon' => 'fa-solid fa-fire', 'description' => 'Fasilitas api unggun komunal dan pemanggang BBQ'],
            ['name' => 'Sarapan Pagi Termasuk', 'icon' => 'fa-solid fa-utensils', 'description' => 'Menu sarapan hangat khas pegunungan'],
            ['name' => 'Stopkontak Listrik 24 Jam', 'icon' => 'fa-solid fa-plug', 'description' => 'Arus listrik di setiap tenda & kavling'],
            ['name' => 'Kasur Springbed & Selimut', 'icon' => 'fa-solid fa-bed', 'description' => 'Kasur empuk berstandar hotel dan selimut tebal wol'],
            ['name' => 'Area Parkir Luas & Aman', 'icon' => 'fa-solid fa-square-parking', 'description' => 'Parkiran mobil dan motor terpantau CCTV'],
            ['name' => 'Cafe & Resto View Pegunungan', 'icon' => 'fa-solid fa-mug-hot', 'description' => 'Sajian kopi lokal dan kuliner hangat lezat'],
            ['name' => 'Keamanan 24 Jam & Pos Medis', 'icon' => 'fa-solid fa-shield-halved', 'description' => 'Petugas standby dan peralatan medis darurat'],
            ['name' => 'Spot Foto Sunrise Eksklusif', 'icon' => 'fa-solid fa-camera', 'description' => 'Dek foto instagramable menghadap matahari terbit'],
        ];

        $facilityModels = [];
        foreach ($facilitiesData as $item) {
            $facilityModels[] = Facility::create($item);
        }

        // 5. Accommodations
        $accommodations = [
            [
                'location_id' => $loc1->id,
                'category_id' => $cat1->id,
                'name' => 'Sunset Safari Glamping Tent',
                'slug' => 'sunset-safari-glamping-tent',
                'description' => 'Tenda glamping tipe safari berkapasitas 4 orang dengan deck kayu jati, kasur queen size, lampu warm lighting, dan pemandangan sunset lembah Bandung yang magis.',
                'capacity' => 4,
                'price_per_night' => 850000,
                'stock' => 5,
                'main_image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Dilarang merokok di dalam tenda. Jam hening pukul 22.00 WIB. Harap membuang sampah pada tempat yang disediakan.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc1->id,
                'category_id' => $cat2->id,
                'name' => 'Lembang Pine Wooden Cabin',
                'slug' => 'lembang-pine-wooden-cabin',
                'description' => 'Kabin kayu pinus segitiga bergaya A-frame dengan loteng kamar tidur kaca tembus pandang bintang (stargazing), perapian listrik, dan balkon santai.',
                'capacity' => 3,
                'price_per_night' => 1100000,
                'stock' => 3,
                'main_image' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Maksimal 3 orang dewasa. Hewan peliharaan tidak diperkenankan. Check out terlambat dikenakan biaya per jam.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [0, 1, 2, 3, 4, 5, 6, 7, 8],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc1->id,
                'category_id' => $cat4->id,
                'name' => 'Hilltop Meadow Camping Spot',
                'slug' => 'hilltop-meadow-camping-spot',
                'description' => 'Kavling tanah berumput rata ukuran 6x6 meter di puncak bukit untuk mendirikan tenda pribadi dengan panorama 360 derajat pemandangan bukit dan kota.',
                'capacity' => 6,
                'price_per_night' => 250000,
                'stock' => 10,
                'main_image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Membawa tenda sendiri atau sewa di lokasi. Menggunakan alas api unggun agar tidak merusak rumput.',
                'check_in_time' => '13:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [1, 2, 4, 6, 8],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1492648272180-61e45a8d98a7?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc2->id,
                'category_id' => $cat1->id,
                'name' => 'Batu Riverside Dome Glamping',
                'slug' => 'batu-riverside-dome-glamping',
                'description' => 'Geodesic dome transparan di samping sungai bebatuan jernih dengan AC, kasur king size, smart TV, dan bathtub outdoor estetik bernuansa alam.',
                'capacity' => 2,
                'price_per_night' => 1250000,
                'stock' => 4,
                'main_image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Khusus pasangan atau 2 dewasa. Dilarang menyalakan kembang api di sekitar area kubah.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc2->id,
                'category_id' => $cat5->id,
                'name' => 'Songgoriti Private Camping Haven',
                'slug' => 'songgoriti-private-camping-haven',
                'description' => 'Zona perkemahan privat terpagar bambu alami dengan fasilitas fire pit pribadi, bangku kayu santai, dan paket kayu bakar lengkap.',
                'capacity' => 8,
                'price_per_night' => 600000,
                'stock' => 4,
                'main_image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Dilarang membuat keributan di atas pukul 23.00. Jaga kebersihan dan matikan bara api sebelum tidur.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [1, 2, 4, 6, 8, 9],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc3->id,
                'category_id' => $cat3->id,
                'name' => 'Halimun Cloud Peak Villa',
                'slug' => 'halimun-cloud-peak-villa',
                'description' => 'Villa lereng gunung modern 2 lantai dengan 3 kamar tidur, dapur lengkap, ruang keluarga luas berpintu kaca geser, dan view Gunung Salak tanpa halangan.',
                'capacity' => 8,
                'price_per_night' => 1950000,
                'stock' => 2,
                'main_image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Kapasitas maksimal 8 orang. Uang jaminan (deposit) Rp 300.000 saat check in dan dikembalikan saat check out.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'location_id' => $loc4->id,
                'category_id' => $cat1->id,
                'name' => 'Kintamani Batur Sunrise Glamping',
                'slug' => 'kintamani-batur-sunrise-glamping',
                'description' => 'Sensasi bangun tidur langsung disambut kilauan danau Batur dan matahari terbit di balik Gunung Abang. Tenda mewah bergaya bohemian tropis.',
                'capacity' => 2,
                'price_per_night' => 950000,
                'stock' => 6,
                'main_image' => 'https://images.unsplash.com/photo-1492648272180-61e45a8d98a7?auto=format&fit=crop&w=800&q=80',
                'rules' => 'Toleransi check out maksimal 30 menit. Dilarang membawa makanan berbau menyengat ke dalam tenda.',
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'status' => 'available',
                'facilities' => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                'extra_images' => [
                    'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80',
                ],
            ],
        ];

        $accModels = [];
        foreach ($accommodations as $acc) {
            $facIds = $acc['facilities'];
            $extraImgs = $acc['extra_images'];
            unset($acc['facilities'], $acc['extra_images']);

            $model = Accommodation::create($acc);
            $accModels[] = $model;

            // attach facilities
            $model->facilities()->attach(array_map(fn ($idx) => $facilityModels[$idx]->id, $facIds));

            // primary image
            AccommodationImage::create([
                'accommodation_id' => $model->id,
                'image_path' => $model->main_image,
                'is_primary' => true,
            ]);

            // extra images
            foreach ($extraImgs as $img) {
                AccommodationImage::create([
                    'accommodation_id' => $model->id,
                    'image_path' => $img,
                    'is_primary' => false,
                ]);
            }
        }

        // 6. Sample Bookings, Payments, Extension Requests, and Reviews
        // Booking 1: Confirmed with paid payment
        $b1 = Booking::create([
            'user_id' => $user1->id,
            'accommodation_id' => $accModels[0]->id,
            'booking_code' => 'CE-202611-001',
            'check_in' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'guest_count' => 3,
            'total_price' => 1700000,
            'booking_status' => 'Confirmed',
            'notes' => 'Tolong siapkan kayu bakar tambahan untuk malam pertama.',
        ]);

        Payment::create([
            'booking_id' => $b1->id,
            'payment_method' => 'Bank Transfer BCA',
            'payment_amount' => 1700000,
            'payment_proof' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'payment_status' => 'Paid',
            'verified_by' => $staff->id,
            'verified_at' => Carbon::now()->subHours(2),
        ]);

        // Booking 2: Checked In (active today)
        $b2 = Booking::create([
            'user_id' => $user2->id,
            'accommodation_id' => $accModels[1]->id,
            'booking_code' => 'CE-202611-002',
            'check_in' => Carbon::now()->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 2200000,
            'booking_status' => 'Checked In',
            'notes' => 'Early check-in jam 13.00 jika memungkinkan.',
            'check_in_at' => Carbon::now()->subHours(3),
        ]);

        Payment::create([
            'booking_id' => $b2->id,
            'payment_method' => 'Bank Transfer Mandiri',
            'payment_amount' => 2200000,
            'payment_proof' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'payment_status' => 'Paid',
            'verified_by' => $staff->id,
            'verified_at' => Carbon::now()->subHours(4),
        ]);

        // Booking 3: Checked Out with Review
        $b3 = Booking::create([
            'user_id' => $user1->id,
            'accommodation_id' => $accModels[3]->id,
            'booking_code' => 'CE-202610-003',
            'check_in' => Carbon::now()->subDays(6)->format('Y-m-d'),
            'check_out' => Carbon::now()->subDays(4)->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 2500000,
            'booking_status' => 'Checked Out',
            'notes' => 'Anniversary stay.',
            'check_in_at' => Carbon::now()->subDays(6)->setTime(14, 15),
            'check_out_at' => Carbon::now()->subDays(4)->setTime(11, 45),
        ]);

        Payment::create([
            'booking_id' => $b3->id,
            'payment_method' => 'Bank Transfer BCA',
            'payment_amount' => 2500000,
            'payment_proof' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'payment_status' => 'Paid',
            'verified_by' => $admin->id,
            'verified_at' => Carbon::now()->subDays(7),
        ]);

        Review::create([
            'user_id' => $user1->id,
            'booking_id' => $b3->id,
            'rating' => 5,
            'comment' => 'Pengalaman glamping terbaik di Batu! Udaranya sejuk banget, kamar mandi air hangatnya mantap, dan suara aliran sungainya bikin tidur nyenyak. Pasti bakal balik lagi ke CampEase!',
        ]);

        // Booking 4: Menunggu Verifikasi
        $b4 = Booking::create([
            'user_id' => $user2->id,
            'accommodation_id' => $accModels[6]->id,
            'booking_code' => 'CE-202611-004',
            'check_in' => Carbon::now()->addDays(7)->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(9)->format('Y-m-d'),
            'guest_count' => 2,
            'total_price' => 1900000,
            'booking_status' => 'Menunggu Verifikasi',
            'notes' => 'Pemandangan sunrise menghadap Gunung Abang ya.',
        ]);

        Payment::create([
            'booking_id' => $b4->id,
            'payment_method' => 'Bank Transfer BRI',
            'payment_amount' => 1900000,
            'payment_proof' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'payment_status' => 'Waiting Verification',
        ]);

        // Booking 5: Menunggu Pembayaran
        $b5 = Booking::create([
            'user_id' => $user1->id,
            'accommodation_id' => $accModels[4]->id,
            'booking_code' => 'CE-202611-005',
            'check_in' => Carbon::now()->addDays(12)->format('Y-m-d'),
            'check_out' => Carbon::now()->addDays(13)->format('Y-m-d'),
            'guest_count' => 5,
            'total_price' => 600000,
            'booking_status' => 'Menunggu Pembayaran',
            'notes' => 'Acara gathering komunitas.',
        ]);

        Payment::create([
            'booking_id' => $b5->id,
            'payment_method' => 'Bank Transfer BCA',
            'payment_amount' => 600000,
            'payment_status' => 'Unpaid',
        ]);

        // Extension Request for Booking 2 (active stay)
        ExtensionRequest::create([
            'booking_id' => $b2->id,
            'old_check_out' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'new_check_out' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'additional_price' => 1100000,
            'status' => 'Pending',
        ]);

        // 7. Activity Logs
        ActivityLog::create([
            'user_id' => $admin->id,
            'activity' => 'Sistem Diinisialisasi',
            'description' => 'Seeder database CampEase berhasil dijalankan.',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now()->subHours(5),
        ]);

        ActivityLog::create([
            'user_id' => $user1->id,
            'activity' => 'Reservasi Baru',
            'description' => 'Membuat reservasi CE-202611-001 di Sunset Safari Glamping Tent.',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now()->subHours(3),
        ]);

        ActivityLog::create([
            'user_id' => $staff->id,
            'activity' => 'Verifikasi Pembayaran',
            'description' => 'Memverifikasi pembayaran sebesar Rp 1.700.000 untuk booking CE-202611-001.',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now()->subHours(2),
        ]);

        // 8. Warehouse Equipments (Gudang Admin)
        $equipmentsData = [
            [
                'code' => 'EQ-01',
                'slug' => 'tenda-camping-dome-4',
                'name' => 'Tenda Camping Dome 4 Orang',
                'category' => 'Tenda & Shelter',
                'specs' => 'Tahan Air • Mudah Dipasang • Ringan',
                'price_per_day' => 100000,
                'total_stock' => 25,
                'rented_stock' => 6,
                'damaged_stock' => 1,
                'damage_notes' => '1 unit resleting pintu depan perlu perbaikan',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'code' => 'EQ-02',
                'slug' => 'sleeping-bag-polar',
                'name' => 'Sleeping Bag Polar Thermal',
                'category' => 'Alat Tidur',
                'specs' => 'Hangat • Ringan • Anti Lembab',
                'price_per_day' => 35000,
                'total_stock' => 40,
                'rented_stock' => 9,
                'damaged_stock' => 1,
                'damage_notes' => '1 unit jahitan dalam lepas',
                'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'code' => 'EQ-03',
                'slug' => 'kompor-camping-lipat',
                'name' => 'Kompor Camping Lipat Windproof',
                'category' => 'Masak & Logistik',
                'specs' => 'Tahan Air • Mudah Dipasang • Ringan',
                'price_per_day' => 35000,
                'total_stock' => 20,
                'rented_stock' => 5,
                'damaged_stock' => 1,
                'damage_notes' => '1 unit pemantik piezo macet',
                'image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'code' => 'EQ-04',
                'slug' => 'matras-camping-foil',
                'name' => 'Matras Camping Foil & Angin',
                'category' => 'Alat Tidur',
                'specs' => 'Tahan Air • Empuk • Ringan',
                'price_per_day' => 25000,
                'total_stock' => 30,
                'rented_stock' => 5,
                'damaged_stock' => 0,
                'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'code' => 'EQ-05',
                'slug' => 'meja-lipat-camping',
                'name' => 'Meja Lipat Camping',
                'category' => 'Masak & Logistik',
                'specs' => 'Kokoh • Lipat Ringkas • Ringan',
                'price_per_day' => 50000,
                'total_stock' => 20,
                'rented_stock' => 3,
                'damaged_stock' => 0,
                'image' => 'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'code' => 'EQ-06',
                'slug' => 'nesting-cooking-set',
                'name' => 'Nesting Cooking Set & Lentera LED',
                'category' => 'Penerangan',
                'specs' => 'Anti Lengket • Kompak • Hemat Daya',
                'price_per_day' => 45000,
                'total_stock' => 35,
                'rented_stock' => 7,
                'damaged_stock' => 0,
                'image' => 'https://images.unsplash.com/photo-1525811902-f2342640856e?auto=format&fit=crop&w=400&q=80',
            ],
        ];

        foreach ($equipmentsData as $eq) {
            Equipment::firstOrCreate(['code' => $eq['code']], $eq);
        }

        // 9. Camping Spots (25 kavling across Areas A - E)
        $areasMeta = [
            'A' => ['name' => 'Area Camping A', 'subtitle' => 'Sunrise Ridge & Lake East', 'price' => 150000, 'coords' => [[73.2, 18.0], [77.5, 18.0], [81.8, 18.0], [75.3, 24.5], [79.7, 24.5]]],
            'B' => ['name' => 'Area Camping B', 'subtitle' => 'Pine Forest North', 'price' => 125000, 'coords' => [[27.5, 15.5], [32.0, 15.5], [36.2, 15.5], [29.8, 21.5], [34.2, 21.5]]],
            'C' => ['name' => 'Area Camping C', 'subtitle' => 'Lakeside Shore', 'price' => 135000, 'coords' => [[68.2, 47.0], [72.5, 47.0], [76.8, 47.0], [70.3, 53.2], [74.7, 53.2]]],
            'D' => ['name' => 'Area Camping D', 'subtitle' => 'Creek & Bridge Valley', 'price' => 120000, 'coords' => [[17.0, 38.2], [21.4, 38.2], [25.7, 38.2], [19.2, 44.2], [23.6, 44.2]]],
            'E' => ['name' => 'Area Camping E', 'subtitle' => 'Basecamp & Coastal Breeze', 'price' => 100000, 'coords' => [[54.8, 64.5], [59.1, 64.5], [63.4, 64.5], [57.0, 70.5], [61.3, 70.5]]],
        ];

        $spotStatuses = [
            'A-001' => ['status' => 'occupied', 'guest' => 'Nadia Putri'],
            'A-004' => ['status' => 'maintenance', 'guest' => null],
            'C-002' => ['status' => 'occupied', 'guest' => 'Doni'],
            'E-003' => ['status' => 'occupied', 'guest' => 'Andi'],
            'E-005' => ['status' => 'occupied', 'guest' => 'Siti Rahma'],
        ];

        foreach ($areasMeta as $areaCode => $meta) {
            foreach ($meta['coords'] as $index => $coord) {
                $num = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $spotCode = "{$areaCode}-{$num}";
                $override = $spotStatuses[$spotCode] ?? ['status' => 'available', 'guest' => null];

                CampingSpot::firstOrCreate(['code' => $spotCode], [
                    'area_code' => $areaCode,
                    'area_name' => $meta['name'],
                    'area_subtitle' => $meta['subtitle'],
                    'price_per_night' => $meta['price'],
                    'status' => $override['status'],
                    'current_guest_name' => $override['guest'],
                    'pos_x' => $coord[0],
                    'pos_y' => $coord[1],
                ]);
            }
        }

        // 10. Sample Equipment Rentals & Spot Bookings
        $rentalSample = EquipmentRental::firstOrCreate(['rental_code' => 'CE-24106'], [
            'user_id' => $user1->id,
            'zone_code' => 'E-002',
            'zone_price_per_night' => 100000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 1,
            'customer_name' => 'Raka Pratama',
            'whatsapp_number' => '08123456789',
            'pickup_date' => Carbon::today()->format('Y-m-d'),
            'return_date' => Carbon::tomorrow()->format('Y-m-d'),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [
                ['id' => 'tenda-camping-dome-4', 'name' => 'Tenda Dome 4P', 'price' => 100000, 'qty' => 2],
                ['id' => 'kompor-camping-lipat', 'name' => 'Kompor', 'price' => 50000, 'qty' => 1],
            ],
            'equipment_subtotal' => 250000,
            'zone_total' => 0,
            'grand_total' => 250000,
            'status' => 'Pending',
        ]);

        $spotSample = SpotBooking::firstOrCreate(['booking_code' => 'CE-24105'], [
            'user_id' => $user2->id,
            'area_code' => 'E',
            'spot_code' => 'E-005',
            'check_in' => Carbon::today()->format('Y-m-d'),
            'check_out' => Carbon::tomorrow()->format('Y-m-d'),
            'duration_nights' => 1,
            'customer_name' => 'Siti Rahma',
            'whatsapp_number' => '08571234567',
            'guest_count' => 2,
            'spot_price_per_night' => 100000,
            'guest_fee_per_person' => 20000,
            'total_price' => 350000,
            'status' => 'Checked In',
        ]);

        // 11. Sample Rental Fines
        RentalFine::firstOrCreate(['fine_code' => 'FN-101'], [
            'order_type' => 'rental',
            'order_id' => $rentalSample->id,
            'order_code' => 'CE-24102',
            'customer_name' => 'Andi Wijaya',
            'whatsapp_number' => '081211223344',
            'item_summary' => '1x Tenda Dome 4 Orang',
            'late_days' => 2,
            'late_fee' => 100000,
            'condition_status' => 'Lengkap & Bagus',
            'damage_fee' => 0,
            'total_fine' => 100000,
            'reason' => 'Keterlambatan 2 Hari',
            'status' => 'unpaid',
            'inspected_by' => $admin->id,
        ]);

        RentalFine::firstOrCreate(['fine_code' => 'FN-102'], [
            'order_type' => 'spot',
            'order_id' => $spotSample->id,
            'order_code' => 'CE-24101',
            'customer_name' => 'Riko Simanjuntak',
            'whatsapp_number' => '081355667788',
            'item_summary' => 'Kompor Windproof + Sleeping Bag',
            'late_days' => 0,
            'late_fee' => 0,
            'condition_status' => 'Rusak Berat',
            'damage_fee' => 150000,
            'total_fine' => 150000,
            'reason' => 'Kerusakan Alat',
            'status' => 'unpaid',
            'inspected_by' => $admin->id,
        ]);
    }
}
