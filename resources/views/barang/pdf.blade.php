<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <style>
    * { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; }
    body { margin: 20px; color: #1a1a1a; }
    .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #C0392B; padding-bottom: 12px; }
    .header h1 { font-size: 16px; font-weight: bold; margin: 0 0 4px; color: #C0392B; }
    .header p  { margin: 2px 0; font-size: 11px; color: #555; }
    .meta table { width: 100%; margin-bottom: 14px; }
    .meta td { padding: 3px 6px; font-size: 11px; }
    .meta td:first-child { font-weight: bold; width: 140px; color: #555; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.data thead tr { background: #C0392B; color: white; }
    table.data th { padding: 7px 8px; text-align: left; font-size: 10.5px; font-weight: bold; }
    table.data td { padding: 6px 8px; border-bottom: 1px solid #EAECF0; font-size: 10.5px; }
    table.data tbody tr:nth-child(even) { background: #F9FAFB; }
    .badge { padding: 2px 7px; border-radius: 10px; font-size: 10px; font-weight: bold; }
    .badge-baik      { background: #DCFCE7; color: #166534; }
    .badge-perbaikan { background: #FEF3C7; color: #92400E; }
    .badge-rusak     { background: #FEE2E2; color: #991B1B; }
    .footer { margin-top: 20px; font-size: 10px; color: #9CA3AF; text-align: center; border-top: 1px solid #EAECF0; padding-top: 8px; }
  </style>
</head>
<body>

<div class="header">
  <h1>LAPORAN DATA BARANG SARANA DAN PRASARANA</h1>
  <p>SRMP 3 Pekanbaru &nbsp;|&nbsp; Sistem Informasi Sarpras</p>
  @if($kategoriAktif)
    <p>Mitra Penyalur: <strong>{{ $kategoriAktif->nama_kategori }}</strong></p>
  @endif
</div>

<div class="meta">
  <table>
    <tr>
      <td>Tanggal Export</td>
      <td>: {{ date('d F Y, H:i') }} WIB</td>
    </tr>
    <tr>
      <td>Mitra / Kategori</td>
      <td>: {{ $kategoriAktif ? $kategoriAktif->nama_kategori : 'Semua Mitra' }}</td>
    </tr>
    <tr>
      <td>Total Data</td>
      <td>: {{ $barangs->count() }} barang</td>
    </tr>
  </table>
</div>

@php
  $totalUnit  = $barangs->sum('jumlah');
  $totalBaik  = $barangs->where('kondisi','baik')->count();
  $totalPerlu = $barangs->where('kondisi','perlu_perbaikan')->count();
  $totalRusak = $barangs->where('kondisi','rusak')->count();
@endphp

<table style="width:100%;margin-bottom:14px">
  <tr>
    <td style="width:25%;padding:6px 10px;border:1px solid #EAECF0;text-align:center">
      <div style="font-size:10px;color:#9CA3AF;text-transform:uppercase">Total Unit</div>
      <div style="font-size:20px;font-weight:bold">{{ number_format($totalUnit) }}</div>
    </td>
    <td style="width:5%"></td>
    <td style="width:20%;padding:6px 10px;border:1px solid #DCFCE7;text-align:center;background:#F0FDF4">
      <div style="font-size:10px;color:#166534;text-transform:uppercase">Baik</div>
      <div style="font-size:20px;font-weight:bold;color:#166534">{{ $totalBaik }}</div>
    </td>
    <td style="width:5%"></td>
    <td style="width:20%;padding:6px 10px;border:1px solid #FEF3C7;text-align:center;background:#FFFBEB">
      <div style="font-size:10px;color:#92400E;text-transform:uppercase">Perlu Perbaikan</div>
      <div style="font-size:20px;font-weight:bold;color:#92400E">{{ $totalPerlu }}</div>
    </td>
    <td style="width:5%"></td>
    <td style="width:20%;padding:6px 10px;border:1px solid #FEE2E2;text-align:center;background:#FFF1F2">
      <div style="font-size:10px;color:#991B1B;text-transform:uppercase">Rusak</div>
      <div style="font-size:20px;font-weight:bold;color:#991B1B">{{ $totalRusak }}</div>
    </td>
  </tr>
</table>

<table class="data">
  <thead>
    <tr>
      <th style="width:30px">No</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Mitra</th>
      <th>Kondisi</th>
      <th style="text-align:right">Jumlah</th>
      <th style="text-align:right">Harga Satuan</th>
      <th>Tgl Masuk</th>
    </tr>
  </thead>
  <tbody>
    @forelse($barangs as $i => $b)
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td style="color:#C0392B;font-weight:bold">{{ $b->kode_barang }}</td>
        <td style="font-weight:600">{{ $b->nama_barang }}</td>
        <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
        <td>
          @if($b->kondisi === 'baik')
            <span class="badge badge-baik">Baik</span>
          @elseif($b->kondisi === 'perlu_perbaikan')
            <span class="badge badge-perbaikan">Perlu Perbaikan</span>
          @else
            <span class="badge badge-rusak">Rusak</span>
          @endif
        </td>
        <td style="text-align:right">{{ number_format($b->jumlah) }} unit</td>
        <td style="text-align:right">{{ $b->harga_satuan ? 'Rp '.number_format($b->harga_satuan,0,',','.') : '-' }}</td>
        <td>{{ $b->tanggal_masuk?->format('d/m/Y') ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="8" style="text-align:center;padding:20px;color:#9CA3AF">Tidak ada data</td></tr>
    @endforelse
  </tbody>
</table>

<div class="footer">
  Dicetak oleh Sistem Informasi Sarpras SRMP 3 Pekanbaru &nbsp;|&nbsp; {{ date('d/m/Y H:i') }} WIB
</div>
</body>
</html>