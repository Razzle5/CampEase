<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\ExtensionRequest;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today()->format('Y-m-d');

        // Stats
        $todayBookingsCount = Booking::whereDate('created_at', $today)->count();
        $pendingVerificationCount = Booking::whereIn('booking_status', ['Pending', 'Menunggu Verifikasi'])->count();
        $pendingPaymentsCount = Payment::where('payment_status', 'Waiting Verification')->count();
        $todayCheckInCount = Booking::where('check_in', $today)->whereIn('booking_status', ['Confirmed', 'Checked In'])->count();
        $todayCheckOutCount = Booking::where('check_out', $today)->whereIn('booking_status', ['Checked In', 'Checked Out'])->count();
        $pendingExtensionsCount = ExtensionRequest::where('status', 'Pending')->count();

        // Stock and Occupancy
        $totalUnits = Accommodation::sum('stock');
        $activeStaysCount = Booking::where('booking_status', 'Checked In')->count();
        $availableUnitsCount = max(0, $totalUnits - $activeStaysCount);

        // Recent Bookings
        $recentBookings = Booking::with(['user', 'accommodation.location', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('staff.dashboard', compact(
            'todayBookingsCount',
            'pendingVerificationCount',
            'pendingPaymentsCount',
            'todayCheckInCount',
            'todayCheckOutCount',
            'pendingExtensionsCount',
            'totalUnits',
            'activeStaysCount',
            'availableUnitsCount',
            'recentBookings'
        ));
    }
}
