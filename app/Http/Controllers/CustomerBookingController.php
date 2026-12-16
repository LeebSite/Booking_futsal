<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pesanan;
use App\Services\BookingService;
use App\Http\Requests\BookingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerBookingController extends Controller
{
    // Beranda pelanggan (etalase booking): daftar lapangan + jadwal
    // terisi pada tanggal yang dipilih, dengan filter kategori.
    // Logika ketersediaan sama seperti index(): hanya pesanan
    // pending/accepted yang menandai slot terisi.
    public function beranda(Request $request)
    {
        $tanggal = $request->query('tanggal', now()->toDateString());
        $kategori = $request->query('kategori', 'semua');

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $tanggal)) {
            $tanggal = now()->toDateString();
        }

        $query = Lapangan::with(['pesanan' => function ($query) use ($tanggal) {
            $query->whereDate('tanggal', $tanggal)
                ->whereNotIn('status', [Pesanan::STATUS_REJECTED, Pesanan::STATUS_CANCELLED]);
        }]);

        if (in_array($kategori, [Lapangan::KATEGORI_FUTSAL, Lapangan::KATEGORI_BADMINTON], true)) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = 'semua';
        }

        $lapangan = $query->get();

        return view('customer.beranda', compact('lapangan', 'tanggal', 'kategori'));
    }

    // Menampilkan daftar lapangan berdasarkan tanggal dan cabang
    // olahraga yang dipilih (filter hero landing memakai query string).
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal', now()->toDateString());
        $kategori = $request->query('kategori', 'semua');

        // Hanya pesanan pending/accepted yang menandai slot terisi;
        // yang ditolak/dibatalkan tidak menghalangi jam tersebut.
        $query = Lapangan::with(['pesanan' => function ($query) use ($tanggal) {
            $query->whereDate('tanggal', $tanggal)
                ->whereNotIn('status', [Pesanan::STATUS_REJECTED, Pesanan::STATUS_CANCELLED]);
        }]);

        if (in_array($kategori, [Lapangan::KATEGORI_FUTSAL, Lapangan::KATEGORI_BADMINTON], true)) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = 'semua';
        }

        $lapangan = $query->get();

        return view('customer.bookinglap.index', compact('lapangan', 'tanggal', 'kategori'));
    }

    // Menampilkan form untuk memesan lapangan tertentu
    public function create($id, Request $request)
    {
        $lapangan = Lapangan::findOrFail($id);

        // Jangan tampilkan form booking untuk lapangan yang tidak tersedia.
        // Cek ini di server, bukan hanya di UI: request langsung ke form
        // untuk lapangan `tidak_tersedia` sebelumnya tetap bisa lanjut.
        // (Jalur simpan sudah dijaga BookingService::createBooking.)
        if ($lapangan->status !== 'tersedia') {
            return redirect()->route('customer.bookinglap')
                ->withErrors(['error' => 'Lapangan tidak tersedia untuk booking.']);
        }

        $tanggalDipilih = $request->query('tanggal', now()->toDateString());

        // Slot 24 jam penuh (MSC buka 24 jam) dengan status tiap jam:
        // 'tersedia' (bisa diklik), 'terisi' (sudah dipesan), atau
        // 'member_rutin' (jadwal member tetap, tidak bisa dipesan).
        // Booking rejected/cancelled tidak menandai jam sebagai terisi.
        $pesananPadaTanggal = Pesanan::where('id_lapangan', $id)
            ->where('tanggal', $tanggalDipilih)
            ->whereNotIn('status', [Pesanan::STATUS_REJECTED, Pesanan::STATUS_CANCELLED])
            ->get(['jam', 'is_member_rutin']);

        $statusPerJam = [];

        foreach ($pesananPadaTanggal as $pesanan) {
            foreach (explode(', ', $pesanan->jam) as $jam) {
                $statusPerJam[$jam] = $pesanan->is_member_rutin ? 'member_rutin' : 'terisi';
            }
        }

        $slotJam = [];

        foreach (Lapangan::JAM_OPERASIONAL as $jam) {
            $slotJam[] = [
                'jam' => $jam,
                'status' => $statusPerJam[$jam] ?? 'tersedia',
                'tarif' => $lapangan->tarifPerJam($jam),
            ];
        }

        $jamTersedia = array_values(array_filter(
            array_column(array_filter($slotJam, fn ($s) => $s['status'] === 'tersedia'), 'jam')
        ));

        return view('customer.bookinglap.create', compact('lapangan', 'jamTersedia', 'slotJam', 'tanggalDipilih'));
    }    

    // Menyimpan data pesanan baru
    // Validasi memakai BookingRequest (jam harus jam operasional 24 jam,
    // maksimal 3 bulan ke depan, jam harus berurutan, dan jam yang sudah
    // dipesan ditolak; jenis + metode pembayaran divalidasi di server).
    // Pembuatan pesanan tetap lewat BookingService (transaksi + row lock).
    public function store(BookingRequest $request)
    {
        $validated = $request->validated();
        $jamDipilih = $validated['jam'];
        sort($jamDipilih);

        try {
            $pesanan = (new BookingService)->createBooking([
                'id_lapangan' => $validated['id_lapangan'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'tanggal' => $validated['tanggal'],
                'jam' => $jamDipilih,
                'jenis_pembayaran' => $validated['jenis_pembayaran'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'catatan' => $validated['catatan'] ?? null,
            ], Auth::id());

            return redirect()->route('customer.detailbooking', $pesanan->id)
                ->with('success', 'Pesanan berhasil dibuat! Kode booking Anda: ' . $pesanan->kode_booking . '. Silakan lakukan pembayaran dan upload bukti pembayaran.');

        } catch (\Exception $e) {
            \Log::error('Booking creation failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'lapangan_id' => $validated['id_lapangan']
            ]);

            // Pesan konflik jam / lapangan tidak tersedia ditampilkan apa adanya.
            if (str_contains($e->getMessage(), 'sudah dipesan') || str_contains($e->getMessage(), 'tidak tersedia')) {
                return back()->withInput()->withErrors(['jam' => $e->getMessage()]);
            }

            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.']);
        }
    }

    // Membatalkan pesanan
    public function cancel($id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        if (! $pesanan->isCancellable()) {
            return back()->withErrors(['error' => 'Pesanan ini tidak dapat dibatalkan.']);
        }

        $pesanan->status = Pesanan::STATUS_CANCELLED;
        $pesanan->save();

        return redirect()->route('customer.bookinglap')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with(['lapangan', 'pengguna'])
            ->where('id', $id)
            ->where('id_pengguna', Auth::id()) // Pastikan user hanya bisa melihat pesanannya sendiri
            ->firstOrFail();

        return view('customer.bookinglap.detail', compact('pesanan'));
    }

    // Upload bukti pembayaran
    public function uploadPaymentProof(Request $request, $id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        // Validasi hanya bisa upload jika status pending
        if ($pesanan->status !== Pesanan::STATUS_PENDING) {
            return back()->withErrors(['error' => 'Bukti pembayaran hanya bisa diupload untuk pesanan dengan status pending.']);
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diupload.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 2MB.',
        ]);

        try {
            $oldPath = $pesanan->bukti_pembayaran;

            // Simpan file baru dulu ke disk privat (`local`, storage/app/private)
            // dengan nama acak — bukan lagi disk publik dengan nama yang bisa ditebak.
            $fileName = Str::random(40) . '.' . $request->bukti_pembayaran->extension();
            $filePath = $request->bukti_pembayaran->storeAs('bukti_pembayaran', $fileName, 'local');

            if ($filePath === false) {
                throw new \Exception('Gagal menyimpan file bukti pembayaran.');
            }

            // Update pesanan
            $pesanan->update([
                'bukti_pembayaran' => $filePath
            ]);

            // Hapus file lama (di disk privat atau publik legacy) setelah file
            // baru tersimpan dan DB ter-update.
            if ($oldPath && $oldPath !== $filePath) {
                foreach (['local', 'public'] as $disk) {
                    if (Storage::disk($disk)->exists($oldPath)) {
                        Storage::disk($disk)->delete($oldPath);
                    }
                }
            }

            \Log::info('Payment proof uploaded', [
                'pesanan_id' => $pesanan->id,
                'user_id' => Auth::id(),
                'file_path' => $filePath
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diupload. Pesanan Anda akan segera diproses.');

        } catch (\Exception $e) {
            \Log::error('Payment proof upload failed', [
                'error' => $e->getMessage(),
                'pesanan_id' => $pesanan->id,
                'user_id' => Auth::id()
            ]);

            return back()->withErrors(['error' => 'Gagal mengupload bukti pembayaran. Silakan coba lagi.']);
        }
    }

    // Menampilkan bukti pembayaran (hanya pemilik pesanan, lewat route ber-auth)
    public function showPaymentProof($id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        $disk = $this->paymentProofDisk($pesanan);

        if ($disk === null) {
            abort(404);
        }

        return Storage::disk($disk)->download($pesanan->bukti_pembayaran);
    }

    /**
     * Disk tempat bukti pembayaran tersimpan: `local` (privat) dulu,
     * fallback `public` untuk file lama sebelum perbaikan ini.
     */
    private function paymentProofDisk(Pesanan $pesanan): ?string
    {
        if (! $pesanan->bukti_pembayaran) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($pesanan->bukti_pembayaran)) {
                return $disk;
            }
        }

        return null;
    }

    // Menampilkan riwayat pesanan user
    public function history()
    {
        $pesanan = Pesanan::with('lapangan')
            ->where('id_pengguna', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.bookinglap.history', compact('pesanan'));
    }
}
