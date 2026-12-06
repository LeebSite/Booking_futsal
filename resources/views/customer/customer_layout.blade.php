<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Dashboard - Andi\'s Futsal')</title>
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
                        zeus: {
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
                        }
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
            min-height: 100vh;
            color: #F2F5F7;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
    </style>
</head>

<body class="min-h-screen bg-vault-background text-vault-text" x-data="{ sidebarOpen: false }">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')

    <div class="min-h-screen md:flex">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 min-h-screen w-64 border-r border-slate-200 bg-white transition-transform duration-200 md:relative md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
            <div class="border-b border-slate-100 p-6">
                <a href="/" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                        <i class="fas fa-futbol"></i>
                    </span>
                    <span class="text-base font-semibold tracking-tight text-slate-900">Andi's Futsal</span>
                </a>
            </div>

            <nav class="px-4 py-6">
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">MENU UTAMA</p>
                <div class="space-y-1">
                    <a href="/customer/beranda" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->is('customer/beranda') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}" {{ request()->is('customer/beranda') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-home w-5 text-center"></i><span>Beranda</span>
                    </a>
                    <a href="/customer/bookinglap" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->is('customer/bookinglap*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}" {{ request()->is('customer/bookinglap*') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-calendar-plus w-5 text-center"></i><span>Booking</span>
                    </a>
                    <a href="{{ route('customer.booking.history') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->is('customer/riwayat*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}" {{ request()->is('customer/riwayat*') ? 'aria-current="page"' : '' }}>
                        <i class="fas fa-history w-5 text-center"></i><span>Riwayat</span>
                    </a>
                </div>

                <p class="mb-3 mt-8 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">AKUN</p>
                <a href="{{ route('profil') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->is('profil*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}" {{ request()->is('profil*') ? 'aria-current="page"' : '' }}>
                    <i class="fas fa-user w-5 text-center"></i><span>Profil</span>
                </a>
            </nav>

            <div class="absolute bottom-0 w-64 border-t border-slate-100 bg-white p-4">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama ?? 'Customer') }}&background=4F46E5&color=fff" alt="" class="h-10 w-10 rounded-xl">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-slate-900">{{ Auth::user()->nama ?? 'Customer' }}</p>
                        <p class="text-xs text-slate-500">Pelanggan</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <button class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 md:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Buka menu">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="truncate text-lg font-semibold tracking-tight text-slate-900">@yield('header', 'Area Pelanggan')</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 lg:flex">
                            <i class="fas fa-search text-sm text-slate-400"></i>
                            <input type="search" placeholder="Cari..." aria-label="Cari" class="w-40 border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                        </label>
                        <x-dropdown text="{{ Auth::user()->nama ?? 'Customer' }}" position="bottom-end">
                            <x-dropdown.items text="Profil" href="{{ route('profil') }}" icon="user" />
                            <x-dropdown.items separator />
                            <x-dropdown.items>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block text-sm text-red-600">Keluar</a>
                            </x-dropdown.items>
                        </x-dropdown>
                    </div>
                </div>
            </header>
            <div class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <div class="fixed inset-0 z-40 bg-slate-900/40 md:hidden" x-show="sidebarOpen" x-transition.opacity x-cloak @click="sidebarOpen = false"></div>

    <!-- Logout Forms -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
    <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    @livewireScripts
</body>

</html>
