<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  @include('partials.pdf-report-style')
</head>
<body>

@php
  $totalDiajukan   = $pengadaans->where('status','diajukan')->count();
  $totalDiproses   = $pengadaans->where('status','diproses')->count();
  $totalSelesai    = $pengadaans->where('status','selesai')->count();
  $totalDibatalkan = $pengadaans->where('status','dibatalkan')->count();

  $infoLine    = 'Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
  $summaryLine = "Total: {$pengadaans->count()} pengadaan  |  Diajukan: {$totalDiajukan}  |  " .
                 "Diproses: {$totalDiproses}  |  Selesai: {$totalSelesai}  |  Dibatalkan: {$totalDibatalkan}";
@endphp

@include('partials.pdf-report-header', [
  'title'       => 'LAPORAN PENGADAAN BARANG — SRMP 3 PEKANBARU',
  'infoLine'    => $infoLine,
  'summaryLine' => $summaryLine,
])

<table class="report-table">
  <thead>
    <tr>
      <th style="width:5%;text-align:center">No</th>
      <th style="width:16%">Kode</th>
      <th style="width:20.5%">Nama Barang</th>
      <th style="width:13%">Mitra</th>
      <th style="width:16%">Ruangan Tujuan</th>
      <th style="width:8%;text-align:right">Jumlah</th>
      <th style="width:11%;text-align:center">Tanggal</th>
      <th style="width:10.5%;text-align:center">Status</th>
    </tr>
  </thead>
  <tbody>
    @forelse($pengadaans as $i => $p)
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td class="nowrap" style="color:#C0392B;font-weight:bold">{{ $p->kode_pengadaan }}</td>
        <td style="font-weight:600">{{ $p->nama_barang }}</td>
        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
        <td>{{ $p->ruangan->nama_ruangan ?? '-' }}</td>
        <td class="nowrap" style="text-align:right">{{ number_format($p->jumlah) }}</td>
        <td class="nowrap" style="text-align:center">{{ $p->tanggal_pengadaan?->format('d/m/Y') ?? '-' }}</td>
        <td style="text-align:center">
          @php
            $badgeClass = match($p->status) {
                'diajukan'   => 'badge-kuning',
                'diproses'   => 'badge-biru',
                'selesai'    => 'badge-hijau',
                'dibatalkan' => 'badge-merah',
                default      => 'badge-abu',
            };
          @endphp
          <span class="badge {{ $badgeClass }}">{{ ucfirst($p->status) }}</span>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" style="text-align:center;padding:20px;color:#9CA3AF">Tidak ada data</td></tr>
    @endforelse
  </tbody>
</table>

@include('partials.pdf-report-footer')

</body>
</html>