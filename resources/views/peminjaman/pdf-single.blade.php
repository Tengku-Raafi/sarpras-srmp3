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

  /* konten utama didorong min-height supaya TTD selalu di bawah */
  .konten {
    min-height: 185mm;
  }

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
  .info-wrap .lbl { width:160px; }
  .info-wrap .sep { width:16px; }

  /* ── TABEL BARANG — pakai wrapper tabel untuk centering di DomPDF ── */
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

  .col-no    { width:6%; }
  .col-nama  { width:40%; }
  .col-merek { width:20%; }
  .col-jml   { width:15%; }
  .col-ket   { width:19%; }

  /* ── PENUTUP ── */
  .penutup { font-size:11pt; line-height:1.9; text-align:justify; margin-bottom:0; }

  /* ── TANDA TANGAN — selalu di bawah ── */
  .ttd-section { margin-top:50px; page-break-inside:avoid; }
  .ttd-wrap { width:100%; border-collapse:collapse; }
  .ttd-wrap td { vertical-align:top; text-align:center; font-size:11pt; padding:0 10%; width:50%; }
  .ttd-kota    { margin-bottom:3px; }
  .ttd-jabatan { line-height:1.7; }
  .ttd-space   { height:75px; }
  .ttd-nama    { font-weight:bold; text-decoration:underline; }
  .ttd-nip     { font-size:10pt; margin-top:2px; }

  /* ── STATUS ── */
  .s-menunggu  { color:#854D0E; font-weight:bold; }
  .s-disetujui { color:#1E40AF; font-weight:bold; }
  .s-selesai   { color:#166534; font-weight:bold; }
  .s-ditolak   { color:#991B1B; font-weight:bold; }
  .s-batal     { color:#6B7280; font-weight:bold; }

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
    <div class="judul-utama">SURAT BUKTI PEMINJAMAN BARANG</div>
    <div class="judul-sub">Inventaris Sarana dan Prasarana</div>
    <div class="nomor-surat">Nomor: {{ $peminjaman->kode_peminjaman }}</div>
  </div>

  {{-- ── INFO ── --}}
  <div class="info-wrap">
    <table>
      <tr>
        <td class="lbl">Nama Peminjam</td>
        <td class="sep">:</td>
        <td><strong>{{ $peminjaman->peminjam->name ?? '-' }}</strong></td>
      </tr>
      <tr>
        <td class="lbl">NIP</td>
        <td class="sep">:</td>
        <td>{{ $peminjaman->peminjam->nip ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Nama Kegiatan</td>
        <td class="sep">:</td>
        <td>{{ $peminjaman->nama_kegiatan }}</td>
      </tr>
      <tr>
        <td class="lbl">Tanggal Pinjam</td>
        <td class="sep">:</td>
        <td>{{ $peminjaman->tanggal_pinjam?->isoFormat('D MMMM Y') ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Tanggal Kembali</td>
        <td class="sep">:</td>
        <td>{{ $peminjaman->tanggal_kembali?->isoFormat('D MMMM Y') ?? '-' }}</td>
      </tr>
      <tr>
        <td class="lbl">Status</td>
        <td class="sep">:</td>
        <td>
          <span class="s-{{ $peminjaman->status ?? 'batal' }}">
            {{ ucfirst($peminjaman->status ?? '-') }}
          </span>
        </td>
      </tr>
      @if($peminjaman->catatan)
      <tr>
        <td class="lbl">Catatan</td>
        <td class="sep">:</td>
        <td>{{ $peminjaman->catatan }}</td>
      </tr>
      @endif
      <tr>
        <td class="lbl">Dicetak Oleh</td>
        <td class="sep">:</td>
        <td>{{ auth()->user()->name }} &nbsp;|&nbsp; {{ now()->isoFormat('D MMMM Y, HH:mm') }} WIB</td>
      </tr>
    </table>
  </div>

  {{-- ── TABEL BARANG ── --}}
  <table class="tbl-outer">
    <tbody><tr><td>
    <table class="data-tbl">
      <colgroup>
        <col class="col-no">
        <col class="col-nama">
        <col class="col-merek">
        <col class="col-jml">
        <col class="col-ket">
      </colgroup>
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama Barang</th>
          <th>Merek</th>
          <th>Jumlah</th>
          <th>Kondisi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($peminjaman->items as $i => $item)
          <tr>
            <td>{{ $i + 1 }}.</td>
            <td class="left">{{ $item->barang->nama_barang ?? '-' }}</td>
            <td>{{ $item->barang->merek ?? '-' }}</td>
            <td>{{ $item->jumlah }} unit</td>
            <td>{{ ucfirst($item->barang->kondisi ?? '-') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align:center;padding:14px;color:#777;font-style:italic">
              Tidak ada barang
            </td>
          </tr>
        @endforelse
        @for($e = 0; $e < max(0, 2 - $peminjaman->items->count()); $e++)
          <tr><td style="height:30px"></td><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>
    </td></tr></tbody>
  </table>

  {{-- ── PENUTUP ── --}}
  <div class="penutup">
    Demikian surat bukti peminjaman barang inventaris ini dibuat untuk dipergunakan sebagaimana mestinya.
    Peminjam wajib mengembalikan barang dalam kondisi baik paling lambat pada tanggal yang telah ditetapkan.
  </div>

  {{-- ── TANDA TANGAN ── --}}
  <div class="ttd-section">
    <table class="ttd-wrap">
      <tr>
        <td>
          <div class="ttd-kota">Pekanbaru, {{ now()->isoFormat('D MMMM Y') }}</div>
          <div class="ttd-jabatan">Petugas Sarpras</div>
          <div class="ttd-space"></div>
          @if($peminjaman->konfirmator)
            <div class="ttd-nama">{{ $peminjaman->konfirmator->name }}</div>
            <div class="ttd-nip">NIP. {{ $peminjaman->konfirmator->nip ?? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}</div>
          @else
            <div class="ttd-nama">( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</div>
            <div class="ttd-nip">NIP. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
          @endif
        </td>
        <td>
          <div class="ttd-jabatan">Yang Meminjam,<br>&nbsp;</div>
          <div class="ttd-space"></div>
          <div class="ttd-nama">{{ $peminjaman->peminjam->name ?? '(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)' }}</div>
          <div class="ttd-nip">NIP. {{ $peminjaman->peminjam->nip ?? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}</div>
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