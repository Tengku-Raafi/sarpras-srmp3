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
    {{-- Informasi Laporan (HP) --}}
    @php
      $miRows = [
        ['icon'=>'bi-upc-scan','label'=>'Unit / Label','value'=>$laporan->barangLabel->kode_label ?? '-','mono'=>true],
        ['icon'=>'bi-door-open','label'=>'Ruangan','value'=>$laporan->ruangan->nama_ruangan ?? '-'],
        ['icon'=>'bi-calendar3','label'=>'Tanggal Lapor','value'=>$laporan->tanggal_lapor?->translatedFormat('d F Y') ?? '-'],
        ['icon'=>'bi-card-text','label'=>'Deskripsi','value'=>$laporan->deskripsi_kerusakan,'block'=>true],
      ];
      if ($laporan->catatan_petugas && !$laporan->foto_perbaikan) $miRows[] = ['icon'=>'bi-chat-left-text','label'=>'Catatan','value'=>$laporan->catatan_petugas,'block'=>true];
      if ($laporan->konfirmator) {
        $miRows[] = ['icon'=>'bi-person-check','label'=>'Dikonfirmasi Oleh','value'=>$laporan->konfirmator->name];
        $miRows[] = ['icon'=>'bi-clock','label'=>'Waktu Konfirmasi','value'=>$laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i') ?? '-'];
      }
      if ($laporan->tanggal_selesai) $miRows[] = ['icon'=>'bi-check2-all','label'=>'Tanggal Selesai','value'=>$laporan->tanggal_selesai->translatedFormat('d F Y')];
      $miFoto = $laporan->foto ? (str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto)) : null;
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Informasi Laporan',
      'icon'  => 'bi-exclamation-triangle',
      'hero'  => ['icon'=>'bi-exclamation-triangle','title'=>$laporan->barang->nama_barang ?? '-','code'=>$laporan->kode_laporan,'badge'=>$laporan->status_badge],
      'stats' => [['num'=>$laporan->jumlah_rusak,'label'=>'Jumlah Rusak (unit)','tone'=>'red']],
      'foto'  => $miFoto,
      'fotoLabel' => 'Foto Kerusakan',
      'rows'  => $miRows,
    ])

    <div class="form-card collapsible-card mi-desk">
      <button type="button" class="collapse-head" aria-expanded="false">
        <span class="collapse-head-title">
          <i class="bi bi-exclamation-triangle" style="color:var(--primary)"></i>Informasi Laporan
        </span>
        <span class="collapse-hint"><span class="when-closed">Lihat detail</span><span class="when-open">Tutup</span></span>
        <i class="bi bi-chevron-down collapse-arrow"></i>
      </button>

      {{-- Ringkasan: selalu terlihat di HP --}}
      <div class="collapse-summary">
        <div class="collapse-summary-row">
          <span class="collapse-summary-kode">{{ $laporan->kode_laporan }}</span>
          {!! $laporan->status_badge !!}
        </div>
        <div class="collapse-summary-sub">
          {{ $laporan->barang->nama_barang ?? '-' }}
          @if($laporan->ruangan) &bull; {{ $laporan->ruangan->nama_ruangan }} @endif
        </div>
      </div>

      <div class="collapse-body"><div class="collapse-inner">

      @if($laporan->foto)
        <div class="inf-foto">
          <div class="foto-laporan-label">Foto Kerusakan</div>
          <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}"
               class="foto-laporan-img" alt="Foto Kerusakan">
        </div>
      @endif

      <div class="inf-list">
        <div class="inf-item dup-summary">
          <div class="inf-ico"><i class="bi bi-hash"></i></div>
          <div class="inf-body">
            <div class="inf-label">Kode Laporan</div>
            <div class="inf-value is-kode">{{ $laporan->kode_laporan }}</div>
          </div>
        </div>
        <div class="inf-item dup-summary">
          <div class="inf-ico"><i class="bi bi-flag"></i></div>
          <div class="inf-body">
            <div class="inf-label">Status</div>
          </div>
          <div class="inf-side">{!! $laporan->status_badge !!}</div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-box-seam"></i></div>
          <div class="inf-body">
            <div class="inf-label">Barang</div>
            <div class="inf-value">{{ $laporan->barang->nama_barang ?? '-' }}</div>
          </div>
          <div class="inf-side"><span class="inf-pill">{{ $laporan->jumlah_rusak }} unit</span></div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-upc-scan"></i></div>
          <div class="inf-body">
            <div class="inf-label">Unit / Label</div>
            <div class="inf-value is-mono">{{ $laporan->barangLabel->kode_label ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-door-open"></i></div>
          <div class="inf-body">
            <div class="inf-label">Ruangan Kejadian</div>
            <div class="inf-value">{{ $laporan->ruangan->nama_ruangan ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-calendar3"></i></div>
          <div class="inf-body">
            <div class="inf-label">Tanggal Lapor</div>
            <div class="inf-value">{{ $laporan->tanggal_lapor?->translatedFormat('d F Y') }}</div>
          </div>
        </div>
        <div class="inf-item is-top">
          <div class="inf-ico"><i class="bi bi-card-text"></i></div>
          <div class="inf-body">
            <div class="inf-label">Deskripsi</div>
            <div class="inf-value is-desc">{{ $laporan->deskripsi_kerusakan }}</div>
          </div>
        </div>
        @if($laporan->catatan_petugas && !$laporan->foto_perbaikan)
          <div class="inf-item is-top">
            <div class="inf-ico"><i class="bi bi-chat-left-text"></i></div>
            <div class="inf-body">
              <div class="inf-label">Catatan Petugas</div>
              <div class="inf-value is-desc">{{ $laporan->catatan_petugas }}</div>
            </div>
          </div>
        @endif
        @if($laporan->konfirmator)
          <div class="inf-item">
            <div class="inf-ico"><i class="bi bi-person-check"></i></div>
            <div class="inf-body">
              <div class="inf-label">Dikonfirmasi Oleh</div>
              <div class="inf-value">{{ $laporan->konfirmator->name }}</div>
              <div class="inf-sub">{{ $laporan->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</div>
            </div>
          </div>
        @endif
        @if($laporan->tanggal_selesai)
          <div class="inf-item">
            <div class="inf-ico"><i class="bi bi-check2-all"></i></div>
            <div class="inf-body">
              <div class="inf-label">Tanggal Selesai</div>
              <div class="inf-value">{{ $laporan->tanggal_selesai->translatedFormat('d F Y') }}</div>
            </div>
          </div>
        @endif
      </div>
      </div></div>
    </div>

    {{-- Cetak Surat --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat laporan kerusakan ini dalam format Word (bisa diedit) lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('laporan-kerusakan.pdf.single', $laporan->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-word"></i> Cetak Surat Laporan Kerusakan
      </a>
    </div>

    {{-- INGATKAN PETUGAS --}}
    @if($laporan->status === 'menunggu')
      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-bell me-2" style="color:var(--primary)"></i>Belum Ditanggapi?
        </div>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
          Kirim pengingat ke chat petugas, lengkap dengan detail laporan ini.
        </p>
        @if($ingatkanLagi)
          <button type="button" class="btn-outline-custom w-100 justify-content-center" disabled style="opacity:.6;cursor:not-allowed">
            <i class="bi bi-check2-circle"></i> Sudah diingatkan · bisa lagi {{ $ingatkanLagi->diffForHumans(null, true) }} lagi
          </button>
        @else
          <form method="POST" action="{{ route('pengajuan-laporan.ingatkan', $laporan->id) }}">
            @csrf
            <button type="submit" class="btn-primary-custom w-100 justify-content-center">
              <i class="bi bi-bell-fill"></i> Ingatkan Petugas
            </button>
          </form>
        @endif
      </div>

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
      <div class="tl-list">

        {{-- 1. Diajukan --}}
        <div class="tl-step">
          <div class="tl-dot" style="background:#DCFCE7"><i class="bi bi-file-earmark-plus" style="color:#16A34A"></i></div>
          <div class="tl-line"></div>
          <div class="tl-text">
            <div class="tl-title">Laporan Diajukan</div>
            <div class="tl-sub">{{ $laporan->tanggal_lapor?->translatedFormat('d M Y') }}</div>
          </div>
        </div>

        {{-- 2. Konfirmasi --}}
        <div class="tl-step">
          @if($laporan->konfirmator)
            <div class="tl-dot" style="background:{{ $laporan->status==='ditolak'?'#FEE2E2':'#DBEAFE' }}">
              <i class="bi {{ $laporan->status==='ditolak'?'bi-x':'bi-check2' }}" style="color:{{ $laporan->status==='ditolak'?'#DC2626':'#2563EB' }}"></i>
            </div>
            <div class="tl-line"></div>
            <div class="tl-text">
              <div class="tl-title" style="color:{{ $laporan->status==='ditolak'?'#DC2626':'' }}">
                {{ $laporan->status==='ditolak'?'Laporan Ditolak':'Disetujui — Sedang Diproses' }}
              </div>
              <div class="tl-sub">{{ $laporan->konfirmator->name }} • {{ $laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i') }}</div>
              @if($laporan->status==='ditolak' && $laporan->catatan_petugas)
                <div class="tl-sub" style="color:#DC2626">Alasan: {{ $laporan->catatan_petugas }}</div>
              @endif
            </div>
          @else
            <div class="tl-dot" style="background:#FEF9C3"><i class="bi bi-hourglass-split" style="color:#854D0E"></i></div>
            <div class="tl-line"></div>
            <div class="tl-text">
              <div class="tl-title" style="color:#854D0E">Menunggu Konfirmasi</div>
              <div class="tl-sub">Laporan sedang ditinjau petugas</div>
            </div>
          @endif
        </div>

        {{-- 3. Hasil akhir --}}
        <div class="tl-step">
          @if($laporan->status==='selesai')
            <div class="tl-dot" style="background:#DCFCE7"><i class="bi bi-check-all" style="color:#16A34A"></i></div>
            <div class="tl-text">
              <div class="tl-title" style="color:#16A34A">Selesai Ditangani</div>
              <div class="tl-sub">{{ $laporan->tanggal_selesai?->translatedFormat('d M Y') }}</div>
            </div>
          @elseif($laporan->status==='ditolak')
            <div class="tl-dot" style="background:var(--chip-bg)"><i class="bi bi-dash" style="color:var(--text-muted)"></i></div>
            <div class="tl-text"><div class="tl-title is-off">Tidak Dilanjutkan</div></div>
          @elseif($laporan->status==='diproses')
            <div class="tl-dot" style="background:#FEF3C7"><i class="bi bi-tools" style="color:#D97706"></i></div>
            <div class="tl-text">
              <div class="tl-title" style="color:#D97706">Sedang Dikerjakan</div>
              <div class="tl-sub">Petugas sedang menangani kerusakan</div>
            </div>
          @else
            <div class="tl-dot" style="background:var(--chip-bg)"><i class="bi bi-three-dots" style="color:var(--text-muted)"></i></div>
            <div class="tl-text"><div class="tl-title is-off">Belum Selesai</div></div>
          @endif
        </div>

      </div>
    </div>

    @if($laporan->foto_perbaikan)
      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-patch-check-fill me-2" style="color:#16A34A"></i>
          <span style="color:#16A34A">Foto Bukti Perbaikan</span>
        </div>
        <div class="inf-foto">
          <img src="{{ str_starts_with($laporan->foto_perbaikan, 'http') ? $laporan->foto_perbaikan : asset('storage/'.$laporan->foto_perbaikan) }}"
               class="foto-laporan-img foto-perbaikan" alt="Foto Bukti Perbaikan">
        </div>
        <div style="font-size:12px;color:#16A34A;margin-top:8px;font-weight:700">
          <i class="bi bi-check-circle-fill me-1"></i>Barang telah selesai diperbaiki
        </div>
        @if($laporan->catatan_petugas)
          <div class="inf-note">
            <div class="inf-note-lbl">Catatan Penyelesaian</div>
            <div class="inf-note-txt">{{ $laporan->catatan_petugas }}</div>
          </div>
        @endif
      </div>
    @endif
  </div>
</div>

@endsection
