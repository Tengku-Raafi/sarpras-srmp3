@extends('layouts.app')
@section('title', 'Detail Gudang')

@push('styles')
<style>
  .gd-stat{display:flex;flex-direction:column;gap:6px;min-width:150px;max-width:210px}
  .gd-bar{display:flex;gap:2px;height:8px;border-radius:99px;overflow:hidden;background:#E5E7EB}
  .gd-bar span{display:block;height:100%;min-width:6px}
  .gd-bar .in{background:#3B82F6}
  .gd-bar .out{background:#F59E0B}
  .gd-legend{display:flex;gap:12px;flex-wrap:wrap;font-size:12px;color:var(--text-muted);white-space:nowrap}
  .gd-legend span{display:inline-flex;align-items:center;gap:5px}
  .gd-legend i{width:8px;height:8px;border-radius:50%}
  .gd-legend .in i{background:#3B82F6}
  .gd-legend .out i{background:#F59E0B}
  .gd-legend b{color:var(--tx-body);font-weight:800}
  [data-theme="dark"] .gd-bar{background:#2D3748}
  @media (max-width:768px){
    .gd-stat{align-items:flex-end;width:100%;max-width:200px}
    .gd-bar{width:100%}
    .gd-legend{justify-content:flex-end;gap:10px}
  }
</style>
@endpush

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">{{ $gudang->nama_gudang }}</h1>
    <p class="page-subtitle">{{ $gudang->keterangan ?: 'Ringkasan barang yang pernah tercatat di gudang ini' }}</p>
  </div>
  <a href="{{ route('gudang.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="table-card anim anim-2">
  <div class="table-toolbar">
    <span style="font-size:14px;font-weight:700">
      <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Barang di Gudang Ini
    </span>
    <span style="font-size:12px;color:var(--text-muted);margin-left:auto">
      <i class="bi bi-info-circle me-1"></i>Klik <strong>"Lihat Ruangan"</strong> untuk cek barang sudah dikirim ke ruangan mana saja
    </span>
  </div>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Barang</th>
        <th>Kondisi</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>Label</th>
        <th>Rincian</th>
      </tr>
    </thead>
    <tbody>
      @forelse($ringkasan as $i => $r)
        <tr @if($r->sudah_keluar > 0) role="button" data-bs-toggle="modal" data-bs-target="#tujuanModal{{ $i }}" style="cursor:pointer" title="Klik untuk lihat ruangan tujuan" @endif>
          <td data-label="Barang"><div class="td-val td-clip">{{ $r->barang->nama_barang }}</div></td>
          <td data-label="Kondisi"><div class="td-val">{!! $r->kondisi_badge !!}</div></td>
          <td data-label="Jumlah"><div class="td-val td-clip">{{ $r->jumlah }} unit</div></td>
          <td data-label="Status">
            <div class="td-val">@if($r->sudah_keluar === 0)
              <span class="badge-status" style="background:#DBEAFE;color:#1E40AF"><i class="bi bi-check-circle-fill me-1"></i>Semua di gudang</span>
            @elseif($r->masih_di_gudang === 0)
              <span class="badge-status" style="background:var(--chip-bg);color:var(--tx-body)"><i class="bi bi-box-arrow-up-right me-1"></i>Semua sudah keluar</span>
            @else
              <div class="gd-stat" title="{{ $r->masih_di_gudang }} di gudang, {{ $r->sudah_keluar }} sudah keluar">
                <div class="gd-bar"><span class="in" style="flex:{{ $r->masih_di_gudang }}"></span><span class="out" style="flex:{{ $r->sudah_keluar }}"></span></div>
                <div class="gd-legend">
                  <span class="in"><i></i><b>{{ $r->masih_di_gudang }}</b> di gudang</span>
                  <span class="out"><i></i><b>{{ $r->sudah_keluar }}</b> keluar</span>
                </div>
              </div>
            @endif</div>
          </td>
          <td data-label="Label">
            <div class="td-val td-clip">Unit {{ str_pad($r->urutan_dari, 2, '0', STR_PAD_LEFT) }}
            @if($r->urutan_dari !== $r->urutan_sampai)
              &ndash; {{ str_pad($r->urutan_sampai, 2, '0', STR_PAD_LEFT) }}
            @endif</div>
          </td>
          <td data-label="Rincian" class="td-aksi">
            <div class="td-val td-val--actions">@if($r->sudah_keluar > 0)
              <button type="button" class="btn-lihat-ruangan" data-bs-toggle="modal" data-bs-target="#tujuanModal{{ $i }}" title="Lihat ruangan tujuan">
                <i class="bi bi-geo-alt-fill"></i><span>Lihat Ruangan</span><i class="bi bi-chevron-right"></i>
              </button>
            @else
              <span style="color:var(--text-muted);font-size:12px">&mdash;</span>
            @endif</div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada barang yang pernah tercatat di gudang ini.</td></tr>
      @endforelse
    </tbody>
  </table>

  {{ $ringkasan->links('partials.pagination') }}
</div>

{{-- Popup rincian ruangan tujuan, satu per baris barang yang sudah ada unit keluar --}}
@foreach($ringkasan as $i => $r)
  @if($r->sudah_keluar > 0)
    <div class="modal fade" id="tujuanModal{{ $i }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content tujuan-modal">
          <div class="modal-header">
            <div class="tujuan-head-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="tujuan-head-text">
              <h5 class="modal-title">Ruangan Tujuan</h5>
              <div class="tujuan-head-sub">{{ $r->barang->nama_barang }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="tujuan-stats">
              <div class="tujuan-stat">
                <span class="tujuan-stat-num">{{ $r->jumlah }}</span>
                <span class="tujuan-stat-label">Total unit</span>
              </div>
              <div class="tujuan-stat tujuan-stat--gudang">
                <span class="tujuan-stat-num">{{ $r->masih_di_gudang }}</span>
                <span class="tujuan-stat-label">Di gudang</span>
              </div>
              <div class="tujuan-stat tujuan-stat--keluar">
                <span class="tujuan-stat-num">{{ $r->sudah_keluar }}</span>
                <span class="tujuan-stat-label">Sudah keluar</span>
              </div>
            </div>

            <div class="tujuan-list-title">Didistribusikan ke</div>
            <div class="tujuan-list">
              @foreach($r->tujuan_ruangan as $t)
                <div class="tujuan-item">
                  <span class="tujuan-item-icon"><i class="bi bi-door-open"></i></span>
                  <span class="tujuan-item-name">{{ $t->nama_ruangan }}</span>
                  <span class="tujuan-item-qty">{{ $t->jumlah }} unit</span>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif
@endforeach

@endsection