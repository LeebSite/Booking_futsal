@extends('admin.admin_layout')

@section('title', 'Daftar Pesanan - Andi\'s Futsal')
@section('header', 'Pesanan')

@section('content')
<x-card class="p-6">
    <h1 class="text-2xl font-bold mb-4 text-gray-800">Daftar Pesanan Booking</h1>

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
            <label for="filter-status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="filter-status" name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Status</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input label="Tanggal" type="date" name="tanggal" :value="request('tanggal')" />
        </div>
        <div>
            <label for="filter-lapangan" class="block text-sm font-medium text-gray-700 mb-1">Lapangan</label>
            <select id="filter-lapangan" name="lapangan" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Lapangan</option>
                @foreach($lapanganOptions as $id => $nama)
                    <option value="{{ $id }}" {{ (string) request('lapangan') === (string) $id ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <x-button type="submit" color="primary">Filter</x-button>
        <x-button href="{{ route('admin.booking.index') }}" color="secondary">Reset</x-button>
    </form>

    @php
        $headers = [
            ['index' => 'id', 'label' => '#'],
            ['index' => 'pemesan', 'label' => 'Pemesan'],
            ['index' => 'lapangan', 'label' => 'Lapangan'],
            ['index' => 'jam', 'label' => 'Jam'],
            ['index' => 'jadwal', 'label' => 'Jadwal'],
            ['index' => 'bukti', 'label' => 'Bukti'],
            ['index' => 'status', 'label' => 'Status'],
            ['index' => 'aksi', 'label' => 'Aksi'],
        ];
    @endphp

    @if($pesanan->count())
        <x-table :$headers :rows="$pesanan">
            @interact('column_pemesan', $row)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-700">
                        {{ strtoupper(substr($row->nama_lengkap, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-gray-800 text-xs">{{ $row->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">#{{ $row->id }}</div>
                    </div>
                </div>
            @endinteract

            @interact('column_lapangan', $row)
                <div class="font-medium text-gray-800 text-xs">{{ $row->lapangan->nama_lapangan }}</div>
                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</div>
            @endinteract

            @interact('column_jam', $row)
                <div class="font-medium text-gray-800 text-xs">{{ $row->jumlah_jam }} jam</div>
                <div class="text-xs text-gray-500">Rp{{ number_format($row->total_biaya, 0, ',', '.') }}</div>
            @endinteract

            @interact('column_jadwal', $row)
                <div class="text-xs text-gray-700">{{ implode(', ', explode(',', $row->jam)) }}</div>
            @endinteract

            @interact('column_bukti', $row)
                @if($row->bukti_pembayaran)
                    <a href="{{ route('admin.booking.payment-proof', $row->id) }}"
                       target="_blank"
                       class="text-blue-600 hover:text-blue-700 text-xs font-medium">
                        <i class="fas fa-external-link-alt mr-1"></i>Lihat
                    </a>
                @else
                    <div class="w-6 h-6 bg-gray-100 flex items-center justify-center rounded shadow-sm">
                        <i class="fas fa-receipt text-gray-400 text-xs"></i>
                    </div>
                @endif
            @endinteract

            @interact('column_status', $row)
                @if(($row->status ?? 'pending') === 'accepted')
                    <x-badge :text="ucfirst($row->status)" color="green" />
                @elseif(($row->status ?? 'pending') === 'pending')
                    <x-badge :text="ucfirst($row->status)" color="amber" />
                @else
                    <x-badge :text="ucfirst($row->status ?? 'pending')" color="red" />
                @endif
            @endinteract

            @interact('column_aksi', $row)
                @if(($row->status ?? 'pending') === 'pending')
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('admin.booking.show', $row->id) }}" color="secondary" sm title="Detail">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <form action="{{ route('admin.booking.accept', $row->id) }}" method="POST" class="inline">
                                @csrf
                                <x-button type="submit" color="green" sm title="Terima">
                                    <i class="fas fa-check"></i>
                                </x-button>
                            </form>
                        </div>
                        <form action="{{ route('admin.booking.reject', $row->id) }}" method="POST">
                            @csrf
                            <textarea name="alasan_penolakan" rows="2" required minlength="10" maxlength="500" placeholder="Alasan penolakan (min. 10 karakter)" class="w-full text-xs border border-gray-300 rounded px-2 py-1 mb-1">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan')
                                <p class="text-red-600 text-xs mb-1">{{ $message }}</p>
                            @enderror
                            <x-button type="submit" color="red" sm>
                                <i class="fas fa-times"></i> Tolak
                            </x-button>
                        </form>
                    </div>
                @else
                    <span class="text-xs text-gray-500">{{ ucfirst($row->status ?? 'pending') }}</span>
                @endif
            @endinteract
        </x-table>

        {{-- Paginasi server-side (15/halaman) sudah ada di controller,
             tapi view lama tidak pernah menampilkannya. --}}
        <div class="mt-4">
            {{ $pesanan->links() }}
        </div>
    @else
        <x-card class="p-8 text-center">
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-times text-gray-400 text-lg"></i>
            </div>
            <p class="text-xs text-gray-500">Tidak ada pesanan yang ditemukan</p>
        </x-card>
    @endif
</x-card>
@endsection
