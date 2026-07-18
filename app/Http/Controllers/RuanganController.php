<?php

namespace App\Http\Controllers;

use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use App\Support\RuanganExcelBuilder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $ruangans = Ruangan::query()
            ->when($request->filled('jenis'),  fn($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('search'), fn($q) => $q->where('nama_ruangan', 'like', '%'.$request->search.'%')
                                                            ->orWhere('kode_ruangan', 'like', '%'.$request->search.'%'))
            ->orderBy('created_at', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('Ruangan.index', compact('ruangans'));
    }

    public function create()
    {
        return view('Ruangan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_ruangan' => 'required|string|max:50|unique:ruangans',
            'nama_ruangan' => 'required|string|max:255',
            'jenis'        => 'required|in:sekolah,asrama',
            'kapasitas'    => 'nullable|integer|min:1',
            'keterangan'   => 'nullable|string',
        ]);

        Ruangan::create($data);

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

        return view('Ruangan.show', compact('ruangan', 'distribusi'));
    }

    public function edit($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('Ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $data = $request->validate([
            'kode_ruangan' => 'required|string|max:50|unique:ruangans,kode_ruangan,'.$id,
            'nama_ruangan' => 'required|string|max:255',
            'jenis'        => 'required|in:sekolah,asrama',
            'kapasitas'    => 'nullable|integer|min:1',
            'keterangan'   => 'nullable|string',
        ]);

        $ruangan->update($data);

        return redirect()->route('ruangan.show', $ruangan->id)
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::withCount('pengadaan')->findOrFail($id);

        // Cegah hapus ruangan yang masih punya riwayat distribusi/pengadaan.
        // Tanpa ini, ruangan_id pada pengadaan akan jadi NULL secara senyap (nullOnDelete),
        // sehingga histori distribusi barang ke ruangan ini hilang.
        if ($ruangan->pengadaan_count > 0) {
            return back()->with('error',
                "Ruangan \"{$ruangan->nama_ruangan}\" tidak bisa dihapus karena memiliki {$ruangan->pengadaan_count} riwayat pengadaan/distribusi. ".
                "Hapus atau pindahkan data tersebut terlebih dahulu."
            );
        }

        $ruangan->delete();

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\RuanganExcelBuilder.
    public function exportExcel(Request $request)
    {
        $ruangans = Ruangan::withCount('pengadaan')
            ->when($request->filled('jenis'),  fn($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('search'), fn($q) => $q->where('nama_ruangan', 'like', '%'.$request->search.'%')
                                                            ->orWhere('kode_ruangan', 'like', '%'.$request->search.'%'))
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

    // ── EXPORT PDF ────────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $ruangans = Ruangan::withCount('pengadaan')
            ->when($request->filled('jenis'),  fn($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('search'), fn($q) => $q->where('nama_ruangan', 'like', '%'.$request->search.'%')
                                                            ->orWhere('kode_ruangan', 'like', '%'.$request->search.'%'))
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Ruangan.pdf', compact('ruangans'))
                  ->setPaper('a4', 'landscape');

        $slug = $request->filled('jenis') ? $request->jenis : 'semua';
        return $pdf->download("ruangan_{$slug}_" . date('Ymd') . '.pdf');
    }
}