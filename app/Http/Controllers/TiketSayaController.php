<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class TiketSayaController extends Controller
{
    /**
     * Halaman publik "Cek Tiket Saya": cari booking berdasarkan kode
     * booking (MSC-YYYYMMDD-NN) ATAU nomor WhatsApp pemesan.
     *
     * Tanpa login, jadi pencarian harus cocok persis — jangan pernah
     * menampilkan daftar booking orang lain.
     */
    public function index(Request $request)
    {
        $pesanan = collect();
        $dicari = false;

        if ($request->filled('kode_booking') || $request->filled('no_telepon')) {
            $dicari = true;

            $query = Pesanan::with('lapangan')->orderBy('tanggal', 'desc');

            if ($request->filled('kode_booking')) {
                $query->where('kode_booking', strtoupper(trim($request->input('kode_booking'))));
            } else {
                // Normalisasi nomor: buang spasi, strip, dan '+', lalu
                // cocokkan tiga varian awalan (apa adanya / 62 / 0),
                // karena nomor tersimpan bisa memakai salah satunya.
                $digits = preg_replace('/[^0-9]/', '', (string) $request->input('no_telepon'));
                $tanpaNol = ltrim($digits, '0');
                $varian = array_unique(array_filter([
                    $digits,
                    '62' . $tanpaNol,
                    '0' . $tanpaNol,
                ]));

                $query->where(function ($q) use ($varian) {
                    foreach ($varian as $nomor) {
                        $q->orWhereRaw(
                            "REPLACE(REPLACE(REPLACE(no_telepon, ' ', ''), '-', ''), '+', '') = ?",
                            [$nomor]
                        );
                    }
                });
            }

            $pesanan = $query->limit(10)->get();
        }

        return view('tiket-saya', compact('pesanan', 'dicari'));
    }
}
