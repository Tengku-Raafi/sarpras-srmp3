@extends('layouts.app')
@section('title','Detail Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Barang</h1>
    <p class="page-subtitle">{{ $barang->kode_barang }} — {{ $barang->kategori->nama_kategori ?? '-' }}</p>
  </div>
  <div class="d-flex gap-2">
    @if(auth()->user()->role === 'petugas_sarpras')
      <a href="{{ route('barang.edit', $barang->id) }}" class="btn-primary-custom">
        <i class="bi bi-pencil"></i> Edit
      </a>
    @endif
    <a href="{{ route('barang.index', ['kategori' => $barang->kategori_id]) }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="row g-4">

  {{-- ── Kolom kiri: info inti barang ── --}}
  <div class="col-lg-5 anim anim-2">
    {{-- Informasi Barang (HP) --}}
    @php
      $miRows = [
        ['icon'=>'bi-tags','label'=>'Mitra/Kategori','value'=>$barang->kategori->nama_kategori ?? '-'],
        ['icon'=>'bi-calendar-event','label'=>'Tanggal Masuk','value'=>$barang->tanggal_masuk?->translatedFormat('d F Y') ?? '-'],
      ];
      if ($barang->harga_satuan) $miRows[] = ['icon'=>'bi-cash-coin','label'=>'Harga Satuan','value'=>'Rp '.number_format($barang->harga_satuan, 0, ',', '.')];
      if ($barang->keterangan) $miRows[] = ['icon'=>'bi-card-text','label'=>'Keterangan','value'=>$barang->keterangan,'block'=>mb_strlen($barang->keterangan) > 28];
      $miRows[] = ['icon'=>'bi-clock-history','label'=>'Ditambahkan','value'=>$barang->created_at->translatedFormat('d F Y, H:i')];
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Informasi Barang',
      'icon'  => 'bi-box-seam',
      'hero'  => ['icon'=>'bi-box-seam','title'=>$barang->nama_barang,'code'=>$barang->kode_barang,'badge'=>$barang->kondisi_badge],
      'stats' => [
        ['num'=>number_format($barang->labels->count()),'label'=>'Total Unit'],
        ['num'=>number_format($barang->labels->whereNotNull('ruangan_id')->count()),'label'=>'Sudah Keluar'],
        ['num'=>number_format($barang->labels->whereNull('ruangan_id')->count()),'label'=>'Stok Tersedia','tone'=>'green'],
      ],
      'rows'  => $miRows,
    ])

    <div class="form-card mi-desk">
      <div class="form-section-title">
        <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Informasi Barang
      </div>
      @php
        $totalUnit = $barang->labels->count();
        $keluarUnit = $barang->labels->whereNotNull('ruangan_id')->count();
        $tersediaUnit = $barang->labels->whereNull('ruangan_id')->count();
      @endphp
      <div class="inf-stats">
        <div class="inf-stat"><div class="inf-stat-num">{{ number_format($totalUnit) }}</div><div class="inf-stat-lbl">Total Unit</div></div>
        <div class="inf-stat"><div class="inf-stat-num is-blue">{{ number_format($keluarUnit) }}</div><div class="inf-stat-lbl">Sudah Keluar</div></div>
        <div class="inf-stat"><div class="inf-stat-num is-green">{{ number_format($tersediaUnit) }}</div><div class="inf-stat-lbl">Tersedia</div></div>
      </div>

      <div class="inf-list">
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-upc-scan"></i></div>
          <div class="inf-body">
            <div class="inf-label">Kode Barang</div>
            <div class="inf-value is-kode">{{ $barang->kode_barang }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-box-seam"></i></div>
          <div class="inf-body">
            <div class="inf-label">Nama Barang</div>
            <div class="inf-value">{{ $barang->nama_barang }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-tags"></i></div>
          <div class="inf-body">
            <div class="inf-label">Mitra/Kategori</div>
            <div class="inf-value">{{ $barang->kategori->nama_kategori ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-shield-check"></i></div>
          <div class="inf-body">
            <div class="inf-label">Kondisi</div>
          </div>
          <div class="inf-side">{!! $barang->kondisi_badge !!}</div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-calendar-event"></i></div>
          <div class="inf-body">
            <div class="inf-label">Tanggal Masuk</div>
            <div class="inf-value">{{ $barang->tanggal_masuk?->translatedFormat('d F Y') ?? '-' }}</div>
          </div>
        </div>
        @if($barang->harga_satuan)
          <div class="inf-item">
            <div class="inf-ico"><i class="bi bi-cash-coin"></i></div>
            <div class="inf-body">
              <div class="inf-label">Harga Satuan</div>
              <div class="inf-value">Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</div>
            </div>
          </div>
        @endif
        @if($barang->keterangan)
          <div class="inf-item is-top">
            <div class="inf-ico"><i class="bi bi-card-text"></i></div>
            <div class="inf-body">
              <div class="inf-label">Keterangan</div>
              <div class="inf-value is-desc">{{ $barang->keterangan }}</div>
            </div>
          </div>
        @endif
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-clock-history"></i></div>
          <div class="inf-body">
            <div class="inf-label">Ditambahkan</div>
            <div class="inf-value">{{ $barang->created_at->translatedFormat('d F Y, H:i') }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Riwayat laporan kerusakan --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Riwayat Laporan Kerusakan
      </div>
      <div class="riw-list">
        @forelse($barang->laporanKerusakan as $l)
          @php
            $bisaBuka = in_array(auth()->user()->role, ['admin', 'petugas_sarpras']);
            $tag = $bisaBuka ? 'a' : 'div';
          @endphp
          <{{ $tag }} class="riw-item {{ $bisaBuka ? 'is-link' : '' }}" @if($bisaBuka) href="{{ route('laporan-kerusakan.show', $l->id) }}" @endif>
            <div class="riw-top">
              <div class="riw-title">{{ Str::limit($l->deskripsi_kerusakan, 60) }}</div>
              <div class="riw-status">{!! $l->status_badge !!}</div>
            </div>
            <div class="riw-meta">
              @if($l->barangLabel)
                <span class="riw-chip riw-code" title="{{ $l->barangLabel->kode_label }}"><i class="bi bi-upc-scan"></i>{{ $l->barangLabel->kode_label }}</span>
              @endif
              @if($l->ruangan)
                <span class="riw-chip"><i class="bi bi-door-open"></i>{{ $l->ruangan->nama_ruangan }}</span>
              @endif
              <span class="riw-chip riw-date"><i class="bi bi-calendar3"></i>{{ $l->created_at->translatedFormat('d M Y') }}</span>
            </div>
          </{{ $tag }}>
        @empty
          <div style="text-align:center;color:var(--text-muted);padding:20px 0;font-size:13px">
            <i class="bi bi-check2-circle" style="font-size:24px;display:block;margin-bottom:6px;opacity:.35"></i>
            Tidak ada riwayat laporan
          </div>
        @endforelse
      </div>
    </div>

    @if(auth()->user()->role === 'petugas_sarpras')
      <div class="mt-3">
        <form method="POST" action="{{ route('barang.destroy', $barang->id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                  style="color:#C0392B;border-color:#FECACA"
                  data-confirm="Yakin hapus barang {{ $barang->nama_barang }}?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Barang"
                  data-confirm-ok="Ya, Hapus">
            <i class="bi bi-trash"></i> Hapus Barang Ini
          </button>
        </form>
      </div>
    @endif
  </div>

  {{-- ── Kolom kanan: label per unit + riwayat distribusi ── --}}
  <div class="col-lg-7 anim anim-3">

    {{-- Label per unit --}}
    <div class="form-card">
      <div class="card-head mb-2">
        <div class="card-head-title form-section-title mb-0" style="border:none;padding:0">
          <i class="bi bi-upc-scan" style="color:var(--primary)"></i>
          <span>Label per Unit</span>
          <span class="badge-status" style="background:var(--chip-bg);color:var(--tx-body)">
            {{ $barang->labels->count() }} unit
          </span>
        </div>
        @if($barang->labels->count() && auth()->user()->isAdmin())
          <div class="card-head-side">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('barang.print-label', $barang->id) }}" class="btn-outline-custom btn-sm-custom">
              <i class="bi bi-printer"></i> Cetak
            </a>
            @endif
          </div>
        @endif
      </div>

      @if($barang->labels->count())
        @php
          $jmlBaik  = $barang->labels->where('kondisi', 'baik')->count();
          $jmlPerlu = $barang->labels->where('kondisi', 'perlu_perbaikan')->count();
          $jmlRusak = $barang->labels->where('kondisi', 'rusak')->count();
          $dotColor = fn($k) => match($k) {
              'baik' => '#16A34A', 'perlu_perbaikan' => '#D97706', 'rusak' => '#DC2626', default => '#9CA3AF',
          };
        @endphp
        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px;font-size:11.5px;color:var(--tx-soft)">
          @if($jmlBaik)
            <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#16A34A;margin-right:4px"></span>{{ $jmlBaik }} Baik</span>
          @endif
          @if($jmlPerlu)
            <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#D97706;margin-right:4px"></span>{{ $jmlPerlu }} Perlu Perbaikan</span>
          @endif
          @if($jmlRusak)
            <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#DC2626;margin-right:4px"></span>{{ $jmlRusak }} Rusak</span>
          @endif
        </div>

        @if($barang->labels->count() <= 4)
          <div class="row g-2">
            @foreach($barang->labels as $label)
              <div class="col-md-6">
                @include('barang.partials.label-unit-card', ['label' => $label, 'dotColor' => $dotColor])
              </div>
            @endforeach
          </div>
        @else
          <div class="row g-2">
            @foreach($barang->labels->take(2) as $label)
              <div class="col-md-6">
                @include('barang.partials.label-unit-card', ['label' => $label, 'dotColor' => $dotColor])
              </div>
            @endforeach
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:10px 0;font-size:11.5px;color:var(--text-muted)">
            <span style="flex:1;height:1px;background:var(--border)"></span>
            {{ $barang->labels->count() - 4 }} unit lainnya
            <span style="flex:1;height:1px;background:var(--border)"></span>
          </div>
          <div class="row g-2">
            @foreach($barang->labels->slice(-2) as $label)
              <div class="col-md-6">
                @include('barang.partials.label-unit-card', ['label' => $label, 'dotColor' => $dotColor])
              </div>
            @endforeach
          </div>
        @endif
      @else
        <div style="text-align:center;color:var(--text-muted);padding:20px 0;font-size:13px">
          <i class="bi bi-upc-scan" style="font-size:24px;display:block;margin-bottom:6px;opacity:.35"></i>
          Belum ada label untuk barang ini
        </div>
      @endif
    </div>

    {{-- Riwayat distribusi --}}
    <div class="table-card mt-3">
      <div class="table-toolbar card-head">
        <span class="card-head-title" style="font-size:14px;font-weight:700">
          <i class="bi bi-arrow-down-circle" style="color:var(--primary)"></i>
          <span>Riwayat Distribusi<span class="hide-sm"> ke Ruangan</span></span>
        </span>
        <span class="card-head-side">
          <span class="badge-status" style="background:var(--chip-bg);color:var(--tx-body)">
            {{ $barang->pengadaan->count() }} distribusi
          </span>
        </span>
      </div>
      <div style="max-height:340px;overflow-y:auto">
        <table class="table-cards">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Ruangan Tujuan</th>
              <th>Jumlah</th>
              <th>Tanggal</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($barang->pengadaan as $d)
              <tr>
                <td data-label="Kode">
                  <div class="td-val"><a href="{{ route('pengadaan.show', $d->id) }}" class="kode-link">
                    {{ $d->kode_pengadaan }}
                  </a></div>
                </td>
                <td style="font-weight:700" data-label="Ruangan Tujuan">
                  <div class="td-val td-clip">{{ $d->ruangan->nama_ruangan ?? '-' }}
                  @if($d->ruangan)
                    <div style="font-size:11px;color:var(--text-muted)">{{ $d->ruangan->kode_ruangan }}</div>
                  @endif</div>
                </td>
                <td data-label="Jumlah"><div class="td-val td-clip">{{ number_format($d->jumlah) }} Unit</div></td>
                <td data-label="Tanggal"><div class="td-val td-clip">{{ $d->tanggal_pengadaan?->translatedFormat('d M Y') }}</div></td>
                <td style="color:var(--text-muted);font-size:12.5px" data-label="Keterangan">
                  <div class="td-val td-clip">{{ $d->keterangan ? \Str::limit($d->keterangan, 40) : '-' }}</div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">
                  <i class="bi bi-arrow-down-circle" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
                  Barang ini belum pernah didistribusikan ke ruangan manapun.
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