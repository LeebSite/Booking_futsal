<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;

class SuperadminSeeder extends Seeder
{
    public function run()
    {
        $password = env('SEED_SUPERADMIN_PASSWORD');

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException(
                'Password akun awal belum diatur. Isi SEED_SUPERADMIN_PASSWORD di file .env dengan password yang kuat dan acak sebelum menjalankan seeder.'
            );
        }

        // Password dikirim plaintext — cast `hashed` di model Pengguna yang
        // meng-hash-nya. Jangan pernah pre-hash di sini (akan double-hash).
        $superadmin = Pengguna::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'nama' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => $password,
            ]
        );

        // `role` tidak lagi fillable: isi eksplisit setelah create.
        if ($superadmin->wasRecentlyCreated) {
            $superadmin->role = 'superadmin';
            $superadmin->save();
        }
    }
}
