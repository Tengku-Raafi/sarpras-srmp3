<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Mitra penyalur disimpan di tabel kategoris
class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount(['barangs', 'pengadaan'])->orderBy('nama_kategori')->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi'     => 'nullable|string',
            'ikon'          => ['required', Rule::in(array_keys(Kategori::IKON))],
        ], $this->pesan());

        Kategori::create($data);

        return redirect()->route('kategori.index')->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mitra = Kategori::findOrFail($id);

        return view('kategori.edit', compact('mitra'));
    }

    public function update(Request $request, $id)
    {
        $mitra = Kategori::findOrFail($id);

        $mitra->update($request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id,
            'deskripsi'     => 'nullable|string',
            'ikon'          => ['required', Rule::in(array_keys(Kategori::IKON))],
        ], $this->pesan()));

        return redirect()->route('kategori.index')->with('success', 'Mitra berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mitra = Kategori::withCount(['barangs', 'pengadaan'])->findOrFail($id);

        // Cegah hapus kalau mitra masih dipakai
        if ($mitra->barangs_count > 0 || $mitra->pengadaan_count > 0) {
            return back()->with('error',
                "Mitra \"{$mitra->nama_kategori}\" tidak bisa dihapus karena masih dipakai oleh " .
                "{$mitra->barangs_count} barang dan {$mitra->pengadaan_count} pengadaan."
            );
        }

        $mitra->delete();

        return redirect()->route('kategori.index')->with('success', 'Mitra berhasil dihapus.');
    }

    private function pesan(): array
    {
        return [
            'nama_kategori.required' => 'Nama mitra wajib diisi.',
            'nama_kategori.unique'   => 'Nama mitra sudah ada.',
            'ikon.required'          => 'Pilih salah satu ikon.',
            'ikon.in'                => 'Ikon tidak valid.',
        ];
    }
}
