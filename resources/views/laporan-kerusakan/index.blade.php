@extends('layouts.app')
@section('title','Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Laporan Kerusakan Barang</h1>
    <p class="page-subtitle">Kelola dan pantau status perbaikan fasilitas sekolah</p>
  </div>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <x-filter-dropdown name="status" :selected="request('status')"
      :options="['' => 'Semua Status'] + collect(['menunggu','diproses','selesai','ditolak','ditunda'])->mapWithKeys(fn($s) => [$s => ucfirst($s)])->all()" />

    <div class="table-toolbar-right">
      <a href="{{ route('laporan-kerusakan.excel') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#27AE60;border-color:#27AE60">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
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

  <table class="table-cards tbl-laporan">
    <thead>
      <tr>
        <th>Kode Laporan</th>
        <th>Nama Barang</th>
        <th>Ruangan</th>
        <th>Pelapor</th>
        <th>Tanggal Lapor</th>
        <th>Jml Rusak</th>
        <th>Status</th>
        <th>Dikonfirmasi Oleh</th>
        <th class="th-aksi">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($laporans as $l)
        <tr>
          <td data-label="Kode Laporan"><div class="td-val"><a href="{{ route('laporan-kerusakan.show', $l->id) }}" class="kode-link">{{ $l->kode_laporan }}</a></div></td>
          <td style="font-weight:700" data-label="Nama Barang"><div class="td-val td-clip clip-nama" title="{{ $l->barang->nama_barang ?? '' }}">{{ $l->barang->nama_barang ?? '-' }}</div></td>
          <td data-label="Ruangan"><div class="td-val td-clip clip-ruang" title="{{ $l->ruangan->nama_ruangan ?? '' }}">{{ $l->ruangan->nama_ruangan ?? '-' }}</div></td>
          <td data-label="Pelapor"><div class="td-val td-clip clip-pelapor" title="{{ $l->pelapor->name ?? '' }}">{{ $l->pelapor->name ?? '-' }}</div></td>
          <td data-label="Tanggal Lapor" class="col-nowrap"><div class="td-val td-clip">{{ $l->tanggal_lapor?->format('d M Y') }}</div></td>
          <td style="text-align:center" data-label="Jml Rusak"><div class="td-val td-clip">{{ $l->jumlah_rusak }}</div></td>
          <td data-label="Status"><div class="td-val">{!! $l->status_badge !!}</div></td>
          <td style="font-size:12.5px;color:var(--text-muted)" data-label="Dikonfirmasi Oleh">
            <div class="td-val td-clip clip-konf" title="{{ $l->konfirmator->name ?? '' }}">{{ $l->konfirmator->name ?? '-' }}
            @if($l->dikonfirmasi_at)
              <br><span style="font-size:11px">{{ $l->dikonfirmasi_at->format('d M Y') }}</span>
            @endif</div>
          </td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('laporan-kerusakan.show', $l->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if(in_array($l->status, ['menunggu','diproses','ditunda']))
                <a href="{{ route('laporan-kerusakan.edit', $l->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
              @endif
              @if($l->status === 'menunggu')
                <form method="POST" action="{{ route('laporan-kerusakan.destroy', $l->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Hapus laporan kerusakan {{ $l->barang->nama_barang ?? $l->kode_laporan }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Laporan"
                          data-confirm-ok="Ya, Hapus"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              @endif
            </div></div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-exclamation-triangle" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada laporan kerusakan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $laporans->links('partials.pagination') }}
</div>
@endsection