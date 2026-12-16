@extends('Superadmin.superadmin_layout')

@section('title', 'Kelola Pengguna - Superadmin')

@section('header', 'Manajemen Pengguna')

@section('content')
<div>
    {{-- Div biasa, bukan <x-card>: <x-card> memakai x-cloak dan butuh
         JS TallStackUI/Alpine untuk membuka dirinya — kalau JS itu
         gagal, seluruh daftar pengguna ikut hilang. --}}
    <div class="rounded-2xl border border-vault-border bg-vault-surface p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <div>
                <h2 class="text-xl font-semibold text-vault-text">Daftar Pengguna</h2>
                <p class="text-sm text-vault-muted mt-1">Kelola semua pengguna sistem</p>
            </div>
            <x-button href="{{ route('superadmin.users.create') }}" color="primary">
                <i class="fas fa-plus mr-2"></i>Tambah Pengguna
            </x-button>
        </div>

        @if(session('success'))
            <x-alert title="Berhasil" :text="session('success')" color="green" class="mb-4" />
        @endif

        @if($errors->any())
            <x-errors class="mb-4" />
        @endif

        {{-- Filter server-side (parameter search/role sudah didukung
             SuperadminController@users, tapi view lama tidak pernah
             menampilkan form-nya). Menggantikan pencarian client-side
             pada tabel lama. --}}
        <form method="GET" action="{{ route('superadmin.users') }}" class="flex flex-wrap items-end gap-3 mb-6">
            <div>
                <x-input label="Cari" name="search" :value="request('search')" placeholder="Nama, username, atau email" />
            </div>
            <div>
                <label for="filter-role" class="block text-sm font-medium text-vault-text mb-1">Role</label>
                <select id="filter-role" name="role" class="border border-vault-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit" color="primary">Filter</x-button>
            <x-button href="{{ route('superadmin.users') }}" color="secondary">Reset</x-button>
        </form>

        @php
            $headers = [
                ['index' => 'id', 'label' => '#'],
                ['index' => 'user', 'label' => 'Pengguna'],
                ['index' => 'username', 'label' => 'Username'],
                ['index' => 'email', 'label' => 'Email'],
                ['index' => 'role', 'label' => 'Role'],
                ['index' => 'joined', 'label' => 'Bergabung'],
                ['index' => 'aksi', 'label' => 'Aksi'],
            ];
        @endphp

        @if($users->count())
            <x-table :$headers :rows="$users">
                @interact('column_user', $row)
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($row->nama) }}&background=EC2E7B&color=fff" alt="{{ $row->nama }}">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-vault-text">{{ $row->nama }}</div>
                            <div class="text-sm text-vault-muted">ID: {{ $row->id }}</div>
                        </div>
                    </div>
                @endinteract

                @interact('column_role', $row)
                    @if($row->role === 'superadmin')
                        <x-badge :text="ucfirst($row->role)" color="pink" />
                    @elseif($row->role === 'admin')
                        <x-badge :text="ucfirst($row->role)" color="blue" />
                    @else
                        <x-badge :text="ucfirst($row->role)" color="green" />
                    @endif
                @endinteract

                @interact('column_joined', $row)
                    <div class="text-sm text-vault-text">{{ $row->created_at->format('d M Y') }}</div>
                    <div class="text-sm text-vault-muted">{{ $row->created_at->diffForHumans() }}</div>
                @endinteract

                @interact('column_aksi', $row)
                    <div class="flex items-center space-x-2">
                        <x-button href="{{ route('superadmin.users.edit', $row->id) }}" color="secondary" sm>
                            <i class="fas fa-edit"></i> Ubah
                        </x-button>
                        @if($row->role !== 'superadmin')
                            <x-button type="button" color="red" sm
                                data-delete-action="{{ route('superadmin.users.destroy', $row->id) }}" data-delete-name="{{ $row->nama }}"
                                onclick="openDeleteModal(this)">
                                <i class="fas fa-trash"></i> Hapus
                            </x-button>
                        @endif
                    </div>
                @endinteract
            </x-table>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-vault-border bg-vault-surface p-8 text-center">
                <p class="text-vault-muted">Belum ada pengguna yang sesuai.</p>
            </div>
        @endif
    </div>

    {{-- Modal konfirmasi hapus (vanilla JS, bukan Alpine — supaya
         tombol hapus tetap jalan walau Alpine tidak dimuat). --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="mx-auto max-w-sm rounded-lg border border-vault-border bg-vault-surface p-6">
            <h2 class="mb-4 text-xl font-bold text-vault-text">Hapus Pengguna</h2>
            <p class="mb-4 text-vault-text">Apakah Anda yakin ingin menghapus pengguna <strong id="delete-name"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end gap-2">
                <x-button type="button" color="secondary" onclick="closeDeleteModal()">Batal</x-button>
                <form id="delete-form" action="" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" color="red">Hapus</x-button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(btn) {
            document.getElementById('delete-name').textContent = btn.dataset.deleteName || '';
            document.getElementById('delete-form').action = btn.dataset.deleteAction || '';
            var modal = document.getElementById('delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeDeleteModal() {
            var modal = document.getElementById('delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.getElementById('delete-modal').addEventListener('click', function (e) {
            if (e.target === this) closeDeleteModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>
</div>
@endsection
