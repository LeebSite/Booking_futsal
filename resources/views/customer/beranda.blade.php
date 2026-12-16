@extends('customer.customer_layout')

@section('title', 'Beranda - Malay Sport Centre')

@section('content')
{{-- Beranda pelanggan adalah etalase booking (storefront), bukan
     dashboard admin: hero, filter jadwal, lalu grid lapangan.
     Semua kartu di sini div biasa — sengaja tanpa <x-card> karena
     komponen itu tidak tampil di instalasi ini (akar masalahnya:
     <x-card> memakai x-cloak dan butuh JS TallStackUI/Alpine untuk
     membuka dirinya; kalau JS itu gagal, kartunya tetap
     display:none dan seluruh isi halaman ikut hilang). --}}
@php
    $permukaan = [
        'Lapangan Futsal 1' => 'Rumput sintetis',
        'Lapangan Futsal 2' => 'Rumput sintetis',
        'Lapangan Futsal 3' => 'Karpet / matras',
        'Court Badminton A' => 'Karpet vinyl',
        'Court Badminton B' => 'Karpet vinyl',
        'Court Badminton C' => 'Karpet vinyl',
    ];
@endphp

<!-- Hero -->
<div class="rounded-2xl border border-vault-border bg-vault-surface p-6 sm:p-8 mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center gap-8">
        <div class="lg:w-2/3">
            <p class="text-sm font-semibold text-zeus-500 mb-2">Pusat Olahraga Terpadu 24 Jam &middot; Panam, Pekanbaru</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-ink mb-4">
                Main futsal &amp; badminton kapan saja di <span class="text-zeus-500">Malay Sport Centre</span>
            </h1>
            <p class="text-base text-vault-muted mb-6 leading-relaxed">
                6 lapangan indoor &mdash; 3 futsal, 3 badminton &mdash; buka 24 jam setiap hari.
                Pilih tanggal, cek jam yang masih kosong, lalu booking. Bisa bayar DP 50% atau lunas.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('customer.bookinglap', ['tanggal' => $tanggal]) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-zeus-500 px-6 font-semibold text-black hover:bg-zeus-600">
                    <i class="fas fa-calendar-plus"></i>
                    Booking Sekarang
                </a>
                <a href="{{ route('tiket-saya') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-vault-border bg-vault-background px-6 font-semibold text-vault-text hover:border-vault-volt">
                    <i class="fas fa-ticket-alt"></i>
                    Cek Tiket Saya
                </a>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3 lg:w-1/3">
            <div class="rounded-xl border border-vault-border bg-vault-background p-4 text-center">
                <p class="text-2xl font-bold text-vault-text">6</p>
                <p class="text-xs text-vault-muted mt-1">Lapangan indoor</p>
            </div>
            <div class="rounded-xl border border-vault-border bg-vault-background p-4 text-center">
                <p class="text-2xl font-bold text-vault-text">2</p>
                <p class="text-xs text-vault-muted mt-1">Cabang olahraga</p>
            </div>
            <div class="rounded-xl border border-vault-border bg-vault-background p-4 text-center">
                <p class="text-2xl font-bold text-vault-text">24<span class="text-sm"> jam</span></p>
                <p class="text-xs text-vault-muted mt-1">Buka setiap hari</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter jadwal -->
<div class="rounded-2xl border border-vault-border bg-vault-surface p-6 mb-8">
    <h2 class="text-lg font-semibold text-vault-text mb-1">Cek jadwal kosong</h2>
    <p class="text-sm text-vault-muted mb-4">
        Jadwal untuk {{ day_indonesian($tanggal) }}, {{ format_date_indonesian($tanggal) }}
    </p>
    <form method="GET" action="{{ route('customer.beranda') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="sm:w-56">
            <label for="filter-tanggal" class="mb-1 block text-sm font-medium text-vault-text">Tanggal</label>
            <input type="date" id="filter-tanggal" name="tanggal" value="{{ $tanggal }}" min="{{ now()->toDateString() }}"
                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 text-sm text-vault-text focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
        </div>
        <div>
            <label for="filter-kategori" class="mb-1 block text-sm font-medium text-vault-text">Cabang olahraga</label>
            <select id="filter-kategori" name="kategori"
                    class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 text-sm text-vault-text focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40 sm:w-48">
                <option value="semua" {{ $kategori === 'semua' ? 'selected' : '' }}>Semua</option>
                <option value="futsal" {{ $kategori === 'futsal' ? 'selected' : '' }}>Futsal</option>
                <option value="badminton" {{ $kategori === 'badminton' ? 'selected' : '' }}>Badminton</option>
            </select>
        </div>
        <button type="submit" class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-zeus-500 px-6 text-sm font-semibold text-black hover:bg-zeus-600">
            <i class="fas fa-search text-xs"></i>
            Cek Jadwal Kosong
        </button>
    </form>
</div>

<!-- Grid lapangan -->
@if($lapangan->isEmpty())
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-12 text-center">
        <h3 class="text-xl font-semibold text-vault-text mb-2">Tidak ada lapangan untuk filter ini</h3>
        <p class="text-vault-muted mb-6">Coba pilih cabang olahraga lain.</p>
        <a href="{{ route('customer.beranda') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-zeus-500 px-6 font-semibold text-black hover:bg-zeus-600">
            Tampilkan Semua Lapangan
        </a>
    </div>
@else
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($lapangan as $item)
        <article class="overflow-hidden rounded-2xl border border-vault-border bg-vault-surface shadow-sm transition duration-200 hover:border-vault-volt">
            @if($item->foto)
                <img src="{{ image_url($item->foto) }}" alt="{{ $item->nama_lapangan }}" loading="lazy" referrerpolicy="no-referrer" class="h-48 w-full object-cover">
            @else
                <div class="flex h-48 w-full flex-col items-center justify-center gap-2 border-b border-vault-border bg-vault-background">
                    <i class="fa-solid fa-futbol text-3xl text-vault-volt"></i>
                    <span class="px-4 text-center text-sm font-semibold text-vault-text">{{ $item->nama_lapangan }}</span>
                    <span class="text-xs text-vault-muted">{{ $item->kategori_label }}</span>
                </div>
            @endif
            <div class="p-5">
                <div class="mb-1 flex items-start justify-between gap-2">
                    <h2 class="text-lg font-semibold text-vault-text">{{ $item->nama_lapangan }}</h2>
                    <span class="shrink-0 rounded-full bg-zeus-500 px-2 py-1 text-xs font-semibold text-black">{{ $item->kategori_label }}</span>
                </div>
                <p class="mb-1 text-sm text-vault-muted">{{ $permukaan[$item->nama_lapangan] ?? $item->kategori_label }}</p>
                <p class="mb-4 text-sm text-vault-muted">{{ $item->deskripsi }}</p>

                <div class="mb-4 space-y-1 text-sm">
                    <p class="flex justify-between text-vault-text"><span>Siang (06.00&ndash;17.00)</span><span class="font-bold text-zeus-500">Rp {{ number_format($item->harga_siang, 0, ',', '.') }} / jam</span></p>
                    <p class="flex justify-between text-vault-text"><span>Malam (17.00&ndash;00.00)</span><span class="font-bold text-zeus-500">Rp {{ number_format($item->harga_malam, 0, ',', '.') }} / jam</span></p>
                    <p class="flex justify-between text-vault-text"><span>Dini Hari (00.00&ndash;06.00)</span><span class="font-bold text-zeus-500">Rp {{ number_format($item->harga_dinihari, 0, ',', '.') }} / jam</span></p>
                </div>

                <div class="mb-4 rounded-xl border border-vault-border bg-vault-background p-3">
                    <p class="mb-1 text-sm font-medium text-vault-text">Jadwal terisi ({{ format_date_indonesian($tanggal) }}):</p>
                    @if($item->pesanan->isEmpty())
                        <p class="text-sm text-zeus-500">Semua jam masih kosong, bisa dipesan.</p>
                    @else
                        <ul class="list-disc list-inside text-sm text-vault-muted">
                            @foreach($item->pesanan as $pesanan)
                            <li>{{ $pesanan->jam }} WIB @if($pesanan->is_member_rutin) <span class="font-semibold text-vault-volt">&mdash; Member Rutin</span>@endif</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if($item->status === 'tersedia')
                    <a href="{{ route('customer.booking.create', [$item->id, 'tanggal' => $tanggal]) }}" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
                        <i class="fas fa-calendar-plus text-sm"></i>
                        Pesan Lapangan Ini
                    </a>
                @else
                    <span class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-vault-border bg-vault-background px-4 font-semibold text-vault-muted">
                        Lapangan tidak tersedia
                    </span>
                @endif
            </div>
        </article>
        @endforeach
    </div>
@endif

<!-- Fasilitas -->
<div class="mt-10 rounded-2xl border border-vault-border bg-vault-surface p-6 sm:p-8">
    <h2 class="mb-6 text-center text-2xl font-bold text-vault-text">Fasilitas venue</h2>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @foreach([
            ['fa-car', 'Parkir luas', 'Motor & mobil'],
            ['fa-mosque', 'Mushola', 'Tempat ibadah'],
            ['fa-restroom', 'Toilet & ruang ganti', 'Bersih & nyaman'],
            ['fa-utensils', 'Kantin', 'Makanan & minuman ringan'],
            ['fa-users', 'Tribun penonton', 'Area tunggu'],
            ['fa-volleyball-ball', 'Sewa rompi & bola', 'Perlengkapan main'],
            ['fa-wifi', 'Wi-Fi', 'Internet gratis'],
            ['fa-clock', 'Buka 24 jam', 'Senin sampai Minggu'],
        ] as [$ikon, $judul, $sub])
        <div class="flex items-start gap-3 rounded-xl border border-vault-border bg-vault-background p-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-zeus-500/15 text-zeus-500">
                <i class="fas {{ $ikon }}"></i>
            </span>
            <span>
                <span class="block text-sm font-semibold text-vault-text">{{ $judul }}</span>
                <span class="block text-xs text-vault-muted">{{ $sub }}</span>
            </span>
        </div>
        @endforeach
    </div>
</div>

<!-- FAQ teaser -->
<div class="mt-10 rounded-2xl border border-vault-border bg-vault-surface p-6 sm:p-8">
    <h2 class="mb-6 text-center text-2xl font-bold text-vault-text">Pertanyaan yang sering ditanyakan</h2>
    <div class="mx-auto max-w-3xl space-y-4">
        <div class="rounded-xl border border-vault-border bg-vault-background p-4">
            <p class="font-semibold text-vault-text">Apakah bisa booking tengah malam?</p>
            <p class="mt-1 text-sm text-vault-muted">Bisa. Malay Sport Centre buka 24 jam setiap hari, termasuk dini hari. Tarif dini hari (00.00&ndash;06.00) justru paling murah.</p>
        </div>
        <div class="rounded-xl border border-vault-border bg-vault-background p-4">
            <p class="font-semibold text-vault-text">Bagaimana cara bayarnya?</p>
            <p class="mt-1 text-sm text-vault-muted">Pilih bayar DP 50% atau lunas saat booking, lalu bayar lewat QRIS atau transfer bank (BCA / BRI / Bank Riau Kepri Syariah). Upload bukti pembayaran di detail booking, lalu konfirmasi ke admin lewat WhatsApp.</p>
        </div>
        <div class="rounded-xl border border-vault-border bg-vault-background p-4">
            <p class="font-semibold text-vault-text">Bagaimana cara cek status booking saya?</p>
            <p class="mt-1 text-sm text-vault-muted">Simpan kode booking (contoh: MSC-20261207-01), lalu cek di halaman Tiket Saya &mdash; tanpa perlu login.</p>
        </div>
    </div>
    <p class="mt-6 text-center">
        <a href="{{ url('/#faq') }}" class="inline-flex min-h-11 items-center justify-center font-medium text-zeus-500 hover:text-zeus-400 hover:underline">
            Lihat semua FAQ di beranda utama
            <i class="fas fa-arrow-right ml-2 text-xs"></i>
        </a>
    </p>
</div>
@endsection
