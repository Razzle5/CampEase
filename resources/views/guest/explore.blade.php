@extends('layouts.app')

@section('title', 'Katalog Tempat Camping & Glamping - CampEase')

@section('content')
<div class="bg-[#163A2B] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-[#D9C9A7]">Katalog Eksplorasi</span>
        <h1 class="text-3xl sm:text-4xl font-black font-serif mt-1">Temukan Tempat Camping Impianmu</h1>
        <p class="text-xs sm:text-sm text-emerald-100/80 mt-2 max-w-2xl">
            Pilih dari berbagai spot glamping mewah berstandar premium hingga area camping ground alami di ketinggian pegunungan.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- FILTER SIDEBAR -->
        <aside class="w-full lg:w-72 shrink-0">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-28">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-5">
                    <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-[#234B36]"></i>
                        <span>Filter Pencarian</span>
                    </h2>
                    @if(request()->hasAny(['q', 'category', 'location', 'guests', 'min_price', 'max_price', 'facility']))
                        <a href="{{ route('guest.explore') }}" class="text-[11px] font-semibold text-rose-600 hover:underline">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <form action="{{ route('guest.explore') }}" method="GET" class="space-y-5">
                    <!-- Keyword -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Kata Kunci</label>
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi..."
                                   class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] focus:ring-1 focus:ring-[#234B36] outline-hidden">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tipe Akomodasi</label>
                        <div class="space-y-1.5">
                            <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer p-1 rounded-lg hover:bg-gray-50">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }}
                                       onchange="this.form.submit()" class="text-[#234B36] focus:ring-[#234B36]">
                                <span>Semua Tipe</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center justify-between text-xs text-gray-700 cursor-pointer p-1 rounded-lg hover:bg-gray-50">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'checked' : '' }}
                                               onchange="this.form.submit()" class="text-[#234B36] focus:ring-[#234B36]">
                                        <span>{{ $cat->name }}</span>
                                    </div>
                                    <span class="text-[10px] text-gray-400">({{ $cat->accommodations()->count() }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Kawasan Lokasi</label>
                        <select name="location" onchange="this.form.submit()"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] focus:ring-1 focus:ring-[#234B36] outline-hidden bg-gray-50/50">
                            <option value="">Semua Wilayah</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->slug }}" {{ request('location') === $loc->slug ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kapasitas Tamu -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Kapasitas Minimum</label>
                        <select name="guests" onchange="this.form.submit()"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] focus:ring-1 focus:ring-[#234B36] outline-hidden bg-gray-50/50">
                            <option value="">Berapa Saja</option>
                            <option value="2" {{ request('guests') == '2' ? 'selected' : '' }}>Minimal 2 Orang</option>
                            <option value="4" {{ request('guests') == '4' ? 'selected' : '' }}>Minimal 4 Orang</option>
                            <option value="6" {{ request('guests') == '6' ? 'selected' : '' }}>Minimal 6 Orang</option>
                            <option value="8" {{ request('guests') == '8' ? 'selected' : '' }}>Minimal 8 Orang</option>
                        </select>
                    </div>

                    <!-- Rentang Harga -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                                   class="w-full py-2 px-2.5 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Maks"
                                   class="w-full py-2 px-2.5 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden">
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Fasilitas Utama</label>
                        <select name="facility" onchange="this.form.submit()"
                                class="w-full py-2 px-3 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] focus:ring-1 focus:ring-[#234B36] outline-hidden bg-gray-50/50">
                            <option value="">Semua Fasilitas</option>
                            @foreach($facilities as $fac)
                                <option value="{{ $fac->id }}" {{ request('facility') == $fac->id ? 'selected' : '' }}>
                                    {{ $fac->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-filter text-xs"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- CATALOG LIST -->
        <main class="flex-1">
            <!-- Top Controls Bar -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-gray-600">
                        Menampilkan <span class="font-bold text-gray-900">{{ $accommodations->total() }}</span> tempat glamping & camping
                    </p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <span class="text-xs text-gray-500 whitespace-nowrap">Urutkan:</span>
                    <form action="{{ route('guest.explore') }}" method="GET" class="w-full sm:w-auto">
                        @foreach(request()->except('sort') as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $subv)
                                    <input type="hidden" name="{{ $k }}[]" value="{{ $subv }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="py-1.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 bg-gray-50 outline-hidden">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi</option>
                            <option value="capacity" {{ request('sort') == 'capacity' ? 'selected' : '' }}>Kapasitas: Terbesar</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Accommodations Grid -->
            @if($accommodations->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($accommodations as $acc)
                        <div class="group bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col">
                            <!-- Card Image -->
                            <div class="relative h-56 overflow-hidden bg-gray-100">
                                <img src="{{ $acc->main_image }}" 
                                     alt="{{ $acc->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                
                                <div class="absolute top-3.5 left-3.5 flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#163A2B]/85 backdrop-blur-xs text-[#D9C9A7] text-[10px] font-bold tracking-wider uppercase">
                                        {{ $acc->category->name }}
                                    </span>
                                </div>

                                <button type="button" onclick="this.querySelector('i').classList.toggle('text-rose-500'); this.querySelector('i').classList.toggle('fa-solid'); this.querySelector('i').classList.toggle('fa-regular')" 
                                        class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs flex items-center justify-center text-gray-500 hover:text-rose-500 shadow-sm transition">
                                    <i class="fa-regular fa-heart text-xs"></i>
                                </button>

                                <div class="absolute bottom-3 left-3 right-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-xs text-white text-[10px] font-medium">
                                        <i class="fa-solid fa-location-dot text-[#D9C9A7]"></i>
                                        <span class="truncate">{{ $acc->location->name }}</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center gap-1 text-xs">
                                            <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                                            <span class="font-bold text-gray-800">{{ $acc->average_rating }}</span>
                                            <span class="text-gray-400 text-[10px]">({{ $acc->reviews_count }} ulasan)</span>
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $acc->stock > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                            {{ $acc->stock > 0 ? 'Sedia ' . $acc->stock . ' Unit' : 'Penuh' }}
                                        </span>
                                    </div>

                                    <h3 class="text-base font-bold text-gray-900 group-hover:text-[#234B36] transition leading-snug">
                                        <a href="{{ route('guest.accommodation.show', $acc->slug) }}">
                                            {{ $acc->name }}
                                        </a>
                                    </h3>

                                    <p class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $acc->description }}
                                    </p>

                                    <!-- Capacity & Specs -->
                                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-3 text-[11px] text-gray-600">
                                        <span class="flex items-center gap-1">
                                            <i class="fa-solid fa-user-group text-gray-400 text-[10px]"></i>
                                            <span>Maks. {{ $acc->capacity }} Orang</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Bottom: Price and Buttons -->
                                <div class="mt-5 pt-3 border-t border-gray-100">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="block text-[9px] uppercase tracking-wider text-gray-400 font-semibold">Harga Sewa</span>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-base font-black text-[#234B36]">Rp {{ number_format($acc->price_per_night, 0, ',', '.') }}</span>
                                                <span class="text-[10px] text-gray-400">/ malam</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('guest.accommodation.show', $acc->slug) }}" 
                                           class="py-2 px-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold text-center transition">
                                            Detail
                                        </a>
                                        <a href="{{ route('booking.create', $acc->slug) }}" 
                                           class="py-2 px-3 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold text-center transition shadow-xs flex items-center justify-center gap-1">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                            <span>Booking</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $accommodations->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-xs">
                    <div class="w-16 h-16 rounded-2xl bg-gray-50 text-gray-400 flex items-center justify-center text-3xl mx-auto mb-4">
                        <i class="fa-solid fa-campground"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Tidak Ditemukan Akomodasi</h3>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto mb-6">
                        Maaf, tidak ada unit atau spot camping yang sesuai dengan kombinasi filter yang Anda pilih. Silakan sesuaikan kriteria pencarian Anda.
                    </p>
                    <a href="{{ route('guest.explore') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
