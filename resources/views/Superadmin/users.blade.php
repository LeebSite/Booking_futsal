@extends('Superadmin.superadmin_layout')

@section('title', 'Manage Users - Superadmin')

@section('header', 'User Management')

@section('content')
<div x-data="{ deleteOpen: false, deleteAction: '', deleteName: '' }">
    <x-card class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Daftar Pengguna</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola semua pengguna sistem</p>
            </div>
            <x-button href="{{ route('superadmin.users.create') }}" color="primary">
                <i class="fas fa-plus mr-2"></i>Add New User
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
                <label for="filter-role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select id="filter-role" name="role" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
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
                ['index' => 'user', 'label' => 'User'],
                ['index' => 'username', 'label' => 'Username'],
                ['index' => 'email', 'label' => 'Email'],
                ['index' => 'role', 'label' => 'Role'],
                ['index' => 'joined', 'label' => 'Joined'],
                ['index' => 'aksi', 'label' => 'Actions'],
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
                            <div class="text-sm font-medium text-gray-900">{{ $row->nama }}</div>
                            <div class="text-sm text-gray-500">ID: {{ $row->id }}</div>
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
                    <div class="text-sm text-gray-900">{{ $row->created_at->format('d M Y') }}</div>
                    <div class="text-sm text-gray-500">{{ $row->created_at->diffForHumans() }}</div>
                @endinteract

                @interact('column_aksi', $row)
                    <div class="flex items-center space-x-2">
                        <x-button href="{{ route('superadmin.users.edit', $row->id) }}" color="secondary" sm>
                            <i class="fas fa-edit"></i> Edit
                        </x-button>
                        @if($row->role !== 'superadmin')
                            <x-button type="button" color="red" sm
                                @click="deleteAction = '{{ route('superadmin.users.destroy', $row->id) }}'; deleteName = '{{ $row->nama }}'; deleteOpen = true">
                                <i class="fas fa-trash"></i> Delete
                            </x-button>
                        @endif
                    </div>
                @endinteract
            </x-table>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @else
            <x-card class="p-8 text-center">
                <p class="text-gray-500">Belum ada pengguna yang sesuai.</p>
            </x-card>
        @endif
    </x-card>

    <!-- Modal konfirmasi hapus (Alpine) -->
    <div x-show="deleteOpen" x-transition.opacity x-cloak @keydown.escape.window="deleteOpen = false" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 max-w-sm mx-auto" @click.away="deleteOpen = false">
            <h2 class="text-xl font-bold mb-4">Hapus Pengguna</h2>
            <p class="mb-4">Apakah Anda yakin ingin menghapus pengguna <strong x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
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
