@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5">
    <h1 class="font-display text-2xl font-black tracking-tight text-ink mb-5">Booking Lapangan</h1>

        @if ($errors->any())
            <div class="bg-red-500 text-white p-4 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    <form method="POST" action="{{ route('customer.booking.store') }}" class="bg-white shadow-md rounded p-6">
        @csrf
        <input type="hidden" name="id_lapangan" value="{{ $lapangan->id }}">
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Lapangan:</label>
            <input type="text" value="{{ $lapangan->nama_lapangan }}" readonly class="border rounded-xl w-full p-2 bg-gray-100">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga/Jam:</label>
            <input type="text" value="Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}" readonly class="border rounded-xl w-full p-2 bg-gray-100">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" required class="border rounded-xl w-full p-2 focus:border-zeus-500 focus:ring-2 focus:ring-zeus-200 focus:outline-none" placeholder="Isi nama lengkap">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Alamat:</label>
            <textarea name="alamat" required class="border rounded-xl w-full p-2 focus:border-zeus-500 focus:ring-2 focus:ring-zeus-200 focus:outline-none" placeholder=" Isi alamat rumah dengan lengkap"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">No. Telepon:</label>
            <input type="text" name="no_telepon" required class="border rounded-xl w-full p-2 focus:border-zeus-500 focus:ring-2 focus:ring-zeus-200 focus:outline-none" placeholder="Isi nomor telepon yang bisa dihubungi">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Tanggal:</label>
            <input type="date" name="tanggal" value="{{ $tanggalDipilih }}" class="border rounded-xl w-full p-2 focus:border-zeus-500 focus:ring-2 focus:ring-zeus-200 focus:outline-none" onchange="location.href='?tanggal=' + this.value">
        </div>        

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jam:</label>
            <input type="text" id="selected-jam" readonly class="border rounded-xl w-full p-2 bg-gray-100 mb-3" placeholder="Jam yang dipilih" />
            <div class="grid grid-cols-4 gap-2 mb-3">
                @foreach ($jamTersedia as $jam)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="jam[]" value="{{ $jam }}" class="jam-checkbox hidden" {{ is_array(old('jam', [])) && in_array($jam, old('jam', [])) ? 'checked' : '' }}>
                        <span class="jam-label px-4 py-2 border rounded block text-center hover:bg-zeus-100 {{ is_array(old('jam', [])) && in_array($jam, old('jam', [])) ? 'bg-zeus-500 text-white' : 'bg-white' }}">
                            {{ $jam }}
                        </span>
                    </label>
                @endforeach
            </div>
            <p class="text-sm text-gray-500">Pilih satu jam atau beberapa jam berurutan (maksimal 8 jam).</p>
        </div>

        <button type="submit" class="bg-zeus-500 text-white px-6 py-3 rounded-full font-semibold hover:bg-zeus-600 transition">Booking Lapangan</button>
    </form>
</div>

<script>
    // Satu checkbox per jam (name="jam[]", satu nilai jam per input), jadi
    // server menerima array jam yang valid, bukan satu string gabungan.
    const selectedJamInput = document.getElementById('selected-jam');

    function refreshSelectedJam() {
        const checked = Array.from(document.querySelectorAll('.jam-checkbox:checked')).map(function (el) {
            return el.value;
        });
        selectedJamInput.value = checked.join(', ');
        document.querySelectorAll('.jam-checkbox').forEach(function (checkbox) {
            const label = checkbox.closest('label').querySelector('.jam-label');
            if (label) {
                label.classList.toggle('bg-zeus-500', checkbox.checked);
                label.classList.toggle('text-white', checkbox.checked);
                label.classList.toggle('bg-white', !checkbox.checked);
            }
        });
    }

    document.querySelectorAll('.jam-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', refreshSelectedJam);
    });

    refreshSelectedJam();
</script>
@endsection