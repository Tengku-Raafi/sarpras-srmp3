<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\{Barang, BarangLabel, ChatMessage, LaporanKerusakan, PengadaanBarang, Ruangan, SchoolSetting, User};
use App\Support\LaporanKerusakanExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanKerusakanController extends Controller
{
    // Upload & Delete Foto
    // Pesan error foto dalam bahasa yang jelas (bukan "uploaded" yang samar)
    private function pesanFoto(): array
    {
        $pesan = [];
        foreach (['foto' => 'Foto kerusakan', 'foto_perbaikan' => 'Foto bukti perbaikan'] as $f => $nama) {
            $pesan["$f.uploaded"] = "$nama gagal diunggah karena melebihi batas server (maks 10 MB). Kecilkan foto lalu pilih lagi.";
            $pesan["$f.image"]    = "$nama harus berupa gambar (JPG, PNG, atau WEBP).";
            $pesan["$f.mimes"]    = "Format $nama tidak didukung. Gunakan JPG, PNG, atau WEBP.";
            $pesan["$f.max"]      = "Ukuran $nama maksimal 10 MB. Kecilkan foto lalu pilih lagi.";
            $pesan["$f.required"] = "$nama wajib diunggah.";
        }
        return $pesan;
    }

    private function uploadFoto($file, string $folder): string
    {
        return $file->store("laporan/{$folder}", 'public');
    }

    private function deleteFoto(?string $path): void
    {
        if (!$path) return;
        if (str_starts_with($path, 'http')) return; 
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    // Sync Kondisi Unit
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

    private function kondisiUntukStatus(string $status): ?string
    {
        return match ($status) {
            'diproses', 'ditunda' => 'perlu_perbaikan',
            'selesai', 'ditolak'  => 'baik',
            default               => null,
        };
    }

    // Unit yang baru dilaporkan langsung berstatus "perlu perbaikan" (tidak menunggu konfirmasi petugas)
    private function tandaiPerluPerbaikan(?int $labelId): void
    {
        if (!$labelId) return;

        $label = BarangLabel::find($labelId);
        if (!$label || $label->kondisi !== 'baik') return; // jangan menimpa unit yang sudah rusak

        $label->update(['kondisi' => 'perlu_perbaikan']);
        $label->barang?->recalcKondisiFromLabels();
    }

    // Laporan dihapus / unit diganti: unit kembali "baik" bila tidak ada laporan lain yang masih berjalan
    private function pulihkanBilaTakAdaLaporanAktif(?int $labelId): void
    {
        if (!$labelId) return;

        $masihAda = LaporanKerusakan::where('barang_label_id', $labelId)
            ->whereIn('status', ['menunggu', 'diproses', 'ditunda'])
            ->exists();
        if ($masihAda) return;

        $label = BarangLabel::find($labelId);
        if (!$label || $label->kondisi !== 'perlu_perbaikan') return;

        $label->update(['kondisi' => 'baik']);
        $label->barang?->recalcKondisiFromLabels();
    }

    // Cascading Ruangan-Barang-Label
    public function barangByRuangan($ruanganId)
    {
        $barangs = Barang::whereHas('pengadaan', function ($q) use ($ruanganId) {
                $q->where('ruangan_id', $ruanganId)->where('status', 'selesai');
            })
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'kode_barang']);

        return response()->json($barangs);
    }

    public function labelsByBarang($barangId, $ruanganId)
    {
        $labels = BarangLabel::where('barang_id', $barangId)
            ->where('ruangan_id', $ruanganId)
            ->where('kondisi', '!=', 'rusak')
            ->orderBy('urutan')
            ->get(['id', 'kode_label', 'kondisi', 'urutan']);

        return response()->json($labels);
    }

    // Petugas Sarpras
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
            'laporans' => $query->latest()->paginate(Pagination::perPage(10))->withQueryString()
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

        $labelLama = $laporan->barang_label_id;
        $laporan->update($data);

        $labelBaru = $laporan->barang_label_id;
        if ($labelLama != $labelBaru && in_array($laporan->status, ['menunggu', 'diproses', 'ditunda'])) {
            $this->tandaiPerluPerbaikan($labelBaru ? (int) $labelBaru : null);
            $this->pulihkanBilaTakAdaLaporanAktif($labelLama ? (int) $labelLama : null);
        }

        return redirect()->route('laporan-kerusakan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = LaporanKerusakan::findOrFail($id);
        if ($laporan->status !== 'menunggu') {
            return back()->with('error',
                'Laporan yang sudah diproses tidak dapat dihapus karena sudah ' .
                'memengaruhi kondisi unit barang. Jika status salah, ubah ' .
                'statusnya lewat menu konfirmasi, bukan menghapus laporan.'
            );
        }

        $this->deleteFoto($laporan->foto);
        $this->deleteFoto($laporan->foto_perbaikan);

        $labelId = $laporan->barang_label_id;
        $laporan->delete();
        $this->pulihkanBilaTakAdaLaporanAktif($labelId);

        return redirect()->route('laporan-kerusakan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,selesai,ditunda,ditolak',
            'catatan_petugas' => 'nullable|string',
        ], $this->pesanFoto());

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

        $this->syncKondisiUnit($laporan, $this->kondisiUntukStatus($request->status));

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    // Konfirmasi: hanya 2 pilihan, Setujui atau Tolak.
    // Tolak wajib beralasan dan berarti unit tidak bisa diperbaiki -> ditandai rusak total.
    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:diproses,ditolak',
            'catatan_petugas' => 'nullable|string|max:1000',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);

        if ($laporan->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah dikonfirmasi sebelumnya.');
        }

        if ($request->status === 'ditolak') {
            $request->validate(['catatan_petugas' => 'required|string|max:1000'], [
                'catatan_petugas.required' => 'Alasan penolakan wajib diisi.',
            ]);

            // Laporan punya unit/label: tolak = rusak total (stok & gudang diurus rusakTotal)
            if ($laporan->barang_label_id && BarangLabel::find($laporan->barang_label_id)) {
                return $this->rusakTotal($request, $id);
            }
        }

        $laporan->update([
            'status'           => $request->status,
            'catatan_petugas'  => $request->catatan_petugas,
            'dikonfirmasi_oleh'=> Auth::id(),
            'dikonfirmasi_at'  => now(),
        ]);

        $this->syncKondisiUnit($laporan, $this->kondisiUntukStatus($request->status));

        $label = $request->status === 'diproses' ? 'disetujui dan sedang diproses' : 'ditolak';
        return back()->with('success', "Laporan berhasil {$label}.");
    }

    // Tidak bisa diperbaiki: unit keluar dari ruangan, pindah ke gudang rusak (tidak dihapus)
    public function rusakTotal(Request $request, $id)
    {
        $request->validate(['catatan_petugas' => 'required|string|max:1000'], [
            'catatan_petugas.required' => 'Alasan belum diisi. Jelaskan mengapa barang ini tidak bisa diperbaiki lagi.',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);
        $label   = BarangLabel::find($laporan->barang_label_id);

        if ($laporan->status !== 'menunggu' || !$label) {
            return back()->with('error', 'Rusak total hanya bisa ditandai saat laporan masih menunggu konfirmasi.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $laporan, $label) {
            $gudang = \App\Models\Gudang::firstOrCreate(
                ['nama_gudang' => 'Gudang Barang Rusak'],
                ['keterangan' => 'Unit yang tidak bisa diperbaiki lagi, menunggu penghapusan aset.']
            );
            $sudahRusak      = $label->kondisi === 'rusak';
            $sebelumnyaDiRuangan = $label->ruangan_id !== null;
            $label->update(['kondisi' => 'rusak', 'gudang_id' => $gudang->id, 'ruangan_id' => null]);

            // Stok (jumlah) hanya berisi unit nganggur di gudang. Unit yang sedang
            // ditempatkan di ruangan sudah dikurangi saat pengadaan diterima, jadi
            // tidak dikurangi lagi di sini — kalau tidak, stok terhitung dobel.
            if (!$sudahRusak && !$sebelumnyaDiRuangan && $label->barang && $label->barang->jumlah > 0) {
                $label->barang->decrement('jumlah');
            }
            $label->barang?->recalcKondisiFromLabels();

            $laporan->forceFill([
                'status'            => 'ditolak',
                'rusak_total'       => true,
                'catatan_petugas'   => $request->catatan_petugas,
                'dikonfirmasi_oleh' => Auth::id(),
                'dikonfirmasi_at'   => now(),
            ])->save();
        });

        return back()->with('success', "Unit {$label->kode_label} dicatat rusak total dan dipindah ke Gudang Barang Rusak.");
    }

    // Selesai
    public function selesai(Request $request, $id)
    {
        $request->validate([
            'foto_perbaikan'  => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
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

        $this->syncKondisiUnit($laporan, 'baik');

        return back()->with('success', 'Laporan berhasil diselesaikan. Foto bukti perbaikan tersimpan.');
    }

    // Export Excel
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
            ->when(auth()->user()->isPemohon(), fn($q) => $q->where('pelapor_id', auth()->id()))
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
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kerusakan-'.date('Ymd').'.pdf');
    }

    public function exportPdfSingle($id)
    {
        $laporan = LaporanKerusakan::with(['barang','ruangan','barangLabel','pelapor','konfirmator'])->findOrFail($id);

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

    // Guru
    public function indexGuru()
    {
        return view('laporan-kerusakan.index-guru', [
            'laporans' => LaporanKerusakan::with(['barang','ruangan','konfirmator'])
                ->where('pelapor_id', Auth::id())
                ->latest()->paginate(Pagination::perPage(10))
        ]);
    }

    public function createGuru(Request $request)
    {
        $prefill = [
            'ruangan_id' => $request->query('ruangan_id'),
            'barang_id'  => $request->query('barang_id'),
            'label_id'   => $request->query('label_id'),
        ];

        return view('laporan-kerusakan.create-guru', [
            'ruangans' => Ruangan::orderBy('nama_ruangan')->get(),
            'prefill'  => $prefill,
        ]);
    }

    public function storeGuru(Request $request)
    {
        $data = $this->validateLaporanGuru($request);

        $fotoPath = $request->hasFile('foto')
            ? $this->uploadFoto($request->file('foto'), 'kerusakan')
            : null;

        $dibuat = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $fotoPath) {
            $dibuat = [];
            foreach ($data['barang_label_id'] as $labelId) {
                $dibuat[] = LaporanKerusakan::create([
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

                $this->tandaiPerluPerbaikan((int) $labelId);
            }
            return $dibuat;
        });

        // Kartu laporan otomatis masuk ke chat petugas (gagal kirim tidak menggagalkan laporan)
        foreach ($dibuat as $laporan) {
            try {
                ChatMessage::create([
                    'user_id'   => Auth::id(),
                    'sender_id' => Auth::id(),
                    'type'      => 'laporan',
                    'ref_id'    => $laporan->id,
                    'body'      => '🛠️ Laporan kerusakan ' . $laporan->kode_laporan,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $jumlah = count($data['barang_label_id']);
        $pesan  = $jumlah > 1
            ? "{$jumlah} laporan berhasil diajukan (1 laporan per unit). Menunggu konfirmasi petugas."
            : 'Laporan berhasil diajukan. Menunggu konfirmasi petugas.';

        return redirect()->route('pengajuan-laporan.index')->with('success', $pesan);
    }

    public function showGuru($id)
    {
        $laporan = LaporanKerusakan::with(['barang','ruangan','barangLabel','konfirmator'])
            ->where('pelapor_id', Auth::id())
            ->findOrFail($id);

        $ingatkanLagi = $laporan->status === 'menunggu'
            ? ChatMessage::pengingatBoleh($laporan->id, Auth::id(), 'laporan')
            : null;

        return view('laporan-kerusakan.show-guru', compact('laporan', 'ingatkanLagi'));
    }

    // Guru mengingatkan petugas: kartu detail laporan masuk ke room chat
    public function ingatkanGuru($id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())->findOrFail($id);

        if ($laporan->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah diproses petugas.');
        }
        if (ChatMessage::pengingatBoleh($laporan->id, Auth::id(), 'laporan')) {
            return back()->with('error', 'Petugas baru saja diingatkan. Coba lagi nanti.');
        }

        ChatMessage::create([
            'user_id'   => Auth::id(),
            'sender_id' => Auth::id(),
            'type'      => 'laporan',
            'ref_id'    => $laporan->id,
            'body'      => '🔔 Pengingat: laporan kerusakan ' . $laporan->kode_laporan . ' belum diproses',
        ]);

        return back()->with('success', 'Pengingat terkirim ke chat petugas.');
    }

    public function editGuru($id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        return view('laporan-kerusakan.edit-guru', [
            'laporan'  => $laporan,
            'ruangans' => Ruangan::orderBy('nama_ruangan')->get(),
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

        $data['barang_label_id'] = $data['barang_label_id'][0];
        unset($data['jumlah_rusak']);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($laporan->foto);
            $data['foto'] = $this->uploadFoto($request->file('foto'), 'kerusakan');
        }

        $labelLama = $laporan->barang_label_id;
        $laporan->update($data);

        if ((int) $labelLama !== (int) $data['barang_label_id']) {
            $this->tandaiPerluPerbaikan((int) $data['barang_label_id']);
            $this->pulihkanBilaTakAdaLaporanAktif($labelLama);
        }

        return redirect()->route('pengajuan-laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroyGuru($id)
    {
        $laporan = LaporanKerusakan::where('pelapor_id', Auth::id())
            ->where('status','menunggu')->findOrFail($id);

        $this->deleteFoto($laporan->foto);
        $labelId = $laporan->barang_label_id;
        $laporan->delete();
        $this->pulihkanBilaTakAdaLaporanAktif($labelId);

        return redirect()->route('pengajuan-laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // Private
    private function validateLaporan(Request $request): array
    {
        return $request->validate([
            'barang_id'           => 'required|exists:barangs,id',
            'ruangan_id'          => 'nullable|exists:ruangans,id',
            'barang_label_id'     => 'nullable|exists:barang_labels,id',
            'deskripsi_kerusakan' => 'required|string',
            'jumlah_rusak'        => 'required|integer|min:1',
            'foto'                => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], $this->pesanFoto());
    }

    private function validateLaporanGuru(Request $request): array
    {
        $data = $request->validate([
            'ruangan_id'            => 'required|exists:ruangans,id',
            'barang_id'             => 'required|exists:barangs,id',
            'barang_label_id'       => 'required|array|min:1',
            'barang_label_id.*'     => 'exists:barang_labels,id',
            'deskripsi_kerusakan'   => 'required|string',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], $this->pesanFoto());

        $terdistribusi = PengadaanBarang::where('barang_id', $data['barang_id'])
            ->where('ruangan_id', $data['ruangan_id'])
            ->where('status', 'selesai')
            ->exists();

        if (!$terdistribusi) {
            abort(422, 'Barang ini tidak tercatat pernah didistribusikan ke ruangan yang dipilih.');
        }

        $jumlahLabelValid = BarangLabel::whereIn('id', $data['barang_label_id'])
            ->where('barang_id', $data['barang_id'])
            ->where('ruangan_id', $data['ruangan_id'])
            ->count();

        if ($jumlahLabelValid !== count($data['barang_label_id'])) {
            abort(422, 'Ada unit/label yang dipilih tidak sesuai dengan barang yang dipilih.');
        }

        return $data;
    }
}