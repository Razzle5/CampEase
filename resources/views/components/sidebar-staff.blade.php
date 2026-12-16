<aside id="sidebar-staff" class="w-64 bg-[#163A2B] text-white flex flex-col shrink-0 border-r border-emerald-950/40 transition-all duration-300 min-h-screen">
    <!-- Brand Header -->
    <div class="h-20 flex items-center px-6 border-b border-emerald-900/40 justify-between">
        <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#2E6347] to-[#234B36] flex items-center justify-center text-[#D9C9A7] shadow-md border border-emerald-700/40">
                <i class="fa-solid fa-clipboard-user text-lg"></i>
            </div>
            <div>
                <span class="text-xl font-black tracking-tight text-white font-serif">Camp<span class="text-[#D9C9A7]">Staff</span></span>
                <span class="block text-[9px] uppercase tracking-widest text-emerald-400 font-semibold">Operasional Lapangan</span>
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
        <div>
            <span class="text-[10px] uppercase tracking-wider text-emerald-400 font-bold px-3">Dashboard Utama</span>
            <div class="mt-2 space-y-1">
                <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.dashboard') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <i class="fa-solid fa-gauge-high w-5 text-center text-sm"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <div>
            <span class="text-[10px] uppercase tracking-wider text-emerald-400 font-bold px-3">Manajemen Booking</span>
            <div class="mt-2 space-y-1">
                <a href="{{ route('staff.bookings.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.bookings.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar-check w-5 text-center text-sm"></i>
                        <span>Data Reservasi</span>
                    </div>
                </a>
                <a href="{{ route('staff.payments.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.payments.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-money-check-dollar w-5 text-center text-sm"></i>
                        <span>Verifikasi Pembayaran</span>
                    </div>
                </a>
                <a href="{{ route('staff.extensions.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.extensions.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar-plus w-5 text-center text-sm"></i>
                        <span>Permintaan Perpanjangan</span>
                    </div>
                </a>
            </div>
        </div>

        <div>
            <span class="text-[10px] uppercase tracking-wider text-emerald-400 font-bold px-3">Layanan Pengunjung</span>
            <div class="mt-2 space-y-1">
                <a href="{{ route('staff.checkin.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.checkin.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <i class="fa-solid fa-door-open w-5 text-center text-sm text-emerald-400"></i>
                    <span>Check-in Pengunjung</span>
                </a>
                <a href="{{ route('staff.checkout.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.checkout.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <i class="fa-solid fa-door-closed w-5 text-center text-sm text-amber-400"></i>
                    <span>Check-out Pengunjung</span>
                </a>
                <a href="{{ route('staff.customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('staff.customers.*') ? 'bg-[#234B36] text-[#D9C9A7] shadow-inner' : 'text-emerald-100/70 hover:bg-emerald-900/50 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center text-sm"></i>
                    <span>Data Tamu & Kontak</span>
                </a>
            </div>
        </div>
    </div>

    <!-- User / Logout Footer -->
    <div class="p-4 border-t border-emerald-900/40 bg-emerald-950/30">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#234B36] flex items-center justify-center font-bold text-xs text-[#D9C9A7] border border-emerald-600/50">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-emerald-400 font-medium">Petugas Lapangan</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="p-2 text-emerald-300 hover:text-rose-400 hover:bg-emerald-900/50 rounded-lg transition">
                    <i class="fa-solid fa-right-from-bracket text-sm"></i>
                </button>
            </form>
        </div>
        <a href="{{ route('guest.home') }}" target="_blank" class="mt-3 block text-center py-1.5 px-3 rounded-lg bg-emerald-900/60 hover:bg-[#234B36] text-[11px] text-[#D9C9A7] font-semibold transition">
            <i class="fa-solid fa-arrow-up-right-from-square mr-1 text-[10px]"></i> Lihat Website
        </a>
    </div>
</aside>
