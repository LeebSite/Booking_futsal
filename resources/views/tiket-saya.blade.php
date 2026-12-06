<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Tiket Saya — Malay Sport Centre</title>
    <meta name="description" content="Cek status booking Anda di Malay Sport Centre, Panam Pekanbaru. Masukkan kode booking atau nomor WhatsApp yang dipakai saat booking.">
    <link rel="preload" href="{{ asset('fonts/aspekta-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/aspekta-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Aspekta', 'Inter', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-vault-background text-vault-text min-h-screen">
    <header class="border-b border-vault-border">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex min-h-11 items-center gap-3">
                <span class="w-10 h-10 rounded-full bg-zeus-500 text-black font-black flex items-center justify-center text-sm">MSC</span>
                <span class="leading-tight">
                    <span class="block font-display font-black text-lg">Malay Sport Centre</span>
                    <span class="block text-xs text-vault-muted">Pusat Olahraga Terpadu 24 Jam di Panam, Pekanbaru</span>
                </span>
            </a>
            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-vault-volt hover:underline">Masuk</a>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="font-display text-2xl md:text-3xl font-black tracking-tight text-center mb-2">Cek Tiket Saya</h1>
        <p class="text-vault-muted text-center mb-8">Masukkan kode booking atau nomor WhatsApp yang Anda pakai saat booking untuk melihat status tiket Anda.</p>

        <div class="bg-vault-surface border border-vault-border rounded-lg p-6 mb-6">
            <form method="GET" action="{{ route('tiket-saya') }}">
                <div class="mb-4">
                    <label for="kode_booking" class="block text-sm font-medium text-vault-text mb-1">Kode Booking</label>
                    <input type="text" name="kode_booking" id="kode_booking" value="{{ request('kode_booking') }}"
                           placeholder="Contoh: MSC-20261207-01"
                           class="border border-vault-border rounded-xl w-full min-h-11 p-2 bg-vault-background text-vault-text placeholder:text-vault-muted">
                </div>
                <p class="text-center text-sm text-vault-muted mb-4">atau</p>
                <div class="mb-4">
                    <label for="no_telepon" class="block text-sm font-medium text-vault-text mb-1">Nomor WhatsApp</label>
                    <input type="text" name="no_telepon" id="no_telepon" value="{{ request('no_telepon') }}"
                           placeholder="Contoh: 081263333602"
                           class="border border-vault-border rounded-xl w-full min-h-11 p-2 bg-vault-background text-vault-text placeholder:text-vault-muted">
                </div>
                <button type="submit" class="w-full min-h-11 px-6 py-3 rounded-full bg-zeus-500 text-black font-semibold hover:opacity-90">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i>Cari Tiket
                </button>
            </form>
        </div>

        @if($dicari && $pesanan->isNotEmpty())
            <div class="space-y-4">
                @foreach($pesanan as $item)
                    <article class="bg-vault-surface border border-vault-border rounded-lg p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                            <div>
                                <p class="text-xs text-vault-muted">Kode Booking</p>
                                <p class="text-xl font-bold tracking-wide text-vault-volt">{{ $item->kode_booking ?? ('#' . $item->id) }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->status === 'pending' ? 'bg-amber-400 text-black' : (in_array($item->status, ['rejected', 'cancelled']) ? 'bg-rose-400 text-black' : 'bg-zeus-500 text-black') }}">{{ $item->status_label }}</span>
                        </div>
                        <dl class="text-sm space-y-1">
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Nama / Tim</span><span class="font-semibold text-right">{{ $item->nama_lengkap }}</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Lapangan</span><span class="font-semibold text-right">{{ optional($item->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }} ({{ optional($item->lapangan)->kategori_label ?? '-' }})</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Tanggal</span><span class="font-semibold text-right">{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Jam</span><span class="font-semibold text-right">{{ $item->jam }} WIB</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Jenis Pembayaran</span><span class="font-semibold text-right">{{ $item->jenis_pembayaran_label }}</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Status Pembayaran</span><span class="font-semibold text-right">{{ $item->status_pembayaran_label }}</span></p>
                            <p class="flex justify-between gap-2"><span class="text-vault-muted">Total Bayar</span><span class="font-bold text-right">{{ 'Rp ' . number_format($item->total_biaya, 0, ',', '.') }}</span></p>
                            @if($item->jenis_pembayaran === 'dp')
                                <p class="flex justify-between gap-2"><span class="text-vault-muted">DP (50%)</span><span class="font-semibold text-right">{{ 'Rp ' . number_format($item->jumlah_dp, 0, ',', '.') }}</span></p>
                                <p class="flex justify-between gap-2"><span class="text-vault-muted">Sisa (dibayar di lokasi)</span><span class="font-semibold text-right">{{ 'Rp ' . number_format($item->sisa_bayar, 0, ',', '.') }}</span></p>
                            @endif
                        </dl>
                        <a href="{{ $item->whatsappKonfirmasiUrl(config('msc.wa_admin_1', (config('msc.wa_admin')[0] ?? '0812-6333-3602'))) }}"
                           target="_blank" rel="noopener"
                           class="mt-4 inline-flex min-h-11 items-center gap-2 px-5 py-3 rounded-full bg-zeus-500 text-black font-semibold hover:opacity-90">
                            <i class="fa-brands fa-whatsapp"></i>
                            Konfirmasi via WhatsApp
                        </a>
                    </article>
                @endforeach
            </div>
        @elseif($dicari)
            <div class="bg-vault-surface border border-vault-border rounded-lg p-6 text-center">
                <p class="font-semibold text-vault-text mb-1">Tiket tidak ditemukan. Periksa kembali kode booking atau nomor WhatsApp Anda.</p>
                <p class="text-sm text-vault-muted">Pastikan kode booking dan nomor WhatsApp sama seperti yang dipakai saat booking. Bila masih bermasalah, hubungi admin via WhatsApp {{ config('msc.wa_admin')[0] ?? '0812-6333-3602' }}.</p>
            </div>
        @else
            <div class="bg-vault-surface border border-vault-border rounded-lg p-6 text-center">
                <p class="text-sm text-vault-muted">Kode booking dikirim setelah Anda membuat booking (contoh: MSC-20261207-01). Anda juga bisa mencari dengan nomor WhatsApp yang dipakai saat booking.</p>
            </div>
        @endif

        <p class="text-center mt-8">
            <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-vault-volt hover:underline">
                <i class="fa-solid fa-angle-left mr-1"></i>Kembali ke Beranda
            </a>
        </p>
    </main>

    <footer class="border-t border-vault-border mt-8">
        <div class="container mx-auto px-4 py-6 text-center text-sm text-vault-muted">
            <p class="font-semibold text-vault-text">Malay Sport Centre</p>
            <p>Jl. Melur Ujung No. 45, Kel. Sidomulyo Barat, Kec. Tuah Madani (Panam), Kota Pekanbaru, Riau 28289</p>
            <p>Buka 24 Jam Setiap Hari (Senin – Minggu) &middot; WhatsApp Admin: {{ config('msc.wa_admin')[0] ?? '0812-6333-3602' }}</p>
        </div>
    </footer>
</body>
</html>
