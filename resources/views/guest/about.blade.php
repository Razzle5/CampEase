@extends('layouts.app')

@section('title', 'Tentang Kami - CampEase Indonesia')

@section('content')
<div class="bg-[#163A2B] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs font-bold uppercase tracking-widest text-[#D9C9A7]">Tentang Kami</span>
        <h1 class="text-3xl sm:text-5xl font-black font-serif mt-2">Escape the City, Embrace the Nature.</h1>
        <p class="text-xs sm:text-base text-emerald-100/80 mt-4 max-w-2xl mx-auto leading-relaxed">
            CampEase lahir dari kecintaan kami terhadap keindahan alam pegunungan Indonesia dan kerinduan masyarakat urban akan udara bersih, langit berbintang, dan kesegaran jiwa.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#234B36]">Filosofi Kami</span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 font-serif mt-2">Menghubungkan Manusia dengan Kemegahan Alam</h2>
            <div class="text-xs sm:text-sm text-gray-600 leading-relaxed space-y-4 mt-4">
                <p>
                    Kami percaya bahwa berlibur di alam terbuka tidak harus merepotkan. Dengan CampEase, Anda dapat merasakan esensi petualangan camping sejati dengan kenyamanan fasilitas modern: tenda safari yang kokoh, air hangat 24 jam, listrik stabil, serta sistem keamanan dan reservasi terpercaya.
                </p>
                <p>
                    Setiap lokasi kami dipilih dengan teliti di ketinggian perbukitan di atas 1.000 mdpl guna memastikan Anda mendapatkan udara pegunungan yang sejuk, pemandangan matahari terbit yang memukau, dan ketenangan yang sesungguhnya.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                    <span class="text-2xl font-black text-[#234B36] font-serif">100%</span>
                    <p class="text-xs font-bold text-gray-800 mt-1">Bebas Double Booking</p>
                    <p class="text-[10px] text-gray-500">Sistem pencegahan bentrok tanggal otomatis.</p>
                </div>
                <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                    <span class="text-2xl font-black text-[#234B36] font-serif">24/7</span>
                    <p class="text-xs font-bold text-gray-800 mt-1">Petugas Lapangan Siaga</p>
                    <p class="text-[10px] text-gray-500">Pelayanan ramah untuk segala kebutuhan.</p>
                </div>
            </div>
        </div>

        <div class="rounded-3xl overflow-hidden shadow-xl">
            <img src="https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=1000&q=80" alt="Tentang CampEase" class="w-full h-full object-cover">
        </div>
    </div>

    <!-- Lokasi Jaringan CampEase -->
    <div class="mt-24">
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#234B36]">Kawasan Wisata</span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 font-serif mt-2">Jaringan Perkemahan CampEase</h2>
            <p class="text-xs text-gray-500 mt-1">Tersebar di destinasi dataran tinggi terfavorit Indonesia</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($locations as $loc)
                <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-xs hover:shadow-md transition">
                    <div class="h-44 overflow-hidden">
                        <img src="{{ $loc->main_image }}" alt="{{ $loc->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5">
                        <h3 class="text-sm font-bold text-gray-900">{{ $loc->name }}</h3>
                        <p class="text-[11px] text-gray-500 mt-1 line-clamp-2">{{ $loc->address }}</p>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                            <span class="text-[#234B36] font-semibold">{{ $loc->accommodations_count }} Akomodasi</span>
                            <a href="{{ route('guest.explore', ['location' => $loc->slug]) }}" class="font-bold text-[#234B36] hover:underline">
                                Jelajahi &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
