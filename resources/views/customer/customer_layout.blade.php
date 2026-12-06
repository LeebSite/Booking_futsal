<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor Pelanggan - Malay Sport Centre')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles
    <style>
        body {
            font-family: 'Aspekta', 'Inter', system-ui, sans-serif;
            background: #060A0A;
            min-height: 100vh;
            color: #D8E3DD;
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }
    </style>
</head>

<body class="min-h-screen bg-vault-background text-vault-text">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    @include('components.loading-screen')

    {{-- Layout pelanggan: top-navbar, tanpa sidebar. Area pelanggan
         adalah toko (storefront) untuk memesan lapangan, bukan panel
         admin — jadi navigasi di atas, bukan di samping. Sengaja
         tanpa komponen yang butuh Alpine untuk tampil (tanpa x-card
         dan tanpa x-dropdown): menu dan tombol keluar adalah HTML
         biasa supaya tetap terlihat walau JS gagal dimuat. --}}
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-40 border-b border-vault-border bg-vault-background/95 backdrop-blur">
            <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('customer.beranda') }}" class="flex min-w-0 items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-zeus-500 text-black">
                        <i class="fas fa-futbol"></i>
                    </span>
                    <span class="truncate text-base font-semibold tracking-tight text-ink">Malay Sport Centre</span>
                    <span class="hidden rounded-full border border-vault-border px-2 py-0.5 text-[11px] font-semibold text-vault-muted sm:inline">Buka 24 Jam</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('customer.beranda') }}" class="inline-flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/beranda') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/beranda') ? 'aria-current="page"' : '' }}>
                        Beranda
                    </a>
                    <a href="{{ route('customer.bookinglap') }}" class="inline-flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/bookinglap*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/bookinglap*') ? 'aria-current="page"' : '' }}>
                        Booking
                    </a>
                    <a href="{{ route('customer.booking.history') }}" class="inline-flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/riwayat*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/riwayat*') ? 'aria-current="page"' : '' }}>
                        Riwayat
                    </a>
                    <a href="{{ route('profil') }}" class="inline-flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('profil*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('profil*') ? 'aria-current="page"' : '' }}>
                        Profil
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama ?? 'Customer') }}&background=10C76B&color=fff" alt="" class="h-9 w-9 rounded-xl">
                    <span class="hidden max-w-32 truncate text-sm font-medium text-vault-text lg:inline">{{ Auth::user()->nama ?? 'Customer' }}</span>
                    <button type="submit" form="logout-form" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-vault-border px-3 py-2 text-sm font-medium text-vault-muted transition-colors hover:border-vault-volt hover:text-vault-text">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </div>
            </div>

            {{-- Navigasi mobile: baris kedua yang bisa di-scroll, tanpa JS. --}}
            <nav class="flex gap-1 overflow-x-auto px-4 pb-3 md:hidden" aria-label="Navigasi utama">
                <a href="{{ route('customer.beranda') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/beranda') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/beranda') ? 'aria-current="page"' : '' }}>
                    Beranda
                </a>
                <a href="{{ route('customer.bookinglap') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/bookinglap*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/bookinglap*') ? 'aria-current="page"' : '' }}>
                    Booking
                </a>
                <a href="{{ route('customer.booking.history') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('customer/riwayat*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('customer/riwayat*') ? 'aria-current="page"' : '' }}>
                    Riwayat
                </a>
                <a href="{{ route('profil') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-xl px-3 py-2 text-sm font-medium transition-colors {{ request()->is('profil*') ? 'bg-primary-500/15 text-primary-400' : 'text-vault-muted hover:bg-vault-surface hover:text-vault-text' }}" {{ request()->is('profil*') ? 'aria-current="page"' : '' }}>
                    Profil
                </a>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        <footer class="border-t border-vault-border bg-vault-section">
            <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-6 text-sm text-vault-muted sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>
                    <span class="font-semibold text-vault-text">Malay Sport Centre</span>
                    &middot; Jl. Melur Ujung No. 45, Panam, Pekanbaru &middot; Buka 24 jam
                </p>
                <p class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('tiket-saya') }}" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500">Cek Tiket Saya</a>
                    <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 text-vault-text hover:text-zeus-500">
                        <i class="fab fa-whatsapp"></i>
                        0812-6333-3602
                    </a>
                </p>
            </div>
        </footer>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    @livewireScripts
</body>

</html>
