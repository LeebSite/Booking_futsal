@extends('admin.admin_layout')

@section('title', 'Kelola Lapangan - Andi\'s Futsal')
@section('header', 'Lapangan')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6" x-data="{ deleteOpen: false, deleteAction: '', deleteName: '' }">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Lapangan</h1>
            <p class="text-gray-600 mt-1">Tambah, ubah, atau hapus lapangan futsal</p>
        </div>
        <x-button href="{{ route('lapangan.create') }}" color="primary">
            <i class="fas fa-plus mr-2"></i>Tambah Lapangan
        </x-button>
    </div>

    @if(session('success'))
        <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-4" />
    @endif

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    @php
        $headers = [
            ['index' => 'id', 'label' => '#'],
            ['index' => 'lapangan', 'label' => 'Lapangan'],
            ['index' => 'deskripsi', 'label' => 'Deskripsi'],
            ['index' => 'harga', 'label' => 'Harga'],
            ['index' => 'status', 'label' => 'Status'],
            ['index' => 'foto', 'label' => 'Foto'],
            ['index' => 'aksi', 'label' => 'Aksi'],
        ];
    @endphp

    @if($lapangan->count())
        <x-table :$headers :rows="$lapangan">
            @interact('column_lapangan', $row)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-700">
                        {{ strtoupper(substr($row->nama_lapangan, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-gray-800 text-xs">{{ $row->nama_lapangan }}</div>
                        <div class="text-xs text-gray-500">ID: {{ $row->id }}</div>
                    </div>
                </div>
            @endinteract

            @interact('column_harga', $row)
                <div class="font-medium text-gray-800 text-xs">Rp{{ number_format($row->harga_per_jam, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-500">per jam</div>
            @endinteract

            @interact('column_status', $row)
                @if(($row->status ?? 'tersedia') === 'tersedia')
                    <x-badge :text="ucfirst($row->status)" color="green" />
                @elseif(($row->status ?? 'tersedia') === 'maintenance')
                    <x-badge :text="ucfirst($row->status)" color="amber" />
                @else
                    <x-badge :text="ucfirst($row->status ?? 'tersedia')" color="red" />
                @endif
            @endinteract

            @interact('column_foto', $row)
                @if($row->foto)
                    <img src="{{ asset('storage/' . $row->foto) }}" alt="{{ $row->nama_lapangan }}" class="w-16 h-16 object-cover rounded-md">
                @else
                    <span class="text-xs text-gray-500">Tidak ada foto</span>
                @endif
            @endinteract

            @interact('column_aksi', $row)
                <div class="flex items-center gap-2">
                    <x-button href="{{ route('lapangan.edit', $row->id) }}" color="secondary" sm title="Ubah">
                        <i class="fas fa-edit"></i>
                    </x-button>
                    <x-button type="button" color="red" sm title="Hapus"
                        @click="deleteAction = '{{ route('lapangan.destroy', $row->id) }}'; deleteName = '{{ $row->nama_lapangan }}'; deleteOpen = true">
                        <i class="fas fa-trash"></i>
                    </x-button>
                </div>
            @endinteract
        </x-table>
    @else
        <x-card class="p-8 text-center">
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-futbol text-gray-400 text-lg"></i>
            </div>
            <p class="text-xs text-gray-500">Belum ada lapangan</p>
        </x-card>
    @endif

    <!-- Modal konfirmasi hapus (Alpine; menggantikan confirm() bawaan) -->
    <div x-show="deleteOpen" x-transition.opacity x-cloak @keydown.escape.window="deleteOpen = false" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 max-w-sm mx-auto" @click.away="deleteOpen = false">
            <h2 class="text-xl font-bold mb-4">Hapus Lapangan</h2>
            <p class="mb-4">Apakah Anda yakin ingin menghapus lapangan <strong x-text="deleteName"></strong>? Lapangan tidak dapat dihapus jika masih memiliki booking aktif.</p>
            <div class="flex justify-end gap-2">
                <x-button type="button" color="secondary" @click="deleteOpen = false">Batal</x-button>
                <form :action="deleteAction" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" color="red">Hapus</x-button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
