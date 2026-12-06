@extends('admin.admin_layout')

@section('title', 'Tambah Lapangan - Andi\'s Futsal')
@section('header', 'Tambah Lapangan')

@section('content')
<x-card class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Tambah Lapangan</h1>

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    <form action="{{ route('lapangan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-input label="Nama Lapangan" name="nama_lapangan" placeholder="Nama Lapangan" required class="mb-4" />
        <x-textarea label="Deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Lapangan" class="mb-4" />

        <x-input label="Harga per Jam (Rp)" type="number" name="harga_per_jam" placeholder="Contoh: 150000" required class="mb-4" />

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                <option value="tersedia">Tersedia</option>
                <option value="maintenance">Maintenance</option>
                <option value="tidak_tersedia">Tidak Tersedia</option>
            </select>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto Lapangan</label>
            {{-- Input file tetap native (<x-upload /> butuh Livewire). --}}
            <input type="file" name="foto" id="foto" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <x-button type="submit" color="primary">Simpan Lapangan</x-button>
            <x-button href="{{ route('lapangan.index') }}" color="secondary">Batal</x-button>
        </div>
    </form>
</x-card>
@endsection
