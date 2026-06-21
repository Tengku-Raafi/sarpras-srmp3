<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PeminjamanBarang;
use App\Models\PeminjamanItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanController extends Controller
{
    // ---------------------------------------------------------
    // PETUGAS & WAKIL KEPALA
    // ---------------------------------------------------------

    public function index(Request $request)
    {
        $query = PeminjamanBarang::with('peminjam', 'items.barang')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('peminjam', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
                    ->orWhere('nama_kegiatan', 'like', '%' . $request->search . '%')
                    ->orWhere('kode_peminjaman', 'like', '%' . $request->search . '%');
            });
        }

        $peminjamans = $query->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function show($id)
    {
        $peminjaman = PeminjamanBarang::with('items.barang', 'peminjam', 'konfirmator')
            ->findOrFail($id);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak,selesai',
        ]);

        $peminjaman = PeminjamanBarang::with('items.barang')->findOrFail($id);

        if (in_array($request->status, ['disetujui', 'ditolak']) && $peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus menunggu yang bisa dikonfirmasi.');
        }

        if ($request->status === 'selesai' && $peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Hanya peminjaman disetujui yang bisa diselesaikan.');
        }

        // Menggunakan DB Transaction untuk keamanan manipulasi stok barang
        DB::transaction(function () use ($request, $peminjaman) {
            if ($request->status === 'disetujui') {
                foreach ($peminjaman->items as $item) {
                    if ($item->barang->jumlah < $item->jumlah) {
                        throw new \Exception("Stok {$item->barang->nama_barang} tidak cukup. Tersedia: {$item->barang->jumlah}");
                    }
                    $item->barang->decrement('jumlah', $item->jumlah);
                }
            }

            if ($request->status === 'selesai') {
                foreach ($peminjaman->items as $item) {
                    $item->barang->increment('jumlah', $item->jumlah);
                }
            }

            $peminjaman->update([
                'status' => $request->status,
                'dikonfirmasi_oleh' => Auth::id(),
                'dikonfirmasi_at' => now(),
            ]);
        });

        $label = match ($request->status) {
            'disetujui' => 'disetujui',
            'ditolak' => 'ditolak',
            'selesai' => 'diselesaikan',
        };

        return back()->with('success', "Peminjaman berhasil {$label}.");
    }

    public function destroy($id)
    {
        PeminjamanBarang::findOrFail($id)->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $query = PeminjamanBarang::with(['peminjam', 'items.barang', 'konfirmator']);

        if (auth()->user()->role === 'guru') {
            $query->where('peminjam_id', auth()->id());
        }

        $peminjamans = $query
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peminjaman');

        $merah = 'C0392B'; $abu = 'F9FAFB'; $border = 'EAECF0';
        $cols  = ['A','B','C','D','E','F','G'];

        // ── Baris 1: Judul ──
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'LAPORAN DATA PEMINJAMAN BARANG — SRMP 3 PEKANBARU');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => $merah]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF5F5']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        // ── Baris 2: Info export ──
        $sheet->mergeCells('A2:G2');
        $statusLabel = $request->filled('status') ? 'Status: ' . ucfirst($request->status) : 'Semua Status';
        $sheet->setCellValue('A2', $statusLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // ── Baris 3: Ringkasan ──
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3',
            "Total: {$peminjamans->count()} peminjaman  |  " .
            "Menunggu: {$peminjamans->where('status','menunggu')->count()}  |  " .
            "Disetujui: {$peminjamans->where('status','disetujui')->count()}  |  " .
            "Selesai: {$peminjamans->where('status','selesai')->count()}  |  " .
            "Ditolak: {$peminjamans->where('status','ditolak')->count()}"
        );
        $sheet->getStyle('A3')->applyFromArray([
            'font'      => ['size' => 10, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(6);

        // ── Baris 5: Header kolom ──
        $headers = ['Kode Peminjaman','Nama Kegiatan','Peminjam','Tanggal Pinjam','Tanggal Kembali','Barang Dipinjam','Status'];
        foreach ($headers as $i => $h) {
            $col = $cols[$i];
            $sheet->setCellValue("{$col}5", $h);
            $sheet->getStyle("{$col}5")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $merah]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
            ]);
            $sheet->getRowDimension(5)->setRowHeight(20);
        }

        // ── Baris data ──
        $row = 6;
        foreach ($peminjamans as $i => $p) {
            $barangList = $p->items->map(fn($item) =>
                ($item->barang->kode_barang ?? '-') . ' — ' . ($item->barang->nama_barang ?? '-') . ' (' . $item->jumlah . ' unit)'
            )->implode('; ');

            $bg = $i % 2 === 0 ? 'FFFFFF' : $abu;
            $values = [
                'A' => $p->kode_peminjaman,
                'B' => $p->nama_kegiatan,
                'C' => $p->peminjam->name ?? '-',
                'D' => $p->tanggal_pinjam?->format('d/m/Y') ?? '-',
                'E' => $p->tanggal_kembali?->format('d/m/Y') ?? '-',
                'F' => $barangList,
                'G' => strtoupper($p->status),
            ];
            foreach ($values as $col => $val) {
                $sheet->setCellValue("{$col}{$row}", $val);
                $sheet->getStyle("{$col}{$row}")->applyFromArray([
                    'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $border]]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
            }
            $sheet->getRowDimension($row)->setRowHeight(18);
            $row++;
        }

        // ── Lebar kolom ──
        foreach (['A'=>18,'B'=>30,'C'=>22,'D'=>14,'E'=>14,'F'=>50,'G'=>14] as $col=>$w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // ── Freeze header ──
        $sheet->freezePane('A6');

        $filename = 'Peminjaman_Barang_SRMP3_' . date('Ymd_Hi') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportPdf(Request $request)
    {
        $query = PeminjamanBarang::with(['peminjam', 'items.barang', 'konfirmator']);

        if (auth()->user()->role === 'guru') {
            $query->where('peminjam_id', auth()->id());
        }

        $peminjamans = $query
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $filterStatus = $request->status;

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isLocalFileAccessEnabled' => true,
            'chroot' => public_path(),
            'defaultFont' => 'serif',
            'dpi' => 150,
            'isHtml5ParserEnabled' => true,
        ]);
        
        $pdf->loadView('peminjaman.pdf', compact('peminjamans', 'filterStatus'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('peminjaman-' . date('Ymd') . '.pdf');
    }

    // ---------------------------------------------------------
    // GURU
    // ---------------------------------------------------------

    public function indexGuru()
    {
        $peminjamans = PeminjamanBarang::with('items.barang')
            ->where('peminjam_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjaman.index-guru', compact('peminjamans'));
    }

    public function createGuru()
    {
        $barangs = Barang::where('kondisi', '!=', 'rusak')
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('peminjaman.create-guru', compact('barangs'));
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
            'barang_ids' => 'required|array|min:1',
            'barang_ids.*' => 'required|exists:barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        // Cek ketersediaan stok terlebih dahulu
        foreach ($request->barang_ids as $i => $barang_id) {
            $barang = Barang::findOrFail($barang_id);
            if ($barang->jumlah < $request->jumlah[$i]) {
                return back()->withInput()->withErrors([
                    'barang_ids' => "Stok {$barang->nama_barang} tidak cukup. Tersedia: {$barang->jumlah}"
                ]);
            }
        }

        // Menggunakan DB Transaction untuk memastikan peminjaman dan item tersimpan bersamaan
        DB::transaction(function () use ($request) {
            $peminjaman = PeminjamanBarang::create([
                'kode_peminjaman' => PeminjamanBarang::generateKode(),
                'peminjam_id' => Auth::id(),
                'nama_kegiatan' => $request->nama_kegiatan,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'catatan' => $request->catatan,
                'status' => 'menunggu',
            ]);

            foreach ($request->barang_ids as $i => $barang_id) {
                PeminjamanItem::create([
                    'peminjaman_id' => $peminjaman->id,
                    'barang_id' => $barang_id,
                    'jumlah' => $request->jumlah[$i],
                ]);
            }
        });

        return redirect()
            ->route('peminjaman-barang.index')
            ->with('success', 'Permohonan peminjaman berhasil diajukan. Menunggu konfirmasi petugas.');
    }

    public function showGuru($id)
    {
        $peminjaman = PeminjamanBarang::with('items.barang', 'konfirmator')
            ->where('peminjam_id', Auth::id())
            ->findOrFail($id);

        return view('peminjaman.show-guru', compact('peminjaman'));
    }

    public function destroyGuru($id)
    {
        $peminjaman = PeminjamanBarang::where('peminjam_id', Auth::id())
            ->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Hanya peminjaman berstatus menunggu yang bisa dibatalkan.');
        }

        $peminjaman->update(['status' => 'batal']);

        return redirect()
            ->route('peminjaman-barang.index')
            ->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    public function exportPdfSingle($id)
    {
        $peminjaman = PeminjamanBarang::with(['peminjam', 'items.barang', 'konfirmator'])
            ->findOrFail($id);

        // Cegah IDOR: guru hanya boleh mengunduh PDF peminjaman miliknya sendiri.
        if (auth()->user()->role === 'guru' && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isLocalFileAccessEnabled' => true,
            'chroot' => public_path(),
            'defaultFont' => 'serif',
            'dpi' => 150,
            'isHtml5ParserEnabled' => true,
        ]);
        
        $pdf->loadView('peminjaman.pdf-single', compact('peminjaman'));
        $pdf->setPaper('a4', 'portrait');

        $filename = 'surat-peminjaman-' . $peminjaman->kode_peminjaman . '.pdf';

        return $pdf->download($filename);
    }
}