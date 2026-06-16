<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index', [
            'kategoris' => Kategori::withCount('barangs')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $req)
    {
        Kategori::create($req->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi'     => 'nullable|string',
        ]));

        return redirect()->route('kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function show($id)
    {
        return view('kategori.show', [
            'kategori' => Kategori::withCount('barangs')->findOrFail($id),
        ]);
    }

    public function edit($id)
    {
        return view('kategori.edit', ['kategori' => Kategori::findOrFail($id)]);
    }

    public function update(Request $req, $id)
    {
        Kategori::findOrFail($id)->update($req->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id,
            'deskripsi'     => 'nullable|string',
        ]));

        return redirect()->route('kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::withCount('barangs')->findOrFail($id);

        // Cegah hapus kategori yang masih dipakai barang.
        // Tanpa ini, kategori_id pada barang akan jadi NULL secara senyap (nullOnDelete).
        if ($kategori->barangs_count > 0) {
            return back()->with('error',
                "Kategori \"{$kategori->nama_kategori}\" tidak bisa dihapus karena masih dipakai oleh {$kategori->barangs_count} barang. " .
                "Pindahkan atau hapus barang tersebut terlebih dahulu."
            );
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori dihapus.');
    }
}