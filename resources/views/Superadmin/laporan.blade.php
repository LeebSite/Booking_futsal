@extends('Superadmin.superadmin_layout')

@section('title', 'Laporan Keuangan - Malay Sport Centre')
@section('header', 'Laporan')
@section('subtitle', 'Pendapatan dan ringkasan pesanan Malay Sport Centre')

@section('content')
{{-- Laporan untuk superadmin: data sama seperti laporan admin
     (AdminBookingController@laporan), tapi dengan layout superadmin.
     Tabel dan kartu di sini HTML biasa — sengaja tanpa <x-card> /
     <x-table> karena <x-card> tidak tampil di instalasi ini
     (memakai x-cloak dan butuh JS TallStackUI/Alpine untuk membuka
     dirinya; kalau JS itu gagal, kartunya tetap display:none). --}}
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-vault-text">Laporan Keuangan</h2>
        <p class="text-vault-muted">Pendapatan dan ringkasan pesanan{{ request('bulan') ? ' bulan ' . \Carbon\Carbon::parse(request('bulan') . '-01')->translatedFormat('F Y') : '' }}</p>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Total Booking</p>
            <p class="text-2xl font-bold text-vault-text">{{ $ringkasan['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Diterima</p>
            <p class="text-2xl font-bold text-zeus-500">{{ $ringkasan['accepted'] }}</p>
        </div>
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Menunggu</p>
            <p class="text-2xl font-bold text-amber-400">{{ $ringkasan['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Ditolak</p>
            <p class="text-2xl font-bold text-rose-400">{{ $ringkasan['rejected'] }}</p>
        </div>
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Dibatalkan</p>
            <p class="text-2xl font-bold text-vault-muted">{{ $ringkasan['cancelled'] }}</p>
        </div>
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-4">
            <p class="text-sm text-vault-muted">Total Pendapatan</p>
            <p class="text-2xl font-bold text-vault-text">Rp {{ number_format($ringkasan['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <!-- Filter Bulan -->
        <form method="GET" action="{{ route('superadmin.laporan') }}" class="mb-6 flex flex-wrap items-end gap-3">
            <div>
                <label for="filter-bulan" class="mb-1 block text-sm font-medium text-vault-text">Bulan</label>
                <input type="month" id="filter-bulan" name="bulan" value="{{ request('bulan') }}"
                       class="h-12 rounded-lg border border-vault-border bg-vault-background px-3 text-sm text-vault-text focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
            </div>
            <button type="submit" class="inline-flex h-12 items-center justify-center rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">Filter</button>
            <a href="{{ route('superadmin.laporan') }}" class="inline-flex h-12 items-center justify-center rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt">Reset</a>
        </form>

        @if($pesanan->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-vault-border text-vault-muted">
                            <th class="px-3 py-3 font-semibold">Tanggal</th>
                            <th class="px-3 py-3 font-semibold">Pemesan</th>
                            <th class="px-3 py-3 font-semibold">Lapangan</th>
                            <th class="px-3 py-3 font-semibold">Jam</th>
                            <th class="px-3 py-3 font-semibold">Total</th>
                            <th class="px-3 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan as $row)
                        <tr class="border-b border-vault-border last:border-b-0">
                            <td class="px-3 py-3 text-vault-text">{{ $row->tanggal->format('d M Y') }}</td>
                            <td class="px-3 py-3 text-vault-text">{{ optional($row->pengguna)->nama ?? $row->nama_lengkap }}</td>
                            <td class="px-3 py-3 text-vault-text">{{ optional($row->lapangan)->nama_lapangan ?? '-' }}</td>
                            <td class="px-3 py-3 text-vault-text">{{ $row->jam }} WIB</td>
                            <td class="px-3 py-3 font-semibold text-vault-text">Rp {{ number_format($row->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-3 py-3">
                                @if($row->status === 'accepted')
                                    <span class="inline-flex items-center rounded-full border border-zeus-500/30 bg-zeus-500/15 px-3 py-1 text-xs font-medium text-zeus-500">{{ $row->status_label }}</span>
                                @elseif($row->status === 'pending')
                                    <span class="inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-medium text-amber-300">{{ $row->status_label }}</span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-rose-400/30 bg-rose-400/15 px-3 py-1 text-xs font-medium text-rose-400">{{ $row->status_label }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $pesanan->links() }}
            </div>
        @else
            <div class="rounded-xl border border-vault-border bg-vault-background p-8 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-vault-surface">
                    <i class="fas fa-chart-bar text-lg text-vault-faint"></i>
                </div>
                <p class="text-sm text-vault-muted">Belum ada pesanan pada periode ini</p>
            </div>
        @endif
    </div>
</div>
@endsection
