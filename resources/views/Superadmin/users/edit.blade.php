@extends('Superadmin.superadmin_layout')

@section('title', 'Ubah Pengguna - Superadmin')

@section('header', 'Ubah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
         JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
         gagal, seluruh form ikut hilang. --}}
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-user-edit text-primary-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-vault-text">Edit Pengguna</h2>
                <p class="text-sm text-vault-muted">Ubah informasi pengguna: {{ $user->nama }}</p>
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
                        <label class="block text-sm font-medium text-vault-text mb-1">Role</label>
                        <select disabled class="w-full px-3 py-2 border border-vault-border rounded-lg bg-vault-surface text-vault-muted cursor-not-allowed">
                            <option>Superadmin</option>
                        </select>
                        {{-- Role sendiri dikunci: input hidden menjaga nilai
                             tetap terkirim agar validasi update tidak gagal. --}}
                        <input type="hidden" name="role" value="superadmin">
                        <p class="text-xs text-amber-600 mt-1">Anda tidak dapat mengubah role akun Anda sendiri.</p>
                    </div>
                @else
                    <div>
                        <label for="role" class="block text-sm font-medium text-vault-text mb-1">Role</label>
                        <select name="role" id="role" required class="w-full px-3 py-2 border border-vault-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            {{-- Controller edit() tidak mengirim $roles, jadi
                                 opsi di-hardcode seperti view lama. --}}
                            <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer</option>
                        </select>
                        @error('role')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <x-input label="No. Telepon" type="tel" name="no_hp" :value="old('no_hp', $user->no_hp)" placeholder="Masukkan nomor telepon" />

                <div class="md:col-span-2">
                    <x-input label="Tanggal Lahir" type="date" name="tanggal_lahir" :value="old('tanggal_lahir', $user->tanggal_lahir)" />
                </div>
            </div>

            <div class="border-t border-vault-border pt-6">
                <h3 class="text-lg font-medium text-vault-text mb-4">Ubah Password (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Input kata sandi native (bukan <x-password>):
                         <x-password> merender type yang diikat Alpine
                         dengan fallback statis type="text", sehingga
                         kata sandi bisa tampil plaintext kalau JS
                         tidak jalan. Toggle di bawah vanilla JS. --}}
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-vault-text">Password Baru</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" autocomplete="new-password"
                                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 pr-11 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                            <button type="button" class="absolute inset-y-0 right-0 flex h-12 w-11 items-center justify-center text-vault-muted hover:text-vault-text" data-password-toggle="password" aria-label="Lihat atau sembunyikan kata sandi">
                                <i class="fas fa-eye text-sm" data-password-icon-show></i>
                                <i class="fas fa-eye-slash hidden text-sm" data-password-icon-hide></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-vault-text">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password"
                                   class="h-12 w-full rounded-lg border border-vault-border bg-vault-background px-3 pr-11 text-sm text-vault-text placeholder:text-vault-faint focus:border-zeus-500 focus:outline-none focus:ring-2 focus:ring-zeus-500/40">
                            <button type="button" class="absolute inset-y-0 right-0 flex h-12 w-11 items-center justify-center text-vault-muted hover:text-vault-text" data-password-toggle="password_confirmation" aria-label="Lihat atau sembunyikan konfirmasi kata sandi">
                                <i class="fas fa-eye text-sm" data-password-icon-show></i>
                                <i class="fas fa-eye-slash hidden text-sm" data-password-icon-hide></i>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-vault-muted mt-2">Kosongkan jika tidak ingin mengubah password. Password baru harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka.</p>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-vault-border">
                <x-button href="{{ route('superadmin.users') }}" color="secondary">Batal</x-button>
                <x-button type="submit" color="primary">
                    <i class="fas fa-save mr-2"></i>Update Pengguna
                </x-button>
            </div>
        </form>
    </div>

    <!-- Informasi User -->
    <div class="mt-6 rounded-2xl border border-vault-border bg-vault-surface p-6">
        <h3 class="text-lg font-medium text-vault-text mb-4">Informasi Pengguna</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-vault-muted">ID Pengguna</p>
                <p class="font-medium text-vault-text">#{{ $user->id }}</p>
            </div>
            <div>
                <p class="text-vault-muted">Terdaftar</p>
                <p class="font-medium text-vault-text">{{ $user->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-vault-muted">Terakhir Diupdate</p>
                <p class="font-medium text-vault-text">{{ $user->updated_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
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
