<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin Dashboard - Andi\'s Futsal')</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
</head>
<body class="bg-vault-background text-vault-text" x-data="{ sidebarOpen: false }">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="w-64 bg-white border-r border-slate-200 text-slate-700 min-h-screen transition-transform transform fixed lg:relative z-30"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <!-- Logo & Title -->
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-futbol text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-semibold tracking-tight text-slate-900">Andi's Futsal</h1>
                        <p class="text-slate-500 text-xs">Superadmin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 px-4">
                <div class="space-y-2">
                    <a href="{{ route('superadmin.beranda') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group {{ request()->routeIs('superadmin.beranda') ? 'bg-indigo-50 text-indigo-700' : '' }}"
                       {{ request()->routeIs('superadmin.beranda') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-home text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('superadmin.users') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group {{ request()->routeIs('superadmin.users') ? 'bg-indigo-50 text-indigo-700' : '' }}"
                       {{ request()->routeIs('superadmin.users') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-users text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Kelola Pengguna</span>
                    </a>

                    <a href="#"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group">
                        <i class="fas fa-chart-bar text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Laporan</span>
                    </a>

                    <a href="#"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group">
                        <i class="fas fa-cog text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Pengaturan</span>
                    </a>

                    <div class="pt-4 border-t border-slate-100 mt-6">
                        <a href="#"
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group">
                            <i class="fas fa-bell text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Notifikasi</span>
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">2</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Profile Section -->
            <div class="absolute bottom-0 w-64 border-t border-slate-100 bg-white">
                <div class="flex items-center p-4 space-x-3">
                    <img src="https://ui-avatars.com/api/?name=Super+Admin&background=4F46E5&color=fff" class="w-10 h-10 rounded-xl">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900">{{ Auth::user()->nama ?? 'Super Admin' }}</p>
                        <p class="text-xs text-slate-500">Superadmin</p>
                    </div>
                    <button onclick="document.getElementById('logout-form').submit()"
                           class="p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200 group">
                        <i class="fas fa-sign-out-alt text-slate-400 group-hover:text-slate-600"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top Navigation -->
            <div class="bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="hamburger" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200" @click="sidebarOpen = !sidebarOpen">
                            <i class="fas fa-bars text-slate-600"></i>
                        </button>
                        <div>
                            <h2 class="text-xl font-semibold tracking-tight text-slate-900">@yield('header', 'Dashboard Overview')</h2>
                            <p class="text-sm text-slate-500">@yield('subtitle', 'Kelola seluruh sistem Andi\'s Futsal')</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <label class="hidden lg:flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                            <i class="fas fa-search text-slate-400 text-sm"></i>
                            <input type="search" placeholder="Cari..." aria-label="Cari" class="w-40 border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                        </label>
                        <button class="relative p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200">
                            <i class="fas fa-bell text-slate-600"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">2</span>
                        </button>
                        <button class="p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200">
                            <i class="fas fa-envelope text-slate-600"></i>
                        </button>
                        <!-- User Dropdown (TallStackUI) -->
                        <x-dropdown text="{{ Auth::user()->nama ?? 'Super Admin' }}" position="bottom-end">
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
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden" x-show="sidebarOpen" x-transition.opacity x-cloak @click="sidebarOpen = false"></div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    @livewireScripts

    @stack('scripts')
</body>
</html>
