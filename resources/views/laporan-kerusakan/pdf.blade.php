<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page {
    margin: 20mm 20mm 16mm 25mm;
    size: A4 portrait;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  html, body {
    font-family: 'Times New Roman', Times, serif;
    font-size: 12pt;
    color: #000;
    height: 100%;
  }

  .konten { min-height: 185mm; }

  /* ── KOP ── */
  .kop-wrap { text-align:center; }
  .kop-instansi { font-size:10pt; line-height:1.8; }
  .kop-nama { font-size:18pt; font-weight:bold; letter-spacing:.5px; margin:4px 0; line-height:1.3; }
  .kop-sub { font-size:9.5pt; margin-top:3px; }
  .garis-tebal { border:none; border-top:3px solid #000; margin:10px 0 2px; }
  .garis-tipis  { border:none; border-top:1px solid #000; margin:0 0 14px; }

  /* ── JUDUL ── */
  .judul-wrap { text-align:center; margin:18px 0 16px; }
  .judul-utama { font-size:14pt; font-weight:bold; text-transform:uppercase; letter-spacing:.5px; line-height:1.5; }
  .judul-tahun { font-size:13pt; font-weight:bold; margin-top:4px; }
  .nomor-surat { font-size:10pt; margin-top:6px; }

  /* ── INFO ── */
  .info-wrap { margin-bottom:14px; }
  .info-wrap table { border-collapse:collapse; }
  .info-wrap td { font-size:11pt; padding:2px 4px; vertical-align:top; }
  .info-wrap .lbl { width:140px; }
  .info-wrap .sep { width:16px; }

  /* ── REKAP ── */
  .rekap-tbl { width:100%; border-collapse:collapse; margin-bottom:16px; }
  .rekap-tbl td { border:1px solid #000; text-align:center; padding:8px 6px; font-size:11pt; }
  .rk-val   { font-size:20pt; font-weight:bold; }
  .rk-label { font-size:9pt; color:#444; margin-top:2px; }

  /* ── TABEL DATA — wrapper untuk gap kiri-kanan ── */
  .tbl-outer { width:100%; border-collapse:collapse; margin-bottom:18px; }
  .tbl-outer > tbody > tr > td { padding:0 3%; }
  .data-tbl { width:100%; border-collapse:collapse; table-layout:fixed; }
  .data-tbl th, .data-tbl td {
    border:1px solid #000;
    padding:6px 8px;
    font-size:10.5pt;
    text-align:center;
    vertical-align:middle;
    word-wrap:break-word;
  }
  .data-tbl th { font-weight:bold; background:#f0f0f0; }
  .data-tbl td.left { text-align:left; }

  .col-no   { width:4%; }
  .col-kode { width:13%; }
  .col-brg  { width:17%; }
  .col-plpr { width:13%; }
  .col-desk { width:26%; }
  .col-jml  { width:7%; }
  .col-sts  { width:10%; }
  .col-tgl  { width:10%; }

  /* ── PENUTUP ── */
  .penutup { font-size:11pt; line-height:1.9; margin-bottom:0; text-align:justify; }

  /* ── TTD ── */
  .ttd-section { margin-top:50px; page-break-inside:avoid; }
  .ttd-wrap { width:100%; border-collapse:collapse; }
  .ttd-wrap td { vertical-align:top; text-align:center; font-size:11pt; padding:0 10%; width:50%; }
  .ttd-kota    { margin-bottom:3px; }
  .ttd-jabatan { line-height:1.7; }
  .ttd-space   { height:75px; }
  .ttd-nama    { font-weight:bold; text-decoration:underline; }
  .ttd-nip     { font-size:10pt; margin-top:2px; }

  /* ── FOOTER ── */
  .footer { margin-top:28px; border-top:1px solid #aaa; padding-top:5px; text-align:center; font-size:8.5pt; color:#666; font-family:Arial,sans-serif; }

  /* ── STATUS ── */
  .s-menunggu { color:#854D0E; font-weight:bold; }
  .s-diproses { color:#1E40AF; font-weight:bold; }
  .s-selesai  { color:#166534; font-weight:bold; }
  .s-ditolak  { color:#991B1B; font-weight:bold; }
  .s-ditunda  { color:#6B7280; font-weight:bold; }
</style>
</head>
<body>
<div class="konten">

  {{-- ── KOP ── --}}
  <div class="kop-wrap">
    <div class="kop-instansi">KEMENTERIAN SOSIAL REPUBLIK INDONESIA</div>
    <div class="kop-instansi">DIREKTORAT JENDERAL REHABILITASI SOSIAL</div>
    <div class="kop-nama">SEKOLAH RAKYAT MENENGAH PERTAMA 3</div>
    <div class="kop-sub">Pekanbaru, Riau &nbsp;|&nbsp; Unit Sarana dan Prasarana</div>
  </div>
  <hr class="garis-tebal">
  <hr class="garis-tipis">

  {{-- ── JUDUL ── --}}
  <div class="judul-wrap">
    <div class="judul-utama">
      LAPORAN KERUSAKAN BARANG<br>
      SARANA DAN PRASARANA
    </div>
    <div class="judul-tahun">TAHUN {{ date('Y') }}</div>
    <div class="nomor-surat">Nomor: {{ sprintf('LPR/%s/%s', date('Y'), str_pad($laporans->count(), 3, '0', STR_PAD_LEFT)) }}</div>
  </div>

  {{-- ── INFO ── --}}
  <div class="info-wrap">
    <table>
      <tr>
        <td class="lbl">Tanggal Cetak</td>
        <td class="sep">:</td>
        <td>{{ now()->isoFormat('D MMMM Y') }}</td>
      </tr>
      <tr>
        <td class="lbl">Dicetak Oleh</td>
        <td class="sep">:</td>
        <td><strong>{{ auth()->user()->name }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">Status Filter</td>
        <td class="sep">:</td>
        <td>{{ $filterStatus ? ucfirst($filterStatus) : 'Semua Status' }}</td>
      </tr>
      <tr>
        <td class="lbl">Total Laporan</td>
        <td class="sep">:</td>
        <td><strong>{{ $laporans->count() }} laporan</strong></td>
      </tr>
    </table>
  </div>

  {{-- ── REKAP ── --}}
  <table class="rekap-tbl">
    <tr>
      <td>
        <div class="rk-val">{{ $laporans->count() }}</div>
        <div class="rk-label">Total</div>
      </td>
      <td>
        <div class="rk-val" style="color:#854D0E">{{ $laporans->where('status','menunggu')->count() }}</div>
        <div class="rk-label">Menunggu</div>
      </td>
      <td>
        <div class="rk-val" style="color:#1E40AF">{{ $laporans->where('status','diproses')->count() }}</div>
        <div class="rk-label">Diproses</div>
      </td>
      <td>
        <div class="rk-val" style="color:#166534">{{ $laporans->where('status','selesai')->count() }}</div>
        <div class="rk-label">Selesai</div>
      </td>
      <td>
        <div class="rk-val" style="color:#991B1B">{{ $laporans->where('status','ditolak')->count() }}</div>
        <div class="rk-label">Ditolak</div>
      </td>
    </tr>
  </table>

  {{-- ── TABEL DATA ── --}}
  <table class="tbl-outer">
    <tbody><tr><td>
    <table class="data-tbl">
      <colgroup>
        <col class="col-no">
        <col class="col-kode">
        <col class="col-brg">
        <col class="col-plpr">
        <col class="col-desk">
        <col class="col-jml">
        <col class="col-sts">
        <col class="col-tgl">
      </colgroup>
      <thead>
        <tr>
          <th>No.</th>
          <th>Kode<br>Laporan</th>
          <th>Nama Barang</th>
          <th>Pelapor</th>
          <th>Deskripsi Kerusakan</th>
          <th>Jml<br>Rusak</th>
          <th>Status</th>
          <th>Tanggal<br>Lapor</th>
        </tr>
      </thead>
      <tbody>
        @forelse($laporans as $i => $l)
          @php $statusCls = 's-'.($l->status ?? 'ditunda'); @endphp
          <tr>
            <td>{{ $i + 1 }}.</td>
            <td style="font-size:10pt;font-weight:bold">{{ $l->kode_laporan }}</td>
            <td class="left" style="font-weight:600">{{ $l->barang->nama_barang ?? '-' }}</td>
            <td class="left">{{ $l->pelapor->name ?? '-' }}</td>
            <td class="left">{{ $l->deskripsi_kerusakan }}</td>
            <td>{{ $l->jumlah_rusak }}</td>
            <td><span class="{{ $statusCls }}">{{ ucfirst($l->status) }}</span></td>
            <td>{{ $l->tanggal_lapor?->format('d/m/Y') ?? '-' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align:center;padding:16px;color:#777;font-style:italic">
              Tidak ada data laporan kerusakan
            </td>
          </tr>
        @endforelse
        @for($e = 0; $e < max(0, 3 - $laporans->count()); $e++)
          <tr><td style="height:32px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>
    </td></tr></tbody>
  </table>

  {{-- ── PENUTUP ── --}}
  <div class="penutup">
    Demikian laporan kerusakan barang sarana dan prasarana ini dibuat untuk dipergunakan sebagaimana
    mestinya. Diharapkan tindak lanjut perbaikan dapat segera dilaksanakan demi menunjang kelancaran
    kegiatan belajar mengajar di SRMP 3 Pekanbaru.
  </div>

  {{-- ── TTD ── --}}
  <div class="ttd-section">
    <table class="ttd-wrap">
      <tr>
        <td>
          <div class="ttd-kota">Pekanbaru, {{ now()->isoFormat('D MMMM Y') }}</div>
          <div class="ttd-jabatan">Petugas Sarpras</div>
          <div class="ttd-space"></div>
          <div class="ttd-nama">{{ auth()->user()->name }}</div>
          <div class="ttd-nip">NIP. {{ auth()->user()->nip ?? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}</div>
        </td>
        <td>
          <div class="ttd-jabatan">Mengetahui,<br>Kepala Sekolah</div>
          <div class="ttd-space"></div>
          <div class="ttd-nama">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</div>
          <div class="ttd-nip">NIP. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
        </td>
      </tr>
    </table>
  </div>

  {{-- ── FOOTER ── --}}
  <div class="footer">
    Dicetak otomatis oleh Sistem Informasi Sarpras SRMP 3 Pekanbaru &nbsp;|&nbsp; {{ now()->format('d/m/Y H:i') }} WIB
  </div>

</div>
</body>
</html>