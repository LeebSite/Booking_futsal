<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminBookingController extends Controller
{
    // Menampilkan daftar pesanan booking
    public function index(Request $request)
    {
        $query = Pesanan::with(['lapangan', 'pengguna']);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan lapangan
        if ($request->has('lapangan') && $request->lapangan != '') {
            $query->where('id_lapangan', $request->lapangan);
        }

        $pesanan = $query->orderBy('created_at', 'desc')->paginate(15);

        // Data untuk filter dropdown
        $statusOptions = Pesanan::getStatusOptions();
        $lapanganOptions = \App\Models\Lapangan::pluck('nama_lapangan', 'id');

        return view('admin.booking.index', compact('pesanan', 'statusOptions', 'lapanganOptions'));
    }

    // Menerima pesanan
    public function accept(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        // Validasi status
        if ($pesanan->status !== Pesanan::STATUS_PENDING) {
            return back()->withErrors(['error' => 'Hanya pesanan dengan status pending yang bisa diterima.']);
        }

        // Validasi bukti pembayaran: file harus benar-benar ada, di disk
        // privat (`local`) atau publik legacy untuk file lama.
        if ($this->paymentProofDisk($pesanan) === null) {
            return back()->withErrors(['error' => 'Pesanan belum memiliki bukti pembayaran.']);
        }

        // Tolak jika jam ini sudah dipakai booking lain yang sudah diterima.
        $jamDiminta = explode(', ', $pesanan->jam);
        $jamBentrok = Pesanan::where('id_lapangan', $pesanan->id_lapangan)
            ->where('tanggal', $pesanan->tanggal)
            ->where('status', Pesanan::STATUS_ACCEPTED)
            ->where('id', '!=', $pesanan->id)
            ->pluck('jam')
            ->flatMap(function ($jam) {
                return explode(', ', $jam);
            })->toArray();

        foreach ($jamDiminta as $jam) {
            if (in_array($jam, $jamBentrok)) {
                return back()->withErrors(['error' => "Jam $jam sudah dipesan oleh booking lain yang sudah diterima."]);
            }
        }

        try {
            // `status` tidak lagi fillable: isi eksplisit.
            $pesanan->status = Pesanan::STATUS_ACCEPTED;
            $pesanan->save();

            \Log::info('Booking accepted by admin', [
                'pesanan_id' => $pesanan->id,
                'admin_id' => Auth::id(),
                'customer_id' => $pesanan->id_pengguna
            ]);

            return redirect()->route('admin.booking.index')->with('success', 'Pesanan berhasil diterima.');

        } catch (\Exception $e) {
            \Log::error('Failed to accept booking', [
                'error' => $e->getMessage(),
                'pesanan_id' => $pesanan->id,
                'admin_id' => Auth::id()
            ]);

            return back()->withErrors(['error' => 'Gagal menerima pesanan. Silakan coba lagi.']);
        }
    }

    // Menolak pesanan
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500|min:10'
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal 10 karakter.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.'
        ]);

        $pesanan = Pesanan::findOrFail($id);

        // Validasi status
        if (!in_array($pesanan->status, [Pesanan::STATUS_PENDING, Pesanan::STATUS_ACCEPTED])) {
            return back()->withErrors(['error' => 'Pesanan tidak dapat ditolak.']);
        }

        try {
            // `status` tidak lagi fillable: isi eksplisit, `alasan_penolakan`
            // tetap boleh lewat update karena masih fillable.
            $pesanan->status = Pesanan::STATUS_REJECTED;
            $pesanan->save();
            $pesanan->update([
                'alasan_penolakan' => $request->alasan_penolakan
            ]);

            \Log::info('Booking rejected by admin', [
                'pesanan_id' => $pesanan->id,
                'admin_id' => Auth::id(),
                'customer_id' => $pesanan->id_pengguna,
                'alasan' => $request->alasan_penolakan
            ]);

            return redirect()->route('admin.booking.index')->with('success', 'Pesanan berhasil ditolak.');

        } catch (\Exception $e) {
            \Log::error('Failed to reject booking', [
                'error' => $e->getMessage(),
                'pesanan_id' => $pesanan->id,
                'admin_id' => Auth::id()
            ]);

            return back()->withErrors(['error' => 'Gagal menolak pesanan. Silakan coba lagi.']);
        }
    }

    // Menampilkan bukti pembayaran (hanya admin login, lewat route ber-auth)
    public function showPaymentProof($id)
    {
        $pesanan = Pesanan::findOrFail($id);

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

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with(['lapangan', 'pengguna'])->findOrFail($id);
        return view('admin.booking.show', compact('pesanan'));
    }

    // Menampilkan jadwal harian
    public function detail(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->toDateString());

        // Jadwal harian: pesanan pending dan accepted menandai slot terisi;
        // yang ditolak/dibatalkan tidak tampil sebagai terisi.
        // Dikelompokkan per tanggal, sesuai yang diharapkan view
        // (sebelumnya groupBy id_lapangan sehingga view menerima id
        // lapangan di tempat ia mengharapkan tanggal).
        $pesananDiterima = Pesanan::with(['lapangan', 'pengguna'])
            ->whereIn('status', [Pesanan::STATUS_PENDING, Pesanan::STATUS_ACCEPTED])
            ->whereDate('tanggal', $tanggal)
            ->orderBy('jam')
            ->get()
            ->groupBy(function ($pesanan) {
                return $pesanan->tanggal->format('Y-m-d');
            });

        $lapangan = \App\Models\Lapangan::all();

        return view('admin.booking.detail', compact('pesananDiterima', 'lapangan', 'tanggal'));
    }

    // Laporan keuangan / booking (ringkasan + daftar pesanan).
    public function laporan(Request $request)
    {
        $query = Pesanan::with(['lapangan', 'pengguna']);

        if ($request->filled('bulan')) {
            $query->whereYear('tanggal', substr($request->bulan, 0, 4))
                ->whereMonth('tanggal', substr($request->bulan, 5, 2));
        }

        $pesanan = $query->orderBy('tanggal', 'desc')->paginate(15);

        $ringkasan = [
            'total' => Pesanan::count(),
            'pending' => Pesanan::where('status', Pesanan::STATUS_PENDING)->count(),
            'accepted' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)->count(),
            'rejected' => Pesanan::where('status', Pesanan::STATUS_REJECTED)->count(),
            'cancelled' => Pesanan::where('status', Pesanan::STATUS_CANCELLED)->count(),
            'total_revenue' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)->sum('total_biaya'),
        ];

        return view('admin.laporan', compact('pesanan', 'ringkasan'));
    }

    // Dashboard statistik
    public function dashboard()
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $thisMonth = now()->format('Y-m');

        $stats = [
            'bookings_today' => Pesanan::whereDate('created_at', $today)->count(),
            'bookings_yesterday' => Pesanan::whereDate('created_at', $yesterday)->count(),
            'revenue_today' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)
                ->whereDate('tanggal', $today)
                ->sum('total_biaya'),
            'revenue_yesterday' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)
                ->whereDate('tanggal', $yesterday)
                ->sum('total_biaya'),
            'active_courts' => \App\Models\Lapangan::where('status', 'tersedia')->count(),
            'total_courts' => \App\Models\Lapangan::count(),
            'pending_bookings' => Pesanan::where('status', Pesanan::STATUS_PENDING)->count(),
            'accepted_today' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)
                ->whereDate('tanggal', $today)->count(),
            'rejected_today' => Pesanan::where('status', Pesanan::STATUS_REJECTED)
                ->whereDate('tanggal', $today)->count(),
            'total_revenue_month' => Pesanan::where('status', Pesanan::STATUS_ACCEPTED)
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('total_biaya'),
        ];

        // Calculate percentage changes
        $stats['bookings_change'] = $stats['bookings_yesterday'] > 0
            ? round((($stats['bookings_today'] - $stats['bookings_yesterday']) / $stats['bookings_yesterday']) * 100, 1)
            : 0;

        $stats['revenue_change'] = $stats['revenue_yesterday'] > 0
            ? round((($stats['revenue_today'] - $stats['revenue_yesterday']) / $stats['revenue_yesterday']) * 100, 1)
            : 0;

        $recentBookings = Pesanan::with(['lapangan', 'pengguna'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.beranda', compact('stats', 'recentBookings'));
    }
}
