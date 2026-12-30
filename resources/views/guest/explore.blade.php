@extends('layouts.app')

@section('title', 'Booking Tempat Camping - Gunung Lestari | CampEase')

@section('content')
<div class="min-h-screen py-6 sm:py-8" style="background: linear-gradient(180deg, #0B2612 0%, #103319 60%, #0B2612 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Equipment Rental Receipt Banner --}}
        @if(session('rental_receipt'))
            @php $rental = session('rental_receipt'); @endphp
            <div class="mb-6 bg-white rounded-2xl p-5 sm:p-6 shadow-2xl border-2 border-[#4ADE80] text-gray-900">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-xl"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Sewa Peralatan &amp; Reservasi Terkonfirmasi</span>
                            <h2 class="text-lg font-extrabold text-gray-900">Kode Sewa: {{ $rental['rental_code'] }}</h2>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#144525] text-white text-xs font-extrabold">
                        <i class="fa-solid fa-campground text-[#4ADE80]"></i>
                        Zona {{ $rental['zone_code'] }} ({{ $rental['nights'] }} Malam)
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 text-xs">
                    <div>
                        <span class="text-gray-500 block">Penyewa</span>
                        <span class="font-bold text-gray-900">{{ $rental['customer_name'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Pengambilan</span>
                        <span class="font-bold text-gray-900">{{ $rental['pickup_date'] }} &ndash; {{ $rental['return_date'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Metode</span>
                        <span class="font-bold text-gray-900">{{ $rental['pickup_method'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Total Pembayaran</span>
                        <span class="font-extrabold text-[#164E23] text-sm">Rp {{ number_format($rental['grand_total'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Top Badge Pill --}}
        <div class="mb-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-[#F4F7F2] text-[#144525] text-xs font-bold shadow-xs">
                <i class="fa-solid fa-map-location-dot text-xs"></i>
                <span>Peta Reservasi</span>
            </span>
        </div>

        {{-- Header Banner --}}
        <div class="bg-[#184B20] border border-white/10 rounded-2xl px-5 sm:px-7 py-4 sm:py-5 shadow-lg mb-6">
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                Gunung Lestari Camping Ground
            </h1>
            <p class="text-xs sm:text-sm text-emerald-100/80 mt-1">
                Alam, Petualangan, dan Ketentraman &mdash; Peta Interaktif 25 Camp (Area A - E)
            </p>
        </div>

        {{-- Main 2-Column Layout --}}
        @php
            $receipt = $pendingSpotDraft ?? session('pending_spot_draft');
            $showOrderCard = !empty($receipt);
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- LEFT COLUMN: Interactive Map + Zone Cards <-> Equipment Catalog --}}
            <div class="lg:col-span-8">

                {{-- LEFT VIEW 1: Interactive Map + Legend + Area Spot Cards --}}
                <div id="left-map-section" class="{{ $showOrderCard ? 'hidden' : '' }} space-y-4">

                @if(empty($areas) || $defaultArea === null)
                    <div class="bg-[#18481F] border border-white/15 rounded-2xl p-10 text-center text-white">
                        <i class="fa-solid fa-map text-3xl text-emerald-300/60 mb-3"></i>
                        <h2 class="text-base sm:text-lg font-bold">Denah Area Camping Belum Tersedia</h2>
                        <p class="text-xs text-emerald-100/75 mt-1">
                            Data area dan kavling camping belum ditambahkan oleh admin.
                        </p>
                    </div>
                @else
                {{-- Interactive Map Container --}}
                <div class="relative w-full aspect-[1024/648] rounded-2xl overflow-hidden shadow-2xl border border-white/15 bg-[#12351A] select-none" id="camping-map-container">
                    <img src="{{ asset('images/camping-map.jpg') }}"
                         alt="Peta Interaktif Gunung Lestari Camping Ground"
                         class="w-full h-full object-cover pointer-events-none">

                    {{-- Area Label Buttons on Map --}}
                    @foreach($areas as $areaKey => $area)
                        <button type="button"
                                data-area-btn="{{ $areaKey }}"
                                onclick="selectCampingArea('{{ $areaKey }}')"
                                style="left: {{ $area['label_pos']['x'] }}%; top: {{ $area['label_pos']['y'] }}%; transform: translate(-50%, -50%);"
                                class="map-area-pill absolute z-10 px-2.5 sm:px-3.5 py-1 rounded-full text-[10px] sm:text-xs font-bold transition-all duration-200 cursor-pointer shadow-md border {{ $areaKey === $defaultArea ? 'bg-[#FACC15] text-[#0A1F12] border-yellow-200 scale-105' : 'bg-[#1D4A27]/95 text-white border-white/25 hover:bg-[#296837]' }}">
                            {{ $area['name'] }}
                        </button>
                    @endforeach

                    {{-- Individual Tent Hotspots on Map --}}
                    @foreach($areas as $areaKey => $area)
                        @foreach($area['spots'] as $spot)
                            @php
                                $isOccupied = in_array($spot['code'], $occupiedSpots, true);
                            @endphp
                            <button type="button"
                                    data-map-spot="{{ $spot['code'] }}"
                                    data-area="{{ $areaKey }}"
                                    data-occupied="{{ $isOccupied ? 'true' : 'false' }}"
                                    aria-label="{{ $spot['code'] }} ({{ $area['name'] }}) - {{ $isOccupied ? 'Terisi' : 'Tersedia - Rp ' . number_format($area['price'], 0, ',', '.') . '/malam' }}"
                                    onclick="handleMapSpotClick('{{ $areaKey }}', '{{ $spot['code'] }}')"
                                    style="left: {{ $spot['x'] }}%; top: {{ $spot['y'] }}%; transform: translate(-50%, -50%);"
                                    class="map-tent-hotspot group absolute z-20 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 {{ $isOccupied ? 'cursor-not-allowed ring-2 ring-red-500/80 bg-red-500/15' : 'cursor-pointer hover:ring-2 hover:ring-[#4ADE80] hover:bg-[#4ADE80]/20' }}">
                                <span class="spot-status-dot w-2.5 h-2.5 rounded-full border border-white shadow-xs {{ $isOccupied ? 'bg-red-500' : 'bg-[#22C55E] group-hover:scale-125' }} transition-transform"></span>
                            </button>
                        @endforeach
                    @endforeach
                </div>

                {{-- Status Legend --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                    <div class="flex items-center gap-5 text-xs font-medium text-white/90">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#22C55E] inline-block shadow-xs"></span>
                            Tersedia
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#FACC15] inline-block shadow-xs"></span>
                            Terpilih
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#EF4444] inline-block shadow-xs"></span>
                            Terisi
                        </span>
                    </div>
                    <p class="text-[11px] text-emerald-200/80">
                        <i class="fa-solid fa-hand-pointer mr-1 text-[#4ADE80]"></i>
                        Klik area atau langsung klik gambar tenda pada peta untuk memilih kode tempat.
                    </p>
                </div>

                {{-- Active Area Spot Selector Card --}}
                <div class="bg-[#18481F] border border-white/10 rounded-2xl p-5 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-white/15">
                        <div>
                            <h2 id="active-area-title" class="text-base sm:text-lg font-bold text-white">
                                {{ $areas[$defaultArea]['name'] }}
                            </h2>
                            <p id="active-area-subtitle" class="text-[11px] text-emerald-200/75">
                                {{ $areas[$defaultArea]['subtitle'] }}
                            </p>
                        </div>
                        <span id="active-area-price-badge" class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[#86EFAC] text-xs font-bold">
                            Rp {{ number_format($areas[$defaultArea]['price'], 0, ',', '.') }} / malam
                        </span>
                    </div>

                    {{-- Spot Buttons Grid --}}
                    <div id="area-spots-grid" class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-4">
                        @foreach($areas[$defaultArea]['spots'] as $spot)
                            @php
                                $isOccupied = in_array($spot['code'], $occupiedSpots, true);
                                $displayCode = str_replace('-', ' - ', $spot['code']);
                            @endphp
                            <button type="button"
                                    data-card-spot="{{ $spot['code'] }}"
                                    onclick="selectSpot('{{ $defaultArea }}', '{{ $spot['code'] }}')"
                                    @if($isOccupied) disabled @endif
                                    class="spot-card-btn py-4 px-3 rounded-xl font-bold text-sm tracking-wide transition-all duration-150 shadow-sm {{ $isOccupied ? 'bg-[#B95252] text-white/90 line-through cursor-not-allowed' : 'bg-[#62B862] hover:bg-[#70CC70] text-white cursor-pointer' }}">
                                {{ $displayCode }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif
                </div>

                {{-- LEFT VIEW 2: Katalog Peralatan CampEase (Shown after spot reservation) --}}
                @php
                    $bookingCategories = collect($equipments)->pluck('category')->filter()->unique()->values();
                @endphp
                <div id="left-equipment-section" class="{{ $showOrderCard ? '' : 'hidden' }} space-y-4">
                    {{-- Filter Bar --}}
                    <div class="bg-[#18481F] border border-white/10 rounded-2xl p-3 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2" id="booking-eq-filters">
                            <button type="button" onclick="filterBookingEquipment('all', this)"
                                    class="bk-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-[#FACC15] text-[#0A1F12] shadow-xs">
                                Semua Peralatan
                            </button>
                            @foreach($bookingCategories as $bkCat)
                                <button type="button" onclick="filterBookingEquipment('{{ $bkCat }}', this)"
                                        class="bk-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer bg-white/10 text-white hover:bg-white/20">
                                    {{ $bkCat }}
                                </button>
                            @endforeach
                        </div>

                        <button type="button" onclick="showReservationForm()"
                                class="px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-emerald-100 text-xs font-semibold transition cursor-pointer flex items-center gap-1.5">
                            <i class="fa-solid fa-map-location-dot text-[#4ADE80]"></i>
                            <span>Lihat Peta &amp; Zona</span>
                        </button>
                    </div>

                    @if(empty($equipments))
                        <div class="bg-[#18481F] border border-white/15 rounded-2xl p-10 text-center text-white">
                            <i class="fa-solid fa-campground text-3xl text-emerald-300/60 mb-3"></i>
                            <p class="text-sm font-bold">Belum ada peralatan camping tersedia</p>
                            <p class="text-xs text-emerald-100/75 mt-1">Peralatan sewa akan tampil setelah ditambahkan di Gudang Admin.</p>
                        </div>
                    @else
                        {{-- Equipment Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4" id="booking-equipment-grid">
                            @foreach($equipments as $item)
                                <div class="bk-equipment-card bg-white rounded-xl border border-gray-200 p-3.5 shadow-md hover:shadow-xl transition flex flex-col justify-between"
                                     data-category="{{ $item['category'] }}">
                                    <div>
                                        <div class="h-32 bg-gray-50 rounded-lg overflow-hidden mb-3 flex items-center justify-center border border-gray-100">
                                            <img src="{{ $item['image'] }}"
                                                 alt="{{ $item['name'] }}"
                                                 class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                        </div>
                                        <div class="flex items-center justify-between gap-2 mb-1.5">
                                            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-semibold">
                                                {{ $item['category'] }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md {{ ($item['stock_ready'] ?? 0) > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }} text-[10px] font-bold">
                                                {{ ($item['stock_ready'] ?? 0) > 0 ? 'Stok: ' . $item['stock_ready'] : 'Habis' }}
                                            </span>
                                        </div>
                                        <h3 class="text-xs sm:text-sm font-bold text-gray-900 leading-snug">
                                            {{ $item['name'] }}
                                        </h3>
                                        <p class="text-[11px] text-gray-500 mt-1">
                                            {{ $item['specs'] }}
                                        </p>
                                    </div>

                                    <div class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between gap-2">
                                        <span class="text-xs sm:text-sm font-extrabold text-gray-900">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </span>
                                        @if(($item['stock_ready'] ?? 0) > 0)
                                            <button type="button"
                                                    onclick="addEquipmentById('{{ $item['id'] }}')"
                                                    class="px-3 py-1.5 rounded-full bg-[#144525] hover:bg-[#0D331A] text-white text-[11px] font-semibold transition cursor-pointer shrink-0 flex items-center gap-1">
                                                <span>+ Sewa</span>
                                            </button>
                                        @else
                                            <span class="px-3 py-1.5 rounded-full bg-gray-100 text-gray-400 text-[11px] font-semibold shrink-0 cursor-not-allowed">
                                                Habis
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT COLUMN: Form Reservasi Tempat <-> Form Pemesanan CampEase --}}
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-3">

                    {{-- CARD 1: Form Reservasi Tempat --}}
                    <div id="reservation-form-card" class="{{ $showOrderCard ? 'hidden' : '' }} bg-white rounded-2xl p-5 sm:p-6 shadow-2xl border border-gray-100">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-gray-100">
                            <h2 class="text-base font-extrabold text-gray-900">
                                Form Reservasi Tempat
                            </h2>
                            @if($receipt)
                                <button type="button" onclick="showEquipmentOrderForm()"
                                        class="text-[11px] font-bold text-[#144525] bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg transition cursor-pointer">
                                    Sewa Alat &rarr;
                                </button>
                            @endif
                        </div>

                        <form action="{{ route('guest.spot-booking.store') }}" method="POST" id="spot-booking-form" class="mt-4 space-y-3.5">
                            @csrf
                            <input type="hidden" name="spot_code" id="spot-code-input" value="{{ old('spot_code', '') }}">

                            {{-- Tenda yang dipilih (Auto-filled from map/card click or select) --}}
                            <div>
                                <label for="spot-quick-select" class="block text-[11px] font-semibold text-gray-500 mb-1">
                                    Pilih Zona / Kode Tenda <span class="text-rose-500">*</span>
                                </label>
                                <select id="spot-quick-select"
                                        onchange="handleSpotSelectChange(this.value)"
                                        class="w-full mb-2 py-2.5 px-3 rounded-lg border border-gray-200 bg-white text-xs sm:text-sm font-semibold text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden cursor-pointer">
                                    <option value="">-- Pilih dari daftar atau klik peta --</option>
                                    @foreach($areas as $areaKey => $area)
                                        <optgroup label="{{ $area['name'] }} (Rp {{ number_format($area['price'], 0, ',', '.') }}/malam)">
                                            @foreach($area['spots'] as $spot)
                                                @php $isOcc = in_array($spot['code'], $occupiedSpots, true); @endphp
                                                <option value="{{ $spot['code'] }}"
                                                        data-area="{{ $areaKey }}"
                                                        {{ old('spot_code') === $spot['code'] ? 'selected' : '' }}
                                                        {{ $isOcc ? 'disabled' : '' }}>
                                                    {{ $spot['code'] }}{{ $isOcc ? ' (Terisi / Perawatan)' : '' }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <div class="relative flex items-center">
                                    <input type="text"
                                           id="selected-spot-display"
                                           value="{{ old('spot_code', '') }}"
                                           placeholder="Klik tenda pada peta..."
                                           readonly
                                           required
                                           class="w-full py-2.5 pl-3 pr-24 rounded-lg border border-gray-200 bg-emerald-50/60 text-xs sm:text-sm font-extrabold text-[#164E23] placeholder:font-normal placeholder:text-gray-400 outline-hidden">
                                    <span id="selected-area-pill"
                                          class="hidden absolute right-2 px-2 py-0.5 rounded-md bg-[#FACC15] text-[#0A1F12] text-[10px] font-extrabold">
                                    </span>
                                </div>
                            </div>

                            {{-- Tanggal Check-In & Check-Out --}}
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="check-in-input" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                        Tanggal Check-In <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date"
                                           name="check_in"
                                           id="check-in-input"
                                           value="{{ old('check_in') }}"
                                           min="{{ date('Y-m-d') }}"
                                           required
                                           class="w-full py-2 px-2.5 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden bg-white">
                                </div>
                                <div>
                                    <label for="check-out-input" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                        Tanggal Check-Out <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date"
                                           name="check_out"
                                           id="check-out-input"
                                           value="{{ old('check_out') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                           required
                                           class="w-full py-2 px-2.5 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden bg-white">
                                </div>
                            </div>

                            {{-- Nama Lengkap --}}
                            <div>
                                <label for="customer-name-input" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       name="customer_name"
                                       id="customer-name-input"
                                       value="{{ old('customer_name', Auth::check() ? Auth::user()->name : '') }}"
                                       placeholder="Masukkan nama lengkap"
                                       required
                                       class="w-full py-2 px-3 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden">
                            </div>

                            {{-- Nomor WhatsApp --}}
                            <div>
                                <label for="whatsapp-input" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                    Nomor WhatsApp <span class="text-rose-500">*</span>
                                </label>
                                <input type="tel"
                                       name="whatsapp_number"
                                       id="whatsapp-input"
                                       value="{{ old('whatsapp_number', Auth::check() ? Auth::user()->phone : '') }}"
                                       placeholder="Contoh: 081234567890"
                                       required
                                       class="w-full py-2 px-3 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden">
                            </div>

                            {{-- Jumlah Pengunjung --}}
                            <div>
                                <label for="guest-count-input" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                    Jumlah Pengunjung <span class="text-rose-500">*</span>
                                </label>
                                <input type="number"
                                       name="guest_count"
                                       id="guest-count-input"
                                       value="{{ old('guest_count', 2) }}"
                                       min="1"
                                       max="10"
                                       required
                                       class="w-full py-2 px-3 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden">
                            </div>

                            {{-- Rincian Biaya --}}
                            <div class="bg-[#EDF9F0] border border-[#C6EBD0] rounded-xl p-3.5 space-y-2 text-[11px] text-gray-700">
                                <p class="font-bold text-gray-900">Rincian Biaya</p>

                                <div class="flex justify-between items-center">
                                    <span>Harga Tempat</span>
                                    <span id="cost-spot" class="font-semibold text-gray-900">Rp 0</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Biaya pengunjung</span>
                                    <span id="cost-guests" class="font-semibold text-gray-900">Rp 0</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>Durasi</span>
                                    <span id="cost-duration" class="font-semibold text-gray-900">0 Malam</span>
                                </div>

                                <div class="pt-2 border-t border-[#C6EBD0] flex justify-between items-center text-xs">
                                    <span class="font-bold text-gray-900">Total Reservasi</span>
                                    <span id="cost-total" class="font-extrabold text-[#144525] text-sm">Rp 0</span>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-[#1C5422] hover:bg-[#143D18] text-white text-xs sm:text-sm font-bold transition shadow-md hover:shadow-lg cursor-pointer flex items-center justify-center gap-2">
                                <span>Konfirmasi Reservasi</span>
                            </button>
                        </form>
                    </div>

                    {{-- CARD 2: Form Pemesanan CampEase (Shown after clicking Konfirmasi Reservasi) --}}
                    @php
                        $ordSpotCode = $receipt['spot_code'] ?? 'E-002';
                        $ordSpotPrice = (int) ($receipt['spot_price_per_night'] ?? 100000);
                        $ordNights = (int) ($receipt['nights'] ?? 2);
                        $ordGuests = (int) ($receipt['guest_count'] ?? 3);
                        $ordSpotTotal = (int) ($receipt['spot_total'] ?? ($ordSpotPrice * $ordNights));
                        $ordGuestTotal = (int) ($receipt['guest_total'] ?? ($ordGuests * $guestFeePerPerson * $ordNights));
                        $ordZoneTotal = $ordSpotTotal + $ordGuestTotal;
                        $ordName = old('customer_name', $receipt['customer_name'] ?? (Auth::check() ? Auth::user()->name : ''));
                        $ordWa = old('whatsapp_number', $receipt['whatsapp_number'] ?? (Auth::check() ? Auth::user()->phone : ''));
                        $ordPickup = old('pickup_date', $receipt['check_in_raw'] ?? date('Y-m-d'));
                        $ordReturn = old('return_date', $receipt['check_out_raw'] ?? date('Y-m-d', strtotime('+2 days')));
                    @endphp
                    <div id="equipment-order-card" class="{{ $showOrderCard ? '' : 'hidden' }} bg-white rounded-2xl border border-gray-200 shadow-2xl overflow-hidden">
                        {{-- Dark Green Header --}}
                        <div class="bg-[#144525] text-white px-5 py-4 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/30 flex items-center justify-center text-[#4ADE80] shrink-0">
                                    <i class="fa-solid fa-clipboard-list text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold leading-tight">Form Pemesanan CampEase</h3>
                                    <p class="text-[11px] text-emerald-100/80">Ringkasan alat &amp; data penyewa</p>
                                </div>
                            </div>
                            <button type="button" onclick="showReservationForm()"
                                    title="Kembali ke Form Reservasi Tempat"
                                    class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-white transition cursor-pointer shrink-0 flex items-center gap-1">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Kembali</span>
                            </button>
                        </div>

                        <form action="{{ route('guest.booking.checkout') }}" method="POST" id="booking-equipment-form" class="p-5 space-y-4">
                            @csrf
                            <input type="hidden" name="zone_code" id="ord-zone-code" value="{{ $ordSpotCode }}">
                            <input type="hidden" name="zone_price" id="ord-zone-price" value="{{ $ordSpotPrice }}">
                            <input type="hidden" name="guest_count" id="ord-guest-count" value="{{ $ordGuests }}">
                            <input type="hidden" name="items_json" id="ord-items-json" value="">

                            {{-- ZONA CAMPING YANG DIPESAN --}}
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    ZONA CAMPING YANG DIPESAN
                                </span>
                                <div class="bg-[#F0FDF4] border border-dashed border-[#86EFAC] rounded-xl p-3.5 text-xs space-y-1.5">
                                    <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                        <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">ZONA CAMPING/MALAM</span>
                                        <span class="col-span-4 font-semibold text-emerald-700" id="ord-summary-zone-label">[{{ $ordSpotCode }}] X {{ $ordNights }}</span>
                                        <span class="col-span-3 text-right font-bold text-rose-500" id="ord-summary-zone-price">Rp{{ number_format($ordSpotTotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                        <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">JUMLAH PENGUNJUNG/MALAM</span>
                                        <span class="col-span-4 font-semibold text-emerald-700" id="ord-summary-guest-label">({{ $ordGuests }} X Rp20.000) X {{ $ordNights }}</span>
                                        <span class="col-span-3 text-right font-bold text-rose-500" id="ord-summary-guest-price">Rp{{ number_format($ordGuestTotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                        <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">DURASI PER MALAM</span>
                                        <span class="col-span-7 font-semibold text-emerald-700" id="ord-summary-nights-label">({{ $ordNights }} malam)</span>
                                    </div>
                                    <div class="border-t border-[#BBF7D0] pt-2 mt-1 flex items-center justify-between">
                                        <span class="text-[11px] font-extrabold uppercase text-gray-600">TOTAL</span>
                                        <span class="text-sm font-extrabold text-rose-500" id="ord-summary-zone-total">Rp{{ number_format($ordZoneTotal, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- ALAT DIPILIH --}}
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                        ALAT DIPILIH
                                    </span>
                                    <select id="add-equipment-select" onchange="addEquipmentFromSelect(this)"
                                            class="text-[11px] font-semibold text-[#144525] bg-emerald-50 border border-emerald-200 rounded-lg px-2 py-1 outline-hidden cursor-pointer">
                                        <option value="">+ Tambah Alat</option>
                                        @foreach($equipments as $eq)
                                            <option value="{{ $eq['id'] }}">{{ $eq['name'] }} (Rp {{ number_format($eq['cart_price'], 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="ord-selected-items-list" class="space-y-2">
                                    {{-- Rendered by JS --}}
                                </div>
                            </div>

                            {{-- Customer & Pickup Details --}}
                            <div class="space-y-3 pt-1 border-t border-gray-100">
                                <div>
                                    <label for="ord_customer_name" class="block text-xs font-semibold text-gray-700 mb-1">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="customer_name" id="ord_customer_name" required
                                           value="{{ $ordName }}"
                                           placeholder="Masukkan nama lengkap"
                                           class="w-full px-3 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-1 focus:ring-[#144525] outline-hidden">
                                </div>

                                <div>
                                    <label for="ord_whatsapp_number" class="block text-xs font-semibold text-gray-700 mb-1">
                                        Nomor WhatsApp <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="whatsapp_number" id="ord_whatsapp_number" required
                                           value="{{ $ordWa }}"
                                           placeholder="Contoh: 081234567890"
                                           class="w-full px-3 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-1 focus:ring-[#144525] outline-hidden">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label for="ord_pickup_date" class="block text-xs font-semibold text-gray-700 mb-1">
                                            Tanggal Pengambilan <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="date" name="pickup_date" id="ord_pickup_date" required
                                               value="{{ $ordPickup }}"
                                               min="{{ date('Y-m-d') }}"
                                               class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] outline-hidden">
                                    </div>
                                    <div>
                                        <label for="ord_return_date" class="block text-xs font-semibold text-gray-700 mb-1">
                                            Tanggal Pengembalian <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="date" name="return_date" id="ord_return_date" required
                                               value="{{ $ordReturn }}"
                                               min="{{ date('Y-m-d') }}"
                                               class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] outline-hidden">
                                    </div>
                                </div>

                                <div>
                                    <label for="ord_pickup_method" class="block text-xs font-semibold text-gray-700 mb-1">
                                        Metode Pengambilan <span class="text-rose-500">*</span>
                                    </label>
                                    <select name="pickup_method" id="ord_pickup_method"
                                            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-300 bg-white focus:border-[#144525] outline-hidden">
                                        <option value="basecamp" {{ old('pickup_method', 'basecamp') === 'basecamp' ? 'selected' : '' }}>
                                            Ambil di Basecamp CampEase (Gratis)
                                        </option>
                                        <option value="delivery" {{ old('pickup_method') === 'delivery' ? 'selected' : '' }}>
                                            Antar ke Area Camping (+Rp 25.000)
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Final Payment Summary Box --}}
                            <div class="bg-[#F0FDF4] border border-dashed border-[#86EFAC] rounded-xl p-3.5 text-xs space-y-1.5">
                                <div class="grid grid-cols-12 items-center gap-1">
                                    <span class="col-span-4 text-gray-600">Subtotal Alat :</span>
                                    <span class="col-span-5 text-gray-700 font-medium truncate" id="ord-summary-equipment-desc">Meja Lipat Camping X {{ $ordNights }} malam</span>
                                    <span class="col-span-3 text-right font-bold text-rose-500" id="ord-summary-equipment-subtotal">Rp0</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-1">
                                    <span class="col-span-4 text-gray-600">Biaya Pengantaran :</span>
                                    <span class="col-span-5 text-gray-700 font-medium" id="ord-summary-delivery-desc">Ambil di Basecamp</span>
                                    <span class="col-span-3 text-right font-bold text-rose-500" id="ord-summary-delivery-fee">Gratis</span>
                                </div>
                                <div class="border-t border-[#BBF7D0] pt-2 mt-1 flex items-center justify-between">
                                    <span class="font-bold text-gray-800">Total Pembayaran &amp; Reservasi Tempat</span>
                                    <span class="text-sm font-extrabold text-rose-500" id="ord-summary-grand-total">Rp0</span>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit"
                                    class="w-full py-3 rounded-xl bg-[#144525] hover:bg-[#0D331A] text-white font-bold text-sm shadow-md transition cursor-pointer">
                                Konfirmasi Sewa Sekarang
                            </button>

                            <button type="button" onclick="showReservationForm()"
                                    class="w-full py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Kembali ke Form Reservasi Tempat</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Floating single-image tent preview tooltip near cursor --}}
<div id="spot-hover-preview"
     role="tooltip"
     class="hidden fixed z-50 w-60 rounded-xl bg-white border border-gray-200 shadow-2xl overflow-hidden pointer-events-none">
    <div class="aspect-[16/10] w-full bg-[#0E2B17] overflow-hidden">
        <img id="spot-preview-img" src="" alt="" width="480" height="300" class="w-full h-full object-cover">
    </div>
    <div class="p-2.5 space-y-1">
        <div class="flex items-center justify-between gap-2">
            <span id="spot-preview-code" class="text-xs font-extrabold text-[#144525]"></span>
            <span id="spot-preview-status" class="px-2 py-0.5 rounded-md text-[10px] font-bold"></span>
        </div>
        <div class="flex items-center justify-between gap-2 text-[11px]">
            <span id="spot-preview-area" class="text-gray-600 truncate"></span>
            <span id="spot-preview-price" class="font-bold text-gray-900 shrink-0"></span>
        </div>
    </div>
</div>

<script>
    const CAMPING_AREAS = @json($areas);
    const OCCUPIED_SPOTS = new Set(@json($occupiedSpots));
    const GUEST_FEE_PER_PERSON = {{ $guestFeePerPerson }};

    let activeArea = @json($defaultArea);
    let selectedSpotCode = @json(old('spot_code', ''));

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    function selectCampingArea(areaKey) {
        if (!CAMPING_AREAS[areaKey]) return;
        activeArea = areaKey;
        const area = CAMPING_AREAS[areaKey];

        // Update area pill highlights on map
        document.querySelectorAll('.map-area-pill').forEach((btn) => {
            const key = btn.getAttribute('data-area-btn');
            if (key === areaKey) {
                btn.className = 'map-area-pill absolute z-10 px-2.5 sm:px-3.5 py-1 rounded-full text-[10px] sm:text-xs font-bold transition-all duration-200 cursor-pointer shadow-md border bg-[#FACC15] text-[#0A1F12] border-yellow-200 scale-105';
            } else {
                btn.className = 'map-area-pill absolute z-10 px-2.5 sm:px-3.5 py-1 rounded-full text-[10px] sm:text-xs font-bold transition-all duration-200 cursor-pointer shadow-md border bg-[#1D4A27]/95 text-white border-white/25 hover:bg-[#296837]';
            }
        });

        // Update area card header
        document.getElementById('active-area-title').textContent = area.name;
        document.getElementById('active-area-subtitle').textContent = area.subtitle;
        document.getElementById('active-area-price-badge').textContent = formatRupiah(area.price) + ' / malam';

        // Re-render 5 spot cards for this area
        const grid = document.getElementById('area-spots-grid');
        grid.innerHTML = '';

        area.spots.forEach((spot) => {
            const isOccupied = OCCUPIED_SPOTS.has(spot.code);
            const isSelected = selectedSpotCode === spot.code;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('data-card-spot', spot.code);
            btn.textContent = spot.code.replace('-', ' - ');

            if (isOccupied) {
                btn.disabled = true;
                btn.className = 'spot-card-btn py-4 px-3 rounded-xl font-bold text-sm tracking-wide transition-all duration-150 shadow-sm bg-[#B95252] text-white/90 line-through cursor-not-allowed';
            } else if (isSelected) {
                btn.className = 'spot-card-btn py-4 px-3 rounded-xl font-bold text-sm tracking-wide transition-all duration-150 shadow-lg bg-[#FACC15] text-[#0A1F12] ring-2 ring-white scale-[1.02] cursor-pointer';
            } else {
                btn.className = 'spot-card-btn py-4 px-3 rounded-xl font-bold text-sm tracking-wide transition-all duration-150 shadow-sm bg-[#62B862] hover:bg-[#70CC70] text-white cursor-pointer';
            }

            if (!isOccupied) {
                btn.addEventListener('click', () => selectSpot(areaKey, spot.code));
            }
            bindSpotHoverPreview(btn, areaKey, spot.code);

            grid.appendChild(btn);
        });
    }

    function positionSpotPreview(clientX, clientY) {
        const preview = document.getElementById('spot-hover-preview');
        if (!preview || preview.classList.contains('hidden')) return;

        const offset = 18;
        const margin = 12;
        const rect = preview.getBoundingClientRect();
        const width = rect.width || 240;
        const height = rect.height || 210;

        let left = clientX + offset;
        let top = clientY + offset;

        if (left + width + margin > window.innerWidth) {
            left = clientX - width - offset;
        }
        if (top + height + margin > window.innerHeight) {
            top = clientY - height - offset;
        }

        left = Math.max(margin, Math.min(left, window.innerWidth - width - margin));
        top = Math.max(margin, Math.min(top, window.innerHeight - height - margin));

        preview.style.left = `${left}px`;
        preview.style.top = `${top}px`;
    }

    function showSpotPreview(areaKey, spotCode, clientX, clientY) {
        const area = CAMPING_AREAS[areaKey];
        if (!area) return;
        const spot = (area.spots || []).find(s => s.code === spotCode);
        if (!spot || !spot.image) return;

        const preview = document.getElementById('spot-hover-preview');
        const imgEl = document.getElementById('spot-preview-img');
        const codeEl = document.getElementById('spot-preview-code');
        const statusEl = document.getElementById('spot-preview-status');
        const areaEl = document.getElementById('spot-preview-area');
        const priceEl = document.getElementById('spot-preview-price');
        if (!preview || !imgEl) return;

        const isOccupied = OCCUPIED_SPOTS.has(spot.code);
        imgEl.src = spot.image;
        imgEl.alt = `Foto tenda ${spot.code}`;
        codeEl.textContent = spot.code;
        areaEl.textContent = area.name;
        priceEl.textContent = formatRupiah(spot.price || area.price) + '/malam';

        statusEl.textContent = isOccupied ? 'Terisi' : 'Tersedia';
        statusEl.className = isOccupied
            ? 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700'
            : 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#ECFDF5] text-[#065F46]';

        preview.classList.remove('hidden');
        positionSpotPreview(clientX, clientY);
    }

    function hideSpotPreview() {
        const preview = document.getElementById('spot-hover-preview');
        if (preview) preview.classList.add('hidden');
    }

    function bindSpotHoverPreview(el, areaKey, spotCode) {
        if (!el || el.dataset.previewBound === '1') return;
        el.dataset.previewBound = '1';

        el.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'touch') return;
            showSpotPreview(areaKey, spotCode, e.clientX, e.clientY);
        });
        el.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'touch') return;
            positionSpotPreview(e.clientX, e.clientY);
        });
        el.addEventListener('pointerleave', hideSpotPreview);
        el.addEventListener('focus', () => {
            const rect = el.getBoundingClientRect();
            showSpotPreview(areaKey, spotCode, rect.right, rect.top);
        });
        el.addEventListener('blur', hideSpotPreview);
    }

    function handleSpotSelectChange(spotCode) {
        if (!spotCode) {
            selectedSpotCode = '';
            document.getElementById('spot-code-input').value = '';
            document.getElementById('selected-spot-display').value = '';
            document.getElementById('selected-area-pill').classList.add('hidden');
            recalculateCost();
            return;
        }
        const areaKey = spotCode.charAt(0);
        selectSpot(areaKey, spotCode);
    }

    function handleMapSpotClick(areaKey, spotCode) {
        if (OCCUPIED_SPOTS.has(spotCode)) {
            selectCampingArea(areaKey);
            return;
        }
        selectSpot(areaKey, spotCode);
    }

    function selectSpot(areaKey, spotCode) {
        if (OCCUPIED_SPOTS.has(spotCode)) return;

        selectedSpotCode = spotCode;
        selectCampingArea(areaKey);

        // Update map tent hotspot visual highlights
        document.querySelectorAll('.map-tent-hotspot').forEach((el) => {
            const code = el.getAttribute('data-map-spot');
            const isOccupied = el.getAttribute('data-occupied') === 'true';
            const dot = el.querySelector('.spot-status-dot');

            if (isOccupied) return;

            if (code === spotCode) {
                el.className = 'map-tent-hotspot group absolute z-30 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 cursor-pointer ring-3 ring-[#FACC15] bg-[#FACC15]/30 shadow-lg scale-110';
                if (dot) dot.className = 'spot-status-dot w-2.5 h-2.5 rounded-full border border-[#0A1F12] bg-[#FACC15] shadow-xs';
            } else {
                el.className = 'map-tent-hotspot group absolute z-20 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 cursor-pointer hover:ring-2 hover:ring-[#4ADE80] hover:bg-[#4ADE80]/20';
                if (dot) dot.className = 'spot-status-dot w-2.5 h-2.5 rounded-full border border-white bg-[#22C55E] group-hover:scale-125 transition-transform shadow-xs';
            }
        });

        // Auto-fill form inputs
        const hiddenInput = document.getElementById('spot-code-input');
        const displayInput = document.getElementById('selected-spot-display');
        const quickSelect = document.getElementById('spot-quick-select');
        const areaPill = document.getElementById('selected-area-pill');

        hiddenInput.value = spotCode;
        displayInput.value = spotCode;
        if (quickSelect) quickSelect.value = spotCode;

        if (CAMPING_AREAS[areaKey]) {
            areaPill.textContent = CAMPING_AREAS[areaKey].name;
            areaPill.classList.remove('hidden');
        }

        recalculateCost();
    }

    function getSelectedAreaPrice() {
        if (!selectedSpotCode) return 0;
        const areaKey = selectedSpotCode.charAt(0);
        return CAMPING_AREAS[areaKey] ? Number(CAMPING_AREAS[areaKey].price) : 0;
    }

    function recalculateCost() {
        const checkInEl = document.getElementById('check-in-input');
        const checkOutEl = document.getElementById('check-out-input');
        const guestEl = document.getElementById('guest-count-input');

        let nights = 0;
        if (checkInEl.value && checkOutEl.value) {
            const d1 = new Date(checkInEl.value);
            const d2 = new Date(checkOutEl.value);
            if (d2 <= d1) {
                const next = new Date(d1);
                next.setDate(next.getDate() + 1);
                checkOutEl.value = next.toISOString().split('T')[0];
            }
            const updatedD2 = new Date(checkOutEl.value);
            nights = Math.max(1, Math.round((updatedD2 - d1) / (1000 * 60 * 60 * 24)));
        }

        const effectiveNights = nights > 0 ? nights : (selectedSpotCode ? 1 : 0);
        const spotPrice = getSelectedAreaPrice();
        const guests = Math.max(1, parseInt(guestEl.value || '1', 10));

        const spotTotal = spotPrice * effectiveNights;
        const guestTotal = selectedSpotCode ? (guests * GUEST_FEE_PER_PERSON * effectiveNights) : 0;
        const grandTotal = spotTotal + guestTotal;

        document.getElementById('cost-spot').textContent = formatRupiah(spotTotal);
        document.getElementById('cost-guests').textContent = formatRupiah(guestTotal);
        document.getElementById('cost-duration').textContent = nights > 0 ? `${nights} Malam` : (selectedSpotCode ? '1 Malam (estimasi)' : '0 Malam');
        document.getElementById('cost-total').textContent = formatRupiah(grandTotal);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checkInEl = document.getElementById('check-in-input');
        const checkOutEl = document.getElementById('check-out-input');
        const guestEl = document.getElementById('guest-count-input');
        const formEl = document.getElementById('spot-booking-form');

        if (checkInEl) checkInEl.addEventListener('change', recalculateCost);
        if (checkOutEl) checkOutEl.addEventListener('change', recalculateCost);
        if (guestEl) guestEl.addEventListener('input', recalculateCost);

        if (formEl) {
            formEl.addEventListener('submit', (e) => {
                if (!document.getElementById('spot-code-input').value) {
                    e.preventDefault();
                    alert('Silakan klik salah satu tenda di peta atau di daftar area terlebih dahulu.');
                }
            });
        }

        // Restore old selection if validation failed
        if (selectedSpotCode && !OCCUPIED_SPOTS.has(selectedSpotCode)) {
            const areaKey = selectedSpotCode.charAt(0);
            selectSpot(areaKey, selectedSpotCode);
        } else if (activeArea && CAMPING_AREAS[activeArea]) {
            selectCampingArea(activeArea);
            recalculateCost();
        } else {
            recalculateCost();
        }

        document.querySelectorAll('.map-tent-hotspot').forEach((btn) => {
            bindSpotHoverPreview(btn, btn.getAttribute('data-area'), btn.getAttribute('data-map-spot'));
        });
        window.addEventListener('scroll', hideSpotPreview, { passive: true });

        // Initialize Equipment Order Card
        const ordPickupEl = document.getElementById('ord_pickup_date');
        const ordReturnEl = document.getElementById('ord_return_date');
        const ordMethodEl = document.getElementById('ord_pickup_method');
        const ordFormEl = document.getElementById('booking-equipment-form');

        if (ordPickupEl) ordPickupEl.addEventListener('change', recalculateOrderCard);
        if (ordReturnEl) ordReturnEl.addEventListener('change', recalculateOrderCard);
        if (ordMethodEl) ordMethodEl.addEventListener('change', recalculateOrderCard);
        if (ordFormEl) {
            ordFormEl.addEventListener('submit', (e) => {
                if (ordCart.length === 0) {
                    e.preventDefault();
                    alert('Silakan pilih minimal 1 peralatan camping terlebih dahulu.');
                }
            });
        }

        renderOrdItems();
        recalculateOrderCard();
    });

    // --- Toggle between Map + Form Reservasi Tempat <-> Equipment Catalog + Form Pemesanan CampEase ---
    function showReservationForm() {
        document.getElementById('left-equipment-section').classList.add('hidden');
        document.getElementById('equipment-order-card').classList.add('hidden');
        document.getElementById('left-map-section').classList.remove('hidden');
        document.getElementById('reservation-form-card').classList.remove('hidden');
    }

    function showEquipmentOrderForm() {
        hideSpotPreview();
        document.getElementById('left-map-section').classList.add('hidden');
        document.getElementById('reservation-form-card').classList.add('hidden');
        document.getElementById('left-equipment-section').classList.remove('hidden');
        document.getElementById('equipment-order-card').classList.remove('hidden');
    }

    function filterBookingEquipment(category, btnEl) {
        document.querySelectorAll('.bk-filter-btn').forEach(btn => {
            btn.className = 'bk-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer bg-white/10 text-white hover:bg-white/20';
        });
        if (btnEl) {
            btnEl.className = 'bk-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer bg-[#FACC15] text-[#0A1F12] shadow-xs';
        }
        document.querySelectorAll('.bk-equipment-card').forEach(card => {
            const cat = card.getAttribute('data-category');
            card.style.display = (category === 'all' || cat === category) ? 'flex' : 'none';
        });
    }

    function addEquipmentById(id) {
        const found = EQUIPMENT_CATALOG.find(item => item.id === id);
        if (!found) return;
        const existing = ordCart.find(i => i.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            ordCart.push({
                id: found.id,
                name: found.name,
                price: Number(found.cart_price),
                image: found.image,
                qty: 1
            });
        }
        renderOrdItems();
        recalculateOrderCard();
    }

    // --- Equipment Cart Logic inside Form Pemesanan CampEase ---
    const EQUIPMENT_CATALOG = @json($equipments);
    let ordCart = [];

    function formatRupiahCompact(amount) {
        return 'Rp' + Math.round(amount).toLocaleString('id-ID');
    }

    function renderOrdItems() {
        const listEl = document.getElementById('ord-selected-items-list');
        const jsonInput = document.getElementById('ord-items-json');
        if (!listEl) return;

        if (ordCart.length === 0) {
            listEl.innerHTML = `<div class="p-3 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">Belum ada alat dipilih. Gunakan menu "+ Tambah Alat" di atas.</div>`;
            jsonInput.value = '[]';
            return;
        }

        listEl.innerHTML = ordCart.map((item, idx) => `
            <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-gray-50 border border-gray-200">
                <div class="flex items-center gap-2.5 min-w-0">
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover bg-white border border-gray-200 shrink-0">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-gray-800 truncate">${item.name}</p>
                        <p class="text-[11px] font-semibold text-emerald-700">${formatRupiah(item.price)}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <div class="flex items-center bg-white border border-gray-200 rounded-lg px-1 py-0.5">
                        <button type="button" onclick="changeOrdItemQty(${idx}, -1)" class="w-5 h-5 text-xs font-bold text-gray-600 hover:text-gray-900 cursor-pointer">-</button>
                        <span class="w-5 text-center text-xs font-bold text-gray-800">${item.qty}</span>
                        <button type="button" onclick="changeOrdItemQty(${idx}, 1)" class="w-5 h-5 text-xs font-bold text-gray-600 hover:text-gray-900 cursor-pointer">+</button>
                    </div>
                    <button type="button" onclick="removeOrdItem(${idx})" class="w-7 h-7 rounded-lg text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer" title="Hapus alat">
                        <i class="fa-regular fa-trash-can text-xs"></i>
                    </button>
                </div>
            </div>
        `).join('');

        jsonInput.value = JSON.stringify(ordCart.map(i => ({ id: i.id, qty: i.qty })));
    }

    function addEquipmentFromSelect(selectEl) {
        const id = selectEl.value;
        if (!id) return;
        const found = EQUIPMENT_CATALOG.find(item => item.id === id);
        if (found) {
            const existing = ordCart.find(i => i.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                ordCart.push({
                    id: found.id,
                    name: found.name,
                    price: Number(found.cart_price),
                    image: found.image,
                    qty: 1
                });
            }
            renderOrdItems();
            recalculateOrderCard();
        }
        selectEl.value = '';
    }

    function changeOrdItemQty(index, delta) {
        if (!ordCart[index]) return;
        ordCart[index].qty += delta;
        if (ordCart[index].qty <= 0) {
            ordCart.splice(index, 1);
        }
        renderOrdItems();
        recalculateOrderCard();
    }

    function removeOrdItem(index) {
        ordCart.splice(index, 1);
        renderOrdItems();
        recalculateOrderCard();
    }

    function recalculateOrderCard() {
        const pickupEl = document.getElementById('ord_pickup_date');
        const returnEl = document.getElementById('ord_return_date');
        const methodEl = document.getElementById('ord_pickup_method');
        if (!pickupEl || !returnEl || !methodEl) return;

        let nights = 1;
        if (pickupEl.value && returnEl.value) {
            const d1 = new Date(pickupEl.value);
            const d2 = new Date(returnEl.value);
            if (d2 < d1) {
                returnEl.value = pickupEl.value;
            }
            const updatedD2 = new Date(returnEl.value);
            nights = Math.max(1, Math.round((updatedD2 - d1) / (1000 * 60 * 60 * 24)));
        }

        const zoneCode = document.getElementById('ord-zone-code').value || 'E-002';
        const zonePrice = Number(document.getElementById('ord-zone-price').value || 100000);
        const guestCount = Number(document.getElementById('ord-guest-count').value || 2);

        const zoneTotal = zonePrice * nights;
        const guestTotal = guestCount * GUEST_FEE_PER_PERSON * nights;
        const zoneCombined = zoneTotal + guestTotal;

        const dailyEqSum = ordCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const equipmentSubtotal = dailyEqSum * nights;
        const deliveryFee = methodEl.value === 'delivery' ? 25000 : 0;
        const grandTotal = zoneCombined + equipmentSubtotal + deliveryFee;

        document.getElementById('ord-summary-zone-label').textContent = `[${zoneCode}] X ${nights}`;
        document.getElementById('ord-summary-zone-price').textContent = formatRupiahCompact(zoneTotal);
        document.getElementById('ord-summary-guest-label').textContent = `(${guestCount} X Rp20.000) X ${nights}`;
        document.getElementById('ord-summary-guest-price').textContent = formatRupiahCompact(guestTotal);
        document.getElementById('ord-summary-nights-label').textContent = `(${nights} malam)`;
        document.getElementById('ord-summary-zone-total').textContent = formatRupiahCompact(zoneCombined);

        const eqNames = ordCart.length > 0 ? ordCart.map(i => i.qty > 1 ? `${i.name} (${i.qty})` : i.name).join(', ') : 'Belum ada alat';
        document.getElementById('ord-summary-equipment-desc').textContent = `${eqNames} X ${nights} malam`;
        document.getElementById('ord-summary-equipment-subtotal').textContent = formatRupiahCompact(equipmentSubtotal);
        document.getElementById('ord-summary-delivery-desc').textContent = methodEl.value === 'delivery' ? 'Antar ke Area Camping' : 'Ambil di Basecamp';
        document.getElementById('ord-summary-delivery-fee').textContent = deliveryFee > 0 ? formatRupiahCompact(deliveryFee) : 'Gratis';
        document.getElementById('ord-summary-grand-total').textContent = formatRupiahCompact(grandTotal);
    }
</script>
@endsection
