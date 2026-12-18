<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  @page {
    margin: 0;
    size: A4 portrait;
  }

  * { margin:0; padding:0; box-sizing:border-box; }
  html, body {
    font-family: 'Times New Roman', Times, serif;
    font-size: 12pt;
    color: #000;
    height: 100%;
    padding: 25mm;
  }

  .konten { min-height: 160mm; }

  /* ── KOP SEKOLAH ── */
  .kop-tbl { width:100%; border-collapse:collapse; margin-bottom:6px; }
  .kop-tbl td { vertical-align:middle; padding:0; }
  .kop-logo-cell { width:110px; text-align:center; }
  .kop-logo-cell img { width:105px; height:auto; }
  .kop-text-cell { text-align:center; padding-left:6px; }
  .kop-nama { font-size:14.5pt; font-weight:bold; letter-spacing:0; line-height:1.25; text-transform:uppercase; }
  .kop-alamat { font-size:9.5pt; margin-top:4px; line-height:1.5; }
  .garis-tebal { border:none; border-top:2.5px solid #000; margin:6px 0 0; }
  .garis-tipis  { border:none; border-top:1px solid #000; margin:2px 0 16px; }

  /* ── JUDUL ── */
  .judul-wrap { text-align:center; margin:0 0 18px; }
  .judul-utama { font-size:13pt; font-weight:bold; text-transform:uppercase; letter-spacing:.5px; }
  .nomor-surat { font-size:11pt; margin-top:3px; }

  /* ── SALAM PEMBUKA ── */
  .salam { font-size:11.5pt; margin-bottom:14px; line-height:1.8; }

  /* ── TABEL IDENTITAS ── */
  .identitas-tbl { width:100%; border-collapse:collapse; margin-bottom:16px; }
  .identitas-tbl td { border:1px solid #000; padding:6px 10px; font-size:11pt; vertical-align:top; }
  .identitas-tbl .lbl { width:150px; font-weight:normal; }
  .identitas-tbl .sep { width:14px; text-align:center; }

  /* ── PARAGRAF ── */
  .paragraf { font-size:11.5pt; line-height:1.85; text-align:justify; margin-bottom:14px; }

  /* ── TABEL BARANG ── */
  .data-tbl { width:100%; border-collapse:collapse; margin-bottom:14px; }
  .data-tbl th, .data-tbl td {
    border:1px solid #000;
    padding:7px 8px;
    font-size:10.8pt;
    text-align:center;
    vertical-align:middle;
    word-wrap:break-word;
  }
  .data-tbl th { font-weight:bold; background:#f0f0f0; }
  .data-tbl td.left { text-align:left; }

  .col-no    { width:6%; }
  .col-nama  { width:34%; }
  .col-jml   { width:12%; }
  .col-kondisi { width:20%; }
  .col-ket   { width:28%; }

  /* ── TANGGAL ── */
  .tgl-wrap { font-size:11.5pt; line-height:1.9; margin-bottom:14px; }

  /* ── TANDA TANGAN — selalu di bawah ── */
  .ttd-section { page-break-inside:avoid; }
  /* Tanda tangan + footer menempel di dasar halaman (surat pendek).
     Surat panjang: mengalir biasa di bawah isi supaya tidak bertabrakan. */
  .bawah-pojok { position:absolute; left:25mm; right:25mm; bottom:25mm; }
  .bawah-flow  { margin-top:44px; }
  .ttd-wrap { width:100%; border-collapse:collapse; }
  .ttd-wrap td { vertical-align:top; text-align:center; font-size:11pt; padding:0 8%; width:50%; }
  .ttd-label   { line-height:1.7; }
  .ttd-space   { height:96px; }
  .ttd-nama    { font-weight:bold; text-decoration:underline; }
  .ttd-nip     { font-size:10pt; margin-top:2px; }
  .ttd-kosong  { display:inline-block; width:150px; height:11pt; border-bottom:1px dotted #000; }

  /* ── STATUS ── */
  .s-menunggu  { color:#854D0E; font-weight:bold; }
  .s-disetujui { color:#1E40AF; font-weight:bold; }
  .s-selesai   { color:#166534; font-weight:bold; }
  .s-ditolak   { color:#991B1B; font-weight:bold; }
  .s-batal     { color:#6B7280; font-weight:bold; }

  /* ── FOOTER ── */
  .footer { margin-top:24px; border-top:1px solid #aaa; padding-top:5px; text-align:center; font-size:8.5pt; color:#666; font-family:Arial,sans-serif; }
</style>
</head>
<body>
<div class="konten">

  {{-- ── KOP SEKOLAH ── --}}
  <table class="kop-tbl">
    <tr>
      <td class="kop-logo-cell">
        @if($schoolSetting->logo_data_uri)
          <img src="{{ $schoolSetting->logo_data_uri }}" alt="Logo">
        @endif
      </td>
      <td class="kop-text-cell">
        <div class="kop-nama">{{ $schoolSetting->nama_sekolah }}</div>
        <div class="kop-alamat">
          @if($schoolSetting->alamat) Alamat: {{ $schoolSetting->alamat }} @endif
          @if($schoolSetting->telepon) &nbsp;|&nbsp; Telp: {{ $schoolSetting->telepon }} @endif
          @if($schoolSetting->email) <br>Email: {{ $schoolSetting->email }} @endif
        </div>
      </td>
      <td class="kop-logo-cell"></td>
    </tr>
  </table>
  <hr class="garis-tebal">
  <hr class="garis-tipis">

  {{-- ── JUDUL ── --}}
  <div class="judul-wrap">
    <div class="judul-utama">Laporan Peminjaman Barang</div>
    <div class="nomor-surat">Nomor: {{ $peminjaman->kode_peminjaman }}</div>
  </div>

  {{-- ── SALAM PEMBUKA ── --}}
  <div class="salam">
    Hormat kami,<br>
    Yang bertanda tangan di bawah ini:
  </div>

  {{-- ── IDENTITAS PEMINJAM ── --}}
  <table class="identitas-tbl">
    <tr>
      <td class="lbl">Nama</td>
      <td class="sep">:</td>
      <td><strong>{{ $peminjaman->peminjam->name ?? '-' }}</strong></td>
    </tr>
    <tr>
      <td class="lbl">NIP/NIS</td>
      <td class="sep">:</td>
      <td>{{ $peminjaman->peminjam->nip ?? '-' }}</td>
    </tr>
    <tr>
      <td class="lbl">Jabatan</td>
      <td class="sep">:</td>
      <td>{{ $peminjaman->peminjam->role_label ?? '-' }}</td>
    </tr>
    <tr>
      <td class="lbl">Maksud</td>
      <td class="sep">:</td>
      <td>{{ $peminjaman->nama_kegiatan }}</td>
    </tr>
  </table>

  {{-- ── PARAGRAF PEMBUKA ── --}}
  <div class="paragraf">
    Melalui surat ini, kami melaporkan peminjaman barang inventaris {{ $schoolSetting->nama_sekolah }}
    untuk mendukung kegiatan tersebut. Berikut adalah rincian barang yang dipinjam:
  </div>

  {{-- ── TABEL BARANG ── --}}
  <table class="data-tbl">
    <colgroup>
      <col class="col-no">
      <col class="col-nama">
      <col class="col-jml">
      <col class="col-kondisi">
      <col class="col-ket">
    </colgroup>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Kondisi Awal</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      @forelse($peminjaman->items as $i => $item)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td class="left">{{ $item->barang->nama_barang ?? '-' }}</td>
          <td>{{ $item->jumlah }} Unit</td>
          <td>{{ ucfirst(str_replace('_',' ', $item->barang->kondisi ?? '-')) }}</td>
          <td class="left">{{ $item->barang->keterangan ?: '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center;padding:14px;color:#777;font-style:italic">
            Tidak ada barang
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{-- ── TANGGAL ── --}}
  <div class="tgl-wrap">
    Tanggal Peminjaman: {{ $peminjaman->tanggal_pinjam?->isoFormat('D MMMM Y') ?? '-' }}<br>
    Tanggal Pengembalian (Estimasi): {{ $peminjaman->tanggal_kembali?->isoFormat('D MMMM Y') ?? '-' }}
  </div>

  {{-- ── PARAGRAF PENUTUP ── --}}
  <div class="paragraf">
    Barang-barang tersebut akan digunakan dengan penuh tanggung jawab dan akan dikembalikan tepat waktu
    dalam kondisi yang sama. Biaya pemeliharaan yang timbul akibat penyalahgunaan akan menjadi tanggung
    jawab peminjam.
  </div>

  <div class="paragraf" style="margin-bottom:0">
    Demikian laporan ini dibuat untuk dipergunakan sebagaimana mestinya.
  </div>

  <div class="{{ count($peminjaman->items) > 5 ? 'bawah-flow' : 'bawah-pojok' }}">
  {{-- ── TANDA TANGAN ── --}}
  {{-- Kiri: pihak yang melakukan peminjaman. Kanan: petugas sarpras (akun
       petugas sarpras pertama yang terdaftar), lengkap dengan NIP-nya. --}}
  <div class="ttd-section">
    <table class="ttd-wrap">
      <tr>
        <td>
          <div class="ttd-label">Hormat kami,</div>
          <div class="ttd-space"></div>
          <div class="ttd-nama">@if(!empty($peminjaman->peminjam->name)){{ $peminjaman->peminjam->name }}@else<span class="ttd-kosong"></span>@endif</div>
          <div class="ttd-nip">NIP/NIS. @if(!empty($peminjaman->peminjam->nip)){{ $peminjaman->peminjam->nip }}@else<span class="ttd-kosong"></span>@endif</div>
        </td>
        <td>
          <div class="ttd-label">Pekanbaru, {{ now()->isoFormat('D MMMM Y') }}</div>
          <div class="ttd-space"></div>
          @if($petugasSarpras)
            <div class="ttd-nama">{{ $petugasSarpras->name }}</div>
            <div class="ttd-nip">NIP. @if(!empty($petugasSarpras->nip)){{ $petugasSarpras->nip }}@else<span class="ttd-kosong"></span>@endif</div>
          @else
            <div class="ttd-nama"><span class="ttd-kosong"></span></div>
            <div class="ttd-nip">NIP. <span class="ttd-kosong"></span></div>
          @endif
          <div style="font-size:9.5pt;color:#555;margin-top:2px">Penanggung Jawab Inventaris</div>
        </td>
      </tr>
    </table>
  </div>

  {{-- ── FOOTER ── --}}
  <div class="footer">
    Dicetak otomatis oleh Sistem Informasi Sarpras {{ $schoolSetting->nama_sekolah }} &nbsp;|&nbsp; {{ now()->format('d/m/Y H:i') }} WIB
  </div>

  </div>
</div>
</body>
</html>