@extends('Superadmin.superadmin_layout')

@section('title', 'Edit User - Superadmin')

@section('header', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card class="p-6">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-user-edit text-primary-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Edit Pengguna</h2>
                <p class="text-sm text-gray-600">Ubah informasi pengguna: {{ $user->nama }}</p>
            </div>
        </div>

        @if($errors->any())
            <x-errors class="mb-4" />
        @endif

        <form action="{{ route('superadmin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input label="Nama Lengkap" name="nama" :value="old('nama', $user->nama)" placeholder="Masukkan nama lengkap" required />

                <x-input label="Username" name="username" :value="old('username', $user->username)" placeholder="Masukkan username" required />

                <div class="md:col-span-2">
                    <x-input label="Email" type="email" name="email" :value="old('email', $user->email)" placeholder="Masukkan alamat email" required />
                </div>

                @if($user->id === auth()->id() && $user->role === 'superadmin')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select disabled class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                            <option>Superadmin</option>
                        </select>
                        {{-- Role sendiri dikunci: input hidden menjaga nilai
                             tetap terkirim agar validasi update tidak gagal. --}}
                        <input type="hidden" name="role" value="superadmin">
                        <p class="text-xs text-amber-600 mt-1">Anda tidak dapat mengubah role akun Anda sendiri.</p>
                    </div>
                @else
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            {{-- Controller edit() tidak mengirim $roles, jadi
                                 opsi di-hardcode seperti view lama. --}}
                            <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer</option>
                        </select>
                        @error('role')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <x-input label="No. Telepon" type="tel" name="no_hp" :value="old('no_hp', $user->no_hp)" placeholder="Masukkan nomor telepon" />

                <div class="md:col-span-2">
                    <x-input label="Tanggal Lahir" type="date" name="tanggal_lahir" :value="old('tanggal_lahir', $user->tanggal_lahir)" />
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- <x-password /> punya tombol tampilkan/sembunyikan
                         bawaan, jadi JS togglePassword() dan
                         showCurrentPassword() (menarget elemen yang
                         tidak ada di markup) dihapus. --}}
                    <x-password label="Password Baru" name="password" placeholder="Kosongkan jika tidak ingin mengubah" />

                    <x-password label="Konfirmasi Password Baru" name="password_confirmation" placeholder="Ulangi password baru" />
                </div>
                <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ingin mengubah password. Password baru harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.</p>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <x-button href="{{ route('superadmin.users') }}" color="secondary">Batal</x-button>
                <x-button type="submit" color="primary">
                    <i class="fas fa-save mr-2"></i>Update Pengguna
                </x-button>
            </div>
        </form>
    </x-card>

    <!-- Informasi User -->
    <x-card class="p-6 mt-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi User</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-gray-500">ID User</p>
                <p class="font-medium text-gray-900">#{{ $user->id }}</p>
            </div>
            <div>
                <p class="text-gray-500">Terdaftar</p>
                <p class="font-medium text-gray-900">{{ $user->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Terakhir Diupdate</p>
                <p class="font-medium text-gray-900">{{ $user->updated_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
