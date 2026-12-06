<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::all();
        return view('admin.lapangan.index', compact('lapangan'));
    }    

    public function create()
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:100',
            'kategori' => 'required|in:futsal,badminton',
            'deskripsi' => 'nullable|string',
            'harga_siang' => 'required|integer|min:0',
            'harga_malam' => 'required|integer|min:0',
            'harga_dinihari' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,tidak_tersedia',
            'foto' => 'nullable|image|max:2048',
        ]);

        // `harga_per_jam` (kolom lama) tetap diisi agar baris lama yang
        // masih membacanya tidak kosong: pakai tarif siang sebagai wakil.
        $validated['harga_per_jam'] = $validated['harga_siang'];

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        Lapangan::create($validated);
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:100',
            'kategori' => 'required|in:futsal,badminton',
            'deskripsi' => 'nullable|string',
            'harga_siang' => 'required|integer|min:0',
            'harga_malam' => 'required|integer|min:0',
            'harga_dinihari' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,tidak_tersedia',
            'foto' => 'nullable|image|max:2048',
        ]);

        // `harga_per_jam` (kolom lama) tetap diisi: pakai tarif siang.
        $validated['harga_per_jam'] = $validated['harga_siang'];

        if ($request->hasFile('foto')) {
            if ($lapangan->foto) {
                // Foto disimpan di disk `public`; hapus di disk yang sama.
                // `Storage::delete('public/...')` memakai disk default (`local`)
                // dan tidak pernah menemukan file ini.
                Storage::disk('public')->delete($lapangan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        $lapangan->update($validated);
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        // Jangan hapus lapangan yang masih punya booking aktif: FK
        // pesanan.id_lapangan memakai onDelete('cascade'), jadi tanpa
        // penjaga ini semua pesanan lapangan ikut terhapus diam-diam.
        if ($lapangan->pesanan()->whereIn('status', [\App\Models\Pesanan::STATUS_PENDING, \App\Models\Pesanan::STATUS_ACCEPTED])->exists()) {
            return redirect()->route('lapangan.index')
                ->withErrors(['error' => 'Lapangan tidak bisa dihapus karena masih ada booking aktif (pending/diterima).']);
        }

        if ($lapangan->foto) {
            Storage::disk('public')->delete($lapangan->foto);
        }

        $lapangan->delete();
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil dihapus.');
    }
}