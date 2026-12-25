<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\Payment;
use App\Models\RentalFine;
use App\Models\SpotBooking;
use App\Services\CampOperationsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected CampOperationsService $operations) {}

    public function index(Request $request): View
    {
        $search = $request->input('q');
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $lastMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        // 1. Pendapatan Bulan Ini (Gabungan sewa alat, booking glamping, & denda lunas)
        $monthlyRevenue = $this->calculateRevenueInRange($monthStart, $now->copy()->endOfDay());
        $prevMonthRevenue = $this->calculateRevenueInRange($lastMonthStart, $lastMonthEnd);
        $revenueDeltaPct = $prevMonthRevenue > 0
            ? round((($monthlyRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1)
            : null;

        // 2. Pesanan Aktif & Menunggu Verifikasi
        $allOrders = $this->operations->getUnifiedOrders($search);
        $activeOrdersCount = $allOrders->whereIn('normalized_status', ['active', 'waiting'])->count();
        $checkedInCount = $allOrders->where('normalized_status', 'active')->count();
        $waitingConfirmCount = $allOrders->where('normalized_status', 'waiting')->count();

        // 3. Stok & Kavling Ready
        $totalEquipmentUnits = Schema::hasTable('equipments') ? (int) Equipment::sum('total_stock') : 0;
        $readyEquipmentUnits = Schema::hasTable('equipments')
            ? (int) Equipment::get()->sum(fn (Equipment $eq) => $eq->ready_stock)
            : 0;
        $damagedUnitsCount = Schema::hasTable('equipments') ? (int) Equipment::sum('damaged_stock') : 0;

        $totalSpots = Schema::hasTable('camping_spots') ? CampingSpot::count() : 0;
        $availableSpots = Schema::hasTable('camping_spots') ? CampingSpot::where('status', 'available')->count() : 0;
        $occupiedSpotsToday = Schema::hasTable('camping_spots') ? CampingSpot::where('status', 'occupied')->count() : 0;

        $totalInventoryAndSpots = $totalEquipmentUnits + $totalSpots;
        $readyInventoryAndSpots = $readyEquipmentUnits + $availableSpots;
        $availabilityPct = $totalInventoryAndSpots > 0
            ? (int) round(($readyInventoryAndSpots / $totalInventoryAndSpots) * 100)
            : 0;

        // 4. Denda & Alat Rusak
        $unpaidFines = Schema::hasTable('rental_fines')
            ? RentalFine::where('status', 'unpaid')->latest()->get()
            : collect();
        $unpaidFinesTotal = (float) $unpaidFines->sum('total_fine');
        $unpaidFinesCount = $unpaidFines->count();

        // 5. Grafik Performa Pendapatan & Transaksi (Mingguan & Bulanan)
        $weeklyChart = $this->buildWeeklyChartData($monthStart);
        $monthlyChart = $this->buildMonthlyChartData($now);

        // 6. Okupansi Tempat Glamping per Area
        $areaOccupancy = $this->operations->getAreaOccupancyStats();
        $overallOccupancyPct = $totalSpots > 0
            ? (int) round(($occupiedSpotsToday / $totalSpots) * 100)
            : 0;

        // 7. Antrean Pemesanan & Pengembalian Terbaru (maks 5 baris)
        $recentOrders = $allOrders->take(5);

        return view('admin.dashboard', compact(
            'search',
            'monthlyRevenue',
            'revenueDeltaPct',
            'activeOrdersCount',
            'checkedInCount',
            'waitingConfirmCount',
            'totalInventoryAndSpots',
            'readyInventoryAndSpots',
            'availabilityPct',
            'occupiedSpotsToday',
            'unpaidFinesTotal',
            'unpaidFinesCount',
            'damagedUnitsCount',
            'weeklyChart',
            'monthlyChart',
            'areaOccupancy',
            'overallOccupancyPct',
            'recentOrders',
            'unpaidFines'
        ));
    }

    private function calculateRevenueInRange(Carbon $start, Carbon $end): float
    {
        $total = 0.0;

        if (Schema::hasTable('equipment_rentals')) {
            $total += (float) EquipmentRental::whereIn('status', ['Confirmed', 'Checked In', 'Completed', 'Selesai'])
                ->whereBetween('created_at', [$start, $end])
                ->sum('grand_total');
        }

        if (Schema::hasTable('spot_bookings')) {
            $total += (float) SpotBooking::whereIn('status', ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'])
                ->whereBetween('created_at', [$start, $end])
                ->sum('total_price');
        }

        if (Schema::hasTable('payments')) {
            $total += (float) Payment::where('payment_status', 'Paid')
                ->whereBetween('created_at', [$start, $end])
                ->sum('payment_amount');
        }

        if (Schema::hasTable('rental_fines')) {
            $total += (float) RentalFine::where('status', 'paid')
                ->whereBetween('paid_at', [$start, $end])
                ->sum('total_fine');
        }

        return $total;
    }

    /**
     * @return array{labels: array<int, string>, rental: array<int, float>, glamping: array<int, float>}
     */
    private function buildWeeklyChartData(Carbon $monthStart): array
    {
        $labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
        $rentalSeries = [];
        $glampingSeries = [];

        for ($w = 0; $w < 4; $w++) {
            $wStart = $monthStart->copy()->addDays($w * 7)->startOfDay();
            $wEnd = $w === 3
                ? $monthStart->copy()->endOfMonth()->endOfDay()
                : $wStart->copy()->addDays(6)->endOfDay();

            $rSum = Schema::hasTable('equipment_rentals')
                ? (float) EquipmentRental::whereIn('status', ['Confirmed', 'Checked In', 'Completed', 'Selesai'])
                    ->whereBetween('created_at', [$wStart, $wEnd])
                    ->sum('grand_total')
                : 0.0;

            $gSum = Schema::hasTable('spot_bookings')
                ? (float) SpotBooking::whereIn('status', ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'])
                    ->whereBetween('created_at', [$wStart, $wEnd])
                    ->sum('total_price')
                : 0.0;

            if (Schema::hasTable('payments')) {
                $gSum += (float) Payment::where('payment_status', 'Paid')
                    ->whereBetween('created_at', [$wStart, $wEnd])
                    ->sum('payment_amount');
            }

            $rentalSeries[] = $rSum;
            $glampingSeries[] = $gSum;
        }

        return [
            'labels' => $labels,
            'rental' => $rentalSeries,
            'glamping' => $glampingSeries,
        ];
    }

    /**
     * @return array{labels: array<int, string>, rental: array<int, float>, glamping: array<int, float>}
     */
    private function buildMonthlyChartData(Carbon $now): array
    {
        $labels = [];
        $rentalSeries = [];
        $glampingSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $mDate = $now->copy()->subMonthsNoOverflow($i);
            $mStart = $mDate->copy()->startOfMonth();
            $mEnd = $mDate->copy()->endOfMonth();

            $labels[] = $mDate->isoFormat('MMM YYYY');

            $rSum = Schema::hasTable('equipment_rentals')
                ? (float) EquipmentRental::whereIn('status', ['Confirmed', 'Checked In', 'Completed', 'Selesai'])
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('grand_total')
                : 0.0;

            $gSum = Schema::hasTable('spot_bookings')
                ? (float) SpotBooking::whereIn('status', ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'])
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('total_price')
                : 0.0;

            if (Schema::hasTable('payments')) {
                $gSum += (float) Payment::where('payment_status', 'Paid')
                    ->whereBetween('created_at', [$mStart, $mEnd])
                    ->sum('payment_amount');
            }

            $rentalSeries[] = $rSum;
            $glampingSeries[] = $gSum;
        }

        return [
            'labels' => $labels,
            'rental' => $rentalSeries,
            'glamping' => $glampingSeries,
        ];
    }
}
