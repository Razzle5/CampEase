<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\Location;
use App\Models\SpotBooking;
use App\Services\EquipmentAvailabilityService;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Catalog of active camping equipment from the database.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getEquipmentCatalog(): array
    {
        try {
            if (! Schema::hasTable('equipments')) {
                return [];
            }

            return Equipment::where('is_active', true)
                ->orderBy('code')
                ->get()
                ->map(function (Equipment $eq): array {
                    $rawImg = trim((string) $eq->image);
                    if ($rawImg === '' || $rawImg === '/storage' || $rawImg === '/storage/') {
                        $img = 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=400&q=80';
                    } else {
                        $img = (! str_starts_with($rawImg, 'http') && ! str_starts_with($rawImg, '/'))
                            ? '/'.ltrim($rawImg, '/')
                            : $rawImg;
                    }

                    return [
                        'id' => $eq->slug,
                        'code' => $eq->code,
                        'name' => $eq->name,
                        'category' => $eq->category,
                        'specs' => $eq->specs ?: 'Perlengkapan camping siap sewa',
                        'price' => (int) $eq->price_per_day,
                        'cart_price' => (int) $eq->price_per_day,
                        'stock_ready' => $eq->ready_stock,
                        'image' => $img,
                    ];
                })
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function index(): View
    {
        $equipments = $this->getEquipmentCatalog();
        $zones = $this->getHomeZoneGallery();

        return view('guest.home', compact('equipments', 'zones'));
    }

    /**
     * Build photo gallery data for Camping A through D from database CampingSpot records.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getHomeZoneGallery(): array
    {
        try {
            if (! Schema::hasTable('camping_spots')) {
                return [];
            }

            $spots = CampingSpot::whereIn('area_code', ['A', 'B', 'C', 'D'])
                ->orderBy('area_code')
                ->orderBy('code')
                ->get();

            if ($spots->isEmpty()) {
                return [];
            }

            $zoneGalleries = [
                'A' => [
                    'cover' => asset('images/gallery/zona-a/zona-a-1.jpg'),
                    'photos' => [
                        [
                            'url' => asset('images/gallery/zona-a/zona-a-1.jpg'),
                            'caption' => 'Pemandangan tenda di atas bukit pesisir dengan api unggun dan panorama laut saat senja.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-a/zona-a-2.jpg'),
                            'caption' => 'Lanskap luas lereng bukit perkemahan Zona A dengan beberapa titik tenda menghadap lautan.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-a/zona-a-3.jpg'),
                            'caption' => 'Panorama tepi tebing Zona A menghadap jalur pesisir dan ombak laut.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-a/zona-a-4.jpg'),
                            'caption' => 'Suasana santai di depan tenda dengan api unggun, lentera, dan kursi lipat menghadap pemandangan laut.',
                        ],
                    ],
                ],
                'B' => [
                    'cover' => asset('images/gallery/zona-b/zona-b-1.jpg'),
                    'photos' => [
                        [
                            'url' => asset('images/gallery/zona-b/zona-b-1.jpg'),
                            'caption' => 'Tenda-tenda terpasang rapi di bawah kanopi rimbun hutan pinus Zona B.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-b/zona-b-2.jpg'),
                            'caption' => 'Tenda dan hammock di bawah sinar matahari pagi sela pepohonan pinus.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-b/zona-b-3.jpg'),
                            'caption' => 'Suasana hutan pinus yang teduh dan berkabut saat pagi hari di sisi utara.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-b/zona-b-4.jpg'),
                            'caption' => 'Padang rumput perkemahan yang dikelilingi lereng hutan pinus berkabut.',
                        ],
                    ],
                ],
                'C' => [
                    'cover' => asset('images/gallery/zona-c/zona-c-1.jpg'),
                    'photos' => [
                        [
                            'url' => asset('images/gallery/zona-c/zona-c-1.jpg'),
                            'caption' => 'Tenda dan kursi santai tepat di tepi danau tenang berlatar pepohonan hijau.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-c/zona-c-2.jpg'),
                            'caption' => 'Api unggun di padang rumput tepi danau dengan panorama hutan pinus seberang.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-c/zona-c-3.jpg'),
                            'caption' => 'Area tepi perairan yang tenang dengan pepohonan tinggi dan gazebo peristirahatan.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-c/zona-c-4.jpg'),
                            'caption' => 'Suasana api unggun senja bersama di pinggir perairan Zona C.',
                        ],
                    ],
                ],
                'D' => [
                    'cover' => asset('images/gallery/zona-d/zona-d-1.jpg'),
                    'photos' => [
                        [
                            'url' => asset('images/gallery/zona-d/zona-d-1.jpg'),
                            'caption' => 'Jembatan kayu melintasi aliran sungai kecil berbatu di tengah lembah hijau.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-d/zona-d-2.jpg'),
                            'caption' => 'Aliran anak sungai jernih melewati bebatuan berlumut di dalam hutan lembah.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-d/zona-d-3.jpg'),
                            'caption' => 'Lembah sungai yang mengalir tenang di sepanjang jalur hutan pinus Zona D.',
                        ],
                        [
                            'url' => asset('images/gallery/zona-d/zona-d-4.jpg'),
                            'caption' => 'Pemandangan langsung dari dalam tenda menghadap area lembah hutan yang cerah.',
                        ],
                    ],
                ],
            ];

            return $spots->groupBy('area_code')
                ->map(function ($areaSpots, string $areaCode) use ($zoneGalleries): array {
                    $first = $areaSpots->first();
                    $gallery = $zoneGalleries[$areaCode] ?? $zoneGalleries['A'];

                    return [
                        'code' => $areaCode,
                        'name' => 'Camping '.$areaCode,
                        'subtitle' => $first->area_subtitle ?: 'Area Camping Gunung Lestari',
                        'cover' => $gallery['cover'],
                        'photos' => $gallery['photos'],
                    ];
                })
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function storeEquipmentRental(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'pickup_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:pickup_date'],
            'pickup_method' => ['required', 'in:basecamp,delivery'],
            'zone_code' => ['required', 'string', 'max:30'],
            'zone_price' => ['required', 'numeric', 'min:0'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:30'],
            'items_json' => ['required', 'string'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'pickup_date.required' => 'Tanggal pengambilan wajib dipilih.',
            'return_date.required' => 'Tanggal pengembalian wajib dipilih.',
            'return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pengambilan.',
        ]);

        $rawItems = json_decode($validated['items_json'], true);
        if (! is_array($rawItems) || count($rawItems) === 0) {
            return back()->withInput()->with('error', 'Silakan pilih minimal 1 peralatan camping terlebih dahulu.');
        }

        $catalogById = collect($this->getEquipmentCatalog())->keyBy('id');
        $normalizedItems = [];
        $dailyEquipmentSum = 0;

        foreach ($rawItems as $item) {
            $id = $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));
            if ($id && $catalogById->has($id)) {
                $catalogItem = $catalogById->get($id);
                $unitPrice = (int) $catalogItem['cart_price'];
                $dailyEquipmentSum += $unitPrice * $qty;
                $normalizedItems[] = [
                    'id' => $id,
                    'name' => $catalogItem['name'],
                    'price' => $unitPrice,
                    'qty' => $qty,
                ];
            }
        }

        if (count($normalizedItems) === 0) {
            return back()->withInput()->with('error', 'Item peralatan yang dipilih tidak valid.');
        }

        $pickup = Carbon::parse($validated['pickup_date']);
        $return = Carbon::parse($validated['return_date']);
        $nights = max(1, $pickup->diffInDays($return));

        $zonePricePerNight = (float) $validated['zone_price'];
        $guestCount = (int) $validated['guest_count'];
        $guestFeePerPerson = 20000;
        $zoneTotal = ($zonePricePerNight * $nights) + ($guestCount * $guestFeePerPerson * $nights);

        $equipmentSubtotal = $dailyEquipmentSum * $nights;
        $deliveryFee = $validated['pickup_method'] === 'delivery' ? 25000 : 0;
        $grandTotal = $zoneTotal + $equipmentSubtotal + $deliveryFee;

        $rentalCode = 'RNT-'.strtoupper(Str::random(6));

        try {
            if (Schema::hasTable('equipment_rentals')) {
                EquipmentRental::create([
                    'rental_code' => $rentalCode,
                    'user_id' => Auth::id(),
                    'zone_code' => $validated['zone_code'],
                    'zone_price_per_night' => $zonePricePerNight,
                    'guest_count' => $guestCount,
                    'guest_fee_per_person' => $guestFeePerPerson,
                    'duration_nights' => $nights,
                    'customer_name' => $validated['customer_name'],
                    'whatsapp_number' => $validated['whatsapp_number'],
                    'pickup_date' => $validated['pickup_date'],
                    'return_date' => $validated['return_date'],
                    'pickup_method' => $validated['pickup_method'],
                    'delivery_fee' => $deliveryFee,
                    'items' => $normalizedItems,
                    'equipment_subtotal' => $equipmentSubtotal,
                    'zone_total' => $zoneTotal,
                    'grand_total' => $grandTotal,
                    'status' => 'Pending',
                ]);
            }
        } catch (\Throwable $e) {
            // Continue with receipt feedback if DB table isn't migrated yet
        }

        return back()->with('rental_receipt', [
            'rental_code' => $rentalCode,
            'customer_name' => $validated['customer_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'zone_code' => $validated['zone_code'],
            'nights' => $nights,
            'pickup_date' => $pickup->format('d M Y'),
            'return_date' => $return->format('d M Y'),
            'pickup_method' => $validated['pickup_method'] === 'delivery' ? 'Antar ke Area Camping' : 'Ambil di Basecamp CampEase (Gratis)',
            'items' => $normalizedItems,
            'equipment_subtotal' => $equipmentSubtotal,
            'zone_total' => $zoneTotal,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $grandTotal,
        ])->with('success', "Pesanan sewa peralatan ($rentalCode) berhasil dikonfirmasi!");
    }

    /**
     * Build camping areas and map hotspots from database CampingSpot records,
     * falling back to the 25 physical spots on the Gunung Lestari map when DB is unseeded.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getCampingAreasConfig(): array
    {
        $defaultAreas = $this->getDefaultCampingAreasConfig();

        try {
            if (! Schema::hasTable('camping_spots')) {
                return $defaultAreas;
            }

            $spots = CampingSpot::orderBy('area_code')
                ->orderBy('code')
                ->get();

            if ($spots->isEmpty()) {
                return $defaultAreas;
            }

            return $spots->groupBy('area_code')
                ->map(function ($areaSpots, string $areaCode) use ($defaultAreas): array {
                    $first = $areaSpots->first();
                    $avgX = round((float) $areaSpots->avg('pos_x'), 1);
                    $minY = (float) $areaSpots->min('pos_y');

                    return [
                        'code' => $areaCode,
                        'name' => $first->area_name ?: ($defaultAreas[$areaCode]['name'] ?? "Camping {$areaCode}"),
                        'subtitle' => $first->area_subtitle ?: ($defaultAreas[$areaCode]['subtitle'] ?? ''),
                        'price' => (int) $first->price_per_night,
                        'label_pos' => $defaultAreas[$areaCode]['label_pos'] ?? [
                            'x' => $avgX > 0 ? $avgX : 50.0,
                            'y' => max(8.0, round($minY - 5.5, 1)),
                        ],
                        'spots' => $areaSpots->map(fn (CampingSpot $spot): array => [
                            'code' => $spot->code,
                            'x' => (float) $spot->pos_x,
                            'y' => (float) $spot->pos_y,
                            'price' => (int) $spot->price_per_night,
                            'status' => $spot->status,
                            'image' => $this->resolveSpotPreviewImage($areaCode, $spot->code),
                        ])->values()->all(),
                    ];
                })
                ->all();
        } catch (\Throwable $e) {
            return $defaultAreas;
        }
    }

    /**
     * Resolve one specific preview photo URL for a camping spot code.
     */
    private function resolveSpotPreviewImage(string $areaCode, string $spotCode): string
    {
        $spotMap = [
            'A-001' => 'images/gallery/zona-a/zona-a-1.jpg',
            'A-002' => 'images/gallery/zona-a/zona-a-2.jpg',
            'A-003' => 'images/gallery/zona-a/zona-a-3.jpg',
            'A-004' => 'images/gallery/zona-a/zona-a-4.jpg',
            'A-005' => 'images/gallery/zona-a/zona-a-1.jpg',
            'B-001' => 'images/gallery/zona-b/zona-b-1.jpg',
            'B-002' => 'images/gallery/zona-b/zona-b-2.jpg',
            'B-003' => 'images/gallery/zona-b/zona-b-3.jpg',
            'B-004' => 'images/gallery/zona-b/zona-b-4.jpg',
            'B-005' => 'images/gallery/zona-b/zona-b-2.jpg',
            'C-001' => 'images/gallery/zona-c/zona-c-1.jpg',
            'C-002' => 'images/gallery/zona-c/zona-c-2.jpg',
            'C-003' => 'images/gallery/zona-c/zona-c-3.jpg',
            'C-004' => 'images/gallery/zona-c/zona-c-4.jpg',
            'C-005' => 'images/gallery/zona-c/zona-c-1.jpg',
            'D-001' => 'images/gallery/zona-d/zona-d-1.jpg',
            'D-002' => 'images/gallery/zona-d/zona-d-2.jpg',
            'D-003' => 'images/gallery/zona-d/zona-d-3.jpg',
            'D-004' => 'images/gallery/zona-d/zona-d-4.jpg',
            'D-005' => 'images/gallery/zona-d/zona-d-1.jpg',
            'E-001' => 'images/gallery/zona-e/zona-e-1.jpg',
            'E-002' => 'images/gallery/zona-e/zona-e-2.jpg',
            'E-003' => 'images/gallery/zona-a/zona-a-1.jpg',
            'E-004' => 'images/gallery/zona-a/zona-a-4.jpg',
            'E-005' => 'images/gallery/zona-c/zona-c-3.jpg',
        ];

        $areaFallback = [
            'A' => 'images/gallery/zona-a/zona-a-1.jpg',
            'B' => 'images/gallery/zona-b/zona-b-1.jpg',
            'C' => 'images/gallery/zona-c/zona-c-1.jpg',
            'D' => 'images/gallery/zona-d/zona-d-1.jpg',
            'E' => 'images/gallery/zona-e/zona-e-1.jpg',
        ];

        $path = $spotMap[$spotCode] ?? ($areaFallback[$areaCode] ?? 'images/gallery/zona-a/zona-a-1.jpg');

        return asset($path);
    }

    /**
     * Physical map coordinates for Gunung Lestari Camping Ground (25 spots across Areas A - E).
     *
     * @return array<string, array<string, mixed>>
     */
    private function getDefaultCampingAreasConfig(): array
    {
        $areas = [
            'A' => [
                'code' => 'A',
                'name' => 'Area Camping A',
                'subtitle' => 'Sunrise Ridge & Lake East',
                'price' => 150000,
                'label_pos' => ['x' => 77.5, 'y' => 12.2],
                'spots' => [
                    ['code' => 'A-001', 'x' => 73.2, 'y' => 18.0, 'price' => 150000, 'status' => 'available'],
                    ['code' => 'A-002', 'x' => 77.5, 'y' => 18.0, 'price' => 150000, 'status' => 'available'],
                    ['code' => 'A-003', 'x' => 81.8, 'y' => 18.0, 'price' => 150000, 'status' => 'available'],
                    ['code' => 'A-004', 'x' => 75.3, 'y' => 24.5, 'price' => 150000, 'status' => 'available'],
                    ['code' => 'A-005', 'x' => 79.7, 'y' => 24.5, 'price' => 150000, 'status' => 'available'],
                ],
            ],
            'B' => [
                'code' => 'B',
                'name' => 'Area Camping B',
                'subtitle' => 'Pine Forest North',
                'price' => 125000,
                'label_pos' => ['x' => 32.0, 'y' => 9.8],
                'spots' => [
                    ['code' => 'B-001', 'x' => 27.5, 'y' => 15.5, 'price' => 125000, 'status' => 'available'],
                    ['code' => 'B-002', 'x' => 32.0, 'y' => 15.5, 'price' => 125000, 'status' => 'available'],
                    ['code' => 'B-003', 'x' => 36.2, 'y' => 15.5, 'price' => 125000, 'status' => 'available'],
                    ['code' => 'B-004', 'x' => 29.8, 'y' => 21.5, 'price' => 125000, 'status' => 'available'],
                    ['code' => 'B-005', 'x' => 34.2, 'y' => 21.5, 'price' => 125000, 'status' => 'available'],
                ],
            ],
            'C' => [
                'code' => 'C',
                'name' => 'Area Camping C',
                'subtitle' => 'Lakeside Shore',
                'price' => 135000,
                'label_pos' => ['x' => 72.5, 'y' => 42.2],
                'spots' => [
                    ['code' => 'C-001', 'x' => 68.2, 'y' => 47.0, 'price' => 135000, 'status' => 'available'],
                    ['code' => 'C-002', 'x' => 72.5, 'y' => 47.0, 'price' => 135000, 'status' => 'available'],
                    ['code' => 'C-003', 'x' => 76.8, 'y' => 47.0, 'price' => 135000, 'status' => 'available'],
                    ['code' => 'C-004', 'x' => 70.3, 'y' => 53.2, 'price' => 135000, 'status' => 'available'],
                    ['code' => 'C-005', 'x' => 74.7, 'y' => 53.2, 'price' => 135000, 'status' => 'available'],
                ],
            ],
            'D' => [
                'code' => 'D',
                'name' => 'Area Camping D',
                'subtitle' => 'Creek & Bridge Valley',
                'price' => 120000,
                'label_pos' => ['x' => 21.5, 'y' => 32.8],
                'spots' => [
                    ['code' => 'D-001', 'x' => 17.0, 'y' => 38.2, 'price' => 120000, 'status' => 'available'],
                    ['code' => 'D-002', 'x' => 21.4, 'y' => 38.2, 'price' => 120000, 'status' => 'available'],
                    ['code' => 'D-003', 'x' => 25.7, 'y' => 38.2, 'price' => 120000, 'status' => 'available'],
                    ['code' => 'D-004', 'x' => 19.2, 'y' => 44.2, 'price' => 120000, 'status' => 'available'],
                    ['code' => 'D-005', 'x' => 23.6, 'y' => 44.2, 'price' => 120000, 'status' => 'available'],
                ],
            ],
            'E' => [
                'code' => 'E',
                'name' => 'Area Camping E',
                'subtitle' => 'Basecamp & Coastal Breeze',
                'price' => 100000,
                'label_pos' => ['x' => 59.0, 'y' => 59.6],
                'spots' => [
                    ['code' => 'E-001', 'x' => 54.8, 'y' => 64.5, 'price' => 100000, 'status' => 'available'],
                    ['code' => 'E-002', 'x' => 59.1, 'y' => 64.5, 'price' => 100000, 'status' => 'available'],
                    ['code' => 'E-003', 'x' => 63.4, 'y' => 64.5, 'price' => 100000, 'status' => 'available'],
                    ['code' => 'E-004', 'x' => 57.0, 'y' => 70.5, 'price' => 100000, 'status' => 'available'],
                    ['code' => 'E-005', 'x' => 61.3, 'y' => 70.5, 'price' => 100000, 'status' => 'available'],
                ],
            ],
        ];

        foreach ($areas as $areaCode => &$area) {
            foreach ($area['spots'] as &$spot) {
                $spot['image'] = $this->resolveSpotPreviewImage($areaCode, $spot['code']);
            }
        }

        return $areas;
    }

    /**
     * Collect active spot schedules (maintenance, occupied-without-booking today, and future booking intervals).
     *
     * @return array{maintenance: array<int, string>, occupied_today: array<int, string>, bookings: array<string, array<int, array{check_in: string, check_out: string}>>}
     */
    private function getSpotSchedules(): array
    {
        $maintenance = [];
        $occupiedRaw = [];
        $bookingsByCode = [];
        $todayStr = Carbon::today()->toDateString();
        $tomorrowStr = Carbon::tomorrow()->toDateString();

        try {
            if (Schema::hasTable('camping_spots')) {
                $maintenance = CampingSpot::where('status', 'maintenance')
                    ->pluck('code')
                    ->map(fn ($code) => strtoupper(trim((string) $code)))
                    ->all();

                $occupiedRaw = CampingSpot::where('status', 'occupied')
                    ->pluck('code')
                    ->map(fn ($code) => strtoupper(trim((string) $code)))
                    ->all();
            }

            if (Schema::hasTable('spot_bookings')) {
                $activeBookings = SpotBooking::whereNotIn('status', ['Cancelled', 'Rejected', 'Checked Out', 'Completed', 'Selesai'])
                    ->whereDate('check_out', '>', Carbon::today())
                    ->orderBy('check_in')
                    ->get(['spot_code', 'check_in', 'check_out']);

                foreach ($activeBookings as $booking) {
                    $code = strtoupper(trim((string) $booking->spot_code));
                    if ($code === '' || ! $booking->check_in || ! $booking->check_out) {
                        continue;
                    }
                    $bookingsByCode[$code][] = [
                        'check_in' => $booking->check_in->toDateString(),
                        'check_out' => $booking->check_out->toDateString(),
                    ];
                }
            }
        } catch (\Throwable $e) {
            return [
                'maintenance' => [],
                'occupied_today' => [],
                'bookings' => [],
            ];
        }

        // Only treat CampingSpot.status='occupied' as blocking today when no explicit booking record already covers today.
        $occupiedTodayOnly = [];
        foreach ($occupiedRaw as $code) {
            $coveredByBooking = false;
            foreach ($bookingsByCode[$code] ?? [] as $interval) {
                if ($interval['check_in'] < $tomorrowStr && $interval['check_out'] > $todayStr) {
                    $coveredByBooking = true;
                    break;
                }
            }
            if (! $coveredByBooking) {
                $occupiedTodayOnly[] = $code;
            }
        }

        return [
            'maintenance' => array_values(array_unique($maintenance)),
            'occupied_today' => array_values(array_unique($occupiedTodayOnly)),
            'bookings' => $bookingsByCode,
        ];
    }

    /**
     * Collect spot codes unavailable for the requested half-open stay interval [checkIn, checkOut).
     * Defaults to tonight [today, tomorrow) so future bookings do not block unrelated dates.
     *
     * @return array<int, string>
     */
    private function getOccupiedSpotCodes(?string $checkIn = null, ?string $checkOut = null): array
    {
        $schedules = $this->getSpotSchedules();
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        try {
            $start = $checkIn ? Carbon::parse($checkIn)->startOfDay() : $today->copy();
            $end = $checkOut ? Carbon::parse($checkOut)->startOfDay() : $start->copy()->addDay();
            if ($end->lte($start)) {
                $end = $start->copy()->addDay();
            }
        } catch (\Throwable $e) {
            $start = $today->copy();
            $end = $tomorrow->copy();
        }

        $startStr = $start->toDateString();
        $endStr = $end->toDateString();
        $todayStr = $today->toDateString();
        $tomorrowStr = $tomorrow->toDateString();

        $blocked = $schedules['maintenance'];

        if ($startStr < $tomorrowStr && $endStr > $todayStr) {
            $blocked = array_merge($blocked, $schedules['occupied_today']);
        }

        foreach ($schedules['bookings'] as $spotCode => $intervals) {
            foreach ($intervals as $interval) {
                if ($interval['check_in'] < $endStr && $interval['check_out'] > $startStr) {
                    $blocked[] = $spotCode;
                    break;
                }
            }
        }

        return array_values(array_unique($blocked));
    }

    private function spotConflictMessage(string $spotCode, string $checkIn, string $checkOut): ?string
    {
        $spotCode = strtoupper(trim($spotCode));
        $schedules = $this->getSpotSchedules();

        if (in_array($spotCode, $schedules['maintenance'], true)) {
            return "Maaf, tempat camping {$spotCode} sedang dalam perawatan. Silakan pilih spot lain yang tersedia.";
        }

        $startStr = Carbon::parse($checkIn)->toDateString();
        $endStr = Carbon::parse($checkOut)->toDateString();
        $todayStr = Carbon::today()->toDateString();
        $tomorrowStr = Carbon::tomorrow()->toDateString();

        if ($startStr < $tomorrowStr && $endStr > $todayStr && in_array($spotCode, $schedules['occupied_today'], true)) {
            return "Maaf, tempat camping {$spotCode} sedang terisi hari ini. Silakan pilih tanggal check-in lain atau spot berbeda.";
        }

        foreach ($schedules['bookings'][$spotCode] ?? [] as $interval) {
            if ($interval['check_in'] < $endStr && $interval['check_out'] > $startStr) {
                $from = Carbon::parse($interval['check_in'])->format('d M Y');
                $to = Carbon::parse($interval['check_out'])->format('d M Y');

                return "Maaf, tempat camping {$spotCode} sudah dibooking pada {$from} s/d {$to}. Silakan pilih tanggal atau spot lain.";
            }
        }

        return null;
    }

    public function explore(Request $request, EquipmentAvailabilityService $equipmentAvailability): View
    {
        $areas = $this->getCampingAreasConfig();
        $spotSchedules = $this->getSpotSchedules();
        $initialCheckIn = $request->old('check_in');
        $initialCheckOut = $request->old('check_out');
        $occupiedSpots = $this->getOccupiedSpotCodes(
            is_string($initialCheckIn) && $initialCheckIn !== '' ? $initialCheckIn : null,
            is_string($initialCheckOut) && $initialCheckOut !== '' ? $initialCheckOut : null
        );
        $guestFeePerPerson = 20000;
        $defaultArea = array_key_first($areas);
        $equipments = $this->getEquipmentCatalog();
        $equipmentSchedules = $equipmentAvailability->getEquipmentSchedules();
        $pendingSpotDraft = session('pending_spot_draft');

        return view('guest.explore', compact(
            'areas',
            'occupiedSpots',
            'spotSchedules',
            'guestFeePerPerson',
            'defaultArea',
            'equipments',
            'equipmentSchedules',
            'pendingSpotDraft'
        ));
    }

    public function storeSpotBooking(Request $request): RedirectResponse
    {
        $areas = $this->getCampingAreasConfig();
        $allSpots = collect($areas)->flatMap(function ($area) {
            return collect($area['spots'])->map(fn ($spot) => [
                'code' => $spot['code'],
                'area_code' => $area['code'],
                'area_name' => $area['name'],
                'price' => $area['price'],
            ]);
        })->keyBy('code');

        $validated = $request->validate([
            'spot_code' => ['required', 'string', 'max:20'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'adult_count' => ['nullable', 'integer', 'min:1', 'max:3'],
            'child_count' => ['nullable', 'integer', 'min:0', 'max:3'],
            'guest_count' => ['required_without:adult_count', 'integer', 'min:1', 'max:6'],
        ], [
            'spot_code.required' => 'Silakan pilih kode tenda/tempat camping pada peta atau daftar area terlebih dahulu.',
            'check_in.required' => 'Tanggal check-in wajib dipilih.',
            'check_in.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'check_out.required' => 'Tanggal check-out wajib dipilih.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'adult_count.min' => 'Minimal 1 orang dewasa dalam satu tenda.',
            'adult_count.max' => 'Maksimal 3 orang dewasa dalam satu tenda.',
            'child_count.max' => 'Maksimal 3 anak-anak dalam satu tenda.',
            'guest_count.required_without' => 'Jumlah pengunjung wajib diisi.',
        ]);

        $spotCode = strtoupper(trim($validated['spot_code']));
        if (! $allSpots->has($spotCode)) {
            return back()->withInput()->with('error', 'Kode tempat camping tidak valid.');
        }

        $conflictMessage = $this->spotConflictMessage($spotCode, $validated['check_in'], $validated['check_out']);
        if ($conflictMessage !== null) {
            return back()->withInput()->with('error', $conflictMessage);
        }

        $spotInfo = $allSpots->get($spotCode);
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $spotPricePerNight = (int) $spotInfo['price'];
        $guestFeePerPerson = 20000;
        $adultCount = isset($validated['adult_count'])
            ? (int) $validated['adult_count']
            : min(3, (int) $validated['guest_count']);
        $childCount = (int) ($validated['child_count'] ?? 0);
        $guestCount = isset($validated['adult_count'])
            ? ($adultCount + $childCount)
            : (int) $validated['guest_count'];

        $spotTotal = $spotPricePerNight * $nights;
        $guestTotal = $guestCount * $guestFeePerPerson * $nights;
        $grandTotal = $spotTotal + $guestTotal;

        // Store as temporary draft in session (NOT saved to DB until payment is confirmed)
        session([
            'pending_spot_draft' => [
                'area_code' => $spotInfo['area_code'],
                'area_name' => $spotInfo['area_name'],
                'spot_code' => $spotCode,
                'customer_name' => $validated['customer_name'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'check_in' => $checkIn->format('d M Y'),
                'check_out' => $checkOut->format('d M Y'),
                'check_in_raw' => $validated['check_in'],
                'check_out_raw' => $validated['check_out'],
                'nights' => $nights,
                'adult_count' => $adultCount,
                'child_count' => $childCount,
                'guest_count' => $guestCount,
                'spot_price_per_night' => $spotPricePerNight,
                'spot_total' => $spotTotal,
                'guest_total' => $guestTotal,
                'total_price' => $grandTotal,
            ],
        ]);

        return redirect()->route('guest.booking');
    }

    public function checkoutBookingOrder(Request $request, EquipmentAvailabilityService $equipmentAvailability): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'pickup_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:pickup_date'],
            'pickup_method' => ['required', 'in:basecamp,delivery'],
            'zone_code' => ['required', 'string', 'max:30'],
            'zone_price' => ['required', 'numeric', 'min:0'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:30'],
            'items_json' => ['nullable', 'string'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'pickup_date.required' => 'Tanggal pengambilan wajib dipilih.',
            'return_date.required' => 'Tanggal pengembalian wajib dipilih.',
            'return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pengambilan.',
        ]);

        $rawJson = trim((string) ($validated['items_json'] ?? ''));
        $rawItems = $rawJson !== '' ? json_decode($rawJson, true) : [];
        if ($rawJson !== '' && ! is_array($rawItems)) {
            $rawItems = [];
        }

        $catalogById = collect($this->getEquipmentCatalog())->keyBy('id');
        $normalizedItems = [];
        $dailyEquipmentSum = 0;

        foreach ($rawItems as $item) {
            if (! is_array($item)) {
                continue;
            }
            $id = $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));
            if ($id && $catalogById->has($id)) {
                $catalogItem = $catalogById->get($id);
                $unitPrice = (int) $catalogItem['cart_price'];
                $dailyEquipmentSum += $unitPrice * $qty;
                $normalizedItems[] = [
                    'id' => $id,
                    'name' => $catalogItem['name'],
                    'price' => $unitPrice,
                    'qty' => $qty,
                ];
            }
        }

        $hasEquipment = count($normalizedItems) > 0;
        if ($hasEquipment) {
            $equipmentConflict = $equipmentAvailability->validateRequestedItems(
                $normalizedItems,
                $validated['pickup_date'],
                $validated['return_date']
            );
            if ($equipmentConflict !== null) {
                return back()->withInput()->with('error', $equipmentConflict);
            }
        }

        $pickup = Carbon::parse($validated['pickup_date']);
        $return = Carbon::parse($validated['return_date']);
        $nights = max(1, $pickup->diffInDays($return));

        $spotCode = strtoupper(trim($validated['zone_code']));
        $conflictMessage = $this->spotConflictMessage($spotCode, $validated['pickup_date'], $validated['return_date']);
        if ($conflictMessage !== null) {
            return back()->withInput()->with('error', $conflictMessage);
        }

        $areaCode = substr($spotCode, 0, 1);
        $areas = $this->getCampingAreasConfig();
        $areaName = $areas[$areaCode]['name'] ?? ('Camping '.$areaCode);

        $zonePricePerNight = (float) $validated['zone_price'];
        $guestCount = (int) $validated['guest_count'];
        $guestFeePerPerson = 20000;

        $spotTotal = $zonePricePerNight * $nights;
        $guestTotal = $guestCount * $guestFeePerPerson * $nights;
        $zoneTotal = $spotTotal + $guestTotal;

        $equipmentSubtotal = $dailyEquipmentSum * $nights;
        $deliveryFee = ($hasEquipment && $validated['pickup_method'] === 'delivery') ? 25000 : 0;
        $rentalSubtotalWithDelivery = $equipmentSubtotal + $deliveryFee;
        $grandTotal = $zoneTotal + $rentalSubtotalWithDelivery;

        session([
            'pending_checkout' => [
                'area_code' => $areaCode,
                'area_name' => $areaName,
                'spot_code' => $spotCode,
                'zone_price_per_night' => $zonePricePerNight,
                'guest_count' => $guestCount,
                'guest_fee_per_person' => $guestFeePerPerson,
                'nights' => $nights,
                'spot_total' => $spotTotal,
                'guest_total' => $guestTotal,
                'zone_total' => $zoneTotal,
                'customer_name' => $validated['customer_name'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'pickup_date_raw' => $validated['pickup_date'],
                'return_date_raw' => $validated['return_date'],
                'pickup_date' => $pickup->format('d M Y'),
                'return_date' => $return->format('d M Y'),
                'pickup_method' => $validated['pickup_method'],
                'pickup_method_label' => $validated['pickup_method'] === 'delivery' ? 'Antar ke Area Camping' : 'Ambil di Basecamp CampEase (Gratis)',
                'items' => $normalizedItems,
                'equipment_subtotal' => $equipmentSubtotal,
                'delivery_fee' => $deliveryFee,
                'rental_subtotal' => $rentalSubtotalWithDelivery,
                'grand_total' => $grandTotal,
            ],
        ]);

        return redirect()->route('guest.payment.show');
    }

    public function showPaymentForm(MidtransService $midtrans): View|RedirectResponse
    {
        $checkout = session('pending_checkout');
        if (! $checkout) {
            return redirect()->route('guest.booking')
                ->with('info', 'Silakan pilih tempat camping dan peralatan terlebih dahulu.');
        }

        $midtransEnabled = $midtrans->isConfigured();
        $midtransClientKey = $midtrans->clientKey();
        $midtransSnapJsUrl = $midtrans->snapJsUrl();
        $midtransIsProduction = $midtrans->isProduction();
        $paymentMethodGroups = $midtrans->paymentMethodGroups();

        return view('guest.payment', compact(
            'checkout',
            'midtransEnabled',
            'midtransClientKey',
            'midtransSnapJsUrl',
            'midtransIsProduction',
            'paymentMethodGroups'
        ));
    }

    public function processPayment(Request $request, MidtransService $midtrans, EquipmentAvailabilityService $equipmentAvailability): JsonResponse|RedirectResponse
    {
        $checkout = session('pending_checkout');
        if (! $checkout) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Sesi pemesanan telah berakhir. Silakan ulangi reservasi.',
                    'redirect_url' => route('guest.booking'),
                ], 422);
            }

            return redirect()->route('guest.booking')
                ->with('error', 'Sesi pemesanan telah berakhir. Silakan ulangi reservasi.');
        }

        $allowedMethods = array_unique(array_merge(
            ['midtrans_snap', 'transfer_bank', 'e_wallet', 'virtual_account', 'qris'],
            $midtrans->validPaymentMethodKeys()
        ));

        $validated = $request->validate([
            'payment_method' => ['nullable', 'in:'.implode(',', $allowedMethods)],
        ], [
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ]);

        $selectedKey = (string) ($validated['payment_method'] ?? ($midtrans->isConfigured() ? 'other_qris' : 'transfer_bank'));
        $selectedMethod = $midtrans->findPaymentMethod($selectedKey);
        $paymentMethod = $selectedMethod ? $selectedKey : ($midtrans->isConfigured() ? 'midtrans_snap' : $selectedKey);

        $conflictMessage = $this->spotConflictMessage(
            (string) $checkout['spot_code'],
            (string) $checkout['pickup_date_raw'],
            (string) $checkout['return_date_raw']
        );
        if ($conflictMessage !== null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $conflictMessage,
                    'redirect_url' => route('guest.booking'),
                ], 422);
            }

            return redirect()->route('guest.booking')->with('error', $conflictMessage);
        }

        if (count($checkout['items'] ?? []) > 0) {
            $equipmentConflict = $equipmentAvailability->validateRequestedItems(
                $checkout['items'],
                (string) $checkout['pickup_date_raw'],
                (string) $checkout['return_date_raw']
            );
            if ($equipmentConflict !== null) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'message' => $equipmentConflict,
                        'redirect_url' => route('guest.booking'),
                    ], 422);
                }

                return redirect()->route('guest.booking')->with('error', $equipmentConflict);
            }
        }

        $bookingCode = 'CMP-'.strtoupper(Str::random(6));
        $rentalCode = 'RNT-'.strtoupper(Str::random(6));
        $uniqueCode = (string) random_int(10000, 99999);

        if ($midtrans->isConfigured()) {
            $nights = max(1, (int) $checkout['nights']);
            $guestCount = max(1, (int) $checkout['guest_count']);
            $itemDetails = [
                [
                    'id' => 'SPOT-'.$checkout['spot_code'],
                    'price' => (int) round((float) $checkout['zone_price_per_night']),
                    'quantity' => $nights,
                    'name' => Str::limit("Zona {$checkout['area_name']} ({$checkout['spot_code']})", 50, ''),
                ],
                [
                    'id' => 'GUEST-FEE',
                    'price' => (int) round((float) $checkout['guest_fee_per_person']),
                    'quantity' => $guestCount * $nights,
                    'name' => Str::limit("Biaya pengunjung ({$guestCount} org)", 50, ''),
                ],
            ];

            foreach ($checkout['items'] as $idx => $item) {
                $itemDetails[] = [
                    'id' => Str::limit('EQ-'.($item['id'] ?? $idx), 50, ''),
                    'price' => (int) round((float) $item['price']),
                    'quantity' => max(1, (int) $item['qty']) * $nights,
                    'name' => Str::limit((string) $item['name'], 50, ''),
                ];
            }

            if (count($checkout['items']) > 0 && (int) round((float) $checkout['delivery_fee']) > 0) {
                $itemDetails[] = [
                    'id' => 'DELIVERY-FEE',
                    'price' => (int) round((float) $checkout['delivery_fee']),
                    'quantity' => 1,
                    'name' => 'Biaya Pengantaran ke Area',
                ];
            }

            $grossAmount = array_sum(array_map(
                static fn (array $row): int => $row['price'] * $row['quantity'],
                $itemDetails
            ));

            $customerDetails = [
                'first_name' => Str::limit((string) $checkout['customer_name'], 50, ''),
                'phone' => (string) $checkout['whatsapp_number'],
            ];

            $userEmail = Auth::user()?->email;
            if (is_string($userEmail) && filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
                $customerDetails['email'] = $userEmail;
            }

            $payload = [
                'transaction_details' => [
                    'order_id' => $bookingCode,
                    'gross_amount' => $grossAmount,
                ],
                'item_details' => $itemDetails,
                'customer_details' => $customerDetails,
                'callbacks' => [
                    'finish' => route('booking.index'),
                ],
                'expiry' => [
                    'unit' => 'minutes',
                    'duration' => 15,
                ],
            ];

            if ($selectedMethod && ! empty($selectedMethod['enabled_payments'])) {
                $payload['enabled_payments'] = $selectedMethod['enabled_payments'];
            }

            if ($selectedMethod && ! empty($selectedMethod['require_secure_card'])) {
                $payload['credit_card'] = ['secure' => true];
            }

            try {
                $snap = $midtrans->createSnapTransaction($payload);
            } catch (\Throwable $e) {
                Log::error('Midtrans Snap creation failed', [
                    'order_id' => $bookingCode,
                    'error' => $e->getMessage(),
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Gagal menghubungkan ke Midtrans: '.$e->getMessage(),
                    ], 502);
                }

                return back()->with('error', 'Gagal menghubungkan ke Midtrans: '.$e->getMessage());
            }

            $orderStatus = 'Pending';
            $snapToken = $snap['token'];
            $snapRedirectUrl = $snap['redirect_url'];
        } else {
            $orderStatus = 'Confirmed';
            $snapToken = null;
            $snapRedirectUrl = null;
            $grossAmount = (int) round((float) $checkout['grand_total']);
        }

        // Persist SpotBooking and EquipmentRental with Pending status for Midtrans payments
        try {
            if (Schema::hasTable('spot_bookings')) {
                $spotData = [
                    'booking_code' => $bookingCode,
                    'user_id' => Auth::id(),
                    'area_code' => $checkout['area_code'],
                    'spot_code' => $checkout['spot_code'],
                    'check_in' => $checkout['pickup_date_raw'],
                    'check_out' => $checkout['return_date_raw'],
                    'duration_nights' => $checkout['nights'],
                    'customer_name' => $checkout['customer_name'],
                    'whatsapp_number' => $checkout['whatsapp_number'],
                    'guest_count' => $checkout['guest_count'],
                    'spot_price_per_night' => $checkout['zone_price_per_night'],
                    'guest_fee_per_person' => $checkout['guest_fee_per_person'],
                    'total_price' => $checkout['zone_total'],
                    'status' => $orderStatus,
                ];

                if (Schema::hasColumn('spot_bookings', 'midtrans_order_id')) {
                    $spotData['payment_method'] = $paymentMethod;
                    $spotData['midtrans_order_id'] = $snapToken ? $bookingCode : null;
                    $spotData['midtrans_snap_token'] = $snapToken;
                    $spotData['midtrans_transaction_status'] = $snapToken ? 'pending' : null;
                }

                SpotBooking::create($spotData);
            }

            if (count($checkout['items']) > 0 && Schema::hasTable('equipment_rentals')) {
                $rentalData = [
                    'rental_code' => $rentalCode,
                    'user_id' => Auth::id(),
                    'zone_code' => $checkout['spot_code'],
                    'zone_price_per_night' => $checkout['zone_price_per_night'],
                    'guest_count' => $checkout['guest_count'],
                    'guest_fee_per_person' => $checkout['guest_fee_per_person'],
                    'duration_nights' => $checkout['nights'],
                    'customer_name' => $checkout['customer_name'],
                    'whatsapp_number' => $checkout['whatsapp_number'],
                    'pickup_date' => $checkout['pickup_date_raw'],
                    'return_date' => $checkout['return_date_raw'],
                    'pickup_method' => $checkout['pickup_method'],
                    'delivery_fee' => $checkout['delivery_fee'],
                    'items' => $checkout['items'],
                    'equipment_subtotal' => $checkout['equipment_subtotal'],
                    'zone_total' => $checkout['zone_total'],
                    'grand_total' => $grossAmount,
                    'status' => $orderStatus,
                ];

                if (Schema::hasColumn('equipment_rentals', 'midtrans_order_id')) {
                    $rentalData['payment_method'] = $paymentMethod;
                    $rentalData['midtrans_order_id'] = $snapToken ? $bookingCode : null;
                    $rentalData['midtrans_snap_token'] = $snapToken;
                    $rentalData['midtrans_transaction_status'] = $snapToken ? 'pending' : null;
                }

                EquipmentRental::create($rentalData);
            }
        } catch (\Throwable $e) {
            Log::error('Failed saving booking/rental during checkout', [
                'order_id' => $bookingCode,
                'error' => $e->getMessage(),
            ]);
        }

        session([
            'payment_waiting' => [
                'booking_code' => $bookingCode,
                'rental_code' => $rentalCode,
                'payment_method' => $paymentMethod,
                'payment_method_name' => $selectedMethod['name'] ?? 'Midtrans Snap',
                'unique_code' => $uniqueCode,
                'grand_total' => $grossAmount,
                'spot_code' => $checkout['spot_code'],
                'customer_name' => $checkout['customer_name'],
                'expires_at' => now()->addMinutes(15)->timestamp,
                'midtrans_order_id' => $snapToken ? $bookingCode : null,
                'snap_token' => $snapToken,
                'snap_redirect_url' => $snapRedirectUrl,
            ],
        ]);

        session()->forget(['pending_spot_draft', 'pending_checkout']);

        if ($request->expectsJson() && $snapToken) {
            return response()->json([
                'ok' => true,
                'order_id' => $bookingCode,
                'snap_token' => $snapToken,
                'snap_redirect_url' => $snapRedirectUrl,
                'waiting_url' => route('guest.payment.waiting'),
            ]);
        }

        if ($snapRedirectUrl) {
            return redirect()->away($snapRedirectUrl);
        }

        return redirect()->route('guest.payment.waiting');
    }

    public function showPaymentWaiting(MidtransService $midtrans): View|RedirectResponse
    {
        $waiting = session('payment_waiting');
        if (! $waiting) {
            return redirect()->route('booking.index');
        }

        $midtransEnabled = $midtrans->isConfigured();
        $midtransClientKey = $midtrans->clientKey();
        $midtransSnapJsUrl = $midtrans->snapJsUrl();

        return view('guest.payment-waiting', compact(
            'waiting',
            'midtransEnabled',
            'midtransClientKey',
            'midtransSnapJsUrl'
        ));
    }

    public function show(string $slug): View
    {
        $accommodation = Accommodation::with([
            'category',
            'location',
            'facilities',
            'images',
            'reviews.user',
        ])->where('slug', $slug)->firstOrFail();

        // Similar recommendations in same category or location
        $similarAccommodations = Accommodation::with(['category', 'location'])
            ->where('id', '!=', $accommodation->id)
            ->where('status', 'available')
            ->where(function ($q) use ($accommodation) {
                $q->where('category_id', $accommodation->category_id)
                    ->orWhere('location_id', $accommodation->location_id);
            })
            ->take(3)
            ->get();

        return view('guest.accommodation-detail', compact('accommodation', 'similarAccommodations'));
    }

    public function about(): View
    {
        $locations = Location::where('status', 'active')->withCount('accommodations')->get();

        return view('guest.about', compact('locations'));
    }

    public function info(): View
    {
        return view('guest.info');
    }
}
