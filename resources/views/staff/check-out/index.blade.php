@extends('layouts.staff')

@section('title', 'Layanan Check-out Pengunjung - Petugas CampEase')
@section('page_title', 'Layanan Check-out Pengunjung')
@section('page_subtitle', 'Pemeriksaan pengembalian tenda/kabin dan pelepasan deposit')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Search Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('staff.checkout.index') }}" method="GET" class="flex items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode booking, nama tamu, no HP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('staff.checkout.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <div class="flex items-center gap-2 text-xs text-gray-600 font-medium">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            <span>Jadwal Hari Ini: <strong>{{ \Carbon\Carbon::parse($today)->format('d F Y') }}</strong></span>
        </div>
    </div>

    <!-- Check-out Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Tamu & Kontak</th>
                    <th class="py-3 px-6">Akomodasi</th>
                    <th class="py-3 px-6">Jadwal Selesai Menginap</th>
                    <th class="py-3 px-6">Status</th>
                    <th class="py-3 px-6 text-right">Aksi Check-out</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $b)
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
                            <div class="flex items-center gap-1.5 font-semibold {{ $b->check_out->isToday() ? 'text-amber-700 font-bold' : 'text-gray-800' }}">
                                <i class="fa-solid fa-calendar-xmark text-xs"></i>
                                <span>{{ $b->check_out->format('d/m/Y') }}</span>
                            </div>
                            <span class="text-[10px] text-gray-400">Batas maks: {{ $b->accommodation->check_out_time }} WIB</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $b->status_badge_class }}">
                                {{ $b->booking_status }}
                            </span>
                            @if($b->check_out_at)
                                <span class="text-[10px] text-gray-400 block mt-0.5">Checked Out: {{ $b->check_out_at->format('H:i') }} WIB</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($b->booking_status === 'Checked In')
                                <form action="{{ route('staff.checkout.process', $b->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Proses check-out untuk tamu {{ $b->user->name }}?')"
                                            class="py-1.5 px-3.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                                        <i class="fa-solid fa-door-closed text-xs"></i>
                                        <span>Proses Check-out</span>
                                    </button>
                                </form>
                            @else
                                <span class="text-xs font-semibold text-gray-500 flex items-center justify-end gap-1">
                                    <i class="fa-solid fa-flag-checkered"></i> Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-400 text-xs">
                            Tidak ada tamu yang sedang menginap atau menunggu check-out.
                        </td>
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
