<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\PeminjamanBarang;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ── Stats ──────────────────────────────────────────────
        $stats = [
            'total_barang'     => Barang::count(),
            'barang_rusak'     => Barang::where('kondisi', 'rusak')->count(),
            'laporan_masuk'    => LaporanKerusakan::whereIn('status', ['menunggu', 'diproses'])->count(),
            'peminjaman_aktif' => PeminjamanBarang::where('status', 'disetujui')->count(),
        ];

        // ── Kondisi barang untuk chart ─────────────────────────
        $kondisiChart = [
            'baik'      => Barang::where('kondisi', 'baik')->count(),
            'perbaikan' => Barang::where('kondisi', 'perlu_perbaikan')->count(),
            'rusak'     => Barang::where('kondisi', 'rusak')->count(),
        ];

        // ── Distribusi barang per ruangan ──────────────────────
        // Ambil dari pengadaan selesai, group by ruangan
        $distribusiRuangan = PengadaanBarang::with('ruangan')
            ->where('status', 'selesai')
            ->whereNotNull('ruangan_id')
            ->get()
            ->groupBy('ruangan_id')
            ->map(fn($items) => [
                'nama'   => $items->first()->ruangan->nama_ruangan ?? '-',
                'jumlah' => $items->sum('jumlah'),
            ])
            ->values()
            ->toArray();

        // Kalau belum ada distribusi sama sekali, tampilkan semua ruangan dengan 0
        if (empty($distribusiRuangan)) {
            $distribusiRuangan = Ruangan::all()
                ->map(fn($r) => ['nama' => $r->nama_ruangan, 'jumlah' => 0])
                ->values()
                ->toArray();
        }

        // ── Laporan kerusakan terbaru ──────────────────────────
        $laporanTerbaru = LaporanKerusakan::with('barang')
            ->latest()
            ->take(6)
            ->get();

        // ── Peminjaman aktif ───────────────────────────────────
        $peminjamanAktif = PeminjamanBarang::with('peminjam')
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->latest()
            ->take(6)
            ->get();

        return view('Dashboard.index', compact(
            'stats',
            'kondisiChart',
            'distribusiRuangan',
            'laporanTerbaru',
            'peminjamanAktif'
        ));
    }
}