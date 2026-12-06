<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeCustomer(string $username = 'johndoe'): Pengguna
    {
        $user = Pengguna::create([
            'nama' => 'John Doe',
            'username' => $username,
            'email' => $username . '@example.com',
            'password' => 'Password123',
            'no_hp' => '081234567890',
            'tanggal_lahir' => '2000-01-01',
        ]);
        // `role` tidak fillable: isi eksplisit.
        $user->role = 'customer';
        $user->save();

        return $user;
    }

    private function makeLapangan(string $status = 'tersedia'): Lapangan
    {
        return Lapangan::create([
            'nama_lapangan' => 'Lapangan Futsal 1',
            'kategori' => Lapangan::KATEGORI_FUTSAL,
            'deskripsi' => 'Lapangan futsal',
            'harga_per_jam' => 100000,
            'harga_siang' => 100000,
            'harga_malam' => 130000,
            'harga_dinihari' => 85000,
            'status' => $status,
        ]);
    }

    /** Tanggal booking yang valid: minimal besok (MSC buka setiap hari). */
    private function bookingDate(): string
    {
        return Carbon::now()->addDays(2)->toDateString();
    }

    private function bookingPayload(Lapangan $lapangan, string $tanggal, array $jam): array
    {
        return [
            'id_lapangan' => $lapangan->id,
            'nama_lengkap' => 'John Doe',
            'alamat' => 'Jl. Contoh No. 123 Pekanbaru',
            'no_telepon' => '081234567890',
            'tanggal' => $tanggal,
            'jam' => $jam,
            'jenis_pembayaran' => 'lunas',
            'metode_pembayaran' => 'qris',
        ];
    }

    private function createPesanan(Pengguna $user, Lapangan $lapangan, string $tanggal, string $jam, string $status = Pesanan::STATUS_PENDING): Pesanan
    {
        // `id_pengguna`, `total_biaya`, dan `status` tidak fillable:
        // bangun model TANPA insert dulu, isi semua kolom server,
        // baru save sekali — `total_biaya` NOT NULL tanpa default.
        $pesanan = new Pesanan([
            'id_lapangan' => $lapangan->id,
            'nama_lengkap' => 'John Doe',
            'alamat' => 'Jl. Contoh No. 123 Pekanbaru',
            'no_telepon' => '081234567890',
            'tanggal' => $tanggal,
            'jam' => $jam,
            'jumlah_jam' => count(explode(', ', $jam)),
        ]);
        $pesanan->id_pengguna = $user->id;
        $pesanan->total_biaya = $lapangan->totalUntukJam(explode(', ', $jam));
        $pesanan->status = $status;
        $pesanan->save();

        return $pesanan;
    }

    public function test_multi_hour_booking_succeeds(): void
    {
        $user = $this->makeCustomer();
        $lapangan = $this->makeLapangan();
        $tanggal = $this->bookingDate();

        $response = $this->actingAs($user)->post(
            route('customer.booking.store'),
            $this->bookingPayload($lapangan, $tanggal, ['08:00', '09:00'])
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('pesanan', [
            'id_lapangan' => $lapangan->id,
            'tanggal' => $tanggal,
            'jam' => '08:00, 09:00',
            'jumlah_jam' => 2,
            'total_biaya' => 200000,
            'status' => Pesanan::STATUS_PENDING,
        ]);
    }

    public function test_double_booking_is_rejected(): void
    {
        $user = $this->makeCustomer();
        $lapangan = $this->makeLapangan();
        $tanggal = $this->bookingDate();

        $this->createPesanan($user, $lapangan, $tanggal, '08:00, 09:00');

        // Jam 09:00 sudah dipesan, walau 10:00 masih kosong.
        $response = $this->actingAs($user)->post(
            route('customer.booking.store'),
            $this->bookingPayload($lapangan, $tanggal, ['09:00', '10:00'])
        );

        $response->assertSessionHasErrors('jam');
        $this->assertDatabaseCount('pesanan', 1);
    }

    public function test_booking_unavailable_lapangan_is_rejected(): void
    {
        $user = $this->makeCustomer();
        $lapangan = $this->makeLapangan('tidak_tersedia');
        $tanggal = $this->bookingDate();

        $response = $this->actingAs($user)->post(
            route('customer.booking.store'),
            $this->bookingPayload($lapangan, $tanggal, ['08:00', '09:00'])
        );

        $response->assertSessionHasErrors('jam');
        $this->assertDatabaseCount('pesanan', 0);
    }

    public function test_cancelling_another_users_booking_is_rejected(): void
    {
        $owner = $this->makeCustomer('johndoe');
        $other = $this->makeCustomer('janedoe');
        $lapangan = $this->makeLapangan();
        $tanggal = $this->bookingDate();

        $pesanan = $this->createPesanan($owner, $lapangan, $tanggal, '08:00, 09:00');

        $response = $this->actingAs($other)->delete(
            route('customer.bookinglap.cancel', $pesanan->id)
        );

        $response->assertNotFound();
        $this->assertDatabaseHas('pesanan', [
            'id' => $pesanan->id,
            'status' => Pesanan::STATUS_PENDING,
        ]);
    }

    public function test_booking_on_monday_is_allowed(): void
    {
        // MSC buka Senin–Minggu, 24 jam: larangan booking Senin dihapus.
        $user = $this->makeCustomer();
        $lapangan = $this->makeLapangan();
        $monday = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $response = $this->actingAs($user)->post(
            route('customer.booking.store'),
            $this->bookingPayload($lapangan, $monday, ['08:00', '09:00'])
        );

        $response->assertRedirect();
        $this->assertDatabaseCount('pesanan', 1);
    }

    public function test_dp_booking_computes_half_and_generates_kode_booking(): void
    {
        $user = $this->makeCustomer();
        $lapangan = $this->makeLapangan();
        $tanggal = $this->bookingDate();

        // 17:00 + 18:00 = tarif malam 130.000 x 2 = 260.000.
        $payload = $this->bookingPayload($lapangan, $tanggal, ['17:00', '18:00']);
        $payload['jenis_pembayaran'] = 'dp';
        $payload['metode_pembayaran'] = 'transfer_bca';

        $response = $this->actingAs($user)->post(
            route('customer.booking.store'),
            $payload
        );

        $response->assertRedirect();

        $pesanan = Pesanan::first();
        $this->assertNotNull($pesanan);
        $this->assertSame(260000, $pesanan->total_biaya);
        $this->assertSame(130000, $pesanan->jumlah_dp);
        $this->assertSame(130000, $pesanan->sisa_bayar);
        $this->assertSame(Pesanan::PEMBAYARAN_MENUNGGU_DP, $pesanan->status_pembayaran);
        $this->assertMatchesRegularExpression(
            '/^MSC-\d{8}-\d{2}$/',
            $pesanan->kode_booking ?? ''
        );
    }
}
