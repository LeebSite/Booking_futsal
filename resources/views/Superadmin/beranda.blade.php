@extends('Superadmin.superadmin_layout')

@section('title', 'Dashboard - Superadmin')
@section('header', 'Dashboard Superadmin')
@section('subtitle', 'Selamat datang kembali! Kelola seluruh sistem dari sini.')

@section('content')
<div class="space-y-6">
    {{-- CATATAN: angka di halaman ini masih hardcode seperti view lama
         (1.180 customer, 8 admin, dst.) padahal controller sudah
         mengirim $stats dan $recentUsers — sengaja TIDAK diubah di
         langkah ini karena mengubah data yang ditampilkan; perlu
         keputusan terpisah apakah mau dihubungkan ke $stats. --}}

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Customer</p>
                    <p class="text-3xl font-bold text-gray-900">1,180</p>
                    <p class="text-sm text-green-600 font-medium">+12% dari bulan lalu</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </x-card>

        <x-card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Admin</p>
                    <p class="text-3xl font-bold text-gray-900">8</p>
                    <p class="text-sm text-green-600 font-medium">+2 admin baru</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-shield text-green-600 text-xl"></i>
                </div>
            </div>
        </x-card>

        <x-card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Booking Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-900">24</p>
                    <p class="text-sm text-blue-600 font-medium">18 terkonfirmasi</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                </div>
            </div>
        </x-card>

        <x-card class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pendapatan Bulan Ini</p>
                    <p class="text-3xl font-bold text-gray-900">Rp 8,5 Jt</p>
                    <p class="text-sm text-green-600 font-medium">+18% dari bulan lalu</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-yellow-600 text-xl"></i>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Manajemen Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Kelola Pengguna -->
        <x-card class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Kelola Pengguna</h3>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-6">Kelola semua pengguna sistem, termasuk admin dan customer. Tambah, ubah, atau hapus pengguna.</p>
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">1,180</p>
                    <p class="text-sm text-gray-600">Customer</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">8</p>
                    <p class="text-sm text-gray-600">Admin</p>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <p class="text-2xl font-bold text-purple-600">2</p>
                    <p class="text-sm text-gray-600">Superadmin</p>
                </div>
            </div>
            <x-button href="{{ route('superadmin.users') }}" color="primary" class="w-full">
                Kelola Pengguna
            </x-button>
        </x-card>

        <!-- Pengaturan Sistem -->
        <x-card class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Pengaturan Sistem</h3>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cog text-green-600"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-6">Konfigurasi sistem, pengaturan harga lapangan, dan manajemen konten.</p>
            <div class="space-y-3 mb-6">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Harga Lapangan</span>
                    <span class="text-sm text-gray-500">Rp 80.000 - 120.000</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Jam Operasional</span>
                    <span class="text-sm text-gray-500">07:00 - 23:00</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm font-medium text-gray-700">Status Sistem</span>
                    <x-badge text="Aktif" color="green" />
                </div>
            </div>
            <x-button type="button" color="secondary" class="w-full">
                Lihat Detail
            </x-button>
        </x-card>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pengguna Terbaru -->
        <div class="lg:col-span-2">
            <x-card class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Pengguna Terbaru</h3>
                    <x-button href="{{ route('superadmin.users') }}" color="secondary" sm>Lihat Semua</x-button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img class="w-10 h-10 rounded-full" src="https://ui-avatars.com/api/?name=Ahmad+Rizki&background=EC2E7B&color=fff" alt="Ahmad Rizki">
                            <div>
                                <p class="font-medium text-gray-900">Ahmad Rizki</p>
                                <p class="text-sm text-gray-500">ahmad.rizki@email.com</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <x-badge text="Customer" color="blue" />
                            <p class="text-xs text-gray-500 mt-1">2 jam lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img class="w-10 h-10 rounded-full" src="https://ui-avatars.com/api/?name=Sari+Dewi&background=EC2E7B&color=fff" alt="Sari Dewi">
                            <div>
                                <p class="font-medium text-gray-900">Sari Dewi</p>
                                <p class="text-sm text-gray-500">sari.dewi@email.com</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <x-badge text="Customer" color="blue" />
                            <p class="text-xs text-gray-500 mt-1">5 jam lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <img class="w-10 h-10 rounded-full" src="https://ui-avatars.com/api/?name=Budi+Admin&background=EC2E7B&color=fff" alt="Budi Admin">
                            <div>
                                <p class="font-medium text-gray-900">Budi Admin</p>
                                <p class="text-sm text-gray-500">budi.admin@email.com</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <x-badge text="Admin" color="green" />
                            <p class="text-xs text-gray-500 mt-1">1 hari lalu</p>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Quick Actions -->
        <x-card class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Aksi Cepat</h3>
            <div class="space-y-3">
                <x-button href="{{ route('superadmin.users.create') }}" color="primary" class="w-full justify-start">
                    <i class="fas fa-user-plus mr-2"></i>Tambah Admin
                </x-button>
                <x-button type="button" color="secondary" class="w-full justify-start">
                    <i class="fas fa-download mr-2"></i>Backup Data
                </x-button>
                <x-button type="button" color="secondary" class="w-full justify-start">
                    <i class="fas fa-chart-bar mr-2"></i>Lihat Laporan
                </x-button>
            </div>

            <!-- System Status -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Status Sistem</h4>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Server</span>
                        <x-badge text="Online" color="green" />
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Database</span>
                        <x-badge text="Normal" color="green" />
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Storage</span>
                        <span class="text-sm text-gray-500">78% terpakai</span>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    <!-- System Logs -->
    <x-card class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Log Sistem Terbaru</h3>
        <div class="space-y-3">
            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-green-600 text-xs"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">User baru terdaftar: Ahmad Rizki</p>
                    <p class="text-xs text-gray-500">2 jam lalu • IP: 192.168.1.100</p>
                </div>
            </div>
            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calendar text-blue-600 text-xs"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Booking baru dibuat oleh Sari Dewi</p>
                    <p class="text-xs text-gray-500">3 jam lalu • Lapangan A • 19:00 - 20:00</p>
                </div>
            </div>
            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation text-yellow-600 text-xs"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Pembayaran menunggu konfirmasi</p>
                    <p class="text-xs text-gray-500">4 jam lalu • Booking #1234</p>
                </div>
            </div>
        </div>
    </x-card>
</div>
@endsection
