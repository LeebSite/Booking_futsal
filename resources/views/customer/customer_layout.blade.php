<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Dashboard - Andi\'s Futsal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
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

<body class="min-h-screen">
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
                    <!-- User Dropdown (Flowbite) -->
                    <div class="ml-4">
                        <button id="dropdownUserButton" data-dropdown-toggle="dropdownUser" data-dropdown-placement="bottom-end" type="button" class="flex items-center text-sm rounded-full focus:ring-4 focus:ring-zeus-200">
                            <span class="sr-only">Buka menu pengguna</span>
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-primary-600 text-xs"></i>
                            </div>
                            <span class="hidden lg:block ms-2 text-sm font-medium text-primary-700">{{ Auth::user()->nama ?? 'Customer' }}</span>
                            <svg class="w-2.5 h-2.5 ms-2 text-primary-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <div id="dropdownUser" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                            <div class="px-4 py-3 text-sm text-gray-900">
                                <div>{{ Auth::user()->nama ?? 'Customer' }}</div>
                                <div class="font-medium truncate">Customer</div>
                            </div>
                            <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownUserButton">
                                <li>
                                    <a href="{{ route('profil') }}" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
                                </li>
                            </ul>
                            <div class="py-2">
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Keluar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Hamburger Menu -->
                <div class="flex md:hidden items-center">
                    <button id="menu-toggle" class="text-primary-700 focus:outline-none p-2 rounded-lg hover:bg-primary-100 transition-colors duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-effect border-t border-zeus-100">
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

    <!-- Flowbite 2.5.2 (sama dengan versi di package.json) -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

    <!-- JavaScript -->
    <script>
        // Show loading
        showLoading();

        // Hide loading when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            hideLoading();
        });

        // Mobile menu toggle
        const toggleButton = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        toggleButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            // Animate hamburger icon
            const icon = toggleButton.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!toggleButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                const icon = toggleButton.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close mobile menu on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                mobileMenu.classList.add('hidden');
                const icon = toggleButton.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    </script>
</body>

</html>
