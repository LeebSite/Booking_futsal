@extends('admin.admin_layout')

@section('title', 'Detail Pesanan - Malay Sport Centre')
@section('header', 'Detail Pesanan')

@section('content')
{{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
     JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
     gagal, seluruh detail pesanan ikut hilang. --}}
<div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-vault-text">Detail Pesanan #{{ $pesanan->id }}</h1>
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

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-vault-text mb-3">Pemesan</h2>
            <p class="text-sm text-vault-text mb-1"><strong>Nama Lengkap:</strong> {{ $pesanan->nama_lengkap }}</p>
            <p class="text-sm text-vault-text mb-1"><strong>Akun:</strong> {{ optional($pesanan->pengguna)->username ?? '-' }} ({{ optional($pesanan->pengguna)->email ?? '-' }})</p>
            <p class="text-sm text-vault-text mb-1"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
            <p class="text-sm text-vault-text mb-1"><strong>No. Telepon:</strong> {{ $pesanan->no_telepon }}</p>
            @if($pesanan->catatan)
                <p class="text-sm text-vault-text mb-1"><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>
            @endif
        </div>
        <div>
            <h2 class="text-lg font-semibold text-vault-text mb-3">Booking</h2>
            <p class="text-sm text-vault-text mb-1"><strong>Lapangan:</strong> {{ optional($pesanan->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</p>
            <p class="text-sm text-vault-text mb-1"><strong>Tanggal:</strong> {{ $pesanan->tanggal ? \Carbon\Carbon::parse($pesanan->tanggal)->format('d M Y') : '-' }}</p>
            <p class="text-sm text-vault-text mb-1"><strong>Jam:</strong> {{ implode(', ', explode(',', $pesanan->jam)) }} WIB</p>
            <p class="text-sm text-vault-text mb-1"><strong>Jumlah Jam:</strong> {{ $pesanan->jumlah_jam }} Jam</p>
            <p class="text-sm text-vault-text mb-1"><strong>Total Bayar:</strong> {{ format_currency($pesanan->total_biaya) }}</p>
            <p class="text-sm text-vault-text mb-1"><strong>Status:</strong>
                @if($pesanan->status === 'accepted')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ $pesanan->status_label }}</span>
                @elseif($pesanan->status === 'pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ $pesanan->status_label }}</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ $pesanan->status_label }}</span>
                @endif
            </p>
            @if($pesanan->status === 'rejected' && $pesanan->alasan_penolakan)
                <p class="text-sm text-rose-400 mb-1"><strong>Alasan Penolakan:</strong> {{ $pesanan->alasan_penolakan }}</p>
            @endif
            <p class="text-sm text-vault-text mb-1"><strong>Bukti Pembayaran:</strong>
                @if($pesanan->bukti_pembayaran)
                    <a href="{{ route('admin.booking.payment-proof', $pesanan->id) }}" target="_blank" class="text-sky-400 hover:text-sky-300 font-medium">Lihat Bukti</a>
                @else
                    Belum ada
                @endif
            </p>
        </div>
    </div>

    {{-- Blok pembayaran (kode booking, jenis/metode, DP, sisa, status). --}}
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-vault-text mb-3">Pembayaran</h2>
        <p class="text-sm text-vault-text mb-1"><strong>Kode Booking:</strong> {{ $pesanan->kode_booking ?? '-' }}</p>
        <p class="text-sm text-vault-text mb-1"><strong>Jenis Pembayaran:</strong> {{ $pesanan->jenis_pembayaran_label }}</p>
        <p class="text-sm text-vault-text mb-1"><strong>Metode Pembayaran:</strong> {{ $pesanan->metode_pembayaran_label }}</p>
        <p class="text-sm text-vault-text mb-1"><strong>DP Dibayar:</strong> {{ $pesanan->jumlah_dp !== null ? format_currency($pesanan->jumlah_dp) : '-' }}</p>
        <p class="text-sm text-vault-text mb-1"><strong>Sisa Bayar:</strong> {{ $pesanan->sisa_bayar !== null ? format_currency($pesanan->sisa_bayar) : '-' }}</p>
        <p class="text-sm text-vault-text mb-1"><strong>Status Pembayaran:</strong> {{ $pesanan->status_pembayaran_label }}</p>
    </div>

    @if($pesanan->status === 'pending')
        <div class="border-t pt-4 flex flex-col md:flex-row gap-4">
            <form action="{{ route('admin.booking.accept', $pesanan->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">Terima Pesanan</button>
            </form>
            <form action="{{ route('admin.booking.reject', $pesanan->id) }}" method="POST" class="flex-1">
                @csrf
                <x-textarea label="Alasan Penolakan (wajib, minimal 10 karakter)" name="alasan_penolakan" rows="3" required minlength="10" maxlength="500">{{ old('alasan_penolakan') }}</x-textarea>
                @error('alasan_penolakan')
                    <p class="text-rose-400 text-sm mt-1">{{ $message }}</p>
                @enderror
                <button type="submit" class="inline-flex items-center justify-center mt-2 min-h-11 rounded-lg bg-red-500 px-4 font-semibold text-black hover:opacity-90">Tolak Pesanan</button>
            </form>
        </div>
    @endif
</div>
@endsection
