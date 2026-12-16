<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard - CampEase')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Chart.js for Admin Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#234B36',
                            dark: '#163A2B',
                            light: '#2E6347',
                            subtle: '#EBF3EE'
                        },
                        cream: '#F5F2E9',
                        beige: '#D9C9A7',
                        dark: '#202820'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAF7;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F0;
        }
        ::-webkit-scrollbar-thumb {
            background: #C7D8CD;
            border-radius: 4px;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex bg-[#F8FAF7] text-[#202820] antialiased">

    <!-- Sidebar Admin Component -->
    @include('components.sidebar-admin')

    <!-- Main Content Container -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto min-h-screen">
        <!-- Top Navbar -->
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-6 lg:px-10 sticky top-0 z-30 shadow-2xs">
            <div class="flex items-center gap-4">
                <button type="button" id="sidebar-toggle-btn" class="p-2 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-100 transition lg:hidden">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 leading-tight">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-500">@yield('page_subtitle', 'Panel Kontrol & Manajemen Sistem CampEase')</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Server Status: Online</span>
                </div>
                
                <div class="flex items-center gap-3 pl-2 border-l border-gray-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#234B36] text-white flex items-center justify-center font-bold text-xs uppercase shadow-sm">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 p-6 lg:p-10">
            @include('components.alert')
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 px-6 lg:px-10 py-4 text-xs text-gray-500 flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>&copy; {{ date('Y') }} <strong>CampEase</strong> Management System. All rights reserved.</p>
            <p>Versi Sistem: 1.0.0-Laravel12</p>
        </footer>
    </div>

    <!-- Reusable Modal Container -->
    @stack('modals')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const sidebar = document.getElementById('sidebar-admin');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('hidden');
                });
            }
        });

        // Global Modal Helpers
        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
