<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Malay Sport Centre</title>
    <meta name="description" content="Masuk ke akun Malay Sport Centre Anda dan booking lapangan futsal atau badminton selanjutnya.">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    <!-- Tailwind CSS with custom config -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- TallStackUI v2 + Livewire 3 (Alpine berasal dari @livewireScripts). --}}
    <tallstackui:script />
    @livewireStyles

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Aspekta', 'Inter', system-ui, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0A2622 0%, #060A0A 72%, #191C1A 100%); }
        .floating { animation: float 6s ease-in-out infinite; }
        .floating-delayed { animation: float 6s ease-in-out infinite; animation-delay: -3s; }
        .floating-delayed-2 { animation: float 6s ease-in-out infinite; animation-delay: -1.5s; }
    </style>
</head>
<body class="min-h-screen bg-vault-background font-body text-vault-text">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />

    {{-- Latar glow blur memenuhi SELURUH halaman (bukan cuma panel
         kiri): lapisan fixed di belakang konten, dengan gradien +
         blob blur yang tersebar ke kanan juga. --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 gradient-bg"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-10 h-72 w-72 rounded-full bg-white mix-blend-multiply blur-xl animate-pulse-slow floating"></div>
            <div class="absolute top-1/3 right-1/4 h-72 w-72 rounded-full bg-primary-200 mix-blend-multiply blur-xl animate-pulse-slow floating-delayed"></div>
            <div class="absolute bottom-10 right-10 h-72 w-72 rounded-full bg-primary-300 mix-blend-multiply blur-xl animate-pulse-slow floating-delayed-2"></div>
            <div class="absolute -bottom-8 left-1/3 h-72 w-72 rounded-full bg-primary-200 mix-blend-multiply blur-xl animate-pulse-slow floating"></div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 flex min-h-screen">
        <!-- Left Side - Brand & Info (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <!-- Background with gradient -->
            <div class="absolute inset-0 gradient-bg"></div>

            <!-- Animated background elements -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-20 left-10 w-72 h-72 bg-white rounded-full mix-blend-multiply filter blur-xl animate-pulse-slow floating"></div>
                <div class="absolute top-40 right-10 w-72 h-72 bg-primary-200 rounded-full mix-blend-multiply filter blur-xl animate-pulse-slow floating-delayed"></div>
                <div class="absolute -bottom-8 left-20 w-72 h-72 bg-primary-300 rounded-full mix-blend-multiply filter blur-xl animate-pulse-slow floating-delayed-2"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center items-center h-full p-8 text-white text-center">
                <!-- Logo -->
                <div class="mb-8">
                    <div class="w-16 h-16 bg-primary-500/20 backdrop-blur-sm rounded-xl flex items-center justify-center mx-auto mb-3 border border-primary-500/30">
                        <i class="fas fa-futbol text-white text-2xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold mb-2">
                        Malay Sport Centre
                    </h1>
                    <p class="text-base text-white/90 font-medium mb-2">Pusat Olahraga Terpadu 24 Jam</p>
                    <p class="text-sm text-white/70 max-w-xs mx-auto leading-relaxed">
                        Lapangan futsal dan badminton indoor dengan fasilitas modern, buka 24 jam setiap hari di Panam, Pekanbaru
                    </p>
                </div>

                <!-- Features -->
                <div class="space-y-3 max-w-xs">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-trophy text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Futsal &amp; Badminton</h3>
                            <p class="text-white/70 text-xs">6 lapangan indoor</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Buka 24 Jam</h3>
                            <p class="text-white/70 text-xs">Booking kapan saja</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-users text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Komunitas</h3>
                            <p class="text-white/70 text-xs">Komunitas olahraga Panam</p>
                        </div>
                    </div>
                </div>

                <!-- Back to Home -->
                <div class="mt-6">
                    <a href="/" class="inline-flex min-h-11 items-center px-3 py-1.5 bg-white/20 backdrop-blur-sm text-white font-medium text-xs rounded-md border border-white/30 hover:bg-white/30 transition-all duration-300 group">
                        <i class="fas fa-arrow-left mr-1.5 text-xs group-hover:-translate-x-1 transition-transform duration-200"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-4 lg:p-12 relative">
            <!-- Mobile Navigation -->
            <div class="lg:hidden absolute top-4 left-4 z-20">
                <a href="/" class="flex min-h-11 items-center space-x-2 group">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-futbol text-black text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold bg-gradient-to-r from-primary-400 to-primary-300 bg-clip-text text-transparent">
                            Malay Sport Centre
                        </h1>
                    </div>
                </a>
            </div>

            <!-- Login Card -->
            <div class="w-full max-w-md relative z-10">
                <div class="w-full rounded-lg border border-vault-border bg-vault-surface p-8 animate-fade-in shadow-md">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center mx-auto mb-2 shadow-lg lg:hidden">
                            <i class="fas fa-sign-in-alt text-black text-sm"></i>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-white mb-1">Selamat Datang Kembali</h2>
                        <p class="text-vault-muted text-xs">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    {{-- Pesan sukses (mis. setelah register) --}}
                    @if (session('success'))
                        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-4" />
                    @endif

                    {{-- Error login (key `loginError` dari AuthController) --}}
                    @if ($errors->has('loginError'))
                        <x-alert title="Gagal masuk" :text="$errors->first('loginError')" color="red" class="mb-4" />
                    @endif

                    <!-- Login Form -->
                    {{-- Input di sini native (bukan <x-input>/<x-password>):
                         <x-password> merender input dengan type yang diikat
                         Alpine (:type="!show ? 'password' : 'text'") dan
                         fallback statisnya type="text" — kalau JS
                         TallStackUI/Alpine tidak jalan, kata sandi tampil
                         plaintext. Input native type="password" selalu
                         tersembunyi secara default, dengan toggle
                         lihat/sembunyikan vanilla JS. Semua field dan
                         tombol di kartu ini seragam: tinggi h-12,
                         radius rounded-lg, teks text-sm. --}}
                    <form id="login-form" class="space-y-4" action="{{ route('autentic') }}" method="POST">
                        @csrf

                        <div>
                            <label for="username" class="mb-1 block text-sm font-medium text-vault-text">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username Anda" autocomplete="username" required
                                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                        </div>

                        <div>
                            <label for="password" class="mb-1 block text-sm font-medium text-vault-text">Kata Sandi</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi Anda" autocomplete="current-password" required
                                       class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 pr-11 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                                <button type="button" class="absolute inset-y-0 right-0 flex h-12 w-11 items-center justify-center text-vault-muted hover:text-vault-text" data-password-toggle="password" aria-label="Lihat atau sembunyikan kata sandi">
                                    <i class="fas fa-eye text-sm" data-password-icon-show></i>
                                    <i class="fas fa-eye-slash hidden text-sm" data-password-icon-hide></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-zeus-500 text-sm font-semibold text-black hover:bg-zeus-600">
                            <i class="fas fa-sign-in-alt text-xs"></i>
                            Masuk
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="my-4">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-vault-border"></div>
                            </div>
                            <div class="relative flex justify-center text-xs">
                                <span class="px-2 bg-vault-surface text-vault-muted font-medium">Atau lanjutkan dengan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Google Login Button -->
                    <button
                        type="button"
                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg border border-vault-border bg-vault-surface text-sm font-medium text-vault-text shadow-sm transition-all duration-200 hover:bg-primary-900/30 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-vault-background"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Masuk dengan Google
                    </button>

                    <!-- Register Link -->
                    <div class="mt-4 text-center">
                        <p class="text-xs text-vault-muted mb-2">Belum punya akun?</p>
                        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center px-2 text-sm text-zeus-500 hover:text-zeus-400 font-medium hover:underline transition-colors duration-200">
                            Buat Akun Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewireScripts

    <!-- Scripts -->
    <script>
        // Toggle lihat/sembunyikan kata sandi (vanilla JS; default tersembunyi).
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-password-toggle'));
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                var iconShow = btn.querySelector('[data-password-icon-show]');
                var iconHide = btn.querySelector('[data-password-icon-hide]');
                if (iconShow) iconShow.classList.toggle('hidden', show);
                if (iconHide) iconHide.classList.toggle('hidden', !show);
            });
        });

        // Disable the login button and block duplicate form submissions.
        (function() {
            const form = document.getElementById('login-form');
            const submitBtn = form?.querySelector('button[type="submit"]');

            if (form && submitBtn) {
                let submitting = false;

                form.addEventListener('submit', function(event) {
                    if (submitting) {
                        event.preventDefault();
                        return;
                    }

                    submitting = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
                    submitBtn.disabled = true;
                });
            }
        })();
    </script>
</body>
</html>
