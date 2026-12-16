<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\Booking;
use App\Models\EquipmentRental;
use App\Models\Facility;
use App\Models\Location;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Catalog of camping equipment available for rent on the landing page.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getEquipmentCatalog(): array
    {
        return [
            [
                'id' => 'kompor-camping-lipat',
                'name' => 'Kompor Camping Lipat',
                'category' => 'Masak & Logistik',
                'specs' => 'Tahan Air • Mudah Dipasang • Ringan',
                'rating' => 4.8,
                'reviews_count' => 128,
                'price' => 100000,
                'cart_price' => 100000,
                'image' => 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'stove',
            ],
            [
                'id' => 'tenda-camping-dome-4',
                'name' => 'Tenda Camping Dome 4 Orang',
                'category' => 'Alat Tidur',
                'specs' => 'Tahan Air • Mudah Dipasang • Ringan',
                'rating' => 4.8,
                'reviews_count' => 128,
                'price' => 100000,
                'cart_price' => 100000,
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'tent',
            ],
            [
                'id' => 'meja-lipat-camping',
                'name' => 'Meja Lipat Camping',
                'category' => 'Masak & Logistik',
                'specs' => 'Tahan Air • Mudah Dipasang • Ringan',
                'rating' => 4.8,
                'reviews_count' => 128,
                'price' => 100000,
                'cart_price' => 50000,
                'image' => 'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'table',
            ],
            [
                'id' => 'sleeping-bag-polar',
                'name' => 'Sleeping Bag Polar',
                'category' => 'Alat Tidur',
                'specs' => 'Hangat • Ringan • Anti Lembab',
                'rating' => 4.9,
                'reviews_count' => 94,
                'price' => 35000,
                'cart_price' => 35000,
                'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'sleeping-bag',
            ],
            [
                'id' => 'matras-camping-foil',
                'name' => 'Matras Camping Foil',
                'category' => 'Alat Tidur',
                'specs' => 'Tahan Air • Empuk • Ringan',
                'rating' => 4.7,
                'reviews_count' => 76,
                'price' => 25000,
                'cart_price' => 25000,
                'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'mat',
            ],
            [
                'id' => 'nesting-cooking-set',
                'name' => 'Nesting Cooking Set',
                'category' => 'Masak & Logistik',
                'specs' => 'Anti Lengket • Kompak • Ringan',
                'rating' => 4.8,
                'reviews_count' => 112,
                'price' => 45000,
                'cart_price' => 45000,
                'image' => 'https://images.unsplash.com/photo-1525811902-f2342640856e?auto=format&fit=crop&w=400&q=80',
                'icon_type' => 'cooking',
            ],
        ];
    }

    public function index(): View
    {
        $equipments = $this->getEquipmentCatalog();

        $campingZones = [
            ['code' => 'E-002', 'name' => 'Zona E-002 (Standard Camp)', 'price' => 100000],
            ['code' => 'E-005', 'name' => 'Zona E-005 (Hilltop View)', 'price' => 125000],
            ['code' => 'G-001', 'name' => 'Zona G-001 (Pine Glamping)', 'price' => 250000],
        ];

        $activeBooking = null;
        try {
            if (Auth::check()) {
                $activeBooking = Booking::with('accommodation')
                    ->where('user_id', Auth::id())
                    ->whereIn('booking_status', ['Confirmed', 'Checked In', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Pending'])
                    ->latest()
                    ->first();
            }
        } catch (\Throwable $e) {
            // Gracefully fall back to default zone preview if DB is not yet running
        }

        return view('guest.home', compact(
            'equipments',
            'campingZones',
            'activeBooking'
        ));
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
        if (!is_array($rawItems) || count($rawItems) === 0) {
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

        $rentalCode = 'RNT-' . strtoupper(Str::random(6));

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

    public function explore(Request $request): View
    {
        $categories = AccommodationCategory::all();
        $locations = Location::where('status', 'active')->get();
        $facilities = Facility::all();

        $query = Accommodation::with(['category', 'location', 'facilities', 'reviews'])
            ->where('status', 'available');

        // Filter by keyword (name or description or location)
        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhereHas('location', function ($locQ) use ($keyword) {
                      $locQ->where('name', 'like', "%{$keyword}%")
                           ->orWhere('address', 'like', "%{$keyword}%");
                  });
            });
        }

        // Filter by category slug
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Filter by location id or slug
        if ($request->filled('location')) {
            $loc = $request->input('location');
            $query->whereHas('location', function ($q) use ($loc) {
                $q->where('id', $loc)->orWhere('slug', $loc);
            });
        }

        // Filter by guest capacity
        if ($request->filled('guests') && is_numeric($request->guests)) {
            $query->where('capacity', '>=', (int)$request->guests);
        }

        // Filter by min/max price
        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price_per_night', '>=', (float)$request->min_price);
        }
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price_per_night', '<=', (float)$request->max_price);
        }

        // Filter by facility
        if ($request->filled('facility')) {
            $facilityId = $request->input('facility');
            $query->whereHas('facilities', function ($q) use ($facilityId) {
                $q->where('facilities.id', $facilityId);
            });
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_low' => $query->orderBy('price_per_night', 'asc'),
            'price_high' => $query->orderBy('price_per_night', 'desc'),
            'capacity' => $query->orderBy('capacity', 'desc'),
            default => $query->latest(),
        };

        $accommodations = $query->paginate(9)->withQueryString();

        return view('guest.explore', compact(
            'accommodations',
            'categories',
            'locations',
            'facilities'
        ));
    }

    public function show(string $slug): View
    {
        $accommodation = Accommodation::with([
            'category',
            'location',
            'facilities',
            'images',
            'reviews.user'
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
}
