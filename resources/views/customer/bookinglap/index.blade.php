@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="font-display text-2xl md:text-3xl font-black tracking-tight mb-6 text-start text-ink">Pilih Lapangan</h1>

    {{-- Filter tanggal + kategori (query string ?tanggal= & ?kategori=) --}}
    <form method="GET" action="{{ route('customer.bookinglap') }}" class="flex flex-col md:flex-row md:items-end gap-3 mb-6">
        <div class="w-full md:w-1/3">
            <x-input type="date" name="tanggal" label="Tanggal" :value="$tanggal" class="min-h-11" />
        </div>
        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <button type="submit" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full bg-zeus-500 p-3 text-black hover:bg-zeus-600 self-start md:self-auto" aria-label="Cari lapangan">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span class="sr-only">Cari</span>
        </button>
    </form>

    <div class="flex flex-wrap gap-2 mb-10" role="group" aria-label="Filter kategori lapangan">
        <a href="{{ route('customer.bookinglap', ['tanggal' => $tanggal, 'kategori' => 'semua']) }}"
           class="inline-flex min-h-11 items-center justify-center px-4 py-2 rounded-full text-sm font-semibold border {{ $kategori === 'semua' ? 'bg-zeus-500 text-black border-zeus-500' : 'bg-vault-surface text-vault-text border-vault-border hover:border-vault-volt' }}">
            Semua
        </a>
        <a href="{{ route('customer.bookinglap', ['tanggal' => $tanggal, 'kategori' => 'futsal']) }}"
           class="inline-flex min-h-11 items-center justify-center px-4 py-2 rounded-full text-sm font-semibold border {{ $kategori === 'futsal' ? 'bg-zeus-500 text-black border-zeus-500' : 'bg-vault-surface text-vault-text border-vault-border hover:border-vault-volt' }}">
            Futsal
        </a>
        <a href="{{ route('customer.bookinglap', ['tanggal' => $tanggal, 'kategori' => 'badminton']) }}"
           class="inline-flex min-h-11 items-center justify-center px-4 py-2 rounded-full text-sm font-semibold border {{ $kategori === 'badminton' ? 'bg-zeus-500 text-black border-zeus-500' : 'bg-vault-surface text-vault-text border-vault-border hover:border-vault-volt' }}">
            Badminton
        </a>
    </div>

    @if($lapangan->isEmpty())
        <p class="text-vault-muted text-center py-10">Tidak ada lapangan untuk kategori ini. Coba pilih kategori lain.</p>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($lapangan as $item)
        <div class="bg-vault-surface border border-vault-border shadow-sm rounded-lg overflow-hidden hover:shadow-md transition duration-200">
            @if($item->foto)
                <img src="{{ image_url($item->foto) }}" alt="{{ $item->nama_lapangan }}" loading="lazy" referrerpolicy="no-referrer" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-vault-background flex flex-col items-center justify-center gap-2 border-b border-vault-border">
                    <i class="fa-solid fa-futbol text-3xl text-vault-volt"></i>
                    <span class="text-sm font-semibold text-vault-text px-4 text-center">{{ $item->nama_lapangan }}</span>
                    <span class="text-xs text-vault-muted">{{ $item->kategori_label }}</span>
                </div>
            @endif
            <div class="p-4">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <h2 class="text-lg font-semibold text-vault-text">{{ $item->nama_lapangan }}</h2>
                    <span class="shrink-0 px-2 py-1 rounded-full text-xs font-semibold bg-zeus-500 text-black">{{ $item->kategori_label }}</span>
                </div>
                <p class="text-sm text-vault-muted mb-3">{{ $item->deskripsi }}</p>
                <div class="text-sm mb-3 space-y-1">
                    <p class="flex justify-between text-vault-text"><span>Siang (06.00–17.00)</span><span class="font-bold text-zeus-500">{{ 'Rp ' . number_format($item->harga_siang, 0, ',', '.') }} / Jam</span></p>
                    <p class="flex justify-between text-vault-text"><span>Malam (17.00–00.00)</span><span class="font-bold text-zeus-500">{{ 'Rp ' . number_format($item->harga_malam, 0, ',', '.') }} / Jam</span></p>
                    <p class="flex justify-between text-vault-text"><span>Dini Hari (00.00–06.00)</span><span class="font-bold text-zeus-500">{{ 'Rp ' . number_format($item->harga_dinihari, 0, ',', '.') }} / Jam</span></p>
                </div>
                <p class="text-sm text-vault-text font-medium">Jadwal Terisi:</p>
                @if($item->pesanan->isEmpty())
                    <p class="text-sm text-vault-muted">Belum ada jadwal terisi pada tanggal ini.</p>
                @else
                    <ul class="list-disc list-inside text-sm text-vault-muted">
                        @foreach($item->pesanan as $pesanan)
                        <li>{{ $pesanan->jam }}@if($pesanan->is_member_rutin) <span class="font-semibold text-vault-volt">— Member Rutin</span>@endif</li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('customer.booking.create', [$item->id, 'tanggal' => $tanggal]) }}" class="inline-flex w-full mt-4 min-h-11 items-center justify-center rounded-full bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
                    Pilih Lapangan
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
