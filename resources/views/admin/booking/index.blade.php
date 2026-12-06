@extends('admin.admin_layout')

@section('title', 'Daftar Pesanan - Malay Sport Centre')
@section('header', 'Pesanan')

@section('content')
{{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
     JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
     gagal, seluruh daftar pesanan ikut hilang. --}}
<div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
    <h1 class="text-2xl font-bold mb-4 text-vault-text">Daftar Pesanan Booking</h1>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-4" />
    @endif

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    {{-- Filter server-side (parameter status/tanggal/lapangan sudah
         didukung AdminBookingController@index, tapi view lama tidak
         pernah menampilkan form-nya). Menggantikan pencarian
         client-side pada tabel lama. --}}
    <form method="GET" action="{{ route('admin.booking.index') }}" class="flex flex-wrap items-end gap-3 mb-6">
        <div>
            <label for="filter-status" class="block text-sm font-medium text-vault-text mb-1">Status</label>
            <select id="filter-status" name="status" class="border border-vault-border bg-vault-surface text-vault-text rounded-lg px-3 py-2 min-h-11 text-sm focus:outline-none focus:ring-2 focus:ring-zeus-500">
                <option value="">Semua Status</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input label="Tanggal" type="date" name="tanggal" :value="request('tanggal')" class="min-h-11" />
        </div>
        <div>
            <label for="filter-lapangan" class="block text-sm font-medium text-vault-text mb-1">Lapangan</label>
            <select id="filter-lapangan" name="lapangan" class="border border-vault-border bg-vault-surface text-vault-text rounded-lg px-3 py-2 min-h-11 text-sm focus:outline-none focus:ring-2 focus:ring-zeus-500">
                <option value="">Semua Lapangan</option>
                @foreach($lapanganOptions as $id => $nama)
                    <option value="{{ $id }}" {{ (string) request('lapangan') === (string) $id ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">Filter</button>
        <a href="{{ route('admin.booking.index') }}" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt">Reset</a>
    </form>

    @php
        $headers = [
            ['index' => 'id', 'label' => '#'],
            ['index' => 'kode_booking', 'label' => 'Kode Booking'],
            ['index' => 'pemesan', 'label' => 'Pemesan'],
            ['index' => 'lapangan', 'label' => 'Lapangan'],
            ['index' => 'jam', 'label' => 'Jam'],
            ['index' => 'jadwal', 'label' => 'Jadwal'],
            ['index' => 'jenis_pembayaran', 'label' => 'Jenis Pembayaran'],
            ['index' => 'status_pembayaran', 'label' => 'Status Pembayaran'],
            ['index' => 'bukti', 'label' => 'Bukti'],
            ['index' => 'status', 'label' => 'Status'],
            ['index' => 'aksi', 'label' => 'Aksi'],
        ];
    @endphp

    @if($pesanan->count())
        <x-table :$headers :rows="$pesanan">
            @interact('column_kode_booking', $row)
                <div class="font-medium text-vault-text text-xs">{{ $row->kode_booking ?? '-' }}</div>
            @endinteract

            @interact('column_pemesan', $row)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-zeus-500/15 rounded-full flex items-center justify-center text-xs font-bold text-zeus-500">
                        {{ strtoupper(substr($row->nama_lengkap, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-vault-text text-xs">{{ $row->nama_lengkap }}</div>
                        <div class="text-xs text-vault-muted">#{{ $row->id }}</div>
                    </div>
                </div>
            @endinteract

            @interact('column_lapangan', $row)
                <div class="font-medium text-vault-text text-xs">{{ $row->lapangan->nama_lapangan }}</div>
                <div class="text-xs text-vault-muted">{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</div>
            @endinteract

            @interact('column_jam', $row)
                <div class="font-medium text-vault-text text-xs">{{ $row->jumlah_jam }} jam</div>
                <div class="text-xs text-vault-muted">{{ format_currency($row->total_biaya) }}</div>
            @endinteract

            @interact('column_jadwal', $row)
                <div class="text-xs text-vault-text">{{ implode(', ', explode(',', $row->jam)) }}</div>
            @endinteract

            @interact('column_jenis_pembayaran', $row)
                <div class="font-medium text-vault-text text-xs">{{ $row->jenis_pembayaran_label }}</div>
            @endinteract

            @interact('column_status_pembayaran', $row)
                @if(in_array($row->status_pembayaran, ['lunas', 'selesai', 'dp_terverifikasi'], true))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ $row->status_pembayaran_label }}</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ $row->status_pembayaran_label }}</span>
                @endif
            @endinteract

            @interact('column_bukti', $row)
                @if($row->bukti_pembayaran)
                    <a href="{{ route('admin.booking.payment-proof', $row->id) }}"
                       target="_blank"
                       class="inline-flex min-h-11 items-center text-sky-400 hover:text-sky-300 text-xs font-medium">
                        <i class="fas fa-external-link-alt mr-1"></i>Lihat
                    </a>
                @else
                    <div class="w-6 h-6 bg-vault-surface flex items-center justify-center rounded shadow-sm">
                        <i class="fas fa-receipt text-vault-faint text-xs"></i>
                    </div>
                @endif
            @endinteract

            @interact('column_status', $row)
                @if(($row->status ?? 'pending') === 'accepted')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ ucfirst($row->status) }}</span>
                @elseif(($row->status ?? 'pending') === 'pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ ucfirst($row->status) }}</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ ucfirst($row->status ?? 'pending') }}</span>
                @endif
            @endinteract

            @interact('column_aksi', $row)
                @if(($row->status ?? 'pending') === 'pending')
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.booking.show', $row->id) }}" title="Detail" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-vault-border bg-vault-surface text-vault-text hover:border-vault-volt">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.booking.accept', $row->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" title="Terima" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg bg-zeus-500 text-black hover:bg-zeus-600">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </div>
                        <form action="{{ route('admin.booking.reject', $row->id) }}" method="POST">
                            @csrf
                            <label for="alasan-penolakan-{{ $row->id }}" class="block text-xs font-medium text-vault-text mb-1">Alasan penolakan</label>
                            <textarea name="alasan_penolakan" id="alasan-penolakan-{{ $row->id }}" rows="2" required minlength="10" maxlength="500" placeholder="Alasan penolakan (min. 10 karakter)" class="w-full text-xs border border-vault-border bg-vault-surface text-vault-text placeholder:text-vault-faint rounded px-2 py-1 mb-1">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan')
                                <p class="text-rose-400 text-xs mb-1">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="inline-flex items-center justify-center gap-1 min-h-11 rounded-lg bg-red-500 px-3 font-semibold text-black hover:opacity-90">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </form>
                    </div>
                @else
                    <span class="text-xs text-vault-muted">{{ ucfirst($row->status ?? 'pending') }}</span>
                @endif
            @endinteract
        </x-table>

        {{-- Paginasi server-side (15/halaman) sudah ada di controller,
             tapi view lama tidak pernah menampilkannya. --}}
        <div class="mt-4">
            {{ $pesanan->links() }}
        </div>
    @else
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-8 text-center">
            <div class="w-12 h-12 bg-vault-surface rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-times text-vault-faint text-lg"></i>
            </div>
            <p class="text-xs text-vault-muted">Tidak ada pesanan yang ditemukan</p>
        </div>
    @endif
</div>
@endsection
