<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangan';

    const KATEGORI_FUTSAL = 'futsal';
    const KATEGORI_BADMINTON = 'badminton';

    /** Semua slot jam yang bisa dipesan — Malay Sport Centre buka 24 jam. */
    const JAM_OPERASIONAL = [
        '00:00', '01:00', '02:00', '03:00', '04:00', '05:00',
        '06:00', '07:00', '08:00', '09:00', '10:00', '11:00',
        '12:00', '13:00', '14:00', '15:00', '16:00', '17:00',
        '18:00', '19:00', '20:00', '21:00', '22:00', '23:00',
    ];

    protected $fillable = [
        'nama_lapangan',
        'kategori',
        'deskripsi',
        'harga_per_jam',
        'harga_siang',
        'harga_malam',
        'harga_dinihari',
        'status',
        'foto',
    ];

    protected $casts = [
        'harga_siang' => 'integer',
        'harga_malam' => 'integer',
        'harga_dinihari' => 'integer',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_lapangan');
    }

    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_FUTSAL => 'Futsal',
            self::KATEGORI_BADMINTON => 'Badminton',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    /**
     * Tarif satu jam berdasarkan jam mulai:
     * 06:00–16:00 = Siang, 17:00–23:00 = Malam, 00:00–05:00 = Dini Hari.
     */
    public function tarifPerJam(string $jam): int
    {
        $h = (int) substr($jam, 0, 2);

        if ($h >= 6 && $h < 17) {
            return (int) $this->harga_siang;
        }

        if ($h >= 17) {
            return (int) $this->harga_malam;
        }

        return (int) $this->harga_dinihari;
    }

    /** Total harga untuk daftar jam yang dipilih (tiap jam dihitung tarifnya sendiri). */
    public function totalUntukJam(array $jam): int
    {
        $total = 0;

        foreach ($jam as $j) {
            $total += $this->tarifPerJam($j);
        }

        return $total;
    }

    /** Rincian tarif per jam: [['jam' => '16:00', 'tarif' => 100000, 'label' => 'Siang'], ...] */
    public function rincianTarif(array $jam): array
    {
        sort($jam);

        $rincian = [];

        foreach ($jam as $j) {
            $h = (int) substr($j, 0, 2);
            $label = ($h >= 6 && $h < 17) ? 'Siang' : (($h >= 17) ? 'Malam' : 'Dini Hari');

            $rincian[] = [
                'jam' => $j,
                'tarif' => $this->tarifPerJam($j),
                'label' => $label,
            ];
        }

        return $rincian;
    }
}
