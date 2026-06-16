<?php

namespace App\Http\Controllers;

use App\Models\{Barang, LaporanKerusakan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class LaporanKerusakanController extends Controller
{
    // ---------------------------------------------------------
    // HELPER — Upload & Delete via Laravel Storage lokal
    // ---------------------------------------------------------

    private function uploadFoto($file, string $folder): string
    {
        return $file->store("laporan/{$folder}", 'public');
    }

    private function deleteFoto(?string $path): void
    {
        if (!$path) return;
        if (str_starts_with($path, 'http')) return; // skip URL Cloudinary lama
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    // ---------------------------------------------------------
    // PETUGAS SARPRAS — Lihat, Edit, Update Status, Hapus
    // ---------------------------------------------------------

    public function index(Request $request)
    {
        $query = LaporanKerusakan::with(['barang', 'pelapor', 'konfirmator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('barang', fn($q) =>
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
            );
        }

        return view('laporan-kerusakan.index', [
            'laporans' => $query->latest()->paginate(10)->withQueryString()
        ]);
    }

    public function show($id)
    {
        return view('laporan-kerusakan.show', [
            'laporan' => LaporanKerusakan::with(['barang', 'pelapor', 'konfirmator'])->findOrFail($id)
        ]);
    }

    public function edit($id)
    {
        return view('laporan-kerusakan.edit', [
            'laporan' => LaporanKerusakan::findOrFail($id),
            'barangs' => Barang::orderBy('nama_barang')->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $laporan = LaporanKerusakan::findOrFail($id);
        $data = $this->validateLaporan($request);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($laporan->foto);
            $data['foto'] = $this->uploadFoto($request->file('foto'), 'kerusakan');
        }

        $laporan->update($data);

        return redirect()->route('laporan-kerusakan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = LaporanKerusakan::findOrFail($id);

        $this->deleteFoto($laporan->foto);
        $this->deleteFoto($laporan->foto_perbaikan);

        $laporan->delete();

        return redirect()->route('laporan-kerusakan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai,ditunda,ditolak',
            'catatan_petugas' => 'nullable|string',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);

        if (!in_array($laporan->status, ['menunggu', 'diproses', 'ditunda'])) {
            return back()->with('error', 'Status laporan ini tidak bisa diubah lagi.');
        }

        $laporan->update([
            'status'           => $request->status,
            'catatan_petugas'  => $request->catatan_petugas,
            'dikonfirmasi_oleh'=> Auth::id(),
            'dikonfirmasi_at'  => now(),
            'tanggal_selesai'  => $request->status === 'selesai'
                ? now()->toDateString()
                : $laporan->tanggal_selesai,
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    // ---------------------------------------------------------
    // KONFIRMASI — Petugas & Wakil Kepala
    // ---------------------------------------------------------

    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:diproses,ditolak',
            'catatan_petugas' => 'nullable|string',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);

        if ($laporan->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah dikonfirmasi sebelumnya.');
        }

        $laporan->update([
            'status'           => $request->status,
            'catatan_petugas'  => $request->catatan_petugas,
            'dikonfirmasi_oleh'=> Auth::id(),
            'dikonfirmasi_at'  => now(),
        ]);

        $label = $request->status === 'diproses' ? 'disetujui dan sedang diproses' : 'ditolak';
        return back()->with('success', "Laporan berhasil {$label}.");
    }

    // ---------------------------------------------------------
    // SELESAI — Upload Foto Bukti Perbaikan
    // ---------------------------------------------------------

    public function selesai(Request $request, $id)
    {
        $request->validate([
            'foto_perbaikan'  => 'required|image|max:2048',
            'catatan_petugas' => 'nullable|string',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);

        if (!in_array($laporan->status, ['diproses', 'ditunda'])) {
            return back()->with('error', 'Hanya laporan berstatus diproses/ditunda yang bisa diselesaikan.');
        }

        $this->deleteFoto($laporan->foto_perbaikan);
        $fotoPerbaikan = $this->uploadFoto($request->file('foto_perbaikan'), 'perbaikan');

        $laporan->update([
            'status'           => 'selesai',
            'foto_perbaikan'   => $fotoPerbaikan,
            'catatan_petugas'  => $request->catatan_petugas ?? $laporan->catatan_petugas,
            'dikonfirmasi_oleh'=> Auth::id(),
            'dikonfirmasi_at'  => now(),
            'tanggal_selesai'  => now()->toDateString(),
        ]);

        return back()->with('success', 'Laporan berhasil diselesaikan. Foto bukti perbaikan tersimpan.');
    }

    // ---------------------------------------------------------
    // EXPORT
    // ---------------------------------------------------------

    public function exportExcel(Request $request)
    {
        $laporans = LaporanKerusakan::with(['barang', 'pelapor', 'konfirmator'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kerusakan');

        $merah = 'C0392B';
        $abu   = 'F9FAFB';
        $border= 'EAECF0';
        $cols  = ['A','B','C','D','E','F','G','H','I','J','K'];

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'LAPORAN KERUSAKAN BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold'=>true,'size'=>13,'color'=>['rgb'=>$merah]],
            'alignment' => ['horizontal'=>Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'FFF5F5']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells('A2:K2');
        $filterLabel = $request->filled('status') ? 'Status: '.ucfirst($request->status) : 'Semua Status';
        $sheet->setCellValue('A2', $filterLabel.'     |     Tanggal Export: '.date('d/m/Y H:i').' WIB');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['size'=>10,'color'=>['rgb'=>'6B7280']],
            'alignment' => ['horizontal'=>Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->mergeCells('A3:K3');
        $sheet->setCellValue('A3',
            "Total: {$laporans->count()}  |  Menunggu: {$laporans->where('status','menunggu')->count()}  |  ".
            "Diproses: {$laporans->where('status','diproses')->count()}  |  ".
            "Selesai: {$laporans->where('status','selesai')->count()}  |  ".
            "Ditolak: {$laporans->where('status','ditolak')->count()}"
        );
        $sheet->getStyle('A3')->applyFromArray([
            'font'      => ['size'=>10,'bold'=>true],
            'alignment' => ['horizontal'=>Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>'F3F4F6']],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(6);

        $headers = ['No','Kode Laporan','Nama Barang','Pelapor','Deskripsi Kerusakan',
                    'Jml Rusak','Status','Tgl Lapor','Dikonfirmasi Oleh','Tgl Konfirmasi','Tgl Selesai'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i].'5', $h);
        }
        $sheet->getStyle('A5:K5')->applyFromArray([
            'font'      => ['bold'=>true,'color'=>['rgb'=>'FFFFFF'],'size'=>11],
            'fill'      => ['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>$merah]],
            'alignment' => ['horizontal'=>Alignment::HORIZONTAL_CENTER,'vertical'=>Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders'=>['borderStyle'=>Border::BORDER_THIN,'color'=>['rgb'=>'922B21']]],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(22);

        $statusColor = [
            'menunggu' => ['bg'=>'FEF9C3','fg'=>'854D0E'],
            'diproses' => ['bg'=>'DBEAFE','fg'=>'1E40AF'],
            'selesai'  => ['bg'=>'DCFCE7','fg'=>'166534'],
            'ditolak'  => ['bg'=>'FEE2E2','fg'=>'991B1B'],
            'ditunda'  => ['bg'=>'F3F4F6','fg'=>'6B7280'],
        ];

        foreach ($laporans as $i => $l) {
            $row   = $i + 6;
            $bgRow = $i % 2 === 0 ? 'FFFFFF' : $abu;

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $l->kode_laporan);
            $sheet->setCellValue("C$row", $l->barang->nama_barang ?? '-');
            $sheet->setCellValue("D$row", $l->pelapor->name ?? '-');
            $sheet->setCellValue("E$row", $l->deskripsi_kerusakan);
            $sheet->setCellValue("F$row", $l->jumlah_rusak);
            $sheet->setCellValue("G$row", ucfirst($l->status));
            $sheet->setCellValue("H$row", $l->tanggal_lapor?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("I$row", $l->konfirmator->name ?? '-');
            $sheet->setCellValue("J$row", $l->dikonfirmasi_at?->format('d/m/Y H:i') ?? '-');
            $sheet->setCellValue("K$row", $l->tanggal_selesai?->format('d/m/Y') ?? '-');

            $sheet->getStyle("A$row:K$row")->applyFromArray([
                'fill'      => ['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>$bgRow]],
                'borders'   => ['allBorders'=>['borderStyle'=>Border::BORDER_THIN,'color'=>['rgb'=>$border]]],
                'alignment' => ['vertical'=>Alignment::VERTICAL_CENTER],
            ]);

            $sc = $statusColor[$l->status] ?? ['bg'=>'F3F4F6','fg'=>'6B7280'];
            $sheet->getStyle("G$row")->applyFromArray([
                'fill'      => ['fillType'=>Fill::FILL_SOLID,'startColor'=>['rgb'=>$sc['bg']]],
                'font'      => ['bold'=>true,'color'=>['rgb'=>$sc['fg']]],
                'alignment' => ['horizontal'=>Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF'.$merah));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("K$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        $widths = [5,16,24,18,36,10,12,13,18,18,13];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $sheet->freezePane('A6');
        $lastRow = $laporans->count() + 5;
        $sheet->setAutoFilter("A5:K$lastRow");

        $writer = new Xlsx($spreadsheet);
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'laporan-kerusakan-'.date('Ymd').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $laporans     = LaporanKerusakan::with(['barang','pelapor','konfirmator'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();
        $filterStatus = $request->status;

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled'          => true,
            'isLocalFileAccessEnabled' => true,
            'chroot'                   => public_path(),
            'defaultFont'              => 'serif',
            'dpi'                      => 150,
            'isHtml5ParserEnabled'     => true,
        ]);
        $pdf->loadView('laporan-kerusakan.pdf', compact('laporans','filterStatus'));
        $pdf->setPaper('a4','portrait');

        return $pdf->download('laporan-kerusakan-'.date('Ymd').'.pdf');
    }

    public function exportPdfSingle($id)
    {
        $laporan = LaporanKerusakan::with(['barang','pelapor','konfirmator'])->findOrFail($id);

        // Cegah IDOR: guru hanya boleh mengunduh PDF laporan miliknya sendiri.
        if (auth()->user()->role === 'guru' && $laporan->pelapor_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled'          => true,
            'isLocalFileAccessEnabled' => true,
            'chroot'                   => public_path(),
            'defaultFont'              => 'serif',
            'dpi'                      => 150,
            'isHtml5ParserEnabled'     => true,
        ]);
        $pdf->loadView('laporan-kerusakan.pdf-single', compact('laporan'));
        $pdf->setPaper('a4','portrait');

        return $pdf->download('laporan-kerusakan-'.$laporan->kode_laporan.'.pdf');
    }

    // ---------------------------------------------------------
    // GURU
    // ---------------------------------------------------------

    public function indexGuru()
    {
        return view('laporan-kerusakan.index-guru', [
            'laporans' => LaporanKerusakan::with(['barang','konfirmator'])
                ->where('pelapor_id', Auth::id())
                ->latest()->paginate(10)
        ]);
    }

    public function createGuru()
    {
        return view('laporan-kerusakan.create-guru', [
            'barangs' => Barang::orderBy('nama_barang')->get()
        ]);
    }

    public function storeGuru(Request $request)
    {
        $data = $this->validateLaporan($request);
        $data['kode_laporan']  = LaporanKerusakan::generateKode();
        $data['pelapor_id']    = Auth::id();
        $data['tanggal_lapor'] = now()->toDateString();
        $data['status']        = 'menunggu';

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFoto($request->file('foto'), 'kerusakan');
        }

        LaporanKerusakan::create($data);

        return redirect()->route('pengajuan-laporan.index')
            ->with('success', 'Laporan berhasil diajukan. Menunggu konfirmasi petugas.');
    }

    public function showGuru($id)
    {
        return view('laporan-kerusakan.show-guru', [
            'laporan' => LaporanKerusakan::with(['barang','konfirmator'])
                ->where('pelapor_id', Auth::id())
                ->findOrFail($id)
        ]);
    }

    public function editGuru($id)
    {
        return view('laporan-kerusakan.edit-guru', [
            'laporan' => LaporanKerusakan::where('pelapor_id', Auth::id())
                ->where('status','menunggu')->findOrFail($id),
            'barangs' => Barang::orderBy('nama_barang')->get()
        ]);
    }

    public function updateGuru(Request $request, $id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        $data = $this->validateLaporan($request);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($laporan->foto);
            $data['foto'] = $this->uploadFoto($request->file('foto'), 'kerusakan');
        }

        $laporan->update($data);

        return redirect()->route('pengajuan-laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroyGuru($id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        $this->deleteFoto($laporan->foto);
        $laporan->delete();

        return redirect()->route('pengajuan-laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // ---------------------------------------------------------
    // WAKIL KEPALA
    // ---------------------------------------------------------

    public function indexWakil(Request $request)
    {
        $query = LaporanKerusakan::with(['barang','pelapor','konfirmator']);

        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->whereHas('barang', fn($q) =>
                $q->where('nama_barang','like','%'.$request->search.'%')
            );
        }

        return view('laporan-kerusakan.index-wakil', [
            'laporans' => $query->latest()->paginate(10)->withQueryString()
        ]);
    }

    public function showWakil($id)
    {
        return view('laporan-kerusakan.show-wakil', [
            'laporan' => LaporanKerusakan::with(['barang','pelapor','konfirmator'])->findOrFail($id)
        ]);
    }

    // ---------------------------------------------------------
    // PRIVATE
    // ---------------------------------------------------------

    private function validateLaporan(Request $request): array
    {
        return $request->validate([
            'barang_id'           => 'required|exists:barangs,id',
            'deskripsi_kerusakan' => 'required|string',
            'jumlah_rusak'        => 'required|integer|min:1',
            'foto'                => 'nullable|image|max:2048',
        ]);
    }
}