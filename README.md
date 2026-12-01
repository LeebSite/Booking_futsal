# Sistem Booking Lapangan Futsal

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.2-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

Aplikasi web untuk memesan lapangan futsal secara online. Customer memilih
lapangan dan jam, mengunggah bukti pembayaran manual, lalu admin
menerima atau menolak booking tersebut. Ada tiga peran: **Customer**,
**Admin**, dan **Superadmin**.

> Status: Batch 1 (keamanan) dan Batch 2 (alur yang mati) sudah di-merge
> ke `main` pada 1 Desember 2026. Perbaikan dilakukan berdasarkan audit
> statis kode — aplikasi belum diuji end-to-end secara menyeluruh, jadi
> silakan uji alur di bawah sebelum dipakai production. Lihat
> [Status & batasan](#status--batasan).

## Fitur

### Customer

- Registrasi dan login (login dibatasi 5 percobaan per menit)
- Melihat daftar lapangan dan ketersediaan jam per tanggal
- Booking lapangan multi-jam (maksimal 8 jam, jam harus berurutan,
  tanggal minimal besok)
- Mengunggah bukti pembayaran (JPEG/PNG/JPG, maksimal 2 MB)
- Melihat riwayat booking dan detail booking
- Membatalkan booking sendiri, hanya jika status `pending`/`accepted`
  dan minimal 2 jam sebelum tanggal booking

### Admin

- Dashboard statistik booking dan pendapatan
- Mengelola lapangan (CRUD, termasuk foto)
- Melihat daftar dan detail booking, serta jadwal harian
- Menerima booking (hanya yang `pending` dan sudah ada bukti pembayaran)
- Menolak booking dengan alasan penolakan (minimal 10 karakter)
- Filter booking berdasarkan status, tanggal, dan lapangan

### Superadmin

- Mengelola semua user: lihat, tambah, ubah, hapus, pulihkan
- Mengubah role user (`superadmin` / `admin` / `customer`)
- Dashboard statistik user
- Tidak bisa mengubah role atau menghapus akun sendiri, dan tidak bisa
  menghapus superadmin terakhir

## Alur booking

1. Customer memilih tanggal, lalu memilih lapangan dan jam yang tersedia.
2. Sistem menghitung total biaya dari jumlah jam × harga per jam lapangan.
3. Customer mengunggah bukti pembayaran. File disimpan di penyimpanan
   privat (`storage/app/private`), bukan di folder publik, dan hanya bisa
   dilihat pemilik booking dan admin lewat route ber-auth.
4. Admin memeriksa bukti pembayaran di detail booking, lalu menerima
   atau menolak dengan alasan.
5. Customer melihat status terbaru di riwayat booking.

Pembayaran di aplikasi ini **manual** (transfer lalu unggah bukti).
Belum ada payment gateway seperti Midtrans/Xendit.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 11, PHP >= 8.2 |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS 3, Vite 5, Flowbite |
| Auth | Laravel Auth (session), middleware `CheckRole` |
| Storage | Laravel Storage — disk `local` (privat) untuk bukti pembayaran, disk `public` untuk foto lapangan |
| Testing | PHPUnit 11 (baru tersedia `ExampleTest` bawaan) |

## Persyaratan

- PHP >= 8.2
- Composer
- MySQL >= 5.7 (disarankan 8)
- Node.js & NPM (untuk build asset)
- Web server (Apache/Nginx) atau `php artisan serve` untuk development

## Instalasi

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

Isi juga password akun awal (wajib, lihat [Akun awal](#akun-awal)).

### 4. Migrasi & seeding

```bash
php artisan migrate
php artisan db:seed --class=InitialDataSeeder
```

### 5. Storage link

Diperlukan untuk foto lapangan (disk `public`):

```bash
php artisan storage:link
```

Bukti pembayaran **tidak** memakai link ini — file tersebut disimpan
privat dan disajikan lewat route ber-auth.

### 6. Build asset & jalankan

```bash
npm run build   # production
# atau
npm run dev     # development

php artisan serve
```

Buka http://localhost:8000.

## Akun awal

Repo ini **tidak menyimpan password default**. Sebelum menjalankan
seeder, isi password akun awal di `.env` dengan password yang kuat
dan acak:

```env
SEED_SUPERADMIN_PASSWORD=
SEED_ADMIN_PASSWORD=
SEED_CUSTOMER_PASSWORD=
```

Seeder akan gagal dengan pesan yang jelas kalau salah satu belum diisi.
Setelah seeder berjalan, akun yang dibuat adalah:

| Peran | Username |
| --- | --- |
| Superadmin | `superadmin` |
| Admin | `admin` |
| Customer | `johndoe` |

Ganti password masing-masing akun setelah login pertama. Jangan pernah
memakai password yang sama di production.

## Rute utama

Ini adalah aplikasi web (Blade), bukan API — tidak ada `routes/api.php`.
Rute-rute web utamanya:

| Method | Rute | Keterangan |
| --- | --- | --- |
| `GET` | `/` | Landing page |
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

## Struktur proyek

```text
app/
├── Http/
│   ├── Controllers/      # Auth, CustomerBooking, AdminBooking, Superadmin, Lapangan, Landing
│   ├── Middleware/       # CheckRole
│   └── Requests/         # BookingRequest
├── Models/               # Pengguna, Lapangan, Pesanan
├── Services/             # BookingService
└── Helpers/              # helper format

database/
├── migrations/           # pengguna, lapangan, pesanan, pembayaran, bukti_pembayaran
└── seeders/              # InitialDataSeeder, SuperadminSeeder

resources/
├── views/
│   ├── customer/         # beranda, bookinglap (index, create, detail, history)
│   ├── admin/            # beranda, booking, lapangan
│   ├── Superadmin/       # beranda, users
│   ├── components/       # komponen Blade (tabel, badge, dll.)
│   └── errors/           # halaman error
├── css/
└── js/

routes/
└── web.php               # semua rute web aplikasi
```

## Keamanan

- Tidak ada kredensial default di repo maupun di seeder.
- Password di-hash sekali, lewat cast `hashed` di model `Pengguna`.
- Login dibatasi (throttle) dan percobaan gagal di-log tanpa password.
- Bukti pembayaran disimpan privat dengan nama file acak, hanya bisa
  diakses pemilik booking dan admin.
- Field server (`role`, `status`, `total_biaya`, `id_pengguna`) tidak
  bisa diisi lewat mass assignment — semuanya diisi eksplisit di
  controller/service.
- Cancel booking hanya bisa dilakukan pemiliknya dan hanya jika
  masih bisa dibatalkan (`isCancellable()`).

## Status & batasan

Perbaikan Batch 1 dan Batch 2 (Desember 2026) sudah di-merge, tapi
masih ada batasan yang perlu diketahui sebelum production:

- Belum ada pengujian end-to-end; sebagian alur baru diperbaiki dari
  audit kode dan belum dijalankan.
- Bukti pembayaran **lama** yang masih di `storage/app/public/`
  tetap bisa diakses publik sampai dipindahkan manual.
- Belum ada payment gateway, reset password, dan verifikasi email.
- Belum ada test otomatis untuk booking/auth (baru `ExampleTest`).
- Dashboard masih memakai sebagian data yang belum lengkap.

## Troubleshooting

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

Isi `SEED_SUPERADMIN_PASSWORD`, `SEED_ADMIN_PASSWORD`, dan
`SEED_CUSTOMER_PASSWORD` di `.env`, lalu jalankan seeder lagi.

## Kontribusi

1. Fork repository ini.
2. Buat branch (`git checkout -b fix/nama-perbaikan`).
3. Commit perubahan (`git commit -m 'fix: ...'`).
4. Push ke branch (`git push origin fix/nama-perbaikan`).
5. Buat Pull Request ke `main`.

## Author

**Muhammad Ghalib Pradipa** — [LeebSite](https://github.com/LeebSite) —
[leebsite.my.id](https://leebsite.my.id)

Punya pertanyaan atau menemukan bug? Silakan buat issue di repository ini.
