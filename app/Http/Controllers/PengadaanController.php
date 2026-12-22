<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangLabel;
use App\Models\Gudang;
use App\Models\Kategori;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use App\Support\PengadaanExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        // Urut berdasarkan aktivitas terakhir (dibuat/diedit/diproses/dipindah),
        // bukan tanggal_pengadaan yang bisa diisi mundur. id sebagai penentu kalau waktunya sama.
        $arah  = $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc';
        $query = PengadaanBarang::with('kategori', 'barang', 'ruangan', 'gudangAsal')
            ->orderBy('updated_at', $arah)
            ->orderBy('id', $arah);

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

        $pengadaans = $query->paginate(Pagination::perPage(10))->withQueryString();

        return view('pengadaan.index', compact('pengadaans'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $ruangans  = Ruangan::orderBy('nama_ruangan')->get();
        $gudangs   = Gudang::orderBy('nama_gudang')->get();
        return view('pengadaan.create', compact('kategoris', 'ruangans', 'gudangs'));
    }

    public function store(Request $request)
    {
        // Kosongkan gudang_asal_id kalau tidak dipilih ("Tanpa Gudang"), karena
        // tidak semua barang wajib disimpan di gudang dulu sebelum diajukan
        // pengadaan — unit yang gudang_id-nya null tetap harus bisa diproses.
        $request->merge([
            'gudang_asal_id' => $request->filled('gudang_asal_id') ? $request->gudang_asal_id : null,
        ]);

        $request->validate([
            'kategori_id'       => 'required|exists:kategoris,id',
            'barang_id'         => 'required|exists:barangs,id',
            'ruangan_id'        => 'required|exists:ruangans,id',
            'gudang_asal_id'    => 'nullable|exists:gudangs,id',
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

        $stokNganggurDiGudang = BarangLabel::where('barang_id', $barang->id)
            ->where('gudang_id', $request->gudang_asal_id)
            ->whereNull('ruangan_id')->where('kondisi', '!=', 'rusak')
            ->count();

        if ($stokNganggurDiGudang < $request->jumlah) {
            $namaGudang = $request->gudang_asal_id
                ? (Gudang::find($request->gudang_asal_id)?->nama_gudang ?? 'gudang ini')
                : 'Tanpa Gudang (Stok Langsung)';
            return back()->withInput()->withErrors([
                'gudang_asal_id' => "Stok {$barang->nama_barang} di {$namaGudang} tidak cukup. " .
                    "Tersedia di gudang tsb: {$stokNganggurDiGudang}, dibutuhkan: {$request->jumlah}."
            ]);
        }

        $pengadaan = PengadaanBarang::create([
            'kode_pengadaan'    => PengadaanBarang::generateKode(),
            'barang_id'         => $request->barang_id,
            'nama_barang'       => $barang->nama_barang,
            'kategori_id'       => $request->kategori_id,
            'ruangan_id'        => $request->ruangan_id,
            'gudang_asal_id'    => $request->gudang_asal_id,
            'jumlah'            => $request->jumlah,
            'tanggal_pengadaan' => $request->tanggal_pengadaan,
            'keterangan'        => $request->keterangan,
            'status'            => 'diajukan',
        ]);

        ActivityLog::catat('created', 'Pengadaan',
            "Mengajukan pengadaan '{$pengadaan->kode_pengadaan}' - {$barang->nama_barang} ({$request->jumlah} unit)");

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil diajukan.');
    }

    public function show($id)
    {
        $pengadaan = PengadaanBarang::with('kategori', 'barang', 'ruangan', 'gudangAsal')->findOrFail($id);
        return view('pengadaan.show', compact('pengadaan'));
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
        $gudangs   = Gudang::orderBy('nama_gudang')->get();

        return view('pengadaan.edit', compact('pengadaan', 'kategoris', 'ruangans', 'gudangs'));
    }

    public function update(Request $request, $id)
    {
        $pengadaan = PengadaanBarang::findOrFail($id);

        if ($pengadaan->status !== 'diajukan') {
            return redirect()->route('pengadaan.show', $id)
                ->with('error', 'Pengadaan yang sudah diproses tidak dapat diedit.');
        }

        // Kosongkan gudang_asal_id kalau tidak dipilih ("Tanpa Gudang") — sama
        // seperti store(), supaya barang tanpa gudang tetap bisa diedit.
        $request->merge([
            'gudang_asal_id' => $request->filled('gudang_asal_id') ? $request->gudang_asal_id : null,
        ]);

        $request->validate([
            'kategori_id'       => 'required|exists:kategoris,id',
            'barang_id'         => 'required|exists:barangs,id',
            'ruangan_id'        => 'required|exists:ruangans,id',
            'gudang_asal_id'    => 'nullable|exists:gudangs,id',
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

        $stokNganggurDiGudang = BarangLabel::where('barang_id', $barang->id)
            ->where('gudang_id', $request->gudang_asal_id)
            ->whereNull('ruangan_id')->where('kondisi', '!=', 'rusak')
            ->count();

        if ($stokNganggurDiGudang < $request->jumlah) {
            $namaGudang = $request->gudang_asal_id
                ? (Gudang::find($request->gudang_asal_id)?->nama_gudang ?? 'gudang ini')
                : 'Tanpa Gudang (Stok Langsung)';
            return back()->withInput()->withErrors([
                'gudang_asal_id' => "Stok {$barang->nama_barang} di {$namaGudang} tidak cukup. " .
                    "Tersedia di gudang tsb: {$stokNganggurDiGudang}, dibutuhkan: {$request->jumlah}."
            ]);
        }

        $pengadaan->update([
            'barang_id'         => $request->barang_id,
            'nama_barang'       => $barang->nama_barang,
            'kategori_id'       => $request->kategori_id,
            'ruangan_id'        => $request->ruangan_id,
            'gudang_asal_id'    => $request->gudang_asal_id,
            'jumlah'            => $request->jumlah,
            'tanggal_pengadaan' => $request->tanggal_pengadaan,
            'keterangan'        => $request->keterangan,
        ]);

        ActivityLog::catat('updated', 'Pengadaan', "Mengubah data pengadaan '{$pengadaan->kode_pengadaan}'");

        return redirect()->route('pengadaan.show', $pengadaan->id)
            ->with('success', 'Pengadaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengadaan = PengadaanBarang::findOrFail($id);

        // Kembalikan Stok (diproses & selesai sama-sama sudah memotong stok
        // dan menempelkan unit ke ruangan lewat barang_labels, jadi harus dilepas dulu)
        if (in_array($pengadaan->status, ['diproses', 'selesai']) && $pengadaan->barang_id) {
            $kodePengadaan  = $pengadaan->kode_pengadaan;
            $namaBarang     = $pengadaan->barang->nama_barang ?? 'barang';
            $jumlah         = $pengadaan->jumlah;
            $statusSebelum  = $pengadaan->status;

            DB::transaction(function () use ($pengadaan) {
                // Hitung unit rusak SEBELUM label dilepas dari pengadaan (setelah dilepas,
                // pengadaan_id jadi null sehingga hitungan ini selalu 0). Unit rusak tetap
                // di Gudang Barang Rusak, jadi tidak ikut dikembalikan ke stok.
                $jumlahRusak = BarangLabel::where('pengadaan_id', $pengadaan->id)
                    ->where('kondisi', 'rusak')->whereNull('ruangan_id')->count();

                // Lepas unit dari ruangan, balikin jadi stok nganggur di gudang
                BarangLabel::where('pengadaan_id', $pengadaan->id)
                    ->lockForUpdate()
                    ->update(['ruangan_id' => null, 'pengadaan_id' => null]);

                $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                if ($barang) {
                    $barang->increment('jumlah', $pengadaan->jumlah - $jumlahRusak);
                }
                $pengadaan->delete();
            });

            ActivityLog::catat('deleted', 'Pengadaan',
                "Menghapus pengadaan '{$kodePengadaan}' (status sebelumnya: {$statusSebelum}), stok {$namaBarang} dikembalikan {$jumlah} unit");

            return redirect()->route('pengadaan.index')
                ->with('success',
                    'Pengadaan dihapus. Stok ' .
                    $namaBarang .
                    ' telah dikembalikan sebanyak ' . $jumlah . ' unit.'
                );
        }

        // Hapus Langsung
        $kodePengadaan = $pengadaan->kode_pengadaan;
        $pengadaan->delete();

        ActivityLog::catat('deleted', 'Pengadaan', "Menghapus pengadaan '{$kodePengadaan}'");

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil dihapus.');
    }

    // Update Status
    public function updateStatus(Request $request, $id)
    {
        $pengadaan = PengadaanBarang::with('barang', 'gudangAsal')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:diproses,selesai,dibatalkan',
        ]);

        // Alur Status
        $allowed = [
            'diajukan' => ['diproses', 'dibatalkan'],
            'diproses' => ['selesai', 'dibatalkan'],
        ];

        if (!isset($allowed[$pengadaan->status]) ||
            !in_array($request->status, $allowed[$pengadaan->status])) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        $statusSebelum = $pengadaan->status;

        // Barang sudah dihapus (barang_id null karena nullOnDelete) tidak boleh diproses/disetujui
        if ($request->status === 'diproses' && !$pengadaan->barang_id) {
            return back()->with('error',
                'Barang terkait pengadaan ini sudah dihapus dari sistem. ' .
                'Pengadaan tidak dapat diproses dan sebaiknya dibatalkan.');
        }

        try {
            DB::transaction(function () use ($request, $pengadaan, $statusSebelum) {
                // Diterima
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

                    // Tandai Label Nganggur — HARUS dari gudang asal yang dipilih
                    $labelNganggur = BarangLabel::where('barang_id', $barang->id)
                        ->where('gudang_id', $pengadaan->gudang_asal_id)
                        ->whereNull('ruangan_id')->where('kondisi', '!=', 'rusak')
                        ->orderBy('urutan')
                        ->lockForUpdate()
                        ->limit($pengadaan->jumlah)
                        ->get();

                    if ($labelNganggur->count() < $pengadaan->jumlah) {
                        $namaGudang = $pengadaan->gudang_asal_id
                            ? ($pengadaan->gudangAsal->nama_gudang ?? 'gudang asal')
                            : 'Tanpa Gudang (Stok Langsung)';
                        throw new \RuntimeException(
                            "Label/unit {$barang->nama_barang} di {$namaGudang} tidak cukup. " .
                            "Tersedia di gudang tsb: {$labelNganggur->count()}, dibutuhkan: {$pengadaan->jumlah}. " .
                            "Cek data label barang ini di menu Barang."
                        );
                    }

                    BarangLabel::whereIn('id', $labelNganggur->pluck('id'))
                        ->update([
                            'ruangan_id'   => $pengadaan->ruangan_id,
                            'pengadaan_id' => $pengadaan->id,
                        ]);
                }

                // Dibatalkan
                if ($request->status === 'dibatalkan'
                    && $statusSebelum === 'diproses'
                    && $pengadaan->barang_id) {
                    $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                    if ($barang) {
                        $barang->increment('jumlah', $pengadaan->jumlah
                        - BarangLabel::where('pengadaan_id', $pengadaan->id)->where('kondisi', 'rusak')->whereNull('ruangan_id')->count());
                    }

                    BarangLabel::where('pengadaan_id', $pengadaan->id)
                        ->lockForUpdate()
                        ->update(['ruangan_id' => null, 'pengadaan_id' => null]);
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

        ActivityLog::catat('updated', 'Pengadaan',
            "Mengubah status pengadaan '{$pengadaan->kode_pengadaan}' dari '{$statusSebelum}' ke '{$request->status}'");

        return back()->with('success', $pesan);
    }

    // Barang By Kategori & Gudang
    public function barangByKategori($kategori_id, $gudang_id)
    {
        // 'none' = filter khusus "Tanpa Gudang" (unit yang gudang_id-nya null).
        // Dipakai karena parameter route tidak bisa kosong.
        $gudangId = ($gudang_id === 'none' || $gudang_id === '0') ? null : $gudang_id;

        $barangs = Barang::where('kategori_id', $kategori_id)
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'kode_barang']);

        // Stok riil yang dipakai adalah unit BELUM ditempatkan (ruangan_id null)
        // DI GUDANG yang dipilih (atau tanpa gudang) — bukan jumlah total barang.
        $result = $barangs->map(function ($b) use ($gudangId) {
            $stokDiGudang = BarangLabel::where('barang_id', $b->id)
                ->where('gudang_id', $gudangId)
                ->whereNull('ruangan_id')->where('kondisi', '!=', 'rusak')
                ->count();

            return [
                'id'          => $b->id,
                'nama_barang' => $b->nama_barang,
                'kode_barang' => $b->kode_barang,
                'jumlah'      => $stokDiGudang,
            ];
        })->filter(fn($b) => $b['jumlah'] > 0)->values();

        return response()->json($result);
    }

    // Export Excel
    public function exportExcel()
    {
        $pengadaans = PengadaanBarang::with('kategori', 'barang', 'ruangan', 'gudangAsal')->latest()->get();
        $spreadsheet = PengadaanExcelBuilder::dataTable($pengadaans);
        $writer      = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'pengadaan_'.date('Ymd').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // Cetak Label
    public function printLabel($id)
    {
        $pengadaan = PengadaanBarang::with('ruangan')->findOrFail($id);

        if (!in_array($pengadaan->status, ['diproses', 'selesai'])) {
            return back()->with('error',
                'Label cuma bisa dicetak setelah pengadaan diterima, biar nama ruangannya kebaca.');
        }

        $labels = BarangLabel::with('barang')
            ->where('pengadaan_id', $pengadaan->id)
            ->orderBy('urutan')
            ->get();

        if ($labels->isEmpty()) {
            return back()->with('error',
                'Belum ada label yang tercatat untuk pengadaan ini.');
        }

        $pdf = app('dompdf.wrapper')
            ->loadView('pengadaan.label', compact('pengadaan', 'labels'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'label_' . str()->slug($pengadaan->kode_pengadaan) . '.pdf';
        return $pdf->download($namaFile);
    }

    // Export PDF
    public function exportPdf()
    {
        $pengadaans = PengadaanBarang::with('kategori', 'barang', 'ruangan', 'gudangAsal')->latest()->get();

        $pdf = app('dompdf.wrapper')
            ->loadView('pengadaan.pdf', compact('pengadaans'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('pengadaan_'.date('Ymd').'.pdf');
    }
}