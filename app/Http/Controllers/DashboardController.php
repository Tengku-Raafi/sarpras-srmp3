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

        // Dashboard Pemohon
        if ($user->isPemohon()) {
            return $this->dashboardGuru($user);
        }

        // Dashboard Admin
        return $this->dashboardAdmin();
    }

    // Dashboard Petugas / Wakil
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

        $distribusiRuanganAll = PengadaanBarang::with('ruangan')
            ->where('status', 'selesai')
            ->whereNotNull('ruangan_id')
            ->get()
            ->groupBy('ruangan_id')
            ->map(fn($items) => [
                // Nama bangunan ikut ditulis supaya "Ruang Tengah" tiap asrama tidak tertukar
                'nama'   => $items->first()->ruangan?->bangunan
                    ? $items->first()->ruangan->nama_ruangan . ' (' . $items->first()->ruangan->bangunan . ')'
                    : ($items->first()->ruangan->nama_ruangan ?? '-'),
                'jumlah' => $items->sum('jumlah'),
            ])
            ->sortByDesc('jumlah')
            ->values()
            ->toArray();

        if (empty($distribusiRuanganAll)) {
            $distribusiRuanganAll = Ruangan::all()
                ->map(fn($r) => ['nama' => $r->bangunan ? "{$r->nama_ruangan} ({$r->bangunan})" : $r->nama_ruangan, 'jumlah' => 0])
                ->values()
                ->toArray();
        }

        // Default tampilan chart: 5 ruangan dengan barang terbanyak
        $distribusiRuangan = array_slice($distribusiRuanganAll, 0, 5);

        $laporanTerbaru = LaporanKerusakan::with('barang')
            ->latest()->take(6)->get();

        $peminjamanAktif = PeminjamanBarang::with('peminjam')
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->latest()->take(6)->get();

        return view('dashboard.index', compact(
            'stats', 'kondisiChart', 'distribusiRuangan', 'distribusiRuanganAll', 'laporanTerbaru', 'peminjamanAktif'
        ));
    }

    // Dashboard Guru / Wali Asrama
    private function dashboardGuru($user)
    {
        $uid = $user->id;

        // Statistik Guru
        $stats = [
            'peminjaman_total'    => PeminjamanBarang::where('peminjam_id', $uid)->count(),
            'peminjaman_aktif'    => PeminjamanBarang::where('peminjam_id', $uid)
                                        ->whereIn('status', ['menunggu', 'disetujui'])->count(),
            'laporan_total'       => LaporanKerusakan::where('pelapor_id', $uid)->count(),
            'laporan_diproses'    => LaporanKerusakan::where('pelapor_id', $uid)
                                        ->whereIn('status', ['menunggu', 'diproses'])->count(),
        ];

        // Peminjaman Terbaru
        $peminjamanSaya = PeminjamanBarang::where('peminjam_id', $uid)
            ->latest()->take(6)->get();

        // Laporan Terbaru
        $laporanSaya = LaporanKerusakan::with('barang')
            ->where('pelapor_id', $uid)
            ->latest()->take(6)->get();

        return view('dashboard.index-guru', compact('stats', 'peminjamanSaya', 'laporanSaya'));
    }
}