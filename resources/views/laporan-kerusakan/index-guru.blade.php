@extends('layouts.app')
@section('title','Pengajuan Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Pengajuan Laporan Kerusakan</h1>
    <p class="page-subtitle">Daftar laporan kerusakan yang Anda ajukan</p>
  </div>
  <a href="{{ route('pengajuan-laporan.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Ajukan Laporan
  </a>
</div>

<div class="table-card anim anim-2">
  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Ruangan</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th class="th-aksi">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($laporans as $l)
        <tr>
          <td data-label="Kode"><div class="td-val"><a href="{{ route('pengajuan-laporan.show', $l->id) }}" class="kode-link">{{ $l->kode_laporan }}</a></div></td>
          <td style="font-weight:700" data-label="Nama Barang"><div class="td-val td-clip">{{ $l->barang->nama_barang ?? '-' }}</div></td>
          <td data-label="Ruangan"><div class="td-val td-clip">{{ $l->ruangan->nama_ruangan ?? '-' }}</div></td>
          <td style="color:var(--text-muted)" data-label="Deskripsi"><div class="td-val td-clip">{{ Str::limit($l->deskripsi_kerusakan, 45) }}</div></td>
          <td data-label="Tanggal"><div class="td-val td-clip">{{ $l->tanggal_lapor?->translatedFormat('d M Y') }}</div></td>
          <td data-label="Status"><div class="td-val">{!! $l->status_badge !!}</div></td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('pengajuan-laporan.show', $l->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              @if($l->status === 'menunggu')
                <a href="{{ route('pengajuan-laporan.edit', $l->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('pengajuan-laporan.destroy', $l->id) }}" style="display:inline">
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
          <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-exclamation-triangle" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada laporan yang diajukan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $laporans->links('partials.pagination') }}
</div>

@endsection