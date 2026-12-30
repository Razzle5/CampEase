@extends('layouts.app')

@section('title', 'Verifikasi QR Check-In ' . $booking->booking_code . ' - CampEase')

@section('content')
@php
    $isReadyForCheckIn = $booking->status === 'Confirmed';
    $isCheckedIn = $booking->status === 'Checked In';
    $totalPaid = $linkedRental ? (float) $linkedRental->grand_total : (float) $booking->total_price;
    $statusStyle = match ($booking->status) {
        'Confirmed' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
        'Checked In' => 'bg-blue-100 text-blue-900 border-blue-300',
        'Cancelled', 'Rejected' => 'bg-rose-100 text-rose-900 border-rose-300',
        default => 'bg-amber-100 text-amber-900 border-amber-300',
    };
@endphp

<div class="min-h-[70vh] py-10 px-4 bg-[#F3F6F3]">
    <div class="max-w-lg mx-auto bg-white rounded-2xl border border-[#D4DFD8] shadow-sm overflow-hidden">
        <div class="bg-[#163A2B] text-white px-6 py-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold text-emerald-200 uppercase tracking-wide">Verifikasi QR Petugas</p>
                <h1 class="text-lg font-extrabold font-mono mt-0.5">{{ $booking->booking_code }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusStyle }}">
                {{ $booking->status }}
            </span>
        </div>

        <div class="p-6 space-y-5 text-sm">
            <dl class="divide-y divide-gray-100 text-xs">
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Nama Pemesan</dt>
                    <dd class="font-bold text-gray-900 text-right">{{ $booking->customer_name }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">No. WhatsApp</dt>
                    <dd class="font-bold text-gray-900 text-right">{{ $booking->whatsapp_number }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Spot Camping</dt>
                    <dd class="font-extrabold text-[#163A2B] text-right">Area {{ $booking->area_code }} / {{ $booking->spot_code }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Jadwal</dt>
                    <dd class="font-bold text-gray-900 text-right">{{ $booking->check_in->format('d M Y') }} s/d {{ $booking->check_out->format('d M Y') }} ({{ $booking->duration_nights }} mlm)</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Jumlah Tamu</dt>
                    <dd class="font-bold text-gray-900 text-right">{{ $booking->guest_count }} Orang</dd>
                </div>
                @if($linkedRental && count($linkedRental->items ?? []) > 0)
                    <div class="py-2.5 flex justify-between gap-4">
                        <dt class="text-[#526058]">Alat Disewa</dt>
                        <dd class="font-bold text-gray-900 text-right">
                            {{ collect($linkedRental->items)->map(fn ($i) => ($i['qty'] ?? 1).'x '.($i['name'] ?? 'Alat'))->implode(', ') }}
                        </dd>
                    </div>
                @endif
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Total Pembayaran</dt>
                    <dd class="font-black text-[#163A2B] text-right">Rp {{ number_format($totalPaid, 0, ',', '.') }}</dd>
                </div>
                <div class="py-2.5 flex justify-between gap-4">
                    <dt class="text-[#526058]">Status Pembayaran</dt>
                    <dd class="font-bold text-gray-900 text-right">
                        {{ $booking->paid_at ? 'Lunas ('.$booking->paid_at->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB)' : 'Belum Lunas' }}
                    </dd>
                </div>
            </dl>

            @if($isReadyForCheckIn)
                <form action="{{ route('checkin.qr.confirm', $booking->booking_code) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] py-3 px-4 rounded-xl bg-[#163A2B] hover:bg-[#0F2A1F] text-white text-sm font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span>Konfirmasi Check-In Sekarang</span>
                    </button>
                </form>
            @elseif($isCheckedIn)
                <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900 font-semibold text-center">
                    Tamu ini sudah berstatus Checked In.
                </div>
            @else
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-semibold text-center">
                    Check-in tidak dapat diproses karena status reservasi: {{ $booking->status }}.
                </div>
            @endif

            <a href="{{ Auth::user()->isAdmin() ? route('admin.orders.index') : route('staff.dashboard') }}"
               class="w-full min-h-[44px] py-2.5 px-4 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-bold flex items-center justify-center transition">
                Kembali ke Panel Operasional
            </a>
        </div>
    </div>
</div>
@endsection
