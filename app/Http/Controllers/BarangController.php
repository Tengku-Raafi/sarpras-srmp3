<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Support\BarangExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori')
            ->orderBy('created_at', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

        $kategoriAktif = null;
        if ($request->filled('kategori')) {
            $kategoriAktif = Kategori::find($request->kategori);
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($s) => $s
                ->where('nama_barang', 'like', "%$q%")
                ->orWhere('kode_barang', 'like', "%$q%")
            );
        }

        $barangs   = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('Barang.index', compact('barangs', 'kategoris', 'kategoriAktif'));
    }

    public function create(Request $request)
    {
        $kategoris     = Kategori::orderBy('nama_kategori')->get();
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        return view('Barang.create', compact('kategoris', 'kategoriAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori_id'   => 'required|exists:kategoris,id',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|in:baik,perlu_perbaikan,rusak',
            'tanggal_masuk' => 'required|date',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable|string',
            'label'         => 'required|array|size:' . (int) $request->input('jumlah', 1),
            'label.*'       => 'required|string|max:191',
        ], [
            'label.size' => 'Jumlah label harus sama dengan jumlah barang (:size unit).',
        ]);

        $labels = $data['label'];
        unset($data['label']);

        $barang = DB::transaction(function () use ($data, $labels) {
            $data['kode_barang'] = Barang::generateKode();
            $barang = Barang::create($data);

            // Unit baru mulai dengan kondisi seragam mengikuti kondisi yang dipilih
            // saat input — nanti bisa dibedakan per unit lewat halaman Edit.
            foreach ($labels as $i => $kodeLabel) {
                $barang->labels()->create([
                    'urutan'     => $i + 1,
                    'kode_label' => $kodeLabel,
                    'kondisi'    => $data['kondisi'],
                ]);
            }

            return $barang;
        });

        return redirect()
            ->route('barang.index', ['kategori' => $data['kategori_id']])
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $barang = Barang::with([
            'kategori',
            'labels',
            'laporanKerusakan' => fn($q) => $q->with(['ruangan', 'barangLabel'])->latest(),
            'pengadaan' => fn($q) => $q->with('ruangan')->where('status', 'selesai')->latest(),
        ])->findOrFail($id);

        return view('Barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang    = Barang::with('labels')->findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('Barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $data = $request->validate([
            'nama_barang'      => 'required|string|max:255',
            'jumlah'           => 'required|integer|min:1',
            'kondisi'          => 'required|in:baik,perlu_perbaikan,rusak',
            'tanggal_masuk'    => 'nullable|date',
            'harga_satuan'     => 'nullable|numeric|min:0',
            'keterangan'       => 'nullable|string',
            'label'            => 'required|array|size:' . (int) $request->input('jumlah', 1),
            'label.*'          => 'required|string|max:191',
            'label_kondisi'    => 'required|array|size:' . (int) $request->input('jumlah', 1),
            'label_kondisi.*'  => 'required|in:baik,perlu_perbaikan,rusak',
        ], [
            'label.size'          => 'Jumlah label harus sama dengan jumlah barang (:size unit).',
            'label_kondisi.size'  => 'Jumlah kondisi unit harus sama dengan jumlah barang (:size unit).',
        ]);

        // Mitra penyalur (kategori_id) sengaja TIDAK diterima dari form edit,
        // meskipun request mengirim field ini. Mitra ditentukan sekali saat
        // barang dibuat dan mengunci identitas label (format label memuat
        // nama mitra) serta riwayat pengadaan — mengubahnya di tengah jalan
        // akan membuat label & histori pengadaan lama jadi tidak konsisten
        // dengan mitra yang tercatat sekarang. Kalau mitra salah input,
        // solusinya hapus barang dan buat ulang, bukan edit.

        $labels       = $data['label'];
        $labelKondisi = $data['label_kondisi'];
        unset($data['label'], $data['label_kondisi']);

        DB::transaction(function () use ($barang, $data, $labels, $labelKondisi) {
            $barang->update($data);

            // Sinkronkan label + kondisi per unit sesuai urutan (update yang ada, buat yang baru)
            foreach ($labels as $i => $kodeLabel) {
                $barang->labels()->updateOrCreate(
                    ['urutan' => $i + 1],
                    ['kode_label' => $kodeLabel, 'kondisi' => $labelKondisi[$i]]
                );
            }
            // Hapus sisa label unit lama kalau jumlah barang berkurang
            $barang->labels()->where('urutan', '>', count($labels))->delete();

            // Kondisi utama barang mengikuti kondisi terburuk di antara unit-unitnya
            $barang->recalcKondisiFromLabels();
        });

        return redirect()
            ->route('barang.show', $barang->id)
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang     = Barang::findOrFail($id);
        $kategoriId = $barang->kategori_id;
        $barang->delete();

        return redirect()
            ->route('barang.index', ['kategori' => $kategoriId])
            ->with('success', 'Barang berhasil dihapus.');
    }

    // ── EXPORT EXCEL ──────────────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\BarangExcelBuilder.
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = BarangExcelBuilder::dataTable($barangs, $kategoriAktif);
        $writer      = new Xlsx($spreadsheet);

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        $namaFile = "barang_{$slug}_" . date('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // ── EXPORT PDF ────────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Barang.pdf', compact('barangs', 'kategoriAktif'))
                  ->setPaper('a4', 'landscape');

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("barang_{$slug}_" . date('Ymd') . '.pdf');
    }

    // ── CETAK LABEL PER UNIT ──────────────────────────────────
    // Logic pembuatan spreadsheet ada di App\Support\BarangExcelBuilder.
    public function printLabel($id)
    {
        $barang = Barang::with('labels')->findOrFail($id);

        $spreadsheet = BarangExcelBuilder::labelSheet($barang);
        $writer      = new Xlsx($spreadsheet);

        $namaFile = 'label_' . str()->slug($barang->nama_barang) . '_' . $barang->kode_barang . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}