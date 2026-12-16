@extends('layouts.admin')

@section('title', 'Laporan Statistik & Pendapatan - Admin CampEase')
@section('page_title', 'Laporan Statistik & Pendapatan')
@section('page_subtitle', 'Analisis komprehensif pemesanan, pendapatan keuangan, dan tingkat okupansi lapangan')

@section('content')
<!-- DATE FILTER & EXPORT HEADER -->
<div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
        <div>
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-800 bg-gray-50 font-semibold outline-hidden">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-800 bg-gray-50 font-semibold outline-hidden">
        </div>
        <div class="flex items-end pt-5">
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition flex items-center gap-1.5">
                <i class="fa-solid fa-filter text-xs"></i>
                <span>Terapkan Rentang</span>
            </button>
        </div>
    </form>

    <div class="flex items-center gap-2 pt-2 lg:pt-0">
        <a href="{{ route('admin.reports.export-csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
           class="py-2 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-file-csv text-sm"></i>
            <span>Export CSV / Excel</span>
        </a>
        <button type="button" onclick="window.print()" class="py-2 px-4 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Laporan</span>
        </button>
    </div>
</div>

<!-- KEY METRIC SUMMARY CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Total Pendapatan</span>
            <span class="text-2xl font-black text-[#163A2B] mt-1 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            <span class="text-[10px] text-emerald-600 font-semibold">Pada periode terpilih</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#234B36] flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-sack-dollar"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Volume Booking</span>
            <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $totalBookings }}</span>
            <span class="text-[10px] text-blue-600 font-semibold">Reservasi masuk</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Tamu Dilayani</span>
            <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $totalGuests }}</span>
            <span class="text-[10px] text-purple-600 font-semibold">Total orang menginap</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-person-shelter"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Tingkat Okupansi</span>
            <span class="text-2xl font-black text-emerald-800 mt-1 block">{{ $occupancyRate }}%</span>
            <span class="text-[10px] text-amber-600 font-semibold">Rasio unit terpakai</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-chart-pie"></i>
        </div>
    </div>
</div>

<!-- BREAKDOWNS (LOCATION & CATEGORY) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Location Performance -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-map-pin text-[#234B36]"></i>
            <span>Performa Kawasan Wisata Terpopuler</span>
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="py-2.5 px-4">Nama Kawasan</th>
                        <th class="py-2.5 px-4 text-center">Jumlah Booking</th>
                        <th class="py-2.5 px-4 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($locations as $loc)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-4 font-bold text-gray-800">{{ $loc['name'] }}</td>
                            <td class="py-3 px-4 text-center font-semibold text-gray-700">{{ $loc['count'] }}</td>
                            <td class="py-3 px-4 text-right font-black text-[#234B36]">
                                Rp {{ number_format($loc['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Performance -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
        <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-campground text-[#234B36]"></i>
            <span>Performa Jenis Akomodasi</span>
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="py-2.5 px-4">Kategori</th>
                        <th class="py-2.5 px-4 text-center">Jumlah Booking</th>
                        <th class="py-2.5 px-4 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($categories as $cat)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-4 font-bold text-gray-800">{{ $cat['name'] }}</td>
                            <td class="py-3 px-4 text-center font-semibold text-gray-700">{{ $cat['count'] }}</td>
                            <td class="py-3 px-4 text-right font-black text-[#234B36]">
                                Rp {{ number_format($cat['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DETAILED BOOKINGS RECORD TABLE -->
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-gray-900">Rincian Data Reservasi Periode Ini</h3>
            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Pengunjung</th>
                    <th class="py-3 px-6">Akomodasi & Kawasan</th>
                    <th class="py-3 px-6">Jadwal Menginap</th>
                    <th class="py-3 px-6">Status Booking</th>
                    <th class="py-3 px-6">Status Pembayaran</th>
                    <th class="py-3 px-6 text-right">Total Biaya</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $b)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-900">{{ $b->booking_code }}</td>
                        <td class="py-4 px-6">{{ $b->user->name ?? '-' }}</td>
                        <td class="py-4 px-6">{{ $b->accommodation->name ?? '-' }} ({{ $b->accommodation->location->name ?? '-' }})</td>
                        <td class="py-4 px-6">{{ $b->check_in->format('d/m/Y') }} &rarr; {{ $b->check_out->format('d/m/Y') }} ({{ $b->nights_count }} Malam)</td>
                        <td class="py-4 px-6">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $b->status_badge_class }}">
                                {{ $b->booking_status }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $b->payment->status_badge_class ?? 'bg-gray-100' }}">
                                {{ $b->payment->payment_status ?? 'Unpaid' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-black text-[#234B36]">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400 text-xs">Tidak ada data reservasi pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
