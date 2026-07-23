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

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Barang di Gudang Ini
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Barang</th>
          <th>Kondisi</th>
          <th>Jumlah</th>
          <th>Status</th>
          <th>Label</th>
        </tr>
      </thead>
      <tbody>
        @forelse($ringkasan as $r)
          <tr>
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
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Belum ada barang yang pernah tercatat di gudang ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $ringkasan->links('partials.pagination') }}
</div>

@endsection
