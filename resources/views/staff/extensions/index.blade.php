@extends('layouts.staff')

@section('title', 'Permintaan Perpanjangan Menginap - Petugas CampEase')
@section('page_title', 'Permintaan Perpanjangan Menginap')
@section('page_subtitle', 'Verifikasi permohonan penambahan durasi hari menginap oleh tamu aktif')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Filter Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('staff.extensions.index') }}" method="GET" class="flex items-center gap-3">
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Status Pengajuan</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending (Menunggu Persetujuan)</option>
                <option value="Approved" {{ request('status') === 'Approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>
            @if(request('status'))
                <a href="{{ route('staff.extensions.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total: <strong>{{ $extensions->total() }}</strong> permohonan</span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Tamu & Kontak</th>
                    <th class="py-3 px-6">Akomodasi</th>
                    <th class="py-3 px-6">Jadwal Perpanjangan</th>
                    <th class="py-3 px-6">Biaya Tambahan</th>
                    <th class="py-3 px-6">Status</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($extensions as $ext)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 font-mono font-bold text-gray-900">
                            <a href="{{ route('staff.bookings.show', $ext->booking_id) }}" class="hover:text-[#234B36] hover:underline">
                                {{ $ext->booking->booking_code ?? '-' }}
                            </a>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $ext->booking->user->name ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $ext->booking->user->phone ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6 font-medium text-gray-800">
                            {{ $ext->booking->accommodation->name ?? '-' }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-gray-400 line-through text-[11px] block">{{ $ext->old_check_out->format('d/m/Y') }}</span>
                            <span class="font-bold text-emerald-800 block text-xs">&rarr; {{ $ext->new_check_out->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-gray-500">
                                (+{{ $ext->old_check_out->diffInDays($ext->new_check_out) }} Malam Tambahan)
                            </span>
                        </td>
                        <td class="py-4 px-6 font-bold text-[#234B36]">
                            Rp {{ number_format($ext->additional_price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ext->status_badge_class }}">
                                {{ $ext->status }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($ext->status === 'Pending')
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('staff.extensions.verify', $ext->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menyetujui perpanjangan menginap hingga {{ $ext->new_check_out->format('d/m/Y') }}?')"
                                                class="py-1.5 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1">
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                            <span>Setujui</span>
                                        </button>
                                    </form>

                                    <form action="{{ route('staff.extensions.verify', $ext->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" onclick="return confirm('Tolak permohonan perpanjangan ini?')"
                                                class="py-1.5 px-3 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition border border-rose-200">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-[11px] text-gray-400">
                                    Diverifikasi oleh {{ $ext->verifier->name ?? 'Petugas' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400 text-xs">
                            Tidak ada data permohonan perpanjangan masa menginap.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $extensions->links() }}
    </div>
</div>
@endsection
