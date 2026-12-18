@extends('layouts.app')
@section('title', 'Mitra Penyalur')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Mitra Penyalur</h1>
    <p class="page-subtitle">Mitra yang ditambahkan di sini otomatis muncul di menu dan form barang serta pengadaan</p>
  </div>
  <a href="{{ route('kategori.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Tambah Mitra
  </a>
</div>

<div class="table-card anim anim-2">
  <table class="table-cards">
    <thead>
      <tr>
        <th>Nama Mitra</th>
        <th>Deskripsi</th>
        <th style="width:110px">Barang</th>
        <th style="width:110px">Pengadaan</th>
        <th class="th-aksi" style="width:120px">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($kategoris as $k)
        @php $ik = $k->ikon_info; @endphp
        <tr>
          <td style="font-weight:700" data-label="Nama Mitra">
            <div class="td-val"><i class="bi {{ $ik['icon'] }} me-2" style="color:{{ $ik['color'] }};font-size:18px;vertical-align:-2px"></i>{{ $k->nama_kategori }}</div>
          </td>
          <td data-label="Deskripsi"><div class="td-val td-clip">{{ $k->deskripsi ?: '-' }}</div></td>
          <td data-label="Barang"><div class="td-val td-clip">{{ $k->barangs_count }} barang</div></td>
          <td data-label="Pengadaan"><div class="td-val td-clip">{{ $k->pengadaan_count }}</div></td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('kategori.edit', $k->id) }}" class="btn-icon btn-edit" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="{{ route('kategori.destroy', $k->id) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon btn-delete"
                        data-confirm="Yakin hapus mitra {{ $k->nama_kategori }}?"
                        data-confirm-type="danger"
                        data-confirm-title="Hapus Mitra"
                        data-confirm-ok="Ya, Hapus"
                        title="Hapus">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div></div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada mitra. Klik "Tambah Mitra" untuk menambahkan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
