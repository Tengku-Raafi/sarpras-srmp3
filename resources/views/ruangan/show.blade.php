@extends('layouts.app')
@section('title','Detail Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">{{ $ruangan->nama_ruangan }}</h1>
    <p class="page-subtitle">{{ $ruangan->kode_ruangan }} &nbsp;·&nbsp;
      {{ $ruangan->jenis === 'area_luar' ? 'Area Luar' : 'Ruangan ' . $ruangan->jenis_label }}
    </p>
  </div>
  <div class="d-flex gap-2">
    @if(auth()->user()->isAdmin())
      <a href="{{ route('ruangan.edit', $ruangan->id) }}" class="btn-primary-custom">
        <i class="bi bi-pencil"></i> Edit
      </a>
    @endif
    <a href="{{ route('ruangan.export.dbr', $ruangan->id) }}" class="btn-outline-custom"
       style="color:#2563EB;border-color:#BFDBFE">
      <i class="bi bi-file-earmark-spreadsheet"></i> {{ $ruangan->jenis === 'area_luar' ? 'Export DBL' : 'Export DBR' }}
    </a>
    <a href="{{ route('ruangan.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="row g-4">

  {{-- ── Kolom kiri: info ruangan ── --}}
  <div class="col-lg-4 anim anim-2">
    {{-- Info Ruangan (HP) --}}
    @php
      $miJenis = match ($ruangan->jenis) {
        'sekolah'   => '<span class="badge-status" style="background:#EBF5FB;color:#1A5276"><i class="bi bi-building me-1"></i>Sekolah</span>',
        'area_luar' => '<span class="badge-status" style="background:#FEF3C7;color:#92400E"><i class="bi bi-tree me-1"></i>Area Luar</span>',
        default     => '<span class="badge-status" style="background:#EAFAF1;color:#1E8449"><i class="bi bi-house me-1"></i>Asrama</span>',
      };
      $miRows = [
        ['icon'=>'bi-diagram-3','label'=>'Jenis','value'=>$ruangan->jenis === 'area_luar' ? 'Area Luar' : 'Ruangan ' . $ruangan->jenis_label],
        ['icon'=>'bi-card-text','label'=>'Keterangan','value'=>$ruangan->keterangan ?? '-','block'=>mb_strlen($ruangan->keterangan ?? '') > 28],
        ['icon'=>'bi-clock-history','label'=>'Ditambahkan','value'=>$ruangan->created_at->translatedFormat('d F Y')],
      ];
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Info Ruangan',
      'icon'  => 'bi-building',
      'hero'  => ['icon'=>'bi-door-open','title'=>$ruangan->nama_ruangan,'code'=>$ruangan->kode_ruangan,'badge'=>$miJenis],
      'stats' => [
        ['num'=>$ruangan->kapasitas ? number_format($ruangan->kapasitas) : '-','label'=>'Kapasitas (orang)','tone'=>'blue'],
        ['num'=>number_format($distribusi->count()),'label'=>'Distribusi'],
      ],
      'rows'  => $miRows,
    ])

    <div class="form-card mi-desk">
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
          @elseif($ruangan->jenis === 'area_luar')
            <span class="badge-status" style="background:#FEF3C7;color:#92400E">
              <i class="bi bi-tree me-1"></i>Area Luar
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
      <div class="table-toolbar card-head">
        <span class="card-head-title" style="font-size:14px;font-weight:700">
          <i class="bi bi-arrow-down-circle" style="color:var(--primary)"></i>
          <span>Riwayat Distribusi<span class="hide-sm"> Barang</span></span>
        </span>
        <span class="card-head-side">
          <span class="badge-status" style="background:var(--chip-bg);color:var(--tx-body)">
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
                  <div class="td-val"><a href="{{ route('pengadaan.show', $d->id) }}" class="kode-link">
                    {{ $d->kode_pengadaan }}
                  </a></div>
                </td>
                <td style="font-weight:700" data-label="Nama Barang"><div class="td-val td-clip">{{ $d->nama_barang }}</div></td>
                <td data-label="Mitra"><div class="td-val td-clip">{{ $d->kategori->nama_kategori ?? '-' }}</div></td>
                <td data-label="Jumlah"><div class="td-val td-clip">{{ number_format($d->jumlah) }} Unit</div></td>
                <td data-label="Tanggal"><div class="td-val td-clip">{{ $d->tanggal_pengadaan?->translatedFormat('d M Y') }}</div></td>
                <td style="color:var(--text-muted);font-size:13px" data-label="Keterangan">
                  <div class="td-val td-clip">{{ $d->keterangan ? \Str::limit($d->keterangan, 40) : '-' }}</div>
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

    {{-- Unit rusak total di ruangan ini --}}
    @php
      $rusak = \App\Models\LaporanKerusakan::with(['barang', 'barangLabel'])
                ->where('ruangan_id', $ruangan->id)->where('rusak_total', true)->latest()->get();
      $bisaBuka = in_array(auth()->user()->role, ['admin', 'petugas_sarpras']);
    @endphp
    @if($rusak->isNotEmpty())
      <div class="form-card mt-3">
        <div class="card-head mb-2">
          <div class="card-head-title form-section-title mb-0" style="border:none;padding:0">
            <i class="bi bi-exclamation-octagon" style="color:var(--primary)"></i>
            <span>Unit Rusak Total</span>
            <span class="badge-status badge-rusak">{{ $rusak->count() }} unit</span>
          </div>
        </div>
        <p class="rsk-sub"><i class="bi bi-archive"></i> Sudah dipindah ke Gudang Barang Rusak</p>
        <div class="riw-list rsk-list">
          @foreach($rusak as $r)
            @php $tag = $bisaBuka ? 'a' : 'div'; @endphp
            <{{ $tag }} class="riw-item {{ $bisaBuka ? 'is-link' : '' }}" @if($bisaBuka) href="{{ route('laporan-kerusakan.show', $r->id) }}" @endif>
              <div class="riw-top">
                <div class="riw-title">{{ $r->barang?->nama_barang ?? '-' }}</div>
                <div class="riw-status"><span class="badge-status badge-rusak">RUSAK TOTAL</span></div>
              </div>
              <div class="riw-meta">
                @if($r->barangLabel)
                  <span class="riw-chip riw-code" title="{{ $r->barangLabel->kode_label }}"><i class="bi bi-upc-scan"></i>{{ $r->barangLabel->kode_label }}</span>
                @endif
                <span class="riw-chip riw-date"><i class="bi bi-calendar3"></i>{{ $r->tanggal_lapor?->translatedFormat('d M Y') ?? $r->created_at->translatedFormat('d M Y') }}</span>
              </div>
              @if($r->catatan_petugas)
                <div class="rsk-note"><i class="bi bi-chat-left-text"></i><span>{{ $r->catatan_petugas }}</span></div>
              @endif
            </{{ $tag }}>
          @endforeach
        </div>
      </div>
    @endif
  </div>

</div>
@endsection