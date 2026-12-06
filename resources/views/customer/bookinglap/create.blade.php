@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5">
    <h1 class="font-display text-2xl font-black tracking-tight text-ink mb-5">Booking Lapangan</h1>

    @if ($errors->any())
        <x-errors class="mb-4" />
    @endif

    <x-card class="p-6">
        <form method="POST" action="{{ route('customer.booking.store') }}">
            @csrf
            <input type="hidden" name="id_lapangan" value="{{ $lapangan->id }}">

            <div class="mb-4">
                <x-input label="Nama Lapangan:" :value="$lapangan->nama_lapangan" readonly />
            </div>

            <div class="mb-4">
                <x-input label="Harga/Jam:" :value="'Rp' . number_format($lapangan->harga_per_jam, 0, ',', '.')" readonly />
            </div>

            <div class="mb-4">
                <x-input label="Nama Lengkap:" name="nama_lengkap" :value="old('nama_lengkap')" placeholder="Isi nama lengkap" required />
            </div>

            <div class="mb-4">
                <x-textarea label="Alamat:" name="alamat" placeholder="Isi alamat rumah dengan lengkap" required>{{ old('alamat') }}</x-textarea>
            </div>

            <div class="mb-4">
                <x-input label="No. Telepon:" name="no_telepon" :value="old('no_telepon')" placeholder="Isi nomor telepon yang bisa dihubungi" required />
            </div>

            <div class="mb-4">
                <x-input label="Tanggal:" type="date" name="tanggal" :value="$tanggalDipilih" onchange="location.href='?tanggal=' + this.value" />
            </div>

            {{-- Pemilih jam multi-jam (Batch 3): satu checkbox per jam,
                 name="jam[]". Sengaja dipertahankan sebagai markup
                 kustom + script lama, karena state toggle dan nilai
                 old('jam') terikat langsung pada checkbox ini. --}}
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

            <x-button type="submit" color="primary" class="px-6 py-3 rounded-full font-semibold">
                Booking Lapangan
            </x-button>
        </form>
    </x-card>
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
