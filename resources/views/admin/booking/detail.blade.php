@extends('admin.admin_layout')

@section('title', 'Detail Pesanan - Andi\'s Futsal')
@section('header', 'Detail Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan</h1>
        <x-button href="{{ route('admin.booking.index') }}" color="secondary">
            Kembali ke Daftar
        </x-button>
    </div>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-4" />
    @endif

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    @php
        $detailHeaders = [
            ['index' => 'jam', 'label' => 'Jam'],
            ['index' => 'nama_lengkap', 'label' => 'Nama Pemesan'],
            ['index' => 'lapangan', 'label' => 'Lapangan'],
            ['index' => 'jumlah_jam', 'label' => 'Jumlah Jam'],
            ['index' => 'total_biaya', 'label' => 'Total Biaya'],
        ];
    @endphp

    @forelse($pesananDiterima as $tanggal => $pesananByDate)
        <x-card class="p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</h2>

            @if($pesananByDate->isNotEmpty())
                <x-table :headers="$detailHeaders" :rows="$pesananByDate">
                    @interact('column_lapangan', $row)
                        {{ $row->lapangan->nama_lapangan }}
                    @endinteract

                    @interact('column_jumlah_jam', $row)
                        {{ $row->jumlah_jam }} Jam
                    @endinteract

                    @interact('column_total_biaya', $row)
                        Rp{{ number_format($row->total_biaya, 0, ',', '.') }}
                    @endinteract
                </x-table>
            @else
                <p class="text-gray-500 text-sm">Tidak ada pesanan untuk tanggal ini.</p>
            @endif
        </x-card>
    @empty
        <x-card class="p-8 text-center">
            <p class="text-gray-600">Tidak ada pesanan diterima untuk ditampilkan.</p>
        </x-card>
    @endforelse
</div>
@endsection
