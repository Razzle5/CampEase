<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Metric Counters
        $totalVisitors = User::where('role', 'user')->count();
        $totalBookings = Booking::count();
        
        $totalGlampingUnits = Accommodation::whereHas('category', function ($q) {
            $q->whereIn('slug', ['glamping-tent', 'cabin', 'villa-mountain']);
        })->sum('stock');

        $totalCampingSpots = Accommodation::whereHas('category', function ($q) {
            $q->whereIn('slug', ['camping-ground', 'private-camping-area']);
        })->sum('stock');

        $totalRevenue = Payment::where('payment_status', 'Paid')->sum('payment_amount');
        
        $activeStays = Booking::where('booking_status', 'Checked In')->count();
        $totalAllUnits = Accommodation::sum('stock');
        $availableUnits = max(0, $totalAllUnits - $activeStays);

        // 2. Monthly Trend Data (Last 6 Months)
        $months = [];
        $monthlyBookings = [];
        $monthlyRevenues = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthLabel = $date->isoFormat('MMM Y');
            $year = $date->year;
            $monthNum = $date->month;

            $months[] = $monthLabel;

            // Monthly bookings
            $bCount = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $monthNum)
                ->count();
            $monthlyBookings[] = $bCount;

            // Monthly revenue
            $rev = Payment::where('payment_status', 'Paid')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $monthNum)
                ->sum('payment_amount');
            $monthlyRevenues[] = (float)$rev;
        }

        // 3. Category Popularity Breakdown
        $categories = AccommodationCategory::withCount('accommodations')->get();
        $categoryNames = [];
        $categoryBookings = [];

        foreach ($categories as $cat) {
            $categoryNames[] = $cat->name;
            $bCount = Booking::whereHas('accommodation', function ($q) use ($cat) {
                $q->where('category_id', $cat->id);
            })->count();
            $categoryBookings[] = $bCount;
        }

        // 4. Recent Bookings
        $recentBookings = Booking::with(['user', 'accommodation.location', 'payment'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalVisitors',
            'totalBookings',
            'totalGlampingUnits',
            'totalCampingSpots',
            'totalRevenue',
            'activeStays',
            'availableUnits',
            'totalAllUnits',
            'months',
            'monthlyBookings',
            'monthlyRevenues',
            'categoryNames',
            'categoryBookings',
            'recentBookings'
        ));
    }
}
