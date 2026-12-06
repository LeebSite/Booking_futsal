<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin Dashboard - Malay Sport Centre')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles
    <style>
        body {
            font-family: 'Aspekta', 'Inter', system-ui, sans-serif;
            background: #060A0A;
            overflow-x: hidden;
            color: #D8E3DD;
        }

        html {
            overflow-x: hidden;
        }
        .sidebar-item {
            transition: all 0.2s ease;
        }
        .sidebar-item:hover {
            background: rgba(16, 199, 107, 0.15);
            color: #10C76B;
        }
        .sidebar-item.active {
            background: rgba(16, 199, 107, 0.15);
            color: #10C76B;
        }

        /* Ensure header stays fixed width and doesn't scroll */
        .top-navigation {
            position: sticky;
            top: 0;
            z-index: 40;
            width: 100%;
            max-width: 100vw;
            background: rgba(6, 10, 10, 0.95);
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
        <div id="sidebar" class="w-64 bg-vault-section border-r border-vault-border text-vault-text min-h-screen transition-transform transform fixed lg:relative z-30"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <!-- Logo & Title -->
            <div class="p-6 border-b border-vault-border">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-zeus-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-futbol text-black"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-semibold tracking-tight text-ink">Malay Sport Centre</h1>
                        <p class="text-vault-muted text-xs">Superadmin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 px-4">
                <div class="space-y-2">
                    <a href="{{ route('superadmin.beranda') }}"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 min-h-11 rounded-xl text-sm text-vault-muted transition-colors group {{ request()->routeIs('superadmin.beranda') ? 'active' : '' }}"
                       {{ request()->routeIs('superadmin.beranda') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-home text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('superadmin.users') }}"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 min-h-11 rounded-xl text-sm text-vault-muted transition-colors group {{ request()->routeIs('superadmin.users') ? 'active' : '' }}"
                       {{ request()->routeIs('superadmin.users') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-users text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Kelola Pengguna</span>
                    </a>

                    <a href="#"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 min-h-11 rounded-xl text-sm text-vault-muted transition-colors group">
                        <i class="fas fa-chart-bar text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Laporan</span>
                    </a>

                    <a href="#"
                       class="sidebar-item flex items-center space-x-3 px-3 py-2.5 min-h-11 rounded-xl text-sm text-vault-muted transition-colors group">
                        <i class="fas fa-cog text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Pengaturan</span>
                    </a>

                    <div class="pt-4 border-t border-vault-border mt-6">
                        <a href="#"
                           class="sidebar-item flex items-center space-x-3 px-3 py-2.5 min-h-11 rounded-xl text-sm text-vault-muted transition-colors group">
                            <i class="fas fa-bell text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Notifikasi</span>
                            <span class="ml-auto bg-red-500 text-black text-xs px-2 py-1 rounded-full">2</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Profile Section -->
            <div class="absolute bottom-0 w-64 border-t border-vault-border bg-vault-section">
                <div class="flex items-center p-4 space-x-3">
                    <img src="https://ui-avatars.com/api/?name=Super+Admin&background=10C76B&color=fff" class="w-10 h-10 rounded-xl">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-vault-text">{{ Auth::user()->nama ?? 'Super Admin' }}</p>
                        <p class="text-xs text-vault-muted">Superadmin</p>
                    </div>
                    <button onclick="document.getElementById('logout-form').submit()"
                           class="flex min-h-11 min-w-11 items-center justify-center p-2 rounded-lg hover:bg-primary-500/15 transition-colors duration-200 group">
                        <i class="fas fa-sign-out-alt text-vault-faint group-hover:text-vault-text"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top Navigation -->
            <div class="top-navigation bg-vault-background/95 backdrop-blur border-b border-vault-border">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="hamburger" class="flex min-h-11 min-w-11 items-center justify-center lg:hidden p-2 rounded-lg hover:bg-primary-500/15 transition-colors duration-200" @click="sidebarOpen = !sidebarOpen">
                            <i class="fas fa-bars text-vault-muted"></i>
                        </button>
                        <div>
                            <h2 class="text-xl font-semibold tracking-tight text-vault-text">@yield('header', 'Dashboard Overview')</h2>
                            <p class="text-sm text-vault-muted">@yield('subtitle', 'Kelola seluruh sistem Malay Sport Centre')</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <label class="hidden min-h-11 lg:flex items-center gap-2 rounded-xl border border-vault-border bg-vault-surface px-3 py-2">
                            <i class="fas fa-search text-vault-faint text-sm"></i>
                            <input type="search" placeholder="Cari..." aria-label="Cari" class="w-40 border-0 bg-transparent p-0 text-sm text-vault-text placeholder:text-vault-faint focus:outline-none focus:ring-0">
                        </label>
                        <button class="relative flex min-h-11 min-w-11 items-center justify-center p-2 rounded-lg hover:bg-primary-500/15 transition-colors duration-200">
                            <i class="fas fa-bell text-vault-muted"></i>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-black text-xs rounded-full flex items-center justify-center">2</span>
                        </button>
                        <button class="flex min-h-11 min-w-11 items-center justify-center p-2 rounded-lg hover:bg-primary-500/15 transition-colors duration-200">
                            <i class="fas fa-envelope text-vault-muted"></i>
                        </button>
                        <!-- User Dropdown (TallStackUI) -->
                        <x-dropdown text="{{ Auth::user()->nama ?? 'Super Admin' }}" position="bottom-end">
                            <x-dropdown.items text="Profil" href="{{ route('profil') }}" icon="user" />
                            <x-dropdown.items separator />
                            <x-dropdown.items>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block text-sm text-rose-400">Keluar</a>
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
