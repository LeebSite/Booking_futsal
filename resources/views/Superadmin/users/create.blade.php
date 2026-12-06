@extends('Superadmin.superadmin_layout')

@section('title', 'Tambah Pengguna - Superadmin')

@section('header', 'Tambah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
         JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
         gagal, seluruh form ikut hilang. --}}
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-user-plus text-primary-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-vault-text">Tambah Pengguna Baru</h2>
                <p class="text-sm text-vault-muted">Buat akun pengguna baru untuk sistem</p>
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
                    <label for="role" class="block text-sm font-medium text-vault-text mb-1">Role</label>
                    <select name="role" id="role" required class="w-full px-3 py-2 border border-vault-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Role</option>
                        {{-- Controller create() tidak mengirim $roles, jadi
                             opsi di-hardcode seperti view lama. --}}
                        <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('role')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <x-input label="No. Telepon" type="tel" name="no_hp" :value="old('no_hp')" placeholder="Masukkan nomor telepon" />

                <div class="md:col-span-2">
                    <x-input label="Tanggal Lahir" type="date" name="tanggal_lahir" :value="old('tanggal_lahir')" />
                </div>
            </div>

            <div class="border-t border-vault-border pt-6">
                <h3 class="text-lg font-medium text-vault-text mb-4">Informasi Password</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Input kata sandi native (bukan <x-password>):
                         <x-password> merender type yang diikat Alpine
                         dengan fallback statis type="text", sehingga
                         kata sandi bisa tampil plaintext kalau JS
                         tidak jalan. Toggle di bawah vanilla JS. --}}
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-vault-text">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required
                                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 pr-11 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                            <button type="button" class="absolute inset-y-0 right-0 flex h-12 w-11 items-center justify-center text-vault-muted hover:text-vault-text" data-password-toggle="password" aria-label="Lihat atau sembunyikan kata sandi">
                                <i class="fas fa-eye text-sm" data-password-icon-show></i>
                                <i class="fas fa-eye-slash hidden text-sm" data-password-icon-hide></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-vault-text">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required
                                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 pr-11 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                            <button type="button" class="absolute inset-y-0 right-0 flex h-12 w-11 items-center justify-center text-vault-muted hover:text-vault-text" data-password-toggle="password_confirmation" aria-label="Lihat atau sembunyikan konfirmasi kata sandi">
                                <i class="fas fa-eye text-sm" data-password-icon-show></i>
                                <i class="fas fa-eye-slash hidden text-sm" data-password-icon-hide></i>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-vault-muted mt-2">Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.</p>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-vault-border">
                <x-button href="{{ route('superadmin.users') }}" color="secondary">Batal</x-button>
                <x-button type="submit" color="primary">
                    <i class="fas fa-save mr-2"></i>Simpan Pengguna
                </x-button>
            </div>
        </form>
    </div>
</div>

<script>
    // Toggle lihat/sembunyikan kata sandi (vanilla JS; default tersembunyi).
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-password-toggle'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            var iconShow = btn.querySelector('[data-password-icon-show]');
            var iconHide = btn.querySelector('[data-password-icon-hide]');
            if (iconShow) iconShow.classList.toggle('hidden', show);
            if (iconHide) iconHide.classList.toggle('hidden', !show);
        });
    });
</script>
@endsection
