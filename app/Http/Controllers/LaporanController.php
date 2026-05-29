<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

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

        $stats = [
            'total_barang'    => $barangs->sum('jumlah'),
            'barang_baik'     => $barangs->where('kondisi', 'baik')->sum('jumlah'),
            'perlu_perbaikan' => $barangs->where('kondisi', 'perlu_perbaikan')->sum('jumlah'),
            'barang_rusak'    => $barangs->where('kondisi', 'rusak')->sum('jumlah'),
        ];

        $pdf = app('dompdf.wrapper')
            ->loadView('laporan.pdf', compact('barangs', 'kategoriAktif', 'stats'))
            ->setPaper('a4', 'landscape');

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("laporan-sarpras_{$slug}_" . date('Ymd') . '.pdf');
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $query = Barang::with('kategori');
        if ($request->filled('kategori')) $query->where('kategori_id', $request->kategori);
        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        $barangs = $query->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Sarpras');

        $merah  = 'C0392B';
        $abu    = 'F9FAFB';
        $border = 'EAECF0';
        $cols   = ['A','B','C','D','E','F','G','H'];

        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'LAPORAN DATA BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => $merah]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF5F5']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells('A2:H2');
        $mitra = $kategoriAktif ? 'Mitra: ' . $kategoriAktif->nama_kategori : 'Semua Mitra Penyalur';
        $sheet->setCellValue('A2', $mitra . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->mergeCells('A3:H3');
        $totalBaik  = $barangs->where('kondisi', 'baik')->count();
        $totalPerlu = $barangs->where('kondisi', 'perlu_perbaikan')->count();
        $totalRusak = $barangs->where('kondisi', 'rusak')->count();
        $sheet->setCellValue('A3',
            "Total: {$barangs->count()} item  |  Total Unit: {$barangs->sum('jumlah')}  |  " .
            "Baik: {$totalBaik}  |  Perlu Perbaikan: {$totalPerlu}  |  Rusak: {$totalRusak}"
        );
        $sheet->getStyle('A3')->applyFromArray([
            'font'      => ['size' => 10, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
        ]);

        $sheet->getRowDimension(4)->setRowHeight(6);

        $headers = ['No', 'Kode Barang', 'Nama Barang', 'Mitra/Kategori', 'Kondisi', 'Jumlah (Unit)', 'Harga Satuan', 'Tanggal Masuk'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '5', $h);
        }
        $sheet->getStyle('A5:H5')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $merah]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '922B21']]],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(22);

        foreach ($barangs as $i => $b) {
            $row = $i + 6;

            $kondisiLabel = match($b->kondisi) {
                'baik'            => 'Baik',
                'perlu_perbaikan' => 'Perlu Perbaikan',
                'rusak'           => 'Rusak',
                default           => '-',
            };

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $b->kode_barang);
            $sheet->setCellValue("C$row", $b->nama_barang);
            $sheet->setCellValue("D$row", $b->kategori->nama_kategori ?? '-');
            $sheet->setCellValue("E$row", $kondisiLabel);
            $sheet->setCellValue("F$row", $b->jumlah);
            $sheet->setCellValue("G$row", $b->harga_satuan ?? 0);
            $sheet->setCellValue("H$row", $b->tanggal_masuk?->format('d/m/Y') ?? '-');

            $bgRow = $i % 2 === 0 ? 'FFFFFF' : $abu;
            $sheet->getStyle("A$row:H$row")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgRow]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $border]]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $kondisiStyle = match($b->kondisi) {
                'baik'            => ['bg' => 'DCFCE7', 'fg' => '166534'],
                'perlu_perbaikan' => ['bg' => 'FEF3C7', 'fg' => '92400E'],
                'rusak'           => ['bg' => 'FEE2E2', 'fg' => '991B1B'],
                default           => ['bg' => $bgRow,   'fg' => '374151'],
            };
            $sheet->getStyle("E$row")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $kondisiStyle['bg']]],
                'font'      => ['bold' => true, 'color' => ['rgb' => $kondisiStyle['fg']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . $merah));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G$row")->getNumberFormat()->setFormatCode('"Rp "#,##0');
            $sheet->getStyle("G$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("H$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        $widths = [5, 16, 32, 18, 18, 14, 18, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $sheet->freezePane('A6');
        $sheet->setAutoFilter("A5:H" . ($barangs->count() + 5));

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, "laporan-sarpras_{$slug}_" . date('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}