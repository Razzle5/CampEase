@extends('layouts.app')

@section('title', 'CampEase - Perlengkapan Camping Terbaik untuk Petualanganmu')

@section('content')
<!-- HERO SECTION -->
<section class="relative bg-[#0D2616] text-white overflow-hidden">
    <!-- Hero Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=2000&q=85"
             alt="CampEase Mountain Camping"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#091A0F]/90 via-[#0D2616]/65 to-[#0D2616]/45"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left Hero Text -->
            <div class="lg:col-span-7">
                <div class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#143D23]/85 border border-[#4ADE80]/40 text-[#86EFAC] text-xs font-semibold mb-4 backdrop-blur-xs">
                    Jelajahi Alam, Lebih Dekat
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight leading-[1.15] text-white">
                    Perlengkapan Camping <br>
                    <span class="text-[#4ADE80]">Terbaik untuk Petualanganmu</span>
                </h1>

                <p class="mt-4 text-sm sm:text-base text-gray-200 leading-relaxed max-w-lg">
                    Dari tenda, ransel, hingga perlengkapan outdoor lainnya. Semua yang kamu butuhkan ada di sini.
                </p>
            </div>

            <!-- Right Hero Glassmorphism Feature Cards -->
            <div class="lg:col-span-5 space-y-3.5 max-w-md lg:ml-auto w-full">
                <!-- Card 1 -->
                <div class="bg-black/35 backdrop-blur-md border border-white/20 rounded-xl p-4 flex items-start gap-3.5 shadow-lg">
                    <div class="w-10 h-10 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/40 flex items-center justify-center shrink-0 text-[#4ADE80]">
                        <i class="fa-solid fa-shield-halved text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Peralatan Berkualitas &amp; Terawat</h3>
                        <p class="text-xs text-gray-200/90 mt-1 leading-relaxed">
                            Dicek &amp; dibersihkan setiap selesai pemakaian untuk kenyamanan maksimal.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-black/35 backdrop-blur-md border border-white/20 rounded-xl p-4 flex items-start gap-3.5 shadow-lg">
                    <div class="w-10 h-10 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/40 flex items-center justify-center shrink-0 text-[#4ADE80]">
                        <i class="fa-solid fa-truck-fast text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Ambil di Basecamp atau Antar</h3>
                        <p class="text-xs text-gray-200/90 mt-1 leading-relaxed">
                            Bisa diambil langsung di pos pendakian atau diantar ke area camping pilihanmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATALOG PERALATAN CAMPING SECTION -->
<section class="bg-white py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Heading & Reservation Notice -->
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Katalog Peralatan Camping
            </h2>
            <div class="mt-3 inline-flex items-start justify-center gap-2 text-xs sm:text-sm text-[#15803D] leading-relaxed">
                <i class="fa-solid fa-circle-info mt-0.5 text-sm shrink-0"></i>
                <span>
                    Silakan lakukan reservasi tempat camping terlebih dahulu sebelum menyewa peralatan camping. Setelah reservasi berhasil, kamu dapat memilih perlengkapan yang dibutuhkan.
                </span>
            </div>
        </div>

        <!-- Filter Tabs & Search Bar -->
        <div class="mt-8 bg-white rounded-2xl border border-gray-200 shadow-xs p-2.5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <!-- Category Pills -->
            <div class="flex flex-wrap items-center gap-2" id="category-filters">
                <button type="button" data-category="all"
                        class="filter-btn px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-[#144525] text-white shadow-xs">
                    Semua Peralatan
                </button>
                <button type="button" data-category="Alat Tidur"
                        class="filter-btn px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Alat Tidur
                </button>
                <button type="button" data-category="Masak & Logistik"
                        class="filter-btn px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Masak &amp; Logistik
                </button>
            </div>

            <!-- Search Input -->
            <div class="relative w-full sm:w-72">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="equipment-search"
                       placeholder="Cari peralatan camping..."
                       class="w-full pl-9 pr-4 py-2 text-xs sm:text-sm rounded-xl border border-gray-200 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden text-gray-800 placeholder:text-gray-400">
            </div>
        </div>

        <!-- Main 2-Column Workspace: Equipment Catalog + Order Form -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- LEFT: Equipment Catalog Grid -->
            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4" id="equipment-grid">
                    @foreach($equipments as $item)
                        <div class="equipment-card bg-white rounded-xl border border-gray-200 p-3.5 shadow-2xs hover:shadow-md transition flex flex-col justify-between"
                             data-id="{{ $item['id'] }}"
                             data-name="{{ strtolower($item['name']) }}"
                             data-category="{{ $item['category'] }}"
                             data-specs="{{ strtolower($item['specs']) }}">
                            <div>
                                <!-- Product Image -->
                                <div class="h-32 bg-gray-50 rounded-lg overflow-hidden mb-3 flex items-center justify-center border border-gray-100">
                                    <img src="{{ $item['image'] }}"
                                         alt="{{ $item['name'] }}"
                                         class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </div>

                                <!-- Title & Specs -->
                                <h3 class="text-xs sm:text-sm font-bold text-gray-900 leading-snug">
                                    {{ $item['name'] }}
                                </h3>
                                <p class="text-[11px] text-gray-500 mt-1">
                                    {{ $item['specs'] }}
                                </p>

                                <!-- Star Rating -->
                                <div class="flex items-center gap-0.5 mt-2">
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <span class="text-[11px] font-medium text-gray-600 ml-1">
                                        {{ $item['rating'] }} ({{ $item['reviews_count'] }})
                                    </span>
                                </div>
                            </div>

                            <!-- Price & + Sewa Button -->
                            <div class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between gap-2">
                                <span class="text-xs sm:text-sm font-extrabold text-gray-900">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </span>
                                <button type="button"
                                        onclick="addEquipment('{{ $item['id'] }}')"
                                        class="px-3 py-1.5 rounded-full bg-[#144525] hover:bg-[#0D331A] text-white text-[11px] font-semibold transition cursor-pointer shrink-0 flex items-center gap-1">
                                    <span>+ Sewa</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Empty Filter State -->
                <div id="empty-catalog-state" class="hidden text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200 mt-4">
                    <i class="fa-solid fa-campground text-3xl text-gray-300 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-600">Peralatan tidak ditemukan</p>
                    <p class="text-xs text-gray-400 mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            </div>

            <!-- RIGHT: Form Pemesanan CampEase -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden sticky top-20">
                    <!-- Dark Green Form Header -->
                    <div class="bg-[#144525] text-white px-5 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/30 flex items-center justify-center text-[#4ADE80] shrink-0">
                            <i class="fa-solid fa-clipboard-list text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold leading-tight">Form Pemesanan CampEase</h3>
                            <p class="text-[11px] text-emerald-100/80">Ringkasan alat &amp; data penyewa</p>
                        </div>
                    </div>

                    <form action="{{ route('guest.equipment.rent') }}" method="POST" id="rental-order-form" class="p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="items_json" id="items_json_input" value="">

                        <!-- ZONA CAMPING YANG DIPESAN -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                    ZONA CAMPING YANG DIPESAN
                                </span>
                                <button type="button" id="toggle-zone-editor" class="text-[11px] font-semibold text-[#144525] hover:underline cursor-pointer">
                                    Ubah Zona
                                </button>
                            </div>

                            <!-- Inline Zone & Guest Editor (Hidden by default) -->
                            <div id="zone-editor-panel" class="hidden mb-2.5 p-3 rounded-xl bg-gray-50 border border-gray-200 grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-600 mb-1">Pilih Zona</label>
                                    <select name="zone_code" id="zone_code_select" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-gray-300 bg-white focus:border-[#144525] outline-hidden">
                                        @foreach($campingZones as $zone)
                                            <option value="{{ $zone['code'] }}" data-price="{{ $zone['price'] }}"
                                                {{ old('zone_code', 'E-002') === $zone['code'] ? 'selected' : '' }}>
                                                {{ $zone['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="zone_price" id="zone_price_input" value="{{ old('zone_price', 100000) }}">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-600 mb-1">Jumlah Pengunjung</label>
                                    <input type="number" name="guest_count" id="guest_count_input" min="1" max="30"
                                           value="{{ old('guest_count', $activeBooking->guest_count ?? 3) }}"
                                           class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-gray-300 bg-white focus:border-[#144525] outline-hidden">
                                </div>
                            </div>

                            <!-- Green Zone Summary Box -->
                            <div class="bg-[#F0FDF4] border border-[#BBF7D0] rounded-xl p-3.5 text-xs space-y-1.5">
                                <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                    <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">ZONA CAMPING/MALAM</span>
                                    <span class="col-span-4 font-semibold text-gray-700" id="summary-zone-label">[E-002] X 2</span>
                                    <span class="col-span-3 text-right font-bold text-red-500" id="summary-zone-price">Rp200.000</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                    <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">JUMLAH PENGUNJUNG/MALAM</span>
                                    <span class="col-span-4 font-semibold text-gray-700" id="summary-guest-label">(3 X Rp20.000) X 2</span>
                                    <span class="col-span-3 text-right font-bold text-red-500" id="summary-guest-price">Rp120.000</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-1 text-gray-600">
                                    <span class="col-span-5 text-[10px] font-bold uppercase text-gray-500">DURASI PER MALAM</span>
                                    <span class="col-span-7 font-semibold text-gray-700" id="summary-nights-label">2 malam</span>
                                </div>
                                <div class="border-t border-[#BBF7D0] pt-2 mt-1 flex items-center justify-between">
                                    <span class="text-[11px] font-extrabold uppercase text-gray-600">TOTAL</span>
                                    <span class="text-sm font-extrabold text-red-500" id="summary-zone-total">Rp320.000</span>
                                </div>
                            </div>
                        </div>

                        <!-- ALAT DIPILIH -->
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                                ALAT DIPILIH
                            </span>
                            <div id="selected-items-list" class="space-y-2">
                                <!-- Rendered dynamically by JS -->
                            </div>
                        </div>

                        <!-- Customer Details -->
                        <div class="space-y-3 pt-1">
                            <div>
                                <label for="customer_name" class="block text-xs font-semibold text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="customer_name" id="customer_name" required
                                       value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                       placeholder="Masukkan nama lengkap"
                                       class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden">
                            </div>

                            <div>
                                <label for="whatsapp_number" class="block text-xs font-semibold text-gray-700 mb-1">
                                    Nomor WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="whatsapp_number" id="whatsapp_number" required
                                       value="{{ old('whatsapp_number', auth()->user()->phone ?? '') }}"
                                       placeholder="Contoh: 081234567890"
                                       class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="pickup_date" class="block text-xs font-semibold text-gray-700 mb-1">
                                        Tanggal Pengambilan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="pickup_date" id="pickup_date" required
                                           value="{{ old('pickup_date', date('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}"
                                           class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden">
                                </div>
                                <div>
                                    <label for="return_date" class="block text-xs font-semibold text-gray-700 mb-1">
                                        Tanggal Pengembalian <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="return_date" id="return_date" required
                                           value="{{ old('return_date', date('Y-m-d', strtotime('+2 days'))) }}"
                                           min="{{ date('Y-m-d') }}"
                                           class="w-full px-2.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden">
                                </div>
                            </div>

                            <div>
                                <label for="pickup_method" class="block text-xs font-semibold text-gray-700 mb-1">
                                    Metode Pengambilan <span class="text-red-500">*</span>
                                </label>
                                <select name="pickup_method" id="pickup_method"
                                        class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 bg-white focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden">
                                    <option value="basecamp" {{ old('pickup_method', 'basecamp') === 'basecamp' ? 'selected' : '' }}>
                                        Ambil di Basecamp CampEase (Gratis)
                                    </option>
                                    <option value="delivery" {{ old('pickup_method') === 'delivery' ? 'selected' : '' }}>
                                        Antar ke Area Camping (+Rp 25.000)
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Final Payment Summary Box -->
                        <div class="bg-[#F0FDF4] border border-[#BBF7D0] rounded-xl p-3.5 text-xs space-y-1.5">
                            <div class="grid grid-cols-12 items-center gap-1">
                                <span class="col-span-4 text-gray-600">Subtotal Alat :</span>
                                <span class="col-span-5 text-gray-700 font-medium truncate" id="summary-equipment-desc">Meja Lipat Camping X 2 malam</span>
                                <span class="col-span-3 text-right font-bold text-red-500" id="summary-equipment-subtotal">Rp100.000</span>
                            </div>
                            <div class="grid grid-cols-12 items-center gap-1">
                                <span class="col-span-4 text-gray-600">Biaya Pengantaran :</span>
                                <span class="col-span-5 text-gray-700 font-medium" id="summary-delivery-desc">Ambil di Basecamp</span>
                                <span class="col-span-3 text-right font-bold text-red-500" id="summary-delivery-fee">Gratis</span>
                            </div>
                            <div class="border-t border-[#BBF7D0] pt-2 mt-1 flex items-center justify-between">
                                <span class="font-bold text-gray-800">Total Pembayaran &amp; Reservasi Tempat</span>
                                <span class="text-sm font-extrabold text-red-500" id="summary-grand-total">Rp420.000</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="w-full py-3 rounded-xl bg-[#144525] hover:bg-[#0D331A] text-white font-bold text-sm shadow-md transition cursor-pointer">
                            Konfirmasi Sewa Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Receipt Modal (Displayed after successful submission) -->
@if(session('rental_receipt'))
    @php $receipt = session('rental_receipt'); @endphp
    <div id="receipt-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-gray-100">
            <div class="bg-[#144525] text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-[#4ADE80] text-lg"></i>
                    <div>
                        <h4 class="text-sm font-bold">Konfirmasi Sewa Berhasil</h4>
                        <p class="text-[11px] text-emerald-100/80">Kode Pesanan: {{ $receipt['rental_code'] }}</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('receipt-modal').remove()" class="text-white/70 hover:text-white cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-6 space-y-3 text-xs text-gray-700">
                <div class="flex justify-between">
                    <span class="text-gray-500">Penyewa</span>
                    <span class="font-bold text-gray-900">{{ $receipt['customer_name'] }} ({{ $receipt['whatsapp_number'] }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Zona Camping</span>
                    <span class="font-bold text-gray-900">[{{ $receipt['zone_code'] }}] • {{ $receipt['nights'] }} malam</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jadwal</span>
                    <span class="font-semibold">{{ $receipt['pickup_date'] }} - {{ $receipt['return_date'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Pengambilan</span>
                    <span class="font-semibold">{{ $receipt['pickup_method'] }}</span>
                </div>
                <div class="border-t border-gray-100 pt-2">
                    <p class="font-bold text-gray-800 mb-1">Peralatan Disewa:</p>
                    @foreach($receipt['items'] as $rItem)
                        <div class="flex justify-between text-gray-600">
                            <span>{{ $rItem['name'] }} (x{{ $rItem['qty'] }})</span>
                            <span>Rp {{ number_format($rItem['price'] * $rItem['qty'] * $receipt['nights'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="bg-[#F0FDF4] border border-[#BBF7D0] rounded-xl p-3 flex justify-between items-center font-bold">
                    <span class="text-gray-800">Total Pembayaran</span>
                    <span class="text-sm text-red-600">Rp {{ number_format($receipt['grand_total'], 0, ',', '.') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('receipt-modal').remove()"
                        class="w-full py-2.5 rounded-xl bg-[#144525] hover:bg-[#0D331A] text-white font-bold text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    const equipmentCatalog = @json($equipments);
    const catalogMap = {};
    equipmentCatalog.forEach(item => {
        catalogMap[item.id] = item;
    });

    // Default pre-selected item matching the design
    let selectedCart = [
        { id: 'meja-lipat-camping', qty: 1 }
    ];

    function formatRupiah(amount) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
    }

    function formatRupiahSpaced(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
    }

    function getNights() {
        const pickupVal = document.getElementById('pickup_date').value;
        const returnVal = document.getElementById('return_date').value;
        if (!pickupVal || !returnVal) return 1;
        const start = new Date(pickupVal);
        const end = new Date(returnVal);
        const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
        return diffDays >= 1 ? diffDays : 1;
    }

    function addEquipment(id) {
        const existing = selectedCart.find(item => item.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            selectedCart.push({ id, qty: 1 });
        }
        renderCartAndTotals();
    }

    function updateQty(id, delta) {
        const idx = selectedCart.findIndex(item => item.id === id);
        if (idx === -1) return;
        selectedCart[idx].qty += delta;
        if (selectedCart[idx].qty <= 0) {
            selectedCart.splice(idx, 1);
        }
        renderCartAndTotals();
    }

    function removeEquipment(id) {
        selectedCart = selectedCart.filter(item => item.id !== id);
        renderCartAndTotals();
    }

    function renderCartAndTotals() {
        const listEl = document.getElementById('selected-items-list');
        const nights = getNights();

        // Zone & Guest calculations
        const zoneSelect = document.getElementById('zone_code_select');
        const zoneCode = zoneSelect.value;
        const zonePrice = parseInt(zoneSelect.options[zoneSelect.selectedIndex].dataset.price || 100000, 10);
        document.getElementById('zone_price_input').value = zonePrice;

        const guestCount = Math.max(1, parseInt(document.getElementById('guest_count_input').value || 3, 10));
        const guestFee = 20000;

        const zoneSubtotal = zonePrice * nights;
        const guestSubtotal = guestCount * guestFee * nights;
        const zoneTotal = zoneSubtotal + guestSubtotal;

        document.getElementById('summary-zone-label').textContent = `[${zoneCode}] X ${nights}`;
        document.getElementById('summary-zone-price').textContent = formatRupiah(zoneSubtotal);
        document.getElementById('summary-guest-label').textContent = `(${guestCount} X ${formatRupiah(guestFee)}) X ${nights}`;
        document.getElementById('summary-guest-price').textContent = formatRupiah(guestSubtotal);
        document.getElementById('summary-nights-label').textContent = `${nights} malam`;
        document.getElementById('summary-zone-total').textContent = formatRupiah(zoneTotal);

        // Render selected equipment items
        if (selectedCart.length === 0) {
            listEl.innerHTML = `
                <div class="p-3 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                    Belum ada peralatan dipilih. Klik <strong>+ Sewa</strong> pada katalog.
                </div>
            `;
        } else {
            listEl.innerHTML = selectedCart.map(cartItem => {
                const item = catalogMap[cartItem.id];
                if (!item) return '';
                return `
                    <div class="flex items-center justify-between gap-2.5 p-2.5 rounded-xl border border-gray-200 bg-white">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <img src="${item.image}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover border border-gray-100 shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-900 truncate">${item.name}</p>
                                <p class="text-[11px] text-gray-500">${formatRupiahSpaced(item.cart_price)}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="updateQty('${item.id}', -1)"
                                    class="w-6 h-6 rounded-md border border-gray-200 text-gray-600 hover:bg-gray-100 text-xs font-bold flex items-center justify-center cursor-pointer">-</button>
                            <span class="w-5 text-center text-xs font-bold text-gray-800">${cartItem.qty}</span>
                            <button type="button" onclick="updateQty('${item.id}', 1)"
                                    class="w-6 h-6 rounded-md border border-gray-200 text-gray-600 hover:bg-gray-100 text-xs font-bold flex items-center justify-center cursor-pointer">+</button>
                            <button type="button" onclick="removeEquipment('${item.id}')"
                                    class="w-6 h-6 rounded-md text-red-500 hover:bg-red-50 flex items-center justify-center ml-1 cursor-pointer" title="Hapus">
                                <i class="fa-regular fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Equipment & Delivery Summary
        let dailyEquipTotal = 0;
        const itemNames = [];
        selectedCart.forEach(c => {
            const item = catalogMap[c.id];
            if (item) {
                dailyEquipTotal += item.cart_price * c.qty;
                itemNames.push(c.qty > 1 ? `${item.name} (${c.qty})` : item.name);
            }
        });

        const equipmentSubtotal = dailyEquipTotal * nights;
        const pickupMethod = document.getElementById('pickup_method').value;
        const deliveryFee = pickupMethod === 'delivery' ? 25000 : 0;
        const grandTotal = zoneTotal + equipmentSubtotal + deliveryFee;

        document.getElementById('summary-equipment-desc').textContent = itemNames.length > 0
            ? `${itemNames.join(', ')} X ${nights} malam`
            : `0 alat X ${nights} malam`;
        document.getElementById('summary-equipment-subtotal').textContent = formatRupiah(equipmentSubtotal);

        document.getElementById('summary-delivery-desc').textContent = pickupMethod === 'delivery'
            ? 'Antar ke Area Camping'
            : 'Ambil di Basecamp';
        document.getElementById('summary-delivery-fee').textContent = deliveryFee > 0
            ? formatRupiah(deliveryFee)
            : 'Gratis';

        document.getElementById('summary-grand-total').textContent = formatRupiah(grandTotal);
        document.getElementById('items_json_input').value = JSON.stringify(selectedCart);
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Initial render
        renderCartAndTotals();

        // Filter & Search logic
        let activeCategory = 'all';
        const searchInput = document.getElementById('equipment-search');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.equipment-card');
        const emptyState = document.getElementById('empty-catalog-state');

        function applyFilters() {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach(card => {
                const cat = card.dataset.category;
                const name = card.dataset.name;
                const specs = card.dataset.specs;

                const matchesCategory = activeCategory === 'all' || cat === activeCategory;
                const matchesSearch = !query || name.includes(query) || specs.includes(query);

                if (matchesCategory && matchesSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                activeCategory = this.dataset.category;
                filterBtns.forEach(b => {
                    b.classList.remove('bg-[#144525]', 'text-white', 'shadow-xs');
                    b.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                });
                this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                this.classList.add('bg-[#144525]', 'text-white', 'shadow-xs');
                applyFilters();
            });
        });

        searchInput.addEventListener('input', applyFilters);

        // Zone editor toggle
        document.getElementById('toggle-zone-editor').addEventListener('click', function () {
            document.getElementById('zone-editor-panel').classList.toggle('hidden');
        });

        // Recalculate totals on input changes
        ['pickup_date', 'return_date', 'pickup_method', 'zone_code_select', 'guest_count_input'].forEach(id => {
            document.getElementById(id).addEventListener('change', renderCartAndTotals);
            document.getElementById(id).addEventListener('input', renderCartAndTotals);
        });
    });
</script>
@endpush
