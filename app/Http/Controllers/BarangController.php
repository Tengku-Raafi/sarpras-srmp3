<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori')
            ->orderBy('created_at', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

        $kategoriAktif = null;
        if ($request->filled('kategori')) {
            $kategoriAktif = Kategori::find($request->kategori);
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($s) => $s
                ->where('nama_barang', 'like', "%$q%")
                ->orWhere('kode_barang', 'like', "%$q%")
            );
        }

        $barangs   = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('Barang.index', compact('barangs', 'kategoris', 'kategoriAktif'));
    }

    public function create(Request $request)
    {
        $kategoris     = Kategori::orderBy('nama_kategori')->get();
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        return view('Barang.create', compact('kategoris', 'kategoriAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori_id'   => 'required|exists:kategoris,id',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|in:baik,perlu_perbaikan,rusak',
            'tanggal_masuk' => 'required|date',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'merek'         => 'nullable|string|max:100',
            'nomor_seri'    => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string',
        ]);

        $data['kode_barang'] = Barang::generateKode();
        Barang::create($data);

        return redirect()
            ->route('barang.index', ['kategori' => $data['kategori_id']])
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $barang = Barang::with([
            'kategori',
            'laporanKerusakan',
            'pengadaan' => fn($q) => $q->with('ruangan')->where('status', 'selesai')->latest(),
        ])->findOrFail($id);

        return view('Barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang    = Barang::findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('Barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $data = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori_id'   => 'required|exists:kategoris,id',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|in:baik,perlu_perbaikan,rusak',
            'tanggal_masuk' => 'nullable|date',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'merek'         => 'nullable|string|max:100',
            'nomor_seri'    => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string',
        ]);

        $barang->update($data);

        return redirect()
            ->route('barang.show', $barang->id)
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang     = Barang::findOrFail($id);
        $kategoriId = $barang->kategori_id;
        $barang->delete();

        return redirect()
            ->route('barang.index', ['kategori' => $kategoriId])
            ->with('success', 'Barang berhasil dihapus.');
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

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
            $row   = $i + 6;
            $bgRow = $i % 2 === 0 ? 'FFFFFF' : $abu;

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
        $namaFile = "barang_{$slug}_" . date('Ymd') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // ── EXPORT PDF ────────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Barang.pdf', compact('barangs', 'kategoriAktif'))
                  ->setPaper('a4', 'landscape');

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("barang_{$slug}_" . date('Ymd') . '.pdf');
    }
}