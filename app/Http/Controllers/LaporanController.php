<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Support\LaporanExcelBuilder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return $this->buildView($request, 'laporan.index');
    }

    public function indexWakil(Request $request)
    {
        return $this->buildView($request, 'laporan.index-wakil');
    }

    private function buildView(Request $request, string $view)
    {
        $baseQuery = Barang::query();
        if ($request->filled('kategori')) $baseQuery->where('kategori_id', $request->kategori);
        if ($request->filled('search')) {
            $baseQuery->where(fn($q) => $q
                ->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%')
            );
        }

        $stats = [
            'total_barang'    => (clone $baseQuery)->sum('jumlah'),
            'barang_baik'     => (clone $baseQuery)->where('kondisi', 'baik')->sum('jumlah'),
            'perlu_perbaikan' => (clone $baseQuery)->where('kondisi', 'perlu_perbaikan')->sum('jumlah'),
            'barang_rusak'    => (clone $baseQuery)->where('kondisi', 'rusak')->sum('jumlah'),
        ];

        $tableQuery = (clone $baseQuery)->with('kategori');
        if ($request->filled('kondisi')) $tableQuery->where('kondisi', $request->kondisi);

        $barangs   = $tableQuery->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view($view, compact('stats', 'barangs', 'kategoris'));
    }

    // ── EXPORT PDF ────────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $query = Barang::with('kategori');
        if ($request->filled('kategori')) $query->where('kategori_id', $request->kategori);
        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        $barangs = $query->latest()->get();

        $pdf = app('dompdf.wrapper')
            ->loadView('laporan.pdf', compact('barangs', 'kategoriAktif'))
            ->setPaper('a4', 'landscape');

        $slug = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("laporan-sarpras_{$slug}_" . date('Ymd') . '.pdf');
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\LaporanExcelBuilder.
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $query = Barang::with('kategori');
        if ($request->filled('kategori')) $query->where('kategori_id', $request->kategori);
        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        $barangs = $query->latest()->get();

        $spreadsheet = LaporanExcelBuilder::dataTable($barangs, $kategoriAktif);
        $writer      = new Xlsx($spreadsheet);

        $slug = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, "laporan-sarpras_{$slug}_" . date('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}