<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengadaanBarang::with('kategori', 'barang', 'ruangan')
            ->orderBy('created_at', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%'.$request->search.'%')
                  ->orWhereHas('barang', fn($q2) =>
                      $q2->where('nama_barang', 'like', '%'.$request->search.'%')
                  );
            });
        }

        $pengadaans = $query->paginate(10)->withQueryString();

        return view('Pengadaan.index', compact('pengadaans'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $ruangans  = Ruangan::orderBy('nama_ruangan')->get();
        return view('Pengadaan.create', compact('kategoris', 'ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'       => 'required|exists:kategoris,id',
            'barang_id'         => 'required|exists:barangs,id',
            'ruangan_id'        => 'required|exists:ruangans,id',
            'jumlah'            => 'required|integer|min:1',
            'tanggal_pengadaan' => 'required|date',
            'keterangan'        => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->jumlah < $request->jumlah) {
            return back()->withInput()->withErrors([
                'jumlah' => "Stok {$barang->nama_barang} tidak cukup. Tersedia: {$barang->jumlah}"
            ]);
        }

        PengadaanBarang::create([
            'kode_pengadaan'    => PengadaanBarang::generateKode(),
            'barang_id'         => $request->barang_id,
            'nama_barang'       => $barang->nama_barang,
            'kategori_id'       => $request->kategori_id,
            'ruangan_id'        => $request->ruangan_id,
            'jumlah'            => $request->jumlah,
            'tanggal_pengadaan' => $request->tanggal_pengadaan,
            'keterangan'        => $request->keterangan,
            'status'            => 'diajukan',
        ]);

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil diajukan.');
    }

    public function show($id)
    {
        $pengadaan = PengadaanBarang::with('kategori', 'barang', 'ruangan')->findOrFail($id);
        return view('Pengadaan.show', compact('pengadaan'));
    }

    public function edit($id)
    {
        $pengadaan = PengadaanBarang::with('barang')->findOrFail($id);

        if ($pengadaan->status !== 'diajukan') {
            return redirect()->route('pengadaan.show', $id)
                ->with('error', 'Pengadaan yang sudah diproses tidak dapat diedit.');
        }

        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $ruangans  = Ruangan::orderBy('nama_ruangan')->get();
        $barangs   = $pengadaan->kategori_id
            ? Barang::where('kategori_id', $pengadaan->kategori_id)->where('jumlah', '>', 0)->get()
            : collect();

        return view('Pengadaan.edit', compact('pengadaan', 'kategoris', 'barangs', 'ruangans'));
    }

    public function update(Request $request, $id)
    {
        $pengadaan = PengadaanBarang::findOrFail($id);

        if ($pengadaan->status !== 'diajukan') {
            return redirect()->route('pengadaan.show', $id)
                ->with('error', 'Pengadaan yang sudah diproses tidak dapat diedit.');
        }

        $request->validate([
            'kategori_id'       => 'required|exists:kategoris,id',
            'barang_id'         => 'required|exists:barangs,id',
            'ruangan_id'        => 'required|exists:ruangans,id',
            'jumlah'            => 'required|integer|min:1',
            'tanggal_pengadaan' => 'required|date',
            'keterangan'        => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->jumlah < $request->jumlah) {
            return back()->withInput()->withErrors([
                'jumlah' => "Stok {$barang->nama_barang} tidak cukup. Tersedia: {$barang->jumlah}"
            ]);
        }

        $pengadaan->update([
            'barang_id'         => $request->barang_id,
            'nama_barang'       => $barang->nama_barang,
            'kategori_id'       => $request->kategori_id,
            'ruangan_id'        => $request->ruangan_id,
            'jumlah'            => $request->jumlah,
            'tanggal_pengadaan' => $request->tanggal_pengadaan,
            'keterangan'        => $request->keterangan,
        ]);

        return redirect()->route('pengadaan.show', $pengadaan->id)
            ->with('success', 'Pengadaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengadaan = PengadaanBarang::findOrFail($id);

        // Pengadaan yang sudah SELESAI tidak boleh dihapus.
        // Menghapus data distribusi yang sudah selesai akan menghilangkan
        // riwayat barang di ruangan, padahal barangnya masih ada secara fisik.
        if ($pengadaan->status === 'selesai') {
            return back()->with('error',
                'Pengadaan yang sudah selesai tidak dapat dihapus karena merupakan ' .
                'riwayat distribusi barang ke ruangan. Jika barang dipindahkan atau ' .
                'ditarik kembali, gunakan fitur pengelolaan barang.'
            );
        }

        // Pengadaan yang sudah DIPROSES: kembalikan stok karena sudah dikurangi saat diterima.
        if ($pengadaan->status === 'diproses' && $pengadaan->barang_id) {
            DB::transaction(function () use ($pengadaan) {
                $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                if ($barang) {
                    $barang->increment('jumlah', $pengadaan->jumlah);
                }
                $pengadaan->delete();
            });

            return redirect()->route('pengadaan.index')
                ->with('success',
                    'Pengadaan dihapus. Stok ' .
                    ($pengadaan->barang->nama_barang ?? 'barang') .
                    ' telah dikembalikan sebanyak ' . $pengadaan->jumlah . ' unit.'
                );
        }

        // Status diajukan / dibatalkan: hapus langsung, tidak ada stok yang perlu dikembalikan.
        $pengadaan->delete();

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil dihapus.');
    }

    // ── UPDATE STATUS ─────────────────────────────────────────
    public function updateStatus(Request $request, $id)
    {
        $pengadaan = PengadaanBarang::with('barang')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:diproses,selesai,dibatalkan',
        ]);

        // Alur: diajukan → diproses (stok dikurangi saat diterima)
        //        diajukan → dibatalkan (stok tidak tersentuh)
        //        diproses → selesai   (stok sudah dikurangi, tidak berubah lagi)
        //        diproses → dibatalkan (stok dikembalikan)
        $allowed = [
            'diajukan' => ['diproses', 'dibatalkan'],
            'diproses' => ['selesai', 'dibatalkan'],
        ];

        if (!isset($allowed[$pengadaan->status]) ||
            !in_array($request->status, $allowed[$pengadaan->status])) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        $statusSebelum = $pengadaan->status;

        try {
            DB::transaction(function () use ($request, $pengadaan, $statusSebelum) {
                // ── DITERIMA: cek & kurangi stok (komitmen distribusi) ──
                if ($request->status === 'diproses' && $pengadaan->barang_id) {
                    $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                    if (!$barang) {
                        throw new \RuntimeException('Barang terkait tidak ditemukan.');
                    }
                    if ($barang->jumlah < $pengadaan->jumlah) {
                        throw new \RuntimeException(
                            "Stok {$barang->nama_barang} tidak cukup untuk diterima. " .
                            "Tersedia: {$barang->jumlah}, dibutuhkan: {$pengadaan->jumlah}."
                        );
                    }
                    $barang->decrement('jumlah', $pengadaan->jumlah);
                }

                // ── SELESAI: stok sudah dikurangi saat diterima, tidak disentuh lagi ──

                // ── DIBATALKAN: kembalikan stok jika sebelumnya sudah diterima ──
                if ($request->status === 'dibatalkan'
                    && $statusSebelum === 'diproses'
                    && $pengadaan->barang_id) {
                    $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                    if ($barang) {
                        $barang->increment('jumlah', $pengadaan->jumlah);
                    }
                }

                $pengadaan->update(['status' => $request->status]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = match($request->status) {
            'diproses'   => 'Pengadaan diterima. Stok barang telah dikurangi.',
            'selesai'    => 'Pengadaan selesai. Barang telah didistribusikan ke ruangan.',
            'dibatalkan' => $statusSebelum === 'diproses'
                            ? 'Pengadaan dibatalkan. Stok barang telah dikembalikan.'
                            : 'Pengadaan dibatalkan.',
            default      => 'Status berhasil diperbarui.',
        };

        return back()->with('success', $pesan);
    }

    // ── AJAX: barang by kategori ───────────────────────────────
    public function barangByKategori($kategori_id)
    {
        $barangs = Barang::where('kategori_id', $kategori_id)
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'kode_barang', 'jumlah']);

        return response()->json($barangs);
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    public function exportExcel()
    {
        $pengadaans = PengadaanBarang::with('kategori', 'barang', 'ruangan')->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengadaan Barang');

        $merah  = 'C0392B';
        $abu    = 'F9FAFB';
        $border = 'EAECF0';
        $cols   = ['A','B','C','D','E','F','G','H'];

        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'LAPORAN PENGADAAN BARANG — SRMP 3 PEKANBARU');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => $merah]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF5F5']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2',
            'Export: '.date('d/m/Y H:i').' WIB  |  Total: '.$pengadaans->count().' pengadaan  |  '.
            'Diajukan: '.$pengadaans->where('status','diajukan')->count().
            '  Diproses: '.$pengadaans->where('status','diproses')->count().
            '  Selesai: '.$pengadaans->where('status','selesai')->count().
            '  Dibatalkan: '.$pengadaans->where('status','dibatalkan')->count()
        );
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->getRowDimension(3)->setRowHeight(6);

        $headers = ['No','Kode','Nama Barang','Kategori/Mitra','Ruangan Tujuan','Jumlah','Tgl Pengadaan','Status'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i].'4', $h);
        }
        $sheet->getStyle('A4:H4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $merah]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '922B21']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(22);

        $statusColors = [
            'diajukan'   => ['bg' => 'FEF3C7', 'fg' => '92400E'],
            'diproses'   => ['bg' => 'DBEAFE', 'fg' => '1D4ED8'],
            'selesai'    => ['bg' => 'DCFCE7', 'fg' => '166534'],
            'dibatalkan' => ['bg' => 'FEE2E2', 'fg' => '991B1B'],
        ];

        foreach ($pengadaans as $i => $p) {
            $row   = $i + 5;
            $bgRow = $i % 2 === 0 ? 'FFFFFF' : $abu;

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $p->kode_pengadaan);
            $sheet->setCellValue("C$row", $p->nama_barang);
            $sheet->setCellValue("D$row", $p->kategori->nama_kategori ?? '-');
            $sheet->setCellValue("E$row", $p->ruangan->nama_ruangan ?? '-');
            $sheet->setCellValue("F$row", $p->jumlah);
            $sheet->setCellValue("G$row", $p->tanggal_pengadaan?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("H$row", ucfirst($p->status));

            $sheet->getStyle("A$row:H$row")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgRow]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $border]]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF'.$merah));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sc = $statusColors[$p->status] ?? ['bg' => $bgRow, 'fg' => '374151'];
            $sheet->getStyle("H$row")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $sc['bg']]],
                'font' => ['bold' => true, 'color' => ['rgb' => $sc['fg']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        $widths = [5, 16, 28, 16, 20, 10, 14, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $sheet->freezePane('A5');
        $sheet->setAutoFilter('A4:H'.($pengadaans->count() + 4));

        $writer = new Xlsx($spreadsheet);
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'pengadaan_'.date('Ymd').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}