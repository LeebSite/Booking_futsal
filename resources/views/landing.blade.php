<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('msc.nama', 'Malay Sport Centre') }} - {{ config('msc.tagline', 'Pusat Olahraga Terpadu 24 Jam di Panam, Pekanbaru') }}</title>
    <meta name="description" content="{{ config('msc.tagline', 'Pusat Olahraga Terpadu 24 Jam di Panam, Pekanbaru – Futsal & Badminton dalam Satu Kawasan.') }} Booking lapangan futsal dan badminton 24 jam di Panam, Pekanbaru.">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Aspekta', 'Inter', system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* Coretan hijau di bawah satu kata headline */
        .scribble {
            position: relative;
            display: inline-block;
            color: #10C76B;
            white-space: nowrap;
        }

        .scribble::after {
            content: '';
            position: absolute;
            left: -2%;
            right: -2%;
            bottom: -0.08em;
            height: 0.18em;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 12' preserveAspectRatio='none'%3E%3Cpath d='M2 9 C 40 2, 80 11, 120 6 S 180 3, 198 8' fill='none' stroke='%2310C76B' stroke-width='4' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }

        .glass-effect {
            background: rgba(25, 28, 26, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 176, 88, 0.25);
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px) scale(1.01);
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }

        .loading {
            opacity: 0;
        }

        .loaded {
            opacity: 1;
            transition: opacity 0.6s ease;
        }
    </style>
</head>
<body class="min-h-screen bg-vault-background font-body text-vault-text">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300" id="navbar" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#home" class="flex min-h-11 items-center space-x-3">
                        <div class="w-10 h-10 bg-zeus-500 rounded-xl flex items-center justify-center shadow-lg">
                            <span class="text-black text-sm font-black">MSC</span>
                        </div>
                        <div>
                            <h1 class="text-xl font-black tracking-tight text-vault-text leading-tight">
                                Malay Sport Centre
                            </h1>
                            <p class="text-xs text-vault-muted font-medium">Pusat Olahraga Terpadu 24 Jam</p>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="#home" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">Beranda</a>
                    <a href="#fitur" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">Fitur</a>
                    <a href="#harga" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">Harga</a>
                    <a href="#lokasi" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">Lokasi</a>
                    <a href="#faq" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">FAQ</a>
                    <a href="{{ route('tiket-saya') }}" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-500 font-medium transition-colors duration-200">Cek Tiket Saya</a>
                </div>

                <!-- CTA Buttons -->
                <div class="flex items-center space-x-4">
                    <x-button href="/login" color="dark" class="hidden sm:inline-flex min-h-11 px-5 py-2.5 text-sm font-semibold rounded-full shadow-lg border border-vault-border">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </x-button>
                    <a href="/register" class="inline-flex items-center justify-center min-h-11 px-6 py-2.5 text-sm font-semibold rounded-full shadow-lg bg-zeus-500 hover:bg-zeus-600 text-black">
                        <i class="fas fa-user-plus mr-2"></i>
                        Booking Sekarang
                    </a>

                    <!-- Mobile menu button -->
                    <button class="lg:hidden min-h-11 min-w-11 p-2 rounded-lg text-vault-text hover:text-zeus-500 hover:bg-vault-surface transition-colors duration-200" @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Buka menu">
                        <i class="fas fa-bars text-lg" x-show="!mobileMenuOpen"></i>
                        <i class="fas fa-times text-lg" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="lg:hidden bg-vault-background/95 backdrop-blur-lg border-t border-vault-border" id="mobile-menu" x-show="mobileMenuOpen" x-transition x-cloak @click="mobileMenuOpen = false">
            <div class="px-4 py-6 space-y-4">
                <a href="#home" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">Beranda</a>
                <a href="#fitur" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">Fitur</a>
                <a href="#harga" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">Harga</a>
                <a href="#lokasi" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">Lokasi</a>
                <a href="#faq" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">FAQ</a>
                <a href="{{ route('tiket-saya') }}" class="block text-vault-text hover:text-zeus-500 font-medium py-3 min-h-11">Cek Tiket Saya</a>
                <div class="pt-4 border-t border-vault-border">
                    <a href="/login" class="flex w-full items-center justify-center min-h-11 px-4 py-2.5 text-vault-text bg-vault-surface border border-vault-border rounded-full mb-2 font-semibold">Masuk</a>
                    <a href="/register" class="flex w-full items-center justify-center min-h-11 px-4 py-2.5 text-black bg-zeus-500 rounded-full font-semibold">Booking Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Decorative shapes -->
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-28 left-[6%] w-72 h-72 bg-zeus-500/20 rounded-full mix-blend-screen filter blur-3xl opacity-60"></div>
            <div class="absolute bottom-10 right-[4%] w-80 h-80 bg-zeus-500/10 rounded-full mix-blend-screen filter blur-3xl opacity-80"></div>
            <svg class="absolute top-32 right-[12%] w-8 h-8 text-zeus-500 floating" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0 L14.2 9.8 L24 12 L14.2 14.2 L12 24 L9.8 14.2 L0 12 L9.8 9.8 Z"/></svg>
            <svg class="absolute bottom-40 left-[8%] w-10 h-10 text-zeus-400 floating" style="animation-delay: -2s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M4 4 L20 20 M20 4 L4 20"/></svg>
            <svg class="absolute top-1/2 right-[6%] w-6 h-6 text-zeus-300 floating hidden lg:block" style="animation-delay: -4s" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3"/></svg>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="animate-fade-in">
                <!-- Badge -->
                <div class="inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 px-4 py-2 bg-vault-surface border border-vault-border rounded-full text-vault-text text-sm font-medium mb-8">
                    <span><i class="fas fa-clock text-zeus-500 mr-1"></i> Buka 24 Jam</span>
                    <span class="text-vault-faint">|</span>
                    <span><i class="fas fa-bolt text-zeus-500 mr-1"></i> Konfirmasi Instan</span>
                    <span class="text-vault-faint">|</span>
                    <span><i class="fas fa-futbol text-zeus-500 mr-1"></i> 6 Lapangan Tersedia</span>
                    <span class="text-vault-faint">|</span>
                    <span><i class="fas fa-map-marker-alt text-zeus-500 mr-1"></i> Lokasi Strategis Panam</span>
                </div>

                <!-- Main heading -->
                <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-black tracking-tight text-vault-text mb-6">
                    <span class="block animate-slide-up">Main Futsal &amp; Badminton,</span>
                    <span class="block animate-slide-up" style="animation-delay: 0.2s">
                        Makin <span class="scribble">Seru.</span>
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-vault-muted max-w-4xl mx-auto mb-12 leading-relaxed animate-slide-up" style="animation-delay: 0.4s">
                    {{ config('msc.tagline', 'Pusat Olahraga Terpadu 24 Jam di Panam, Pekanbaru – Futsal & Badminton dalam Satu Kawasan.') }}
                    Booking lapangan kapan saja tanpa ribet antre chat.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-slide-up" style="animation-delay: 0.6s">
                    <a href="/register" class="group inline-flex items-center justify-center min-h-11 px-8 py-4 font-semibold rounded-full shadow-xl bg-zeus-500 hover:bg-zeus-600 text-black">
                        <i class="fas fa-calendar-plus mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        Booking Sekarang
                    </a>
                    <a href="#fitur" class="group inline-flex items-center justify-center min-h-11 px-8 py-4 font-semibold rounded-full shadow-xl bg-vault-surface text-vault-text border border-vault-border hover:border-zeus-500">
                        <i class="fas fa-play mr-3 group-hover:translate-x-1 transition-transform duration-200"></i>
                        Jelajahi Fitur
                    </a>
                </div>

                <!-- Hero Filter Form -->
                <form action="{{ route('customer.bookinglap') }}" method="GET" class="mt-12 max-w-2xl mx-auto bg-vault-surface border border-vault-border rounded-2xl p-4 sm:p-6 shadow-xl text-left animate-slide-up" style="animation-delay: 0.7s">
                    <p class="text-vault-text font-semibold mb-4 flex items-center">
                        <i class="fas fa-search text-zeus-500 mr-2"></i>
                        Cek jadwal kosong
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-vault-muted mb-1">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ now()->toDateString() }}" required class="w-full min-h-11 bg-vault-background border border-vault-border text-vault-text rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-zeus-500">
                        </div>
                        <div>
                            <label for="kategori" class="block text-sm font-medium text-vault-muted mb-1">Cabang Olahraga</label>
                            <select id="kategori" name="kategori" class="w-full min-h-11 bg-vault-background border border-vault-border text-vault-text rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-zeus-500">
                                <option value="semua">Semua Cabang</option>
                                <option value="futsal">Futsal</option>
                                <option value="badminton">Badminton</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full min-h-11 bg-zeus-500 hover:bg-zeus-600 text-black font-semibold rounded-lg px-4 py-3 text-sm transition-colors duration-200">
                                <i class="fas fa-search mr-2"></i> Cari Lapangan
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-vault-muted mt-3">Pilih tanggal dan cabang olahraga untuk melihat jadwal kosong dan tarif per jam.</p>
                </form>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-8 mt-16 animate-slide-up" style="animation-delay: 0.8s">
                    <div class="text-center floating">
                        <div class="text-3xl md:text-4xl font-black text-vault-text mb-2" data-count="6">0</div>
                        <div class="text-vault-muted text-sm uppercase tracking-wider">Lapangan</div>
                    </div>
                    <div class="text-center floating" style="animation-delay: 0.5s">
                        <div class="text-3xl md:text-4xl font-black text-vault-text mb-2">24</div>
                        <div class="text-vault-muted text-sm uppercase tracking-wider">Jam Operasional</div>
                    </div>
                    <div class="text-center floating" style="animation-delay: 1s">
                        <div class="text-3xl md:text-4xl font-black text-vault-text mb-2" data-count="2">0</div>
                        <div class="text-vault-muted text-sm uppercase tracking-wider">Cabang Olahraga</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce-slow">
            <a href="#fitur" class="inline-flex min-h-11 min-w-11 items-center justify-center text-zeus-500 hover:text-zeus-600 transition-colors duration-200" aria-label="Ke bagian fitur">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-24 bg-vault-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-20">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Mengapa pilih <span class="text-zeus-500">Malay Sport Centre?</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Satu kawasan untuk futsal dan badminton, buka 24 jam setiap hari, dengan fasilitas yang nyaman untuk pemain dan penonton
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift card-hover loading">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-futbol text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Futsal &amp; badminton dalam satu kawasan</h3>
                    <p class="text-vault-muted leading-relaxed">Tiga lapangan futsal indoor dan tiga court badminton indoor. Satu kali datang, dua cabang olahraga bisa dimainkan bersama tim atau keluarga.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift card-hover loading">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-clock text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Buka 24 jam setiap hari</h3>
                    <p class="text-vault-muted leading-relaxed">Buka Senin sampai Minggu, termasuk dini hari. Main sepulang kerja, tengah malam, atau subuh — jadwal selalu tersedia.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-mobile-alt text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Booking online mudah</h3>
                    <p class="text-vault-muted leading-relaxed">Pilih tanggal, cabang olahraga, dan jam main langsung dari halaman ini. Tidak perlu antre chat — konfirmasi dikirim lewat WhatsApp admin.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-tags text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Tarif jelas per jam</h3>
                    <p class="text-vault-muted leading-relaxed">Tarif siang, malam, dan dini hari tercantum jelas untuk setiap lapangan. Harga yang tampil adalah harga yang dibayar — tanpa biaya tersembunyi.</p>
                </div>

                <!-- Feature 5 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-users text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Nyaman untuk tim dan penonton</h3>
                    <p class="text-vault-muted leading-relaxed">Area tunggu dan tribun penonton, parkir luas, mushola, serta toilet dan ruang ganti — pendukung dan keluarga bisa menunggu dengan nyaman.</p>
                </div>

                <!-- Feature 6 -->
                <div class="group p-8 bg-vault-surface rounded-2xl border border-vault-border hover:border-zeus-500 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-qrcode text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Pembayaran fleksibel</h3>
                    <p class="text-vault-muted leading-relaxed">Bayar DP 50% atau lunas via QRIS dan transfer bank. Sisa pembayaran dilunasi maksimal 1 jam sebelum jam main.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="py-24 bg-vault-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Fasilitas di <span class="text-zeus-500">Malay Sport Centre</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Semua yang dibutuhkan untuk bermain dengan nyaman, sudah tersedia di lokasi
                </p>
            </div>

            <!-- Fasilitas Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                @foreach (config('msc.fasilitas', []) as $fasilitas)
                    <div class="flex items-center gap-4 bg-vault-surface rounded-2xl border border-vault-border p-5 hover:border-zeus-500 transition-all duration-300 hover-lift">
                        <div class="w-11 h-11 shrink-0 bg-zeus-500/15 border border-zeus-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check text-zeus-500 text-lg"></i>
                        </div>
                        <span class="text-vault-text font-medium">{{ $fasilitas }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="harga" class="py-24 bg-vault-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Harga <span class="text-zeus-500">terjangkau</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Tarif per jam, dibedakan berdasarkan waktu bermain. Harga yang tampil adalah harga yang dibayar
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <span class="inline-flex items-center px-4 py-2 bg-vault-surface border border-vault-border rounded-full text-sm text-vault-text font-medium">
                        <i class="fas fa-sun text-zeus-500 mr-2"></i> Siang 06.00–17.00
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-vault-surface border border-vault-border rounded-full text-sm text-vault-text font-medium">
                        <i class="fas fa-moon text-zeus-500 mr-2"></i> Malam 17.00–00.00
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-vault-surface border border-vault-border rounded-full text-sm text-vault-text font-medium">
                        <i class="fas fa-star text-zeus-500 mr-2"></i> Dini Hari 00.00–06.00
                    </span>
                </div>
            </div>

            <!-- Pricing Groups -->
            <div class="grid lg:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Futsal -->
                <div class="bg-vault-surface rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover-lift border border-vault-border">
                    <div class="text-center mb-8">
                        <div class="w-14 h-14 bg-zeus-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-futbol text-black text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-vault-text mb-2">Futsal</h3>
                        <p class="text-vault-muted">3 lapangan indoor</p>
                        <div class="mt-4">
                            <span class="text-vault-muted text-sm">Mulai dari </span>
                            <span class="text-3xl font-black text-zeus-500">{{ format_currency(isset($tarifMulaiDari['futsal']) ? min($tarifMulaiDari['futsal']['siang'], $tarifMulaiDari['futsal']['malam'], $tarifMulaiDari['futsal']['dinihari']) : 85000) }}</span>
                            <span class="text-vault-muted">/jam</span>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="border-t border-vault-border pt-6">
                            <h4 class="font-semibold text-vault-text mb-3">Lapangan Futsal 1 &amp; 2</h4>
                            <p class="text-sm text-vault-muted mb-4">Rumput sintetis, standar</p>
                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Siang</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(100000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Malam</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(130000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Dini Hari</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(85000) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-vault-border pt-6">
                            <h4 class="font-semibold text-vault-text mb-3">Lapangan Futsal 3</h4>
                            <p class="text-sm text-vault-muted mb-4">Karpet / matras interlock</p>
                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Siang</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(110000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Malam</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(140000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Dini Hari</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(90000) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="/register" class="flex w-full min-h-11 items-center justify-center py-3 rounded-full font-semibold text-center mt-8 bg-zeus-500 hover:bg-zeus-600 text-black">
                        Booking Futsal
                    </a>
                </div>

                <!-- Badminton -->
                <div class="bg-vault-surface rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover-lift border border-vault-border">
                    <div class="text-center mb-8">
                        <div class="w-14 h-14 bg-zeus-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <span class="text-black text-2xl font-black">B</span>
                        </div>
                        <h3 class="text-2xl font-bold text-vault-text mb-2">Badminton</h3>
                        <p class="text-vault-muted">3 court indoor</p>
                        <div class="mt-4">
                            <span class="text-vault-muted text-sm">Mulai dari </span>
                            <span class="text-3xl font-black text-zeus-500">{{ format_currency(isset($tarifMulaiDari['badminton']) ? min($tarifMulaiDari['badminton']['siang'], $tarifMulaiDari['badminton']['malam'], $tarifMulaiDari['badminton']['dinihari']) : 35000) }}</span>
                            <span class="text-vault-muted">/jam</span>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="border-t border-vault-border pt-6">
                            <h4 class="font-semibold text-vault-text mb-3">Court Badminton A, B &amp; C</h4>
                            <p class="text-sm text-vault-muted mb-4">Karpet vinyl anti-slip, pencahayaan standar turnamen</p>
                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Siang</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(40000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Malam</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(55000) }}</p>
                                </div>
                                <div class="bg-vault-background rounded-xl border border-vault-border p-3">
                                    <p class="text-xs text-vault-muted mb-1">Dini Hari</p>
                                    <p class="font-bold text-vault-text">{{ format_currency(35000) }}</p>
                                </div>
                            </div>
                        </div>
                        <ul class="space-y-3 pt-2">
                            <li class="flex items-center">
                                <i class="fas fa-check text-zeus-500 mr-3"></i>
                                <span class="text-vault-muted">Jarak antar-court lega dan nyaman</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-zeus-500 mr-3"></i>
                                <span class="text-vault-muted">Tribun penonton di samping court</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-zeus-500 mr-3"></i>
                                <span class="text-vault-muted">Cocok untuk latihan rutin komunitas maupun keluarga</span>
                            </li>
                        </ul>
                    </div>
                    <a href="/register" class="flex w-full min-h-11 items-center justify-center py-3 rounded-full font-semibold text-center mt-8 bg-zeus-500 hover:bg-zeus-600 text-black">
                        Booking Badminton
                    </a>
                </div>
            </div>

            <!-- Payment Note -->
            <p class="text-center text-vault-muted mt-10 max-w-2xl mx-auto">
                <i class="fas fa-info-circle text-zeus-500 mr-1"></i>
                Pembayaran bisa DP 50% atau lunas via QRIS dan transfer bank. Sisa pembayaran dilunasi maksimal 1 jam sebelum jam main.
            </p>
        </div>
    </section>

    <!-- Lokasi Section -->
    <section id="lokasi" class="py-24 bg-vault-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Kunjungi <span class="text-zeus-500">lokasi kami</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Temukan kami di Panam, Pekanbaru — akses mudah dan parkir yang luas
                </p>
            </div>

            <!-- Info Cards -->
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <!-- Location Card -->
                <div class="bg-vault-surface rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-vault-border">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-map-marker-alt text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Lokasi</h3>
                    <p class="text-vault-muted leading-relaxed mb-4">
                        {{ config('msc.alamat', 'Jl. Melur Ujung No. 45, Kel. Sidomulyo Barat, Kec. Tuah Madani (Panam), Kota Pekanbaru, Riau 28289') }}
                    </p>
                    <a href="{{ config('msc.maps_url') }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-zeus-500 hover:text-zeus-600 font-medium">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        Buka di Google Maps
                    </a>
                </div>

                <!-- Hours Card -->
                <div class="bg-vault-surface rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-vault-border">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-clock text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Jam operasional</h3>
                    <div class="space-y-2 text-vault-muted">
                        <div class="flex justify-between gap-4">
                            <span>Senin - Minggu</span>
                            <span class="font-medium text-vault-text">24 Jam</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span>Tarif Dini Hari</span>
                            <span class="font-medium text-vault-text">00.00 - 06.00</span>
                        </div>
                    </div>
                    <p class="text-sm text-vault-muted mt-4">Buka setiap hari, termasuk dini hari.</p>
                </div>

                <!-- Contact Card -->
                <div class="bg-vault-surface rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-vault-border">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fab fa-whatsapp text-black text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-vault-text mb-4">Hubungi kami</h3>
                    <div class="space-y-3 text-vault-muted">
                        <div class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center hover:text-zeus-500 transition-colors duration-200">{{ config('msc.wa_admin')[0] ?? '0812-6333-3602' }}</a>
                        </div>
                        <div class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <a href="https://wa.me/6285271779383" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center hover:text-zeus-500 transition-colors duration-200">{{ config('msc.wa_admin')[1] ?? '0852-7177-9383' }}</a>
                        </div>
                    </div>
                    <p class="text-sm text-vault-muted mt-4">Chat admin WhatsApp untuk konfirmasi pembayaran, reschedule, dan pertanyaan lain.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-vault-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Apa kata <span class="text-zeus-500">pemain kami</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Tim futsal, komunitas badminton, dan member rutin yang bermain di Malay Sport Centre
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-vault-surface p-8 rounded-2xl border border-vault-border hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-vault-muted mb-6 italic">
                        "Lapangan futsalnya terawat dan pencahayaannya terang. Tim kami rutin sparring di sini karena jadwalnya fleksibel, bahkan tengah malam."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-zeus-500 rounded-full flex items-center justify-center text-black font-bold mr-4">
                            T
                        </div>
                        <div>
                            <h4 class="font-semibold text-vault-text">Tim Futsal Panam</h4>
                            <p class="text-vault-muted text-sm">Tim futsal rutin</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-vault-surface p-8 rounded-2xl border border-vault-border hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-vault-muted mb-6 italic">
                        "Court badmintonnya nyaman, karpetnya tidak licin dan jarak antar-court lega. Booking online-nya mudah, tinggal pilih jam dan bayar DP."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-zeus-500 rounded-full flex items-center justify-center text-black font-bold mr-4">
                            K
                        </div>
                        <div>
                            <h4 class="font-semibold text-vault-text">Komunitas Badminton Pekanbaru</h4>
                            <p class="text-vault-muted text-sm">Komunitas badminton</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-vault-surface p-8 rounded-2xl border border-vault-border hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-vault-muted mb-6 italic">
                        "Buka 24 jam jadi kami bisa main sepulang kerja tanpa khawatir kehabisan slot. Parkir luas, ada mushola dan kantin juga."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-zeus-500 rounded-full flex items-center justify-center text-black font-bold mr-4">
                            M
                        </div>
                        <div>
                            <h4 class="font-semibold text-vault-text">Member MSC</h4>
                            <p class="text-vault-muted text-sm">Member rutin</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-vault-section">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                    Pertanyaan yang <span class="text-zeus-500">sering ditanyakan</span>
                </h2>
                <p class="text-xl text-vault-muted max-w-3xl mx-auto">
                    Tidak menemukan jawaban? Hubungi admin lewat WhatsApp
                </p>
            </div>

            <!-- FAQ List -->
            <div class="space-y-4">
                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Apakah bisa reschedule atau pindah jadwal?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Bisa, maksimal 12 jam sebelum jam main dan hanya 1 kali, dengan menghubungi admin WhatsApp. Di luar itu mengikuti kebijakan venue.</p>
                </details>

                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Kapan batas pelunasan DP?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Sisa pembayaran dilunasi maksimal 1 jam sebelum jam main, di kasir lokasi atau via transfer + konfirmasi WhatsApp.</p>
                </details>

                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Sepatu apa yang boleh dipakai?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Futsal: sepatu futsal sol rata (dilarang pull besi / sepatu bola lapangan). Badminton: sepatu indoor non-marking. Dilarang memakai sandal.</p>
                </details>

                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Apakah benar buka 24 jam?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Ya, setiap hari Senin–Minggu, termasuk dini hari (tarif Dini Hari 00.00–06.00 WIB).</p>
                </details>

                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Apakah ada penyewaan peralatan?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Tersedia penyewaan rompi dan bola; tanyakan ketersediaan ke admin WhatsApp dan tulis di catatan pemesanan.</p>
                </details>

                <details class="bg-vault-surface rounded-2xl border border-vault-border p-6 group">
                    <summary class="flex min-h-11 items-center justify-between cursor-pointer list-none py-2">
                        <h3 class="text-lg font-semibold text-vault-text pr-4">Bagaimana cara cek status booking saya?</h3>
                        <i class="fas fa-chevron-down text-zeus-500 shrink-0 transition-transform duration-300 group-open:rotate-180"></i>
                    </summary>
                    <p class="text-vault-muted leading-relaxed mt-4">Buka halaman "Cek Tiket Saya", masukkan kode booking (contoh MSC-20261207-01) atau nomor WhatsApp yang dipakai saat booking.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="py-24 bg-vault-surface relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%2310C76B" fill-opacity="0.35"><circle cx="30" cy="30" r="4"/></g></svg>'); background-size: 60px 60px;"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-vault-text mb-6">
                Siap bermain?
            </h2>
            <p class="text-xl text-vault-muted mb-12 max-w-2xl mx-auto">
                Booking lapangan futsal atau badminton di Malay Sport Centre sekarang. Buka 24 jam setiap hari di Panam, Pekanbaru.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/register" class="group inline-flex items-center justify-center min-h-11 px-8 py-4 font-bold rounded-full shadow-2xl bg-zeus-500 hover:bg-zeus-600 text-black">
                    <i class="fas fa-rocket mr-3 group-hover:translate-x-1 transition-transform duration-200"></i>
                    Mulai Bermain Hari Ini
                </a>
                <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" class="group inline-flex items-center px-8 py-4 bg-vault-background text-vault-text font-semibold rounded-full border-2 border-vault-border hover:border-zeus-500 transition-all duration-300 hover-lift">
                    <i class="fab fa-whatsapp mr-3 text-zeus-500 text-xl group-hover:scale-110 transition-transform duration-200"></i>
                    Chat WhatsApp Admin
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-vault-background text-vault-text">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-zeus-500 rounded-xl flex items-center justify-center">
                            <span class="text-black text-sm font-black">MSC</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black tracking-tight">Malay Sport Centre</h3>
                            <p class="text-vault-muted text-sm">Pusat Olahraga Terpadu 24 Jam</p>
                        </div>
                    </div>
                    <p class="text-vault-text mb-6 max-w-md">
                        {{ config('msc.tagline', 'Pusat Olahraga Terpadu 24 Jam di Panam, Pekanbaru – Futsal & Badminton dalam Satu Kawasan.') }}
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" aria-label="WhatsApp admin" class="w-11 h-11 bg-white/10 hover:bg-zeus-500 hover:text-black rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="{{ config('msc.maps_url') }}" target="_blank" rel="noopener" aria-label="Lokasi di Google Maps" class="w-11 h-11 bg-white/10 hover:bg-zeus-500 hover:text-black rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fas fa-map-marker-alt"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Tautan cepat</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Beranda</a></li>
                        <li><a href="#fitur" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Fitur</a></li>
                        <li><a href="#harga" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Harga</a></li>
                        <li><a href="#lokasi" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Lokasi</a></li>
                        <li><a href="#faq" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">FAQ</a></li>
                        <li><a href="{{ route('tiket-saya') }}" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Cek Tiket Saya</a></li>
                        <li><a href="/login" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Masuk</a></li>
                        <li><a href="/register" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">Daftar</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Kontak</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-zeus-500 mr-3 mt-1"></i>
                            <span class="text-vault-text text-sm">{{ config('msc.alamat', 'Jl. Melur Ujung No. 45, Kel. Sidomulyo Barat, Kec. Tuah Madani (Panam), Kota Pekanbaru, Riau 28289') }}</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">{{ config('msc.wa_admin')[0] ?? '0812-6333-3602' }}</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <a href="https://wa.me/6285271779383" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-vault-text hover:text-zeus-400 transition-colors duration-200">{{ config('msc.wa_admin')[1] ?? '0852-7177-9383' }}</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-zeus-500 mr-3"></i>
                            <span class="text-vault-text">Buka 24 jam, Senin - Minggu</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-vault-border mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-vault-muted text-sm">
                    © 2026 Malay Sport Centre. Hak cipta dilindungi.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    {{-- Halaman Kebijakan Privasi / Syarat Layanan belum
                         ada — ditampilkan sebagai teks biasa, bukan
                         tautan mati (href="#" dihapus). --}}
                    <span class="inline-flex min-h-11 items-center text-vault-muted text-sm">Kebijakan Privasi</span>
                    <span class="inline-flex min-h-11 items-center text-vault-muted text-sm">Syarat Layanan</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Initialize on DOM load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAnimations();
            initializeNavigation();
            initializeCounters();
        });

        // Navigation functionality
        function initializeNavigation() {
            const navbar = document.getElementById('navbar');
            // (Menu mobile kini dikendalikan Alpine via x-data di <nav>.)

            // Navbar scroll effect with smooth transition
            let ticking = false;
            function updateNavbar() {
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-vault-background/95', 'backdrop-blur-lg', 'shadow-lg');
                    navbar.classList.remove('bg-transparent');
                } else {
                    navbar.classList.remove('bg-vault-background/95', 'backdrop-blur-lg', 'shadow-lg');
                    navbar.classList.add('bg-transparent');
                }
                ticking = false;
            }

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    requestAnimationFrame(updateNavbar);
                    ticking = true;
                }
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        const offsetTop = target.offsetTop - 80; // Account for fixed navbar
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });

                        // Menu mobile ditutup oleh Alpine (@click pada #mobile-menu).
                    }
                });
            });
        }

        // Animation system
        function initializeAnimations() {
            // Intersection Observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');

                        // Add staggered animation for child elements
                        const children = entry.target.querySelectorAll('.loading');
                        children.forEach((child, index) => {
                            setTimeout(() => {
                                child.classList.add('loaded');
                            }, index * 100);
                        });
                    }
                });
            }, observerOptions);

            // Observe sections and cards
            document.querySelectorAll('section, .hover-lift').forEach(element => {
                observer.observe(element);
            });

            // Add loading class to elements that should animate
            document.querySelectorAll('.hover-lift').forEach(element => {
                element.classList.add('loading');
            });
        }

        // Counter animation
        function initializeCounters() {
            const counters = document.querySelectorAll('[data-count]');

            const counterObserver = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = parseInt(counter.getAttribute('data-count'));
                        const duration = 2000; // 2 seconds
                        const step = target / (duration / 16); // 60fps
                        let current = 0;

                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                current = target;
                                clearInterval(timer);
                            }
                            counter.textContent = Math.floor(current) + (counter.textContent.includes('+') ? '+' : '');
                        }, 16);

                        counterObserver.unobserve(counter);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach(counter => {
                counterObserver.observe(counter);
            });
        }

        // Add some interactive effects
        document.addEventListener('mousemove', function(e) {
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                if (x >= 0 && x <= rect.width && y >= 0 && y <= rect.height) {
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 10;
                    const rotateY = (centerX - x) / 10;

                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
                } else {
                    card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)`;
                }
            });
        });

        // Loading animation
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');

            // Trigger hero animations
            setTimeout(() => {
                document.querySelectorAll('#home .animate-slide-up').forEach((element, index) => {
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, index * 200);
                });
            }, 500);
        });

        // Add click ripple effect
        document.querySelectorAll('button, .btn, a[href^="#"]').forEach(element => {
            element.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple CSS
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
                pointer-events: none;
            }

            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>

    @livewireScripts
</body>
</html>
