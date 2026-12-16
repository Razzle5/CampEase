@extends('layouts.admin')

@section('title', 'Admin Dashboard - CampEase')
@section('page_title', 'Dashboard Utama Administrator')
@section('page_subtitle', 'Ringkasan performa bisnis, statistik reservasi dan okupansi CampEase')

@section('content')
<!-- METRICS COUNTER CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Total Pendapatan</span>
            <span class="text-2xl font-black text-[#163A2B] mt-1 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Transaksi terverifikasi lunas</span>
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#234B36] flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-wallet"></i>
        </div>
    </div>

    <!-- Total Bookings -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Total Reservasi</span>
            <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $totalBookings }}</span>
            <span class="text-[10px] text-blue-600 font-semibold">Semua waktu</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
    </div>

    <!-- Total Visitors -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Pengunjung Terdaftar</span>
            <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $totalVisitors }}</span>
            <span class="text-[10px] text-purple-600 font-semibold">Akun tamu aktif</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    <!-- Units & Occupancy -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Kapasitas Lapangan</span>
            <div class="flex items-baseline gap-1 mt-1">
                <span class="text-2xl font-black text-emerald-800">{{ $availableUnits }}</span>
                <span class="text-xs text-gray-400">/ {{ $totalAllUnits }} Unit Tersedia</span>
            </div>
            <span class="text-[10px] text-amber-600 font-semibold">{{ $activeStays }} unit terisi saat ini</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-campground"></i>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Chart 1: Monthly Bookings -->
    <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-gray-900">Tren Reservasi & Pendapatan Bulanan</h3>
                <p class="text-xs text-gray-500">Statistik aktivitas booking 6 bulan terakhir</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-gray-50 rounded-lg text-gray-600">6 Bulan</span>
        </div>
        <div class="h-64 sm:h-72">
            <canvas id="monthlyTrendChart"></canvas>
        </div>
    </div>

    <!-- Chart 2: Popular Categories Doughnut -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Kategori Terpopuler</h3>
                    <p class="text-xs text-gray-500">Distribusi pemesanan tipe akomodasi</p>
                </div>
            </div>
            <div class="h-56 flex items-center justify-center">
                <canvas id="categoryDoughnutChart"></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100 text-center">
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center justify-center gap-1">
                <span>Lihat Laporan Lengkap</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>
</div>

<!-- RECENT RESERVATIONS TABLE -->
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-gray-900">Reservasi Terbaru</h3>
            <p class="text-xs text-gray-500">Aktivitas pemesanan tempat camping terakhir</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <span>Lihat Semua Reservasi</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Tamu</th>
                    <th class="py-3 px-6">Akomodasi & Lokasi</th>
                    <th class="py-3 px-6">Jadwal Menginap</th>
                    <th class="py-3 px-6">Total Biaya</th>
                    <th class="py-3 px-6">Status Booking</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentBookings as $b)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-900">
                            {{ $b->booking_code }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $b->user->name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $b->user->email }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-medium text-gray-800 block">{{ $b->accommodation->name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $b->accommodation->location->name }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-gray-900 block">{{ $b->check_in->format('d/m/Y') }} &rarr; {{ $b->check_out->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-gray-500">{{ $b->nights_count }} Malam &bull; {{ $b->guest_count }} Tamu</span>
                        </td>
                        <td class="py-4 px-6 font-bold text-[#234B36]">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $b->status_badge_class }}">
                                {{ $b->booking_status }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('admin.bookings.show', $b->id) }}" class="py-1.5 px-3 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 text-xs font-semibold transition inline-flex items-center gap-1">
                                <i class="fa-solid fa-eye text-[10px]"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400 text-xs">Belum ada reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Initializer -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Monthly Trend Bar/Line
        const ctxTrend = document.getElementById('monthlyTrendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [
                    {
                        label: 'Jumlah Booking',
                        data: {!! json_encode($monthlyBookings) !!},
                        backgroundColor: '#234B36',
                        borderRadius: 8,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Pendapatan (Juta Rp)',
                        data: {!! json_encode(array_map(fn($v) => round($v / 1000000, 2), $monthlyRevenues)) !!},
                        type: 'line',
                        borderColor: '#D9C9A7',
                        backgroundColor: '#D9C9A7',
                        borderWidth: 3,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Booking' },
                        grid: { color: '#F1F5F0' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'Juta Rupiah' },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });

        // Category Popularity Doughnut
        const ctxCat = document.getElementById('categoryDoughnutChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryNames) !!},
                datasets: [{
                    data: {!! json_encode($categoryBookings) !!},
                    backgroundColor: [
                        '#234B36',
                        '#163A2B',
                        '#2E6347',
                        '#D9C9A7',
                        '#8B9D83',
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                }
            }
        });
    });
</script>
@endsection
