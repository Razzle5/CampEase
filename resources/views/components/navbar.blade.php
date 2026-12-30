<header class="sticky top-0 z-40 text-white shadow-md transition-all duration-200" style="background: linear-gradient(90deg, #091B10 0%, #11321E 50%, #1A462B 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand Logo -->
            <a href="{{ route('guest.home') }}" class="flex items-center gap-2 group shrink-0">
                <svg class="w-6 h-6 text-white group-hover:scale-105 transition duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 20h18L12 4 3 20z" />
                    <path d="M12 4v16" />
                </svg>
                <span class="text-xl font-extrabold tracking-tight text-white">Camp<span class="text-[#4ADE80]">Ease</span></span>
            </a>

            <!-- Desktop Navigation Menu (Centered) -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ route('guest.home') }}" class="py-1 text-sm font-semibold transition {{ request()->routeIs('guest.home') ? 'text-white border-b-2 border-white' : 'text-gray-300 hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('guest.booking') }}" class="py-1 text-sm font-medium transition {{ request()->routeIs('guest.explore') || request()->routeIs('guest.booking') ? 'text-white border-b-2 border-white' : 'text-gray-300 hover:text-white' }}">
                    Booking
                </a>
                <a href="{{ route('guest.about') }}" class="py-1 text-sm font-medium transition {{ request()->routeIs('guest.about') ? 'text-white border-b-2 border-white' : 'text-gray-300 hover:text-white' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('guest.info') }}#kontak-cs" class="py-1 text-sm font-medium transition {{ request()->routeIs('guest.info') ? 'text-white border-b-2 border-white' : 'text-gray-300 hover:text-white' }}">
                    Info &amp; Kontak
                </a>
            </nav>

            <!-- User Auth Buttons / Dropdown -->
            <div class="hidden md:flex items-center space-x-3 shrink-0">
                @auth
                    <a href="{{ route('booking.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#86EFAC] bg-white/10 hover:bg-white/20 transition flex items-center gap-1.5">
                        <i class="fa-solid fa-receipt text-xs"></i>
                        <span>Booking Saya</span>
                        @php
                            $activeCount = Auth::user()->bookings()->whereIn('booking_status', ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi', 'Confirmed', 'Checked In'])->count();
                            if (\Illuminate\Support\Facades\Schema::hasTable('spot_bookings')) {
                                $activeCount += \App\Models\SpotBooking::where('user_id', Auth::id())
                                    ->whereIn('status', ['Pending', 'Confirmed', 'Checked In'])
                                    ->count();
                            }
                        @endphp
                        @if($activeCount > 0)
                            <span class="w-4 h-4 rounded-full bg-[#4ADE80] text-[#0A1F12] text-[10px] flex items-center justify-center font-bold">{{ $activeCount }}</span>
                        @endif
                    </a>

                    <div class="relative" id="user-dropdown-container">
                        <button type="button" id="user-menu-btn" class="flex items-center gap-2 p-1 pr-2.5 rounded-full border border-white/20 hover:border-white/40 transition bg-white/10">
                            <div class="w-7 h-7 rounded-full bg-[#4ADE80] text-[#0A1F12] flex items-center justify-center text-xs font-bold uppercase">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>
                            <span class="text-xs font-semibold text-white max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-300"></i>
                        </button>

                        <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 text-gray-800">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-500">Masuk sebagai:</p>
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold uppercase {{ Auth::user()->role === 'admin' ? 'bg-purple-100 text-purple-800' : (Auth::user()->role === 'staff' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ Auth::user()->role }}
                                </span>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-purple-700 hover:bg-purple-50 transition">
                                    <i class="fa-solid fa-gauge-high w-4 text-center"></i> Dashboard Admin
                                </a>
                            @endif

                            @if(Auth::user()->isStaff() || Auth::user()->isAdmin())
                                <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-blue-700 hover:bg-blue-50 transition">
                                    <i class="fa-solid fa-clipboard-user w-4 text-center"></i> Dashboard Petugas
                                </a>
                            @endif

                            <a href="{{ route('booking.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-[#EBF3EE] hover:text-[#234B36] transition">
                                <i class="fa-solid fa-calendar-check w-4 text-center"></i> Riwayat Booking
                            </a>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-[#EBF3EE] hover:text-[#234B36] transition">
                                <i class="fa-solid fa-user-gear w-4 text-center"></i> Profil Saya
                            </a>

                            <div class="border-t border-gray-100 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-gray-200 hover:text-white hover:bg-white/10 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-[#0A1F12] bg-[#4ADE80] hover:bg-[#22C55E] transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center md:hidden">
                <button type="button" id="mobile-menu-toggle" class="p-2 rounded-lg text-gray-200 hover:text-white hover:bg-white/10 transition">
                    <i class="fa-solid fa-bars text-xl" id="menu-icon"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-[#0D2616] px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
        <a href="{{ route('guest.home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white bg-white/10">
            Beranda
        </a>
        <a href="{{ route('guest.booking') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-200 hover:bg-white/10 hover:text-white">
            Booking
        </a>
        <a href="{{ route('guest.about') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-200 hover:bg-white/10 hover:text-white">
            Tentang Kami
        </a>
        <a href="{{ route('guest.home') }}#kontak" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-200 hover:bg-white/10 hover:text-white">
            Kontak
        </a>

        <div class="border-t border-white/10 pt-3 mt-2">
            @auth
                <div class="px-3 py-2 bg-white/5 rounded-lg mb-2">
                    <p class="text-[11px] text-gray-400">Masuk sebagai:</p>
                    <p class="text-sm font-bold text-white">{{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-semibold text-purple-300 hover:bg-white/10 rounded-lg">
                        Dashboard Admin
                    </a>
                @endif
                @if(Auth::user()->isStaff() || Auth::user()->isAdmin())
                    <a href="{{ route('staff.dashboard') }}" class="block px-3 py-2 text-sm font-semibold text-blue-300 hover:bg-white/10 rounded-lg">
                        Dashboard Petugas
                    </a>
                @endif
                <a href="{{ route('booking.index') }}" class="block px-3 py-2 text-sm font-medium text-gray-200 hover:bg-white/10 rounded-lg">
                    Booking Saya
                </a>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm font-medium text-gray-200 hover:bg-white/10 rounded-lg">
                    Profil Saya
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-400 hover:bg-white/10 rounded-lg">
                        Logout
                    </button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="text-center py-2 rounded-lg text-sm font-semibold text-white bg-white/10 hover:bg-white/20">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="text-center py-2 rounded-lg text-sm font-semibold text-[#0A1F12] bg-[#4ADE80] hover:bg-[#22C55E]">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userBtn = document.getElementById('user-menu-btn');
        const userMenu = document.getElementById('user-dropdown-menu');

        if (userBtn && userMenu) {
            userBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                userMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function (e) {
                if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
                    userMenu.classList.add('hidden');
                }
            });
        }

        const mobileBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
                if (mobileMenu.classList.contains('hidden')) {
                    menuIcon.classList.remove('fa-xmark');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-xmark');
                }
            });
        }
    });
</script>
