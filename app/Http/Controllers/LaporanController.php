<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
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

        // Total unit dihitung dari SELURUH label/unit barang (termasuk yang
        // sudah didistribusikan lewat pengadaan) — bukan cuma `jumlah` yang
        // cuma nyimpen sisa stok nganggur. Dipecah per kondisi label (bukan
        // kondisi barang) biar totalnya konsisten: total = baik + perlu + rusak.
        $counts = (clone $baseQuery)->withCount([
            'labels as total_unit',
            'labels as unit_baik'  => fn($q) => $q->where('kondisi', 'baik'),
            'labels as unit_perlu' => fn($q) => $q->where('kondisi', 'perlu_perbaikan'),
            'labels as unit_rusak' => fn($q) => $q->where('kondisi', 'rusak'),
        ])->get();

        $stats = [
            'total_barang'    => $counts->sum('total_unit'),
            'barang_baik'     => $counts->sum('unit_baik'),
            'perlu_perbaikan' => $counts->sum('unit_perlu'),
            'barang_rusak'    => $counts->sum('unit_rusak'),
        ];

        $tableQuery = (clone $baseQuery)->with('kategori')->withCount('labels as total_unit');
        if ($request->filled('kondisi')) $tableQuery->where('kondisi', $request->kondisi);

        $barangs   = $tableQuery->latest()->paginate(Pagination::perPage(10))->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view($view, compact('stats', 'barangs', 'kategoris'));
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $query = Barang::with('kategori')->withCount('labels as total_unit');
        if ($request->filled('kategori')) $query->where('kategori_id', $request->kategori);
        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        $barangs = $query->latest()->get();

        $pdf = app('dompdf.wrapper')
            ->loadView('laporan.pdf', compact('barangs', 'kategoriAktif'))
            ->setPaper('a4', 'landscape');

        $slug = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("laporan-sarpras_{$slug}_" . date('Ymd') . '.pdf');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $query = Barang::with('kategori')->withCount('labels as total_unit');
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