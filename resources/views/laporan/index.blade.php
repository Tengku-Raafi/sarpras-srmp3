@extends('layouts.app')
@section('title','Laporan & Export')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Laporan Sarana dan Prasarana</h1>
    <p class="page-subtitle">Ringkasan kondisi inventaris fasilitas sekolah</p>
  </div>
</div>

<div class="stat-grid anim anim-2">
  <div class="stat-card">
    <div class="stat-icon blue"><i class="bi bi-box-seam" style="color:#2980B9;font-size:18px"></i></div>
    <div class="stat-label">Total Unit</div>
    <div class="stat-value">{{ number_format($stats['total_barang']) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="bi bi-check-circle" style="color:#27AE60;font-size:18px"></i></div>
    <div class="stat-label">Kondisi Baik</div>
    <div class="stat-value" style="color:#27AE60">{{ number_format($stats['barang_baik']) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon yellow"><i class="bi bi-tools" style="color:#D4AC0D;font-size:18px"></i></div>
    <div class="stat-label">Perlu Perbaikan</div>
    <div class="stat-value" style="color:#D4AC0D">{{ number_format($stats['perlu_perbaikan']) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red"><i class="bi bi-exclamation-triangle" style="color:var(--primary);font-size:18px"></i></div>
    <div class="stat-label">Rusak</div>
    <div class="stat-value" style="color:var(--primary)">{{ number_format($stats['barang_rusak']) }}</div>
  </div>
</div>

<div class="table-card anim anim-3" style="margin-top:20px">
  <form method="GET" class="table-toolbar" id="filterForm">
    <x-filter-dropdown name="kategori" :selected="request('kategori')"
      :options="['' => 'Semua Mitra'] + $kategoris->pluck('nama_kategori', 'id')->all()" />

    <x-filter-dropdown name="kondisi" :selected="request('kondisi')"
      :options="['' => 'Semua Kondisi', 'baik' => 'Baik', 'perlu_perbaikan' => 'Perlu Perbaikan', 'rusak' => 'Rusak']" />

    <div class="table-toolbar-right">
      <a href="{{ route('laporan.excel', request()->query()) }}"
         class="btn-outline-custom btn-sm-custom"
         style="color:#16A34A;border-color:#BBF7D0">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
      <a href="{{ route('laporan.pdf', request()->query()) }}"
         class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari barang..." onchange="this.form.submit()">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Mitra / Kategori</th>
        <th>Kondisi</th>
        <th>Jumlah</th>
        <th>Harga Satuan</th>
        <th>Tgl Masuk</th>
      </tr>
    </thead>
    <tbody>
      @forelse($barangs as $b)
        <tr>
          <td data-label="Kode Barang"><div class="td-val"><a href="{{ route('barang.show', $b->id) }}" class="kode-link">{{ $b->kode_barang }}</a></div></td>
          <td style="font-weight:700" data-label="Nama Barang"><div class="td-val td-clip">{{ $b->nama_barang }}</div></td>
          <td data-label="Mitra / Kategori"><div class="td-val td-clip">{{ $b->kategori->nama_kategori ?? '-' }}</div></td>
          <td data-label="Kondisi"><div class="td-val">{!! $b->kondisi_badge !!}</div></td>
          <td data-label="Jumlah"><div class="td-val td-clip">{{ number_format($b->total_unit ?? $b->jumlah) }} Unit</div></td>
          <td data-label="Harga Satuan"><div class="td-val td-clip">{{ $b->harga_satuan ? 'Rp ' . number_format($b->harga_satuan, 0, ',', '.') : '-' }}</div></td>
          <td data-label="Tgl Masuk"><div class="td-val td-clip">{{ $b->tanggal_masuk?->translatedFormat('d M Y') ?? '-' }}</div></td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Tidak ada data barang.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $barangs->links('partials.pagination') }}
</div>
@endsection