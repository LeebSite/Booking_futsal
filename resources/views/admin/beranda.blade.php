@extends('admin.admin_layout')

@section('title', 'Dashboard Admin - Malay Sport Centre')
@section('header', 'Dashboard')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-semibold text-vault-text">Sales Overview</h2>
            <p class="text-vault-muted mt-1">Ringkasan penjualan dan aktivitas hari ini</p>
        </div>
        <div class="flex items-center space-x-3">
            <select class="border border-vault-border bg-vault-surface text-vault-text rounded-lg px-3 py-2 min-h-11 text-sm focus:outline-none focus:ring-2 focus:ring-zeus-500">
                <option>March 2023</option>
                <option>April 2023</option>
                <option>May 2023</option>
            </select>
            <button class="inline-flex items-center justify-center min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
                Download
            </button>
        </div>
    </div>
</div>

<!-- Stat Cards (data asli dari $stats, bukan hardcode) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <x-card class="p-4">
        <p class="text-sm text-vault-muted">Booking Hari Ini</p>
        <p class="text-2xl font-bold text-vault-text">{{ $stats['bookings_today'] }}</p>
    </x-card>
    <x-card class="p-4">
        <p class="text-sm text-vault-muted">Menunggu Konfirmasi</p>
        <p class="text-2xl font-bold text-amber-400">{{ $stats['pending_bookings'] }}</p>
    </x-card>
    <x-card class="p-4">
        <p class="text-sm text-vault-muted">Lapangan Tersedia</p>
        <p class="text-2xl font-bold text-vault-text">{{ $stats['active_courts'] }} / {{ $stats['total_courts'] }}</p>
    </x-card>
    <x-card class="p-4">
        <p class="text-sm text-vault-muted">Pendapatan Hari Ini</p>
        <p class="text-2xl font-bold text-vault-text">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
    </x-card>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Chart -->
    <div class="lg:col-span-2">
        <x-card class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-vault-text">Sales Overview</h3>
                <div class="flex items-center space-x-2">
                    <button class="inline-flex min-h-11 items-center px-2 text-sm text-vault-muted hover:text-vault-text">View all</button>
                </div>
            </div>

            <!-- Chart Area -->
            <div class="h-80 flex items-center justify-center bg-vault-surface rounded-lg">
                <div class="text-center">
                    <div class="w-16 h-16 bg-zeus-500/15 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-bar text-2xl text-zeus-500"></i>
                    </div>
                    <p class="text-vault-muted font-medium">Chart akan ditampilkan di sini</p>
                    <p class="text-sm text-vault-faint mt-1">Data penjualan dalam bentuk grafik</p>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Right Column - Stats -->
    <div class="space-y-6">
        <!-- Yearly Breakup -->
        <x-card class="p-6">
            <h3 class="text-lg font-semibold text-vault-text mb-4">Yearly Breakup</h3>
            <div class="text-center">
                <div class="text-3xl font-bold text-vault-text mb-2">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="text-vault-muted font-medium">Perubahan booking vs kemarin: {{ $stats['bookings_change'] }}%</span>
                </div>

                @php
                    $courtPct = $stats['total_courts'] > 0
                        ? round($stats['active_courts'] / $stats['total_courts'] * 100)
                        : 0;
                @endphp
                <div class="mt-6 flex justify-center">
                    <div class="w-24 h-24 bg-zeus-500/15 rounded-full flex items-center justify-center">
                        <span class="text-zeus-500 font-semibold">{{ $courtPct }}%</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-center space-x-4 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-zeus-500 rounded-full"></div>
                        <span class="text-vault-muted">Tersedia ({{ $stats['active_courts'] }})</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                        <span class="text-vault-muted">Total ({{ $stats['total_courts'] }})</span>
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Monthly Earnings -->
        <x-card class="p-6">
            <h3 class="text-lg font-semibold text-vault-text mb-4">Monthly Earnings</h3>
            <div class="text-center">
                <div class="text-3xl font-bold text-vault-text mb-2">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="text-vault-muted font-medium">Perubahan pendapatan vs kemarin: {{ $stats['revenue_change'] }}%</span>
                </div>

                <!-- Mini Chart Placeholder -->
                <div class="mt-6 h-16 bg-vault-surface rounded-lg flex items-center justify-center">
                    <span class="text-vault-faint text-sm">Mini chart</span>
                </div>
            </div>
        </x-card>
    </div>
</div>

<!-- Bottom Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
    <!-- Recent Transactions -->
    <x-card class="p-6">
        <h3 class="text-lg font-semibold text-vault-text mb-6">Recent Transactions</h3>
        <div class="space-y-4">
            @forelse($recentBookings as $booking)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-zeus-500/15 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-zeus-500"></i>
                    </div>
                    <div>
                        <p class="font-medium text-vault-text">Payment received from</p>
                        <p class="text-sm text-vault-muted">{{ $booking->pengguna->nama ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-vault-text">+Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
                    <p class="text-sm text-vault-muted">{{ $booking->created_at->format('H:i') }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <p class="text-vault-muted">Belum ada transaksi terbaru</p>
            </div>
            @endforelse
        </div>
    </x-card>

    <!-- Ringkasan Status Booking -->
    <x-card class="p-6">
        <h3 class="text-lg font-semibold text-vault-text mb-6">Ringkasan Status Booking</h3>
        <div class="space-y-4 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Menunggu konfirmasi</span>
                <span class="font-semibold">{{ $stats['pending_bookings'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Diterima hari ini</span>
                <span class="font-semibold">{{ $stats['accepted_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Ditolak hari ini</span>
                <span class="font-semibold">{{ $stats['rejected_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Pendapatan bulan ini</span>
                <span class="font-semibold">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</span>
            </div>
        </div>
    </x-card>
</div>

@endsection
