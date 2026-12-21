<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  @include('partials.pdf-report-style')
</head>
<body>

@php
  $mitraLabel = $kategoriAktif ? 'Mitra: ' . $kategoriAktif->nama_kategori : 'Semua Mitra Penyalur';
  $totalUnit   = $barangs->sum(fn($b) => $b->total_unit ?? $b->jumlah);
  $totalKeluar = $barangs->sum('unit_keluar');
  $totalStok   = $barangs->sum(fn($b) => ($b->total_unit ?? $b->jumlah) - ($b->unit_keluar ?? 0));
  $totalBaik  = $barangs->where('kondisi','baik')->count();
  $totalPerlu = $barangs->where('kondisi','perlu_perbaikan')->count();
  $totalRusak = $barangs->where('kondisi','rusak')->count();

  $infoLine = $mitraLabel . '  |  Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
  $summaryLine = "Total: {$barangs->count()} item  |  Total Unit: " . number_format($totalUnit) .
                 "  |  Keluar: " . number_format($totalKeluar) . "  |  Stok: " . number_format($totalStok) .
                 "  |  Baik: {$totalBaik}  |  Perlu Perbaikan: {$totalPerlu}  |  Rusak: {$totalRusak}";
@endphp

@include('partials.pdf-report-header', [
  'title'       => 'LAPORAN DATA BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
  'infoLine'    => $infoLine,
  'summaryLine' => $summaryLine,
])

<table class="report-table">
  <thead>
    <tr>
      <th style="width:5%;text-align:center">No</th>
      <th style="width:13.5%">Kode Barang</th>
      <th style="width:21%">Nama Barang</th>
      <th style="width:11.5%">Mitra</th>
      <th style="width:8%;text-align:center">Kondisi</th>
      <th style="width:6.5%;text-align:right">Total</th>
      <th style="width:7%;text-align:right">Keluar</th>
      <th style="width:6%;text-align:right">Stok</th>
      <th style="width:11%;text-align:right">Harga Satuan</th>
      <th style="width:10.5%;text-align:center">Tgl. Masuk</th>
    </tr>
  </thead>
  <tbody>
    @forelse($barangs as $i => $b)
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td class="nowrap" style="color:#C0392B;font-weight:bold">{{ $b->kode_barang }}</td>
        <td style="font-weight:600">{{ $b->nama_barang }}</td>
        <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
        <td style="text-align:center">
          @if($b->kondisi === 'baik')
            <span class="badge badge-hijau">Baik</span>
          @elseif($b->kondisi === 'perlu_perbaikan')
            <span class="badge badge-kuning">Perlu Perbaikan</span>
          @else
            <span class="badge badge-merah">Rusak</span>
          @endif
        </td>
        <td class="nowrap" style="text-align:right;font-weight:600">{{ number_format($b->total_unit ?? $b->jumlah) }}</td>
        <td class="nowrap" style="text-align:right">{{ number_format($b->unit_keluar ?? 0) }}</td>
        <td class="nowrap" style="text-align:right;font-weight:600">{{ number_format(($b->total_unit ?? $b->jumlah) - ($b->unit_keluar ?? 0)) }}</td>
        <td class="nowrap" style="text-align:right">{{ $b->harga_satuan ? 'Rp '.number_format($b->harga_satuan,0,',','.') : '-' }}</td>
        <td class="nowrap" style="text-align:center">{{ $b->tanggal_masuk?->format('d/m/Y') ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="10" style="text-align:center;padding:20px;color:#9CA3AF">Tidak ada data</td></tr>
    @endforelse
  </tbody>
</table>

@include('partials.pdf-report-footer')

</body>
</html>