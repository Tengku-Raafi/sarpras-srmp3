@extends('layouts.app')
@section('title','Peminjaman Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Peminjaman Barang</h1>
    <p class="page-subtitle">Kelola dan konfirmasi permohonan peminjaman fasilitas sekolah</p>
  </div>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <select name="status" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['menunggu','disetujui','selesai','ditolak','batal'] as $s)
        <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
      @endforeach
    </select>

    <div class="table-toolbar-right">
      <a href="{{ route('peminjaman.excel') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#27AE60;border-color:#27AE60">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
      <a href="{{ route('peminjaman.pdf', request()->query()) }}"
         class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam / kegiatan...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Kegiatan</th>
        <th>Peminjam</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Barang</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($peminjamans as $p)
        <tr>
          <td data-label="Kode"><a href="{{ route('peminjaman.show', $p->id) }}" class="kode-link">{{ $p->kode_peminjaman }}</a></td>
          <td style="font-weight:700" data-label="Nama Kegiatan">{{ $p->nama_kegiatan }}</td>
          <td data-label="Peminjam">{{ $p->peminjam->name ?? '-' }}</td>
          <td data-label="Tgl Pinjam">{{ $p->tanggal_pinjam?->translatedFormat('d M Y') }}</td>
          <td data-label="Tgl Kembali">{{ $p->tanggal_kembali?->translatedFormat('d M Y') }}</td>
          <td data-label="Barang">{{ $p->items->count() }} item</td>
          <td data-label="Status">{!! $p->status_badge !!}</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
              <a href="{{ route('peminjaman.show', $p->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('peminjaman.destroy', $p->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Yakin hapus peminjaman {{ $p->nama_kegiatan }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Peminjaman"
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
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-bag-check" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada data peminjaman.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $peminjamans->links('partials.pagination') }}
</div>
@endsection