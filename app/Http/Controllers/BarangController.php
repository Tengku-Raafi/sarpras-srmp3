<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangLabel;
use App\Models\Gudang;
use App\Models\Kategori;
use App\Support\BarangExcelBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori')
            ->withCount([
                // Total unit yang PERNAH tercatat untuk barang ini (tidak berkurang
                // walau semua unit sudah keluar) — beda dari kolom `jumlah` yang
                // cuma nyimpen sisa stok nganggur.
                'labels as total_unit',
                // Unit yang sudah keluar/didistribusikan ke ruangan lewat pengadaan.
                'labels as unit_keluar' => fn($q) => $q->whereNotNull('ruangan_id'),
            ])
            ->orderBy('tanggal_masuk', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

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

        $barangs   = $query->paginate(Pagination::perPage(10))->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact('barangs', 'kategoris', 'kategoriAktif'));
    }

    public function create(Request $request)
    {
        $kategoris     = Kategori::orderBy('nama_kategori')->get();
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;
        $gudangs       = Gudang::orderBy('nama_gudang')->get();

        // Saran nama barang per mitra, supaya jenis yang sama tidak diketik beda-beda
        $namaBarang = Barang::select('kategori_id', 'nama_barang')->distinct()->orderBy('nama_barang')->get();

        return view('barang.create', compact('kategoris', 'kategoriAktif', 'gudangs', 'namaBarang'));
    }

    public function nomorLabel(Request $request)
    {
        $data = $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'tahun'       => 'required|digits:4',
        ]);

        $mitra = Kategori::findOrFail($data['kategori_id'])->nama_kategori;

        return response()->json([
            'terakhir' => Barang::nomorTerakhir(Barang::prefixLabel($data['nama'], $mitra, $data['tahun'])),
        ]);
    }

    // Label otomatis diberi nomor lanjutan di server; label ketikan manual dicek tidak kembar
    private function susunLabel(array $data, array $labels, array $manual): array
    {
        $mitra  = Kategori::findOrFail($data['kategori_id'])->nama_kategori;
        $prefix = Barang::prefixLabel($data['nama_barang'], $mitra, date('Y', strtotime($data['tanggal_masuk'])));

        $hasil = [];
        $dipakai = [];

        foreach ($labels as $i => $kode) {
            if (($manual[$i] ?? '0') !== '1') {
                continue;
            }
            $kunci = mb_strtolower($kode);
            if (isset($dipakai[$kunci]) || BarangLabel::kodeTerpakai($kode)) {
                throw ValidationException::withMessages(['label' => "Label {$kode} sudah dipakai. Ganti nomornya."]);
            }
            $dipakai[$kunci] = true;
            $hasil[$i] = ['kode' => $kode, 'nomor' => BarangLabel::nomorDariKode($kode) ?? $i + 1];
        }

        $nomor = Barang::nomorTerakhir($prefix);
        foreach (array_keys($labels) as $i) {
            if (isset($hasil[$i])) {
                continue;
            }
            do {
                $nomor++;
                $kode = $prefix . str_pad((string) $nomor, 2, '0', STR_PAD_LEFT);
            } while (isset($dipakai[mb_strtolower($kode)]));

            if (mb_strlen($kode) > 191) {
                throw ValidationException::withMessages(['label' => 'Nama barang terlalu panjang untuk dijadikan label.']);
            }
            $hasil[$i] = ['kode' => $kode, 'nomor' => $nomor];
        }

        ksort($hasil);

        return $hasil;
    }

    // "100.000" dari form dikembalikan jadi angka biasa sebelum divalidasi
    private function rapikanHarga(Request $request): void
    {
        $harga = (string) $request->input('harga_satuan');
        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $harga)) {
            $request->merge(['harga_satuan' => str_replace('.', '', $harga)]);
        }
    }

    public function store(Request $request)
    {
        $this->rapikanHarga($request);

        $request->merge([
            'gudang_id' => $request->filled('gudang_id') ? $request->gudang_id : null,
        ]);

        $data = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori_id'   => 'required|exists:kategoris,id',
            'gudang_id'     => 'nullable|exists:gudangs,id',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|in:baik,perlu_perbaikan,rusak',
            'tanggal_masuk' => 'required|date',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable|string',
            'label'         => 'required|array|size:' . (int) $request->input('jumlah', 1),
            'label.*'       => 'required|string|max:191',
            'label_manual'  => 'nullable|array',
        ], [
            'label.size' => 'Jumlah label harus sama dengan jumlah barang (:size unit).',
        ]);

        $labels   = $data['label'];
        $gudangId = $data['gudang_id'];
        $manual   = $data['label_manual'] ?? [];
        unset($data['label'], $data['gudang_id'], $data['label_manual']);

        // Dikunci supaya dua orang yang menyimpan bersamaan tidak mendapat nomor yang sama
        $barang = Cache::lock('simpan-label-barang', 30)->block(10, fn () => DB::transaction(function () use ($data, $labels, $gudangId, $manual) {
            $labels = $this->susunLabel($data, $labels, $manual);
            $data['kode_barang'] = Barang::generateKode();
            $barang = Barang::create($data);

            // Satu INSERT per 200 unit (bukan satu per unit) supaya simpan barang banyak tetap cepat
            $waktu = now();
            $baris = [];
            foreach ($labels as $i => $label) {
                $baris[] = [
                    'barang_id'  => $barang->id,
                    'urutan'     => $i + 1,
                    'nomor_label' => $label['nomor'],
                    'kode_label' => $label['kode'],
                    'kondisi'    => $data['kondisi'],
                    'gudang_id'  => $gudangId,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ];
            }
            foreach (array_chunk($baris, 200) as $bagian) {
                \App\Models\BarangLabel::insert($bagian);
            }

            return $barang;
        }));

        ActivityLog::catat('created', 'Barang', "Menambahkan barang '{$barang->nama_barang}' ({$data['jumlah']} unit)");

        return redirect()
            ->route('barang.index', ['kategori' => $data['kategori_id']])
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $barang = Barang::with([
            'kategori',
            'labels.gudang',
            'laporanKerusakan' => fn($q) => $q->with(['ruangan', 'barangLabel'])->latest(),
            'pengadaan' => fn($q) => $q->with('ruangan')->where('status', 'selesai')->latest(),
        ])->findOrFail($id);

        return view('barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang    = Barang::with('labels.ruangan')->findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $gudangs   = Gudang::orderBy('nama_gudang')->get();
        return view('barang.edit', compact('barang', 'kategoris', 'gudangs'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $this->rapikanHarga($request);

        $request->merge([
            'gudang_label' => collect($request->input('gudang_label', []))
                ->map(fn($v) => $v === '' ? null : $v)
                ->all(),
        ]);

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
            'gudang_label'     => 'nullable|array|size:' . (int) $request->input('jumlah', 1),
            'gudang_label.*'   => 'nullable|exists:gudangs,id',
        ], [
            'label.size'          => 'Jumlah label harus sama dengan jumlah barang (:size unit).',
            'label_kondisi.size'  => 'Jumlah kondisi unit harus sama dengan jumlah barang (:size unit).',
            'gudang_label.size'   => 'Jumlah gudang unit harus sama dengan jumlah barang (:size unit).',
        ]);

        $labels       = $data['label'];
        $labelKondisi = $data['label_kondisi'];
        $labelGudang  = $data['gudang_label'] ?? [];
        unset($data['label'], $data['label_kondisi'], $data['gudang_label']);

        // Cegah nambah stok lewat form edit — form ini buat koreksi data yang
        // salah input (misal typo jumlah), BUKAN buat restock/kedatangan baru.
        // Kalau ini kedatangan baru dari mitra, harus dibuatkan Barang baru
        // lewat menu Tambah Barang supaya tanggal_masuk & harga_satuan per
        // kedatangan enggak saling menimpa data kedatangan sebelumnya.
        // Mengurangi jumlah tetap diperbolehkan (buat benerin salah input).
        $jumlahSekarang = $barang->labels()->count();
        if (count($labels) > $jumlahSekarang) {
            return back()->withInput()->withErrors([
                'jumlah' => "Tidak bisa menambah jumlah unit lewat form edit (sekarang: {$jumlahSekarang} unit, " .
                    "diminta: " . count($labels) . " unit). Form edit ini hanya untuk mengoreksi data yang sudah ada. " .
                    "Kalau ini kedatangan barang baru dari mitra, gunakan menu Tambah Barang supaya tanggal masuk " .
                    "dan harga per kedatangan tercatat terpisah dari data barang ini.",
            ]);
        }

        // Hanya label yang diubah yang dicek, supaya data lama tetap bisa disimpan
        $lama = $barang->labels()->get()->keyBy('urutan');
        $hitung = array_count_values(array_map('mb_strtolower', $labels));
        foreach ($labels as $i => $kode) {
            $unit = $lama->get($i + 1);
            if ($unit && $unit->kode_label === $kode) {
                continue;
            }
            if ($hitung[mb_strtolower($kode)] > 1 || BarangLabel::kodeTerpakai($kode, $unit?->id)) {
                return back()->withInput()->withErrors(['label' => "Label {$kode} sudah dipakai. Ganti nomornya."]);
            }
        }

        try {
            DB::transaction(function () use ($barang, $data, $labels, $labelKondisi, $labelGudang) {
                // `jumlah` dari form cuma dipakai buat nentuin jumlah baris
                // label yang disinkronkan (lihat validasi size di atas) — bukan
                // buat langsung nimpa stok. Stok riil (`barang.jumlah`) dihitung
                // ulang di bawah dari unit yang beneran masih nganggur, supaya
                // gak ketimpa angka yang mentahnya dari form (yang termasuk unit
                // yang udah didistribusikan ke ruangan).
                unset($data['jumlah']);
                $barang->update($data);

                // Sinkronkan Label
                foreach ($labels as $i => $kodeLabel) {
                    $labelLama = $barang->labels()->where('urutan', $i + 1)->first();

                    // Unit yang sudah didistribusikan (ruangan_id terisi, artinya
                    // sudah "dipegang" oleh pengadaan) tidak boleh gudang_id-nya
                    // ditimpa dari form edit ini — form hanya boleh atur gudang
                    // untuk unit yang masih nganggur (belum didistribusi).
                    $sudahDidistribusi = $labelLama && $labelLama->ruangan_id !== null;

                    $barang->labels()->updateOrCreate(
                        ['urutan' => $i + 1],
                        [
                            'kode_label' => $kodeLabel,
                            'nomor_label' => BarangLabel::nomorDariKode($kodeLabel) ?? $labelLama?->nomor_label ?? $i + 1,
                            'kondisi'    => $labelKondisi[$i],
                            'gudang_id'  => $sudahDidistribusi
                                ? $labelLama->gudang_id
                                // Unit yang sudah punya gudang hanya boleh pindah ke gudang lain,
                                // tidak boleh dikosongkan (nanti tidak terlacak di mana-mana).
                                : (($labelGudang[$i] ?? null) ?: $labelLama?->gudang_id),
                        ]
                    );
                }

                // Cegah hapus unit yang sudah terpakai pengadaan (ruangan_id
                // atau pengadaan_id terisi) — hard delete di sini akan merusak
                // histori distribusi/pengadaan yang masih menunjuk ke label ini.
                $labelTerpakaiTapiMauDihapus = $barang->labels()
                    ->where('urutan', '>', count($labels))
                    ->where(function ($q) {
                        $q->whereNotNull('ruangan_id')->orWhereNotNull('pengadaan_id');
                    })
                    ->count();

                if ($labelTerpakaiTapiMauDihapus > 0) {
                    throw new \RuntimeException(
                        "Tidak bisa mengurangi jumlah unit: {$labelTerpakaiTapiMauDihapus} unit " .
                        "'{$barang->nama_barang}' sudah didistribusikan lewat pengadaan dan tidak boleh dihapus. " .
                        "Batalkan pengadaan terkait dulu jika ingin mengurangi jumlah."
                    );
                }

                $barang->labels()
                    ->where('urutan', '>', count($labels))
                    ->whereNull('ruangan_id')
                    ->whereNull('pengadaan_id')
                    ->delete();

                // Stok riil = unit yang masih nganggur (belum ke ruangan manapun).
                // Dihitung ulang, bukan diambil dari input form.
                $barang->update([
                    'jumlah' => $barang->labels()->whereNull('ruangan_id')->count(),
                ]);

                $barang->recalcKondisiFromLabels();
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        ActivityLog::catat('updated', 'Barang', "Mengubah data barang '{$barang->nama_barang}'");

        return redirect()
            ->route('barang.show', $barang->id)
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        $pengadaanAktif = $barang->pengadaan()
            ->whereIn('status', ['diajukan', 'diproses'])
            ->count();

        if ($pengadaanAktif > 0) {
            return back()->with('error',
                "Barang '{$barang->nama_barang}' tidak dapat dihapus karena masih memiliki " .
                "{$pengadaanAktif} pengadaan aktif (diajukan/diproses). " .
                "Selesaikan atau batalkan pengadaan tersebut terlebih dahulu.");
        }

        $kategoriId = $barang->kategori_id;
        $namaBarang = $barang->nama_barang;
        $barang->delete();

        ActivityLog::catat('deleted', 'Barang', "Menghapus barang '{$namaBarang}'");

        return redirect()
            ->route('barang.index', ['kategori' => $kategoriId])
            ->with('success', 'Barang berhasil dihapus.');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->withCount([
                'labels as total_unit',
                'labels as unit_keluar' => fn($q) => $q->whereNotNull('ruangan_id'),
            ])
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

    // Export PDF
    public function exportPdf(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::find($request->kategori) : null;

        $barangs = Barang::with('kategori')
            ->withCount([
                'labels as total_unit',
                'labels as unit_keluar' => fn($q) => $q->whereNotNull('ruangan_id'),
            ])
            ->when($request->filled('kategori'), fn($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('barang.pdf', compact('barangs', 'kategoriAktif'))
                  ->setPaper('a4', 'portrait');

        $slug     = $kategoriAktif ? strtolower(str_replace(' ', '_', $kategoriAktif->nama_kategori)) : 'semua';
        return $pdf->download("barang_{$slug}_" . date('Ymd') . '.pdf');
    }

    // Cetak Label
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