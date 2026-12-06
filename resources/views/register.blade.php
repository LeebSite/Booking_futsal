<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - Andi's Futsal</title>
    <meta name="description" content="Buat akun Andi's Futsal Anda dan mulai booking lapangan premium hari ini.">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    <!-- Tailwind CSS with custom config -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        display: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
                        body: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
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
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(180deg)' },
                        }
                    }
                }
            }
        }
    </script>
>>>>>>> 15f9862 (style(font): pasang Aspekta lokal dan aktifkan mode gelap)

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Aspekta', 'Inter', system-ui, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #14181D 0%, #0B0E11 55%, #0A0C0E 100%); }
        .floating { animation: float 6s ease-in-out infinite; }
        .floating-delayed { animation: float 6s ease-in-out infinite; animation-delay: -3s; }
        .floating-delayed-2 { animation: float 6s ease-in-out infinite; animation-delay: -1.5s; }

        /* Custom Scrollbar */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        .scrollbar-thumb-primary-300::-webkit-scrollbar-thumb {
            background-color: #F27AAE;
            border-radius: 3px;
        }
        .scrollbar-track-slate-100::-webkit-scrollbar-track {
            background-color: #f1f5f9;
            border-radius: 3px;
        }
        .scrollbar-thumb-primary-300::-webkit-scrollbar-thumb:hover {
            background-color: #EF4E94;
        }

        /* Mobile optimizations */
        @media (max-width: 1024px) {
            .max-h-96 {
                max-height: calc(100vh - 300px);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-vault-background font-body text-vault-text overflow-hidden">
    {{-- TallStackUI toast: dirender sekali di layout; aktif saat ada
         flash 'toast' atau pemanggilan window.$toast. Flash biasa
         tetap memakai <x-alert /> di masing-masing view. --}}
    <x-toast />
    <!-- Main Container -->
    <div class="min-h-screen flex">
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
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mx-auto mb-3 shadow-2xl">
                        <i class="fas fa-futbol text-white text-2xl"></i>
                    </div>
                    <h1 class="text-3xl font-black mb-2 text-shadow">
                        Andi's Futsal
                    </h1>
                    <p class="text-base text-white/90 font-medium mb-2">Pengalaman Premium</p>
                    <p class="text-sm text-white/70 max-w-xs mx-auto leading-relaxed">
                        Lapangan futsal profesional dengan fasilitas modern untuk pengalaman bermain terbaik
                    </p>
                </div>

                <!-- Benefits -->
                <div class="space-y-3 max-w-xs">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-plus text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Bergabung Komunitas</h3>
                            <p class="text-white/70 text-xs">Terhubung dengan 500+ pemain</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-check text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Booking Mudah</h3>
                            <p class="text-white/70 text-xs">Reservasi lapangan instan</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-star text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Akses Premium</h3>
                            <p class="text-white/70 text-xs">Benefit eksklusif member</p>
                        </div>
                    </div>
                </div>

                <!-- Back to Home -->
                <div class="mt-6">
                    <a href="/" class="inline-flex items-center px-3 py-1.5 bg-white/20 backdrop-blur-sm text-white font-medium text-xs rounded-md border border-white/30 hover:bg-white/30 transition-all duration-300 group">
                        <i class="fas fa-arrow-left mr-1.5 text-xs group-hover:-translate-x-1 transition-transform duration-200"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-4 lg:p-12 relative">
            <!-- Mobile Background -->
            <div class="lg:hidden absolute inset-0 gradient-bg opacity-5"></div>

            <!-- Mobile Navigation -->
            <div class="lg:hidden absolute top-4 left-4 z-20">
                <a href="/" class="flex items-center space-x-2 group">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-futbol text-white text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold bg-gradient-to-r from-primary-600 to-primary-800 bg-clip-text text-transparent">
                            Andi's Futsal
                        </h1>
                    </div>
                </a>
            </div>

            <!-- Register Card -->
            <div class="w-full max-w-md relative z-10">
                <x-card class="p-6 animate-fade-in max-h-screen overflow-hidden">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center mx-auto mb-2 shadow-lg lg:hidden">
                            <i class="fas fa-user-plus text-white text-sm"></i>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-1">Buat Akun</h2>
                        <p class="text-slate-600 text-xs">Bergabunglah dengan komunitas Andi's Futsal hari ini</p>
                    </div>

                    <!-- Scrollable Form Container -->
                    <div class="max-h-80 lg:max-h-96 overflow-y-auto pr-1 scrollbar-thin scrollbar-thumb-primary-300 scrollbar-track-slate-100">
                        <!-- Registration Form -->
                        <form action="{{ route('register.store') }}" method="POST" class="space-y-2.5">
                            @csrf

                            <div>
                                <x-input label="Nama Lengkap" name="nama" :value="old('nama')" placeholder="Nama lengkap Anda" required />
                                @error('nama')
                                    <p class="mt-2 text-xs text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <x-input label="Username" name="username" :value="old('username')" placeholder="Username Anda" required />
                                @error('username')
                                    <p class="mt-2 text-xs text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <x-input label="Alamat Email" type="email" name="email" :value="old('email')" placeholder="email@contoh.com" required />
                                @error('email')
                                    <p class="mt-2 text-xs text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <div>
                                    <x-input label="Nomor Telepon" name="no_hp" :value="old('no_hp')" placeholder="08xxxxxxxxxx" required />
                                    @error('no_hp')
                                        <p class="mt-2 text-xs text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                                <div>
                                    <x-input label="Tanggal Lahir" type="date" name="tanggal_lahir" :value="old('tanggal_lahir')" required />
                                    @error('tanggal_lahir')
                                        <p class="mt-2 text-xs text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Fields Row -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <div>
                                    {{-- <x-password /> membawa toggle lihat/sembunyikan sendiri. --}}
                                    <x-password label="Kata Sandi" name="password" placeholder="Kata sandi" required />
                                    @error('password')
                                        <p class="mt-2 text-xs text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                                <div>
                                    <x-password label="Konfirmasi Kata Sandi" name="password_confirmation" placeholder="Konfirmasi" required />
                                </div>
                            </div>

                            <p class="text-xs text-slate-500">Kata sandi minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.</p>

                            <!-- Submit Button -->
                            <x-button type="submit" color="primary" class="w-full py-2.5 rounded-full font-semibold">
                                <i class="fas fa-user-plus mr-1.5 text-xs"></i>
                                Buat Akun
                            </x-button>

                            <!-- Divider -->
                            <div class="my-3">
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-slate-200"></div>
                                    </div>
                                    <div class="relative flex justify-center text-xs">
                                        <span class="px-2 bg-white text-slate-500 font-medium">Atau lanjutkan dengan</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Google Register Button -->
                            <button
                                type="button"
                                class="w-full bg-white border border-slate-300 text-slate-700 font-medium py-2 px-4 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transform hover:scale-[1.02] transition-all duration-200 shadow-sm text-xs flex items-center justify-center"
                            >
                                <svg class="w-4 h-4 mr-1.5" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                                Daftar dengan Google
                            </button>
                        </form>
                    </div>

                    <!-- Fixed Bottom Section -->
                    <div class="mt-3 pt-3 border-t border-slate-200">
                        <!-- Login Link -->
                        <div class="text-center">
                            <p class="text-xs text-slate-500 mb-1">Sudah punya akun?</p>
                            <a href="{{ route('login') }}" class="text-xs text-primary-600 hover:text-primary-700 font-medium hover:underline transition-colors duration-200">
                                Masuk Sekarang
                            </a>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    </div>

    @livewireScripts

    <!-- Scripts -->
    <script>
        // Animasi tombol submit saat form dikirim. Script lama (toggle
        // password, strength meter, ripple) sudah tidak dipakai: toggle
        // dibawa <x-password />, dan fungsi strength meter lama menarget
        // elemen yang tidak ada di markup.
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = document.querySelector('button[type="submit"]');

            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Membuat Akun...';
                    submitBtn.disabled = true;
                });
            }
        });
    </script>
</body>
</html>
