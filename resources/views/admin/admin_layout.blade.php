<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Andi\'s Futsal')</title>
<<<<<<< HEAD
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
=======
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
>>>>>>> 15f9862 (style(font): pasang Aspekta lokal dan aktifkan mode gelap)
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles
<<<<<<< HEAD
=======
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    fontWeight: {
                        thin: '400',
                        extralight: '400',
                        light: '400',
                        normal: '400',
                        medium: '400',
                        semibold: '600',
                        bold: '600',
                        extrabold: '600',
                        black: '600',
                    },
                    colors: {
                        vault: {
                            background: '#0A0C0E',
                            section: '#0B0E11',
                            surface: '#14181D',
                            border: '#232A31',
                            text: '#F2F5F7',
                            muted: '#9AA4AD',
                            faint: '#6B7680',
                            volt: '#C6FF00',
                            cyan: '#22D3EE',
                        },
                        status: {
                            pending: '#FBBF24',
                            accepted: '#C6FF00',
                            rejected: '#FB7185',
                            info: '#38BDF8',
                        },
                        cream: '#0A0C0E',
                        ink: '#F2F5F7',
                        primary: {
                            50: '#F7FFE0',
                            100: '#EEFFC2',
                            200: '#E3FF8A',
                            300: '#D6FF52',
                            400: '#CEFF24',
                            500: '#C6FF00',
                            600: '#A8D900',
                            700: '#82A600',
                            800: '#5D7300',
                            900: '#394500',
                        },
                    }
                }
            }
        }
    </script>
>>>>>>> 15f9862 (style(font): pasang Aspekta lokal dan aktifkan mode gelap)
    <style>
        body {
            font-family: 'Aspekta', 'Inter', system-ui, sans-serif;
            background: #0A0C0E;
            overflow-x: hidden;
            color: #F2F5F7;
        }

        html {
            overflow-x: hidden;
        }
        .sidebar-item {
            transition: all 0.2s ease;
        }
        .sidebar-item:hover {
            background: #eef2ff;
            color: #4338ca;
        }
        .sidebar-item.active {
            background: #eef2ff;
            color: #4338ca;
        }
        .card-shadow {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
        .card-shadow:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        /* Ensure header stays fixed width and doesn't scroll */
        .top-navigation {
            position: sticky;
            top: 0;
            z-index: 40;
            width: 100%;
            max-width: 100vw;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
        }

        /* Mobile Sidebar - Full height overlay */
        @media (max-width: 1024px) {
            #sidebar {
                height: 100vh;
                top: 0;
                left: 0;
                position: fixed;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }
        }
    </style>
</head>
<body class="bg-vault-background text-vault-text" x-data="{ sidebarOpen: false }">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="w-64 bg-white border-r border-slate-200 min-h-screen transition-transform transform fixed lg:relative z-50"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <!-- Logo & Title -->
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-futbol text-white text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-semibold tracking-tight text-slate-900">Andi's Futsal</h1>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-8 px-4">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-3">UTAMA</p>
                    <a href="/admin/beranda"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 {{ request()->is('admin/beranda') ? 'active' : '' }}"
                       {{ request()->is('admin/beranda') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-home w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="space-y-1 mt-8">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-3">PENGELOLAAN</p>
                    <a href="/admin/lapangan"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 {{ request()->is('admin/lapangan*') ? 'active' : '' }}"
                       {{ request()->is('admin/lapangan*') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-map-marked-alt w-5"></i>
                        <span>Lapangan</span>
                    </a>

                    <a href="/admin/booking"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 {{ request()->is('admin/booking*') ? 'active' : '' }}"
                       {{ request()->is('admin/booking*') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Pesanan</span>
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                    </a>

                    <a href="/admin/laporan"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 {{ request()->is('admin/laporan*') ? 'active' : '' }}"
                       {{ request()->is('admin/laporan*') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Laporan</span>
                    </a>
                </div>

                <div class="space-y-1 mt-8">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-3">AKUN</p>
                    <a href="{{ route('profil') }}"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600">
                        <i class="fas fa-user w-5"></i>
                        <span>Profil</span>
                    </a>
                </div>
            </nav>

            <!-- Profile Section -->
            <div class="absolute bottom-0 w-64 border-t border-slate-100 bg-white">
                <div class="flex items-center p-4 space-x-3">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=4F46E5&color=fff" class="w-10 h-10 rounded-xl">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->nama ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <button onclick="document.getElementById('logout-form').submit()"
                           class="p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i class="fas fa-sign-out-alt text-gray-400 hover:text-gray-600"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-0 overflow-x-hidden">
            <!-- Top Navigation -->
            <div class="top-navigation border-b border-slate-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="hamburger" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200" @click="sidebarOpen = !sidebarOpen">
                            <i class="fas fa-bars text-gray-600"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-semibold tracking-tight text-slate-900">@yield('header', 'Dashboard')</h1>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <label class="hidden lg:flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                            <i class="fas fa-search text-slate-400 text-sm"></i>
                            <input type="search" placeholder="Cari..." aria-label="Cari" class="w-40 border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                        </label>
                        <button class="relative p-2 rounded-xl hover:bg-slate-100 transition-colors duration-200">
                            <i class="fas fa-bell text-slate-400"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        </button>
                        <!-- User Dropdown (TallStackUI) -->
                        <x-dropdown text="{{ Auth::user()->nama ?? 'Admin' }}" position="bottom-end">
                            <x-dropdown.items text="Profil" href="{{ route('profil') }}" icon="user" />
                            <x-dropdown.items separator />
                            <x-dropdown.items>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block text-sm text-red-600">Keluar</a>
                            </x-dropdown.items>
                        </x-dropdown>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="p-6">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" x-show="sidebarOpen" x-transition.opacity x-cloak @click="sidebarOpen = false"></div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    @livewireScripts
</body>
</html>
