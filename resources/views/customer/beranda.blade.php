@extends('customer.customer_layout')

@section('title', 'Beranda - Malay Sport Centre')

@section('content')
<!-- Hero Section -->
<x-card class="p-8 mb-8">
    <div class="flex flex-col lg:flex-row items-center justify-between">
        <div class="lg:w-2/3 mb-6 lg:mb-0">
            <h1 class="text-4xl lg:text-5xl font-bold text-ink mb-4">
                Selamat Datang di <span class="text-zeus-500">Malay Sport Centre</span>
            </h1>
            <p class="text-lg text-vault-muted mb-6 leading-relaxed">
                Nikmati pengalaman bermain futsal dan badminton terbaik dengan fasilitas modern dan lapangan berkualitas tinggi.
                Booking mudah, main seru, buka 24 jam setiap hari!
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="/customer/bookinglap" class="inline-flex items-center justify-center gap-2 px-6 py-3 min-h-11 rounded-full font-semibold bg-zeus-500 text-black hover:bg-zeus-600">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    Booking Sekarang
                </a>
                <x-button href="{{ route('customer.booking.history') }}" color="primary" outline class="px-6 py-3 min-h-11 rounded-full font-semibold">
                    <i class="fas fa-history mr-2"></i>
                    Lihat Riwayat
                </x-button>
            </div>
        </div>
        <div class="lg:w-1/3 flex justify-center">
            <div class="w-64 h-64 bg-gradient-to-br from-zeus-400 to-zeus-600 rounded-full flex items-center justify-center shadow-2xl">
                <i class="fas fa-futbol text-black text-8xl"></i>
            </div>
        </div>
    </div>
</x-card>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <x-card class="p-6 text-center">
        <div class="w-16 h-16 bg-vault-section rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marked-alt text-vault-volt text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Lapangan Berkualitas</h3>
        <p class="text-vault-muted">Fasilitas modern dengan standar internasional</p>
    </x-card>

    <x-card class="p-6 text-center">
        <div class="w-16 h-16 bg-vault-section rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-clock text-vault-volt text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Booking Mudah</h3>
        <p class="text-vault-muted">Sistem reservasi online yang praktis dan cepat</p>
    </x-card>

    <x-card class="p-6 text-center">
        <div class="w-16 h-16 bg-vault-section rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users text-vault-volt text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-ink mb-2">Komunitas Aktif</h3>
        <p class="text-vault-muted">Bergabung dengan pemain futsal dan badminton lainnya</p>
    </x-card>
</div>

<!-- Quick Actions -->
<x-card class="p-8">
    <h2 class="text-2xl font-black tracking-tight text-ink mb-6 text-center">Aksi Cepat</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="/customer/bookinglap" class="flex flex-col items-center p-6 rounded-xl bg-vault-surface border border-vault-border hover:border-zeus-500 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-plus text-black"></i>
            </div>
            <span class="font-semibold text-vault-text">Booking Baru</span>
        </a>

        <a href="{{ route('customer.booking.history') }}" class="flex flex-col items-center p-6 rounded-xl bg-vault-surface border border-vault-border hover:border-zeus-500 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-history text-black"></i>
            </div>
            <span class="font-semibold text-vault-text">Riwayat Booking</span>
        </a>

        <a href="{{ route('profil') }}" class="flex flex-col items-center p-6 rounded-xl bg-vault-surface border border-vault-border hover:border-zeus-500 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-user text-black"></i>
            </div>
            <span class="font-semibold text-vault-text">Profil Saya</span>
        </a>

        <a href="https://wa.me/6281263333602" target="_blank" rel="noopener" class="flex flex-col items-center p-6 rounded-xl bg-vault-surface border border-vault-border hover:border-zeus-500 transition-all duration-200 card-hover">
            <div class="w-12 h-12 bg-zeus-500 rounded-lg flex items-center justify-center mb-3">
                <i class="fas fa-phone text-black"></i>
            </div>
            <span class="font-semibold text-vault-text">Hubungi Kami</span>
        </a>
    </div>
</x-card>
@endsection
