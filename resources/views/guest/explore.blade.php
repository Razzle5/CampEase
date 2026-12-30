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
                        Status peta &amp; kalender mengikuti rentang tanggal yang dipilih.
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
                                     data-category="{{ $item['category'] }}"
                                     data-equipment-id="{{ $item['id'] }}">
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
                                            <span class="bk-stock-badge px-2 py-0.5 rounded-md {{ ($item['stock_ready'] ?? 0) > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }} text-[10px] font-bold">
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
                                        <button type="button"
                                                data-rent-btn="{{ $item['id'] }}"
                                                onclick="addEquipmentById('{{ $item['id'] }}')"
                                                @if(($item['stock_ready'] ?? 0) <= 0) disabled @endif
                                                class="bk-rent-btn px-3 py-1.5 rounded-full {{ ($item['stock_ready'] ?? 0) > 0 ? 'bg-[#144525] hover:bg-[#0D331A] text-white cursor-pointer' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }} text-[11px] font-semibold transition shrink-0 flex items-center gap-1">
                                            <span>{{ ($item['stock_ready'] ?? 0) > 0 ? '+ Sewa' : 'Habis' }}</span>
                                        </button>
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
                                <p id="spot-select-error" class="hidden mt-1 text-[11px] font-semibold text-rose-600"></p>
                            </div>

                            @php
                                $initialCheckIn = old('check_in', '');
                                $initialCheckOut = old('check_out', '');
                                $initialAdults = (int) old('adult_count', 2);
                                $initialChildren = (int) old('child_count', 0);
                                $initialGuests = $initialAdults + $initialChildren;
                            @endphp

                            <div class="relative" id="date-range-container">
                                <label for="date-range-trigger" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                    Tanggal Check-In &amp; Check-Out <span class="text-rose-500">*</span>
                                </label>
                                <input type="hidden" name="check_in" id="check-in-input" value="{{ $initialCheckIn }}">
                                <input type="hidden" name="check_out" id="check-out-input" value="{{ $initialCheckOut }}">

                                <button type="button"
                                        id="date-range-trigger"
                                        aria-haspopup="dialog"
                                        aria-expanded="false"
                                        aria-controls="date-range-popover"
                                        onclick="toggleDateRangePopover()"
                                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 hover:border-[#144525] bg-white text-left flex items-center gap-2.5 transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                    <i class="fa-regular fa-calendar text-[#144525] text-sm shrink-0" aria-hidden="true"></i>
                                    <span id="date-range-display" class="text-xs sm:text-sm font-semibold text-gray-800 truncate">
                                        Pilih tanggal Check-In &amp; Check-Out
                                    </span>
                                </button>
                                <p id="date-range-error" class="hidden mt-1 text-[11px] font-semibold text-rose-600"></p>

                                {{-- Dual-month picker anchors right on desktop so the sidebar popover never overflows the viewport --}}
                                <div id="date-range-popover"
                                     role="dialog"
                                     aria-modal="false"
                                     aria-label="Pilih tanggal menginap"
                                     class="hidden absolute right-0 top-full mt-2 z-50 w-full sm:w-[560px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl border border-gray-200 shadow-2xl p-4 sm:p-5">
                                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-gray-100">
                                        <h3 class="text-sm font-extrabold text-gray-900">Tanggal Menginap</h3>
                                        <button type="button"
                                                onclick="closeDateRangePopover(true)"
                                                aria-label="Tutup kalender"
                                                class="w-9 h-9 rounded-lg hover:bg-gray-100 text-gray-600 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 py-3 border-b border-gray-100 text-xs">
                                        <div>
                                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Check-In</span>
                                            <span id="cal-checkin-summary" class="font-bold text-gray-900">Pilih tanggal</span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Check-Out</span>
                                            <span id="cal-checkout-summary" class="font-bold text-gray-900">Pilih tanggal</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 pt-3 pb-2">
                                        <button type="button"
                                                id="cal-prev-month"
                                                onclick="shiftCalendarMonth(-1)"
                                                aria-label="Bulan sebelumnya"
                                                class="w-10 h-10 rounded-lg border border-gray-200 hover:bg-gray-50 disabled:opacity-35 disabled:cursor-not-allowed text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                            <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                                        </button>
                                        <span class="text-[11px] font-medium text-gray-500">Klik tanggal mulai lalu tanggal selesai</span>
                                        <button type="button"
                                                id="cal-next-month"
                                                onclick="shiftCalendarMonth(1)"
                                                aria-label="Bulan berikutnya"
                                                class="w-10 h-10 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                            <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-1" id="calendar-months-grid"></div>

                                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                        <button type="button"
                                                onclick="resetDateSelection()"
                                                class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-100 cursor-pointer">
                                            Reset Tanggal
                                        </button>
                                        <button type="button"
                                                onclick="closeDateRangePopover(true)"
                                                class="min-h-[38px] px-4 py-1.5 rounded-lg bg-[#144525] hover:bg-[#0D331A] text-white text-xs font-bold cursor-pointer">
                                            Terapkan
                                        </button>
                                    </div>
                                </div>
                            </div>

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
                                       class="w-full min-h-[40px] py-2 px-3 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden">
                            </div>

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
                                       class="w-full min-h-[40px] py-2 px-3 rounded-lg border border-gray-200 text-xs text-gray-800 focus:border-[#184B20] focus:ring-1 focus:ring-[#184B20] outline-hidden">
                            </div>

                            <div class="relative" id="guests-picker-container">
                                <label for="guests-picker-trigger" class="block text-[11px] font-semibold text-gray-700 mb-1">
                                    Pengunjung &amp; Tenda <span class="text-rose-500">*</span>
                                </label>
                                <input type="hidden" name="adult_count" id="adult-count-input" value="{{ $initialAdults }}">
                                <input type="hidden" name="child_count" id="child-count-input" value="{{ $initialChildren }}">
                                <input type="hidden" name="guest_count" id="guest-count-input" value="{{ $initialGuests }}">

                                <button type="button"
                                        id="guests-picker-trigger"
                                        aria-haspopup="dialog"
                                        aria-expanded="false"
                                        aria-controls="guests-picker-popover"
                                        onclick="toggleGuestsPopover()"
                                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 hover:border-[#144525] bg-white text-left flex items-center justify-between gap-2 transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <i class="fa-solid fa-user-group text-[#144525] text-xs shrink-0" aria-hidden="true"></i>
                                        <span id="guests-summary-display" class="text-xs sm:text-sm font-semibold text-gray-800 truncate">
                                            {{ $initialAdults }} Dewasa, {{ $initialChildren }} Anak, 1 Tenda
                                        </span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 shrink-0" aria-hidden="true"></i>
                                </button>
                                <p class="mt-1 text-[10px] text-gray-500">Kapasitas maksimal 3 orang dewasa dalam 1 tenda.</p>

                                <div id="guests-picker-popover"
                                     role="dialog"
                                     aria-modal="false"
                                     aria-label="Pilih jumlah pengunjung dan tenda"
                                     class="hidden absolute right-0 top-full mt-2 z-50 w-full bg-white rounded-2xl border border-gray-200 shadow-2xl p-4 space-y-3.5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-xs font-bold text-gray-900">Dewasa</p>
                                            <p class="text-[11px] text-gray-500">Usia 12+ tahun (Maks. 3 orang)</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                    id="btn-adult-minus"
                                                    onclick="adjustGuestCount('adult', -1)"
                                                    aria-label="Kurangi jumlah dewasa"
                                                    class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-35 disabled:cursor-not-allowed font-bold text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                                -
                                            </button>
                                            <span id="adult-count-label" class="w-6 text-center text-sm font-extrabold text-gray-900">{{ $initialAdults }}</span>
                                            <button type="button"
                                                    id="btn-adult-plus"
                                                    onclick="adjustGuestCount('adult', 1)"
                                                    aria-label="Tambah jumlah dewasa"
                                                    class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-35 disabled:cursor-not-allowed font-bold text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                                +
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-2 border-t border-gray-100">
                                        <div>
                                            <p class="text-xs font-bold text-gray-900">Anak-anak</p>
                                            <p class="text-[11px] text-gray-500">Usia di bawah 12 tahun</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                    id="btn-child-minus"
                                                    onclick="adjustGuestCount('child', -1)"
                                                    aria-label="Kurangi jumlah anak"
                                                    class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-35 disabled:cursor-not-allowed font-bold text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                                -
                                            </button>
                                            <span id="child-count-label" class="w-6 text-center text-sm font-extrabold text-gray-900">{{ $initialChildren }}</span>
                                            <button type="button"
                                                    id="btn-child-plus"
                                                    onclick="adjustGuestCount('child', 1)"
                                                    aria-label="Tambah jumlah anak"
                                                    class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-35 disabled:cursor-not-allowed font-bold text-gray-700 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                                                +
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-2 border-t border-gray-100">
                                        <div>
                                            <p class="text-xs font-bold text-gray-900">Tenda Camping</p>
                                            <p class="text-[11px] text-gray-500">Sesuai 1 titik tenda terpilih</p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg bg-[#ECFDF5] text-[#065F46] text-xs font-bold">1 Tenda</span>
                                    </div>

                                    <div class="pt-2 border-t border-gray-100 flex justify-end">
                                        <button type="button"
                                                onclick="closeGuestsPopover(true)"
                                                class="min-h-[38px] px-4 py-1.5 rounded-lg bg-[#144525] hover:bg-[#0D331A] text-white text-xs font-bold cursor-pointer">
                                            Selesai
                                        </button>
                                    </div>
                                </div>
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
                                Lanjut ke Pembayaran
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
    const SPOT_SCHEDULES = @json($spotSchedules);
    const OCCUPIED_SPOTS = new Set(@json($occupiedSpots));
    const GUEST_FEE_PER_PERSON = {{ $guestFeePerPerson }};

    let activeArea = @json($defaultArea);
    let selectedSpotCode = @json(old('spot_code', ''));

    function addDaysIso(iso, days) {
        const dt = parseIsoDate(iso);
        if (!dt) return iso;
        dt.setDate(dt.getDate() + days);
        return toIsoDate(dt);
    }

    function rangesOverlap(startA, endA, startB, endB) {
        return startA < endB && endA > startB;
    }

    function isDateBookedForSpot(spotCode, iso) {
        if (!spotCode) return false;
        const intervals = (SPOT_SCHEDULES.bookings && SPOT_SCHEDULES.bookings[spotCode]) || [];
        return intervals.some((interval) => iso >= interval.check_in && iso < interval.check_out);
    }

    function isSpotMaintenance(spotCode) {
        return (SPOT_SCHEDULES.maintenance || []).includes(spotCode);
    }

    function getOccupiedReasonForRange(spotCode, checkInIso, checkOutIso) {
        if (isSpotMaintenance(spotCode)) return 'Perawatan';
        const todayIso = toIsoDate(todayLocal);
        const tomorrowIso = addDaysIso(todayIso, 1);
        const start = checkInIso || todayIso;
        const end = (checkInIso && checkOutIso && checkOutIso > checkInIso) ? checkOutIso : addDaysIso(start, 1);

        if (rangesOverlap(start, end, todayIso, tomorrowIso) && (SPOT_SCHEDULES.occupied_today || []).includes(spotCode)) {
            return 'Terisi';
        }
        const intervals = (SPOT_SCHEDULES.bookings && SPOT_SCHEDULES.bookings[spotCode]) || [];
        if (intervals.some((interval) => rangesOverlap(start, end, interval.check_in, interval.check_out))) {
            return checkInIso ? 'Terisi di tanggal ini' : 'Terisi';
        }
        return null;
    }

    function rangeHasBookingConflict(spotCode, startIso, endIso) {
        if (!spotCode || !startIso || !endIso || endIso <= startIso) return false;
        return getOccupiedReasonForRange(spotCode, startIso, endIso) !== null;
    }

    function refreshSpotAvailabilityUI() {
        const checkInIso = document.getElementById('check-in-input')?.value || '';
        const checkOutIso = document.getElementById('check-out-input')?.value || '';

        OCCUPIED_SPOTS.clear();
        Object.keys(CAMPING_AREAS).forEach((areaKey) => {
            (CAMPING_AREAS[areaKey].spots || []).forEach((spot) => {
                if (getOccupiedReasonForRange(spot.code, checkInIso, checkOutIso) !== null) {
                    OCCUPIED_SPOTS.add(spot.code);
                }
            });
        });

        // If selected spot conflicts with the newly chosen range, clear it with feedback.
        if (selectedSpotCode && OCCUPIED_SPOTS.has(selectedSpotCode)) {
            const conflictingSpot = selectedSpotCode;
            selectedSpotCode = '';
            const hiddenInput = document.getElementById('spot-code-input');
            const displayInput = document.getElementById('selected-spot-display');
            const quickSelect = document.getElementById('spot-quick-select');
            const areaPill = document.getElementById('selected-area-pill');
            const dateErr = document.getElementById('date-range-error');
            if (hiddenInput) hiddenInput.value = '';
            if (displayInput) displayInput.value = '';
            if (quickSelect) quickSelect.value = '';
            if (areaPill) areaPill.classList.add('hidden');
            if (dateErr) {
                dateErr.textContent = `Tenda ${conflictingSpot} sudah terisi pada tanggal yang dipilih. Silakan pilih tanggal atau tenda lain.`;
                dateErr.classList.remove('hidden');
            }
        }

        // Update map hotspots.
        document.querySelectorAll('.map-tent-hotspot').forEach((el) => {
            const code = el.getAttribute('data-map-spot');
            const areaKey = el.getAttribute('data-area');
            const area = CAMPING_AREAS[areaKey];
            const isOccupied = OCCUPIED_SPOTS.has(code);
            const isSelected = selectedSpotCode === code;
            const dot = el.querySelector('.spot-status-dot');

            el.setAttribute('data-occupied', isOccupied ? 'true' : 'false');
            if (area) {
                const statusLabel = isOccupied ? (getOccupiedReasonForRange(code, checkInIso, checkOutIso) || 'Terisi') : `Tersedia - Rp ${Number(area.price).toLocaleString('id-ID')}/malam`;
                el.setAttribute('aria-label', `${code} (${area.name}) - ${statusLabel}`);
            }

            if (isOccupied) {
                el.className = 'map-tent-hotspot group absolute z-20 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 cursor-not-allowed ring-2 ring-red-500/80 bg-red-500/15';
                if (dot) dot.className = 'spot-status-dot w-2.5 h-2.5 rounded-full border border-white shadow-xs bg-red-500 transition-transform';
            } else if (isSelected) {
                el.className = 'map-tent-hotspot group absolute z-30 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 cursor-pointer ring-3 ring-[#FACC15] bg-[#FACC15]/30 shadow-lg scale-110';
                if (dot) dot.className = 'spot-status-dot w-2.5 h-2.5 rounded-full border border-[#0A1F12] bg-[#FACC15] shadow-xs';
            } else {
                el.className = 'map-tent-hotspot group absolute z-20 w-[4.6%] h-[7%] min-w-[26px] min-h-[30px] rounded-xl flex items-start justify-end p-0.5 transition-all duration-150 cursor-pointer hover:ring-2 hover:ring-[#4ADE80] hover:bg-[#4ADE80]/20';
                if (dot) dot.className = 'spot-status-dot w-2.5 h-2.5 rounded-full border border-white bg-[#22C55E] group-hover:scale-125 transition-transform shadow-xs';
            }
        });

        // Update quick select dropdown options.
        const quickSelect = document.getElementById('spot-quick-select');
        if (quickSelect) {
            Array.from(quickSelect.options).forEach((opt) => {
                if (!opt.value) return;
                const reason = getOccupiedReasonForRange(opt.value, checkInIso, checkOutIso);
                opt.disabled = reason !== null;
                opt.textContent = reason ? `${opt.value} (${reason})` : opt.value;
            });
        }

        selectCampingArea(activeArea);
    }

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
        const spotErr = document.getElementById('spot-select-error');
        if (spotErr) spotErr.classList.add('hidden');

        if (CAMPING_AREAS[areaKey]) {
            areaPill.textContent = CAMPING_AREAS[areaKey].name;
            areaPill.classList.remove('hidden');
        }

        renderCalendarMonths();
        recalculateCost();
    }

    const ID_DAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const ID_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const ID_MONTHS_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    const todayLocal = new Date();
    todayLocal.setHours(0, 0, 0, 0);

    let calBaseYear = todayLocal.getFullYear();
    let calBaseMonth = todayLocal.getMonth();
    let rangeHoverIso = '';

    function toIsoDate(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function parseIsoDate(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return null;
        const [y, m, d] = iso.split('-').map(Number);
        const dt = new Date(y, m - 1, d);
        dt.setHours(0, 0, 0, 0);
        return dt;
    }

    function formatShortId(iso, withYear = false) {
        const dt = parseIsoDate(iso);
        if (!dt) return 'Pilih tanggal';
        const base = `${ID_DAYS[dt.getDay()]}, ${String(dt.getDate()).padStart(2, '0')} ${ID_MONTHS_SHORT[dt.getMonth()]}`;
        return withYear ? `${base} ${dt.getFullYear()}` : base;
    }

    function syncGuestInputsAndUI() {
        const adultEl = document.getElementById('adult-count-input');
        const childEl = document.getElementById('child-count-input');
        const guestEl = document.getElementById('guest-count-input');
        if (!adultEl || !childEl || !guestEl) return;

        const adults = Math.min(3, Math.max(1, parseInt(adultEl.value || '2', 10)));
        const children = Math.min(3, Math.max(0, parseInt(childEl.value || '0', 10)));
        adultEl.value = adults;
        childEl.value = children;
        guestEl.value = adults + children;

        document.getElementById('adult-count-label').textContent = adults;
        document.getElementById('child-count-label').textContent = children;
        document.getElementById('guests-summary-display').textContent = `${adults} Dewasa, ${children} Anak, 1 Tenda`;

        document.getElementById('btn-adult-minus').disabled = adults <= 1;
        document.getElementById('btn-adult-plus').disabled = adults >= 3;
        document.getElementById('btn-child-minus').disabled = children <= 0;
        document.getElementById('btn-child-plus').disabled = children >= 3;

        recalculateCost();
    }

    function adjustGuestCount(type, delta) {
        if (type === 'adult') {
            const el = document.getElementById('adult-count-input');
            const next = Math.min(3, Math.max(1, parseInt(el.value || '2', 10) + delta));
            el.value = next;
        } else {
            const el = document.getElementById('child-count-input');
            const next = Math.min(3, Math.max(0, parseInt(el.value || '0', 10) + delta));
            el.value = next;
        }
        syncGuestInputsAndUI();
    }

    function syncDateRangeDisplay() {
        const checkInIso = document.getElementById('check-in-input').value;
        const checkOutIso = document.getElementById('check-out-input').value;
        const displayEl = document.getElementById('date-range-display');
        const inSumEl = document.getElementById('cal-checkin-summary');
        const outSumEl = document.getElementById('cal-checkout-summary');

        inSumEl.textContent = formatShortId(checkInIso, true);
        outSumEl.textContent = formatShortId(checkOutIso, true);

        if (checkInIso && checkOutIso) {
            const d1 = parseIsoDate(checkInIso);
            const d2 = parseIsoDate(checkOutIso);
            const nights = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)));
            displayEl.textContent = `${formatShortId(checkInIso)} - ${formatShortId(checkOutIso)} (${nights} malam)`;
            displayEl.classList.remove('text-gray-400', 'font-normal');
            displayEl.classList.add('text-gray-800', 'font-semibold');
        } else if (checkInIso) {
            displayEl.textContent = `${formatShortId(checkInIso)} - Pilih Check-Out`;
        } else {
            displayEl.textContent = 'Pilih tanggal Check-In & Check-Out';
        }
    }

    function renderCalendarMonths() {
        const grid = document.getElementById('calendar-months-grid');
        if (!grid) return;

        const checkInIso = document.getElementById('check-in-input').value;
        const checkOutIso = document.getElementById('check-out-input').value;
        const todayIso = toIsoDate(todayLocal);

        const prevBtn = document.getElementById('cal-prev-month');
        if (prevBtn) {
            const isAtMinMonth = calBaseYear === todayLocal.getFullYear() && calBaseMonth === todayLocal.getMonth();
            prevBtn.disabled = isAtMinMonth;
        }

        const months = [0, 1].map((offset) => {
            const dt = new Date(calBaseYear, calBaseMonth + offset, 1);
            return buildMonthHtml(dt.getFullYear(), dt.getMonth(), offset === 1, checkInIso, checkOutIso, todayIso);
        });

        grid.innerHTML = months.join('');
    }

    function buildMonthHtml(year, monthIdx, hideOnSmall, checkInIso, checkOutIso, todayIso) {
        const firstDay = new Date(year, monthIdx, 1);
        const daysInMonth = new Date(year, monthIdx + 1, 0).getDate();
        // Shift Sunday (0) -> 6 so calendar rows run Mon..Sun
        const startOffset = (firstDay.getDay() + 6) % 7;

        const dayHeaders = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']
            .map((d, idx) => `<div class="text-center text-[11px] font-semibold pb-1 ${idx === 6 ? 'text-rose-500' : 'text-gray-500'}">${d}</div>`)
            .join('');

        let cells = '';
        for (let i = 0; i < startOffset; i++) {
            cells += '<div></div>';
        }

        const activeEndIso = checkOutIso || (checkInIso && rangeHoverIso > checkInIso ? rangeHoverIso : '');

        for (let day = 1; day <= daysInMonth; day++) {
            const cellDate = new Date(year, monthIdx, day);
            const iso = toIsoDate(cellDate);
            const isPast = iso < todayIso;
            const isBookedNight = selectedSpotCode ? isDateBookedForSpot(selectedSpotCode, iso) : false;
            const isCheckoutOnlyBoundary = isBookedNight && checkInIso && !checkOutIso && iso > checkInIso && !rangeHasBookingConflict(selectedSpotCode, checkInIso, iso);
            const isDisabled = isPast || (isBookedNight && !isCheckoutOnlyBoundary);
            const isSunday = cellDate.getDay() === 0;
            const isStart = iso === checkInIso;
            const isEnd = iso === checkOutIso;
            const isInRange = checkInIso && activeEndIso && iso > checkInIso && iso < activeEndIso;
            const isHoverEnd = !checkOutIso && checkInIso && iso === rangeHoverIso && iso > checkInIso;
            const isToday = iso === todayIso;

            let btnClasses = 'w-full h-9 text-xs font-semibold flex items-center justify-center transition ';
            if (isPast) {
                btnClasses += 'text-gray-300 cursor-not-allowed';
            } else if (isBookedNight && !isCheckoutOnlyBoundary) {
                btnClasses += 'bg-rose-50 text-rose-400 line-through cursor-not-allowed rounded-full';
            } else if (isStart || isEnd) {
                btnClasses += 'bg-[#144525] text-white font-bold rounded-full cursor-pointer shadow-xs';
            } else if (isHoverEnd) {
                btnClasses += 'border-2 border-[#144525] text-[#144525] bg-[#DCFCE7] rounded-full cursor-pointer';
            } else if (isInRange) {
                btnClasses += 'bg-[#DCFCE7] text-[#144525] font-bold cursor-pointer';
            } else {
                btnClasses += `${isSunday ? 'text-rose-600' : 'text-gray-800'} hover:bg-emerald-50 rounded-full cursor-pointer`;
            }

            const todayRing = isToday && !isStart && !isEnd ? ' underline decoration-[#144525] decoration-2 underline-offset-4' : '';
            const dayTitle = isBookedNight && !isCheckoutOnlyBoundary ? 'Sudah dibooking' : formatShortId(iso, true);

            cells += `
                <button type="button"
                        ${isDisabled ? 'disabled' : ''}
                        onclick="handleCalendarDayClick('${iso}')"
                        onmouseenter="handleCalendarDayHover('${iso}')"
                        title="${dayTitle}"
                        aria-label="${dayTitle}"
                        class="${btnClasses}${todayRing}">
                    ${day}
                </button>
            `;
        }

        return `
            <div class="${hideOnSmall ? 'hidden sm:block' : ''}">
                <p class="text-xs font-extrabold text-gray-900 text-center mb-2">${ID_MONTHS_FULL[monthIdx]} ${year}</p>
                <div class="grid grid-cols-7 gap-y-1">
                    ${dayHeaders}
                    ${cells}
                </div>
            </div>
        `;
    }

    function handleCalendarDayHover(iso) {
        const checkInIso = document.getElementById('check-in-input').value;
        const checkOutIso = document.getElementById('check-out-input').value;
        if (!checkInIso || checkOutIso) return;
        if (iso > checkInIso && rangeHoverIso !== iso) {
            rangeHoverIso = iso;
            renderCalendarMonths();
        }
    }

    function handleCalendarDayClick(iso) {
        const inEl = document.getElementById('check-in-input');
        const outEl = document.getElementById('check-out-input');
        const dateErr = document.getElementById('date-range-error');
        if (dateErr) dateErr.classList.add('hidden');

        if (!inEl.value || (inEl.value && outEl.value) || iso <= inEl.value) {
            if (selectedSpotCode && isDateBookedForSpot(selectedSpotCode, iso)) {
                if (dateErr) {
                    dateErr.textContent = `Tanggal tersebut sudah dibooking untuk tenda ${selectedSpotCode}.`;
                    dateErr.classList.remove('hidden');
                }
                return;
            }
            inEl.value = iso;
            outEl.value = '';
            rangeHoverIso = '';
        } else {
            if (selectedSpotCode && rangeHasBookingConflict(selectedSpotCode, inEl.value, iso)) {
                if (dateErr) {
                    dateErr.textContent = `Rentang tanggal melewati jadwal yang sudah dibooking untuk tenda ${selectedSpotCode}.`;
                    dateErr.classList.remove('hidden');
                }
                return;
            }
            outEl.value = iso;
            rangeHoverIso = '';
        }

        refreshSpotAvailabilityUI();
        syncDateRangeDisplay();
        renderCalendarMonths();
        recalculateCost();
    }

    function shiftCalendarMonth(delta) {
        const next = new Date(calBaseYear, calBaseMonth + delta, 1);
        const minMonth = new Date(todayLocal.getFullYear(), todayLocal.getMonth(), 1);
        if (next < minMonth) return;
        calBaseYear = next.getFullYear();
        calBaseMonth = next.getMonth();
        renderCalendarMonths();
    }

    function resetDateSelection() {
        document.getElementById('check-in-input').value = '';
        document.getElementById('check-out-input').value = '';
        rangeHoverIso = '';
        const dateErr = document.getElementById('date-range-error');
        if (dateErr) dateErr.classList.add('hidden');
        refreshSpotAvailabilityUI();
        syncDateRangeDisplay();
        renderCalendarMonths();
        recalculateCost();
    }

    function toggleDateRangePopover() {
        const pop = document.getElementById('date-range-popover');
        if (!pop) return;
        if (pop.classList.contains('hidden')) {
            closeGuestsPopover(false);
            renderCalendarMonths();
            pop.classList.remove('hidden');
            document.getElementById('date-range-trigger').setAttribute('aria-expanded', 'true');
        } else {
            closeDateRangePopover(false);
        }
    }

    function closeDateRangePopover(restoreFocus) {
        const pop = document.getElementById('date-range-popover');
        const trigger = document.getElementById('date-range-trigger');
        if (pop && !pop.classList.contains('hidden')) {
            pop.classList.add('hidden');
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
                if (restoreFocus) trigger.focus();
            }
        }
    }

    function toggleGuestsPopover() {
        const pop = document.getElementById('guests-picker-popover');
        if (!pop) return;
        if (pop.classList.contains('hidden')) {
            closeDateRangePopover(false);
            pop.classList.remove('hidden');
            document.getElementById('guests-picker-trigger').setAttribute('aria-expanded', 'true');
        } else {
            closeGuestsPopover(false);
        }
    }

    function closeGuestsPopover(restoreFocus) {
        const pop = document.getElementById('guests-picker-popover');
        const trigger = document.getElementById('guests-picker-trigger');
        if (pop && !pop.classList.contains('hidden')) {
            pop.classList.add('hidden');
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
                if (restoreFocus) trigger.focus();
            }
        }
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
            const d1 = parseIsoDate(checkInEl.value);
            const d2 = parseIsoDate(checkOutEl.value);
            if (d1 && d2 && d2 > d1) {
                nights = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)));
            }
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
        const formEl = document.getElementById('spot-booking-form');

        if (formEl) {
            formEl.addEventListener('submit', (e) => {
                let blocked = false;
                if (!document.getElementById('spot-code-input').value) {
                    const spotErr = document.getElementById('spot-select-error');
                    if (spotErr) {
                        spotErr.textContent = 'Silakan pilih titik tenda di peta atau dari daftar terlebih dahulu.';
                        spotErr.classList.remove('hidden');
                    }
                    blocked = true;
                }
                const inVal = document.getElementById('check-in-input').value;
                const outVal = document.getElementById('check-out-input').value;
                if (!inVal || !outVal || outVal <= inVal) {
                    const dateErr = document.getElementById('date-range-error');
                    if (dateErr) {
                        dateErr.textContent = 'Pilih tanggal Check-In dan Check-Out terlebih dahulu.';
                        dateErr.classList.remove('hidden');
                    }
                    toggleDateRangePopover();
                    blocked = true;
                }
                if (blocked) {
                    e.preventDefault();
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (!e.target.isConnected) return;
            const dateWrap = document.getElementById('date-range-container');
            const guestWrap = document.getElementById('guests-picker-container');
            if (dateWrap && !dateWrap.contains(e.target)) closeDateRangePopover(false);
            if (guestWrap && !guestWrap.contains(e.target)) closeGuestsPopover(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDateRangePopover(true);
                closeGuestsPopover(true);
            }
        });

        syncDateRangeDisplay();
        syncGuestInputsAndUI();
        refreshSpotAvailabilityUI();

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

        if (ordPickupEl) ordPickupEl.addEventListener('change', () => { refreshEquipmentAvailabilityUI(); recalculateOrderCard(); });
        if (ordReturnEl) ordReturnEl.addEventListener('change', () => { refreshEquipmentAvailabilityUI(); recalculateOrderCard(); });
        if (ordMethodEl) ordMethodEl.addEventListener('change', recalculateOrderCard);
        if (ordFormEl) {
            ordFormEl.addEventListener('submit', () => {
                const jsonInput = document.getElementById('ord-items-json');
                if (jsonInput && !jsonInput.value) {
                    jsonInput.value = '[]';
                }
            });
        }

        refreshEquipmentAvailabilityUI();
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

    // --- Equipment Cart Logic inside Form Pemesanan CampEase ---
    const EQUIPMENT_CATALOG = @json($equipments);
    const EQUIPMENT_SCHEDULES = @json($equipmentSchedules);
    let ordCart = [];

    function getEquipmentAvailableForRange(slug) {
        const meta = EQUIPMENT_SCHEDULES.stock && EQUIPMENT_SCHEDULES.stock[slug];
        if (!meta) return 0;

        const pickupVal = document.getElementById('ord_pickup_date')?.value || toIsoDate(todayLocal);
        let returnVal = document.getElementById('ord_return_date')?.value || addDaysIso(pickupVal, 1);
        if (returnVal <= pickupVal) {
            returnVal = addDaysIso(pickupVal, 1);
        }

        const rentals = (EQUIPMENT_SCHEDULES.rentals && EQUIPMENT_SCHEDULES.rentals[slug]) || [];
        const reserved = rentals.reduce((sum, r) => {
            return (r.start < returnVal && r.end > pickupVal) ? sum + Number(r.qty || 0) : sum;
        }, 0);

        return Math.max(0, Number(meta.usable || 0) - reserved);
    }

    function refreshEquipmentAvailabilityUI() {
        document.querySelectorAll('.bk-equipment-card').forEach((card) => {
            const slug = card.getAttribute('data-equipment-id');
            const available = getEquipmentAvailableForRange(slug);
            const badge = card.querySelector('.bk-stock-badge');
            const btn = card.querySelector('.bk-rent-btn');

            if (badge) {
                badge.textContent = available > 0 ? `Stok: ${available}` : 'Habis';
                badge.className = 'bk-stock-badge px-2 py-0.5 rounded-md text-[10px] font-bold ' +
                    (available > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600');
            }
            if (btn) {
                btn.disabled = available <= 0;
                btn.innerHTML = `<span>${available > 0 ? '+ Sewa' : 'Habis'}</span>`;
                btn.className = 'bk-rent-btn px-3 py-1.5 rounded-full text-[11px] font-semibold transition shrink-0 flex items-center gap-1 ' +
                    (available > 0 ? 'bg-[#144525] hover:bg-[#0D331A] text-white cursor-pointer' : 'bg-gray-100 text-gray-400 cursor-not-allowed');
            }
        });

        let changed = false;
        ordCart = ordCart.filter((item) => {
            const available = getEquipmentAvailableForRange(item.id);
            if (available <= 0) {
                changed = true;
                return false;
            }
            if (item.qty > available) {
                item.qty = available;
                changed = true;
            }
            return true;
        });

        if (changed) {
            renderOrdItems();
        }
    }

    function addEquipmentById(id) {
        const found = EQUIPMENT_CATALOG.find(item => item.id === id);
        if (!found) return;
        const available = getEquipmentAvailableForRange(id);
        const existing = ordCart.find(i => i.id === id);
        const nextQty = (existing ? existing.qty : 0) + 1;

        if (nextQty > available) {
            alert(`Stok ${found.name} tersisa ${available} unit pada tanggal yang dipilih.`);
            return;
        }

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

    function formatRupiahCompact(amount) {
        return 'Rp' + Math.round(amount).toLocaleString('id-ID');
    }

    function renderOrdItems() {
        const listEl = document.getElementById('ord-selected-items-list');
        const jsonInput = document.getElementById('ord-items-json');
        if (!listEl) return;

        if (ordCart.length === 0) {
            listEl.innerHTML = `<div class="p-3 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-500">Belum ada alat dipilih (opsional). Anda tetap bisa lanjut ke pembayaran tempat camping.</div>`;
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
        addEquipmentById(id);
        selectEl.value = '';
    }

    function changeOrdItemQty(index, delta) {
        if (!ordCart[index]) return;
        const item = ordCart[index];
        if (delta > 0) {
            const available = getEquipmentAvailableForRange(item.id);
            if (item.qty + delta > available) {
                alert(`Stok ${item.name} tersisa ${available} unit pada tanggal yang dipilih.`);
                return;
            }
        }
        item.qty += delta;
        if (item.qty <= 0) {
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
        const deliveryFee = (ordCart.length > 0 && methodEl.value === 'delivery') ? 25000 : 0;
        const grandTotal = zoneCombined + equipmentSubtotal + deliveryFee;

        document.getElementById('ord-summary-zone-label').textContent = `[${zoneCode}] X ${nights}`;
        document.getElementById('ord-summary-zone-price').textContent = formatRupiahCompact(zoneTotal);
        document.getElementById('ord-summary-guest-label').textContent = `(${guestCount} X Rp20.000) X ${nights}`;
        document.getElementById('ord-summary-guest-price').textContent = formatRupiahCompact(guestTotal);
        document.getElementById('ord-summary-nights-label').textContent = `(${nights} malam)`;
        document.getElementById('ord-summary-zone-total').textContent = formatRupiahCompact(zoneCombined);

        const eqNames = ordCart.length > 0
            ? `${ordCart.map(i => i.qty > 1 ? `${i.name} (${i.qty})` : i.name).join(', ')} X ${nights} malam`
            : 'Tanpa sewa alat';
        document.getElementById('ord-summary-equipment-desc').textContent = eqNames;
        document.getElementById('ord-summary-equipment-subtotal').textContent = formatRupiahCompact(equipmentSubtotal);
        document.getElementById('ord-summary-delivery-desc').textContent = ordCart.length === 0
            ? 'Tidak ada alat'
            : (methodEl.value === 'delivery' ? 'Antar ke Area Camping' : 'Ambil di Basecamp');
        document.getElementById('ord-summary-delivery-fee').textContent = deliveryFee > 0 ? formatRupiahCompact(deliveryFee) : 'Gratis';
        document.getElementById('ord-summary-grand-total').textContent = formatRupiahCompact(grandTotal);
    }
</script>
@endsection
