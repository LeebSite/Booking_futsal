@extends('customer.customer_layout')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container mx-auto p-5">
    <a href="{{ route('customer.bookinglap') }}" class="items-center text-indigo-600 mb-5 border border-indigo-600 rounded px-2 py-2 hover:bg-indigo-600 hover:text-white transition duration-200">
        <i class="fa-solid fa-angle-left h-6 w-6 mr-2"></i>
        <span class="font-bold">Kembali</span>
    </a>

    <h1 class="text-2xl font-bold mt-3 mb-6 text-center">Riwayat Booking</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded mb-6 text-center">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500 text-white p-4 rounded mb-6">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse($pesanan as $item)
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-4">
            <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold mb-2">{{ optional($item->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</h2>
                    <p class="text-gray-700 mb-1"><strong>Kode Transaksi:</strong> #{{ $item->id }}</p>
                    <p class="text-gray-700 mb-1"><strong>Tanggal:</strong> {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}</p>
                    <p class="text-gray-700 mb-1"><strong>Jam:</strong> {{ $item->jam }} WIB ({{ $item->jumlah_jam }} Jam)</p>
                    <p class="text-gray-700 mb-1"><strong>Total Bayar:</strong> Rp{{ number_format($item->total_biaya, 0, ',', '.') }},00</p>
                    <p class="text-yellow-500 font-bold">Status: {{ $item->status_label }}</p>
                    @if($item->status === 'rejected' && $item->alasan_penolakan)
                        <p class="text-red-600 mt-2"><strong>Alasan Penolakan:</strong> {{ $item->alasan_penolakan }}</p>
                    @endif
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('customer.detailbooking', $item->id) }}" class="bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700 text-center">Detail</a>
                    @if($item->isCancellable())
                        <form action="{{ route('customer.bookinglap.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white shadow-lg rounded-lg p-12 text-center">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Belum Ada Riwayat Booking</h3>
            <p class="text-gray-600 mb-6">Anda belum pernah melakukan booking lapangan. Mulai booking sekarang!</p>
            <a href="{{ route('customer.bookinglap') }}" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Booking Sekarang</a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $pesanan->links() }}
    </div>
</div>
@endsection
