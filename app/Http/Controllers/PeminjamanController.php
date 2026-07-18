<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PeminjamanBarang;
use App\Models\PeminjamanItem;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Support\PeminjamanExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    // ── EXPORT EXCEL ──────────────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\PeminjamanExcelBuilder.
    public function exportExcel(Request $request)
    {
        $query = PeminjamanBarang::with(['peminjam', 'items.barang', 'konfirmator']);

        if (auth()->user()->isPemohon()) {
            $query->where('peminjam_id', auth()->id());
        }

        $peminjamans = $query
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();

        $spreadsheet = PeminjamanExcelBuilder::dataTable($peminjamans, $request->status);
        $writer      = new Xlsx($spreadsheet);

        $slug     = $request->filled('status') ? $request->status : 'semua';
        $namaFile = "peminjaman_{$slug}_" . date('Ymd_Hi') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $query = PeminjamanBarang::with(['peminjam', 'items.barang', 'konfirmator']);

        if (auth()->user()->isPemohon()) {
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
        if (auth()->user()->isPemohon() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        $schoolSetting  = SchoolSetting::get();
        $petugasSarpras = User::firstPetugasSarpras();

        $pdf = app('dompdf.wrapper');
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isLocalFileAccessEnabled' => true,
            'chroot' => public_path(),
            'defaultFont' => 'serif',
            'dpi' => 150,
            'isHtml5ParserEnabled' => true,
        ]);

        $pdf->loadView('peminjaman.pdf-single', compact('peminjaman', 'schoolSetting', 'petugasSarpras'));
        $pdf->setPaper('a4', 'portrait');

        $filename = 'surat-peminjaman-' . $peminjaman->kode_peminjaman . '.pdf';

        return $pdf->download($filename);
    }
}