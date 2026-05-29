@extends('layouts.app')
@section('title','Peminjaman Barang Saya')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Peminjaman Barang</h1>
    <p class="page-subtitle">Daftar permohonan peminjaman yang Anda ajukan</p>
  </div>
  <a href="{{ route('peminjaman-barang.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Ajukan Peminjaman
  </a>
</div>

<div class="table-card anim anim-2">
  <table>
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Kegiatan</th>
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
          <td><a href="{{ route('peminjaman-barang.show', $p->id) }}" class="kode-link">{{ $p->kode_peminjaman }}</a></td>
          <td style="font-weight:700">{{ $p->nama_kegiatan }}</td>
          <td>{{ $p->tanggal_pinjam?->format('d M Y') }}</td>
          <td>{{ $p->tanggal_kembali?->format('d M Y') }}</td>
          <td>{{ $p->items->count() }} item</td>
          <td>{!! $p->status_badge !!}</td>
          <td>
            <div class="action-btns">
              <a href="{{ route('peminjaman-barang.show', $p->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if($p->status === 'menunggu')
                <form method="POST" action="{{ route('peminjaman-barang.destroy', $p->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Batalkan peminjaman {{ $p->kode_peminjaman }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Batalkan Peminjaman"
                          data-confirm-ok="Ya, Batalkan"
                          title="Batalkan">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-bag-check" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada permohonan peminjaman.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $peminjamans->links('partials.pagination') }}
</div>

@endsection