<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard - CampEase')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #f1f5f3;
            color: #0f172a;
        }
        a[href], button:not(:disabled), summary, select, label[for], input[type="checkbox"], input[type="radio"], [role="button"] {
            cursor: pointer;
        }
        button:disabled, input:disabled, select:disabled {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #059669;
            outline-offset: 2px;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #eef2f0;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5d0;
            border-radius: 4px;
        }
        @media print {
            body {
                background: #ffffff !important;
            }
            .print\:hidden {
                display: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex bg-[#f1f5f3] text-[#0f172a] antialiased">

    @include('components.sidebar-admin')

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Top Header -->
        <header class="min-h-[80px] bg-white border-b border-[#e3eae6] px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                    id="sidebar-toggle-btn"
                    aria-controls="sidebar-admin"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi admin"
                    class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl border border-[#e2e8f0] text-[#0f172a] hover:bg-[#f1f5f9] transition">
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>
                <div class="flex flex-wrap items-center gap-3 min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold text-[#0f172a] tracking-tight truncate">
                        @yield('page_title', 'Dashboard Ikhtisar Operasional')
                    </h1>
                    @yield('header_badge')
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 w-full sm:w-auto justify-end">
                @hasSection('header_search')
                    @yield('header_search')
                @else
                    <form action="{{ url()->current() }}" method="GET" class="relative flex-1 sm:w-[280px] md:w-[340px]">
                        <i class="fa-solid fa-magnifying-glass text-[#64748b] text-sm absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                        <label for="admin-global-search" class="sr-only">Cari pelanggan, kode, atau barang</label>
                        <input id="admin-global-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari pelanggan, kode, barang..."
                            class="w-full h-[44px] pl-10 pr-4 rounded-[12px] bg-[#f1f5f9] border border-[#e2e8f0] text-sm text-[#0f172a] placeholder:text-[#64748b] focus:bg-white focus:border-[#2d6a4f] transition">
                    </form>
                @endif

                @yield('header_actions')

                <div class="hidden sm:block h-[36px] w-px bg-[#e2e8f0]" aria-hidden="true"></div>

                <div class="hidden sm:flex items-center gap-3 shrink-0">
                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#334155] to-[#0f172a] text-white flex items-center justify-center font-bold text-sm uppercase shadow-xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-[14px] font-bold text-[#0f172a]">{{ Auth::user()->name ?? 'CampEase' }}</p>
                        <p class="text-[12px] font-semibold text-[#64748b]">Head Manager</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
            @include('components.alert')
            @yield('content')
        </main>
    </div>

    @stack('modals')

    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');
            const sidebar = document.getElementById('sidebar-admin');
            const backdrop = document.getElementById('sidebar-backdrop');

            function setSidebarOpen(isOpen) {
                if (!sidebar || !backdrop || !toggleBtn) return;
                sidebar.classList.toggle('-translate-x-full', !isOpen);
                backdrop.classList.toggle('hidden', !isOpen);
                toggleBtn.setAttribute('aria-expanded', String(isOpen));
                if (isOpen && closeBtn) {
                    closeBtn.focus();
                }
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const isCurrentlyClosed = sidebar.classList.contains('-translate-x-full');
                    setSidebarOpen(isCurrentlyClosed);
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    setSidebarOpen(false);
                    toggleBtn?.focus();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', () => setSidebarOpen(false));
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                        setSidebarOpen(false);
                        toggleBtn?.focus();
                    }
                    document.querySelectorAll('[data-admin-modal]').forEach((modal) => {
                        if (!modal.classList.contains('hidden')) {
                            closeAdminModal(modal.id);
                        }
                    });
                }
            });
        })();

        let lastModalTrigger = null;

        function openAdminModal(id, triggerEl) {
            const modal = document.getElementById(id);
            if (!modal) return;
            lastModalTrigger = triggerEl || document.activeElement;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            const focusTarget = modal.querySelector('select, input:not([type="hidden"]), button');
            if (focusTarget) {
                focusTarget.focus();
            }
        }

        function closeAdminModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            if (lastModalTrigger && typeof lastModalTrigger.focus === 'function') {
                lastModalTrigger.focus();
                lastModalTrigger = null;
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
