<footer id="kontak" class="text-white py-12" style="background: linear-gradient(90deg, #091B10 0%, #11321E 50%, #1A462B 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- Brand Logo -->
            <div>
                <a href="{{ route('guest.home') }}" class="inline-flex items-center gap-2.5 group">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 20h18L12 4 3 20z" />
                        <path d="M12 4v16" />
                    </svg>
                    <span class="text-xl font-extrabold tracking-tight text-white">Camp<span class="text-[#FACC15]">Ease</span></span>
                </a>
                <p class="text-xs text-emerald-200/70 mt-2 max-w-sm">
                    Perlengkapan camping berkualitas & reservasi area perkemahan terbaik untuk petualangan alammu.
                </p>
            </div>

            <!-- Contact Info -->
            <div class="flex flex-wrap items-center gap-6 text-xs text-emerald-100/80">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-[#4ADE80]"></i>
                    Basecamp CampEase, Lembang & Batu
                </span>
                <span class="flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-[#4ADE80]"></i>
                    +62 812-3456-7890
                </span>
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-[#4ADE80]"></i>
                    support@campease.id
                </span>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-[11px] text-emerald-200/60 gap-2">
            <p>&copy; {{ date('Y') }} CampEase Indonesia. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('guest.home') }}" class="hover:text-white transition">Beranda</a>
                <a href="{{ route('guest.booking') }}" class="hover:text-white transition">Booking</a>
                <a href="{{ route('guest.about') }}" class="hover:text-white transition">Tentang Kami</a>
            </div>
        </div>
    </div>
</footer>
