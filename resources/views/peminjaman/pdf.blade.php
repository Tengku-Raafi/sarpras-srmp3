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

  /* ── TABEL DATA — pakai wrapper untuk gap kiri-kanan ── */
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

  .col-no       { width:4%; }
  .col-tgl      { width:12%; }
  .col-nama     { width:22%; }
  .col-merek    { width:10%; }
  .col-jml      { width:7%; }
  .col-kegiatan { width:20%; }
  .col-kembali  { width:13%; }
  .col-status   { width:12%; }

  /* ── PENUTUP ── */
  .penutup { font-size:11pt; line-height:1.9; margin-bottom:0; text-align:justify; }

  /* ── TANDA TANGAN ── */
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
  .s-menunggu  { color:#854D0E; font-weight:bold; }
  .s-disetujui { color:#1E40AF; font-weight:bold; }
  .s-selesai   { color:#166534; font-weight:bold; }
  .s-ditolak   { color:#991B1B; font-weight:bold; }
  .s-batal     { color:#6B7280; font-weight:bold; }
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
      BUKU CATATAN PEMINJAMAN BARANG<br>
      INVENTARIS SEKOLAH
    </div>
    <div class="judul-tahun">TAHUN {{ date('Y') }}</div>
    <div class="nomor-surat">Nomor: {{ sprintf('PMJ/%s/%s', date('Y'), str_pad($peminjamans->count(), 3, '0', STR_PAD_LEFT)) }}</div>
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
        <td class="lbl">Total Peminjaman</td>
        <td class="sep">:</td>
        <td><strong>{{ $peminjamans->count() }} peminjaman</strong></td>
      </tr>
    </table>
  </div>

  {{-- ── TABEL DATA ── --}}
  <table class="tbl-outer">
    <tbody><tr><td>
    <table class="data-tbl">
      <colgroup>
        <col class="col-no">
        <col class="col-tgl">
        <col class="col-nama">
        <col class="col-merek">
        <col class="col-jml">
        <col class="col-kegiatan">
        <col class="col-kembali">
        <col class="col-status">
      </colgroup>
      <thead>
        <tr>
          <th>No.</th>
          <th>Tanggal<br>Peminjaman</th>
          <th>Nama Barang</th>
          <th>Merek</th>
          <th>Jml</th>
          <th>Nama Kegiatan /<br>Peminjam</th>
          <th>Tanggal<br>Pengembalian</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($peminjamans as $i => $p)
          @php
            $barangList = $p->items->map(fn($item) =>
              ($item->barang->nama_barang ?? '-') . ' (' . $item->jumlah . ' unit)'
            )->implode('; ');
            $merekList = $p->items->map(fn($item) =>
              $item->barang->merek ?? '-'
            )->unique()->implode(', ');
            $totalJml = $p->items->sum('jumlah');
            $statusCls = 's-' . ($p->status ?? 'batal');
          @endphp
          <tr>
            <td>{{ $i + 1 }}.</td>
            <td>{{ $p->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
            <td class="left">{{ $barangList }}</td>
            <td>{{ $merekList }}</td>
            <td>{{ $totalJml }}</td>
            <td class="left">
              {{ $p->nama_kegiatan }}<br>
              <span style="font-size:9.5pt;color:#555">{{ $p->peminjam->name ?? '-' }}</span>
            </td>
            <td>{{ $p->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
            <td><span class="{{ $statusCls }}">{{ ucfirst($p->status) }}</span></td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align:center;padding:16px;color:#777;font-style:italic">
              Tidak ada data peminjaman
            </td>
          </tr>
        @endforelse
        @for($e = 0; $e < max(0, 3 - $peminjamans->count()); $e++)
          <tr>
            <td style="height:32px"></td>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
          </tr>
        @endfor
      </tbody>
    </table>
    </td></tr></tbody>
  </table>

  {{-- ── PENUTUP ── --}}
  <div class="penutup">
    Demikian buku catatan peminjaman barang inventaris ini dibuat untuk dipergunakan sebagaimana mestinya.
    Mohon pengembalian barang dilakukan tepat waktu sesuai tanggal yang telah disepakati demi menjaga
    ketersediaan fasilitas sekolah.
  </div>

  {{-- ── TANDA TANGAN ── --}}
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