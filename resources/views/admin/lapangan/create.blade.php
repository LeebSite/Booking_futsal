@extends('admin.admin_layout')

@section('title', 'Tambah Lapangan - Malay Sport Centre')
@section('header', 'Tambah Lapangan')

@section('content')
{{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
     JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
     gagal, seluruh form ikut hilang. --}}
<div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
    <h1 class="text-2xl font-bold mb-6 text-vault-text">Tambah Lapangan</h1>

    @if($errors->any())
        <x-errors class="mb-4" />
    @endif

    <form action="{{ route('lapangan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-input label="Nama Lapangan" name="nama_lapangan" placeholder="Nama Lapangan" required class="mb-4 min-h-11" />
        <x-textarea label="Deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi Lapangan" class="mb-4 min-h-11" />

        <div class="mb-4">
            <label for="kategori" class="block text-sm font-medium text-vault-text mb-1">Kategori</label>
            <select name="kategori" id="kategori" class="w-full px-3 py-2 border border-vault-border bg-vault-surface text-vault-text min-h-11 rounded-lg focus:ring-2 focus:ring-zeus-500 focus:border-zeus-500" required>
                <option value="">Pilih Kategori</option>
                @foreach(\App\Models\Lapangan::kategoriOptions() as $value => $label)
                    <option value="{{ $value }}" {{ old('kategori') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('kategori')
                <p class="text-rose-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <x-input label="Harga Siang (Rp) — 06.00–17.00" type="number" name="harga_siang" :value="old('harga_siang')" placeholder="Contoh: 100000" min="0" required class="mb-4 min-h-11" />
        @error('harga_siang')
            <p class="text-rose-400 text-sm mt-1 mb-4">{{ $message }}</p>
        @enderror

        <x-input label="Harga Malam (Rp) — 17.00–00.00" type="number" name="harga_malam" :value="old('harga_malam')" placeholder="Contoh: 130000" min="0" required class="mb-4 min-h-11" />
        @error('harga_malam')
            <p class="text-rose-400 text-sm mt-1 mb-4">{{ $message }}</p>
        @enderror

        <x-input label="Harga Dini Hari (Rp) — 00.00–06.00" type="number" name="harga_dinihari" :value="old('harga_dinihari')" placeholder="Contoh: 85000" min="0" required class="mb-4 min-h-11" />
        @error('harga_dinihari')
            <p class="text-rose-400 text-sm mt-1 mb-4">{{ $message }}</p>
        @enderror

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-vault-text mb-1">Status</label>
            <select name="status" id="status" class="w-full px-3 py-2 border border-vault-border bg-vault-surface text-vault-text min-h-11 rounded-lg focus:ring-2 focus:ring-zeus-500 focus:border-zeus-500" required>
                <option value="tersedia">Tersedia</option>
                <option value="maintenance">Maintenance</option>
                <option value="tidak_tersedia">Tidak Tersedia</option>
            </select>
            @error('status')
                <p class="text-rose-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="foto" class="block text-sm font-medium text-vault-text mb-1">Foto Lapangan</label>
            {{-- Input file tetap native (<x-upload /> butuh Livewire). --}}
            <input type="file" name="foto" id="foto" class="w-full px-3 py-2 border border-vault-border bg-vault-surface text-vault-text min-h-11 rounded-lg" required>
            @error('foto')
                <p class="text-rose-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">Simpan Lapangan</button>
            <a href="{{ route('lapangan.index') }}" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt">Batal</a>
        </div>
    </form>
</div>
@endsection
