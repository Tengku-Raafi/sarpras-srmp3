<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangLabel;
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

                    // Tandai N unit/label milik barang ini sebagai "masuk ke
                    // ruangan tujuan" pengadaan ini. Cuma ambil label yang
                    // masih nganggur (ruangan_id null) supaya nggak nyerobot
                    // unit yang udah kepakai di ruangan lain.
                    $labelNganggur = BarangLabel::where('barang_id', $barang->id)
                        ->whereNull('ruangan_id')
                        ->orderBy('urutan')
                        ->lockForUpdate()
                        ->limit($pengadaan->jumlah)
                        ->get();

                    if ($labelNganggur->count() < $pengadaan->jumlah) {
                        throw new \RuntimeException(
                            "Label/unit {$barang->nama_barang} yang belum ditempatkan tidak cukup. " .
                            "Tersedia: {$labelNganggur->count()}, dibutuhkan: {$pengadaan->jumlah}. " .
                            "Cek data label barang ini di menu Barang."
                        );
                    }

                    BarangLabel::whereIn('id', $labelNganggur->pluck('id'))
                        ->update(['ruangan_id' => $pengadaan->ruangan_id]);
                }

                // ── SELESAI: stok & label sudah diproses saat diterima, tidak disentuh lagi ──

                // ── DIBATALKAN: kembalikan stok & lepas label jika sebelumnya sudah diterima ──
                if ($request->status === 'dibatalkan'
                    && $statusSebelum === 'diproses'
                    && $pengadaan->barang_id) {
                    $barang = Barang::lockForUpdate()->find($pengadaan->barang_id);
                    if ($barang) {
                        $barang->increment('jumlah', $pengadaan->jumlah);
                    }

                    // Lepas kembali label yang tadi ditempatkan ke ruangan_id
                    // pengadaan ini, supaya balik jadi "nganggur" dan bisa
                    // dipakai pengadaan lain. Eloquent nggak dukung
                    // limit()+update() langsung, jadi ambil ID-nya dulu.
                    $labelIdUntukDilepas = BarangLabel::where('barang_id', $pengadaan->barang_id)
                        ->where('ruangan_id', $pengadaan->ruangan_id)
                        ->orderByDesc('urutan')
                        ->limit($pengadaan->jumlah)
                        ->lockForUpdate()
                        ->pluck('id');

                    BarangLabel::whereIn('id', $labelIdUntukDilepas)
                        ->update(['ruangan_id' => null]);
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
    // Logic pembuatan spreadsheet ada di App\Support\PengadaanExcelBuilder.
    public function exportExcel()
    {
        $pengadaans = PengadaanBarang::with('kategori', 'barang', 'ruangan')->latest()->get();

        $spreadsheet = PengadaanExcelBuilder::dataTable($pengadaans);
        $writer      = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'pengadaan_'.date('Ymd').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // ── EXPORT PDF ────────────────────────────────────────────
    public function exportPdf()
    {
        $pengadaans = PengadaanBarang::with('kategori', 'barang', 'ruangan')->latest()->get();

        $pdf = app('dompdf.wrapper')
            ->loadView('Pengadaan.pdf', compact('pengadaans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('pengadaan_'.date('Ymd').'.pdf');
    }
}