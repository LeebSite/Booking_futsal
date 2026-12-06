@extends('Superadmin.superadmin_layout')

@section('title', 'Add New User - Superadmin')

@section('header', 'Add New User')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card class="p-6">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-user-plus text-primary-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Tambah Pengguna Baru</h2>
                <p class="text-sm text-gray-600">Buat akun pengguna baru untuk sistem</p>
            </div>
        </div>

        @if($errors->any())
            <x-errors class="mb-4" />
        @endif

        <form action="{{ route('superadmin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input label="Nama Lengkap" name="nama" :value="old('nama')" placeholder="Masukkan nama lengkap" required />

                <x-input label="Username" name="username" :value="old('username')" placeholder="Masukkan username" required />

                <div class="md:col-span-2">
                    <x-input label="Email" type="email" name="email" :value="old('email')" placeholder="Masukkan alamat email" required />
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" id="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Role</option>
                        {{-- Controller create() tidak mengirim $roles, jadi
                             opsi di-hardcode seperti view lama. --}}
                        <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <x-input label="No. Telepon" type="tel" name="no_hp" :value="old('no_hp')" placeholder="Masukkan nomor telepon" />

                <div class="md:col-span-2">
                    <x-input label="Tanggal Lahir" type="date" name="tanggal_lahir" :value="old('tanggal_lahir')" />
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Password</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- <x-password /> punya tombol tampilkan/sembunyikan
                         bawaan, jadi JS togglePassword() dihapus. --}}
                    <x-password label="Password" name="password" placeholder="Minimal 8 karakter" required />

                    <x-password label="Konfirmasi Password" name="password_confirmation" placeholder="Ulangi password" required />
                </div>
                <p class="text-xs text-gray-500 mt-2">Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.</p>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <x-button href="{{ route('superadmin.users') }}" color="secondary">Batal</x-button>
                <x-button type="submit" color="primary">
                    <i class="fas fa-save mr-2"></i>Simpan Pengguna
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
