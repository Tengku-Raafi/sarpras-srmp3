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

        // Guru/Wali/Staff (pemohon) mendapat dashboard khusus berisi aktivitasnya sendiri.
        if ($user->isPemohon()) {
            return $this->dashboardGuru($user);
        }

        // Petugas Sarpras, Wakil Kepala, Administrator: dashboard ringkasan global.
        return $this->dashboardAdmin();
    }

    // ── Dashboard Petugas / Wakil (ringkasan global) ───────────
    private function dashboardAdmin()
    {
        $stats = [
            'total_barang'     => Barang::count(),
            'barang_rusak'     => Barang::where('kondisi', 'rusak')->count(),
            'laporan_masuk'    => LaporanKerusakan::whereIn('status', ['menunggu', 'diproses'])->count(),
            'peminjaman_aktif' => PeminjamanBarang::where('status', 'disetujui')->count(),
        ];

        $kondisiChart = [
            'baik'      => Barang::where('kondisi', 'baik')->count(),
            'perbaikan' => Barang::where('kondisi', 'perlu_perbaikan')->count(),
            'rusak'     => Barang::where('kondisi', 'rusak')->count(),
        ];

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

        if (empty($distribusiRuangan)) {
            $distribusiRuangan = Ruangan::all()
                ->map(fn($r) => ['nama' => $r->nama_ruangan, 'jumlah' => 0])
                ->values()
                ->toArray();
        }

        $laporanTerbaru = LaporanKerusakan::with('barang')
            ->latest()->take(6)->get();

        $peminjamanAktif = PeminjamanBarang::with('peminjam')
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->latest()->take(6)->get();

        return view('dashboard.index', compact(
            'stats', 'kondisiChart', 'distribusiRuangan', 'laporanTerbaru', 'peminjamanAktif'
        ));
    }

    // ── Dashboard Guru / Wali Asrama (aktivitas pribadi) ───────
    private function dashboardGuru($user)
    {
        $uid = $user->id;

        // Statistik milik guru sendiri
        $stats = [
            'peminjaman_total'    => PeminjamanBarang::where('peminjam_id', $uid)->count(),
            'peminjaman_aktif'    => PeminjamanBarang::where('peminjam_id', $uid)
                                        ->whereIn('status', ['menunggu', 'disetujui'])->count(),
            'laporan_total'       => LaporanKerusakan::where('pelapor_id', $uid)->count(),
            'laporan_diproses'    => LaporanKerusakan::where('pelapor_id', $uid)
                                        ->whereIn('status', ['menunggu', 'diproses'])->count(),
        ];

        // Daftar peminjaman terbaru milik guru
        $peminjamanSaya = PeminjamanBarang::where('peminjam_id', $uid)
            ->latest()->take(6)->get();

        // Daftar laporan kerusakan terbaru milik guru
        $laporanSaya = LaporanKerusakan::with('barang')
            ->where('pelapor_id', $uid)
            ->latest()->take(6)->get();

        return view('dashboard.index-guru', compact('stats', 'peminjamanSaya', 'laporanSaya'));
    }
}