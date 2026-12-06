@extends('customer.customer_layout')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container mx-auto p-5">
    <x-button href="{{ route('customer.bookinglap') }}" color="primary" outline class="mb-5 min-h-11 rounded-full">
        <i class="fa-solid fa-angle-left mr-2"></i>
        <span class="font-bold">Kembali</span>
    </x-button>

    <h1 class="font-display text-2xl font-black tracking-tight text-ink mt-3 mb-6 text-center">Riwayat Booking</h1>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-6 text-center" />
    @endif

    @if($errors->any())
        <x-errors class="mb-6" />
    @endif

    @forelse($pesanan as $item)
        {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan
             butuh JS TallStackUI/Alpine untuk membuka dirinya — kalau
             JS itu gagal, seluruh riwayat booking ikut hilang. --}}
        <div class="mb-4 rounded-2xl border border-vault-border bg-vault-surface">
            <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold mb-2 text-vault-text">{{ optional($item->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</h2>
                    <p class="text-vault-text mb-1"><strong>Kode Booking:</strong> {{ $item->kode_booking ?? ('#' . $item->id) }}</p>
                    <p class="text-vault-text mb-1"><strong>Tanggal:</strong> {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}</p>
                    <p class="text-vault-text mb-1"><strong>Jam:</strong> {{ $item->jam }} WIB ({{ $item->jumlah_jam }} Jam)</p>
                    <p class="text-vault-text mb-1"><strong>Total Bayar:</strong> {{ 'Rp ' . number_format($item->total_biaya, 0, ',', '.') }}</p>
                    <p class="text-vault-text mb-1"><strong>Status Pembayaran:</strong> {{ $item->status_pembayaran_label }}</p>
                    <p>
                        @if($item->status === 'accepted')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ 'Status: ' . $item->status_label }}</span>
                        @elseif($item->status === 'rejected' || $item->status === 'cancelled')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ 'Status: ' . $item->status_label }}</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ 'Status: ' . $item->status_label }}</span>
                        @endif
                    </p>
                    @if($item->status === 'rejected' && $item->alasan_penolakan)
                        <p class="text-rose-400 mt-2"><strong>Alasan Penolakan:</strong> {{ $item->alasan_penolakan }}</p>
                    @endif
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('customer.detailbooking', $item->id) }}" class="inline-flex items-center justify-center min-h-11 rounded-full bg-zeus-500 px-5 font-semibold text-black hover:bg-zeus-600">
                        Detail
                    </a>
                    @if($item->isCancellable())
                        <form action="{{ route('customer.bookinglap.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded bg-red-500 px-4 font-semibold text-black hover:opacity-90">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-12 text-center">
            <h3 class="text-xl font-semibold text-vault-text mb-4">Belum Ada Riwayat Booking</h3>
            <p class="text-vault-muted mb-6">Anda belum pernah melakukan booking lapangan. Mulai booking sekarang!</p>
            <a href="{{ route('customer.bookinglap') }}" class="inline-flex items-center justify-center min-h-11 rounded-full bg-zeus-500 px-5 font-semibold text-black hover:bg-zeus-600">
                Booking Sekarang
            </a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $pesanan->links() }}
    </div>
</div>
@endsection
