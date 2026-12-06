@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5" x-data="{ cancelOpen: false }">
    <x-button href="{{ route('customer.bookinglap') }}" color="primary" outline class="mb-5 rounded-full">
        <i class="fa-solid fa-angle-left mr-2"></i>
        <span class="font-bold">Kembali</span>
    </x-button>

    <h1 class="font-display text-2xl font-black tracking-tight text-ink mt-3 mb-6 text-center">Detail Booking</h1>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-6 text-center" />
    @endif

    <x-card>
        <div class="flex flex-col md:flex-row">
            <div class="md:w-1/2">
                <img src="{{ asset('storage/'.$pesanan->lapangan->foto) }}" alt="{{ $pesanan->lapangan->nama_lapangan }}" class="w-full h-auto object-cover">
            </div>
            <div class="md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold mb-4">{{ $pesanan->lapangan->nama_lapangan }}</h2>
                <p class="text-gray-700 mb-2"><strong>Kode Transaksi:</strong> #{{ $pesanan->id }}</p>
                <p class="text-gray-700 mb-2"><strong>Harga/Jam:</strong> Rp{{ number_format($pesanan->lapangan->harga_per_jam, 0, ',', '.') }}</p>
                <p class="text-gray-700 mb-2"><strong>Nama Lengkap:</strong> {{ $pesanan->nama_lengkap }}</p>
                <p class="text-gray-700 mb-2"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
                <p class="text-gray-700 mb-2"><strong>No. Telepon:</strong> {{ $pesanan->no_telepon }}</p>
                <p class="text-gray-700 mb-2"><strong>Jumlah Jam:</strong> {{ $pesanan->jumlah_jam }} Jam</p>
                <p class="text-gray-700 mb-2"><strong>Jam:</strong> {{ implode(', ', explode(',', $pesanan->jam)) }} WIB</p>
                <p class="text-gray-700 mb-4"><strong>Total Bayar:</strong> Rp{{ number_format($pesanan->total_biaya, 0, ',', '.') }},00</p>
                <p>
                    @if($pesanan->status === 'accepted')
                        <x-badge :text="'Status Transaksi: ' . $pesanan->status" color="pink" />
                    @elseif($pesanan->status === 'rejected' || $pesanan->status === 'cancelled')
                        <x-badge :text="'Status Transaksi: ' . $pesanan->status" color="red" />
                    @else
                        <x-badge :text="'Status Transaksi: ' . $pesanan->status" color="amber" />
                    @endif
                </p>

                {{-- Bukti pembayaran: upload hanya untuk pesanan pending,
                     sesuai validasi uploadPaymentProof(); kalau sudah ada
                     bukti, tampilkan tautan untuk melihatnya. --}}
                <div class="mt-4">
                    @if($pesanan->bukti_pembayaran)
                        <p class="text-gray-700 mb-2">
                            <strong>Bukti Pembayaran:</strong>
                            <a href="{{ route('customer.booking.payment-proof', $pesanan->id) }}" class="text-zeus-600 hover:underline">Lihat Bukti Pembayaran</a>
                        </p>
                    @endif

                    @if($pesanan->status === 'pending')
                        <form action="{{ route('customer.booking.upload-payment', $pesanan->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                            @csrf
                            <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ $pesanan->bukti_pembayaran ? 'Ganti Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                            </label>
                            {{-- <x-upload /> butuh Livewire, jadi input file
                                 tetap native agar form POST biasa tetap jalan. --}}
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/jpeg,image/png,image/jpg" class="border rounded w-full p-2 mb-2" required>
                            @error('bukti_pembayaran')
                                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                            @enderror
                            @if($errors->has('error'))
                                <p class="text-red-500 text-sm mb-2">{{ $errors->first('error') }}</p>
                            @endif
                            <x-button type="submit" color="primary" class="rounded-full">
                                Upload Bukti
                            </x-button>
                            <p class="text-sm text-gray-500 mt-1">Format JPEG/PNG/JPG, maksimal 2 MB.</p>
                        </form>
                    @endif
                </div>

                <div class="flex justify-between mt-4">
                    <x-button type="button" color="red" @click="cancelOpen = true">
                        Batalkan Booking
                    </x-button>
                </div>

                <!-- Modal konfirmasi batal (Alpine; form DELETE sama seperti sebelumnya) -->
                <div x-show="cancelOpen" x-transition.opacity x-cloak @keydown.escape.window="cancelOpen = false" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
                    <div class="bg-white rounded-lg p-6 max-w-sm mx-auto" @click.away="cancelOpen = false">
                        <h2 class="text-xl font-bold mb-4">Konfirmasi</h2>
                        <p class="mb-4">Apakah Anda yakin ingin membatalkan pesanan ini?</p>
                        <div class="flex justify-end gap-2">
                            <x-button type="button" color="secondary" @click="cancelOpen = false">Batal</x-button>
                            <form action="{{ route('customer.bookinglap.cancel', $pesanan->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" color="red">Ya, Batalkan</x-button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-card>
</div>
@endsection
