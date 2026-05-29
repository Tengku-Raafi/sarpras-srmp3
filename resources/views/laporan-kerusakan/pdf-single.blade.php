<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page {
    margin: 20mm 20mm 20mm 25mm;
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
  .judul-wrap { text-align:center; margin:18px 0 20px; }
  .judul-utama { font-size:14pt; font-weight:bold; text-transform:uppercase; letter-spacing:.5px; line-height:1.5; }
  .judul-sub { font-size:11pt; margin-top:6px; }
  .nomor-surat { font-size:10pt; margin-top:4px; }

  /* ── INFO ── */
  .info-wrap { margin-bottom:18px; }
  .info-wrap table { border-collapse:collapse; }
  .info-wrap td { font-size:11pt; padding:3px 4px; vertical-align:top; }
  .info-wrap .lbl { width:180px; }
  .info-wrap .sep { width:16px; }

  /* ── TABEL — wrapper untuk gap kiri-kanan ── */
  .tbl-outer { width:100%; border-collapse:collapse; margin-bottom:24px; }
  .tbl-outer > tbody > tr > td { padding:0 5%; }
  .data-tbl { width:100%; border-collapse:collapse; table-layout:fixed; }
  .data-tbl th, .data-tbl td {
    border:1px solid #000;
    padding:7px 8px;
    font-size:11pt;
    text-align:center;
    vertical-align:middle;
    word-wrap:break-word;
  }
  .data-tbl th { font-weight:bold; background:#f0f0f0; }
  .data-tbl td.left { text-align:left; }

  .col-no   { width:6%; }
  .col-brg  { width:28%; }
  .col-desk { width:42%; }
  .col-jml  { width:12%; }
  .col-sts  { width:12%; }

  /* ── PENUTUP ── */
  .penutup { font-size:11pt; line-height:1.9; text-align:justify; margin-bottom:0; }

  /* ── TTD ── */
  .ttd-section { margin-top:50px; page-break-inside:avoid; }
  .ttd-wrap { width:100%; border-collapse:collapse; }
  .ttd-wrap td { vertical-align:top; text-align:center; font-size:11pt; padding:0 10%; width:50%; }
  .ttd-kota    { margin-bottom:3px; }
  .ttd-jabatan { line-height:1.7; }
  .ttd-space   { height:75px; }
  .ttd-nama    { font-weight:bold; text-decoration:underline; }
  .ttd-nip     { font-size:10pt; margin-top:2px; }

  /* ── STATUS ── */
  .s-menunggu { color:#854D0E; font-weight:bold; }
  .s-diproses { color:#1E40AF; font-weight:bold; }
  .s-selesai  { color:#166534; font-weight:bold; }
  .s-ditolak  { color:#991B1B; font-weight:bold; }
  .s-ditunda  { color:#6B7280; font-weight:bold; }

  /* ── FOOTER ── */
  .footer { margin-top:28px; border-top:1px solid #aaa; padding-top:5px; text-align:center; font-size:8.5pt; color:#666; font-family:Arial,sans-serif; }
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
    <div class="judul-utama">SURAT LAPORAN KERUSAKAN BARANG</div>
    <div class="judul-sub">Sarana dan Prasarana</div>
    <div class="nomor-surat">Nomor: {{ $laporan->kode_laporan }}</div>
  </div>

  {{-- ── INFO ── --}}
  <div class="info-wrap">
    <table>
      <tr>
        <td class="lbl">Nama Pelapor</td>
        <td class="sep">:</td>
        <td><strong>{{ $laporan->pelapor->name ?? '-' }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">NIP</td>
        <td class="sep">:</td>
        <td>{{ $laporan->pelapor->nip ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Nama Barang</td>
        <td class="sep">:</td>
        <td>{{ $laporan->barang->nama_barang ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Jumlah Rusak</td>
        <td class="sep">:</td>
        <td>{{ $laporan->jumlah_rusak }} Unit</td>
      </tr>
      <tr>
        <td class="lbl">Tanggal Lapor</td>
        <td class="sep">:</td>
        <td>{{ $laporan->tanggal_lapor?->isoFormat('D MMMM Y') ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Status</td>
        <td class="sep">:</td>
        <td>
          <span class="s-{{ $laporan->status ?? 'ditunda' }}">
            {{ ucfirst($laporan->status ?? '-') }}
          </span>
        </td>
      </tr>
      @if($laporan->tanggal_selesai)
      <tr>
        <td class="lbl">Tanggal Selesai</td>
        <td class="sep">:</td>
        <td>{{ $laporan->tanggal_selesai->isoFormat('D MMMM Y') }}</td>
      </tr>
      @endif
      @if($laporan->catatan_petugas)
      <tr>
        <td class="lbl">Catatan Petugas</td>
        <td class="sep">:</td>
        <td>{{ $laporan->catatan_petugas }}</td>
      </tr>
      @endif
      <tr>
        <td class="lbl">Dicetak Oleh</td>
        <td class="sep">:</td>
        <td>{{ auth()->user()->name }} &nbsp;|&nbsp; {{ now()->isoFormat('D MMMM Y, HH:mm') }} WIB</td>
      </tr>
    </table>
  </div>

  {{-- ── TABEL ── --}}
  <table class="tbl-outer">
    <tbody><tr><td>
    <table class="data-tbl">
      <colgroup>
        <col class="col-no">
        <col class="col-brg">
        <col class="col-desk">
        <col class="col-jml">
        <col class="col-sts">
      </colgroup>
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama Barang</th>
          <th>Deskripsi Kerusakan</th>
          <th>Jml Rusak</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1.</td>
          <td class="left">{{ $laporan->barang->nama_barang ?? '-' }}</td>
          <td class="left">{{ $laporan->deskripsi_kerusakan }}</td>
          <td>{{ $laporan->jumlah_rusak }} unit</td>
          <td><span class="s-{{ $laporan->status ?? 'ditunda' }}">{{ ucfirst($laporan->status ?? '-') }}</span></td>
        </tr>
        {{-- baris kosong minimal 2 --}}
        @for($e = 0; $e < 2; $e++)
          <tr><td style="height:30px"></td><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>
    </td></tr></tbody>
  </table>

  {{-- ── PENUTUP ── --}}
  <div class="penutup">
    Demikian surat laporan kerusakan barang sarana dan prasarana ini dibuat untuk dipergunakan sebagaimana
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
          @if($laporan->konfirmator)
            <div class="ttd-nama">{{ $laporan->konfirmator->name }}</div>
            <div class="ttd-nip">NIP. {{ $laporan->konfirmator->nip ?? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}</div>
          @else
            <div class="ttd-nama">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</div>
            <div class="ttd-nip">NIP. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
          @endif
        </td>
        <td>
          <div class="ttd-jabatan">Yang Melaporkan,<br>&nbsp;</div>
          <div class="ttd-space"></div>
          <div class="ttd-nama">{{ $laporan->pelapor->name ?? '( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )' }}</div>
          <div class="ttd-nip">NIP. {{ $laporan->pelapor->nip ?? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}</div>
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