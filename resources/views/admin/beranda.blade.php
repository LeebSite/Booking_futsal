@extends('admin.admin_layout')

@section('title', 'Dashboard Admin - Malay Sport Centre')
@section('header', 'Dashboard')

@section('content')
{{-- Semua angka di halaman ini data asli dari controller
     (AdminBookingController@dashboard): $stats dan $recentBookings.
     Kartu di sini div biasa — sengaja tanpa <x-card> karena
     komponen itu tidak tampil di instalasi ini (akar masalahnya:
     <x-card> memakai x-cloak dan butuh JS TallStackUI/Alpine untuk
     membuka dirinya; kalau JS itu gagal, kartunya tetap
     display:none dan seluruh isi halaman ikut hilang). --}}
<!-- Header Section -->
<div class="mb-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-semibold text-vault-text">Ringkasan Penjualan</h2>
            <p class="mt-1 text-vault-muted">Ringkasan penjualan dan aktivitas hari ini &middot; {{ format_date_indonesian(now()->toDateString()) }}</p>
        </div>
        <a href="{{ route('admin.laporan') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
            <i class="fas fa-chart-line text-sm"></i>
            Lihat Laporan
        </a>
    </div>
</div>

<!-- Stat Cards (data asli dari $stats, bukan hardcode) -->
<div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
        <p class="text-sm text-vault-muted">Booking Hari Ini</p>
        <p class="text-2xl font-bold text-vault-text">{{ $stats['bookings_today'] }}</p>
    </div>
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
        <p class="text-sm text-vault-muted">Menunggu Konfirmasi</p>
        <p class="text-2xl font-bold text-amber-400">{{ $stats['pending_bookings'] }}</p>
    </div>
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
        <p class="text-sm text-vault-muted">Lapangan Tersedia</p>
        <p class="text-2xl font-bold text-vault-text">{{ $stats['active_courts'] }} / {{ $stats['total_courts'] }}</p>
    </div>
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
        <p class="text-sm text-vault-muted">Pendapatan Hari Ini</p>
        <p class="text-2xl font-bold text-vault-text">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
    <!-- Left Column - Booking Terbaru -->
    <div class="lg:col-span-2">
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-vault-text">Booking Terbaru</h3>
                <a href="{{ route('admin.booking.index') }}" class="inline-flex min-h-11 items-center px-2 text-sm text-vault-muted hover:text-vault-text">Lihat semua</a>
            </div>

            <div class="space-y-4">
                @forelse($recentBookings as $booking)
                <div class="flex items-center justify-between gap-3 border-b border-vault-border pb-4 last:border-b-0 last:pb-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-zeus-500/15">
                            <i class="fas fa-arrow-down text-zeus-500"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-vault-text">{{ $booking->pengguna->nama ?? $booking->nama_lengkap }}</p>
                            <p class="truncate text-sm text-vault-muted">{{ optional($booking->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }} &middot; {{ $booking->tanggal ? $booking->tanggal->format('d M Y') : '-' }} &middot; {{ $booking->jam }} WIB</p>
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="font-semibold text-vault-text">+Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
                        <p class="text-sm text-vault-muted">{{ $booking->created_at->format('H:i') }}</p>
                        @if($booking->status === 'accepted')
                            <span class="mt-1 inline-flex items-center rounded-full border border-zeus-500/30 bg-zeus-500/15 px-2 py-0.5 text-xs font-medium text-zeus-500">{{ $booking->status_label }}</span>
                        @elseif($booking->status === 'rejected' || $booking->status === 'cancelled')
                            <span class="mt-1 inline-flex items-center rounded-full border border-rose-400/30 bg-rose-400/15 px-2 py-0.5 text-xs font-medium text-rose-400">{{ $booking->status_label }}</span>
                        @else
                            <span class="mt-1 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-2 py-0.5 text-xs font-medium text-amber-300">{{ $booking->status_label }}</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="py-8 text-center">
                    <p class="text-vault-muted">Belum ada booking terbaru</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column - Stats -->
    <div class="space-y-6">
        <!-- Pendapatan Bulan Ini -->
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-vault-text">Pendapatan Bulan Ini</h3>
            <div class="text-center">
                <div class="mb-2 text-3xl font-bold text-vault-text">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="font-medium text-vault-muted">Perubahan booking vs kemarin: {{ $stats['bookings_change'] }}%</span>
                </div>

                @php
                    $courtPct = $stats['total_courts'] > 0
                        ? round($stats['active_courts'] / $stats['total_courts'] * 100)
                        : 0;
                @endphp
                <div class="mt-6 flex justify-center">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-zeus-500/15">
                        <span class="font-semibold text-zeus-500">{{ $courtPct }}%</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-center space-x-4 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="h-3 w-3 rounded-full bg-zeus-500"></div>
                        <span class="text-vault-muted">Tersedia ({{ $stats['active_courts'] }})</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="h-3 w-3 rounded-full bg-gray-300"></div>
                        <span class="text-vault-muted">Total ({{ $stats['total_courts'] }})</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendapatan Hari Ini -->
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-vault-text">Pendapatan Hari Ini</h3>
            <div class="text-center">
                <div class="mb-2 text-3xl font-bold text-vault-text">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</div>
                <div class="flex items-center justify-center space-x-1 text-sm">
                    <span class="font-medium text-vault-muted">Perubahan pendapatan vs kemarin: {{ $stats['revenue_change'] }}%</span>
                </div>

                @php
                    $maxRev = max($stats['revenue_today'], $stats['revenue_yesterday'], 1);
                    $pctToday = (int) round($stats['revenue_today'] / $maxRev * 100);
                    $pctYesterday = (int) round($stats['revenue_yesterday'] / $maxRev * 100);
                @endphp
                <div class="mt-6 space-y-3 text-left text-sm">
                    <div>
                        <div class="mb-1 flex justify-between">
                            <span class="text-vault-muted">Hari ini</span>
                            <span class="font-semibold text-vault-text">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-vault-background">
                            <div class="h-2 rounded-full bg-zeus-500" style="width: {{ $pctToday }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-1 flex justify-between">
                            <span class="text-vault-muted">Kemarin</span>
                            <span class="font-semibold text-vault-text">Rp {{ number_format($stats['revenue_yesterday'], 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-vault-background">
                            <div class="h-2 rounded-full bg-vault-muted" style="width: {{ $pctYesterday }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section -->
<div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
    <!-- Ringkasan Status Booking -->
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <h3 class="mb-6 text-lg font-semibold text-vault-text">Ringkasan Status Booking</h3>
        <div class="space-y-4 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Menunggu konfirmasi</span>
                <span class="font-semibold text-vault-text">{{ $stats['pending_bookings'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Diterima hari ini</span>
                <span class="font-semibold text-vault-text">{{ $stats['accepted_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Ditolak hari ini</span>
                <span class="font-semibold text-vault-text">{{ $stats['rejected_today'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-vault-muted">Pendapatan bulan ini</span>
                <span class="font-semibold text-vault-text">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <h3 class="mb-6 text-lg font-semibold text-vault-text">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.booking.index') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full bg-zeus-500 px-5 font-semibold text-black hover:bg-zeus-600">
                <i class="fas fa-calendar-check"></i>Lihat Pesanan
            </a>
            <a href="{{ route('lapangan.index') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full border border-vault-border bg-vault-background px-5 font-semibold text-vault-text hover:border-vault-volt">
                <i class="fas fa-map-marked-alt"></i>Kelola Lapangan
            </a>
            <a href="{{ route('admin.laporan') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full border border-vault-border bg-vault-background px-5 font-semibold text-vault-text hover:border-vault-volt">
                <i class="fas fa-chart-line"></i>Lihat Laporan
            </a>
        </div>
    </div>
</div>

@endsection
