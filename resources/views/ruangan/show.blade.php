@extends('layouts.app')
@section('title','Detail Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">{{ $ruangan->nama_ruangan }}</h1>
    <p class="page-subtitle">{{ $ruangan->kode_ruangan }} &nbsp;·&nbsp;
      {{ $ruangan->jenis === 'sekolah' ? 'Ruangan Sekolah' : 'Ruangan Asrama' }}
    </p>
  </div>
  <div class="d-flex gap-2">
    @if(auth()->user()->isAdmin())
      <a href="{{ route('ruangan.edit', $ruangan->id) }}" class="btn-primary-custom">
        <i class="bi bi-pencil"></i> Edit
      </a>
    @endif
    <a href="{{ route('ruangan.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="row g-4">

  {{-- ── Kolom kiri: info ruangan ── --}}
  <div class="col-lg-4 anim anim-2">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-building me-2" style="color:var(--primary)"></i>Info Ruangan
      </div>
      <div class="detail-row">
        <span class="detail-label">Kode Ruangan</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $ruangan->kode_ruangan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Nama Ruangan</span>
        <span class="detail-value">{{ $ruangan->nama_ruangan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Jenis</span>
        <span class="detail-value">
          @if($ruangan->jenis === 'sekolah')
            <span class="badge-status" style="background:#EBF5FB;color:#1A5276">
              <i class="bi bi-building me-1"></i>Sekolah
            </span>
          @else
            <span class="badge-status" style="background:#EAFAF1;color:#1E8449">
              <i class="bi bi-house me-1"></i>Asrama
            </span>
          @endif
        </span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Kapasitas</span>
        <span class="detail-value">{{ $ruangan->kapasitas ? number_format($ruangan->kapasitas).' orang' : '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Keterangan</span>
        <span class="detail-value">{{ $ruangan->keterangan ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Ditambahkan</span>
        <span class="detail-value">{{ $ruangan->created_at->translatedFormat('d F Y') }}</span>
      </div>
    </div>

    @if(auth()->user()->isAdmin())
      <div class="mt-3">
        <form method="POST" action="{{ route('ruangan.destroy', $ruangan->id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                  style="color:#C0392B;border-color:#FECACA"
                  data-confirm="Yakin hapus ruangan {{ $ruangan->nama_ruangan }}?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Ruangan"
                  data-confirm-ok="Ya, Hapus">
            <i class="bi bi-trash"></i> Hapus Ruangan Ini
          </button>
        </form>
      </div>
    @endif
  </div>

  {{-- ── Kolom kanan: riwayat distribusi ── --}}
  <div class="col-lg-8 anim anim-3">
    <div class="table-card">
      <div class="table-toolbar">
        <span style="font-size:14px;font-weight:700">
          <i class="bi bi-arrow-down-circle me-2" style="color:var(--primary)"></i>
          Riwayat Distribusi Barang
          <span class="badge-status ms-2" style="background:#F3F4F6;color:#374151">
            {{ $distribusi->count() }} distribusi
          </span>
        </span>
      </div>
      <div style="max-height:340px;overflow-y:auto">
        <table class="table-cards">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Nama Barang</th>
              <th>Mitra</th>
              <th>Jumlah</th>
              <th>Tanggal</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($distribusi as $d)
              <tr>
                <td data-label="Kode">
                  <a href="{{ route('pengadaan.show', $d->id) }}" class="kode-link">
                    {{ $d->kode_pengadaan }}
                  </a>
                </td>
                <td style="font-weight:700" data-label="Nama Barang">{{ $d->nama_barang }}</td>
                <td data-label="Mitra">{{ $d->kategori->nama_kategori ?? '-' }}</td>
                <td data-label="Jumlah">{{ number_format($d->jumlah) }} Unit</td>
                <td data-label="Tanggal">{{ $d->tanggal_pengadaan?->translatedFormat('d M Y') }}</td>
                <td style="color:var(--text-muted);font-size:13px" data-label="Keterangan">
                  {{ $d->keterangan ? \Str::limit($d->keterangan, 40) : '-' }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">
                  <i class="bi bi-arrow-down-circle" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
                  Belum ada distribusi barang ke ruangan ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection