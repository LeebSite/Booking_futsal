@extends('admin.admin_layout')

@section('title', 'Daftar Pesanan - Andi\'s Futsal')
@section('header', 'Pesanan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Daftar Pesanan Booking</h1>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded-lg mb-4">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2 text-green-600"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded-lg mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Compact Table -->
        <x-compact-table
            :headers="['#', 'Pemesan', 'Lapangan', 'Jam', 'Jadwal', 'Bukti', 'Status', 'Aksi']"
            searchable="true"
            searchPlaceholder="Cari pesanan...">

            @forelse($pesanan as $index => $order)
                <x-compact-table-row>
                    <x-compact-table-cell>
                        <span class="table-row-number">{{ $index + 1 }}</span>
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <x-compact-table-avatar
                            :name="$order->nama_lengkap"
                            color="blue">
                            <div class="text-xs text-gray-500">#{{ $order->id }}</div>
                        </x-compact-table-avatar>
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <div class="font-medium text-gray-800 text-xs">{{ $order->lapangan->nama_lapangan }}</div>
                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($order->tanggal)->format('d M Y') }}</div>
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <div class="font-medium text-gray-800 text-xs">{{ $order->jumlah_jam }} jam</div>
                        <x-compact-table-number :value="$order->total_biaya" format="currency" class="text-xs text-gray-500" />
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <div class="text-xs text-gray-700">{{ implode(', ', explode(',', $order->jam)) }}</div>
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        @if($order->bukti_pembayaran)
                            <a href="{{ route('admin.booking.payment-proof', $order->id) }}"
                               target="_blank"
                               class="text-blue-600 hover:text-blue-700 text-xs font-medium">
                                <i class="fas fa-external-link-alt mr-1"></i>Lihat
                            </a>
                        @else
                            <div class="w-6 h-6 bg-gray-100 flex items-center justify-center rounded shadow-sm">
                                <i class="fas fa-receipt text-gray-400 text-xs"></i>
                            </div>
                        @endif
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <x-compact-status-badge :status="$order->status ?? 'pending'" type="pill">
                            {{ ucfirst($order->status ?? 'pending') }}
                        </x-compact-status-badge>
                    </x-compact-table-cell>
                    <x-compact-table-cell>
                        <x-compact-action-buttons>
                            @if(($order->status ?? 'pending') === 'pending')
                                <a href="{{ route('admin.booking.show', $order->id) }}" class="compact-btn compact-btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.booking.accept', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="compact-btn compact-btn-sm compact-btn-success" title="Terima">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.booking.reject', $order->id) }}" method="POST" class="inline-block mt-2">
                                    @csrf
                                    <textarea name="alasan_penolakan" rows="2" required minlength="10" maxlength="500" placeholder="Alasan penolakan (min. 10 karakter)" class="w-full text-xs border border-gray-300 rounded px-2 py-1 mb-1">{{ old('alasan_penolakan') }}</textarea>
                                    @error('alasan_penolakan')
                                        <p class="text-red-600 text-xs mb-1">{{ $message }}</p>
                                    @enderror
                                    <button type="submit" class="compact-btn compact-btn-sm compact-btn-danger" title="Tolak">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-gray-500">{{ ucfirst($order->status ?? 'pending') }}</span>
                            @endif
                        </x-compact-action-buttons>
                    </x-compact-table-cell>
                </x-compact-table-row>
            @empty
                <x-compact-table-row>
                    <x-compact-table-cell colspan="8" align="center">
                        <div class="py-8 text-center">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-calendar-times text-gray-400 text-lg"></i>
                            </div>
                            <p class="text-xs text-gray-500">Tidak ada pesanan yang ditemukan</p>
                        </div>
                    </x-compact-table-cell>
                </x-compact-table-row>
            @endforelse
        </x-compact-table>
    </div>
@endsection