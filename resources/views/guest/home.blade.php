@extends('layouts.app')

@section('title', 'CampEase - Perlengkapan Camping Terbaik untuk Petualanganmu')

@section('content')
<section class="relative bg-[#0D2616] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=2000&q=85"
             alt="CampEase Mountain Camping"
             width="2000"
             height="1125"
             fetchpriority="high"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#091A0F]/90 via-[#0D2616]/65 to-[#0D2616]/45"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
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

            <div class="lg:col-span-5 space-y-3.5 max-w-md lg:ml-auto w-full">
                <div class="bg-black/35 backdrop-blur-md border border-white/20 rounded-xl p-4 flex items-start gap-3.5 shadow-lg">
                    <div class="w-10 h-10 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/40 flex items-center justify-center shrink-0 text-[#4ADE80]">
                        <i class="fa-solid fa-shield-halved text-base" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Peralatan Berkualitas &amp; Terawat</h3>
                        <p class="text-xs text-gray-200/90 mt-1 leading-relaxed">
                            Dicek &amp; dibersihkan setiap selesai pemakaian untuk kenyamanan maksimal.
                        </p>
                    </div>
                </div>

                <div class="bg-black/35 backdrop-blur-md border border-white/20 rounded-xl p-4 flex items-start gap-3.5 shadow-lg">
                    <div class="w-10 h-10 rounded-lg bg-[#22C55E]/25 border border-[#4ADE80]/40 flex items-center justify-center shrink-0 text-[#4ADE80]">
                        <i class="fa-solid fa-truck-fast text-base" aria-hidden="true"></i>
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

<section class="bg-white py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        <section aria-labelledby="gallery-heading">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 id="gallery-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Galeri Pemandangan Camping A sampai D
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-gray-600">
                        Klik salah satu kartu area untuk melihat foto pemandangan lokasi camping.
                    </p>
                </div>

                <a href="{{ route('guest.booking') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-xl bg-[#144525] hover:bg-[#0D331A] text-white text-xs sm:text-sm font-bold transition shrink-0 focus:outline-none focus:ring-2 focus:ring-[#144525] focus:ring-offset-2">
                    <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                    <span>Buka Menu Booking</span>
                </a>
            </div>

            @if(empty($zones))
                <div class="bg-[#F8FAFC] border border-dashed border-gray-300 rounded-2xl p-8 sm:p-10 text-center">
                    <i class="fa-solid fa-images text-3xl text-gray-300 mb-3" aria-hidden="true"></i>
                    <p class="text-sm font-bold text-gray-700">Belum ada data galeri camping yang tersedia</p>
                    <p class="text-xs text-gray-500 mt-1">
                        Kartu galeri Camping A sampai D akan tampil setelah data zona tersedia di database.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($zones as $zone)
                        <button type="button"
                                onclick="openZoneGalleryModal('{{ $zone['code'] }}', this)"
                                aria-label="Buka galeri foto {{ $zone['name'] }} ({{ count($zone['photos']) }} foto)"
                                class="group relative aspect-[4/3] w-full rounded-2xl overflow-hidden border border-gray-200 bg-gray-900 text-left transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525] focus:ring-offset-2">
                            <img src="{{ $zone['cover'] }}"
                                 alt="Galeri {{ $zone['name'] }}"
                                 width="1200"
                                 height="800"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#091B10]/95 via-[#091B10]/40 to-transparent"></div>

                            <div class="absolute inset-x-0 bottom-0 p-4 flex items-end justify-between gap-2">
                                <div>
                                    <h3 class="text-lg font-extrabold text-white leading-tight">{{ $zone['name'] }}</h3>
                                    <p class="text-xs text-[#D1FAE5] mt-0.5">{{ $zone['subtitle'] }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#091B10]/90 text-white text-[11px] font-semibold border border-white/15 shrink-0">
                                    <i class="fa-regular fa-images text-[10px]" aria-hidden="true"></i>
                                    <span>{{ count($zone['photos']) }} Foto</span>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        <div>
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    Katalog Peralatan Camping
                </h2>
                <div class="mt-3 inline-flex items-start justify-center gap-2 text-xs sm:text-sm text-[#15803D] leading-relaxed">
                    <i class="fa-solid fa-circle-info mt-0.5 text-sm shrink-0" aria-hidden="true"></i>
                    <span>
                        Daftar perlengkapan dan tarif sewa ditampilkan sesuai ketersediaan stok aktif di gudang CampEase.
                    </span>
                </div>
            </div>

            @php
                $categories = collect($equipments)->pluck('category')->filter()->unique()->values();
            @endphp

            @if(empty($equipments))
                <div class="mt-8 bg-[#F8FAFC] border border-dashed border-gray-300 rounded-2xl p-10 text-center">
                    <i class="fa-solid fa-campground text-3xl text-gray-300 mb-3" aria-hidden="true"></i>
                    <p class="text-sm font-bold text-gray-700">Belum ada peralatan camping yang tersedia</p>
                    <p class="text-xs text-gray-500 mt-1">
                        Peralatan siap sewa akan tampil di sini setelah ditambahkan dan diaktifkan oleh admin.
                    </p>
                </div>
            @else
                <div class="mt-8 bg-white rounded-2xl border border-gray-200 shadow-xs p-2.5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2" id="category-filters">
                        <button type="button" data-category="all"
                                class="filter-btn min-h-[40px] px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-[#144525] text-white shadow-xs">
                            Semua Peralatan
                        </button>
                        @foreach($categories as $category)
                            <button type="button" data-category="{{ $category }}"
                                    class="filter-btn min-h-[40px] px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-gray-100 text-gray-700 hover:bg-gray-200">
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>

                    <div class="relative w-full sm:w-72">
                        <label for="equipment-search" class="sr-only">Cari peralatan camping</label>
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs" aria-hidden="true"></i>
                        <input type="text" id="equipment-search"
                               placeholder="Cari peralatan camping..."
                               class="w-full min-h-[40px] pl-9 pr-4 py-2 text-xs sm:text-sm rounded-xl border border-gray-200 focus:border-[#144525] focus:ring-2 focus:ring-[#144525]/15 outline-hidden text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <div class="mt-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="equipment-grid">
                        @foreach($equipments as $item)
                            <div class="equipment-card bg-white rounded-xl border border-gray-200 p-3.5 shadow-2xs hover:shadow-md transition flex flex-col justify-between"
                                 data-id="{{ $item['id'] }}"
                                 data-name="{{ strtolower($item['name']) }}"
                                 data-category="{{ $item['category'] }}"
                                 data-specs="{{ strtolower($item['specs']) }}">
                                <div>
                                    <div class="h-36 bg-gray-50 rounded-lg overflow-hidden mb-3 flex items-center justify-center border border-gray-100">
                                        <img src="{{ $item['image'] }}"
                                             alt="{{ $item['name'] }}"
                                             width="400"
                                             height="300"
                                             loading="lazy"
                                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                    </div>

                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-semibold">
                                            {{ $item['category'] }}
                                        </span>
                                        @if(($item['stock_ready'] ?? 0) > 0)
                                            <span class="px-2 py-0.5 rounded-md bg-[#ECFDF5] text-[#065F46] text-[10px] font-bold">
                                                Stok: {{ $item['stock_ready'] }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 text-[10px] font-bold">
                                                Stok habis
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-xs sm:text-sm font-bold text-gray-900 leading-snug">
                                        {{ $item['name'] }}
                                    </h3>
                                    <p class="text-[11px] text-gray-500 mt-1">
                                        {{ $item['specs'] }}
                                    </p>
                                </div>

                                <div class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-xs sm:text-sm font-extrabold text-gray-900">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-gray-400">/hari</span>
                                    </div>
                                    @if(($item['stock_ready'] ?? 0) > 0)
                                        <a href="{{ route('guest.booking') }}"
                                           class="inline-flex items-center gap-1 min-h-[36px] px-3 py-1.5 rounded-lg bg-[#144525] hover:bg-[#0D331A] text-white text-[11px] font-semibold transition shrink-0">
                                            <span>+ Sewa</span>
                                        </a>
                                    @else
                                        <span class="inline-flex items-center min-h-[36px] px-3 py-1.5 rounded-lg bg-gray-100 text-gray-400 text-[11px] font-semibold shrink-0 cursor-not-allowed">
                                            Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="empty-catalog-state" class="hidden text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200 mt-4">
                        <i class="fa-solid fa-campground text-3xl text-gray-300 mb-2" aria-hidden="true"></i>
                        <p class="text-sm font-semibold text-gray-600">Peralatan tidak ditemukan</p>
                        <p class="text-xs text-gray-400 mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<div id="zone-gallery-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-zone-title"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
    <div class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden border border-gray-200">
        <div class="bg-[#144525] text-white px-5 py-4 flex items-center justify-between gap-4">
            <div>
                <h3 id="modal-zone-title" class="text-base sm:text-lg font-extrabold leading-tight">Camping A</h3>
                <p id="modal-zone-subtitle" class="text-xs text-[#D1FAE5] mt-0.5"></p>
            </div>
            <button type="button"
                    id="modal-close-btn"
                    onclick="closeZoneGalleryModal()"
                    aria-label="Tutup galeri"
                    class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-white">
                <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
            </button>
        </div>

        <div class="p-4 sm:p-5 space-y-4">
            <div class="relative aspect-[16/10] w-full rounded-xl overflow-hidden bg-[#0E2B17] border border-gray-200">
                <img id="modal-main-photo" src="" alt="Pemandangan area camping" width="1200" height="800" class="w-full h-full object-cover">

                <button type="button"
                        onclick="stepZonePhoto(-1)"
                        aria-label="Foto sebelumnya"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#091B10]/85 hover:bg-[#091B10] text-white flex items-center justify-center transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-white">
                    <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                </button>
                <button type="button"
                        onclick="stepZonePhoto(1)"
                        aria-label="Foto berikutnya"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#091B10]/85 hover:bg-[#091B10] text-white flex items-center justify-center transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-white">
                    <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                </button>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <p id="modal-photo-caption" class="text-xs sm:text-sm font-medium text-gray-700"></p>
                <span id="modal-photo-counter" class="text-xs font-bold text-[#144525] shrink-0"></span>
            </div>

            <div id="modal-thumbnails" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button"
                        onclick="closeZoneGalleryModal()"
                        class="min-h-[44px] px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-50 transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#144525]">
                    Tutup
                </button>
                <a href="{{ route('guest.booking') }}"
                   class="inline-flex items-center min-h-[44px] px-4 py-2 rounded-xl bg-[#144525] hover:bg-[#0D331A] text-white text-xs font-bold transition focus:outline-none focus:ring-2 focus:ring-[#144525] focus:ring-offset-2">
                    Pilih Area Ini di Booking
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ZONE_GALLERIES = @json($zones);
    let currentModalZone = null;
    let currentPhotoIdx = 0;
    let lastFocusedZoneTrigger = null;

    function openZoneGalleryModal(zoneCode, triggerEl) {
        const zone = ZONE_GALLERIES.find(z => z.code === zoneCode);
        if (!zone || !zone.photos || zone.photos.length === 0) return;

        lastFocusedZoneTrigger = triggerEl || document.activeElement;
        currentModalZone = zone;
        currentPhotoIdx = 0;

        document.getElementById('modal-zone-title').textContent = zone.name;
        document.getElementById('modal-zone-subtitle').textContent = zone.subtitle || '';
        renderModalPhoto();

        const modal = document.getElementById('zone-gallery-modal');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        const closeBtn = document.getElementById('modal-close-btn');
        if (closeBtn) closeBtn.focus();
    }

    function closeZoneGalleryModal() {
        const modal = document.getElementById('zone-gallery-modal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        currentModalZone = null;

        if (lastFocusedZoneTrigger && typeof lastFocusedZoneTrigger.focus === 'function') {
            lastFocusedZoneTrigger.focus();
            lastFocusedZoneTrigger = null;
        }
    }

    function stepZonePhoto(delta) {
        if (!currentModalZone || !currentModalZone.photos.length) return;
        const len = currentModalZone.photos.length;
        currentPhotoIdx = (currentPhotoIdx + delta + len) % len;
        renderModalPhoto();
    }

    function selectModalPhoto(index) {
        if (!currentModalZone || !currentModalZone.photos[index]) return;
        currentPhotoIdx = index;
        renderModalPhoto();
    }

    function renderModalPhoto() {
        if (!currentModalZone) return;
        const photos = currentModalZone.photos;
        const active = photos[currentPhotoIdx];

        const mainImg = document.getElementById('modal-main-photo');
        mainImg.src = active.url;
        mainImg.alt = `${currentModalZone.name} - ${active.caption}`;

        document.getElementById('modal-photo-caption').textContent = active.caption;
        document.getElementById('modal-photo-counter').textContent = `Foto ${currentPhotoIdx + 1} dari ${photos.length}`;

        const thumbsEl = document.getElementById('modal-thumbnails');
        thumbsEl.innerHTML = photos.map((photo, idx) => `
            <button type="button"
                    onclick="selectModalPhoto(${idx})"
                    aria-label="Tampilkan foto ${idx + 1}"
                    class="relative aspect-[4/3] rounded-lg overflow-hidden border-2 transition cursor-pointer ${idx === currentPhotoIdx ? 'border-[#144525] ring-2 ring-[#144525]/25' : 'border-transparent opacity-70 hover:opacity-100'}">
                <img src="${photo.url}" alt="${photo.caption}" class="w-full h-full object-cover">
            </button>
        `).join('');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('zone-gallery-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeZoneGalleryModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (!currentModalZone) return;
            if (e.key === 'Escape') closeZoneGalleryModal();
            if (e.key === 'ArrowLeft') stepZonePhoto(-1);
            if (e.key === 'ArrowRight') stepZonePhoto(1);
        });

        const searchInput = document.getElementById('equipment-search');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.equipment-card');
        const emptyState = document.getElementById('empty-catalog-state');

        if (!searchInput || !emptyState) return;

        let activeCategory = 'all';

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
