@extends('layouts.admin')

@section('title', 'Detail Pengunjung - ' . $user->name)
@section('page_title', 'Profil & Riwayat Pengunjung')
@section('page_subtitle', 'Detail informasi tamu: ' . $user->name)

@section('content')
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#234B36] hover:underline">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Data Pengunjung</span>
    </a>

    <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
        @csrf
        <button type="submit" class="py-2 px-4 rounded-xl text-xs font-bold transition {{ $user->status === 'active' ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
            {{ $user->status === 'active' ? 'Nonaktifkan Akun Pengunjung' : 'Aktifkan Akun Pengunjung' }}
        </button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- User Card -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex flex-col items-center text-center">
        <div class="w-20 h-20 rounded-3xl bg-[#234B36] text-[#D9C9A7] flex items-center justify-center font-bold text-2xl uppercase shadow-md mb-4">
            {{ substr($user->name, 0, 2) }}
        </div>
        <h3 class="text-base font-bold text-gray-900">{{ $user->name }}</h3>
        <p class="text-xs text-gray-500 mt-0.5">{{ $user->email }}</p>

        <span class="mt-3 px-3 py-0.5 rounded-full text-[10px] font-bold border {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-rose-100 text-rose-800 border-rose-200' }}">
            Status: {{ ucfirst($user->status) }}
        </span>

        <div class="w-full mt-6 pt-6 border-t border-gray-100 text-left text-xs space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-400">WhatsApp:</span>
                <span class="font-bold text-gray-800 font-mono">{{ $user->phone ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Kota Asal:</span>
                <span class="font-semibold text-gray-800">{{ $user->address ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Terdaftar:</span>
                <span class="font-semibold text-gray-800">{{ $user->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Stats & History -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Riwayat Reservasi Pengunjung</h3>
            <p class="text-xs text-gray-500">Daftar booking yang pernah dilakukan oleh {{ $user->name }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="py-3 px-6">Kode</th>
                        <th class="py-3 px-6">Akomodasi</th>
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Total Biaya</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($user->bookings as $b)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-6 font-mono font-bold">{{ $b->booking_code }}</td>
                            <td class="py-3 px-6">{{ $b->accommodation->name ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $b->check_in->format('d/m/Y') }} &rarr; {{ $b->check_out->format('d/m/Y') }}</td>
                            <td class="py-3 px-6 font-bold text-[#234B36]">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-6">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $b->status_badge_class }}">
                                    {{ $b->booking_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400 text-xs">Pengunjung ini belum memiliki riwayat reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
