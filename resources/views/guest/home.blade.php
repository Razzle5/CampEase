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

        <!-- Equipment Catalog Grid -->
        <div class="mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="equipment-grid">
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

                        <!-- Price & + Sewa Link -->
                        <div class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between gap-2">
                            <span class="text-xs sm:text-sm font-extrabold text-gray-900">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </span>
                            <a href="{{ route('guest.booking') }}"
                               class="px-3 py-1.5 rounded-full bg-[#144525] hover:bg-[#0D331A] text-white text-[11px] font-semibold transition shrink-0 flex items-center gap-1">
                                <span>+ Sewa</span>
                            </a>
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
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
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
    });
</script>
@endpush
