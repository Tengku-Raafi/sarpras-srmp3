<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\Barang;
use App\Models\BarangLabel;
use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{

    public function index()
    {
        $gudangs = Gudang::withCount(['labels', 'pengadaan'])->orderBy('nama_gudang')->get();

        return view('gudang.index', compact('gudangs'));
    }

    public function create()
    {
        return view('gudang.create');
    }

    public function edit($id)
    {
        $gudang = Gudang::findOrFail($id);

        return view('gudang.edit', compact('gudang'));
    }

    public function show($id)
    {
        $gudang = Gudang::findOrFail($id);

        $barangs = Barang::whereHas('labels', fn($q) => $q->where('gudang_id', $id))
            ->with(['labels' => fn($q) => $q->where('gudang_id', $id)->orderBy('urutan')->with('ruangan')])
            ->orderBy('nama_barang')
            ->paginate(Pagination::perPage(10));

        // Ringkas per barang: jumlah unit, rentang label, status, dan kondisi
        // terburuk dari unit-unit yang tersimpan di gudang ini.
        $ringkasan = $barangs->getCollection()->map(function ($barang) {
            $labels        = $barang->labels;
            $masihDiGudang = $labels->whereNull('ruangan_id')->count();

            // Rincian ruangan tujuan: barang yang sudah keluar dari gudang ini,
            // dikelompokkan per ruangan, buat ditampilkan di popup detail.
            $tujuanRuangan = $labels->whereNotNull('ruangan_id')
                ->groupBy('ruangan_id')
                ->map(fn($grup) => (object) [
                    'nama_ruangan' => $grup->first()->ruangan?->nama_ruangan ?? 'Ruangan tidak diketahui',
                    'jumlah'       => $grup->count(),
                ])
                ->sortBy('nama_ruangan')
                ->values();

            return (object) [
                'barang'          => $barang,
                'jumlah'          => $labels->count(),
                'urutan_dari'     => $labels->min('urutan'),
                'urutan_sampai'   => $labels->max('urutan'),
                'masih_di_gudang' => $masihDiGudang,
                'sudah_keluar'    => $labels->count() - $masihDiGudang,
                'kondisi_badge'   => $this->kondisiTerburukBadge($labels),
                'tujuan_ruangan'  => $tujuanRuangan,
            ];
        });

        $barangs->setCollection($ringkasan);

        return view('gudang.show', ['gudang' => $gudang, 'ringkasan' => $barangs]);
    }

    private function kondisiTerburukBadge($labels): string
    {
        foreach (['rusak', 'perlu_perbaikan', 'baik'] as $prioritas) {
            if ($labels->contains('kondisi', $prioritas)) {
                return match ($prioritas) {
                    'rusak'           => '<span class="badge-rusak">RUSAK</span>',
                    'perlu_perbaikan' => '<span class="badge-perbaikan">PERLU PERBAIKAN</span>',
                    'baik'            => '<span class="badge-baik">BAIK</span>',
                };
            }
        }

        return '<span class="badge-status">-</span>';
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_gudang' => 'required|string|max:255|unique:gudangs',
            'keterangan'  => 'nullable|string',
        ]);

        Gudang::create($data);

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $gudang = Gudang::findOrFail($id);

        $data = $request->validate([
            'nama_gudang' => 'required|string|max:255|unique:gudangs,nama_gudang,'.$id,
            'keterangan'  => 'nullable|string',
        ]);

        $gudang->update($data);

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gudang = Gudang::withCount(['labels', 'pengadaan'])->findOrFail($id);

        // Cegah hapus kalau masih ada barang yang tersimpan di gudang ini
        if ($gudang->labels_count > 0) {
            return back()->with('error',
                "Gudang \"{$gudang->nama_gudang}\" tidak bisa dihapus karena masih ada ".
                "{$gudang->labels_count} unit barang tercatat di gudang ini. ".
                "Pindahkan atau proses barang tersebut terlebih dahulu."
            );
        }

        if ($gudang->pengadaan_count > 0) {
            return back()->with('error',
                "Gudang \"{$gudang->nama_gudang}\" tidak bisa dihapus karena memiliki ".
                "{$gudang->pengadaan_count} riwayat pengadaan yang mengambil dari gudang ini."
            );
        }

        $gudang->delete();

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil dihapus.');
    }
}