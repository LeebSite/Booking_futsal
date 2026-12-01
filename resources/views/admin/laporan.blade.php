@extends('admin.admin_layout')

@section('title', 'Laporan Keuangan - Andi\'s Futsal')
@section('header', 'Laporan')

@section('content')
<div class="container mx-auto p-5">
    <h1 class="text-2xl font-bold mb-6">Laporan Keuangan</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Booking</p>
            <p class="text-2xl font-bold">{{ $ringkasan['total'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Diterima</p>
            <p class="text-2xl font-bold text-green-600">{{ $ringkasan['accepted'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Menunggu</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $ringkasan['pending'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="text-2xl font-bold">Rp {{ number_format($ringkasan['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.laporan') }}" class="flex gap-3 mb-6">
        <input type="month" name="bulan" value="{{ request('bulan') }}" class="border border-gray-300 rounded-md p-2">
        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-md hover:bg-indigo-600">Filter</button>
        <a href="{{ route('admin.laporan') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Reset</a>
    </form>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Pemesan</th>
                    <th class="p-4">Lapangan</th>
                    <th class="p-4">Jam</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $item)
                    <tr class="border-b">
                        <td class="p-4">{{ $item->tanggal->format('d M Y') }}</td>
                        <td class="p-4">{{ $item->pengguna->nama ?? $item->nama_lengkap }}</td>
                        <td class="p-4">{{ $item->lapangan->nama_lapangan ?? '-' }}</td>
                        <td class="p-4">{{ $item->jam }}</td>
                        <td class="p-4">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                        <td class="p-4">{{ $item->status_label }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pesanan->links() }}</div>
</div>
@endsection
