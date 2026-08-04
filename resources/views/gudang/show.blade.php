@extends('layouts.app')
@section('title', 'Detail Gudang')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">{{ $gudang->nama_gudang }}</h1>
    <p class="page-subtitle">{{ $gudang->keterangan ?: 'Ringkasan barang yang pernah tercatat di gudang ini' }}</p>
  </div>
  <a href="{{ route('school-setting.edit') }}" class="btn-outline-custom">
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
          <td data-label="Barang">{{ $r->barang->nama_barang }}</td>
          <td data-label="Kondisi">{!! $r->kondisi_badge !!}</td>
          <td data-label="Jumlah">{{ $r->jumlah }} unit</td>
          <td data-label="Status">
            @if($r->sudah_keluar === 0)
              <span class="badge-status" style="background:#DBEAFE;color:#1E40AF">MASIH DI GUDANG</span>
            @elseif($r->masih_di_gudang === 0)
              <span class="badge-status" style="background:#F3F4F6;color:#374151">SUDAH KELUAR SEMUA</span>
            @else
              <span class="badge-status" style="background:#FEF3C7;color:#92400E">
                {{ $r->masih_di_gudang }} di gudang, {{ $r->sudah_keluar }} sudah keluar
              </span>
            @endif
          </td>
          <td data-label="Label">
            Unit {{ str_pad($r->urutan_dari, 2, '0', STR_PAD_LEFT) }}
            @if($r->urutan_dari !== $r->urutan_sampai)
              &ndash; {{ str_pad($r->urutan_sampai, 2, '0', STR_PAD_LEFT) }}
            @endif
          </td>
          <td data-label="Rincian" class="td-aksi">
            @if($r->sudah_keluar > 0)
              <button type="button" class="btn-icon btn-view" data-bs-toggle="modal" data-bs-target="#tujuanModal{{ $i }}" title="Lihat ruangan tujuan" style="white-space:nowrap;width:auto;padding:4px 10px">
                <i class="bi bi-signpost-split"></i> Lihat Ruangan
              </button>
            @else
              <span style="color:var(--text-muted);font-size:12px">&mdash;</span>
            @endif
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
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-signpost-split me-2" style="color:var(--primary)"></i>
              Ruangan Tujuan &mdash; {{ $r->barang->nama_barang }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <p class="text-muted" style="font-size:13px">
              Dari {{ $r->jumlah }} unit di gudang ini, {{ $r->sudah_keluar }} unit sudah didistribusikan ke ruangan berikut:
            </p>
            <table class="table table-sm mb-0">
              <thead>
                <tr><th>Ruangan</th><th class="text-end">Jumlah Unit</th></tr>
              </thead>
              <tbody>
                @foreach($r->tujuan_ruangan as $t)
                  <tr>
                    <td>{{ $t->nama_ruangan }}</td>
                    <td class="text-end">{{ $t->jumlah }} unit</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  @endif
@endforeach

@endsection