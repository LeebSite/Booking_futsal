@extends('Superadmin.superadmin_layout')

@section('title', 'Dashboard - Superadmin')
@section('header', 'Dashboard Superadmin')
@section('subtitle', 'Selamat datang kembali! Kelola seluruh sistem dari sini.')

@section('content')
{{-- Semua angka di halaman ini data asli dari controller
     (SuperadminController@dashboard): $stats dan $recentUsers.
     Kartu di sini div biasa — sengaja tanpa <x-card> karena
     komponen itu tidak tampil di instalasi ini (akar masalahnya:
     <x-card> memakai x-cloak dan butuh JS TallStackUI/Alpine untuk
     membuka dirinya; kalau JS itu gagal, kartunya tetap
     display:none dan seluruh isi halaman ikut hilang). --}}
<div class="space-y-6">
    <!-- Statistik -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Total Pengguna</p>
                    <p class="text-3xl font-bold text-vault-text">{{ number_format($stats['total_users'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">{{ number_format($stats['users_this_month'], 0, ',', '.') }} pengguna baru bulan ini</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zeus-500/15">
                    <i class="fas fa-users text-xl text-zeus-500"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Total Customer</p>
                    <p class="text-3xl font-bold text-vault-text">{{ number_format($stats['total_customers'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">{{ number_format($stats['total_admins'], 0, ',', '.') }} admin &middot; {{ number_format($stats['total_superadmins'], 0, ',', '.') }} superadmin</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zeus-500/15">
                    <i class="fas fa-user text-xl text-zeus-500"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Booking Hari Ini</p>
                    <p class="text-3xl font-bold text-vault-text">{{ number_format($stats['bookings_today'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">{{ number_format($stats['accepted_today'], 0, ',', '.') }} diterima hari ini</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zeus-500/15">
                    <i class="fas fa-calendar-check text-xl text-zeus-500"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Menunggu Konfirmasi</p>
                    <p class="text-3xl font-bold text-amber-400">{{ number_format($stats['pending_bookings'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">Booking berstatus pending</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-400/15">
                    <i class="fas fa-clock text-xl text-amber-400"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Pendapatan Bulan Ini</p>
                    <p class="text-3xl font-bold text-vault-text">Rp {{ number_format($stats['total_revenue_month'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">Dari booking yang diterima</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zeus-500/15">
                    <i class="fas fa-money-bill-wave text-xl text-zeus-500"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-vault-muted">Akun Dihapus</p>
                    <p class="text-3xl font-bold text-vault-text">{{ number_format($stats['deleted_users'], 0, ',', '.') }}</p>
                    <p class="text-sm font-medium text-vault-muted">Akun yang di-soft delete</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-400/15">
                    <i class="fas fa-user-slash text-xl text-rose-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Kelola Pengguna & Info Venue -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-vault-text">Kelola Pengguna</h3>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zeus-500/15">
                    <i class="fas fa-users text-zeus-500"></i>
                </div>
            </div>
            <p class="mb-6 text-vault-muted">Kelola semua pengguna sistem, termasuk admin dan customer. Tambah, ubah, atau hapus pengguna.</p>
            <div class="mb-6 grid grid-cols-3 gap-4">
                <div class="rounded-lg border border-vault-border bg-vault-background p-4 text-center">
                    <p class="text-2xl font-bold text-zeus-500">{{ number_format($stats['total_customers'], 0, ',', '.') }}</p>
                    <p class="text-sm text-vault-muted">Customer</p>
                </div>
                <div class="rounded-lg border border-vault-border bg-vault-background p-4 text-center">
                    <p class="text-2xl font-bold text-zeus-500">{{ number_format($stats['total_admins'], 0, ',', '.') }}</p>
                    <p class="text-sm text-vault-muted">Admin</p>
                </div>
                <div class="rounded-lg border border-vault-border bg-vault-background p-4 text-center">
                    <p class="text-2xl font-bold text-zeus-500">{{ number_format($stats['total_superadmins'], 0, ',', '.') }}</p>
                    <p class="text-sm text-vault-muted">Superadmin</p>
                </div>
            </div>
            <a href="{{ route('superadmin.users') }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
                Kelola Pengguna
            </a>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-vault-text">Info Venue</h3>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zeus-500/15">
                    <i class="fas fa-futbol text-zeus-500"></i>
                </div>
            </div>
            <p class="mb-6 text-vault-muted">Malay Sport Centre &mdash; pusat olahraga terpadu 24 jam di Panam, Pekanbaru.</p>
            <div class="mb-6 space-y-3">
                <div class="flex items-center justify-between rounded-lg border border-vault-border bg-vault-background p-3">
                    <span class="text-sm font-medium text-vault-text">Lapangan</span>
                    <span class="text-sm text-vault-muted">6 lapangan (3 futsal, 3 badminton)</span>
                </div>
                <div class="flex items-center justify-between rounded-lg border border-vault-border bg-vault-background p-3">
                    <span class="text-sm font-medium text-vault-text">Jam Operasional</span>
                    <span class="text-sm text-vault-muted">24 jam, Senin &ndash; Minggu</span>
                </div>
                <div class="flex items-center justify-between rounded-lg border border-vault-border bg-vault-background p-3">
                    <span class="text-sm font-medium text-vault-text">Alamat</span>
                    <span class="text-sm text-vault-muted">Jl. Melur Ujung No. 45, Panam</span>
                </div>
            </div>
            <a href="{{ route('profil') }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-vault-border bg-vault-background px-4 font-semibold text-vault-text hover:border-vault-volt">
                Lihat Profil Saya
            </a>
        </div>
    </div>

    <!-- Pengguna Terbaru & Aksi Cepat -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6 lg:col-span-2">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-vault-text">Pengguna Terbaru</h3>
                <a href="{{ route('superadmin.users') }}" class="inline-flex min-h-11 items-center rounded-lg border border-vault-border px-3 text-sm font-medium text-vault-text hover:border-vault-volt">
                    Lihat Semua
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recentUsers as $user)
                    <div class="flex items-center justify-between rounded-lg border border-vault-border bg-vault-background p-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <img class="h-10 w-10 shrink-0 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user->nama) }}&background=10C76B&color=fff" alt="{{ $user->nama }}">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-vault-text">{{ $user->nama }}</p>
                                <p class="truncate text-sm text-vault-muted">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium
                                @if($user->role === 'superadmin') border-zeus-500/30 bg-zeus-500/15 text-zeus-500
                                @elseif($user->role === 'admin') border-amber-400/30 bg-amber-400/15 text-amber-300
                                @else border-vault-cyan/30 bg-vault-cyan/15 text-vault-cyan @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                            <p class="mt-1 text-xs text-vault-muted">{{ time_ago_indonesian($user->created_at->toDateTimeString()) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-vault-muted">Belum ada pengguna.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
            <h3 class="mb-6 text-lg font-semibold text-vault-text">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('superadmin.users.create') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full bg-zeus-500 px-5 font-semibold text-black hover:bg-zeus-600">
                    <i class="fas fa-user-plus"></i>Tambah Admin
                </a>
                <a href="{{ route('superadmin.laporan') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full border border-vault-border bg-vault-background px-5 font-semibold text-vault-text hover:border-vault-volt">
                    <i class="fas fa-chart-bar"></i>Lihat Laporan
                </a>
                <a href="{{ route('superadmin.users') }}" class="inline-flex min-h-12 w-full items-center justify-start gap-2 rounded-full border border-vault-border bg-vault-background px-5 font-semibold text-vault-text hover:border-vault-volt">
                    <i class="fas fa-users"></i>Kelola Pengguna
                </a>
            </div>

            <div class="mt-6 border-t border-vault-border pt-6">
                <h4 class="mb-3 text-sm font-semibold text-vault-text">Ringkasan Akun</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-vault-muted">Pengguna baru bulan ini</span>
                        <span class="font-semibold text-vault-text">{{ number_format($stats['users_this_month'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-vault-muted">Total superadmin</span>
                        <span class="font-semibold text-vault-text">{{ number_format($stats['total_superadmins'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-vault-muted">Akun dihapus</span>
                        <span class="font-semibold text-vault-text">{{ number_format($stats['deleted_users'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
