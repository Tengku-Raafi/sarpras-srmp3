<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: Arial, sans-serif; font-size: 10.5px; color: #1C1C1E; }
  .header { text-align: center; padding: 16px 0 12px; border-bottom: 3px solid #C0392B; margin-bottom: 12px; }
  .header h1 { font-size: 14px; font-weight: 700; color: #C0392B; letter-spacing: 0.5px; }
  .header p  { color: #6B7280; font-size: 10px; margin-top: 4px; }
  .summary-table { width: 100%; border-collapse: separate; border-spacing: 6px; margin-bottom: 12px; }
  .summary-cell  { width: 25%; text-align: center; padding: 8px 4px; border-radius: 6px; border: 1px solid #E5E7EB; }
  .summary-label { font-size: 9px; color: #6B7280; margin-bottom: 3px; }
  .summary-value { font-size: 18px; font-weight: 700; }
  .cell-total { background: #FFF5F5; } .cell-total .summary-value { color: #C0392B; }
  .cell-baik  { background: #F0FFF4; } .cell-baik  .summary-value { color: #166534; }
  .cell-perlu { background: #FFFBEB; } .cell-perlu .summary-value { color: #92400E; }
  .cell-rusak { background: #FEF2F2; } .cell-rusak .summary-value { color: #991B1B; }
  .data-table { width: 100%; border-collapse: collapse; }
  .data-table thead th {
    background: #1B2537; color: #fff;
    padding: 7px 8px; text-align: left;
    font-size: 10px; font-weight: 700;
    border: 1px solid #1B2537;
  }
  .data-table tbody td {
    padding: 5px 8px; border: 1px solid #E5E7EB;
    font-size: 10px; vertical-align: middle;
  }
  .data-table tbody tr.even td { background: #F9FAFB; }
  .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 9px; font-weight: 700; }
  .badge-baik      { background: #DCFCE7; color: #166534; }
  .badge-perbaikan { background: #FEF3C7; color: #92400E; }
  .badge-rusak     { background: #FEE2E2; color: #991B1B; }
  .kode { font-weight: 700; color: #C0392B; }
  .footer-table { width: 100%; margin-top: 14px; }
  .footer-table td { font-size: 9.5px; color: #9CA3AF; }
  .footer-table .footer-right { text-align: right; }
</style>
</head>
<body>

<div class="header">
  <h1>LAPORAN SARANA DAN PRASARANA — SRMP 3 PEKANBARU</h1>
  <p>
    {{ $kategoriAktif ? 'Mitra: ' . $kategoriAktif->nama_kategori : 'Semua Mitra Penyalur' }}
    &nbsp;&bull;&nbsp;
    Dicetak: {{ now()->format('d M Y, H:i') }} WIB
  </p>
</div>

<table class="summary-table">
  <tr>
    <td class="summary-cell cell-total">
      <div class="summary-label">Total Item</div>
      <div class="summary-value">{{ $barangs->count() }}</div>
    </td>
    <td class="summary-cell cell-baik">
      <div class="summary-label">Kondisi Baik</div>
      <div class="summary-value">{{ $barangs->where('kondisi','baik')->count() }}</div>
    </td>
    <td class="summary-cell cell-perlu">
      <div class="summary-label">Perlu Perbaikan</div>
      <div class="summary-value">{{ $barangs->where('kondisi','perlu_perbaikan')->count() }}</div>
    </td>
    <td class="summary-cell cell-rusak">
      <div class="summary-label">Rusak</div>
      <div class="summary-value">{{ $barangs->where('kondisi','rusak')->count() }}</div>
    </td>
  </tr>
</table>

<table class="data-table">
  <thead>
    <tr>
      <th style="width:4%;text-align:center">No</th>
      <th style="width:12%">Kode Barang</th>
      <th style="width:26%">Nama Barang</th>
      <th style="width:15%">Mitra / Kategori</th>
      <th style="width:11%;text-align:center">Kondisi</th>
      <th style="width:8%;text-align:right">Jumlah</th>
      <th style="width:14%;text-align:right">Harga Satuan</th>
      <th style="width:10%;text-align:center">Tgl Masuk</th>
    </tr>
  </thead>
  <tbody>
    @foreach($barangs as $i => $b)
      <tr class="{{ $i % 2 !== 0 ? 'even' : '' }}">
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td class="kode">{{ $b->kode_barang }}</td>
        <td style="font-weight:600">{{ $b->nama_barang }}</td>
        <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
        <td style="text-align:center">
          @if($b->kondisi === 'baik')
            <span class="badge badge-baik">BAIK</span>
          @elseif($b->kondisi === 'perlu_perbaikan')
            <span class="badge badge-perbaikan">PERLU PERBAIKAN</span>
          @else
            <span class="badge badge-rusak">RUSAK</span>
          @endif
        </td>
        <td style="text-align:right">{{ number_format($b->jumlah) }}</td>
        <td style="text-align:right">
          {{ $b->harga_satuan ? 'Rp ' . number_format($b->harga_satuan, 0, ',', '.') : '-' }}
        </td>
        <td style="text-align:center">{{ $b->tanggal_masuk?->format('d/m/Y') ?? '-' }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

<table class="footer-table">
  <tr>
    <td>Total Unit: <strong>{{ number_format($barangs->sum('jumlah')) }}</strong></td>
    <td class="footer-right">Laporan digenerate otomatis oleh Sistem Informasi Sarpras SRMP 3 Pekanbaru</td>
  </tr>
</table>

</body>
</html>