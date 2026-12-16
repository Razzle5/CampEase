@extends('layouts.staff')

@section('title', 'Dashboard Petugas - CampEase')
@section('page_title', 'Dashboard Petugas Lapangan')
@section('page_subtitle', 'Pantau aktivitas check-in, check-out, verifikasi booking dan ketersediaan unit')

@section('content')
<!-- STATS COUNTER CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Booking Hari Ini</span>
            <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $todayBookingsCount }}</span>
            <span class="text-[10px] text-emerald-600 font-semibold">Tercatat masuk sistem</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#234B36] flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Perlu Verifikasi</span>
            <span class="text-2xl font-black text-indigo-900 mt-1 block">{{ $pendingVerificationCount }}</span>
            <span class="text-[10px] text-indigo-600 font-semibold">{{ $pendingPaymentsCount }} Pembayaran baru</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Jadwal Check-in</span>
            <span class="text-2xl font-black text-blue-900 mt-1 block">{{ $todayCheckInCount }}</span>
            <span class="text-[10px] text-blue-600 font-semibold">Kedatangan hari ini</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-door-open"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
        <div>
            <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Unit Terisi / Sedia</span>
            <div class="flex items-baseline gap-1 mt-1">
                <span class="text-2xl font-black text-emerald-800">{{ $activeStaysCount }}</span>
                <span class="text-xs text-gray-400">/ {{ $totalUnits }} unit</span>
            </div>
            <span class="text-[10px] text-gray-500 font-semibold">{{ $availableUnitsCount }} unit kosong</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-campground"></i>
        </div>
    </div>
</div>

<!-- QUICK ACTION SHORTCUTS -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('staff.payments.index') }}" class="p-4 bg-white rounded-2xl border border-gray-100 hover:border-[#234B36] shadow-xs flex items-center gap-3 transition group">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-base group-hover:bg-[#234B36] group-hover:text-white transition">
            <i class="fa-solid fa-money-bill-transfer"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-900 block">Verifikasi Pembayaran</span>
            <span class="text-[10px] text-gray-500">Cek mutasi & foto transfer</span>
        </div>
    </a>

    <a href="{{ route('staff.checkin.index') }}" class="p-4 bg-white rounded-2xl border border-gray-100 hover:border-[#234B36] shadow-xs flex items-center gap-3 transition group">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-base group-hover:bg-[#234B36] group-hover:text-white transition">
            <i class="fa-solid fa-user-check"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-900 block">Proses Check-in</span>
            <span class="text-[10px] text-gray-500">Sambut kedatangan tamu</span>
        </div>
    </a>

    <a href="{{ route('staff.extensions.index') }}" class="p-4 bg-white rounded-2xl border border-gray-100 hover:border-[#234B36] shadow-xs flex items-center gap-3 transition group">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-base group-hover:bg-[#234B36] group-hover:text-white transition">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div>
            <span class="text-xs font-bold text-gray-900 block">Permintaan Perpanjangan</span>
            <span class="text-[10px] text-gray-500">{{ $pendingExtensionsCount }} permintaan pending</span>
        </div>
    </a>
</div>

<!-- RECENT BOOKINGS TABLE -->
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-gray-900">Aktivitas Reservasi Terbaru</h3>
            <p class="text-xs text-gray-500">Daftar booking yang baru masuk ke sistem</p>
        </div>
        <a href="{{ route('staff.bookings.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <span>Lihat Semua</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Pengunjung</th>
                    <th class="py-3 px-6">Akomodasi</th>
                    <th class="py-3 px-6">Tanggal Menginap</th>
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
                            <span class="text-[10px] text-gray-400">{{ $b->user->phone ?? $b->user->email }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-medium text-gray-800 block">{{ $b->accommodation->name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $b->accommodation->location->name }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-gray-900 block">{{ $b->check_in->format('d/m/Y') }} &rarr; {{ $b->check_out->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-gray-500">({{ $b->nights_count }} Malam &bull; {{ $b->guest_count }} Tamu)</span>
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
                            <a href="{{ route('staff.bookings.show', $b->id) }}" class="py-1.5 px-3 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 text-xs font-semibold transition inline-flex items-center gap-1">
                                <i class="fa-solid fa-eye text-[10px]"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400 text-xs">Belum ada aktivitas reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
