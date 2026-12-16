@extends('admin.admin_layout')

@section('title', 'Kelola Lapangan - Malay Sport Centre')
@section('header', 'Lapangan')

@section('content')
<div class="bg-vault-surface rounded-lg shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-vault-text">Kelola Lapangan</h1>
            <p class="text-vault-muted mt-1">Tambah, ubah, atau hapus lapangan futsal dan badminton</p>
        </div>
        <a href="{{ route('lapangan.create') }}" class="inline-flex items-center justify-center gap-2 min-h-11 rounded-lg bg-zeus-500 px-4 font-semibold text-black hover:bg-zeus-600">
            <i class="fas fa-plus mr-2"></i>Tambah Lapangan
        </a>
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
            ['index' => 'kategori', 'label' => 'Kategori'],
            ['index' => 'deskripsi', 'label' => 'Deskripsi'],
            ['index' => 'harga_siang', 'label' => 'Siang (06.00–17.00)'],
            ['index' => 'harga_malam', 'label' => 'Malam (17.00–00.00)'],
            ['index' => 'harga_dinihari', 'label' => 'Dini Hari (00.00–06.00)'],
            ['index' => 'status', 'label' => 'Status'],
            ['index' => 'foto', 'label' => 'Foto'],
            ['index' => 'aksi', 'label' => 'Aksi'],
        ];
    @endphp

    @if($lapangan->count())
        <x-table :$headers :rows="$lapangan">
            @interact('column_lapangan', $row)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-zeus-500/15 rounded-full flex items-center justify-center text-xs font-bold text-zeus-500">
                        {{ strtoupper(substr($row->nama_lapangan, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-vault-text text-xs">{{ $row->nama_lapangan }}</div>
                        <div class="text-xs text-vault-muted">ID: {{ $row->id }}</div>
                    </div>
                </div>
            @endinteract

            @interact('column_kategori', $row)
                <div class="font-medium text-vault-text text-xs">{{ $row->kategori_label }}</div>
            @endinteract

            @interact('column_harga_siang', $row)
                <div class="font-medium text-vault-text text-xs">{{ format_currency($row->harga_siang) }}</div>
                <div class="text-xs text-vault-muted">per jam</div>
            @endinteract

            @interact('column_harga_malam', $row)
                <div class="font-medium text-vault-text text-xs">{{ format_currency($row->harga_malam) }}</div>
                <div class="text-xs text-vault-muted">per jam</div>
            @endinteract

            @interact('column_harga_dinihari', $row)
                <div class="font-medium text-vault-text text-xs">{{ format_currency($row->harga_dinihari) }}</div>
                <div class="text-xs text-vault-muted">per jam</div>
            @endinteract

            @interact('column_status', $row)
                @if(($row->status ?? 'tersedia') === 'tersedia')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-zeus-500/15 text-zeus-500 border border-zeus-500/30">{{ ucfirst($row->status) }}</span>
                @elseif(($row->status ?? 'tersedia') === 'maintenance')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-400/15 text-amber-300 border border-amber-400/30">{{ ucfirst($row->status) }}</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-rose-400/15 text-rose-400 border border-rose-400/30">{{ ucfirst($row->status ?? 'tersedia') }}</span>
                @endif
            @endinteract

            @interact('column_foto', $row)
                @if($row->foto)
                    <img src="{{ image_url($row->foto) }}" alt="{{ $row->nama_lapangan }}" loading="lazy" referrerpolicy="no-referrer" class="w-16 h-16 object-cover rounded-md">
                @else
                    <span class="text-xs text-vault-muted">Tidak ada foto</span>
                @endif
            @endinteract

            @interact('column_aksi', $row)
                <div class="flex items-center gap-2">
                    <a href="{{ route('lapangan.edit', $row->id) }}" title="Ubah" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-vault-border bg-vault-surface text-vault-text hover:border-vault-volt">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" title="Hapus" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg bg-red-500 text-black hover:opacity-90"
                        data-delete-action="{{ route('lapangan.destroy', $row->id) }}" data-delete-name="{{ $row->nama_lapangan }}"
                        onclick="openDeleteModal(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            @endinteract
        </x-table>
    @else
        <div class="rounded-2xl border border-vault-border bg-vault-surface p-8 text-center">
            <div class="w-12 h-12 bg-vault-surface rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-futbol text-vault-faint text-lg"></i>
            </div>
            <p class="text-xs text-vault-muted">Belum ada lapangan</p>
        </div>
    @endif

    {{-- Modal konfirmasi hapus (vanilla JS, bukan Alpine — supaya
         tombol hapus tetap jalan walau Alpine tidak dimuat). --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="mx-auto max-w-sm rounded-lg border border-vault-border bg-vault-surface p-6">
            <h2 class="text-xl font-bold mb-4 text-vault-text">Hapus Lapangan</h2>
            <p class="mb-4 text-vault-text">Apakah Anda yakin ingin menghapus lapangan <strong id="delete-name"></strong>? Lapangan tidak dapat dihapus jika masih memiliki booking aktif.</p>
            <div class="flex justify-end gap-2">
                <button type="button" class="inline-flex items-center justify-center min-h-11 rounded-lg border border-vault-border bg-vault-surface px-4 font-medium text-vault-text hover:border-vault-volt" onclick="closeDeleteModal()">Batal</button>
                <form id="delete-form" action="" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded-lg bg-red-500 px-4 font-semibold text-black hover:opacity-90">Hapus</button>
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
