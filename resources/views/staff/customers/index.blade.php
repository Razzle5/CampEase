@extends('layouts.staff')

@section('title', 'Data Tamu & Pengunjung - Petugas CampEase')
@section('page_title', 'Direktori Tamu & Pengunjung')
@section('page_subtitle', 'Data kontak pengunjung untuk kemudahan koordinasi reservasi dan kedatangan')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Search Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('staff.customers.index') }}" method="GET" class="flex items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama tamu, email, no HP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('staff.customers.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total Tamu: <strong>{{ $customers->total() }}</strong> orang</span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Nama Pengunjung</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6">No. WhatsApp / HP</th>
                    <th class="py-3 px-6">Kota Asal / Alamat</th>
                    <th class="py-3 px-6">Total Reservasi</th>
                    <th class="py-3 px-6">Terdaftar Sejak</th>
                    <th class="py-3 px-6 text-right">Kontak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($customers as $c)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#234B36] text-[#D9C9A7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                    {{ substr($c->name, 0, 2) }}
                                </div>
                                <span class="font-bold text-gray-900">{{ $c->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-gray-600">{{ $c->email }}</td>
                        <td class="py-4 px-6 font-mono text-gray-800">{{ $c->phone ?? '-' }}</td>
                        <td class="py-4 px-6 text-gray-600 max-w-xs truncate">{{ $c->address ?? '-' }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-100">
                                {{ $c->bookings_count }} Reservasi
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-500">{{ $c->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-right">
                            @if($c->phone)
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $c->phone)) }}" target="_blank"
                                   class="py-1.5 px-3 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition inline-flex items-center gap-1 border border-emerald-200">
                                    <i class="fa-brands fa-whatsapp text-xs"></i>
                                    <span>WhatsApp</span>
                                </a>
                            @else
                                <span class="text-[10px] text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400 text-xs">
                            Tidak ada data tamu ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $customers->links() }}
    </div>
</div>
@endsection
