<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\Booking;
use App\Models\Location;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Query bookings in date range
        $bookingsQuery = Booking::with(['user', 'accommodation.location', 'accommodation.category', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $bookings = (clone $bookingsQuery)->latest()->get();

        // Metrics
        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->where('booking_status', '!=', 'Cancelled')
            ->where('booking_status', '!=', 'Rejected')
            ->sum('total_price');
        $totalGuests = $bookings->sum('guest_count');

        // Total capacity available in range
        $totalUnits = Accommodation::sum('stock');
        $daysCount = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
        $totalUnitNightsPossible = $totalUnits * $daysCount;
        $totalNightsBooked = $bookings->whereNotIn('booking_status', ['Cancelled', 'Rejected'])->sum(fn($b) => $b->nights_count);
        $occupancyRate = $totalUnitNightsPossible > 0 ? round(($totalNightsBooked / $totalUnitNightsPossible) * 100, 1) : 0;

        // Breakdown by Location
        $locations = Location::all()->map(function ($loc) use ($startDate, $endDate) {
            $locBookings = Booking::whereHas('accommodation', function ($q) use ($loc) {
                $q->where('location_id', $loc->id);
            })->whereDate('created_at', '>=', $startDate)
              ->whereDate('created_at', '<=', $endDate)
              ->whereNotIn('booking_status', ['Cancelled', 'Rejected']);

            return [
                'name' => $loc->name,
                'count' => $locBookings->count(),
                'revenue' => $locBookings->sum('total_price'),
            ];
        });

        // Breakdown by Category
        $categories = AccommodationCategory::all()->map(function ($cat) use ($startDate, $endDate) {
            $catBookings = Booking::whereHas('accommodation', function ($q) use ($cat) {
                $q->where('category_id', $cat->id);
            })->whereDate('created_at', '>=', $startDate)
              ->whereDate('created_at', '<=', $endDate)
              ->whereNotIn('booking_status', ['Cancelled', 'Rejected']);

            return [
                'name' => $cat->name,
                'count' => $catBookings->count(),
                'revenue' => $catBookings->sum('total_price'),
            ];
        });

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'bookings',
            'totalBookings',
            'totalRevenue',
            'totalGuests',
            'occupancyRate',
            'locations',
            'categories'
        ));
    }

    public function exportCsv(Request $request): Response
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $bookings = Booking::with(['user', 'accommodation.location', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $filename = "laporan-campease-{$startDate}-sd-{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($bookings) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'Kode Booking',
                'Nama Tamu',
                'Email',
                'WhatsApp',
                'Akomodasi',
                'Kawasan Lokasi',
                'Check-in',
                'Check-out',
                'Malam',
                'Tamu',
                'Total Biaya (Rp)',
                'Status Booking',
                'Status Pembayaran',
                'Tanggal Booking'
            ]);

            foreach ($bookings as $b) {
                fputcsv($file, [
                    $b->booking_code,
                    $b->user->name ?? '-',
                    $b->user->email ?? '-',
                    $b->user->phone ?? '-',
                    $b->accommodation->name ?? '-',
                    $b->accommodation->location->name ?? '-',
                    $b->check_in->format('Y-m-d'),
                    $b->check_out->format('Y-m-d'),
                    $b->nights_count,
                    $b->guest_count,
                    $b->total_price,
                    $b->booking_status,
                    $b->payment->payment_status ?? 'Unpaid',
                    $b->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
