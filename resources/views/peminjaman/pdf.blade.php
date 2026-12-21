<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  @include('partials.pdf-report-style')
</head>
<body>

@php
  $totalMenunggu  = $peminjamans->where('status','menunggu')->count();
  $totalDisetujui = $peminjamans->where('status','disetujui')->count();
  $totalSelesai   = $peminjamans->where('status','selesai')->count();
  $totalDitolak   = $peminjamans->where('status','ditolak')->count();

  $statusLabel = $filterStatus ? 'Status: ' . ucfirst($filterStatus) : 'Semua Status';
  $infoLine    = $statusLabel . '  |  Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
  $summaryLine = "Total: {$peminjamans->count()} peminjaman  |  Menunggu: {$totalMenunggu}  |  " .
                 "Disetujui: {$totalDisetujui}  |  Selesai: {$totalSelesai}  |  Ditolak: {$totalDitolak}";
@endphp

@include('partials.pdf-report-header', [
  'title'       => 'LAPORAN DATA PEMINJAMAN BARANG — SRMP 3 PEKANBARU',
  'infoLine'    => $infoLine,
  'summaryLine' => $summaryLine,
])

<table class="report-table">
  <thead>
    <tr>
      <th style="width:5%;text-align:center">No</th>
      <th style="width:15%">Kode</th>
      <th style="width:17%">Nama Kegiatan</th>
      <th style="width:13%">Peminjam</th>
      <th style="width:18.5%">Barang Dipinjam</th>
      <th style="width:10.5%;text-align:center">Tgl Pinjam</th>
      <th style="width:10.5%;text-align:center">Tgl Kembali</th>
      <th style="width:10.5%;text-align:center">Status</th>
    </tr>
  </thead>
  <tbody>
    @forelse($peminjamans as $i => $p)
      @php
        $barangList = $p->items->map(fn($item) =>
          ($item->barang->nama_barang ?? '-') . ' (' . $item->jumlah . ' unit)'
        )->implode(', ');

        $badgeClass = match($p->status) {
            'menunggu'  => 'badge-kuning',
            'disetujui' => 'badge-biru',
            'selesai'   => 'badge-hijau',
            'ditolak'   => 'badge-merah',
            'batal'     => 'badge-abu',
            default     => 'badge-abu',
        };
      @endphp
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td class="nowrap" style="color:#C0392B;font-weight:bold">{{ $p->kode_peminjaman }}</td>
        <td style="font-weight:600">{{ $p->nama_kegiatan }}</td>
        <td>{{ $p->peminjam->name ?? '-' }}</td>
        <td style="color:#6B7280">{{ \Str::limit($barangList, 60) }}</td>
        <td class="nowrap" style="text-align:center">{{ $p->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
        <td class="nowrap" style="text-align:center">{{ $p->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
        <td style="text-align:center">
          <span class="badge {{ $badgeClass }}">{{ ucfirst($p->status ?? '-') }}</span>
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