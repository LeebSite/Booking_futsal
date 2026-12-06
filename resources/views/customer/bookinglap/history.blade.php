@extends('customer.customer_layout')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container mx-auto p-5">
    <x-button href="{{ route('customer.bookinglap') }}" color="primary" outline class="mb-5 rounded-full">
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
        <x-card class="mb-4">
            <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold mb-2">{{ optional($item->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</h2>
                    <p class="text-gray-700 mb-1"><strong>Kode Transaksi:</strong> #{{ $item->id }}</p>
                    <p class="text-gray-700 mb-1"><strong>Tanggal:</strong> {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}</p>
                    <p class="text-gray-700 mb-1"><strong>Jam:</strong> {{ $item->jam }} WIB ({{ $item->jumlah_jam }} Jam)</p>
                    <p class="text-gray-700 mb-1"><strong>Total Bayar:</strong> Rp{{ number_format($item->total_biaya, 0, ',', '.') }},00</p>
                    <p>
                        @if($item->status === 'accepted')
                            <x-badge :text="'Status: ' . $item->status_label" color="pink" />
                        @elseif($item->status === 'rejected' || $item->status === 'cancelled')
                            <x-badge :text="'Status: ' . $item->status_label" color="red" />
                        @else
                            <x-badge :text="'Status: ' . $item->status_label" color="amber" />
                        @endif
                    </p>
                    @if($item->status === 'rejected' && $item->alasan_penolakan)
                        <p class="text-red-600 mt-2"><strong>Alasan Penolakan:</strong> {{ $item->alasan_penolakan }}</p>
                    @endif
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <x-button href="{{ route('customer.detailbooking', $item->id) }}" color="primary" class="rounded-full text-center">
                        Detail
                    </x-button>
                    @if($item->isCancellable())
                        <form action="{{ route('customer.bookinglap.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" color="red" class="rounded">
                                Batalkan
                            </x-button>
                        </form>
                    @endif
                </div>
            </div>
        </x-card>
    @empty
        <x-card class="p-12 text-center">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Belum Ada Riwayat Booking</h3>
            <p class="text-gray-600 mb-6">Anda belum pernah melakukan booking lapangan. Mulai booking sekarang!</p>
            <x-button href="{{ route('customer.bookinglap') }}" color="primary" class="rounded-full">
                Booking Sekarang
            </x-button>
        </x-card>
    @endforelse

    <div class="mt-6">
        {{ $pesanan->links() }}
    </div>
</div>
@endsection
