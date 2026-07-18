@extends('layouts.app')
@section('title','Detail Pengajuan Laporan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Pengajuan Laporan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">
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
        <span class="detail-label">Tanggal Lapor</span>
        <span class="detail-value">{{ $laporan->tanggal_lapor?->translatedFormat('d F Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Deskripsi</span>
        <span class="detail-value">{{ $laporan->deskripsi_kerusakan }}</span>
      </div>
      @if($laporan->catatan_petugas)
        <div class="detail-row">
          <span class="detail-label">Catatan Petugas</span>
          <span class="detail-value">{{ $laporan->catatan_petugas }}</span>
        </div>
      @endif
      @if($laporan->konfirmator)
        <div class="detail-row">
          <span class="detail-label">Dikonfirmasi Oleh</span>
          <span class="detail-value">{{ $laporan->konfirmator->name }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Waktu Konfirmasi</span>
          <span class="detail-value">{{ $laporan->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</span>
        </div>
      @endif
      @if($laporan->tanggal_selesai)
        <div class="detail-row">
          <span class="detail-label">Tanggal Selesai</span>
          <span class="detail-value">{{ $laporan->tanggal_selesai->translatedFormat('d F Y') }}</span>
        </div>
      @endif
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

    @if($laporan->status === 'menunggu')
      <div class="mt-3">
        <form method="POST" action="{{ route('pengajuan-laporan.destroy', $laporan->id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                  style="color:#C0392B;border-color:#FECACA"
                  data-confirm="Batalkan dan hapus laporan ini?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Laporan"
                  data-confirm-ok="Ya, Hapus">
            <i class="bi bi-trash"></i> Hapus Laporan
          </button>
        </form>
      </div>
    @endif
  </div>

  <div class="col-lg-5">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-clock-history me-2" style="color:var(--primary)"></i>Status Laporan
      </div>
      <div style="display:flex;flex-direction:column;gap:0">

        <div style="display:flex;gap:12px;align-items:flex-start;padding-bottom:16px;position:relative">
          <div style="width:28px;height:28px;border-radius:50%;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0;z-index:1">
            <i class="bi bi-file-earmark-plus" style="color:#16A34A;font-size:13px"></i>
          </div>
          <div style="position:absolute;left:13px;top:28px;width:2px;height:calc(100% - 28px);background:#E5E7EB"></div>
          <div>
            <div style="font-size:13px;font-weight:700;color:#1a1a1a">Laporan Diajukan</div>
            <div style="font-size:12px;color:var(--text-muted)">{{ $laporan->tanggal_lapor?->translatedFormat('d M Y') }}</div>
          </div>
        </div>

        <div style="display:flex;gap:12px;align-items:flex-start;padding-bottom:16px;position:relative">
          @if($laporan->konfirmator)
            <div style="width:28px;height:28px;border-radius:50%;background:{{ $laporan->status==='ditolak'?'#FEE2E2':'#DBEAFE' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;z-index:1">
              <i class="bi {{ $laporan->status==='ditolak'?'bi-x':'bi-check2' }}" style="color:{{ $laporan->status==='ditolak'?'#DC2626':'#2563EB' }};font-size:13px"></i>
            </div>
            <div style="position:absolute;left:13px;top:28px;width:2px;height:calc(100% - 28px);background:#E5E7EB"></div>
            <div>
              <div style="font-size:13px;font-weight:700;color:{{ $laporan->status==='ditolak'?'#DC2626':'#1a1a1a' }}">
                {{ $laporan->status==='ditolak'?'Laporan Ditolak':'Disetujui — Sedang Diproses' }}
              </div>
              <div style="font-size:12px;color:var(--text-muted)">{{ $laporan->konfirmator->name }} • {{ $laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i') }}</div>
              @if($laporan->status==='ditolak' && $laporan->catatan_petugas)
                <div style="font-size:12px;color:#DC2626;margin-top:2px">Alasan: {{ $laporan->catatan_petugas }}</div>
              @endif
            </div>
          @else
            <div style="width:28px;height:28px;border-radius:50%;background:#FEF9C3;display:flex;align-items:center;justify-content:center;flex-shrink:0;z-index:1">
              <i class="bi bi-hourglass-split" style="color:#854D0E;font-size:13px"></i>
            </div>
            <div style="position:absolute;left:13px;top:28px;width:2px;height:calc(100% - 28px);background:#E5E7EB"></div>
            <div>
              <div style="font-size:13px;font-weight:700;color:#854D0E">Menunggu Konfirmasi</div>
              <div style="font-size:12px;color:var(--text-muted)">Laporan sedang ditinjau petugas</div>
            </div>
          @endif
        </div>

        <div style="display:flex;gap:12px;align-items:flex-start">
          @if($laporan->status==='selesai')
            <div style="width:28px;height:28px;border-radius:50%;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-check-all" style="color:#16A34A;font-size:13px"></i>
            </div>
            <div>
              <div style="font-size:13px;font-weight:700;color:#16A34A">Selesai Ditangani</div>
              <div style="font-size:12px;color:var(--text-muted)">{{ $laporan->tanggal_selesai?->translatedFormat('d M Y') }}</div>
            </div>
          @elseif($laporan->status==='ditolak')
            <div style="width:28px;height:28px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-dash" style="color:#9CA3AF;font-size:13px"></i>
            </div>
            <div><div style="font-size:13px;font-weight:700;color:#9CA3AF">Tidak Dilanjutkan</div></div>
          @elseif($laporan->status==='diproses')
            <div style="width:28px;height:28px;border-radius:50%;background:#FEF3C7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-tools" style="color:#D97706;font-size:13px"></i>
            </div>
            <div>
              <div style="font-size:13px;font-weight:700;color:#D97706">Sedang Dikerjakan</div>
              <div style="font-size:12px;color:var(--text-muted)">Petugas sedang menangani kerusakan</div>
            </div>
          @else
            <div style="width:28px;height:28px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-three-dots" style="color:#9CA3AF;font-size:13px"></i>
            </div>
            <div><div style="font-size:13px;font-weight:700;color:#9CA3AF">Belum Selesai</div></div>
          @endif
        </div>

      </div>


      @if($laporan->foto_perbaikan)
        <div class="form-card mt-3">
          <div class="form-section-title">
            <i class="bi bi-patch-check-fill me-2" style="color:#16A34A"></i>
            <span style="color:#16A34A">Foto Bukti Perbaikan</span>
          </div>
          <img src="{{ str_starts_with($laporan->foto_perbaikan, 'http') ? $laporan->foto_perbaikan : asset('storage/'.$laporan->foto_perbaikan) }}"
               class="foto-laporan-img foto-perbaikan" alt="Foto Bukti Perbaikan"
               style="width:100%">
          <div style="font-size:12px;color:#16A34A;margin-top:8px;font-weight:600">
            <i class="bi bi-check-circle-fill me-1"></i>Barang telah selesai diperbaiki
          </div>
          @if($laporan->catatan_petugas)
            <div style="margin-top:10px;padding:10px 12px;background:#F0FDF4;border-radius:8px;border:1px solid #DCFCE7">
              <div style="font-size:11px;font-weight:700;color:#16A34A;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Catatan Penyelesaian</div>
              <div style="font-size:13px;color:#374151;font-weight:600">{{ $laporan->catatan_petugas }}</div>
            </div>
          @endif
        </div>
      @endif
    </div>
  </div>
</div>

@endsection