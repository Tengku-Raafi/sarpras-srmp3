@extends('layouts.app')
@section('title', 'Gudang')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Gudang</h1>
    <p class="page-subtitle">Gudang dipakai sebagai titik transit stok barang sebelum didistribusikan ke ruangan</p>
  </div>
  <a href="{{ route('gudang.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Tambah Gudang
  </a>
</div>

<div class="table-card anim anim-2">
  <table class="table-cards">
    <thead>
      <tr>
        <th>Nama Gudang</th>
        <th>Keterangan</th>
        <th style="width:110px">Barang</th>
        <th class="th-aksi" style="width:150px">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($gudangs as $g)
        <tr>
          <td style="font-weight:700" data-label="Nama Gudang">
            <div class="td-val"><i class="bi bi-house-gear me-2" style="color:var(--primary);font-size:17px;vertical-align:-2px"></i>{{ $g->nama_gudang }}</div>
          </td>
          <td data-label="Keterangan"><div class="td-val td-clip">{{ $g->keterangan ?: '-' }}</div></td>
          <td data-label="Barang"><div class="td-val td-clip">{{ $g->labels_count }} unit</div></td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('gudang.show', $g->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              <a href="{{ route('gudang.edit', $g->id) }}" class="btn-icon btn-edit" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="{{ route('gudang.destroy', $g->id) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon btn-delete"
                        data-confirm="Yakin hapus gudang {{ $g->nama_gudang }}?"
                        data-confirm-type="danger"
                        data-confirm-title="Hapus Gudang"
                        data-confirm-ok="Ya, Hapus"
                        title="Hapus">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div></div>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada gudang. Klik "Tambah Gudang" untuk menambahkan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
