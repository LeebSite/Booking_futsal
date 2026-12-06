@extends('customer.customer_layout')

@section('title', 'Beranda - Andi\'s Futsal')

@section('content')
<!-- Hero Section -->
<div class="glass-effect rounded-2xl p-8 mb-8 card-hover">
    <div class="flex flex-col lg:flex-row items-center justify-between">
        <div class="lg:w-2/3 mb-6 lg:mb-0">
            <h1 class="text-4xl lg:text-5xl font-bold text-ink mb-4">
                Selamat Datang di <span class="text-zeus-500">Andi's Futsal</span>
            </h1>
            <p class="text-lg text-slate-600 mb-6 leading-relaxed">
                Nikmati pengalaman bermain futsal terbaik dengan fasilitas modern dan lapangan berkualitas tinggi.
                Booking mudah, main seru!
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="/customer/bookinglap" class="inline-flex items-center px-6 py-3 bg-zeus-500 text-white font-semibold rounded-full hover:bg-zeus-600 transition-colors duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    Booking Sekarang
                </a>
                <a href="{{ route('customer.booking.history') }}" class="inline-flex items-center px-6 py-3 bg-white text-ink font-semibold rounded-full border-2 border-slate-200 hover:border-zeus-300 hover:bg-zeus-50 transition-colors duration-200">
                    <i class="fas fa-history mr-2"></i>
                    Lihat Riwayat
                </a>
            </div>
        </div>
        <div class="lg:w-1/3 flex justify-center">
            <div class="w-64 h-64 bg-gradient-to-br from-zeus-400 to-zeus-600 rounded-full flex items-center justify-center shadow-2xl">
                <i class="fas fa-futbol text-white text-8xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glass-effect rounded-xl p-6 text-center card-hover">
        <div class="w-16 h-16 bg-zeus-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marked-alt text-zeus-500 text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Lapangan Berkualitas</h3>
        <p class="text-slate-600">Fasilitas modern dengan standar internasional</p>
    </div>

    <div class="glass-effect rounded-xl p-6 text-center card-hover">
        <div class="w-16 h-16 bg-zeus-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-clock text-zeus-500 text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Booking Mudah</h3>
        <p class="text-slate-600">Sistem reservasi online yang praktis dan cepat</p>
    </div>

    <div class="glass-effect rounded-xl p-6 text-center card-hover">
        <div class="w-16 h-16 bg-zeus-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users text-zeus-500 text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Komunitas Aktif</h3>
        <p class="text-slate-600">Bergabung dengan pemain futsal lainnya</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="glass-effect rounded-2xl p-8">
    <h2 class="text-2xl font-black tracking-tight text-ink mb-6 text-center">Aksi Cepat</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="/customer/bookinglap" class="flex flex-col items-center p-6 rounded-xl bg-gradient-to-br from-zeus-50 to-zeus-100 hover:from-zeus-100 hover:to-zeus-200 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-plus text-white"></i>
            </div>
            <span class="font-semibold text-ink">Booking Baru</span>
        </a>

        <a href="{{ route('customer.booking.history') }}" class="flex flex-col items-center p-6 rounded-xl bg-gradient-to-br from-stone-100 to-stone-200 hover:from-stone-200 hover:to-stone-300 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-ink rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-history text-white"></i>
            </div>
            <span class="font-semibold text-ink">Riwayat Booking</span>
        </a>

        <a href="{{ route('profil') }}" class="flex flex-col items-center p-6 rounded-xl bg-gradient-to-br from-zeus-50 to-zeus-100 hover:from-zeus-100 hover:to-zeus-200 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-user text-white"></i>
            </div>
            <span class="font-semibold text-ink">Profil Saya</span>
        </a>

        <a href="#" class="flex flex-col items-center p-6 rounded-xl bg-gradient-to-br from-stone-100 to-stone-200 hover:from-stone-200 hover:to-stone-300 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-ink rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-phone text-white"></i>
            </div>
            <span class="font-semibold text-ink">Hubungi Kami</span>
        </a>
    </div>
</div>
@endsection
