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
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Informasi Barang
      </div>
      <div class="detail-row">
        <span class="detail-label">Kode Barang</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $barang->kode_barang }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Nama Barang</span>
        <span class="detail-value">{{ $barang->nama_barang }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Mitra/Kategori</span>
        <span class="detail-value">{{ $barang->kategori->nama_kategori ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Stok Tersedia</span>
        <span class="detail-value" style="font-weight:800;font-size:15px">{{ number_format($barang->jumlah) }} Unit</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Kondisi</span>
        <span class="detail-value">{!! $barang->kondisi_badge !!}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Masuk</span>
        <span class="detail-value">{{ $barang->tanggal_masuk?->translatedFormat('d F Y') ?? '-' }}</span>
      </div>
      @if($barang->harga_satuan)
        <div class="detail-row">
          <span class="detail-label">Harga Satuan</span>
          <span class="detail-value">Rp {{ number_format($barang->harga_satuan, 0, ',', '.') }}</span>
        </div>
      @endif
      @if($barang->keterangan)
        <div class="detail-row">
          <span class="detail-label">Keterangan</span>
          <span class="detail-value">{{ $barang->keterangan }}</span>
        </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Ditambahkan</span>
        <span class="detail-value">{{ $barang->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
    </div>

    {{-- Riwayat laporan kerusakan --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Riwayat Laporan Kerusakan
      </div>
      <div style="max-height:340px;overflow-y:auto">
        @forelse($barang->laporanKerusakan as $l)
          <div style="padding:10px 0;border-bottom:1px solid var(--border)">
            <div style="font-size:13px;font-weight:700;margin-bottom:3px">
              {{ Str::limit($l->deskripsi_kerusakan, 50) }}
            </div>
            <div style="font-size:11.5px;color:var(--text-muted);margin-bottom:2px">
              @if($l->barangLabel)
                <i class="bi bi-tag" style="opacity:.6"></i> {{ $l->barangLabel->kode_label }}
              @endif
              @if($l->ruangan)
                &nbsp;•&nbsp;<i class="bi bi-door-open" style="opacity:.6"></i> {{ $l->ruangan->nama_ruangan }}
              @endif
            </div>
            <div style="font-size:11.5px;color:var(--text-muted)">{{ $l->created_at->translatedFormat('d M Y') }}</div>
            <div style="margin-top:4px">{!! $l->status_badge !!}</div>
          </div>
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
      <div class="d-flex justify-content-between align-items-center mb-2" style="flex-wrap:wrap;gap:8px">
        <div class="form-section-title mb-0" style="border:none;padding:0">
          <i class="bi bi-upc-scan me-2" style="color:var(--primary)"></i>Label per Unit
          <span class="badge-status ms-2" style="background:#F3F4F6;color:#374151">
            {{ $barang->labels->count() }} unit
          </span>
        </div>
        @if($barang->labels->count() && auth()->user()->isAdmin())
          <a href="{{ route('barang.print-label', $barang->id) }}" class="btn-outline-custom btn-sm-custom">
            <i class="bi bi-printer"></i> Cetak
          </a>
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
        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px;font-size:11.5px;color:#6B7280">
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
                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F9FAFB;border:1px solid var(--border);border-radius:8px;min-width:0">
                  <span style="flex-shrink:0;width:9px;height:9px;border-radius:50%;background:{{ $dotColor($label->kondisi) }}"></span>
                  <span style="flex-shrink:0;width:46px;font-size:11px;font-weight:700;color:#6B7280">Unit {{ $label->urutan }}</span>
                  <span style="font-size:12.5px;font-weight:600;color:#374151;word-break:break-all;min-width:0;overflow-wrap:anywhere">{{ $label->kode_label }}</span>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="row g-2">
            @foreach($barang->labels->take(2) as $label)
              <div class="col-md-6">
                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F9FAFB;border:1px solid var(--border);border-radius:8px;min-width:0">
                  <span style="flex-shrink:0;width:9px;height:9px;border-radius:50%;background:{{ $dotColor($label->kondisi) }}"></span>
                  <span style="flex-shrink:0;width:46px;font-size:11px;font-weight:700;color:#6B7280">Unit {{ $label->urutan }}</span>
                  <span style="font-size:12.5px;font-weight:600;color:#374151;word-break:break-all;min-width:0;overflow-wrap:anywhere">{{ $label->kode_label }}</span>
                </div>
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
                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#F9FAFB;border:1px solid var(--border);border-radius:8px;min-width:0">
                  <span style="flex-shrink:0;width:9px;height:9px;border-radius:50%;background:{{ $dotColor($label->kondisi) }}"></span>
                  <span style="flex-shrink:0;width:46px;font-size:11px;font-weight:700;color:#6B7280">Unit {{ $label->urutan }}</span>
                  <span style="font-size:12.5px;font-weight:600;color:#374151;word-break:break-all;min-width:0;overflow-wrap:anywhere">{{ $label->kode_label }}</span>
                </div>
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
      <div class="table-toolbar">
        <span style="font-size:14px;font-weight:700">
          <i class="bi bi-arrow-down-circle me-2" style="color:var(--primary)"></i>
          Riwayat Distribusi ke Ruangan
          <span class="badge-status ms-2" style="background:#F3F4F6;color:#374151">
            {{ $barang->pengadaan->count() }} distribusi
          </span>
        </span>
      </div>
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
                <a href="{{ route('pengadaan.show', $d->id) }}" class="kode-link">
                  {{ $d->kode_pengadaan }}
                </a>
              </td>
              <td style="font-weight:700" data-label="Ruangan Tujuan">
                {{ $d->ruangan->nama_ruangan ?? '-' }}
                @if($d->ruangan)
                  <div style="font-size:11px;color:var(--text-muted)">{{ $d->ruangan->kode_ruangan }}</div>
                @endif
              </td>
              <td data-label="Jumlah">{{ number_format($d->jumlah) }} Unit</td>
              <td data-label="Tanggal">{{ $d->tanggal_pengadaan?->translatedFormat('d M Y') }}</td>
              <td style="color:var(--text-muted);font-size:12.5px" data-label="Keterangan">
                {{ $d->keterangan ? \Str::limit($d->keterangan, 40) : '-' }}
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
@endsection