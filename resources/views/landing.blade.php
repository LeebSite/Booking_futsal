<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Andi's Futsal - Pengalaman Futsal Premium di Pekanbaru</title>
    <meta name="description" content="Rasakan lapangan futsal terbaik di Pekanbaru. Booking permainan Anda hari ini di Andi's Futsal - tempat para juara dibentuk.">

    <!-- Tailwind CSS with custom config (token Zeus — sama seperti tailwind.config.js) -->
    <script src="https://cdn.tailwindcss.com"></script>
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
                    },
                    fontFamily: {
                        'display': ['Inter', 'system-ui', 'sans-serif'],
                        'body': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'bounce-slow': 'bounce 2s infinite',
                        'pulse-slow': 'pulse 3s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* Coretan pink di bawah satu kata headline */
        .scribble {
            position: relative;
            display: inline-block;
            color: #EC2E7B;
            white-space: nowrap;
        }

        .scribble::after {
            content: '';
            position: absolute;
            left: -2%;
            right: -2%;
            bottom: -0.08em;
            height: 0.18em;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 12' preserveAspectRatio='none'%3E%3Cpath d='M2 9 C 40 2, 80 11, 120 6 S 180 3, 198 8' fill='none' stroke='%23EC2E7B' stroke-width='4' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }

        .glass-effect {
            background: rgba(250, 246, 239, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(17, 17, 17, 0.08);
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
<body class="min-h-screen bg-cream font-body text-ink">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-zeus-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-futbol text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black tracking-tight text-ink">
                                Andi's Futsal
                            </h1>
                            <p class="text-xs text-slate-500 font-medium">Pengalaman Premium</p>
                        </div>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-ink hover:text-zeus-600 font-medium transition-colors duration-200">Beranda</a>
                    <a href="#features" class="text-ink hover:text-zeus-600 font-medium transition-colors duration-200">Fitur</a>
                    <a href="#info" class="text-ink hover:text-zeus-600 font-medium transition-colors duration-200">Info</a>
                    <a href="#contact" class="text-ink hover:text-zeus-600 font-medium transition-colors duration-200">Kontak</a>
                </div>

                <!-- CTA Buttons -->
                <div class="flex items-center space-x-4">
                    <a href="/login" class="hidden sm:inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-ink hover:bg-black rounded-full shadow-lg transition-all duration-200 hover-lift">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </a>
                    <a href="/register" class="inline-flex items-center px-6 py-2.5 text-sm font-semibold text-white bg-zeus-500 hover:bg-zeus-600 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 hover-lift">
                        <i class="fas fa-user-plus mr-2"></i>
                        Booking Sekarang
                    </a>

                    <!-- Mobile menu button -->
                    <button class="md:hidden p-2 rounded-lg text-ink hover:text-zeus-600 hover:bg-zeus-50 transition-colors duration-200" id="mobile-menu-btn">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden hidden bg-cream/95 backdrop-blur-lg border-t border-zeus-100" id="mobile-menu">
            <div class="px-4 py-6 space-y-4">
                <a href="#home" class="block text-ink hover:text-zeus-600 font-medium py-2">Beranda</a>
                <a href="#features" class="block text-ink hover:text-zeus-600 font-medium py-2">Fitur</a>
                <a href="#info" class="block text-ink hover:text-zeus-600 font-medium py-2">Info</a>
                <a href="#contact" class="block text-ink hover:text-zeus-600 font-medium py-2">Kontak</a>
                <div class="pt-4 border-t border-zeus-100">
                    <a href="/login" class="block w-full text-center px-4 py-2.5 text-white bg-ink rounded-full mb-2 font-semibold">Masuk</a>
                    <a href="/register" class="block w-full text-center px-4 py-2.5 text-white bg-zeus-500 rounded-full font-semibold">Booking Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Decorative shapes (Zeus) -->
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-28 left-[6%] w-72 h-72 bg-zeus-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60"></div>
            <div class="absolute bottom-10 right-[4%] w-80 h-80 bg-zeus-50 rounded-full mix-blend-multiply filter blur-3xl opacity-80"></div>
            <svg class="absolute top-32 right-[12%] w-8 h-8 text-zeus-500 floating" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0 L14.2 9.8 L24 12 L14.2 14.2 L12 24 L9.8 14.2 L0 12 L9.8 9.8 Z"/></svg>
            <svg class="absolute bottom-40 left-[8%] w-10 h-10 text-zeus-400 floating" style="animation-delay: -2s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M4 4 L20 20 M20 4 L4 20"/></svg>
            <svg class="absolute top-1/2 right-[6%] w-6 h-6 text-zeus-300 floating hidden lg:block" style="animation-delay: -4s" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3"/></svg>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="animate-fade-in">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 bg-zeus-50 border border-zeus-100 rounded-full text-zeus-700 text-sm font-medium mb-8">
                    <i class="fas fa-star text-zeus-500 mr-2"></i>
                    Pengalaman Futsal Premium di Pekanbaru
                </div>

                <!-- Main heading -->
                <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-black tracking-tight text-ink mb-6">
                    <span class="block animate-slide-up">Main Futsal,</span>
                    <span class="block animate-slide-up" style="animation-delay: 0.2s">
                        Makin <span class="scribble">Seru.</span>
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-slate-600 max-w-4xl mx-auto mb-12 leading-relaxed animate-slide-up" style="animation-delay: 0.4s">
                    Rasakan destinasi futsal terbaik di Pekanbaru. Lapangan premium, fasilitas profesional, dan momen tak terlupakan menanti Anda.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-slide-up" style="animation-delay: 0.6s">
                    <a href="/register" class="group inline-flex items-center px-8 py-4 bg-zeus-500 text-white font-semibold rounded-full shadow-xl hover:bg-zeus-600 hover:shadow-2xl transition-all duration-300 hover-lift">
                        <i class="fas fa-calendar-plus mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        Booking Sekarang
                    </a>
                    <a href="#features" class="group inline-flex items-center px-8 py-4 bg-ink text-white font-semibold rounded-full shadow-xl hover:bg-black transition-all duration-300 hover-lift">
                        <i class="fas fa-play mr-3 group-hover:translate-x-1 transition-transform duration-200"></i>
                        Jelajahi Fitur
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-20 animate-slide-up" style="animation-delay: 0.8s">
                    <div class="text-center floating">
                        <div class="text-3xl md:text-4xl font-black text-ink mb-2" data-count="500">0+</div>
                        <div class="text-slate-500 text-sm uppercase tracking-wider">Pemain Senang</div>
                    </div>
                    <div class="text-center floating" style="animation-delay: 0.5s">
                        <div class="text-3xl md:text-4xl font-black text-ink mb-2">24/7</div>
                        <div class="text-slate-500 text-sm uppercase tracking-wider">Tersedia</div>
                    </div>
                    <div class="text-center floating" style="animation-delay: 1s">
                        <div class="text-3xl md:text-4xl font-black text-ink mb-2">5★</div>
                        <div class="text-slate-500 text-sm uppercase tracking-wider">Rating</div>
                    </div>
                    <div class="text-center floating" style="animation-delay: 1.5s">
                        <div class="text-3xl md:text-4xl font-black text-ink mb-2" data-count="3">0</div>
                        <div class="text-slate-500 text-sm uppercase tracking-wider">Lapangan Premium</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce-slow">
            <a href="#features" class="text-zeus-500 hover:text-zeus-600 transition-colors duration-200">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-20">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-ink mb-6">
                    Mengapa Pilih <span class="text-zeus-500">Andi's Futsal?</span>
                </h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Rasakan fasilitas futsal premium dengan amenitas kelas dunia yang dirancang untuk para juara
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift card-hover loading">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-trophy text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Lapangan Premium</h3>
                    <p class="text-slate-600 leading-relaxed">Lapangan rumput sintetis kelas profesional dengan sistem drainase dan pencahayaan optimal untuk pengalaman bermain yang sempurna.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift card-hover loading">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Tersedia 24/7</h3>
                    <p class="text-slate-600 leading-relaxed">Booking permainan Anda kapan saja dengan jam operasional diperpanjang dari jam 7 pagi hingga tengah malam, 7 hari seminggu.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-ink rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Booking Mudah</h3>
                    <p class="text-slate-600 leading-relaxed">Sistem booking online yang sederhana dengan konfirmasi instan dan opsi pembayaran fleksibel untuk kemudahan Anda.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-ink rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Komunitas</h3>
                    <p class="text-slate-600 leading-relaxed">Bergabunglah dengan komunitas futsal yang dinamis dengan turnamen reguler, liga, dan acara sosial untuk semua tingkat keahlian.</p>
                </div>

                <!-- Feature 5 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Keamanan Utama</h3>
                    <p class="text-slate-600 leading-relaxed">Langkah keamanan komprehensif dengan fasilitas P3K, sistem keamanan, dan perawatan peralatan rutin.</p>
                </div>

                <!-- Feature 6 -->
                <div class="group p-8 bg-cream rounded-2xl border border-slate-200 hover:border-zeus-300 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="w-16 h-16 bg-ink rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Layanan Premium</h3>
                    <p class="text-slate-600 leading-relaxed">Layanan pelanggan yang luar biasa dengan staf profesional, fasilitas bersih, dan amenitas gratis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section id="info" class="py-24 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-ink mb-6">
                    Kunjungi <span class="text-zeus-500">Lokasi Kami</span>
                </h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Temukan kami di jantung Pekanbaru dengan akses mudah dan parkir yang luas
                </p>
            </div>

            <!-- Info Cards -->
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <!-- Location Card -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-slate-200">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Lokasi</h3>
                    <p class="text-slate-600 leading-relaxed mb-4">
                        Jl. Kamboja belakang gedung putih, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28292
                    </p>
                    <a href="https://maps.app.goo.gl/wps5tGj4hJPZDFpN8" target="_blank" class="inline-flex items-center text-zeus-600 hover:text-zeus-700 font-medium">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        Lihat di Maps
                    </a>
                </div>

                <!-- Hours Card -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-slate-200">
                    <div class="w-16 h-16 bg-ink rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Jam Operasional</h3>
                    <div class="space-y-2 text-slate-600">
                        <div class="flex justify-between">
                            <span>Senin - Minggu</span>
                            <span class="font-medium">07:00 - 00:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Jam Sibuk</span>
                            <span class="font-medium">18:00 - 22:00</span>
                        </div>
                    </div>
                </div>

                <!-- Contact Card -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-slate-200">
                    <div class="w-16 h-16 bg-zeus-500 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-phone text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-ink mb-4">Hubungi Kami</h3>
                    <div class="space-y-3 text-slate-600">
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt text-zeus-500 mr-3"></i>
                            <span>0822-8940-2962</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <span>0853-5577-1800</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-ink mb-6">
                    Apa Kata <span class="text-zeus-500">Pemain Kami</span>
                </h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Bergabunglah dengan ratusan pemain yang puas yang telah menjadikan Andi's Futsal sebagai destinasi favorit mereka
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-cream p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-slate-600 mb-6 italic">
                        "Lapangan terbaik di Pekanbaru! Rumput sintetis berkualitas tinggi dan fasilitas yang sangat bersih. Tim kami selalu booking di sini."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-zeus-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                            R
                        </div>
                        <div>
                            <h4 class="font-semibold text-ink">Rizky Pratama</h4>
                            <p class="text-slate-500 text-sm">Team Captain, FC Pekanbaru</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-cream p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-slate-600 mb-6 italic">
                        "Sistem booking online sangat mudah dan pelayanannya excellent. Staffnya ramah dan profesional. Highly recommended!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-zeus-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                            A
                        </div>
                        <div>
                            <h4 class="font-semibold text-ink">Ahmad Fauzi</h4>
                            <p class="text-slate-500 text-sm">Regular Player</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-cream p-8 rounded-2xl border border-slate-200 hover:shadow-xl transition-all duration-300 hover-lift">
                    <div class="flex items-center mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-slate-600 mb-6 italic">
                        "Tempat futsal favorit keluarga! Anak-anak suka main di sini karena lapangannya aman dan nyaman. Parkir juga luas."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-ink rounded-full flex items-center justify-center text-white font-bold mr-4">
                            S
                        </div>
                        <div>
                            <h4 class="font-semibold text-ink">Sari Indah</h4>
                            <p class="text-slate-500 text-sm">Family Player</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Preview Section -->
    <section class="py-24 bg-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-ink mb-6">
                    Affordable <span class="text-zeus-500">Pricing</span>
                </h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Competitive rates for premium facilities. Book now and save with our special packages
                </p>
            </div>

            <!-- Pricing Cards -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Regular Hours -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-slate-200">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-ink mb-2">Regular Hours</h3>
                        <p class="text-slate-600">07:00 - 18:00</p>
                        <div class="mt-6">
                            <span class="text-4xl font-black text-zeus-600">Rp 80K</span>
                            <span class="text-slate-500">/hour</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Premium synthetic grass</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Professional lighting</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Free parking</span>
                        </li>
                    </ul>
                    <a href="/register" class="w-full bg-zeus-500 text-white py-3 rounded-full font-semibold hover:bg-zeus-600 transition-colors duration-200 block text-center">
                        Book Now
                    </a>
                </div>

                <!-- Peak Hours -->
                <div class="bg-ink rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover-lift border-2 border-ink relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-zeus-500 text-white px-4 py-1 rounded-full text-sm font-bold">POPULAR</span>
                    </div>
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-white mb-2">Peak Hours</h3>
                        <p class="text-slate-300">18:00 - 22:00</p>
                        <div class="mt-6">
                            <span class="text-4xl font-black text-white">Rp 120K</span>
                            <span class="text-slate-300">/hour</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-300 mr-3"></i>
                            <span class="text-white">Premium synthetic grass</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-300 mr-3"></i>
                            <span class="text-white">Professional lighting</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-300 mr-3"></i>
                            <span class="text-white">Free parking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-300 mr-3"></i>
                            <span class="text-white">Priority booking</span>
                        </li>
                    </ul>
                    <a href="/register" class="w-full bg-white text-ink py-3 rounded-full font-semibold hover:bg-zeus-50 transition-colors duration-200 block text-center">
                        Book Now
                    </a>
                </div>

                <!-- Night Hours -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover-lift border border-slate-200">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-ink mb-2">Night Hours</h3>
                        <p class="text-slate-600">22:00 - 00:00</p>
                        <div class="mt-6">
                            <span class="text-4xl font-black text-zeus-600">Rp 100K</span>
                            <span class="text-slate-500">/hour</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Premium synthetic grass</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Professional lighting</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Free parking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-zeus-500 mr-3"></i>
                            <span class="text-slate-600">Night atmosphere</span>
                        </li>
                    </ul>
                    <a href="/register" class="w-full bg-zeus-500 text-white py-3 rounded-full font-semibold hover:bg-zeus-600 transition-colors duration-200 block text-center">
                        Book Now
                    </a>
                </div>
            </div>

            <!-- Special Offer -->
            <div class="mt-16 text-center">
                <div class="inline-flex items-center px-6 py-3 bg-zeus-50 border border-zeus-100 text-zeus-700 rounded-full font-semibold">
                    <i class="fas fa-fire mr-2 text-zeus-500"></i>
                    Special Offer: Book 5 hours, get 1 hour FREE!
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="py-24 bg-ink relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23EC2E7B" fill-opacity="0.35"><circle cx="30" cy="30" r="4"/></g></svg>'); background-size: 60px 60px;"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-4xl md:text-5xl font-black tracking-tight text-white mb-6">
                Ready to Play?
            </h2>
            <p class="text-xl text-white/80 mb-12 max-w-2xl mx-auto">
                Join thousands of players who have made Andi's Futsal their home court. Book your game today and experience the difference.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/register" class="group inline-flex items-center px-8 py-4 bg-zeus-500 text-white font-bold rounded-full shadow-2xl hover:bg-zeus-600 transition-all duration-300 hover-lift">
                    <i class="fas fa-rocket mr-3 group-hover:translate-x-1 transition-transform duration-200"></i>
                    Start Playing Today
                </a>
                <a href="tel:+6282289402962" class="group inline-flex items-center px-8 py-4 bg-white/10 text-white font-semibold rounded-full border-2 border-white/30 backdrop-blur-sm hover:bg-white/20 transition-all duration-300 hover-lift">
                    <i class="fas fa-phone mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    Call Now
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-zeus-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-futbol text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black tracking-tight">Andi's Futsal</h3>
                            <p class="text-slate-400 text-sm">Premium Experience</p>
                        </div>
                    </div>
                    <p class="text-slate-300 mb-6 max-w-md">
                        The premier futsal destination in Pekanbaru, offering world-class facilities and unforgettable experiences for players of all levels.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-zeus-500 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-zeus-500 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-zeus-500 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-zeus-500 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-slate-300 hover:text-zeus-400 transition-colors duration-200">Home</a></li>
                        <li><a href="#features" class="text-slate-300 hover:text-zeus-400 transition-colors duration-200">Features</a></li>
                        <li><a href="#info" class="text-slate-300 hover:text-zeus-400 transition-colors duration-200">Location</a></li>
                        <li><a href="/login" class="text-slate-300 hover:text-zeus-400 transition-colors duration-200">Sign In</a></li>
                        <li><a href="/register" class="text-slate-300 hover:text-zeus-400 transition-colors duration-200">Register</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Contact</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-zeus-500 mr-3 mt-1"></i>
                            <span class="text-slate-300 text-sm">Jl. Kamboja belakang gedung putih, Simpang Baru, Tampan, Pekanbaru</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-zeus-500 mr-3"></i>
                            <span class="text-slate-300">0822-8940-2962</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-zeus-500 mr-3"></i>
                            <span class="text-slate-300">0853-5577-1800</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-zeus-500 mr-3"></i>
                            <span class="text-slate-300">07:00 - 00:00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-slate-400 text-sm">
                    © 2024 Andi's Futsal. All rights reserved.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-slate-400 hover:text-zeus-400 text-sm transition-colors duration-200">Privacy Policy</a>
                    <a href="#" class="text-slate-400 hover:text-zeus-400 text-sm transition-colors duration-200">Terms of Service</a>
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
            initializeScrollEffects();
            initializeCounters();
        });

        // Navigation functionality
        function initializeNavigation() {
            const navbar = document.getElementById('navbar');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            // Navbar scroll effect with smooth transition
            let ticking = false;
            function updateNavbar() {
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-cream/95', 'backdrop-blur-lg', 'shadow-lg');
                    navbar.classList.remove('bg-transparent');
                } else {
                    navbar.classList.remove('bg-cream/95', 'backdrop-blur-lg', 'shadow-lg');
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

            // Mobile menu toggle with animation
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-bars');
                    icon.classList.toggle('fa-times');
                });
            }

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

                        // Close mobile menu if open
                        if (mobileMenu) {
                            mobileMenu.classList.add('hidden');
                            const icon = mobileMenuBtn.querySelector('i');
                            icon.classList.add('fa-bars');
                            icon.classList.remove('fa-times');
                        }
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

        // Scroll effects
        function initializeScrollEffects() {
            let ticking = false;

            function updateScrollEffects() {
                const scrolled = window.pageYOffset;

                // Parallax effect for hero background
                const hero = document.querySelector('#home');
                if (hero) {
                    const speed = scrolled * 0.3;
                    hero.style.transform = `translateY(${speed}px)`;
                }

                // Floating elements
                const floatingElements = document.querySelectorAll('.floating');
                floatingElements.forEach((element, index) => {
                    const speed = (scrolled * (0.1 + index * 0.05));
                    element.style.transform = `translateY(${speed}px)`;
                });

                ticking = false;
            }

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    requestAnimationFrame(updateScrollEffects);
                    ticking = true;
                }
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
                    card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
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
</body>
</html>
