@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5">
    <h1 class="font-display text-2xl font-black tracking-tight text-ink mb-5">Booking Lapangan</h1>

    @if ($errors->any())
        <x-errors class="mb-4" />
    @endif

    {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
         JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
         gagal, seluruh form booking ikut hilang. --}}
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <form method="POST" action="{{ route('customer.booking.store') }}">
            @csrf
            <input type="hidden" name="id_lapangan" value="{{ $lapangan->id }}">

            <div class="mb-4">
                <x-input class="min-h-11" label="Nama Lapangan:" :value="$lapangan->nama_lapangan . ' (' . $lapangan->kategori_label . ')'" readonly />
            </div>

            <div class="mb-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <x-input class="min-h-11" label="Tarif Siang (06.00–17.00):" :value="'Rp ' . number_format($lapangan->harga_siang, 0, ',', '.')" readonly />
                <x-input class="min-h-11" label="Tarif Malam (17.00–00.00):" :value="'Rp ' . number_format($lapangan->harga_malam, 0, ',', '.')" readonly />
                <x-input class="min-h-11" label="Tarif Dini Hari (00.00–06.00):" :value="'Rp ' . number_format($lapangan->harga_dinihari, 0, ',', '.')" readonly />
            </div>

            <div class="mb-4">
                <x-input class="min-h-11" label="Nama Lengkap:" name="nama_lengkap" :value="old('nama_lengkap')" placeholder="Isi nama lengkap atau nama tim" required />
            </div>

            <div class="mb-4">
                <x-textarea class="min-h-11" label="Alamat:" name="alamat" placeholder="Isi alamat rumah dengan lengkap" required>{{ old('alamat') }}</x-textarea>
            </div>

            <div class="mb-4">
                <x-input class="min-h-11" label="Nomor WhatsApp Aktif:" name="no_telepon" :value="old('no_telepon')" placeholder="Contoh: 081263333602" required />
            </div>

            <div class="mb-4">
                <x-input class="min-h-11" label="Tanggal:" type="date" name="tanggal" :value="$tanggalDipilih" onchange="location.href='?tanggal=' + this.value" />
            </div>

            {{-- Grid slot 24 jam (MSC buka 24 jam) dari $slotJam:
                 tersedia = bisa diklik, terisi = tidak bisa diklik,
                 member_rutin = jadwal member tetap, tidak bisa diklik,
                 dipilih = hijau. --}}
            <div class="mb-4">
                <label class="block text-vault-text font-medium mb-2">Jam:</label>
                <label for="selected-jam" class="block text-vault-text font-medium mb-2">Jam yang dipilih:</label>
                <input type="text" id="selected-jam" readonly class="border border-vault-border rounded-xl w-full p-2 min-h-11 bg-vault-surface text-vault-text mb-3" placeholder="Jam yang dipilih" />
                <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-2 mb-3">
                    @foreach ($slotJam as $slot)
                        @php
                            $isChecked = is_array(old('jam', [])) && in_array($slot['jam'], old('jam', []));
                            $isDisabled = $slot['status'] !== 'tersedia';
                        @endphp
                        <label class="{{ $isDisabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                            <input type="checkbox" name="jam[]" value="{{ $slot['jam'] }}" data-tarif="{{ $slot['tarif'] }}"
                                   class="jam-checkbox hidden" {{ $isDisabled ? 'disabled' : '' }} {{ $isChecked ? 'checked' : '' }}>
                            <span class="jam-label px-2 py-2 min-h-11 border rounded flex flex-col items-center justify-center text-center
                                @if($slot['status'] === 'terisi') bg-vault-background text-vault-faint border-vault-border
                                @elseif($slot['status'] === 'member_rutin') bg-vault-surface text-vault-volt border-vault-volt
                                @elseif($isChecked) bg-zeus-500 text-black border-zeus-500
                                @else bg-vault-surface text-vault-text border-vault-border hover:border-vault-volt @endif">
                                <span class="block font-semibold">{{ $slot['jam'] }}</span>
                                <span class="block text-[11px] leading-tight">{{ 'Rp ' . number_format($slot['tarif'], 0, ',', '.') }}</span>
                                @if($slot['status'] === 'terisi')
                                    <span class="block text-[11px] leading-tight">Terisi</span>
                                @elseif($slot['status'] === 'member_rutin')
                                    <span class="block text-[11px] leading-tight font-semibold">Member</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
                <p id="jam-warning" class="hidden text-sm text-rose-400 mb-2">Maksimal booking 8 jam per hari.</p>
                <p class="text-sm text-vault-muted">Pilih satu jam atau beberapa jam berurutan (maksimal 8 jam). Jam abu-abu sudah terisi, jam berlabel Member adalah jadwal member rutin.</p>
                @error('jam')
                    <p class="text-rose-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilihan pembayaran: DP 50% atau lunas --}}
            <div class="mb-4">
                <label class="block text-vault-text font-medium mb-2">Jenis Pembayaran:</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <label class="flex min-h-11 items-center gap-2 px-4 py-2 border border-vault-border rounded-xl bg-vault-surface text-vault-text cursor-pointer">
                        <input type="radio" name="jenis_pembayaran" value="dp" class="jenis-pembayaran" {{ old('jenis_pembayaran', 'dp') === 'dp' ? 'checked' : '' }}>
                        <span>Bayar DP (50%) — sisa dibayar di lokasi</span>
                    </label>
                    <label class="flex min-h-11 items-center gap-2 px-4 py-2 border border-vault-border rounded-xl bg-vault-surface text-vault-text cursor-pointer">
                        <input type="radio" name="jenis_pembayaran" value="lunas" class="jenis-pembayaran" {{ old('jenis_pembayaran') === 'lunas' ? 'checked' : '' }}>
                        <span>Bayar Lunas (100%)</span>
                    </label>
                </div>
                @error('jenis_pembayaran')
                    <p class="text-rose-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="metode_pembayaran" class="block text-vault-text font-medium mb-2">Metode Pembayaran:</label>
                <select name="metode_pembayaran" id="metode_pembayaran" class="border border-vault-border rounded-xl w-full p-2 min-h-11 bg-vault-surface text-vault-text" required>
                    <option value="" disabled {{ old('metode_pembayaran') ? '' : 'selected' }}>Pilih metode pembayaran</option>
                    <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS (semua e-wallet &amp; m-banking)</option>
                    <option value="transfer_bca" {{ old('metode_pembayaran') === 'transfer_bca' ? 'selected' : '' }}>Transfer BCA</option>
                    <option value="transfer_bri" {{ old('metode_pembayaran') === 'transfer_bri' ? 'selected' : '' }}>Transfer BRI</option>
                    <option value="transfer_brks" {{ old('metode_pembayaran') === 'transfer_brks' ? 'selected' : '' }}>Transfer Bank Riau Kepri Syariah</option>
                </select>
                @error('metode_pembayaran')
                    <p class="text-rose-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <x-textarea class="min-h-11" label="Catatan Tambahan:" name="catatan" placeholder="Contoh: Pinjam rompi 1 set">{{ old('catatan') }}</x-textarea>
            </div>

            {{-- Ringkasan harga live (dihitung dari tarif per jam yang dipilih) --}}
            <div class="mb-6 p-4 rounded-xl border border-vault-border bg-vault-surface">
                <h2 class="font-semibold text-vault-text mb-2">Ringkasan Pembayaran</h2>
                <p class="flex justify-between text-sm text-vault-text"><span>Total</span><span id="ringkasan-total" class="font-bold">Rp 0</span></p>
                <p id="ringkasan-dp-row" class="flex justify-between text-sm text-vault-text"><span>DP 50% (dibayar sekarang)</span><span id="ringkasan-dp" class="font-bold text-zeus-500">Rp 0</span></p>
                <p id="ringkasan-sisa-row" class="flex justify-between text-sm text-vault-text"><span>Sisa (dibayar di lokasi)</span><span id="ringkasan-sisa" class="font-bold">Rp 0</span></p>
                <p id="ringkasan-lunas-row" class="hidden flex justify-between text-sm text-vault-text"><span>Lunas</span><span id="ringkasan-lunas" class="font-bold text-zeus-500">Rp 0</span></p>
                <p class="text-xs text-vault-muted mt-2">Harga akhir dihitung ulang oleh server saat booking disimpan.</p>
            </div>

            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 min-h-11 rounded-full font-semibold bg-zeus-500 text-black hover:bg-zeus-600">
                Booking Lapangan
            </button>
        </form>
    </div>
</div>

<script>
    var selectedJamInput = document.getElementById('selected-jam');
    var jamWarning = document.getElementById('jam-warning');
    var totalEl = document.getElementById('ringkasan-total');
    var dpRow = document.getElementById('ringkasan-dp-row');
    var sisaRow = document.getElementById('ringkasan-sisa-row');
    var lunasRow = document.getElementById('ringkasan-lunas-row');
    var dpEl = document.getElementById('ringkasan-dp');
    var sisaEl = document.getElementById('ringkasan-sisa');
    var lunasEl = document.getElementById('ringkasan-lunas');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function jenisPembayaran() {
        var dipilih = document.querySelector('.jenis-pembayaran:checked');
        return dipilih ? dipilih.value : 'dp';
    }

    function refreshRingkasan() {
        var checked = Array.from(document.querySelectorAll('.jam-checkbox:checked'));
        var total = checked.reduce(function (sum, el) {
            return sum + parseInt(el.getAttribute('data-tarif') || '0', 10);
        }, 0);

        selectedJamInput.value = checked.map(function (el) { return el.value; }).join(', ');
        totalEl.textContent = formatRupiah(total);

        if (jenisPembayaran() === 'dp') {
            var dp = Math.round(total * 0.5 / 1000) * 1000;
            dpEl.textContent = formatRupiah(dp);
            sisaEl.textContent = formatRupiah(total - dp);
            dpRow.classList.remove('hidden');
            sisaRow.classList.remove('hidden');
            lunasRow.classList.add('hidden');
        } else {
            lunasEl.textContent = formatRupiah(total);
            dpRow.classList.add('hidden');
            sisaRow.classList.add('hidden');
            lunasRow.classList.remove('hidden');
        }
    }

    function refreshSlotTerpilih() {
        document.querySelectorAll('.jam-checkbox').forEach(function (checkbox) {
            var label = checkbox.closest('label').querySelector('.jam-label');
            if (!label || checkbox.disabled) {
                return;
            }
            label.classList.toggle('bg-zeus-500', checkbox.checked);
            label.classList.toggle('text-black', checkbox.checked);
            label.classList.toggle('border-zeus-500', checkbox.checked);
            label.classList.toggle('bg-vault-surface', !checkbox.checked);
            label.classList.toggle('text-vault-text', !checkbox.checked);
            label.classList.toggle('border-vault-border', !checkbox.checked);
        });
    }

    document.querySelectorAll('.jam-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var jumlahDipilih = document.querySelectorAll('.jam-checkbox:checked').length;
            if (checkbox.checked && jumlahDipilih > 8) {
                checkbox.checked = false;
                jamWarning.classList.remove('hidden');
                refreshSlotTerpilih();
                refreshRingkasan();
                return;
            }
            jamWarning.classList.add('hidden');
            refreshSlotTerpilih();
            refreshRingkasan();
        });
    });

    document.querySelectorAll('.jenis-pembayaran').forEach(function (radio) {
        radio.addEventListener('change', refreshRingkasan);
    });

    refreshSlotTerpilih();
    refreshRingkasan();
</script>
@endsection
