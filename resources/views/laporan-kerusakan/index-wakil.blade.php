@extends('layouts.app')
@section('title','Konfirmasi Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Konfirmasi Laporan Kerusakan</h1>
    <p class="page-subtitle">Tinjau dan konfirmasi laporan kerusakan fasilitas sekolah</p>
  </div>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <select name="status" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['menunggu','diproses','selesai','ditunda','ditolak'] as $s)
        <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
    <div class="table-toolbar-right">
      <a href="{{ route('laporan-kerusakan.pdf', request()->query()) }}"
         class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Ruangan</th>
        <th>Pelapor</th>
        <th>Tanggal</th>
        <th>Jumlah Rusak</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($laporans as $l)
        <tr>
          <td data-label="Kode"><a href="{{ route('konfirmasi-laporan.show', $l->id) }}" class="kode-link">{{ $l->kode_laporan }}</a></td>
          <td style="font-weight:700" data-label="Nama Barang">{{ $l->barang->nama_barang ?? '-' }}</td>
          <td data-label="Ruangan">{{ $l->ruangan->nama_ruangan ?? '-' }}</td>
          <td data-label="Pelapor">{{ $l->pelapor->name ?? '-' }}</td>
          <td data-label="Tanggal">{{ $l->tanggal_lapor?->translatedFormat('d M Y') }}</td>
          <td data-label="Jumlah Rusak">{{ $l->jumlah_rusak }} Unit</td>
          <td data-label="Status">{!! $l->status_badge !!}</td>
          <td class="td-aksi" data-label="Aksi">
            <a href="{{ route('konfirmasi-laporan.show', $l->id) }}" class="btn-icon btn-view" title="Detail & Konfirmasi">
              <i class="bi bi-eye"></i>
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-check2-circle" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Tidak ada laporan kerusakan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $laporans->links('partials.pagination') }}
</div>
@endsection