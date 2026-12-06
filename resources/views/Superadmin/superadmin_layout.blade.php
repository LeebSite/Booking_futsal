<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin Dashboard - Andi\'s Futsal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Tema TallStackUI: `primary` adalah pink Zeus #EC2E7B
                        // (sebelumnya hijau #22c55e).
                        primary: {
                            50: '#FDE7F1',
                            100: '#FBD3E6',
                            200: '#F7A8CC',
                            300: '#F27AAE',
                            400: '#EF4E94',
                            500: '#EC2E7B',
                            600: '#D11F68',
                            700: '#A81650',
                            800: '#7E113D',
                            900: '#5C0D2E',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50" x-data="{ sidebarOpen: false }">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="w-64 bg-gradient-to-b from-primary-800 to-primary-900 text-white min-h-screen shadow-xl transition-transform transform fixed lg:relative z-30"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <!-- Logo & Title -->
            <div class="p-6 border-b border-primary-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-futbol text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">Andi's Futsal</h1>
                        <p class="text-primary-200 text-xs">Superadmin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 px-4">
                <div class="space-y-2">
                    <a href="{{ route('superadmin.beranda') }}"
                       class="flex items-center space-x-3 p-3 rounded-xl hover:bg-primary-700 transition-all duration-200 group {{ request()->routeIs('superadmin.beranda') ? 'bg-primary-700 shadow-lg' : '' }}"
                       {{ request()->routeIs('superadmin.beranda') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-home text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('superadmin.users') }}"
                       class="flex items-center space-x-3 p-3 rounded-xl hover:bg-primary-700 transition-all duration-200 group {{ request()->routeIs('superadmin.users') ? 'bg-primary-700 shadow-lg' : '' }}"
                       {{ request()->routeIs('superadmin.users') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-users text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Kelola Pengguna</span>
                    </a>

                    <a href="#"
                       class="flex items-center space-x-3 p-3 rounded-xl hover:bg-primary-700 transition-all duration-200 group">
                        <i class="fas fa-chart-bar text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Laporan</span>
                    </a>

                    <a href="#"
                       class="flex items-center space-x-3 p-3 rounded-xl hover:bg-primary-700 transition-all duration-200 group">
                        <i class="fas fa-cog text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-medium">Pengaturan</span>
                    </a>

                    <div class="pt-4 border-t border-primary-700 mt-6">
                        <a href="#"
                           class="flex items-center space-x-3 p-3 rounded-xl hover:bg-primary-700 transition-all duration-200 group">
                            <i class="fas fa-bell text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Notifikasi</span>
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">2</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Profile Section -->
            <div class="absolute bottom-0 w-64 border-t border-primary-700 bg-primary-900">
                <div class="flex items-center p-4 space-x-3">
                    <img src="https://ui-avatars.com/api/?name=Super+Admin&background=EC2E7B&color=fff" class="w-10 h-10 rounded-full border-2 border-primary-600">
                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ Auth::user()->nama ?? 'Super Admin' }}</p>
                        <p class="text-xs text-primary-300">Superadmin</p>
                    </div>
                    <button onclick="document.getElementById('logout-form').submit()"
                           class="p-2 rounded-lg hover:bg-primary-700 transition-colors duration-200 group">
                        <i class="fas fa-sign-out-alt text-primary-300 group-hover:text-white"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top Navigation -->
            <div class="bg-white shadow-sm border-b border-slate-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="hamburger" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200" @click="sidebarOpen = !sidebarOpen">
                            <i class="fas fa-bars text-slate-600"></i>
                        </button>
                        <div>
                            <h2 class="text-xl font-bold text-slate-800">@yield('header', 'Dashboard Overview')</h2>
                            <p class="text-sm text-slate-500">@yield('subtitle', 'Kelola seluruh sistem Andi\'s Futsal')</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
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
