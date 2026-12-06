<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Dashboard - Andi\'s Futsal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FAF6EF',
                        ink: '#111111',
                        zeus: {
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
                        },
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
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #FAF6EF;
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            transform: translateY(-1px);
        }

        .nav-link.active {
            background: #FDE7F1;
            border-radius: 8px;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="min-h-screen" x-data="{ mobileMenuOpen: false }">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')

    <!-- Navbar -->
    <nav class="glass-effect shadow-lg fixed w-full top-0 z-50 border-b border-zeus-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex-shrink-0 flex items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-futbol text-white text-sm"></i>
                        </div>
                        <a href="/" class="text-xl font-black tracking-tight text-ink">
                            Andi's Futsal
                        </a>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="/customer/beranda" class="nav-link text-primary-700 hover:text-primary-800 px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('customer/beranda') ? 'active' : '' }}">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                    <a href="/customer/bookinglap" class="nav-link text-primary-700 hover:text-primary-800 px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('customer/bookinglap*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus mr-2"></i>Booking
                    </a>
                    <a href="{{ route('customer.booking.history') }}" class="nav-link text-primary-700 hover:text-primary-800 px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('customer/riwayat*') ? 'active' : '' }}">
                        <i class="fas fa-history mr-2"></i>Riwayat
                    </a>
                    <a href="{{ route('profil') }}" class="nav-link text-primary-700 hover:text-primary-800 px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('profil*') ? 'active' : '' }}">
                        <i class="fas fa-user mr-2"></i>Profil
                    </a>
                    <!-- User Dropdown (TallStackUI) -->
                    <div class="ml-4">
                        <x-dropdown text="{{ Auth::user()->nama ?? 'Customer' }}" position="bottom-end">
                            <x-dropdown.items text="Profil" href="{{ route('profil') }}" icon="user" />
                            <x-dropdown.items separator />
                            <x-dropdown.items>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block text-sm text-red-600">Keluar</a>
                            </x-dropdown.items>
                        </x-dropdown>
                    </div>
                </div>

                <!-- Mobile Hamburger Menu -->
                <div class="flex md:hidden items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-primary-700 focus:outline-none p-2 rounded-lg hover:bg-primary-100 transition-colors duration-200" aria-label="Buka menu">
                        <i class="fas fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                        <i class="fas fa-times text-xl" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition x-cloak @click.away="mobileMenuOpen = false" class="md:hidden glass-effect border-t border-zeus-100">
            <div class="px-4 py-3 space-y-1">
                <a href="/customer/beranda" class="flex items-center text-primary-700 hover:text-primary-800 hover:bg-primary-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ request()->is('customer/beranda') ? 'bg-primary-100' : '' }}">
                    <i class="fas fa-home mr-3 w-4"></i>Beranda
                </a>
                <a href="/customer/bookinglap" class="flex items-center text-primary-700 hover:text-primary-800 hover:bg-primary-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ request()->is('customer/bookinglap*') ? 'bg-primary-100' : '' }}">
                    <i class="fas fa-calendar-plus mr-3 w-4"></i>Booking
                </a>
                <a href="{{ route('customer.booking.history') }}" class="flex items-center text-primary-700 hover:text-primary-800 hover:bg-primary-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ request()->is('customer/riwayat*') ? 'bg-primary-100' : '' }}">
                    <i class="fas fa-history mr-3 w-4"></i>Riwayat
                </a>
                <a href="{{ route('profil') }}" class="flex items-center text-primary-700 hover:text-primary-800 hover:bg-primary-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 {{ request()->is('profil*') ? 'bg-primary-100' : '' }}">
                    <i class="fas fa-user mr-3 w-4"></i>Profil
                </a>
                <div class="border-t border-zeus-100 pt-3 mt-3">
                    <div class="flex items-center px-3 py-2 text-primary-700">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-primary-600 text-xs"></i>
                        </div>
                        <span class="text-sm font-medium">{{ Auth::user()->nama ?? 'Customer' }}</span>
                    </div>
                    <button onclick="document.getElementById('logout-form-mobile').submit()"
                            class="w-full flex items-center text-red-600 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-3 w-4"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </div>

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
