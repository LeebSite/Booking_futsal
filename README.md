<div align="center">

# 🏟️ Malay Sport Centre

### Sistem Booking Lapangan Futsal dan Badminton

**Pusat olahraga terpadu 24 jam di Panam, Pekanbaru. Futsal dan badminton dalam satu kawasan, bisa dipesan kapan saja, bahkan untuk main dini hari.**

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.2-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![CI](https://github.com/LeebSite/Booking_futsal/actions/workflows/ci.yml/badge.svg)](https://github.com/LeebSite/Booking_futsal/actions/workflows/ci.yml)

</div>

Mau main futsal jam 2 pagi atau badminton sepulang kerja? Malay Sport Centre (MSC) buka 24 jam setiap hari, dan aplikasi ini membuat pemesanannya semudah memilih lapangan, memilih jam, lalu membayar. Customer memilih lapangan dan jam, memilih pembayaran DP 50% atau lunas (QRIS atau transfer bank), mengunggah bukti pembayaran, lalu admin menerima atau menolak booking tersebut. Setiap booking mendapat **kode booking** (contoh: `MSC-20261207-01`) yang statusnya bisa dicek di halaman **Cek Tiket Saya** (`/tiket-saya`) tanpa login. Ada tiga peran: **Customer**, **Admin**, dan **Superadmin**.

> ✅ Status: rebrand Malay Sport Centre sudah di-merge ke `main` dan CI hijau di GitHub Actions dengan 8 test, termasuk test booking dan smoke halaman utama.

## ✨ Sorotan keunggulan

| Keunggulan | Keterangan |
| --- | --- |
| 🕛 Buka 24 jam | Slot booking tersedia penuh dari 00.00 sampai 23.00, setiap hari |
| ⚽🏸 Dua cabang, 6 lapangan | 3 lapangan futsal dan 3 court badminton dalam satu kawasan |
| 💰 Tarif fleksibel per jam | Harga mengikuti waktu main: Siang, Malam, atau Dini Hari, dihitung otomatis per jam |
| 💳 DP 50% atau lunas | Bayar lewat QRIS atau transfer bank, sisa DP dibayar di lokasi sebelum main |
| 🎟️ Kode booking dan cek tiket | Status booking bisa dicek tanpa login memakai kode booking atau nomor WhatsApp |
| 📲 Konfirmasi WhatsApp | Tombol konfirmasi ke admin dengan pesan otomatis berisi detail booking |
| 🔐 Bukti pembayaran privat | File disimpan di penyimpanan privat dan hanya bisa dilihat pemilik booking dan admin |
| 👥 Tiga peran pengguna | Customer, Admin, dan Superadmin dengan hak akses masing-masing |

## 📍 Tentang venue

| | |
| --- | --- |
| **Nama** | Malay Sport Centre (MSC) |
| **Alamat** | Jl. Melur Ujung No. 45, Kel. Sidomulyo Barat, Kec. Tuah Madani (Panam), Kota Pekanbaru, Riau 28289 |
| **Jam operasional** | Buka 24 Jam Setiap Hari (Senin sampai Minggu) |
| **WhatsApp admin** | 0812-6333-3602 dan 0852-7177-9383 |
| **Fasilitas** | Parkir luas (motor & mobil), Mushola, Toilet & Ruang Ganti, Kantin / Warung Minuman & Makanan Ringan, Area Tunggu / Tribun Penonton, Penyewaan Rompi & Bola, Wi-Fi |

## 🏟️ Lapangan dan tarif

MSC memiliki **6 lapangan** dalam 2 cabang olahraga. Tarif berbeda per jam, tergantung waktu main:

- **Siang:** 06.00 sampai 17.00
- **Malam:** 17.00 sampai 00.00
- **Dini Hari:** 00.00 sampai 06.00

| Lapangan | Kategori | Permukaan | Siang | Malam | Dini Hari |
| --- | --- | --- | --- | --- | --- |
| Lapangan Futsal 1 | Futsal | Rumput Sintetis - Standar | Rp 100.000 | Rp 130.000 | Rp 85.000 |
| Lapangan Futsal 2 | Futsal | Rumput Sintetis - Standar | Rp 100.000 | Rp 130.000 | Rp 85.000 |
| Lapangan Futsal 3 | Futsal | Karpet / Matras Interlock | Rp 110.000 | Rp 140.000 | Rp 90.000 |
| Court Badminton A | Badminton | Karpet Vinyl | Rp 40.000 | Rp 55.000 | Rp 35.000 |
| Court Badminton B | Badminton | Karpet Vinyl | Rp 40.000 | Rp 55.000 | Rp 35.000 |
| Court Badminton C | Badminton | Karpet Vinyl | Rp 40.000 | Rp 55.000 | Rp 35.000 |

Total harga booking adalah jumlah tarif per jam yang dipilih (bukan satu harga dikali jumlah jam), karena satu booking bisa melewati batas tarif. Misalnya booking 16.00 sampai 18.00 dihitung 1 jam siang ditambah 1 jam malam.

## 🚀 Fitur per peran

| Peran | Fokus fitur |
| --- | --- |
| **Customer** | Cari lapangan, booking multi-jam, bayar DP atau lunas, unggah bukti, cek tiket, riwayat, batalkan booking |
| **Admin** | Dashboard, kelola lapangan, terima atau tolak booking, jadwal harian, filter booking |
| **Superadmin** | Kelola semua user dan role, dashboard statistik user |

### Customer

- Registrasi dan login (login dibatasi 5 percobaan per menit)
- Melihat daftar lapangan futsal dan badminton beserta ketersediaan jam per tanggal, dengan slot 24 jam (00.00 sampai 23.00)
- Filter lapangan berdasarkan cabang olahraga (Semua / Futsal / Badminton) dan tanggal, lalu cek jadwal kosong
- Booking lapangan multi-jam (maksimal 8 jam, jam harus berurutan, tanggal minimal besok dan maksimal 3 bulan ke depan)
- Kalkulasi harga otomatis per jam saat memilih jadwal, sesuai tarif Siang / Malam / Dini Hari
- Memilih pembayaran **DP 50%** (sisa dibayar di kasir atau lokasi sebelum main) atau **Lunas (100%)**, dengan metode **QRIS** (semua e-wallet dan m-banking) atau **transfer bank** (BCA / BRI / Bank Riau Kepri Syariah)
- Mengunggah bukti pembayaran (JPEG/PNG/JPG, maksimal 2 MB)
- Mendapat kode booking (`MSC-YYYYMMDD-NN`) dan tombol **Konfirmasi ke WhatsApp Admin** dengan pesan otomatis berisi kode booking, nama tim, lapangan, tanggal, jam, dan total bayar
- Mengecek status booking di halaman **Cek Tiket Saya** (`/tiket-saya`) dengan kode booking atau nomor WhatsApp pemesan, tanpa perlu login
- Melihat riwayat booking dan detail booking
- Membatalkan booking sendiri, hanya jika status `pending`/`accepted` dan minimal 2 jam sebelum tanggal booking

### Admin

- Dashboard statistik booking dan pendapatan
- Mengelola lapangan (CRUD, termasuk foto, kategori Futsal/Badminton, dan 3 tarif per jam: siang, malam, dini hari)
- Melihat daftar booking, termasuk kolom kode booking, jenis pembayaran, dan status pembayaran, serta detail booking dan jadwal harian
- Menerima booking (hanya yang `pending` dan sudah ada bukti pembayaran)
- Menolak booking dengan alasan penolakan (minimal 10 karakter)
- Filter booking berdasarkan status, tanggal, dan lapangan

### Superadmin

- Mengelola semua user: lihat, tambah, ubah, hapus, pulihkan
- Mengubah role user (`superadmin` / `admin` / `customer`)
- Dashboard statistik user
- Tidak bisa mengubah role atau menghapus akun sendiri, dan tidak bisa menghapus superadmin terakhir

## 🔄 Alur booking

1. Customer memilih cabang olahraga (Futsal / Badminton) dan tanggal, lalu memilih lapangan dan jam yang tersedia (slot 24 jam).
2. Sistem menghitung total biaya dari tarif per jam yang dipilih (Siang / Malam / Dini Hari) dan menampilkan rinciannya.
3. Customer memilih pembayaran **DP 50%** atau **Lunas**. DP dihitung 50% dari total (dibulatkan ke ribuan terdekat); sisa bayar ditampilkan dengan jelas sebelum submit.
4. Customer membayar lewat **QRIS** atau **transfer bank** (BCA / BRI / Bank Riau Kepri Syariah), lalu mengunggah bukti pembayaran. File disimpan di penyimpanan privat (`storage/app/private`), bukan di folder publik, dan hanya bisa dilihat pemilik booking dan admin lewat route ber-auth.
5. Setelah booking dibuat, customer mendapat **kode booking** (format `MSC-YYYYMMDD-NN`, contoh `MSC-20261207-01`) dan bisa menekan tombol **Konfirmasi ke WhatsApp Admin** (0812-6333-3602 atau 0852-7177-9383) dengan pesan otomatis yang sudah berisi kode booking, nama tim, lapangan, tanggal, jam, dan total bayar.
6. Admin memeriksa bukti pembayaran di detail booking, lalu menerima atau menolak dengan alasan.
7. Customer mengecek status terbaru di **Cek Tiket Saya** (`/tiket-saya`) dengan kode booking atau nomor WhatsApp, atau di riwayat booking.

Pembayaran di aplikasi ini **manual** (transfer/QRIS lalu unggah bukti dan konfirmasi WhatsApp). Belum ada payment gateway seperti Midtrans/Xendit.

## 🛠️ Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 11, PHP >= 8.2 |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS 3, Vite 5, TallStackUI v2 (Livewire 3, Alpine 3) |
| Auth | Laravel Auth (session), middleware `CheckRole` |
| Storage | Laravel Storage, disk `local` (privat) untuk bukti pembayaran, disk `public` untuk foto lapangan |
| Testing | PHPUnit 11 |

## 📋 Persyaratan

- PHP >= 8.2
- Composer
- MySQL >= 5.7 (disarankan 8)
- Node.js & NPM (untuk build asset)
- Web server (Apache/Nginx) atau `php artisan serve` untuk development

## ⚙️ Instalasi

### 1. Clone repository

```bash
git clone https://github.com/LeebSite/Booking_futsal.git
cd Booking_futsal
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_futsal
DB_USERNAME=root
DB_PASSWORD=
```

Isi juga password akun awal (wajib, lihat bagian Akun awal di bawah).

### 4. Migrasi & seeding

```bash
php artisan migrate
php artisan db:seed --class=InitialDataSeeder
```

Seeder membuat 6 lapangan Malay Sport Centre beserta tarifnya, akun awal, dan contoh booking member rutin.

### 5. Storage link

Diperlukan untuk foto lapangan (disk `public`):

```bash
php artisan storage:link
```

Bukti pembayaran **tidak** memakai link ini. File tersebut disimpan privat dan disajikan lewat route ber-auth.

### 6. Build asset & jalankan

```bash
npm run build   # production
# atau
npm run dev     # development

php artisan serve
```

Buka http://localhost:8000.

## 🔑 Akun awal

Repo ini **tidak menyimpan password default**. Sebelum menjalankan seeder, isi password akun awal di `.env` dengan password yang kuat dan acak:

```env
SEED_SUPERADMIN_PASSWORD=
SEED_ADMIN_PASSWORD=
SEED_CUSTOMER_PASSWORD=
```

Seeder akan gagal dengan pesan yang jelas kalau salah satu belum diisi. Setelah seeder berjalan, akun yang dibuat adalah:

| Peran | Username |
| --- | --- |
| Superadmin | `superadmin` |
| Admin | `admin` |
| Customer | `johndoe` |

Ganti password masing-masing akun setelah login pertama. Jangan pernah memakai password yang sama di production.

## 🧭 Rute utama

Ini adalah aplikasi web (Blade), bukan API, jadi tidak ada `routes/api.php`. Rute-rute web utamanya:

| Method | Rute | Keterangan |
| --- | --- | --- |
| `GET` | `/` | Landing page |
| `GET` | `/tiket-saya` | Cek status booking / tiket saya (publik, tanpa login) |
| `GET` / `POST` | `/login` | Login (throttle 5/menit) |
| `GET` / `POST` | `/register` | Registrasi customer |
| `POST` | `/logout` | Logout |
| `GET` | `/customer/bookinglap` | Daftar lapangan |
| `GET` | `/customer/bookinglap/create/{id}` | Form booking |
| `POST` | `/customer/bookinglap` | Buat booking |
| `GET` | `/customer/bookinglap/detail/{id}` | Detail booking |
| `GET` | `/customer/riwayat` | Riwayat booking |
| `POST` | `/customer/bookinglap/{id}/upload-payment` | Upload bukti pembayaran |
| `GET` | `/customer/bookinglap/{id}/bukti-pembayaran` | Lihat bukti (pemilik saja) |
| `DELETE` | `/customer/bookinglap/cancel/{id}` | Batalkan booking |
| `GET` | `/admin/booking` | Daftar booking |
| `GET` | `/admin/booking/detail` | Jadwal harian |
| `GET` | `/admin/booking/{id}` | Detail booking |
| `POST` | `/admin/booking/{id}/accept` | Terima booking |
| `POST` | `/admin/booking/{id}/reject` | Tolak booking |
| `GET` | `/admin/booking/{id}/bukti-pembayaran` | Lihat bukti (admin) |
| `GET` | `/admin/lapangan` | CRUD lapangan |
| `GET` | `/superadmin/users` | Kelola user |
| `GET` / `POST` | `/superadmin/users/create` | Tambah user |

## 🗂️ Struktur proyek

```text
app/
├── Http/
│   ├── Controllers/      # Auth, CustomerBooking, AdminBooking, Superadmin, Lapangan, Landing, TiketSaya
│   ├── Middleware/       # CheckRole
│   └── Requests/         # BookingRequest
├── Models/               # Pengguna, Lapangan, Pesanan
└── Services/             # BookingService

config/
└── msc.php               # Nama, alamat, WhatsApp admin, dan fasilitas Malay Sport Centre

database/
├── migrations/           # pengguna, lapangan, pesanan, pembayaran, bukti_pembayaran
└── seeders/              # InitialDataSeeder

resources/
├── views/
│   ├── customer/         # beranda, bookinglap (index, create, detail, history), tiket-saya
│   ├── admin/            # beranda, booking, lapangan
│   ├── Superadmin/       # beranda, users
│   ├── components/       # komponen Blade (tabel, badge, dll.)
│   └── errors/           # halaman error
├── css/
└── js/

routes/
└── web.php               # semua rute web aplikasi
```

## 🔐 Keamanan

- Tidak ada kredensial default di repo maupun di seeder.
- Password di-hash sekali, lewat cast `hashed` di model `Pengguna`.
- Login dibatasi (throttle) dan percobaan gagal di-log tanpa password.
- Bukti pembayaran disimpan privat dengan nama file acak, hanya bisa diakses pemilik booking dan admin.
- Field server (`role`, `status`, `total_biaya`, `id_pengguna`, `kode_booking`) tidak bisa diisi lewat mass assignment. Semuanya diisi eksplisit di controller/service.
- Cancel booking hanya bisa dilakukan pemiliknya dan hanya jika masih bisa dibatalkan (`isCancellable()`).
- Halaman Cek Tiket Saya hanya menampilkan booking yang cocok persis dengan kode booking atau nomor WhatsApp yang dimasukkan; daftar booking orang lain tidak bisa dilihat.

## ✅ Status dan batasan

CI hijau di GitHub Actions dengan 8 test yang mencakup alur booking inti dan smoke halaman utama. Perbaikan Batch 1 dan Batch 2 (Desember 2026) sudah di-merge, tapi masih ada batasan yang perlu diketahui sebelum production:

- Pengujian otomatis mencakup alur booking inti di CI, uji manual menyeluruh di perangkat venue tetap disarankan sebelum production.
- Bukti pembayaran **lama** yang masih di `storage/app/public/` tetap bisa diakses publik sampai dipindahkan manual.
- Belum ada payment gateway, reset password, dan verifikasi email.
- Dashboard masih memakai sebagian data yang belum lengkap.

## 🧪 Menjalankan test

```bash
php artisan test
```

## 🛠️ Troubleshooting

### `Class not found`

```bash
composer dump-autoload
```

### Storage link bermasalah

```bash
php artisan storage:link
```

### Permission denied

```bash
chmod -R 755 storage bootstrap/cache
```

### Seeder gagal karena password akun awal belum diisi

Isi `SEED_SUPERADMIN_PASSWORD`, `SEED_ADMIN_PASSWORD`, dan `SEED_CUSTOMER_PASSWORD` di `.env`, lalu jalankan seeder lagi.

## 🤝 Kontribusi

1. Fork repository ini.
2. Buat branch (`git checkout -b fix/nama-perbaikan`).
3. Commit perubahan (`git commit -m 'fix: ...'`).
4. Push ke branch (`git push origin fix/nama-perbaikan`).
5. Buat Pull Request ke `main`.

## 👤 Author

**Muhammad Ghalib Pradipa**, [LeebSite](https://github.com/LeebSite), [leebsite.my.id](https://leebsite.my.id)

Punya pertanyaan atau menemukan bug? Silakan buat issue di repository ini.
