<?php namespace App\Http\Controllers;
use App\Models\Kategori; use Illuminate\Http\Request;

class KategoriController extends Controller {
    public function index() { return view('kategori.index', ['kategoris' => Kategori::withCount('barangs')->paginate(10)]); }
    public function create() { return view('kategori.create'); }
    public function store(Request $req) {
        Kategori::create($req->validate(['nama_kategori' => 'required|string|max:255|unique:kategoris', 'deskripsi' => 'nullable|string']));
        return redirect()->route('kategori.index')->with('success','Kategori ditambahkan.');
    }
    public function show($id) { return view('kategori.show', ['kategori' => Kategori::withCount('barangs')->findOrFail($id)]); }
    public function edit($id) { return view('kategori.edit', ['kategori' => Kategori::findOrFail($id)]); }
    public function update(Request $req, $id) {
        Kategori::findOrFail($id)->update($req->validate(['nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,'.$id, 'deskripsi' => 'nullable|string']));
        return redirect()->route('kategori.index')->with('success','Kategori diperbarui.');
    }
    public function destroy($id) { Kategori::findOrFail($id)->delete(); return redirect()->route('kategori.index')->with('success','Kategori dihapus.'); }
}
