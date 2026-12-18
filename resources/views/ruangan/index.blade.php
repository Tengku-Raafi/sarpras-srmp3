@extends('layouts.app')
@section('title','Data Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Data Ruangan</h1>
    <p class="page-subtitle">Kelola daftar ruangan sekolah dan asrama SRMP 3 Pekanbaru</p>
  </div>
  @if(auth()->user()->isAdmin())
    <a href="{{ route('ruangan.create') }}" class="btn-primary-custom">
      <i class="bi bi-plus-lg"></i> Tambah Ruangan
    </a>
  @endif
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <x-filter-dropdown name="jenis" :selected="request('jenis')"
      :options="['' => 'Semua Jenis', 'sekolah' => 'Sekolah', 'asrama' => 'Asrama']" />
    <x-filter-dropdown name="sort" :selected="request('sort', 'desc')"
      :options="['desc' => 'Terbaru', 'asc' => 'Terlama']" />

    <div class="table-toolbar-right">
      @if(auth()->user()->isAdmin())
      <a href="{{ route('ruangan.export.excel', request()->query()) }}" class="btn-outline-custom btn-sm-custom"
         style="color:#16A34A;border-color:#BBF7D0">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
      <a href="{{ route('ruangan.export.pdf', request()->query()) }}" class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <a href="{{ route('ruangan.export.dbr.all', request()->query()) }}" class="btn-outline-custom btn-sm-custom"
         style="color:#2563EB;border-color:#BFDBFE" title="Export DBR semua ruangan (1 file, tiap ruangan 1 sheet)">
        <i class="bi bi-file-earmark-spreadsheet"></i> DBR Semua
      </a>
      @endif
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ruangan...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode Ruangan</th>
        <th>Nama Ruangan</th>
        <th>Jenis</th>
        <th>Kapasitas</th>
        <th class="th-aksi">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($ruangans as $r)
        <tr>
          <td data-label="Kode Ruangan"><div class="td-val"><a href="{{ route('ruangan.show', $r->id) }}" class="kode-link">{{ $r->kode_ruangan }}</a></div></td>
          <td style="font-weight:700" data-label="Nama Ruangan"><div class="td-val td-clip">{{ $r->nama_ruangan }}</div></td>
          <td data-label="Jenis">
            <div class="td-val">@if($r->jenis === 'sekolah')
              <span class="badge-status" style="background:#EBF5FB;color:#1A5276">
                <i class="bi bi-building me-1"></i>Sekolah
              </span>
            @else
              <span class="badge-status" style="background:#EAFAF1;color:#1E8449">
                <i class="bi bi-house me-1"></i>Asrama
              </span>
            @endif</div>
          </td>
          <td data-label="Kapasitas"><div class="td-val td-clip">{{ $r->kapasitas ? number_format($r->kapasitas).' orang' : '-' }}</div></td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('ruangan.show', $r->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if(auth()->user()->isAdmin())
                <a href="{{ route('ruangan.edit', $r->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('ruangan.destroy', $r->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Yakin hapus ruangan {{ $r->nama_ruangan }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Ruangan"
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
          <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-building" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada data ruangan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $ruangans->links('partials.pagination') }}
</div>
@endsection