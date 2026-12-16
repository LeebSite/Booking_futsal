@extends('admin.admin_layout')

@section('title', 'Detail Pesanan - Malay Sport Centre')
@section('header', 'Detail Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-vault-text">Detail Pesanan</h1>
        <a href="{{ route('admin.booking.index') }}" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt">
            Kembali ke Daftar
        </a>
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
            ['index' => 'kode_booking', 'label' => 'Kode Booking'],
            ['index' => 'nama_lengkap', 'label' => 'Nama Pemesan'],
            ['index' => 'lapangan', 'label' => 'Lapangan'],
            ['index' => 'jumlah_jam', 'label' => 'Jumlah Jam'],
            ['index' => 'total_biaya', 'label' => 'Total Biaya'],
        ];
    @endphp

    @forelse($pesananDiterima as $tanggal => $pesananByDate)
        {{-- Div biasa, bukan <x-card> (penjelasan sama: <x-card>
             memakai x-cloak dan butuh JS TallStackUI/Alpine). --}}
        <div class="mb-6 rounded-2xl border border-vault-border bg-vault-surface p-6">
            <h2 class="text-lg font-semibold text-vault-text mb-4">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</h2>

            @if($pesananByDate->isNotEmpty())
                <x-table :headers="$detailHeaders" :rows="$pesananByDate">
                    @interact('column_kode_booking', $row)
                        {{ $row->kode_booking ?? '-' }}
                    @endinteract

                    @interact('column_lapangan', $row)
                        {{ $row->lapangan->nama_lapangan }}
                    @endinteract

                    @interact('column_jumlah_jam', $row)
                        {{ $row->jumlah_jam }} Jam
                    @endinteract

                    @interact('column_total_biaya', $row)
                        {{ format_currency($row->total_biaya) }}
                    @endinteract
                </x-table>
            @else
                <p class="text-vault-muted text-sm">Tidak ada pesanan untuk tanggal ini.</p>
            @endif
        </div>
    @empty
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-8 text-center">
            <p class="text-vault-muted">Tidak ada pesanan diterima untuk ditampilkan.</p>
        </div>
    @endforelse
</div>
@endsection
