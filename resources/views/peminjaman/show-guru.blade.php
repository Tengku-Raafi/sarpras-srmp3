@extends('layouts.app')
@section('title','Detail Peminjaman Saya')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Peminjaman</h1>
    <p class="page-subtitle">{{ $peminjaman->kode_peminjaman }}</p>
  </div>
  <a href="{{ route('peminjaman-barang.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-6">

    {{-- INFO PEMINJAMAN --}}
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-bag-check me-2" style="color:var(--primary)"></i>Informasi Peminjaman
      </div>
      <div class="detail-row">
        <span class="detail-label">Kode Peminjaman</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $peminjaman->kode_peminjaman }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Status</span>
        <span class="detail-value">{!! $peminjaman->status_badge !!}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Nama Kegiatan</span>
        <span class="detail-value">{{ $peminjaman->nama_kegiatan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Pinjam</span>
        <span class="detail-value">{{ $peminjaman->tanggal_pinjam?->translatedFormat('d F Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Kembali</span>
        <span class="detail-value">{{ $peminjaman->tanggal_kembali?->translatedFormat('d F Y') }}</span>
      </div>
      @if($peminjaman->catatan)
        <div class="detail-row">
          <span class="detail-label">Catatan</span>
          <span class="detail-value">{{ $peminjaman->catatan }}</span>
        </div>
      @endif
      @if($peminjaman->konfirmator)
        <div class="detail-row">
          <span class="detail-label">Dikonfirmasi Oleh</span>
          <span class="detail-value">{{ $peminjaman->konfirmator->name }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Waktu Konfirmasi</span>
          <span class="detail-value">{{ $peminjaman->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</span>
        </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Diajukan</span>
        <span class="detail-value">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
    </div>

    {{-- CETAK SURAT --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat bukti peminjaman ini dalam format PDF lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('peminjaman.pdf.single', $peminjaman->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-pdf"></i> Cetak Surat Bukti Peminjaman
      </a>
    </div>

    {{-- BATALKAN --}}
    @if($peminjaman->status === 'menunggu')
      <div class="mt-3">
        <form method="POST" action="{{ route('peminjaman-barang.destroy', $peminjaman->id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                  style="color:#C0392B;border-color:#FECACA"
                  data-confirm="Batalkan peminjaman {{ $peminjaman->kode_peminjaman }}?"
                  data-confirm-type="danger"
                  data-confirm-title="Batalkan Peminjaman"
                  data-confirm-ok="Ya, Batalkan">
            <i class="bi bi-x-circle"></i> Batalkan Peminjaman
          </button>
        </form>
      </div>
    @endif

  </div>

  {{-- DAFTAR BARANG --}}
  <div class="col-lg-6">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Daftar Barang ({{ $peminjaman->items->count() }} item)
      </div>
      @forelse($peminjaman->items as $item)
        <div class="detail-row">
          <span class="detail-label">{{ $item->barang->nama_barang ?? '-' }}</span>
          <span class="detail-value">
            {{ $item->jumlah }} unit
            @if($item->kondisi_kembali)
              &nbsp;•&nbsp;{{ ucfirst(str_replace('_', ' ', $item->kondisi_kembali)) }}
            @endif
          </span>
        </div>
      @empty
        <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px">
          <i class="bi bi-box-seam" style="font-size:28px;display:block;margin-bottom:8px;opacity:.35"></i>
          Tidak ada barang tercatat
        </div>
      @endforelse
    </div>
  </div>
</div>

@endsection