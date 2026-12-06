@extends('admin.admin_layout')

@section('title', 'Laporan Keuangan - Andi\'s Futsal')
@section('header', 'Laporan')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Laporan Keuangan</h2>
        <p class="text-gray-600">Pendapatan dan ringkasan pesanan{{ request('bulan') ? ' bulan ' . \Carbon\Carbon::parse(request('bulan') . '-01')->translatedFormat('F Y') : '' }}</p>
    </div>

    <!-- Ringkasan Statistik (kunci $ringkasan sesuai controller:
         total, accepted, pending, total_revenue) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card class="p-4">
            <p class="text-sm text-gray-500">Total Booking</p>
            <p class="text-2xl font-bold text-gray-900">{{ $ringkasan['total'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-gray-500">Diterima</p>
            <p class="text-2xl font-bold text-green-600">{{ $ringkasan['accepted'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-gray-500">Menunggu</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $ringkasan['pending'] }}</p>
        </x-card>
        <x-card class="p-4">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($ringkasan['total_revenue'], 0, ',', '.') }}</p>
        </x-card>
    </div>

    <x-card class="p-6">
        <!-- Filter Bulan -->
        <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap items-end gap-3 mb-6">
            <div>
                <x-input label="Bulan" type="month" name="bulan" :value="request('bulan')" />
            </div>
            <x-button type="submit" color="primary">Filter</x-button>
            <x-button href="{{ route('admin.laporan') }}" color="secondary">Reset</x-button>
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
                        <x-badge :text="$row->status_label" color="green" />
                    @elseif($row->status === 'pending')
                        <x-badge :text="$row->status_label" color="amber" />
                    @else
                        <x-badge :text="$row->status_label" color="red" />
                    @endif
                @endinteract
            </x-table>

            <div class="mt-4">
                {{ $pesanan->links() }}
            </div>
        @else
            <x-card class="p-8 text-center">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-chart-bar text-gray-400 text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Belum ada pesanan pada periode ini</p>
            </x-card>
        @endif
    </x-card>
</div>
@endsection
