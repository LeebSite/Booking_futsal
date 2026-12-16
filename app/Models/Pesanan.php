<?php

namespace App\Models;

use App\Helpers\FormatHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Pesanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pesanan';

    protected $fillable = [
        'id_lapangan',
        'nama_lengkap',
        'alamat',
        'no_telepon',
        'tanggal',
        'jam',
        'jumlah_jam',
        'bukti_pembayaran',
        'catatan',
        'alasan_penolakan',
        'jenis_pembayaran',
        'metode_pembayaran',
    ];

    // `id_pengguna`, `total_biaya`, `status`, `kode_booking`,
    // `jumlah_dp`, `sisa_bayar`, dan `status_pembayaran` sengaja TIDAK
    // fillable: semuanya dihitung / ditentukan server dan hanya boleh
    // diisi lewat assignment eksplisit di controller / service, bukan
    // mass assignment.

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'total_biaya' => 'integer',
        'jumlah_jam' => 'integer',
        'jumlah_dp' => 'integer',
        'sisa_bayar' => 'integer',
        'is_member_rutin' => 'boolean',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    public static function getStatusOptions()
    {
        return [
            self::STATUS_PENDING => 'Menunggu Konfirmasi',
            self::STATUS_ACCEPTED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    // Status pembayaran (dipakai halaman "Cek Tiket Saya" + detail booking)
    const PEMBAYARAN_MENUNGGU_DP = 'menunggu_verifikasi_dp';
    const PEMBAYARAN_DP_TERVERIFIKASI = 'dp_terverifikasi';
    const PEMBAYARAN_LUNAS = 'lunas';
    const PEMBAYARAN_SELESAI = 'selesai';

    public static function getJenisPembayaranOptions(): array
    {
        return [
            'dp' => 'DP 50%',
            'lunas' => 'Lunas',
        ];
    }

    public static function getMetodePembayaranOptions(): array
    {
        return [
            'qris' => 'QRIS',
            'transfer_bca' => 'Transfer BCA',
            'transfer_bri' => 'Transfer BRI',
            'transfer_brks' => 'Transfer Bank Riau Kepri Syariah',
        ];
    }

    /** Label status pembayaran untuk pengguna (tiket saya / detail booking). */
    public function getStatusPembayaranLabelAttribute(): string
    {
        if ($this->status_pembayaran === null || $this->status_pembayaran === '') {
            return $this->status_label;
        }

        return match ($this->status_pembayaran) {
            self::PEMBAYARAN_MENUNGGU_DP => $this->jenis_pembayaran === 'lunas'
                ? 'Menunggu Verifikasi Pembayaran'
                : 'Menunggu Verifikasi DP',
            self::PEMBAYARAN_DP_TERVERIFIKASI => 'DP Terverifikasi',
            self::PEMBAYARAN_LUNAS => 'Terkonfirmasi / Lunas',
            self::PEMBAYARAN_SELESAI => 'Selesai',
            default => $this->status_pembayaran,
        };
    }

    public function getJenisPembayaranLabelAttribute(): string
    {
        return self::getJenisPembayaranOptions()[$this->jenis_pembayaran] ?? ($this->jenis_pembayaran ?? '-');
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return self::getMetodePembayaranOptions()[$this->metode_pembayaran] ?? ($this->metode_pembayaran ?? '-');
    }

    /**
     * Link WhatsApp admin dengan pesan konfirmasi pembayaran otomatis:
     * Kode Booking, Nama Tim, Lapangan, Tanggal, Jam, Total, dan
     * DP/sisa (atau Lunas).
     */
    public function whatsappKonfirmasiUrl(string $nomorWa): string
    {
        $baris = [
            'Halo Admin Malay Sport Centre, saya mau konfirmasi pembayaran booking:',
            'Kode Booking: ' . ($this->kode_booking ?? '-'),
            'Nama/Tim: ' . $this->nama_lengkap,
            'Lapangan: ' . (optional($this->lapangan)->nama_lapangan ?? '-'),
            'Tanggal: ' . ($this->tanggal ? FormatHelper::dateIndonesian($this->tanggal->format('Y-m-d')) : '-'),
            'Jam: ' . $this->jam . ' WIB',
            'Total: ' . FormatHelper::currency((int) $this->total_biaya),
        ];

        if ($this->jenis_pembayaran === 'dp') {
            $baris[] = 'DP dibayar: ' . FormatHelper::currency((int) $this->jumlah_dp)
                . ' (sisa ' . FormatHelper::currency((int) $this->sisa_bayar) . ' dibayar di lokasi)';
        } else {
            $baris[] = 'Lunas: ' . FormatHelper::currency((int) $this->total_biaya);
        }

        $nomor = preg_replace('/[^0-9]/', '', $nomorWa);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return 'https://wa.me/' . $nomor . '?text=' . urlencode(implode("\n", $baris));
    }

    /**
     * Relasi ke model Lapangan
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan');
    }

    /**
     * Relasi ke model Pengguna
     */
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('tanggal', $date);
    }

    /**
     * Accessor untuk format tanggal Indonesia
     */
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal->format('d F Y');
    }

    /**
     * Accessor untuk status dalam bahasa Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return self::getStatusOptions()[$this->status] ?? $this->status;
    }

    /**
     * Check if booking is still editable
     */
    public function isEditable()
    {
        return in_array($this->status, [self::STATUS_PENDING]) &&
               $this->tanggal->isAfter(Carbon::now());
    }

    /**
     * Check if booking can be cancelled
     */
    public function isCancellable()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_ACCEPTED]) &&
               $this->tanggal->isAfter(Carbon::now()->addHours(2));
    }
}
