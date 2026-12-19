@extends('layouts.app')

@section('title', 'Riwayat Booking Saya - CampEase')

@section('content')
<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-[#D9C9A7]">Akun Pengunjung</span>
        <h1 class="text-2xl sm:text-3xl font-black font-serif mt-1">Riwayat Booking & Reservasi Saya</h1>
        <p class="text-xs text-emerald-100/80 mt-1">Kelola reservasi glamping, pantau status pembayaran, dan lakukan perpanjangan menginap.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    @if($spotBookings->count() > 0)
        <div>
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#234B36] mb-3 flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Reservasi Tempat Camping (Peta Gunung Lestari)</span>
            </h2>
            <div class="space-y-4">
                @foreach($spotBookings as $spot)
                    @php
                        $badgeClass = match ($spot->status) {
                            'Confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                    @endphp
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs hover:shadow-md transition flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-[#163A2B] text-[#FACC15] flex flex-col items-center justify-center shrink-0 font-extrabold">
                                <span class="text-[10px] text-emerald-200 uppercase">Spot</span>
                                <span class="text-sm">{{ $spot->spot_code }}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-mono text-xs font-black px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-800">
                                        {{ $spot->booking_code }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeClass }}">
                                        {{ $spot->status }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-gray-900">
                                    <a href="{{ route('booking.show', $spot->booking_code) }}" class="hover:text-[#234B36]">
                                        Camping {{ $spot->area_code }} &mdash; Tenda {{ $spot->spot_code }}
                                    </a>
                                </h3>
                                <p class="text-xs text-gray-500">Gunung Lestari Camping Ground &bull; {{ $spot->customer_name }} ({{ $spot->whatsapp_number }})</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 text-xs text-gray-600 border-y lg:border-y-0 lg:border-x border-gray-100 py-3 lg:py-0 lg:px-6 w-full lg:w-auto">
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Jadwal</span>
                                <span class="font-bold text-gray-900 mt-0.5 block">
                                    {{ $spot->check_in->format('d M Y') }} &rarr; {{ $spot->check_out->format('d M Y') }}
                                </span>
                                <span class="text-[10px] text-gray-500">({{ $spot->duration_nights }} Malam)</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Pengunjung</span>
                                <span class="font-bold text-gray-900 mt-0.5 block">{{ $spot->guest_count }} Orang</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Total Biaya</span>
                                <span class="font-black text-[#234B36] text-sm mt-0.5 block">
                                    Rp {{ number_format($spot->total_price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 w-full lg:w-auto justify-end">
                            <a href="{{ route('booking.show', $spot->booking_code) }}"
                               class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-eye text-xs"></i>
                                <span>Detail Reservasi</span>
                            </a>

                            @if($spot->status !== 'Cancelled')
                                <form action="{{ route('booking.spot.cancel', $spot->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi tempat ini?')">
                                    @csrf
                                    <button type="submit" class="py-2.5 px-3 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition cursor-pointer" title="Batalkan Booking">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(isset($equipmentRentals) && $equipmentRentals->count() > 0)
        <div>
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#234B36] mb-3 flex items-center gap-2">
                <i class="fa-solid fa-toolbox"></i>
                <span>Pesanan Sewa Peralatan Camping</span>
            </h2>
            <div class="space-y-4">
                @foreach($equipmentRentals as $rental)
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs hover:shadow-md transition flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#163A2B] flex flex-col items-center justify-center shrink-0 font-extrabold border border-emerald-100">
                                <i class="fa-solid fa-campground text-lg"></i>
                                <span class="text-[10px] mt-0.5">{{ $rental->zone_code }}</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-mono text-xs font-black px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-800">
                                        {{ $rental->rental_code }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-50 text-emerald-700 border-emerald-200">
                                        {{ $rental->status }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-gray-900">
                                    {{ collect($rental->items)->map(fn($i) => $i['name'] . ' (x' . $i['qty'] . ')')->implode(', ') }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $rental->pickup_method === 'delivery' ? 'Antar ke Area Camping' : 'Ambil di Basecamp' }} &bull; {{ $rental->customer_name }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 text-xs text-gray-600 border-y lg:border-y-0 lg:border-x border-gray-100 py-3 lg:py-0 lg:px-6 w-full lg:w-auto">
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Jadwal Sewa</span>
                                <span class="font-bold text-gray-900 mt-0.5 block">
                                    {{ $rental->pickup_date->format('d M Y') }} &rarr; {{ $rental->return_date->format('d M Y') }}
                                </span>
                                <span class="text-[10px] text-gray-500">({{ $rental->duration_nights }} Malam)</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Subtotal Alat</span>
                                <span class="font-bold text-gray-900 mt-0.5 block">Rp {{ number_format($rental->equipment_subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold text-gray-400">Total Bayar</span>
                                <span class="font-black text-[#234B36] text-sm mt-0.5 block">
                                    Rp {{ number_format($rental->grand_total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($bookings->count() > 0)
        <div>
            @if($spotBookings->count() > 0)
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#234B36] mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-campground"></i>
                    <span>Reservasi Akomodasi &amp; Glamping</span>
                </h2>
            @endif
            <div class="space-y-4">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-xs hover:shadow-md transition flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <!-- Left: Code & Accommodation Info -->
                    <div class="flex items-start gap-4">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden bg-gray-100 shrink-0 hidden sm:block">
                            <img src="{{ $booking->accommodation->main_image }}" alt="{{ $booking->accommodation->name }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-mono text-xs font-black px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-800">
                                    {{ $booking->booking_code }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $booking->status_badge_class }}">
                                    {{ $booking->booking_status }}
                                </span>
                            </div>
                            <h2 class="text-base font-bold text-gray-900">
                                <a href="{{ route('booking.show', $booking->booking_code) }}" class="hover:text-[#234B36]">
                                    {{ $booking->accommodation->name }}
                                </a>
                            </h2>
                            <p class="text-xs text-gray-500">{{ $booking->accommodation->location->name }}</p>
                        </div>
                    </div>

                    <!-- Middle: Dates & Guests -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 text-xs text-gray-600 border-y lg:border-y-0 lg:border-x border-gray-100 py-3 lg:py-0 lg:px-6 w-full lg:w-auto">
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-gray-400">Jadwal</span>
                            <span class="font-bold text-gray-900 mt-0.5 block">
                                {{ $booking->check_in->format('d M Y') }} &rarr; {{ $booking->check_out->format('d M Y') }}
                            </span>
                            <span class="text-[10px] text-gray-500">({{ $booking->nights_count }} Malam)</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-gray-400">Tamu</span>
                            <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->guest_count }} Orang</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-gray-400">Total Biaya</span>
                            <span class="font-black text-[#234B36] text-sm mt-0.5 block">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Right: Actions -->
                    <div class="flex items-center gap-2 w-full lg:w-auto justify-end">
                        <a href="{{ route('booking.show', $booking->booking_code) }}" 
                           class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                            <i class="fa-solid fa-eye text-xs"></i>
                            <span>Detail Reservasi</span>
                        </a>

                        @if(in_array($booking->booking_status, ['Pending', 'Menunggu Pembayaran']))
                            <form action="{{ route('booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                                @csrf
                                <button type="submit" class="py-2.5 px-3 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition" title="Batalkan Booking">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
            </div>
        </div>
    @elseif($spotBookings->count() === 0 && (!isset($equipmentRentals) || $equipmentRentals->count() === 0))
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#234B36] flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Belum Ada Riwayat Reservasi</h3>
            <p class="text-xs text-gray-500 mb-6">
                Anda belum pernah melakukan booking akomodasi. Temukan keindahan alam perbukitan dan pesan glamping impian Anda sekarang!
            </p>
            <a href="{{ route('guest.booking') }}" class="inline-flex items-center gap-2 py-3 px-6 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Booking Tempat Camping</span>
            </a>
        </div>
    @endif
</div>
@endsection
