@extends('layouts.app')
@section('title', 'Data Barang' . ($kategoriAktif ? ' — '.$kategoriAktif->nama_kategori : ''))
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">
      {{ $kategoriAktif ? 'Barang — '.$kategoriAktif->nama_kategori : 'Data Barang Sarana dan Prasarana' }}
    </h1>
    <p class="page-subtitle">
      {{ $kategoriAktif
        ? 'Inventaris barang penyaluran dari mitra '.$kategoriAktif->nama_kategori
        : 'Kelola seluruh inventaris barang dari semua mitra penyalur' }}
    </p>
  </div>
  @if(auth()->user()->isAdmin())
    <a href="{{ route('barang.create', ['kategori' => request('kategori')]) }}" class="btn-primary-custom">
      <i class="bi bi-plus-lg"></i>
      Tambah {{ $kategoriAktif ? $kategoriAktif->nama_kategori : 'Barang' }}
    </a>
  @endif
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    @if(request('kategori'))
      <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    @endif

    <select name="kondisi" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Kondisi</option>
      <option value="baik"            {{ request('kondisi')==='baik'?'selected':'' }}>Baik</option>
      <option value="perlu_perbaikan" {{ request('kondisi')==='perlu_perbaikan'?'selected':'' }}>Perlu Perbaikan</option>
      <option value="rusak"           {{ request('kondisi')==='rusak'?'selected':'' }}>Rusak</option>
    </select>

    <select name="sort" class="filter-select" onchange="this.form.submit()">
      <option value="desc" {{ request('sort','desc')==='desc'?'selected':'' }}>Terbaru</option>
      <option value="asc"  {{ request('sort')==='asc'?'selected':'' }}>Terlama</option>
    </select>

    <div class="table-toolbar-right">
      @if(auth()->user()->isAdmin())
        <a href="{{ route('barang.export.excel', array_filter(['kategori'=>request('kategori')])) }}"
           class="btn-outline-custom btn-sm-custom" style="color:#27AE60;border-color:#27AE60">
          <i class="bi bi-file-earmark-excel"></i> Excel
        </a>
        <a href="{{ route('barang.export.pdf', array_filter(['kategori'=>request('kategori')])) }}"
           class="btn-outline-custom btn-sm-custom" style="color:#C0392B;border-color:#C0392B">
          <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
      @endif
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        @if(!$kategoriAktif)<th>Kategori/Mitra</th>@endif
        <th>Tanggal Masuk</th>
        <th>Kondisi</th>
        <th style="text-align:right">Total Unit</th>
        <th style="text-align:right">Keluar</th>
        <th style="text-align:right">Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($barangs as $b)
        <tr>
          <td data-label="Kode Barang"><a href="{{ route('barang.show', $b->id) }}" class="kode-link">{{ $b->kode_barang }}</a></td>
          <td data-label="Nama Barang" style="font-weight:700">{{ $b->nama_barang }}</td>
          @if(!$kategoriAktif)<td data-label="Kategori/Mitra">{{ $b->kategori->nama_kategori ?? '-' }}</td>@endif
          <td data-label="Tanggal Masuk">{{ $b->tanggal_masuk?->translatedFormat('d M Y') ?? '-' }}</td>
          <td data-label="Kondisi">{!! $b->kondisi_badge !!}</td>
          <td data-label="Total Unit" style="text-align:right;font-weight:700">{{ number_format($b->total_unit) }} Unit</td>
          <td data-label="Keluar" style="text-align:right">{{ number_format($b->unit_keluar) }} Unit</td>
          <td data-label="Stok" style="text-align:right;font-weight:700;color:#27AE60">{{ number_format($b->total_unit - $b->unit_keluar) }} Unit</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
              <a href="{{ route('barang.show', $b->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if(auth()->user()->isAdmin())
                <a href="{{ route('barang.edit', $b->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('barang.destroy', $b->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Yakin hapus barang {{ $b->nama_barang }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Barang"
                          data-confirm-ok="Ya, Hapus"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="{{ $kategoriAktif ? 8 : 9 }}" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada data barang{{ $kategoriAktif ? ' untuk '.$kategoriAktif->nama_kategori : '' }}.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $barangs->links('partials.pagination') }}
</div>
@endsection