<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\ActivityLog;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use App\Support\RuanganDbrExcelBuilder;
use App\Support\RuanganExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RuanganController extends Controller
{
    /**
     * Filter bersama (jenis + pencarian) untuk daftar & semua export.
     * Pencarian dibungkus satu grup supaya "OR kode_ruangan" tidak menembus filter jenis.
     */
    private function queryFilter(Request $request)
    {
        return Ruangan::query()
            ->when($request->filled('jenis'), fn($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($w) use ($request) {
                    $w->where('nama_ruangan', 'like', '%' . $request->search . '%')
                      ->orWhere('kode_ruangan', 'like', '%' . $request->search . '%')
                      ->orWhere('bangunan', 'like', '%' . $request->search . '%');
                });
            });
    }

    public function index(Request $request)
    {
        $ruangans = $this->queryFilter($request)
            ->orderBy('created_at', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc')
            ->paginate(Pagination::perPage(10))
            ->withQueryString();

        return view('ruangan.index', compact('ruangans'));
    }

    public function create()
    {
        return view('ruangan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_ruangan' => 'required|string|max:50|unique:ruangans',
            'nama_ruangan' => 'required|string|max:255',
            'bangunan'     => 'nullable|string|max:100',
            'jenis'        => 'required|in:sekolah,asrama,area_luar',
            'kapasitas'    => 'nullable|integer|min:1',
            'keterangan'   => 'nullable|string',
        ]);

        Ruangan::create($data);

        ActivityLog::catat('created', 'Ruangan', "Menambahkan ruangan '{$data['nama_ruangan']}' ({$data['kode_ruangan']})");

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $distribusi = PengadaanBarang::with(['barang', 'kategori'])
            ->where('ruangan_id', $id)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('ruangan.show', compact('ruangan', 'distribusi'));
    }

    public function edit($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $data = $request->validate([
            'kode_ruangan' => 'required|string|max:50|unique:ruangans,kode_ruangan,'.$id,
            'nama_ruangan' => 'required|string|max:255',
            'bangunan'     => 'nullable|string|max:100',
            'jenis'        => 'required|in:sekolah,asrama,area_luar',
            'kapasitas'    => 'nullable|integer|min:1',
            'keterangan'   => 'nullable|string',
        ]);

        $ruangan->update($data);

        ActivityLog::catat('updated', 'Ruangan', "Mengubah data ruangan '{$ruangan->nama_ruangan}'");

        return redirect()->route('ruangan.show', $ruangan->id)
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::withCount('pengadaan')->findOrFail($id);

        // Cegah Hapus Jika Ada Riwayat
        if ($ruangan->pengadaan_count > 0) {
            return back()->with('error',
                "Ruangan \"{$ruangan->nama_ruangan}\" tidak bisa dihapus karena memiliki {$ruangan->pengadaan_count} riwayat pengadaan/distribusi. ".
                "Hapus atau pindahkan data tersebut terlebih dahulu."
            );
        }

        $namaRuangan = $ruangan->nama_ruangan;
        $ruangan->delete();

        ActivityLog::catat('deleted', 'Ruangan', "Menghapus ruangan '{$namaRuangan}'");

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $ruangans = $this->queryFilter($request)->withCount('pengadaan')
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = RuanganExcelBuilder::dataTable($ruangans, $request->jenis);
        $writer      = new Xlsx($spreadsheet);

        $slug     = $request->filled('jenis') ? $request->jenis : 'semua';
        $namaFile = "ruangan_{$slug}_" . date('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // Export DBR (Daftar Barang Ruangan) per ruangan
    public function exportDbr($id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $distribusi = PengadaanBarang::with(['barang', 'kategori'])
            ->where('ruangan_id', $id)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        $spreadsheet = RuanganDbrExcelBuilder::build($ruangan, $distribusi);
        $writer      = new Xlsx($spreadsheet);

        $slug     = Str::slug($ruangan->nama_ruangan);
        $namaFile = ($ruangan->jenis === 'area_luar' ? "dbl_{$slug}_" : "dbr_{$slug}_") . date('Ymd') . '.xlsx';

        ActivityLog::catat('exported', 'Ruangan', "Mengekspor DBR ruangan '{$ruangan->nama_ruangan}' ke Excel");

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // Export DBR (Daftar Barang Ruangan) SEMUA ruangan sekaligus — 1 file, tiap ruangan jadi 1 sheet
    /**
     * Export DBR / DBL seluruh ruangan dalam 1 file (tiap ruangan 1 sheet).
     * ?dokumen=dbr   -> hanya ruangan Sekolah & Asrama (DBR)
     * ?dokumen=dbl   -> hanya Area Luar (DBL)
     * ?dokumen=semua -> keduanya (default); DBR lebih dulu, lalu DBL
     * Filter jenis/pencarian di halaman daftar tetap berlaku (irisan).
     */
    public function exportDbrAll(Request $request)
    {
        $request->validate(['dokumen' => 'nullable|in:dbr,dbl,semua', 'bangunan' => 'nullable|string|max:100']);
        $dokumen = $request->input('dokumen', 'semua');

        $jenisDokumen = match ($dokumen) {
            'dbr'   => ['sekolah', 'asrama'],
            'dbl'   => ['area_luar'],
            default => ['sekolah', 'asrama', 'area_luar'],
        };

        $ruangans = $this->queryFilter($request)
            ->whereIn('jenis', $jenisDokumen)
            ->when($request->filled('bangunan'), fn($q) => $q->where('bangunan', $request->bangunan))
            ->orderByRaw("CASE WHEN jenis = 'area_luar' THEN 1 ELSE 0 END")
            ->get()
            // Urut alami per bangunan: Kamar 2 sebelum Kamar 10
            ->sortBy(fn($r) => ($r->jenis === 'area_luar' ? '1' : '0') . '|' . $r->bangunan . '|' . $r->nama_ruangan, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        if ($ruangans->isEmpty()) {
            return back()->with('error', match ($dokumen) {
                'dbr'   => 'Tidak ada ruangan sekolah/asrama untuk diekspor sebagai DBR.',
                'dbl'   => 'Tidak ada lokasi Area Luar untuk diekspor sebagai DBL.',
                default => 'Tidak ada data ruangan untuk diekspor.',
            });
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);
        $spreadsheet->removeSheetByIndex(0); // sheet kosong bawaan, tiap ruangan bikin sheet sendiri

        foreach ($ruangans as $ruangan) {
            $distribusi = PengadaanBarang::with(['barang', 'kategori'])
                ->where('ruangan_id', $ruangan->id)
                ->where('status', 'selesai')
                ->latest()
                ->get();

            RuanganDbrExcelBuilder::addSheet($spreadsheet, $ruangan, $distribusi);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $prefix = ['dbr' => 'dbr', 'dbl' => 'dbl', 'semua' => 'dbr-dbl'][$dokumen];
        $label  = ['dbr' => 'DBR', 'dbl' => 'DBL', 'semua' => 'DBR & DBL'][$dokumen];
        $slug   = $request->filled('bangunan') ? Str::slug($request->bangunan)
            : ($request->filled('jenis') ? $request->jenis : 'semua');
        $namaFile = "{$prefix}_{$slug}_" . date('Ymd') . '.xlsx';

        ActivityLog::catat('exported', 'Ruangan', "Mengekspor {$label} seluruh ruangan ({$ruangans->count()} ruangan) ke Excel");

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $ruangans = $this->queryFilter($request)->withCount('pengadaan')
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('ruangan.pdf', compact('ruangans'))
                  ->setPaper('a4', 'portrait');

        $slug = $request->filled('jenis') ? $request->jenis : 'semua';
        return $pdf->download("ruangan_{$slug}_" . date('Ymd') . '.pdf');
    }
}