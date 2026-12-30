@php
    $pendingBadge = $adminPendingOrdersCount ?? 0;
@endphp

<!-- Mobile Backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/50 hidden lg:hidden" aria-hidden="true"></div>

<aside id="sidebar-admin"
    class="fixed inset-y-0 left-0 z-50 w-[280px] h-screen bg-[#0b3b2a] text-white flex flex-col shrink-0 transition-transform duration-200 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:self-start overflow-hidden print:hidden"
    aria-label="Navigasi Admin">

    <!-- Forest Silhouette Decoration (bottom) -->
    <img src="{{ asset('images/admin/sidebar-forest.svg') }}"
        alt=""
        width="320"
        height="300"
        aria-hidden="true"
        class="pointer-events-none select-none absolute bottom-0 left-0 w-full h-auto opacity-85">

    <!-- Brand Header -->
    <div class="relative z-10 h-[96px] flex items-center justify-between px-6 border-b border-[#1b5240]">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 group">
            <div class="w-12 h-12 rounded-[14px] bg-[#14532d] border border-[#22c55e]/50 flex items-center justify-center shrink-0 shadow-sm">
                <img src="{{ asset('images/admin/logo-tent.svg') }}"
                    alt="Logo CampEase"
                    width="28"
                    height="28"
                    class="w-7 h-7 object-contain">
            </div>
            <div>
                <span class="block text-[24px] font-extrabold tracking-tight text-white leading-none">CampEase</span>
                <span class="block mt-1.5 text-[11px] font-bold tracking-[0.06em] text-[#4ade80] uppercase">Admin Dashboard</span>
            </div>
        </a>

        <button type="button" id="sidebar-close-btn"
            aria-label="Tutup menu navigasi"
            class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-emerald-100 hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-[#4ade80]">
            <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Primary Navigation (Figma 5 Screens) -->
    <nav class="relative z-10 flex-1 overflow-y-auto px-4 py-6 space-y-2" aria-label="Menu Utama Admin">
        <a href="{{ route('admin.dashboard') }}"
            class="min-h-[48px] flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[15px] transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold shadow-xs' : 'text-[#d3e8dc] font-semibold hover:bg-[#164a36] hover:text-white' }}">
            <i class="fa-solid fa-house w-5 text-center text-base" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.orders.index') }}"
            class="min-h-[48px] flex items-center justify-between gap-3 px-4 py-3 rounded-[14px] text-[15px] transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold shadow-xs' : 'text-[#d3e8dc] font-semibold hover:bg-[#164a36] hover:text-white' }}">
            <span class="flex items-center gap-3.5">
                <i class="fa-solid fa-clipboard-list w-5 text-center text-base" aria-hidden="true"></i>
                <span>Pesanan</span>
            </span>
            @if($pendingBadge > 0)
                <span class="min-w-[26px] h-[26px] px-1.5 rounded-full bg-[#e5334b] text-white text-xs font-bold inline-flex items-center justify-center"
                    aria-label="{{ $pendingBadge }} pesanan menunggu tindakan">
                    {{ $pendingBadge }}
                </span>
            @endif
        </a>

        <a href="{{ route('admin.plots.index') }}"
            class="min-h-[48px] flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[15px] transition {{ request()->routeIs('admin.plots.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold shadow-xs' : 'text-[#d3e8dc] font-semibold hover:bg-[#164a36] hover:text-white' }}">
            <i class="fa-solid fa-location-dot w-5 text-center text-base" aria-hidden="true"></i>
            <span>Booking</span>
        </a>

        <a href="{{ route('admin.warehouse.index') }}"
            class="min-h-[48px] flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[15px] transition {{ request()->routeIs('admin.warehouse.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold shadow-xs' : 'text-[#d3e8dc] font-semibold hover:bg-[#164a36] hover:text-white' }}">
            <i class="fa-solid fa-box w-5 text-center text-base" aria-hidden="true"></i>
            <span>Barang</span>
        </a>

        <a href="{{ route('admin.reports.index') }}"
            class="min-h-[48px] flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[15px] transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold shadow-xs' : 'text-[#d3e8dc] font-semibold hover:bg-[#164a36] hover:text-white' }}">
            <i class="fa-solid fa-chart-simple w-5 text-center text-base" aria-hidden="true"></i>
            <span>Laporan</span>
        </a>

        <div class="pt-4 mt-4 border-t border-[#1b5240]/80 space-y-1">
            <p class="px-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-[#6ee7b7]">Pengaturan & Audit</p>
            <a href="{{ route('admin.activity-logs.index') }}"
                class="min-h-[44px] flex items-center gap-3 px-4 py-2.5 rounded-[12px] text-[13px] transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold' : 'text-[#d3e8dc] font-medium hover:bg-[#164a36] hover:text-white' }}">
                <i class="fa-solid fa-clock-rotate-left w-5 text-center text-xs" aria-hidden="true"></i>
                <span>Log Aktivitas</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="min-h-[44px] flex items-center gap-3 px-4 py-2.5 rounded-[12px] text-[13px] transition {{ request()->routeIs('admin.users.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold' : 'text-[#d3e8dc] font-medium hover:bg-[#164a36] hover:text-white' }}">
                <i class="fa-solid fa-users w-5 text-center text-xs" aria-hidden="true"></i>
                <span>Akun Pelanggan</span>
            </a>
            <a href="{{ route('admin.staff.index') }}"
                class="min-h-[44px] flex items-center gap-3 px-4 py-2.5 rounded-[12px] text-[13px] transition {{ request()->routeIs('admin.staff.*') ? 'bg-[#1f5c43] border-l-4 border-[#4ade80] text-white font-bold' : 'text-[#d3e8dc] font-medium hover:bg-[#164a36] hover:text-white' }}">
                <i class="fa-solid fa-id-badge w-5 text-center text-xs" aria-hidden="true"></i>
                <span>Akun Petugas</span>
            </a>
            <a href="{{ route('guest.home') }}" target="_blank" rel="noopener noreferrer"
                class="min-h-[44px] flex items-center gap-3 px-4 py-2.5 rounded-[12px] text-[13px] text-[#d3e8dc] font-medium hover:bg-[#164a36] hover:text-white transition">
                <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center text-xs" aria-hidden="true"></i>
                <span>Halaman Pelanggan</span>
            </a>
        </div>
    </nav>

    <!-- Sidebar Footer: Logout -->
    <div class="relative z-10 px-4 py-4 border-t border-[#1b5240]/80 bg-[#082c20]/70">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full min-h-[48px] flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[15px] font-semibold text-[#fecdd3] hover:bg-rose-500/20 hover:text-white transition focus-visible:outline-2 focus-visible:outline-[#4ade80]">
                <i class="fa-solid fa-right-from-bracket w-5 text-center text-base" aria-hidden="true"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
