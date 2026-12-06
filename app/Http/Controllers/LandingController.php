<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::where('status', 'tersedia')->get();

        // Tarif termurah per kategori dan per jam, untuk section harga:
        // "mulai dari Rp ..." (tarif tiap lapangan bisa berbeda).
        $tarifMulaiDari = [];

        foreach (Lapangan::kategoriOptions() as $kategori => $label) {
            $milikKategori = $lapangan->where('kategori', $kategori);

            if ($milikKategori->isEmpty()) {
                continue;
            }

            $tarifMulaiDari[$kategori] = [
                'label' => $label,
                'jumlah' => $milikKategori->count(),
                'siang' => $milikKategori->min('harga_siang'),
                'malam' => $milikKategori->min('harga_malam'),
                'dinihari' => $milikKategori->min('harga_dinihari'),
            ];
        }

        return view('landing', compact('lapangan', 'tarifMulaiDari'));
    }
}
