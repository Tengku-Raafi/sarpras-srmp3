<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  @include('partials.pdf-report-style')
</head>
<body>

@php
  $totalSekolah   = $ruangans->where('jenis','sekolah')->count();
  $totalAsrama    = $ruangans->where('jenis','asrama')->count();
  $totalAreaLuar  = $ruangans->where('jenis','area_luar')->count();
  $totalKapasitas = $ruangans->sum('kapasitas');

  $jenisLabel = match(request('jenis')) {
      'sekolah' => 'Jenis: Sekolah',
      'asrama'  => 'Jenis: Asrama',
      'area_luar' => 'Jenis: Area Luar',
      default   => 'Semua Jenis Ruangan',
  };

  $infoLine    = $jenisLabel . '  |  Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
  $summaryLine = "Total: {$ruangans->count()} ruangan  |  Sekolah: {$totalSekolah}  |  Asrama: {$totalAsrama}  |  Area Luar: {$totalAreaLuar}  |  " .
                 'Total Kapasitas: ' . number_format($totalKapasitas) . ' orang';
@endphp

@include('partials.pdf-report-header', [
  'title'       => 'LAPORAN DATA RUANGAN — SRMP 3 PEKANBARU',
  'infoLine'    => $infoLine,
  'summaryLine' => $summaryLine,
])

<table class="report-table">
  <thead>
    <tr>
      <th style="width:30px;text-align:center">No</th>
      <th style="width:100px">Kode Ruangan</th>
      <th>Nama Ruangan</th>
      <th style="width:90px;text-align:center">Jenis</th>
      <th style="width:90px;text-align:right">Kapasitas</th>
      <th style="width:110px;text-align:right">Jumlah Distribusi</th>
      <th style="width:160px">Keterangan</th>
    </tr>
  </thead>
  <tbody>
    @forelse($ruangans as $i => $r)
      <tr>
        <td style="text-align:center">{{ $i + 1 }}</td>
        <td style="color:#C0392B;font-weight:bold">{{ $r->kode_ruangan }}</td>
        <td style="font-weight:600">{{ $r->nama_ruangan }}</td>
        <td style="text-align:center">
          @if($r->jenis === 'sekolah')
            <span class="badge badge-biru">Sekolah</span>
          @elseif($r->jenis === 'area_luar')
            <span class="badge badge-kuning">Area Luar</span>
          @else
            <span class="badge badge-hijau">Asrama</span>
          @endif
        </td>
        <td style="text-align:right">{{ $r->kapasitas ? number_format($r->kapasitas).' orang' : '-' }}</td>
        <td style="text-align:right">{{ number_format($r->pengadaan_count ?? 0) }} distribusi</td>
        <td style="color:#6B7280">{{ $r->keterangan ? \Str::limit($r->keterangan, 60) : '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="7" style="text-align:center;padding:20px;color:#9CA3AF">Tidak ada data</td></tr>
    @endforelse
  </tbody>
</table>

@include('partials.pdf-report-footer')

</body>
</html>