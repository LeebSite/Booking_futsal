@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5">
    <a href="{{ route('customer.bookinglap') }}" class="items-center text-zeus-600 mb-5 border border-zeus-300 rounded-full px-3 py-2 hover:bg-zeus-500 hover:text-white transition duration-200">
        <i class="fa-solid fa-angle-left h-6 w-6 mr-2 "></i>
        <span class="font-bold">Kembali</span>
    </a>

    <h1 class="font-display text-2xl font-black tracking-tight text-ink mt-3 mb-6 text-center">Detail Booking</h1>

    @if(session('success'))
        <div class="bg-zeus-500 text-white p-4 rounded-full mb-6 text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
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
                <p><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $pesanan->status === 'accepted' ? 'bg-zeus-50 text-zeus-700' : (($pesanan->status === 'rejected' || $pesanan->status === 'cancelled') ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">Status Transaksi: {{ $pesanan->status }}</span></p>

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
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/jpeg,image/png,image/jpg" class="border rounded w-full p-2 mb-2" required>
                            @error('bukti_pembayaran')
                                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                            @enderror
                            @if($errors->has('error'))
                                <p class="text-red-500 text-sm mb-2">{{ $errors->first('error') }}</p>
                            @endif
                            <button type="submit" class="bg-zeus-500 text-white py-2 px-4 rounded-full hover:bg-zeus-600">Upload Bukti</button>
                            <p class="text-sm text-gray-500 mt-1">Format JPEG/PNG/JPG, maksimal 2 MB.</p>
                        </form>
                    @endif
                </div>

                <div class="flex justify-between mt-4">
                    <button type="button" class="bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600" onclick="openModal()">
                        Batalkan Booking
                    </button>
                </div>

                <!-- Modal -->
                <div id="confirmationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center transition-opacity duration-300">
                    <div class="bg-white rounded-lg p-6 max-w-sm mx-auto">
                        <h2 class="text-xl font-bold mb-4">Konfirmasi</h2>
                        <p class="mb-4">Apakah Anda yakin ingin membatalkan pesanan ini?</p>
                        <div class="flex justify-end">
                            <button onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</button>
                            <form action="{{ route('customer.bookinglap.cancel', $pesanan->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Ya, Batalkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('confirmationModal').classList.remove('hidden');
        document.getElementById('confirmationModal').classList.add('flex');
    }

    function closeModal() {
        document .getElementById('confirmationModal').classList.add('hidden');
        document.getElementById('confirmationModal').classList.remove('flex');
    }
</script>
@endsection