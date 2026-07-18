<?php

namespace App\Http\Controllers;

use App\Models\{Barang, BarangLabel, LaporanKerusakan, PengadaanBarang, Ruangan, SchoolSetting, User};
use App\Support\LaporanKerusakanExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
    // HELPER — Sinkronisasi kondisi unit dari status laporan
    // ---------------------------------------------------------
    // Titik penghubung antara "laporan kerusakan" dan "data master barang".
    // Begitu petugas MENGESAHKAN status laporan (bukan cuma guru lapor),
    // kondisi unit (barang_labels) ikut ter-update, lalu kondisi induk
    // barang disinkronkan ke kondisi terburuk semua unitnya.
    // Kalau laporan nggak nempel ke unit spesifik (barang_label_id kosong,
    // misal laporan lama sebelum fitur ini ada), nggak ada yang disentuh.
    private function syncKondisiUnit(LaporanKerusakan $laporan, ?string $kondisiUnit): void
    {
        if (!$kondisiUnit || !$laporan->barang_label_id) {
            return;
        }

        $label = BarangLabel::find($laporan->barang_label_id);
        if (!$label) return;

        $label->update(['kondisi' => $kondisiUnit]);
        $label->barang?->recalcKondisiFromLabels();
    }

    // Pemetaan status laporan -> kondisi unit yang seharusnya.
    // diproses/ditunda : petugas sudah mengakui ini benar rusak & sedang ditangani -> perlu_perbaikan
    // selesai          : sudah diperbaiki -> baik
    // ditolak          : laporan dianggap tidak valid -> unit dianggap tetap baik
    private function kondisiUntukStatus(string $status): ?string
    {
        return match ($status) {
            'diproses', 'ditunda' => 'perlu_perbaikan',
            'selesai', 'ditolak'  => 'baik',
            default               => null,
        };
    }

    // ---------------------------------------------------------
    // AJAX — Cascading Ruangan -> Barang -> Label (dipakai guru)
    // ---------------------------------------------------------

    // Barang yang PERNAH didistribusikan (pengadaan status selesai) ke
    // ruangan tsb. Ini yang mencegah guru asal pilih barang yang nggak
    // ada hubungannya sama ruangan yang dia laporkan.
    public function barangByRuangan($ruanganId)
    {
        $barangs = Barang::whereHas('pengadaan', function ($q) use ($ruanganId) {
                $q->where('ruangan_id', $ruanganId)->where('status', 'selesai');
            })
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'kode_barang']);

        return response()->json($barangs);
    }

    // Unit/label dari barang tsb yang masih masuk akal untuk dilaporkan
    // (yang sudah berstatus 'rusak' nggak perlu dilaporkan ulang), DAN
    // yang beneran ada di ruangan yang dipilih guru — bukan semua unit
    // barang itu di seluruh sekolah.
    public function labelsByBarang($barangId, $ruanganId)
    {
        $labels = BarangLabel::where('barang_id', $barangId)
            ->where('ruangan_id', $ruanganId)
            ->where('kondisi', '!=', 'rusak')
            ->orderBy('urutan')
            ->get(['id', 'kode_label', 'kondisi', 'urutan']);

        return response()->json($labels);
    }

    // ---------------------------------------------------------
    // PETUGAS SARPRAS — Lihat, Edit, Update Status, Hapus
    // ---------------------------------------------------------

    public function index(Request $request)
    {
        $query = LaporanKerusakan::with(['barang', 'ruangan', 'barangLabel', 'pelapor', 'konfirmator']);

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
            'laporan' => LaporanKerusakan::with(['barang', 'ruangan', 'barangLabel', 'pelapor', 'konfirmator'])->findOrFail($id)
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

        // Laporan yang sudah pernah diproses petugas (statusnya bukan lagi
        // 'menunggu') sudah ikut mengubah kondisi unit (barang_labels.kondisi)
        // lewat syncKondisiUnit(). Kalau row-nya dihapus di titik ini, kondisi
        // unit itu nyangkut permanen tanpa ada laporan yang menjelaskan
        // kenapa — mirip alasan pengadaan 'selesai' tidak boleh dihapus.
        // Kalau statusnya salah, ubah statusnya lagi lewat updateStatus/
        // konfirmasi, jangan hapus laporannya.
        if ($laporan->status !== 'menunggu') {
            return back()->with('error',
                'Laporan yang sudah diproses tidak dapat dihapus karena sudah ' .
                'memengaruhi kondisi unit barang. Jika status salah, ubah ' .
                'statusnya lewat menu konfirmasi, bukan menghapus laporan.'
            );
        }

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

        // Status 'selesai' lewat rute ini (bukan lewat selesai() dengan foto
        // bukti) tetap perlu sinkron kondisi supaya konsisten.
        $this->syncKondisiUnit($laporan, $this->kondisiUntukStatus($request->status));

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

        // Baru di sini kondisi unit betulan berubah — begitu petugas
        // MENGESAHKAN laporan itu valid ('diproses'), bukan cuma karena
        // guru bilang rusak. Kalau 'ditolak', unit dianggap tetap baik.
        $this->syncKondisiUnit($laporan, $this->kondisiUntukStatus($request->status));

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

        // Sudah diperbaiki -> unit balik ke kondisi baik, lalu kondisi induk
        // barang ikut disinkronkan (bisa saja masih ada unit lain yang rusak).
        $this->syncKondisiUnit($laporan, 'baik');

        return back()->with('success', 'Laporan berhasil diselesaikan. Foto bukti perbaikan tersimpan.');
    }

    // ---------------------------------------------------------
    // EXPORT
    // ---------------------------------------------------------

    // ── EXPORT EXCEL ──────────────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\LaporanKerusakanExcelBuilder.
    public function exportExcel(Request $request)
    {
        $laporans = LaporanKerusakan::with(['barang', 'ruangan', 'pelapor', 'konfirmator'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();

        $spreadsheet = LaporanKerusakanExcelBuilder::dataTable($laporans, $request->status);
        $writer      = new Xlsx($spreadsheet);

        $slug     = $request->filled('status') ? $request->status : 'semua';
        $namaFile = "laporan-kerusakan_{$slug}_" . date('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $laporans     = LaporanKerusakan::with(['barang','ruangan','pelapor','konfirmator'])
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
        $laporan = LaporanKerusakan::with(['barang','ruangan','barangLabel','pelapor','konfirmator'])->findOrFail($id);

        // Cegah IDOR: guru hanya boleh mengunduh PDF laporan miliknya sendiri.
        if (auth()->user()->isPemohon() && $laporan->pelapor_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        $schoolSetting  = SchoolSetting::get();
        $petugasSarpras = User::firstPetugasSarpras();

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled'          => true,
            'isLocalFileAccessEnabled' => true,
            'chroot'                   => public_path(),
            'defaultFont'              => 'serif',
            'dpi'                      => 150,
            'isHtml5ParserEnabled'     => true,
        ]);
        $pdf->loadView('laporan-kerusakan.pdf-single', compact('laporan', 'schoolSetting', 'petugasSarpras'));
        $pdf->setPaper('a4','portrait');

        return $pdf->download('laporan-kerusakan-'.$laporan->kode_laporan.'.pdf');
    }

    // ---------------------------------------------------------
    // GURU
    // ---------------------------------------------------------

    public function indexGuru()
    {
        return view('laporan-kerusakan.index-guru', [
            'laporans' => LaporanKerusakan::with(['barang','ruangan','konfirmator'])
                ->where('pelapor_id', Auth::id())
                ->latest()->paginate(10)
        ]);
    }

    public function createGuru()
    {
        return view('laporan-kerusakan.create-guru', [
            'ruangans' => Ruangan::orderBy('nama_ruangan')->get(),
        ]);
    }

    public function storeGuru(Request $request)
    {
        $data = $this->validateLaporanGuru($request);

        $fotoPath = $request->hasFile('foto')
            ? $this->uploadFoto($request->file('foto'), 'kerusakan')
            : null;

        // Satu unit rusak = satu baris laporan, supaya tiap laporan selalu
        // merujuk ke 1 unit yang jelas (tidak ada "jumlah rusak" yang
        // ngambang tanpa tau unit mana saja yang dimaksud).
        // Dibungkus transaction: kalau salah satu insert gagal di tengah
        // jalan, semua yang sudah sempat masuk ikut dibatalkan.
        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $fotoPath) {
            foreach ($data['barang_label_id'] as $labelId) {
                LaporanKerusakan::create([
                    'kode_laporan'        => LaporanKerusakan::generateKode(),
                    'barang_id'           => $data['barang_id'],
                    'ruangan_id'          => $data['ruangan_id'],
                    'barang_label_id'     => $labelId,
                    'pelapor_id'          => Auth::id(),
                    'deskripsi_kerusakan' => $data['deskripsi_kerusakan'],
                    'jumlah_rusak'        => 1,
                    'foto'                => $fotoPath,
                    'tanggal_lapor'       => now()->toDateString(),
                    'status'              => 'menunggu',
                ]);
            }
        });

        $jumlah = count($data['barang_label_id']);
        $pesan  = $jumlah > 1
            ? "{$jumlah} laporan berhasil diajukan (1 laporan per unit). Menunggu konfirmasi petugas."
            : 'Laporan berhasil diajukan. Menunggu konfirmasi petugas.';

        return redirect()->route('pengajuan-laporan.index')->with('success', $pesan);
    }

    public function showGuru($id)
    {
        return view('laporan-kerusakan.show-guru', [
            'laporan' => LaporanKerusakan::with(['barang','ruangan','barangLabel','konfirmator'])
                ->where('pelapor_id', Auth::id())
                ->findOrFail($id)
        ]);
    }

    public function editGuru($id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        return view('laporan-kerusakan.edit-guru', [
            'laporan'  => $laporan,
            'ruangans' => Ruangan::orderBy('nama_ruangan')->get(),
            // Preload pilihan yang sudah ada, biar form nggak kosong melompong
            // pas dibuka ulang (guru nggak perlu pilih ulang ruangan dulu).
            'barangsAwal' => $laporan->ruangan_id
                ? Barang::whereHas('pengadaan', fn($q) =>
                    $q->where('ruangan_id', $laporan->ruangan_id)->where('status', 'selesai')
                  )->orderBy('nama_barang')->get(['id', 'nama_barang', 'kode_barang'])
                : collect(),
            'labelsAwal' => ($laporan->barang_id && $laporan->ruangan_id)
                ? BarangLabel::where('barang_id', $laporan->barang_id)
                    ->where('ruangan_id', $laporan->ruangan_id)
                    ->where(fn($q) => $q->where('kondisi', '!=', 'rusak')->orWhere('id', $laporan->barang_label_id))
                    ->orderBy('urutan')->get(['id', 'kode_label', 'kondisi', 'urutan'])
                : collect(),
        ]);
    }

    public function updateGuru(Request $request, $id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        $data = $this->validateLaporanGuru($request);

        // Form edit selalu untuk 1 laporan yang sudah ada (1 unit), jadi
        // walau validasi menerima array (dipakai bareng form create yang
        // multi-pilih), di sini cuma unit pertama yang dipakai.
        $data['barang_label_id'] = $data['barang_label_id'][0];
        unset($data['jumlah_rusak']);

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
        $query = LaporanKerusakan::with(['barang','ruangan','pelapor','konfirmator']);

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
            'laporan' => LaporanKerusakan::with(['barang','ruangan','barangLabel','pelapor','konfirmator'])->findOrFail($id)
        ]);
    }

    // ---------------------------------------------------------
    // PRIVATE
    // ---------------------------------------------------------

    // Dipakai form petugas (edit di menu admin) — barang_id masih jadi acuan
    // utama, ruangan/label di form ini opsional (data lama belum tentu ada).
    private function validateLaporan(Request $request): array
    {
        return $request->validate([
            'barang_id'           => 'required|exists:barangs,id',
            'ruangan_id'          => 'nullable|exists:ruangans,id',
            'barang_label_id'     => 'nullable|exists:barang_labels,id',
            'deskripsi_kerusakan' => 'required|string',
            'jumlah_rusak'        => 'required|integer|min:1',
            'foto'                => 'nullable|image|max:2048',
        ]);
    }

    // Dipakai guru (store laporan sendiri) — ruangan & barang WAJIB diisi,
    // dan unit label sekarang berupa ARRAY (guru bisa centang lebih dari
    // satu unit sekaligus kalau memang beberapa unit rusak bersamaan).
    // "Jumlah rusak" tidak lagi diinput manual — otomatis = banyaknya unit
    // yang dicentang, supaya tidak ada angka yang ngambang tanpa rujukan
    // unit yang jelas. Validasi juga memastikan barang itu benar pernah
    // didistribusikan ke ruangan tsb, dan tiap label memang milik barang
    // yang dipilih — ini yang menutup celah miskom-nya.
    private function validateLaporanGuru(Request $request): array
    {
        $data = $request->validate([
            'ruangan_id'            => 'required|exists:ruangans,id',
            'barang_id'             => 'required|exists:barangs,id',
            'barang_label_id'       => 'required|array|min:1',
            'barang_label_id.*'     => 'exists:barang_labels,id',
            'deskripsi_kerusakan'   => 'required|string',
            'foto'                  => 'nullable|image|max:2048',
        ]);

        $terdistribusi = PengadaanBarang::where('barang_id', $data['barang_id'])
            ->where('ruangan_id', $data['ruangan_id'])
            ->where('status', 'selesai')
            ->exists();

        if (!$terdistribusi) {
            abort(422, 'Barang ini tidak tercatat pernah didistribusikan ke ruangan yang dipilih.');
        }

        $jumlahLabelValid = BarangLabel::whereIn('id', $data['barang_label_id'])
            ->where('barang_id', $data['barang_id'])
            ->count();

        if ($jumlahLabelValid !== count($data['barang_label_id'])) {
            abort(422, 'Ada unit/label yang dipilih tidak sesuai dengan barang yang dipilih.');
        }

        return $data;
    }
}