@extends('admin.admin_layout')

@section('title', 'Edit Lapangan - Andi\'s Futsal')
@section('header', 'Edit Lapangan')

@section('content')
<x-card class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Lapangan</h1>

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <x-input label="Nama Lapangan" name="nama_lapangan" :value="old('nama_lapangan', $lapangan->nama_lapangan)" placeholder="Nama Lapangan" required class="mb-4" />
        <x-textarea label="Deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Lapangan" class="mb-4">{{ old('deskripsi', $lapangan->deskripsi) }}</x-textarea>

        <x-input label="Harga per Jam (Rp)" type="number" name="harga_per_jam" :value="old('harga_per_jam', $lapangan->harga_per_jam)" placeholder="Contoh: 150000" required class="mb-4" />

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                <option value="tersedia" {{ old('status', $lapangan->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="maintenance" {{ old('status', $lapangan->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                <option value="tidak_tersedia" {{ old('status', $lapangan->status) === 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
            </select>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto Lapangan</label>
            @if($lapangan->foto)
                <img src="{{ Storage::url($lapangan->foto) }}" alt="Foto {{ $lapangan->nama_lapangan }}" class="w-48 h-48 object-cover rounded-lg mb-4">
            @endif
            {{-- Input file tetap native (<x-upload /> butuh Livewire). --}}
            <input type="file" name="foto" id="foto" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <x-button type="submit" color="primary">Update Lapangan</x-button>
            <x-button href="{{ route('lapangan.index') }}" color="secondary">Batal</x-button>
        </div>
    </form>
</x-card>
@endsection
