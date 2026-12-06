@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="font-display text-2xl md:text-3xl font-black tracking-tight mb-8 text-start text-ink">Pilih Tanggal</h1>
    <form method="GET" action="{{ route('customer.bookinglap') }}" class="flex items-end justify-start gap-3 mb-10">
        <x-input type="date" name="tanggal" :value="request('tanggal', now()->toDateString())" class="w-full md:w-1/3" />
        <x-button type="submit" color="primary" class="rounded-full p-3">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span class="sr-only">Cari</span>
        </x-button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($lapangan as $item)
        <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden hover:shadow-md transition duration-200">
            <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_lapangan }}" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-lg font-semibold mb-1 text-gray-900">{{ $item->nama_lapangan }}</h2>
                <p class="text-sm text-gray-600 mb-2">{{ $item->deskripsi }}</p>
                <p class="text-zeus-600 font-bold mb-2">Rp{{ number_format($item->harga_per_jam, 0, ',', '.') }} / Jam</p>
                <p class="text-sm text-gray-600 font-medium">Jadwal Terisi:</p>
                <ul class="list-disc list-inside text-sm text-gray-700">
                    @foreach($item->pesanan as $pesanan)
                    <li>{{ $pesanan->jam }}</li>
                    @endforeach
                </ul>
                <x-button href="{{ route('customer.booking.create', [$item->id, 'tanggal' => $tanggal]) }}" color="primary" class="w-full mt-4 rounded-full">
                    Pilih Lapangan
                </x-button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
