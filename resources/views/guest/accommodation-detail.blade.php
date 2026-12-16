@extends('layouts.app')

@section('title', $accommodation->name . ' - CampEase')

@section('content')
<!-- BREADCRUMB -->
<div class="bg-white border-b border-gray-100 py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500 overflow-x-auto whitespace-nowrap">
            <a href="{{ route('guest.home') }}" class="hover:text-[#234B36]">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-gray-300"></i>
            <a href="{{ route('guest.explore') }}" class="hover:text-[#234B36]">Katalog</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-gray-300"></i>
            <a href="{{ route('guest.explore', ['category' => $accommodation->category->slug]) }}" class="hover:text-[#234B36]">
                {{ $accommodation->category->name }}
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-gray-300"></i>
            <span class="font-bold text-gray-800 truncate">{{ $accommodation->name }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Title & Location Info -->
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 gap-4 border-b border-gray-100">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full bg-[#EBF3EE] text-[#234B36] text-xs font-bold uppercase tracking-wider">
                    {{ $accommodation->category->name }}
                </span>
                <span class="flex items-center gap-1 text-xs font-bold text-gray-800">
                    <i class="fa-solid fa-star text-amber-400"></i>
                    <span>{{ $accommodation->average_rating }}</span>
                    <span class="text-gray-400 font-normal">({{ $accommodation->reviews_count }} ulasan)</span>
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 tracking-tight font-serif">
                {{ $accommodation->name }}
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1 flex items-center gap-1.5">
                <i class="fa-solid fa-location-dot text-[#234B36]"></i>
                <span>{{ $accommodation->location->name }} &mdash; {{ $accommodation->location->address }}</span>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan halaman berhasil disalin!')" 
                    class="px-4 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold flex items-center gap-2 transition">
                <i class="fa-solid fa-share-nodes text-xs"></i>
                <span>Bagikan</span>
            </button>
        </div>
    </div>

    <!-- PHOTO GALLERY -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Main Large Photo -->
        <div class="lg:col-span-2 h-[340px] sm:h-[440px] rounded-3xl overflow-hidden bg-gray-100 shadow-sm relative">
            <img id="main-gallery-view" src="{{ $accommodation->main_image }}" 
                 alt="{{ $accommodation->name }}" 
                 class="w-full h-full object-cover transition duration-300">
            <span class="absolute bottom-4 left-4 px-3 py-1.5 rounded-xl bg-black/60 backdrop-blur-xs text-white text-xs font-medium">
                <i class="fa-solid fa-camera mr-1 text-[#D9C9A7]"></i> Foto Utama
            </span>
        </div>

        <!-- Thumbnails Column -->
        <div class="grid grid-cols-2 lg:grid-cols-1 gap-4 h-full">
            @forelse($accommodation->images as $img)
                <div class="h-[160px] sm:h-[212px] rounded-3xl overflow-hidden bg-gray-100 cursor-pointer border-2 border-transparent hover:border-[#234B36] transition shadow-2xs"
                     onclick="document.getElementById('main-gallery-view').src = '{{ $img->image_path }}'">
                    <img src="{{ $img->image_path }}" alt="Gallery Item" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
            @empty
                <div class="h-[212px] rounded-3xl overflow-hidden bg-gray-100 shadow-2xs">
                    <img src="{{ $accommodation->main_image }}" alt="Gallery Item" class="w-full h-full object-cover">
                </div>
            @endforelse
        </div>
    </div>

    <!-- MAIN CONTENT & STICKY BOOKING WIDGET -->
    <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Left 2 Cols: Details, Facilities, Rules, Reviews -->
        <div class="lg:col-span-2 space-y-10">
            <!-- Key Highlight Badges -->
            <div class="grid grid-cols-3 gap-4 p-5 bg-white rounded-3xl border border-gray-100 shadow-xs text-center">
                <div class="border-r border-gray-100">
                    <span class="block text-gray-400 text-[11px] uppercase font-bold tracking-wider">Kapasitas</span>
                    <span class="text-sm sm:text-base font-black text-gray-900 mt-0.5 block">Hingga {{ $accommodation->capacity }} Tamu</span>
                </div>
                <div class="border-r border-gray-100">
                    <span class="block text-gray-400 text-[11px] uppercase font-bold tracking-wider">Ketersediaan</span>
                    <span class="text-sm sm:text-base font-black text-emerald-700 mt-0.5 block">{{ $accommodation->stock }} Unit Sedia</span>
                </div>
                <div>
                    <span class="block text-gray-400 text-[11px] uppercase font-bold tracking-wider">Check-in / Out</span>
                    <span class="text-sm sm:text-base font-black text-gray-900 mt-0.5 block">{{ $accommodation->check_in_time }} / {{ $accommodation->check_out_time }}</span>
                </div>
            </div>

            <!-- Description -->
            <div>
                <h2 class="text-xl font-bold text-gray-900 font-serif mb-3">Tentang Akomodasi Ini</h2>
                <div class="text-xs sm:text-sm text-gray-600 leading-relaxed space-y-3">
                    <p>{{ $accommodation->description }}</p>
                    <p class="text-gray-500 italic">
                        Lokasi: {{ $accommodation->location->description }}
                    </p>
                </div>
            </div>

            <!-- Included Facilities -->
            <div>
                <h2 class="text-xl font-bold text-gray-900 font-serif mb-4">Fasilitas yang Termasuk</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($accommodation->facilities as $facility)
                        <div class="p-3.5 bg-white rounded-2xl border border-gray-100 shadow-2xs flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#EBF3EE] text-[#234B36] flex items-center justify-center shrink-0">
                                <i class="{{ $facility->icon ?? 'fa-solid fa-check' }} text-sm"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-800">{{ $facility->name }}</h4>
                                <p class="text-[10px] text-gray-400">{{ $facility->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Rules & Policies -->
            <div class="bg-gray-50 p-6 rounded-3xl border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 mb-3">
                    <i class="fa-solid fa-shield-halved text-[#234B36]"></i>
                    <span>Peraturan & Ketentuan Menginap</span>
                </h3>
                <p class="text-xs text-gray-600 leading-relaxed mb-4">
                    {{ $accommodation->rules ?? 'Harap menjaga kebersihan dan ketertiban. Jam hening berlaku pukul 22.00 WIB untuk menghormati sesama penikmat alam bebas.' }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-700">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i>
                        <span>Check-in mulai: <strong>{{ $accommodation->check_in_time }} WIB</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i>
                        <span>Check-out maksimal: <strong>{{ $accommodation->check_out_time }} WIB</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i>
                        <span>Kapasitas maksimum: <strong>{{ $accommodation->capacity }} Orang</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i>
                        <span>Pembatalan gratis hingga 24 jam sebelum kedatangan</span>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 font-serif">Ulasan Tamu</h2>
                        <p class="text-xs text-gray-500">Berdasarkan {{ $accommodation->reviews_count }} pengalaman menginap terverifikasi</p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200">
                        <i class="fa-solid fa-star text-amber-500 text-sm"></i>
                        <span class="text-sm font-black text-amber-900">{{ $accommodation->average_rating }}</span>
                        <span class="text-xs text-amber-700">/ 5.0</span>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($accommodation->reviews as $review)
                        <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-xs">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#234B36] text-[#D9C9A7] flex items-center justify-center font-bold text-xs uppercase">
                                        {{ substr($review->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-gray-900">{{ $review->user->name }}</h4>
                                        <span class="text-[10px] text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center text-amber-400 text-xs">
                                    @for($i = 0; $i < $review->rating; $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="p-6 bg-gray-50 rounded-2xl text-center text-xs text-gray-500">
                            Belum ada ulasan untuk unit ini. Jadilah yang pertama memberikan ulasan setelah menginap!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Col: STICKY BOOKING CALCULATOR WIDGET -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-xl sticky top-28">
                <!-- Price Header -->
                <div class="pb-4 border-b border-gray-100">
                    <span class="block text-[10px] text-gray-400 uppercase font-semibold">Harga Sewa Per Malam</span>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-2xl font-black text-[#234B36]">Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}</span>
                        <span class="text-xs text-gray-400">/ malam</span>
                    </div>
                    <p class="text-[11px] text-emerald-700 mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-shield-check text-xs"></i>
                        <span>Harga final transparan &bull; Tanpa biaya tersembunyi</span>
                    </p>
                </div>

                <!-- Instant Booking Form -->
                <form action="{{ route('booking.create', $accommodation->slug) }}" method="GET" class="mt-5 space-y-4" id="booking-calc-form">
                    <!-- Dates Selection -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-gray-700 mb-1">Check-in</label>
                            <input type="date" name="check_in" id="calc-check-in" 
                                   value="{{ request('check_in', date('Y-m-d', strtotime('+1 day'))) }}" 
                                   min="{{ date('Y-m-d') }}"
                                   required
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-gray-700 mb-1">Check-out</label>
                            <input type="date" name="check_out" id="calc-check-out" 
                                   value="{{ request('check_out', date('Y-m-d', strtotime('+2 days'))) }}" 
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   required
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                        </div>
                    </div>

                    <!-- Guests Selection -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-gray-700 mb-1">Jumlah Pengunjung</label>
                        <select name="guests" id="calc-guests" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                            @for($i = 1; $i <= $accommodation->capacity; $i++)
                                <option value="{{ $i }}" {{ request('guests', 2) == $i ? 'selected' : '' }}>
                                    {{ $i }} Orang (Maksimal {{ $accommodation->capacity }})
                                </option>
                            @endfor
                        </select>
                    </div>

                    <!-- Realtime Price Breakdown Box -->
                    <div class="bg-[#F5F2E9] p-4 rounded-2xl border border-[#D9C9A7]/50 space-y-2 text-xs">
                        <div class="flex justify-between text-gray-600">
                            <span>Durasi Menginap:</span>
                            <span class="font-bold text-gray-900" id="calc-nights-display">1 Malam</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tarif / Malam:</span>
                            <span>Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-2 border-t border-[#D9C9A7]/60 flex justify-between items-baseline">
                            <span class="font-bold text-gray-900">Total Estimasi:</span>
                            <span class="text-base font-black text-[#163A2B]" id="calc-total-display">
                                Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    @if($accommodation->stock > 0)
                        <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-white bg-[#234B36] hover:bg-[#163A2B] shadow-md shadow-emerald-950/20 hover:shadow-lg transition duration-200 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-calendar-check text-xs"></i>
                            <span>Lanjutkan Reservasi</span>
                        </button>
                    @else
                        <button type="button" disabled class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase text-gray-400 bg-gray-200 cursor-not-allowed">
                            Unit Sedang Penuh
                        </button>
                    @endif
                </form>

                <div class="mt-4 text-center">
                    <span class="text-[10px] text-gray-400 flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-lock text-[10px]"></i>
                        <span>Proses aman &bull; Konfirmasi instan via dashboard</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- SIMILAR RECOMMENDATIONS -->
    @if($similarAccommodations->count() > 0)
        <div class="mt-24 pt-10 border-t border-gray-100">
            <h2 class="text-2xl font-black text-gray-900 font-serif mb-6">Akomodasi Serupa yang Mungkin Anda Sukai</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($similarAccommodations as $sim)
                    <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-2xs hover:shadow-md transition">
                        <div class="h-44 overflow-hidden relative">
                            <img src="{{ $sim->main_image }}" alt="{{ $sim->name }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-black/60 text-white text-[10px] font-bold">
                                {{ $sim->category->name }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-gray-900 truncate">
                                <a href="{{ route('guest.accommodation.show', $sim->slug) }}" class="hover:text-[#234B36]">
                                    {{ $sim->name }}
                                </a>
                            </h3>
                            <p class="text-[11px] text-gray-400 mt-1">{{ $sim->location->name }}</p>
                            <div class="mt-3 flex items-center justify-between pt-3 border-t border-gray-100">
                                <span class="text-xs font-bold text-[#234B36]">Rp {{ number_format($sim->price_per_night, 0, ',', '.') }}</span>
                                <a href="{{ route('guest.accommodation.show', $sim->slug) }}" class="text-[11px] font-bold text-[#234B36] hover:underline">
                                    Lihat &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Realtime Pricing JavaScript Calculator -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pricePerNight = {{ $accommodation->price_per_night }};
        const checkInInput = document.getElementById('calc-check-in');
        const checkOutInput = document.getElementById('calc-check-out');
        const nightsDisplay = document.getElementById('calc-nights-display');
        const totalDisplay = document.getElementById('calc-total-display');

        function updatePrice() {
            if (!checkInInput.value || !checkOutInput.value) return;

            const checkInDate = new Date(checkInInput.value);
            const checkOutDate = new Date(checkOutInput.value);

            if (checkOutDate <= checkInDate) {
                // Auto adjust checkout to next day
                const nextDay = new Date(checkInDate);
                nextDay.setDate(nextDay.getDate() + 1);
                checkOutInput.value = nextDay.toISOString().split('T')[0];
            }

            const diffTime = Math.abs(new Date(checkOutInput.value) - new Date(checkInInput.value));
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;

            nightsDisplay.textContent = diffDays + ' Malam';
            const total = diffDays * pricePerNight;
            totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        checkInInput.addEventListener('change', updatePrice);
        checkOutInput.addEventListener('change', updatePrice);
        updatePrice();
    });
</script>
@endsection
