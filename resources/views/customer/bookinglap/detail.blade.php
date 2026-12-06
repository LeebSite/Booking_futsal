@extends('customer.customer_layout')

@section('content')
<div class="container mx-auto p-5" x-data="{ cancelOpen: false }">
    <x-button href="{{ route('customer.bookinglap') }}" color="primary" outline class="mb-5 min-h-11 rounded-full">
        <i class="fa-solid fa-angle-left mr-2"></i>
        <span class="font-bold">Kembali</span>
    </x-button>

    <h1 class="font-display text-2xl font-black tracking-tight text-ink mt-3 mb-6 text-center">Detail Booking</h1>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-6 text-center" />
    @endif

    {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
         JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
         gagal, seluruh detail booking ikut hilang. Foto memakai
         image_url() supaya URL absolut (foto internet) tidak rusak. --}}
    <div class="rounded-2xl border border-vault-border bg-vault-surface">
        <div class="flex flex-col md:flex-row">
            <div class="md:w-1/2">
                @if($pesanan->lapangan && $pesanan->lapangan->foto)
                    <img src="{{ image_url($pesanan->lapangan->foto) }}" alt="{{ $pesanan->lapangan->nama_lapangan }}" loading="lazy" referrerpolicy="no-referrer" class="w-full h-auto object-cover">
                @else
                    <div class="w-full h-64 bg-vault-background flex flex-col items-center justify-center gap-2">
                        <i class="fa-solid fa-futbol text-3xl text-vault-volt"></i>
                        <span class="text-sm font-semibold text-vault-text px-4 text-center">{{ optional($pesanan->lapangan)->nama_lapangan ?? 'Lapangan' }}</span>
                    </div>
                @endif
            </div>
            <div class="md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold mb-1 text-vault-text">{{ optional($pesanan->lapangan)->nama_lapangan ?? 'Lapangan tidak tersedia' }}</h2>
                <p class="text-sm text-vault-muted mb-4">{{ optional($pesanan->lapangan)->kategori_label }}</p>

                {{-- Kode booking (tampilkan menonjol) --}}
                <div class="mb-4 p-3 rounded-xl border border-vault-volt bg-vault-surface">
                    <p class="text-xs text-vault-muted">Kode Booking</p>
                    <p class="text-xl font-bold tracking-wide text-vault-volt">{{ $pesanan->kode_booking ?? ('#' . $pesanan->id) }}</p>
                    <p class="text-xs text-vault-muted mt-1">Simpan kode ini untuk cek status booking di halaman Tiket Saya.</p>
                </div>

                <p class="text-vault-text mb-2"><strong>Nama Lengkap:</strong> {{ $pesanan->nama_lengkap }}</p>
                <p class="text-vault-text mb-2"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
                <p class="text-vault-text mb-2"><strong>Nomor WhatsApp:</strong> {{ $pesanan->no_telepon }}</p>
                <p class="text-vault-text mb-2"><strong>Tanggal:</strong> {{ $pesanan->tanggal ? \Carbon\Carbon::parse($pesanan->tanggal)->format('d M Y') : '-' }}</p>
                <p class="text-vault-text mb-2"><strong>Jumlah Jam:</strong> {{ $pesanan->jumlah_jam }} Jam</p>
                <p class="text-vault-text mb-2"><strong>Jam:</strong> {{ implode(', ', explode(',', $pesanan->jam)) }} WIB</p>
                @if($pesanan->catatan)
                    <p class="text-vault-text mb-2"><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>
                @endif

                {{-- Rincian tarif per jam --}}
                @if($pesanan->lapangan)
                    <div class="mt-4 mb-2">
                        <p class="text-vault-text font-medium mb-1"><strong>Rincian Tarif per Jam:</strong></p>
                        <ul class="list-disc list-inside text-sm text-vault-muted">
                            @foreach($pesanan->lapangan->rincianTarif(explode(', ', $pesanan->jam)) as $rincian)
                                <li>{{ $rincian['jam'] }} WIB — {{ $rincian['label'] }}: {{ 'Rp ' . number_format($rincian['tarif'], 0, ',', '.') }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p class="text-vault-text mb-4"><strong>Total Bayar:</strong> {{ 'Rp ' . number_format($pesanan->total_biaya, 0, ',', '.') }}</p>

                {{-- Blok pembayaran --}}
                <div class="mb-4 p-4 rounded-xl border border-vault-border bg-vault-surface">
                    <p class="text-vault-text font-medium mb-2"><strong>Pembayaran</strong></p>
                    <p class="text-sm text-vault-text mb-1"><strong>Jenis Pembayaran:</strong> {{ $pesanan->jenis_pembayaran_label }}</p>
                    <p class="text-sm text-vault-text mb-1"><strong>Metode Pembayaran:</strong> {{ $pesanan->metode_pembayaran_label }}</p>
                    @if($pesanan->jenis_pembayaran === 'dp')
                        <p class="text-sm text-vault-text mb-1"><strong>DP (50%):</strong> {{ 'Rp ' . number_format($pesanan->jumlah_dp, 0, ',', '.') }}</p>
                        <p class="text-sm text-vault-text mb-1"><strong>Sisa Bayar (di lokasi):</strong> {{ 'Rp ' . number_format($pesanan->sisa_bayar, 0, ',', '.') }}</p>
                    @endif
                    <p class="text-sm text-vault-text"><strong>Status Pembayaran:</strong> {{ $pesanan->status_pembayaran_label }}</p>
                </div>

                <p>
                    @if($pesanan->status === 'accepted')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ 'Status Transaksi: ' . $pesanan->status_label }}</span>
                    @elseif($pesanan->status === 'rejected' || $pesanan->status === 'cancelled')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ 'Status Transaksi: ' . $pesanan->status_label }}</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ 'Status Transaksi: ' . $pesanan->status_label }}</span>
                    @endif
                </p>

                <div class="mt-4">
                    <a href="{{ $pesanan->whatsappKonfirmasiUrl(config('msc.wa_admin_1', (config('msc.wa_admin')[0] ?? '0812-6333-3602'))) }}"
                       target="_blank" rel="noopener"
                       class="inline-flex min-h-11 items-center gap-2 px-5 py-3 rounded-full bg-zeus-500 text-black font-semibold hover:bg-zeus-600">
                        <i class="fa-brands fa-whatsapp"></i>
                        Konfirmasi via WhatsApp
                    </a>
                    <p class="text-xs text-vault-muted mt-2">Konfirmasi ke admin ({{ config('msc.wa_admin')[0] ?? '0812-6333-3602' }}) setelah Anda melakukan pembayaran.</p>
                </div>

                {{-- Bukti pembayaran: upload hanya untuk pesanan pending,
                     sesuai validasi uploadPaymentProof(); kalau sudah ada
                     bukti, tampilkan tautan untuk melihatnya. --}}
                <div class="mt-4">
                    @if($pesanan->bukti_pembayaran)
                        <p class="text-vault-text mb-2">
                            <strong>Bukti Pembayaran:</strong>
                            <a href="{{ route('customer.booking.payment-proof', $pesanan->id) }}" class="text-zeus-500 hover:underline">Lihat Bukti Pembayaran</a>
                        </p>
                    @endif

                    @if($pesanan->status === 'pending')
                        <form action="{{ route('customer.booking.upload-payment', $pesanan->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                            @csrf
                            <label for="bukti_pembayaran" class="block text-sm font-medium text-vault-text mb-1">
                                {{ $pesanan->bukti_pembayaran ? 'Ganti Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                            </label>
                            {{-- <x-upload /> butuh Livewire, jadi input file
                                 tetap native agar form POST biasa tetap jalan. --}}
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/jpeg,image/png,image/jpg" class="border border-vault-border rounded w-full p-2 min-h-11 mb-2 bg-vault-surface text-vault-text" required>
                            @error('bukti_pembayaran')
                                <p class="text-rose-400 text-sm mb-2">{{ $message }}</p>
                            @enderror
                            @if($errors->has('error'))
                                <p class="text-rose-400 text-sm mb-2">{{ $errors->first('error') }}</p>
                            @endif
                            <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-full bg-zeus-500 px-5 font-semibold text-black hover:bg-zeus-600">
                                Upload Bukti
                            </button>
                            <p class="text-sm text-vault-muted mt-1">Format JPEG/PNG/JPG, maksimal 2 MB.</p>
                        </form>
                    @endif
                </div>

                <div class="flex justify-between mt-4">
                    <button type="button" class="inline-flex items-center justify-center min-h-11 rounded-full bg-red-500 px-5 font-semibold text-black hover:opacity-90" @click="cancelOpen = true">
                        Batalkan Booking
                    </button>
                </div>

                <!-- Modal konfirmasi batal (Alpine; form DELETE sama seperti sebelumnya) -->
                <div x-show="cancelOpen" x-transition.opacity x-cloak @keydown.escape.window="cancelOpen = false" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
                    <div class="bg-vault-surface rounded-lg p-6 max-w-sm mx-auto" @click.away="cancelOpen = false">
                        <h2 class="text-xl font-bold mb-4 text-vault-text">Konfirmasi</h2>
                        <p class="mb-4 text-vault-text">Apakah Anda yakin ingin membatalkan pesanan ini?</p>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt" @click="cancelOpen = false">Batal</button>
                            <form action="{{ route('customer.bookinglap.cancel', $pesanan->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-red-500 px-4 font-semibold text-black hover:opacity-90">Ya, Batalkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
