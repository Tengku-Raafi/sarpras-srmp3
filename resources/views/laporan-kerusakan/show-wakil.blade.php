@extends('layouts.app')
@section('title','Detail Laporan – Konfirmasi')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Laporan Kerusakan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  <a href="{{ route('konfirmasi-laporan.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-7">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Laporan
      </div>

      @if($laporan->foto)
        <div class="foto-laporan-wrap">
          <div class="foto-laporan-label">Foto Kerusakan</div>
          <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}"
               class="foto-laporan-img" alt="Foto Kerusakan">
        </div>
      @endif

      @if($laporan->foto_perbaikan)
        <div class="foto-laporan-wrap">
          <div class="foto-laporan-label selesai">
            <i class="bi bi-patch-check-fill me-1"></i>Foto Bukti Perbaikan
          </div>
          <img src="{{ asset('storage/'.$laporan->foto_perbaikan) }}"
               class="foto-laporan-img foto-perbaikan" alt="Foto Bukti Perbaikan">
        </div>
      @endif

      <div class="detail-row">
        <span class="detail-label">Kode Laporan</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $laporan->kode_laporan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Status</span>
        <span class="detail-value">{!! $laporan->status_badge !!}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Barang</span>
        <span class="detail-value">{{ $laporan->barang->nama_barang ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Ruangan Kejadian</span>
        <span class="detail-value">{{ $laporan->ruangan->nama_ruangan ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Unit / Label</span>
        <span class="detail-value">{{ $laporan->barangLabel->kode_label ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Jumlah Rusak</span>
        <span class="detail-value">{{ $laporan->jumlah_rusak }} Unit</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Pelapor</span>
        <span class="detail-value">{{ $laporan->pelapor->name ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Lapor</span>
        <span class="detail-value">{{ $laporan->tanggal_lapor?->translatedFormat('d F Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Deskripsi Kerusakan</span>
        <span class="detail-value">{{ $laporan->deskripsi_kerusakan }}</span>
      </div>
      @if($laporan->catatan_petugas)
        <div class="detail-row">
          <span class="detail-label">Catatan</span>
          <span class="detail-value">{{ $laporan->catatan_petugas }}</span>
        </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Dilaporkan</span>
        <span class="detail-value">{{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
    </div>

    {{-- Cetak Surat --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat laporan kerusakan ini dalam format PDF lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('laporan-kerusakan.pdf.single', $laporan->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-pdf"></i> Cetak Surat Laporan Kerusakan
      </a>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-check2-circle me-2" style="color:var(--primary)"></i>Konfirmasi Laporan
      </div>

      @if($laporan->status === 'menunggu')
        <form method="POST" action="{{ route('konfirmasi-laporan.konfirmasi', $laporan->id) }}">
          @csrf @method('PATCH')
          <div class="mb-3">
            <label class="form-label">Keputusan <span class="text-danger">*</span></label>
            <div class="cd-wrap" id="cd-status">
              <input type="hidden" name="status" id="cd-status-val" value="">
              <div class="cd-trigger" id="cd-status-trigger" tabindex="0" role="combobox" aria-expanded="false">
                <span id="cd-status-display" class="cd-placeholder">-- Pilih Keputusan --</span>
                <i class="bi bi-chevron-down cd-arrow"></i>
              </div>
              <div class="cd-menu" id="cd-status-menu" role="listbox">
                <div class="cd-menu-header">Keputusan Konfirmasi</div>
                <div class="cd-option" data-val="diproses" data-label="Setujui — Lanjut Diproses" role="option">
                  <span class="cd-dot" style="background:#2563EB"></span>
                  <div><div>Setujui</div><div class="cd-sub">Laporan lanjut diproses petugas</div></div>
                  <span class="cd-check">✓</span>
                </div>
                <div class="cd-option" data-val="ditolak" data-label="Tolak Laporan" role="option">
                  <span class="cd-dot" style="background:#DC2626"></span>
                  <div><div>Tolak</div><div class="cd-sub">Laporan tidak dilanjutkan</div></div>
                  <span class="cd-check">✓</span>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan_petugas" class="form-control" rows="4"
                      placeholder="Alasan atau catatan keputusan..."></textarea>
          </div>
          <button type="submit" class="btn-primary-custom w-100 justify-content-center"
                  data-confirm="Kirim keputusan konfirmasi ini?"
                  data-confirm-type="info"
                  data-confirm-title="Konfirmasi Laporan"
                  data-confirm-ok="Ya, Kirim">
            <i class="bi bi-check-lg"></i> Kirim Keputusan
          </button>
        </form>
      @else
        <div style="background:#F9FAFB;border-radius:10px;padding:16px;text-align:center">
          <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px">Status saat ini</div>
          <div>{!! $laporan->status_badge !!}</div>
          @if($laporan->catatan_petugas)
            <div style="font-size:13px;color:#374151;margin-top:12px;text-align:left">
              <span style="font-weight:700">Catatan:</span> {{ $laporan->catatan_petugas }}
            </div>
          @endif
        </div>
      @endif
    </div>
  </div>
</div>

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-status-trigger', 'cd-status-menu', 'cd-status-display', 'cd-status-val');
</script>
@endpush

@endsection