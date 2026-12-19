@extends('layouts.app')

@section('title', 'Detail Reservasi Spot ' . $spotBooking->booking_code . ' - CampEase')

@section('content')
@php
    $badgeClass = match ($spotBooking->status) {
        'Confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
        default => 'bg-amber-100 text-amber-800 border-amber-200',
    };
    $spotSubtotal = $spotBooking->spot_price_per_night * $spotBooking->duration_nights;
    $guestSubtotal = $spotBooking->guest_count * $spotBooking->guest_fee_per_person * $spotBooking->duration_nights;
@endphp

<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-1.5 text-xs text-emerald-200 hover:text-white mb-2">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Riwayat Booking</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                Detail Reservasi {{ $spotBooking->booking_code }}
            </h1>
            <p class="text-xs text-emerald-100/80 mt-1">
                Gunung Lestari Camping Ground &bull; Camping {{ $spotBooking->area_code }} &bull; Tenda {{ $spotBooking->spot_code }}
            </p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold border {{ $badgeClass }} self-start sm:self-center">
            <i class="fa-solid fa-campground"></i>
            <span>{{ $spotBooking->status }}</span>
        </span>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Info Card -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4">
                    Informasi Tempat &amp; Jadwal
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                        <span class="text-gray-500 block">Kode Tempat Camping</span>
                        <span class="text-lg font-extrabold text-[#163A2B]">{{ $spotBooking->spot_code }}</span>
                        <span class="block text-[11px] text-gray-600 mt-0.5">Area Camping {{ $spotBooking->area_code }}</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                        <span class="text-gray-500 block">Durasi &amp; Pengunjung</span>
                        <span class="text-sm font-bold text-gray-900 block mt-0.5">{{ $spotBooking->duration_nights }} Malam &bull; {{ $spotBooking->guest_count }} Orang</span>
                        <span class="block text-[11px] text-gray-600 mt-0.5">Dibuat: {{ $spotBooking->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-semibold uppercase text-[10px] block">Tanggal Check-In</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->check_in->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-semibold uppercase text-[10px] block">Tanggal Check-Out</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->check_out->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4">
                    Data Pemesan
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 font-semibold uppercase text-[10px] block">Nama Lengkap</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-semibold uppercase text-[10px] block">Nomor WhatsApp</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->whatsapp_number }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Cost Breakdown Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-lg space-y-4">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100">
                    Rincian Biaya
                </h2>

                <div class="space-y-2.5 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Harga Tempat ({{ $spotBooking->duration_nights }} mlm)</span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($spotSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Pengunjung ({{ $spotBooking->guest_count }} org)</span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($guestSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-3 border-t border-gray-100 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-gray-900">Total Tagihan</span>
                        <span class="text-xl font-black text-[#163A2B]">Rp {{ number_format($spotBooking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($spotBooking->status !== 'Cancelled')
                    <form action="{{ route('booking.spot.cancel', $spotBooking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition cursor-pointer">
                            Batalkan Reservasi
                        </button>
                    </form>
                @endif

                <a href="{{ route('guest.booking') }}" class="block w-full py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold text-center transition">
                    Booking Tempat Lagi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
