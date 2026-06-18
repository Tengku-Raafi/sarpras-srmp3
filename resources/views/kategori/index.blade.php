@extends('layouts.app')
@section('title','Kategori Barang')
@section('content')
<div class="page-header flex items-center justify-between">
  <div><h1 class="page-title">Kategori Barang</h1></div>
  <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>
<div class="table-card">
  <table class="table-cards">
    <thead><tr><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Barang</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($kategoris as $k)
        <tr>
          <td style="font-weight:600" data-label="Nama Kategori">{{ $k->nama_kategori }}</td>
          <td style="color:var(--text-muted)" data-label="Deskripsi">{{ $k->deskripsi??'-' }}</td>
          <td data-label="Jumlah Barang">{{ $k->barangs_count }} barang</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
              <a href="{{ route('kategori.edit',$k->id) }}" class="btn-icon btn-edit"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>
              <form method="POST" action="{{ route('kategori.destroy',$k->id) }}" style="display:inline">@csrf @method('DELETE')<button type="submit" class="btn-icon btn-delete" data-confirm="Hapus kategori {{ $k->nama_kategori }}?"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg></button></form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:32px">Belum ada kategori.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="pagination-wrapper"><span>{{ $kategoris->total() }} kategori</span>{{ $kategoris->links('partials.pagination') }}</div>
</div>
@endsection
