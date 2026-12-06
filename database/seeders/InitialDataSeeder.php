<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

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

        // Lapangan Malay Sport Centre: 3 futsal + 3 badminton, masing-masing
        // dengan tarif Siang (06.00–17.00), Malam (17.00–00.00), dan
        // Dini Hari (00.00–06.00). `harga_per_jam` (kolom lama) diisi tarif
        // siang sebagai wakil agar baris lama tetap valid.
        $lapangan = [
            [
                'nama_lapangan' => 'Lapangan Futsal 1',
                'kategori' => Lapangan::KATEGORI_FUTSAL,
                'deskripsi' => 'Lapangan futsal indoor dengan rumput sintetis berkualitas tinggi, pencahayaan LED terang, dan jaring pengaman penuh. Cocok untuk sparring dan turnamen.',
                'harga_siang' => 100000,
                'harga_malam' => 130000,
                'harga_dinihari' => 85000,
                'status' => 'tersedia',
                'foto' => 'https://77sportconstruction.com/wp-content/uploads/2025/10/futsal-1-scaled.jpg',
            ],
            [
                'nama_lapangan' => 'Lapangan Futsal 2',
                'kategori' => Lapangan::KATEGORI_FUTSAL,
                'deskripsi' => 'Lapangan futsal indoor rumput sintetis dengan sirkulasi udara baik dan garis lapangan jelas.',
                'harga_siang' => 100000,
                'harga_malam' => 130000,
                'harga_dinihari' => 85000,
                'status' => 'tersedia',
                'foto' => 'https://nmifa.com/wp-content/themes/nmifa-2025/library/images/NMIFA%20Website%20Photos/02.%20About%20Us/Facilities/SSS%20Futsal%20Court/SSS_Futsal_6549.JPG',
            ],
            [
                'nama_lapangan' => 'Lapangan Futsal 3',
                'kategori' => Lapangan::KATEGORI_FUTSAL,
                'deskripsi' => 'Lapangan permukaan karpet/matras dengan pantulan bola cepat dan presisi, ideal untuk permainan teknis.',
                'harga_siang' => 110000,
                'harga_malam' => 140000,
                'harga_dinihari' => 90000,
                'status' => 'tersedia',
                'foto' => 'https://indoor5.com/wp-content/uploads/2025/08/futsal_court_rentals_1480x895_02-1024x619.jpg',
            ],
            [
                'nama_lapangan' => 'Court Badminton A',
                'kategori' => Lapangan::KATEGORI_BADMINTON,
                'deskripsi' => 'Lapangan bulu tangkis indoor standar dengan karpet vinyl anti-slip dan pencahayaan standar turnamen (tidak menyilaukan).',
                'harga_siang' => 40000,
                'harga_malam' => 55000,
                'harga_dinihari' => 35000,
                'status' => 'tersedia',
                'foto' => 'https://badminton.tel/wp-content/uploads/2025/06/empty-gymnasium-with-courts.jpg',
            ],
            [
                'nama_lapangan' => 'Court Badminton B',
                'kategori' => Lapangan::KATEGORI_BADMINTON,
                'deskripsi' => 'Lapangan bulu tangkis indoor berdampingan dengan tribun penonton, cocok untuk latihan rutin komunitas maupun keluarga.',
                'harga_siang' => 40000,
                'harga_malam' => 55000,
                'harga_dinihari' => 35000,
                'status' => 'tersedia',
                'foto' => 'https://www.gaudiumsportopia.com/images/our-infrastructure/badminton/badminton-03.jpg',
            ],
            [
                'nama_lapangan' => 'Court Badminton C',
                'kategori' => Lapangan::KATEGORI_BADMINTON,
                'deskripsi' => 'Lapangan bulu tangkis indoor dengan jarak antar-lapangan yang lega dan nyaman.',
                'harga_siang' => 40000,
                'harga_malam' => 55000,
                'harga_dinihari' => 35000,
                'status' => 'tersedia',
                'foto' => 'https://engagesports.ae/uploads/blogs/174124707628.png',
            ],
        ];

        foreach ($lapangan as $data) {
            $data['harga_per_jam'] = $data['harga_siang'];

            Lapangan::updateOrCreate(
                ['nama_lapangan' => $data['nama_lapangan']],
                $data
            );
        }

        // Lapangan lama (A–D, brand sebelumnya) tidak lagi dipakai:
        // hapus kalau belum pernah dipesan, kalau tidak tandai tidak tersedia
        // supaya booking lamanya tetap utuh (FK pesanan memakai cascade).
        foreach (['Lapangan A', 'Lapangan B', 'Lapangan C', 'Lapangan D'] as $namaLama) {
            $lama = Lapangan::where('nama_lapangan', $namaLama)->first();

            if ($lama === null) {
                continue;
            }

            if ($lama->pesanan()->exists()) {
                $lama->update(['status' => 'tidak_tersedia']);
            } else {
                $lama->delete();
            }
        }

        $this->seedJadwalMemberRutin($customer);

        $this->command->info('Initial data seeded successfully!');
        $this->command->info('Akun awal dibuat dengan password dari environment (SEED_*_PASSWORD). Ganti password setelah login pertama.');
    }

    /**
     * Jadwal member rutin: slot tetap mingguan yang tidak bisa dipesan
     * customer (futsal tiap Jumat 20:00–22:00, badminton tiap Minggu
     * 08:00–10:00, 4 minggu ke depan). Disimpan sebagai pesanan
     * `accepted` bertanda `is_member_rutin`.
     */
    protected function seedJadwalMemberRutin(Pengguna $customer): void
    {
        $jadwal = [
            [
                'nama_lapangan' => 'Lapangan Futsal 1',
                'hari' => Carbon::FRIDAY,
                'jam' => '20:00, 21:00',
            ],
            [
                'nama_lapangan' => 'Court Badminton A',
                'hari' => Carbon::SUNDAY,
                'jam' => '08:00, 09:00',
            ],
        ];

        foreach ($jadwal as $item) {
            $lapangan = Lapangan::where('nama_lapangan', $item['nama_lapangan'])->first();

            if ($lapangan === null) {
                continue;
            }

            $jamDipilih = explode(', ', $item['jam']);
            $total = $lapangan->totalUntukJam($jamDipilih);

            for ($minggu = 0; $minggu < 4; $minggu++) {
                $tanggal = Carbon::now()->next($item['hari'])->addWeeks($minggu)->toDateString();

                $sudahAda = Pesanan::where('id_lapangan', $lapangan->id)
                    ->where('tanggal', $tanggal)
                    ->where('jam', $item['jam'])
                    ->where('is_member_rutin', true)
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                // Kode booking dibuat SEBELUM insert (lihat BookingService).
                $kodeBooking = app(\App\Services\BookingService::class)->generateKodeBooking($tanggal);

                // Kolom yang ditentukan server (tidak fillable):
                // bangun model TANPA insert dulu, isi semua kolom
                // server, baru save sekali — `total_biaya` NOT NULL
                // tanpa default, jadi `Pesanan::create()` tanpa kolom
                // itu gagal di INSERT pertama (SQLSTATE 1364).
                $pesanan = new Pesanan([
                    'id_lapangan' => $lapangan->id,
                    'nama_lengkap' => 'Member Rutin MSC',
                    'alamat' => 'Jl. Melur Ujung No. 45, Pekanbaru',
                    'no_telepon' => '081263333602',
                    'tanggal' => $tanggal,
                    'jam' => $item['jam'],
                    'jumlah_jam' => count($jamDipilih),
                    'jenis_pembayaran' => 'lunas',
                    'metode_pembayaran' => 'transfer_bca',
                    'catatan' => 'Jadwal member rutin mingguan',
                ]);
                $pesanan->id_pengguna = $customer->id;
                $pesanan->total_biaya = $total;
                $pesanan->status = Pesanan::STATUS_ACCEPTED;
                $pesanan->jumlah_dp = $total;
                $pesanan->sisa_bayar = 0;
                $pesanan->status_pembayaran = Pesanan::PEMBAYARAN_LUNAS;
                $pesanan->is_member_rutin = true;
                $pesanan->kode_booking = $kodeBooking;
                $pesanan->save();
            }
        }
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
