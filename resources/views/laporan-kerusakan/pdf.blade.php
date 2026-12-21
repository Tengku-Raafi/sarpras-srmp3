<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  @include('partials.pdf-report-style')
</head>
<body>

@php
  $totalMenunggu = $laporans->where('status','menunggu')->count();
  $totalDiproses = $laporans->where('status','diproses')->count();
  $totalSelesai  = $laporans->where('status','selesai')->count();
  $totalDitolak  = $laporans->where('status','ditolak')->count();

  $statusLabel = $filterStatus ? 'Status: ' . ucfirst($filterStatus) : 'Semua Status';
  $infoLine    = $statusLabel . '  |  Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
  $summaryLine = "Total: {$laporans->count()} laporan  |  Menunggu: {$totalMenunggu}  |  " .
                 "Diproses: {$totalDiproses}  |  Selesai: {$totalSelesai}  |  Ditolak: {$totalDitolak}";
@endphp

@include('partials.pdf-report-header', [
  'title'       => 'LAPORAN KERUSAKAN BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
  'infoLine'    => $infoLine,
  'summaryLine' => $summaryLine,
])

<table class="report-table">
  <thead>
    <tr>
      <th style="width:5%;text-align:center">No</th>
      <th style="width:15%">Kode Laporan</th>
      <th style="width:15%">Nama Barang</th>
      <th style="width:12%">Pelapor</th>
      <th style="width:24%">Deskripsi Kerusakan</th>
      <th style="width:7%;text-align:right">Jml Rusak</th>
      <th style="width:11%;text-align:center">Tgl Lapor</th>
      <th style="width:11%;text-align:center">Status</th>
    </tr>
  </thead>
  <tbody>
    @forelse($laporans as $i => $l)
      @php
        $badgeClass = match($l->status) {
            'menunggu' => 'badge-kuning',
            'diproses' => 'badge-biru',
            'selesai'  => 'badge-hijau',
            'ditolak'  => 'badge-merah',
            'ditunda'  => 'badge-abu',
            default    => 'badge-abu',
        };
      @endphp
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td class="nowrap" style="color:#C0392B;font-weight:bold">{{ $l->kode_laporan }}</td>
        <td style="font-weight:600">{{ $l->barang->nama_barang ?? '-' }}</td>
        <td>{{ $l->pelapor->name ?? '-' }}</td>
        <td style="color:#6B7280">{{ \Str::limit($l->deskripsi_kerusakan, 70) }}</td>
        <td class="nowrap" style="text-align:right">{{ number_format($l->jumlah_rusak) }}</td>
        <td class="nowrap" style="text-align:center">{{ $l->tanggal_lapor?->format('d/m/Y') ?? '-' }}</td>
        <td style="text-align:center">
          <span class="badge {{ $badgeClass }}">{{ ucfirst($l->status ?? '-') }}</span>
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