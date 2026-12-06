@extends('admin.admin_layout')

@section('title', 'Detail Pesanan - Andi\'s Futsal')
@section('header', 'Detail Pesanan')

@section('content')
<x-card class="p-6">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan #{{ $pesanan->id }}</h1>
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

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Pemesan</h2>
            <p class="text-sm text-gray-700 mb-1"><strong>Nama Lengkap:</strong> {{ $pesanan->nama_lengkap }}</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Akun:</strong> {{ optional($pesanan->pengguna)->username ?? '-' }} ({{ optional($pesanan->pengguna)->email ?? '-' }})</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
            <p class="text-sm text-gray-700 mb-1"><strong>No. Telepon:</strong> {{ $pesanan->no_telepon }}</p>
            @if($pesanan->catatan)
                <p class="text-sm text-gray-700 mb-1"><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>
            @endif
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Booking</h2>
            <p class="text-sm text-gray-700 mb-1"><strong>Lapangan:</strong> {{ optional($pesanan->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Tanggal:</strong> {{ $pesanan->tanggal ? \Carbon\Carbon::parse($pesanan->tanggal)->format('d M Y') : '-' }}</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Jam:</strong> {{ implode(', ', explode(',', $pesanan->jam)) }} WIB</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Jumlah Jam:</strong> {{ $pesanan->jumlah_jam }} Jam</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Total Bayar:</strong> Rp{{ number_format($pesanan->total_biaya, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-700 mb-1"><strong>Status:</strong>
                @if($pesanan->status === 'accepted')
                    <x-badge :text="$pesanan->status_label" color="green" />
                @elseif($pesanan->status === 'pending')
                    <x-badge :text="$pesanan->status_label" color="amber" />
                @else
                    <x-badge :text="$pesanan->status_label" color="red" />
                @endif
            </p>
            @if($pesanan->status === 'rejected' && $pesanan->alasan_penolakan)
                <p class="text-sm text-red-600 mb-1"><strong>Alasan Penolakan:</strong> {{ $pesanan->alasan_penolakan }}</p>
            @endif
            <p class="text-sm text-gray-700 mb-1"><strong>Bukti Pembayaran:</strong>
                @if($pesanan->bukti_pembayaran)
                    <a href="{{ route('admin.booking.payment-proof', $pesanan->id) }}" target="_blank" class="text-blue-600 hover:text-blue-700 font-medium">Lihat Bukti</a>
                @else
                    Belum ada
                @endif
            </p>
        </div>
    </div>

    @if($pesanan->status === 'pending')
        <div class="border-t pt-4 flex flex-col md:flex-row gap-4">
            <form action="{{ route('admin.booking.accept', $pesanan->id) }}" method="POST" class="inline">
                @csrf
                <x-button type="submit" color="green">Terima Pesanan</x-button>
            </form>
            <form action="{{ route('admin.booking.reject', $pesanan->id) }}" method="POST" class="flex-1">
                @csrf
                <x-textarea label="Alasan Penolakan (wajib, minimal 10 karakter)" name="alasan_penolakan" rows="3" required minlength="10" maxlength="500">{{ old('alasan_penolakan') }}</x-textarea>
                @error('alasan_penolakan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <x-button type="submit" color="red" class="mt-2">Tolak Pesanan</x-button>
            </form>
        </div>
    @endif
</x-card>
@endsection
