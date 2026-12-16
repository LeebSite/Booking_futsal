<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\Lapangan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingService
{
    /**
     * Create a new booking
     */
    public function createBooking(array $data, int $userId): Pesanan
    {
        return DB::transaction(function () use ($data, $userId) {
            // Kunci baris lapangan selama transaksi agar dua request bersamaan
            // tidak bisa sama-sama lolos cek ketersediaan (hindari double booking).
            // `jam` disimpan sebagai string gabungan ("08:00, 09:00"), jadi tidak
            // ada unique constraint DB yang bisa mengekspresikan konflik per jam;
            // transaksi + lock ini yang menjamin atomiknya.
            $lapangan = Lapangan::where('id', $data['id_lapangan'])->lockForUpdate()->firstOrFail();
            
            if ($lapangan->status !== 'tersedia') {
                throw new \Exception('Lapangan tidak tersedia untuk booking.');
            }

            // Double check ketersediaan jam
            $this->validateTimeAvailability($data['id_lapangan'], $data['tanggal'], $data['jam']);

            // Hitung total biaya dari tarif per jam (Siang / Malam /
            // Dini Hari): satu booking bisa melewati batas tarif, jadi
            // tiap jam dihitung tarifnya sendiri.
            $jumlahJam = count($data['jam']);
            $totalBiaya = $lapangan->totalUntukJam($data['jam']);

            // DP 50% dibulatkan ke ribuan terdekat; lunas = bayar penuh.
            $jenisPembayaran = $data['jenis_pembayaran'] ?? 'lunas';

            if ($jenisPembayaran === 'dp') {
                $jumlahDp = (int) (round($totalBiaya * 0.5 / 1000) * 1000);
                $sisaBayar = $totalBiaya - $jumlahDp;
            } else {
                $jumlahDp = $totalBiaya;
                $sisaBayar = 0;
            }

            // Kode booking dibuat SEBELUM insert, karena generateKodeBooking
            // menghitung baris pesanan pada tanggal itu.
            $kodeBooking = $this->generateKodeBooking($data['tanggal']);

            // Buat pesanan. `id_pengguna`, `total_biaya`, `status`,
            // `kode_booking`, `jumlah_dp`, `sisa_bayar`, dan
            // `status_pembayaran` tidak lagi fillable: bangun model
            // TANPA insert dulu, isi semua kolom server, baru save
            // sekali — `total_biaya` NOT NULL tanpa default, jadi
            // `Pesanan::create()` tanpa kolom itu gagal di INSERT
            // pertama (SQLSTATE 1364) sebelum assignment tercapai.
            $pesanan = new Pesanan([
                'id_lapangan' => $lapangan->id,
                'nama_lengkap' => $data['nama_lengkap'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon'],
                'tanggal' => $data['tanggal'],
                'jam' => implode(', ', $data['jam']),
                'jumlah_jam' => $jumlahJam,
                'catatan' => $data['catatan'] ?? null,
                'jenis_pembayaran' => $jenisPembayaran,
                'metode_pembayaran' => $data['metode_pembayaran'] ?? null,
            ]);
            $pesanan->id_pengguna = $userId;
            $pesanan->total_biaya = $totalBiaya;
            $pesanan->status = Pesanan::STATUS_PENDING;
            $pesanan->jumlah_dp = $jumlahDp;
            $pesanan->sisa_bayar = $sisaBayar;
            $pesanan->status_pembayaran = Pesanan::PEMBAYARAN_MENUNGGU_DP;
            $pesanan->kode_booking = $kodeBooking;
            $pesanan->save();

            Log::info('New booking created', [
                'pesanan_id' => $pesanan->id,
                'kode_booking' => $pesanan->kode_booking,
                'user_id' => $userId,
                'lapangan_id' => $lapangan->id,
                'tanggal' => $data['tanggal'],
                'jam' => implode(', ', $data['jam']),
                'total_biaya' => $totalBiaya,
                'jenis_pembayaran' => $jenisPembayaran,
            ]);

            return $pesanan;
        });
    }

    /**
     * Validate time availability
     */
    private function validateTimeAvailability(int $lapanganId, string $tanggal, array $jamDipilih): void
    {
        $pesananPadaTanggal = Pesanan::where('id_lapangan', $lapanganId)
            ->where('tanggal', $tanggal)
            ->whereNotIn('status', [Pesanan::STATUS_REJECTED, Pesanan::STATUS_CANCELLED])
            ->lockForUpdate()
            ->pluck('jam');

        $jamSudahDipesan = $pesananPadaTanggal->flatMap(function ($jam) {
            return explode(', ', $jam);
        })->toArray();

        foreach ($jamDipilih as $jam) {
            if (in_array($jam, $jamSudahDipesan)) {
                throw new \Exception("Jam $jam sudah dipesan. Silakan pilih jam lain.");
            }
        }
    }

    /**
     * Get available times for a field on specific date
     */
    public function getAvailableTimes(int $lapanganId, string $tanggal): array
    {
        // Malay Sport Centre buka 24 jam.
        $jamOperasional = Lapangan::JAM_OPERASIONAL;

        $pesananPadaTanggal = Pesanan::where('id_lapangan', $lapanganId)
            ->where('tanggal', $tanggal)
            ->whereNotIn('status', [Pesanan::STATUS_REJECTED, Pesanan::STATUS_CANCELLED])
            ->pluck('jam');

        $jamSudahDipesan = $pesananPadaTanggal->flatMap(function ($jam) {
            return explode(', ', $jam);
        })->toArray();

        return array_diff($jamOperasional, $jamSudahDipesan);
    }

    /**
     * Kode booking MSC-YYYYMMDD-NN (NN = nomor urut booking pada tanggal
     * itu, 2 digit). Dihitung di dalam transaksi dengan lock agar dua
     * booking bersamaan tidak mendapat nomor yang sama; unique constraint
     * di DB menjadi pengaman terakhir, jadi ulangi bila bentrok.
     */
    public function generateKodeBooking(string $tanggal): string
    {
        $prefix = 'MSC-' . Carbon::parse($tanggal)->format('Ymd') . '-';

        for ($percobaan = 0; $percobaan < 5; $percobaan++) {
            $urutan = Pesanan::whereDate('tanggal', $tanggal)->lockForUpdate()->count() + 1 + $percobaan;
            $kode = $prefix . str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);

            if (! Pesanan::where('kode_booking', $kode)->exists()) {
                return $kode;
            }
        }

        // Cadangan bila 5 percobaan bentrok semua (hampir tidak mungkin):
        // pakai detik saat ini agar tetap unik.
        return $prefix . str_pad((string) (Pesanan::whereDate('tanggal', $tanggal)->count() + 1), 2, '0', STR_PAD_LEFT)
            . '-' . Carbon::now()->format('His');
    }

    /**
     * Cancel booking
     */
    public function cancelBooking(int $pesananId, int $userId, string $reason = null): bool
    {
        return DB::transaction(function () use ($pesananId, $userId, $reason) {
            $pesanan = Pesanan::where('id', $pesananId)
                ->where('id_pengguna', $userId)
                ->firstOrFail();

            if (!$pesanan->isCancellable()) {
                throw new \Exception('Pesanan tidak dapat dibatalkan.');
            }

            // `status` tidak lagi fillable: isi eksplisit.
            $pesanan->status = Pesanan::STATUS_CANCELLED;
            $pesanan->save();
            $pesanan->update([
                'catatan' => $reason ? "Dibatalkan: $reason" : 'Dibatalkan oleh customer'
            ]);

            Log::info('Booking cancelled', [
                'pesanan_id' => $pesanan->id,
                'user_id' => $userId,
                'reason' => $reason
            ]);

            return true;
        });
    }

    /**
     * Accept booking (admin)
     */
    public function acceptBooking(int $pesananId, int $adminId): bool
    {
        return DB::transaction(function () use ($pesananId, $adminId) {
            $pesanan = Pesanan::findOrFail($pesananId);

            if ($pesanan->status !== Pesanan::STATUS_PENDING) {
                throw new \Exception('Hanya pesanan dengan status pending yang bisa diterima.');
            }

            if (!$pesanan->bukti_pembayaran) {
                throw new \Exception('Pesanan belum memiliki bukti pembayaran.');
            }

            // Tolak jika jam ini sudah dipakai booking lain yang sudah diterima.
            $this->assertNoAcceptedConflict($pesanan);

            // `status` tidak lagi fillable: isi eksplisit.
            $pesanan->status = Pesanan::STATUS_ACCEPTED;
            $pesanan->save();

            Log::info('Booking accepted by admin', [
                'pesanan_id' => $pesanan->id,
                'admin_id' => $adminId,
                'customer_id' => $pesanan->id_pengguna
            ]);

            return true;
        });
    }

    /**
     * Reject booking (admin)
     */
    public function rejectBooking(int $pesananId, int $adminId, string $reason): bool
    {
        return DB::transaction(function () use ($pesananId, $adminId, $reason) {
            $pesanan = Pesanan::findOrFail($pesananId);

            if (!in_array($pesanan->status, [Pesanan::STATUS_PENDING, Pesanan::STATUS_ACCEPTED])) {
                throw new \Exception('Pesanan tidak dapat ditolak.');
            }

            // `status` tidak lagi fillable: isi eksplisit.
            $pesanan->status = Pesanan::STATUS_REJECTED;
            $pesanan->save();
            $pesanan->update([
                'alasan_penolakan' => $reason
            ]);

            Log::info('Booking rejected by admin', [
                'pesanan_id' => $pesanan->id,
                'admin_id' => $adminId,
                'customer_id' => $pesanan->id_pengguna,
                'reason' => $reason
            ]);

            return true;
        });
    }

    /**
     * Pastikan tidak ada booking lain yang sudah diterima (accepted) untuk
     * lapangan + tanggal + jam yang sama dengan pesanan ini.
     */
    private function assertNoAcceptedConflict(Pesanan $pesanan): void
    {
        $jamDiminta = explode(', ', $pesanan->jam);

        $jamBentrok = Pesanan::where('id_lapangan', $pesanan->id_lapangan)
            ->where('tanggal', $pesanan->tanggal)
            ->where('status', Pesanan::STATUS_ACCEPTED)
            ->where('id', '!=', $pesanan->id)
            ->lockForUpdate()
            ->pluck('jam')
            ->flatMap(function ($jam) {
                return explode(', ', $jam);
            })->toArray();

        foreach ($jamDiminta as $jam) {
            if (in_array($jam, $jamBentrok)) {
                throw new \Exception("Jam $jam sudah dipesan oleh booking lain yang sudah diterima.");
            }
        }
    }

    /**
     * Get booking statistics
     */
    public function getBookingStats(string $period = 'month'): array
    {
        $query = Pesanan::query();

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }

        return [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', Pesanan::STATUS_PENDING)->count(),
            'accepted' => (clone $query)->where('status', Pesanan::STATUS_ACCEPTED)->count(),
            'rejected' => (clone $query)->where('status', Pesanan::STATUS_REJECTED)->count(),
            'cancelled' => (clone $query)->where('status', Pesanan::STATUS_CANCELLED)->count(),
            'revenue' => (clone $query)->where('status', Pesanan::STATUS_ACCEPTED)->sum('total_biaya'),
        ];
    }

    /**
     * Get popular time slots
     */
    public function getPopularTimeSlots(int $limit = 5): array
    {
        $bookings = Pesanan::where('status', Pesanan::STATUS_ACCEPTED)
            ->whereDate('tanggal', '>=', Carbon::now()->subMonths(3))
            ->get();

        $timeSlots = [];
        foreach ($bookings as $booking) {
            $jams = explode(', ', $booking->jam);
            foreach ($jams as $jam) {
                $timeSlots[$jam] = ($timeSlots[$jam] ?? 0) + 1;
            }
        }

        arsort($timeSlots);
        return array_slice($timeSlots, 0, $limit, true);
    }
}
