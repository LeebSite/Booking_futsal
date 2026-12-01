@extends('admin.admin_layout')

@section('title', 'Dashboard Admin - Andi\'s Futsal')
@section('header', 'Dashboard')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-semibold text-gray-900">Sales Overview</h2>
            <p class="text-gray-600 mt-1">Ringkasan penjualan dan aktivitas hari ini</p>
        </div>
        <div class="flex items-center space-x-3">
            <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option>March 2023</option>
                <option>April 2023</option>
                <option>May 2023</option>
            </select>
            <button class="bg-primary-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">
                Download
            </button>
        </div>
    </div>
</div>

<!-- Stat Cards (data asli dari $stats, bukan hardcode) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-lg card-shadow p-4">
        <p class="text-sm text-gray-500">Booking Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['bookings_today'] }}</p>
    </div>
    <div class="bg-white rounded-lg card-shadow p-4">
        <p class="text-sm text-gray-500">Menunggu Konfirmasi</p>
        <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_bookings'] }}</p>
    </div>
    <div class="bg-white rounded-lg card-shadow p-4">
        <p class="text-sm text-gray-500">Lapangan Tersedia</p>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['active_courts'] }} / {{ $stats['total_courts'] }}</p>
    </div>
    <div class="bg-white rounded-lg card-shadow p-4">
        <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Chart -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg card-shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Sales Overview</h3>
                <div class="flex items-center space-x-2">
                    <button class="text-sm text-gray-500 hover:text-gray-700">View all</button>
                </div>
            </div>

            <!-- Chart Area -->
            <div class="h-80 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-bar text-2xl text-primary-600"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Chart akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-400 mt-1">Data penjualan dalam bentuk grafik</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Stats -->
    <div class="space-y-6">
        <!-- Yearly Breakup -->
        <div class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Yearly Breakup</h3>
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="text-gray-600 font-medium">Perubahan booking vs kemarin: {{ $stats['bookings_change'] }}%</span>
                </div>

                @php
                    $courtPct = $stats['total_courts'] > 0
                        ? round($stats['active_courts'] / $stats['total_courts'] * 100)
                        : 0;
                @endphp
                <div class="mt-6 flex justify-center">
                    <div class="w-24 h-24 bg-primary-100 rounded-full flex items-center justify-center">
                        <span class="text-primary-600 font-semibold">{{ $courtPct }}%</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-center space-x-4 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-primary-500 rounded-full"></div>
                        <span class="text-gray-600">Tersedia ({{ $stats['active_courts'] }})</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                        <span class="text-gray-600">Total ({{ $stats['total_courts'] }})</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Earnings -->
        <div class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Monthly Earnings</h3>
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="text-gray-600 font-medium">Perubahan pendapatan vs kemarin: {{ $stats['revenue_change'] }}%</span>
                </div>

                <!-- Mini Chart Placeholder -->
                <div class="mt-6 h-16 bg-gray-50 rounded-lg flex items-center justify-center">
                    <span class="text-gray-400 text-sm">Mini chart</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg card-shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Transactions</h3>
        <div class="space-y-4">
            @forelse($recentBookings as $booking)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Payment received from</p>
                        <p class="text-sm text-gray-500">{{ $booking->pengguna->nama ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-gray-900">+Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">{{ $booking->created_at->format('H:i') }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <p class="text-gray-500">Belum ada transaksi terbaru</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Ringkasan Status Booking -->
    <div class="bg-white rounded-lg card-shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Ringkasan Status Booking</h3>
        <div class="space-y-4 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Menunggu konfirmasi</span>
                <span class="font-semibold">{{ $stats['pending_bookings'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Diterima hari ini</span>
                <span class="font-semibold">{{ $stats['accepted_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Ditolak hari ini</span>
                <span class="font-semibold">{{ $stats['rejected_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Pendapatan bulan ini</span>
                <span class="font-semibold">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

@endsection