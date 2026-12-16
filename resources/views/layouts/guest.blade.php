<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CampEase - Masuk & Daftar')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFBF9;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none'%3E%3Cg stroke='%232D6A4F' stroke-opacity='0.12' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M30 48l16-24 16 24H30z'/%3E%3Cpath d='M46 24v24'/%3E%3Ccircle cx='125' cy='34' r='12'/%3E%3Cpath d='M125 22v4M125 42v4M113 34h4M133 34h4'/%3E%3Cpath d='M185 48l-10-16-10 16h20z'/%3E%3Cpath d='M175 48v8'/%3E%3Cpath d='M85 110c0-10 8-16 14-20 2 6 6 8 6 14 0 5-4 10-10 10-6 0-10-2-10-4z'/%3E%3Cpath d='M165 112l14-20 14 20h-28z'/%3E%3Cpath d='M28 148h28l-4-16H32l-4 16z'/%3E%3Cpath d='M110 168l10-14 10 14-10-4-10 4z'/%3E%3Cpath d='M175 186l12-20 12 20h-24z'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="min-h-screen text-gray-900 flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Main Split Card -->
    <div class="w-full max-w-[920px] bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Forest Green Branding Panel -->
        <div class="lg:col-span-5 bg-[#07331D] text-white p-8 sm:p-9 flex flex-col justify-between relative overflow-hidden">
            <!-- Top Brand -->
            <div>
                <a href="{{ route('guest.home') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-[#1B5E3A] flex items-center justify-center shadow-md group-hover:scale-105 transition">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 20h18L12 4 3 20z" />
                            <path d="M12 4v16" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-lg font-extrabold tracking-tight leading-none text-white">CampEase</span>
                        <span class="block text-[9px] font-semibold tracking-[0.16em] uppercase text-[#86EFAC]/80 mt-1">RENTAL &amp; GLAMPING PLATFORM</span>
                    </div>
                </a>
            </div>

            <!-- Middle Hero Copy & 3 Mini Feature Cards -->
            <div class="my-8 lg:my-10">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#134E2E] border border-[#2D6A4F] text-[#86EFAC] text-[11px] font-semibold">
                    <i class="fa-solid fa-mountain text-[10px]"></i>
                    <span>Petualangan Dimulai dari Sini</span>
                </div>

                <h1 class="mt-4 text-2xl sm:text-[26px] font-extrabold leading-tight tracking-tight text-white">
                    Sewa Alat Camping &amp; <br>Booking Kavling
                </h1>

                <p class="mt-3 text-xs text-emerald-100/75 leading-relaxed">
                    Nikmati kemudahan sewa peralatan outdoor terawat dan reservasi kavling glamping Gunung Lestari secara instan.
                </p>

                <!-- 3 Feature Mini Cards -->
                <div class="grid grid-cols-3 gap-2.5 mt-6">
                    <div class="bg-[#0F4227] border border-white/10 rounded-xl p-2.5 text-center">
                        <div class="text-[#86EFAC] text-sm mb-1">
                            <i class="fa-solid fa-campground"></i>
                        </div>
                        <p class="text-[11px] font-bold text-white leading-tight">Alat Terawat</p>
                        <p class="text-[9px] text-emerald-200/70 mt-0.5">Bersih &amp; Steril</p>
                    </div>
                    <div class="bg-[#0F4227] border border-white/10 rounded-xl p-2.5 text-center">
                        <div class="text-[#86EFAC] text-sm mb-1">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <p class="text-[11px] font-bold text-white leading-tight">Peta Kavling</p>
                        <p class="text-[9px] text-emerald-200/70 mt-0.5">Pilih Real-Time</p>
                    </div>
                    <div class="bg-[#0F4227] border border-white/10 rounded-xl p-2.5 text-center">
                        <div class="text-[#86EFAC] text-sm mb-1">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <p class="text-[11px] font-bold text-white leading-tight">Bayar Instan</p>
                        <p class="text-[9px] text-emerald-200/70 mt-0.5">QRIS &amp; Transfer</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="text-[10px] text-emerald-200/50">
                &copy; {{ date('Y') }} CampEase Indonesia. Hak Cipta Dilindungi.
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 bg-white p-7 sm:p-10 flex flex-col justify-center">
            <!-- Top Segmented Tab Switcher (Masuk | Daftar) -->
            <div class="bg-gray-100 p-1 rounded-xl grid grid-cols-2 mb-6">
                <a href="{{ route('login') }}"
                   class="py-2 px-3 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition {{ request()->routeIs('login') ? 'bg-white text-gray-900 shadow-xs font-bold' : 'text-gray-500 hover:text-gray-800' }}">
                    <i class="fa-solid fa-right-to-bracket text-[11px]"></i>
                    <span>Masuk</span>
                </a>
                <a href="{{ route('register') }}"
                   class="py-2 px-3 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition {{ request()->routeIs('register') ? 'bg-white text-gray-900 shadow-xs font-bold' : 'text-gray-500 hover:text-gray-800' }}">
                    <i class="fa-solid fa-user-plus text-[11px]"></i>
                    <span>Daftar</span>
                </a>
            </div>

            <!-- Alert messages -->
            @include('components.alert')

            <!-- Page Form Content -->
            @yield('content')
        </div>
    </div>

    <!-- Subtle Back Link -->
    <div class="mt-5">
        <a href="{{ route('guest.home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] hover:underline">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    @stack('scripts')
</body>
</html>
