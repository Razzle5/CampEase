@extends('layouts.admin')

@section('title', 'Detail Reservasi ' . $booking->booking_code . ' - Admin CampEase')
@section('page_title', 'Detail Reservasi ' . $booking->booking_code)
@section('page_subtitle', 'Tinjau rincian lengkap pesanan, informasi pembayaran dan status akomodasi')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#234B36] hover:underline">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Daftar Reservasi</span>
    </a>

    <div class="flex items-center gap-2">
        <button type="button" onclick="window.print()" class="py-2 px-3.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Invoice</span>
        </button>
        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $booking->status_badge_class }}">
            {{ $booking->booking_status }}
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left 2 Cols -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Accommodation & Stay Details -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-campground text-[#234B36]"></i>
                <span>Informasi Akomodasi</span>
            </h3>

            <div class="flex items-start gap-4 pb-4 border-b border-gray-100">
                <div class="w-32 h-24 rounded-2xl overflow-hidden bg-gray-100 shrink-0">
                    <img src="{{ $booking->accommodation->main_image }}" alt="{{ $booking->accommodation->name }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EBF3EE] text-[#234B36] text-[10px] font-bold uppercase">
                        {{ $booking->accommodation->category->name }}
                    </span>
                    <h4 class="text-base font-bold text-gray-900 mt-1">{{ $booking->accommodation->name }}</h4>
                    <p class="text-xs text-gray-500">{{ $booking->accommodation->location->name }} &bull; {{ $booking->accommodation->location->address }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-xs">
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Check-in</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->check_in->format('d M Y') }}</span>
                    <span class="text-[10px] text-gray-500">Mulai {{ $booking->accommodation->check_in_time }} WIB</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Check-out</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->check_out->format('d M Y') }}</span>
                    <span class="text-[10px] text-gray-500">Maks. {{ $booking->accommodation->check_out_time }} WIB</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Durasi</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->nights_count }} Malam</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Jumlah Tamu</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->guest_count }} Orang</span>
                </div>
            </div>

            @if($booking->notes)
                <div class="mt-4 pt-4 border-t border-gray-100 text-xs">
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Catatan Khusus Tamu:</span>
                    <p class="text-gray-700 italic mt-0.5">"{{ $booking->notes }}"</p>
                </div>
            @endif
        </div>

        <!-- Guest Contact Info -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-user-tag text-[#234B36]"></i>
                <span>Data Tamu & Pemesan</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Nama Lengkap</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->name }}</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">Email</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->email }}</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-bold text-gray-400">WhatsApp / Telepon</span>
                    <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->phone ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Extension Requests History if Any -->
        @if($booking->extensionRequests->count() > 0)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-[#234B36]"></i>
                    <span>Riwayat Perpanjangan Menginap</span>
                </h3>
                <div class="space-y-3">
                    @foreach($booking->extensionRequests as $ext)
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-gray-900">Perpanjangan hingga {{ $ext->new_check_out->format('d M Y') }}</p>
                                <p class="text-[11px] text-gray-500">Biaya Tambahan: Rp {{ number_format($ext->additional_price, 0, ',', '.') }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ext->status_badge_class }}">
                                {{ $ext->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Right Col: Payment & Status Update Form -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Payment Record -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 flex items-center justify-between">
                <span>Rincian Pembayaran</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $booking->payment->status_badge_class ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $booking->payment->payment_status ?? 'Unpaid' }}
                </span>
            </h3>

            <div class="text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-500">Metode Bayar:</span>
                    <span class="font-semibold text-gray-800">{{ $booking->payment->payment_method ?? 'Bank Transfer' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Tagihan:</span>
                    <span class="font-black text-[#234B36] text-sm">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($booking->payment && $booking->payment->payment_proof)
                <div class="pt-3 border-t border-gray-100">
                    <span class="block text-[10px] font-bold uppercase text-gray-400 mb-2">Foto Bukti Transfer:</span>
                    <a href="{{ $booking->payment->payment_proof }}" target="_blank" class="block rounded-2xl overflow-hidden border border-gray-200 hover:opacity-90 transition">
                        <img src="{{ $booking->payment->payment_proof }}" alt="Bukti Transfer" class="w-full h-40 object-cover">
                    </a>
                </div>
            @endif
        </div>

        <!-- Override Status Form for Admin -->
        <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-md">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-user-shield text-[#234B36]"></i>
                <span>Override Status (Hak Admin)</span>
            </h3>

            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Status Baru</label>
                    <select name="booking_status" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-bold text-gray-800 bg-gray-50">
                        <option value="Pending" {{ $booking->booking_status === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Menunggu Pembayaran" {{ $booking->booking_status === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="Menunggu Verifikasi" {{ $booking->booking_status === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Confirmed" {{ $booking->booking_status === 'Confirmed' ? 'selected' : '' }}>Confirmed (Terkonfirmasi)</option>
                        <option value="Checked In" {{ $booking->booking_status === 'Checked In' ? 'selected' : '' }}>Checked In</option>
                        <option value="Checked Out" {{ $booking->booking_status === 'Checked Out' ? 'selected' : '' }}>Checked Out (Selesai)</option>
                        <option value="Cancelled" {{ $booking->booking_status === 'Cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                        <option value="Rejected" {{ $booking->booking_status === 'Rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase text-white bg-[#234B36] hover:bg-[#163A2B] shadow-md transition">
                    Simpan Perubahan Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
