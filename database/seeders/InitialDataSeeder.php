<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use App\Models\Lapangan;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create superadmin
        $superadmin = Pengguna::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'nama' => 'Super Administrator',
                'email' => 'superadmin@futsalbooking.com',
                'password' => $this->requireSeedPassword('SEED_SUPERADMIN_PASSWORD'),
                'no_hp' => '081234567890',
                'tanggal_lahir' => '1990-01-01',
            ]
        );

        // `role` tidak lagi fillable: isi eksplisit setelah create.
        if ($superadmin->wasRecentlyCreated) {
            $superadmin->role = 'superadmin';
            $superadmin->save();
        }

        // Create admin
        $admin = Pengguna::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator',
                'email' => 'admin@futsalbooking.com',
                'password' => $this->requireSeedPassword('SEED_ADMIN_PASSWORD'),
                'no_hp' => '081234567891',
                'tanggal_lahir' => '1992-01-01',
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $admin->role = 'admin';
            $admin->save();
        }

        // Create sample customer
        $customer = Pengguna::firstOrCreate(
            ['username' => 'johndoe'],
            [
                'nama' => 'John Doe',
                'email' => 'john@example.com',
                'password' => $this->requireSeedPassword('SEED_CUSTOMER_PASSWORD'),
                'no_hp' => '081234567892',
                'tanggal_lahir' => '1995-01-01',
            ]
        );

        if ($customer->wasRecentlyCreated) {
            $customer->role = 'customer';
            $customer->save();
        }

        // Create sample fields
        $lapangan = [
            [
                'nama_lapangan' => 'Lapangan A',
                'deskripsi' => 'Lapangan futsal standar dengan rumput sintetis berkualitas tinggi. Dilengkapi dengan pencahayaan LED yang terang dan sistem drainase yang baik.',
                'harga_per_jam' => 100000,
                'status' => 'tersedia',
                'foto' => null,
            ],
            [
                'nama_lapangan' => 'Lapangan B',
                'deskripsi' => 'Lapangan futsal premium dengan fasilitas lengkap. Tersedia ruang ganti, toilet, dan area parkir yang luas.',
                'harga_per_jam' => 120000,
                'status' => 'tersedia',
                'foto' => null,
            ],
            [
                'nama_lapangan' => 'Lapangan C',
                'deskripsi' => 'Lapangan futsal indoor dengan AC. Cocok untuk bermain di segala cuaca dengan kenyamanan maksimal.',
                'harga_per_jam' => 150000,
                'status' => 'tersedia',
                'foto' => null,
            ],
            [
                'nama_lapangan' => 'Lapangan D',
                'deskripsi' => 'Lapangan futsal outdoor dengan view yang indah. Dilengkapi dengan tribun untuk penonton.',
                'harga_per_jam' => 80000,
                'status' => 'tidak_tersedia',
                'foto' => null,
            ],
        ];

        foreach ($lapangan as $data) {
            Lapangan::firstOrCreate(
                ['nama_lapangan' => $data['nama_lapangan']],
                $data
            );
        }

        $this->command->info('Initial data seeded successfully!');
        $this->command->info('Akun awal dibuat dengan password dari environment (SEED_*_PASSWORD). Ganti password setelah login pertama.');
    }

    /**
     * Ambil password akun awal dari environment.
     *
     * Tidak ada lagi password default yang di-hardcode di repo publik.
     * Seeder sengaja gagal dengan pesan jelas kalau env belum diisi.
     */
    protected function requireSeedPassword(string $key): string
    {
        $password = env($key);

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException(
                "Password akun awal belum diatur. Isi {$key} di file .env dengan password yang kuat dan acak sebelum menjalankan seeder."
            );
        }

        return $password;
    }
}
