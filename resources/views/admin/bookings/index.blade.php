@extends('layouts.admin')

@section('title', 'Manajemen Seluruh Reservasi - Admin CampEase')
@section('page_title', 'Data Seluruh Reservasi')
@section('page_subtitle', 'Pantau seluruh aktivitas reservasi glamping & camping dari seluruh kawasan')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Filter Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-64">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode booking, nama, HP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>

            <select name="status" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Status Booking</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Menunggu Pembayaran" {{ request('status') === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="Menunggu Verifikasi" {{ request('status') === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="Checked In" {{ request('status') === 'Checked In' ? 'selected' : '' }}>Checked In</option>
                <option value="Checked Out" {{ request('status') === 'Checked Out' ? 'selected' : '' }}>Checked Out</option>
                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>

            @if(request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.bookings.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total: <strong>{{ $bookings->total() }}</strong> reservasi</span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Pengunjung</th>
                    <th class="py-3 px-6">Akomodasi & Lokasi</th>
                    <th class="py-3 px-6">Tanggal Menginap</th>
                    <th class="py-3 px-6">Total Biaya</th>
                    <th class="py-3 px-6">Status Booking</th>
                    <th class="py-3 px-6">Status Pembayaran</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $b)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-900">
                            {{ $b->booking_code }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $b->user->name ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $b->user->phone ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-medium text-gray-800 block">{{ $b->accommodation->name ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $b->accommodation->location->name ?? '-' }}</span>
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
                        <td class="py-4 px-6">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $b->payment->status_badge_class ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $b->payment->payment_status ?? 'Unpaid' }}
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
                        <td colspan="8" class="py-10 text-center text-gray-400 text-xs">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
