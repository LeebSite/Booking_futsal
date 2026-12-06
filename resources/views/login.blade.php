<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Andi's Futsal</title>
    <meta name="description" content="Masuk ke akun Andi's Futsal Anda dan booking permainan selanjutnya.">

    <!-- Tailwind CSS with custom config -->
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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #EC2E7B 0%, #A81650 55%, #111111 100%); }
        .floating { animation: float 6s ease-in-out infinite; }
        .floating-delayed { animation: float 6s ease-in-out infinite; animation-delay: -3s; }
        .floating-delayed-2 { animation: float 6s ease-in-out infinite; animation-delay: -1.5s; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-cream via-white to-cream font-body overflow-hidden">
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

                <!-- Features -->
                <div class="space-y-3 max-w-xs">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-trophy text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Lapangan Premium</h3>
                            <p class="text-white/70 text-xs">Fasilitas profesional</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">24/7 Tersedia</h3>
                            <p class="text-white/70 text-xs">Booking kapan saja</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-users text-white text-xs"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="font-medium text-xs">Komunitas</h3>
                            <p class="text-white/70 text-xs">500+ pemain</p>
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

        <!-- Right Side - Login Form -->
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

            <!-- Login Card -->
            <div class="w-full max-w-md relative z-10">
                <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 p-8 animate-fade-in">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center mx-auto mb-2 shadow-lg lg:hidden">
                            <i class="fas fa-sign-in-alt text-white text-sm"></i>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-1">Selamat Datang Kembali</h2>
                        <p class="text-slate-600 text-xs">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                <!-- Success Message -->
                @if (session('success'))
                <div id="alert-login-success" class="flex items-center p-4 mb-4 text-sm text-zeus-700 rounded-lg bg-zeus-50 animate-slide-up" role="alert">
                    <svg class="shrink-0 w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                    </svg>
                    <span class="sr-only">Berhasil</span>
                    <div>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-zeus-50 text-zeus-600 rounded-lg focus:ring-2 focus:ring-zeus-300 p-1.5 hover:bg-zeus-100 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-login-success" aria-label="Close">
                        <span class="sr-only">Tutup</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>
                @endif

                <!-- Login Form -->
                <form class="space-y-4" action="{{ route('autentic') }}" method="POST">
                    @csrf

                    <!-- Username Field -->
                    <div>
                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-zeus-500 focus:border-zeus-500 block w-full ps-10 p-2.5"
                                placeholder="Masukkan username Anda">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-sm"></i>
                            </div>
                            <input id="password" name="password" type="password" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-zeus-500 focus:border-zeus-500 block w-full ps-10 pe-10 p-2.5"
                                placeholder="Masukkan kata sandi Anda">
                            <button type="button" id="togglePassword" class="absolute inset-y-0 end-0 flex items-center pe-3" aria-label="Tampilkan kata sandi">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600 transition-colors duration-200 text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Error Message -->
                    @if ($errors->has('loginError'))
                    <div id="alert-login-error" class="flex items-center p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 animate-slide-up" role="alert">
                        <svg class="shrink-0 w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                        </svg>
                        <span class="sr-only">Error</span>
                        <div>
                            <span class="font-medium">{{ $errors->first('loginError') }}</span>
                        </div>
                        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-login-error" aria-label="Close">
                            <span class="sr-only">Tutup</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                        </button>
                    </div>
                    @endif

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full text-white bg-zeus-500 hover:bg-zeus-600 focus:ring-4 focus:outline-none focus:ring-zeus-200 font-semibold rounded-full text-sm px-5 py-2.5 text-center">
                        <i class="fas fa-sign-in-alt mr-1.5 text-xs"></i>
                        Masuk
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-4">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-2 bg-white text-slate-500 font-medium">Atau lanjutkan dengan</span>
                        </div>
                    </div>
                </div>

                <!-- Google Login Button -->
                <button
                    type="button"
                    class="w-full bg-white border border-slate-300 text-slate-700 font-medium py-2 px-4 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transform hover:scale-[1.02] transition-all duration-200 shadow-sm text-xs flex items-center justify-center mb-4"
                >
                    <svg class="w-4 h-4 mr-1.5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Masuk dengan Google
                </button>

                <!-- Register Link -->
                <div class="text-center">
                    <p class="text-xs text-slate-500 mb-2">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="text-xs text-primary-600 hover:text-primary-700 font-medium hover:underline transition-colors duration-200">
                        Buat Akun Baru
                    </a>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flowbite 2.5.2 (sama dengan versi di package.json) -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

    <!-- Scripts -->
    <script>
        // Initialize on DOM load
        document.addEventListener('DOMContentLoaded', function() {
            initializePasswordToggle();
            initializeFormAnimations();
            initializeRippleEffects();
        });

        // Password visibility toggle
        function initializePasswordToggle() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function () {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');

                    // Add animation
                    icon.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        icon.style.transform = 'scale(1)';
                    }, 150);
                });
            }
        }

        // Form animations
        function initializeFormAnimations() {
            const inputs = document.querySelectorAll('input');

            inputs.forEach(input => {
                // Focus animations
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });

                // Floating label effect
                input.addEventListener('input', function() {
                    if (this.value) {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
            });

            // Form submission animation
            const form = document.querySelector('form');
            const submitBtn = document.querySelector('button[type="submit"]');

            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
                    submitBtn.disabled = true;
                });
            }
        }

        // Ripple effect for buttons
        function initializeRippleEffects() {
            document.querySelectorAll('button, a').forEach(element => {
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
        }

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

            .focused {
                transform: scale(1.02);
            }

            .has-value {
                background: rgba(236, 46, 123, 0.05);
            }

            .floating-delayed-2 {
                animation: float 6s ease-in-out infinite;
                animation-delay: -1.5s;
            }
        `;
        document.head.appendChild(style);

        // Loading animation
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html>
