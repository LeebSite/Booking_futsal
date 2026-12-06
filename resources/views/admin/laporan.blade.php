@extends('admin.admin_layout')

@section('title', 'Laporan Keuangan - Malay Sport Centre')
@section('header', 'Laporan')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-vault-text">Laporan Keuangan</h2>
        <p class="text-vault-muted">Pendapatan dan ringkasan pesanan{{ request('bulan') ? ' bulan ' . \Carbon\Carbon::parse(request('bulan') . '-01')->translatedFormat('F Y') : '' }}</p>
    </div>

    <!-- Ringkasan Statistik (kunci $ringkasan sesuai controller:
         total, accepted, pending, total_revenue) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card class="p-4">
            <p class="text-sm text-vault-muted">Total Booking</p>
            <p class="text-2xl font-bold text-vault-text">{{ $ringkasan['total'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-vault-muted">Diterima</p>
            <p class="text-2xl font-bold text-zeus-500">{{ $ringkasan['accepted'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-vault-muted">Menunggu</p>
            <p class="text-2xl font-bold text-amber-400">{{ $ringkasan['pending'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-vault-muted">Total Pendapatan</p>
            <p class="text-2xl font-bold text-vault-text">Rp {{ number_format($ringkasan['total_revenue'], 0, ',', '.') }}</p>
        </x-card>
    </div>

    <x-card class="p-6">
        <!-- Filter Bulan -->
        <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap items-end gap-3 mb-6">
            <div>
                <x-input label="Bulan" type="month" name="bulan" :value="request('bulan')" class="min-h-11" />
            </div>
            <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">Filter</button>
            <a href="{{ route('admin.laporan') }}" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt">Reset</a>
        </form>

        @php
            $headers = [
                ['index' => 'tanggal', 'label' => 'Tanggal'],
                ['index' => 'pemesan', 'label' => 'Pemesan'],
                ['index' => 'lapangan', 'label' => 'Lapangan'],
                ['index' => 'jam', 'label' => 'Jam'],
                ['index' => 'total', 'label' => 'Total'],
                ['index' => 'status', 'label' => 'Status'],
            ];
        @endphp

        @if($pesanan->count())
            <x-table :$headers :rows="$pesanan">
                @interact('column_tanggal', $row)
                    {{ $row->tanggal->format('d M Y') }}
                @endinteract

                @interact('column_pemesan', $row)
                    {{ optional($row->pengguna)->nama ?? $row->nama_lengkap }}
                @endinteract

                @interact('column_lapangan', $row)
                    {{ optional($row->lapangan)->nama_lapangan ?? '-' }}
                @endinteract

                @interact('column_total', $row)
                    Rp{{ number_format($row->total_biaya, 0, ',', '.') }}
                @endinteract

                @interact('column_status', $row)
                    @if($row->status === 'accepted')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ $row->status_label }}</span>
                    @elseif($row->status === 'pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ $row->status_label }}</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ $row->status_label }}</span>
                    @endif
                @endinteract
            </x-table>

            <div class="mt-4">
                {{ $pesanan->links() }}
            </div>
        @else
            <x-card class="p-8 text-center">
                <div class="w-12 h-12 bg-vault-surface rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-chart-bar text-vault-faint text-lg"></i>
                </div>
                <p class="text-sm text-vault-muted">Belum ada pesanan pada periode ini</p>
            </x-card>
        @endif
    </x-card>
</div>
@endsection
