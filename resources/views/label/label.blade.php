<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $label->barang->nama_barang ?? 'Detail Unit' }} — Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Nunito', sans-serif; box-sizing: border-box; }
    body { margin: 0; background: #F3F4F6; color: #1F2937; }

    /* ===== Top bar (kop surat) ===== */
    .topbar {
      background: #fff; border-bottom: 2px solid #7B1414;
      padding: 14px 28px; display: flex; align-items: center;
      justify-content: space-between; gap: 16px;
    }
    .topbar img { height: 40px; width: auto; flex-shrink: 0; }
    .topbar .brand-center { text-align: center; flex: 1; }
    .topbar .brand-title { font-size: 15px; font-weight: 800; color: #7B1414; line-height: 1.25; }
    .topbar .brand-sub { font-size: 11.5px; color: #9CA3AF; }

    .page { max-width: 1080px; margin: 0 auto; padding: 24px 20px 48px; }

    /* ===== Header summary card ===== */
    .head-card {
      background: #fff; border-radius: 16px; border: 1px solid #EEF0F2;
      box-shadow: 0 2px 10px rgba(16,24,40,.04);
      padding: 22px 26px; display: flex; align-items: center;
      justify-content: space-between; gap: 20px; flex-wrap: wrap;
    }
    .head-left { display: flex; align-items: center; gap: 16px; }
    .item-name { font-size: 20px; font-weight: 800; line-height: 1.25; }
    .item-code { font-size: 12.5px; color: #6B7280; margin-top: 3px; }

    .badge-kondisi {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 16px; border-radius: 999px;
      font-size: 12px; font-weight: 800; letter-spacing: .3px;
    }
    .k-baik { background: #DCFCE7; color: #166534; }
    .k-perlu_perbaikan { background: #FEF3C7; color: #92400E; }
    .k-rusak { background: #FEE2E2; color: #991B1B; }

    .head-right { display: flex; align-items: center; gap: 16px; }
    .info-box {
      background: #F9FAFB; border: 1px solid #EEF0F2; border-radius: 10px;
      padding: 8px 16px; text-align: right;
    }
    .info-box-label { font-size: 10.5px; color: #9CA3AF; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
    .info-box-value { font-size: 13px; color: #374151; font-weight: 800; margin-top: 2px; }

    .cta-row { display: flex; gap: 10px; }
    .btn-cta {
      border: none; border-radius: 10px; padding: 10px 16px;
      font-size: 13px; font-weight: 800; display: flex; align-items: center;
      gap: 6px; text-decoration: none; white-space: nowrap;
    }
    .btn-report { background: #FEF2F2; color: #B91C1C; }
    .btn-print  { background: #1F2937; color: #fff; }

    /* ===== Grid layout: kiri-kanan ===== */
    .grid-main {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 18px; margin-top: 20px;
    }

    .section {
      background: #fff; border-radius: 16px; border: 1px solid #EEF0F2;
      box-shadow: 0 2px 10px rgba(16,24,40,.04); overflow: hidden;
    }
    .section-head {
      display: flex; align-items: center; gap: 8px;
      padding: 14px 20px; background: #FAFAFA;
      border-bottom: 1px solid #F0F0F0;
      font-size: 13px; font-weight: 800; color: #374151;
    }
    .section-head i { color: #C0392B; font-size: 15px; }

    .row-detail {
      display: flex; justify-content: space-between; gap: 14px;
      padding: 12px 20px; font-size: 13.5px;
      border-bottom: 1px solid #F3F4F6;
    }
    .row-detail:last-child { border-bottom: none; }
    .row-detail .lbl { color: #6B7280; font-weight: 600; flex-shrink: 0; }
    .row-detail .val { font-weight: 700; text-align: right; }
    .row-detail .val.muted { color: #9CA3AF; font-weight: 600; font-style: italic; }

    .status-pill {
      display: inline-block; padding: 2px 10px; border-radius: 999px;
      font-size: 10.5px; font-weight: 800; letter-spacing: .2px;
    }
    .s-diajukan   { background: #FEF3C7; color: #92400E; }
    .s-diproses   { background: #DBEAFE; color: #1E40AF; }
    .s-selesai    { background: #DCFCE7; color: #166534; }
    .s-dibatalkan { background: #FEE2E2; color: #991B1B; }

    /* Note + footer span full width under the grid */
    .note-box {
      margin-top: 18px; padding: 14px 20px; border-radius: 14px;
      background: #FFFBEB; border: 1px solid #FDE68A;
      font-size: 12.5px; color: #92400E;
      display: flex; gap: 10px; align-items: flex-start;
    }
    .note-box i { font-size: 16px; margin-top: 1px; }

    .footer-text {
      text-align: center; margin-top: 22px; font-size: 11.5px; color: #9CA3AF;
    }
    .footer-text .updated { display: block; margin-top: 2px; }

    @media (max-width: 640px) {
      .topbar { padding: 10px 14px; }
      .topbar img { height: 30px; }
      .topbar .brand-title { font-size: 12.5px; }
      .topbar .brand-sub { font-size: 10px; }
      .page { padding: 16px 12px 36px; }
      .head-card { padding: 18px; }
      .head-right { width: 100%; justify-content: space-between; }
    }

    @media print {
      body { background: #fff !important; }
      .cta-row, .footer-text, .topbar { display: none !important; }
      .head-card, .section { box-shadow: none; border-color: #ddd; }
      .grid-main { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>

  <div class="topbar">
    <img src="{{ asset('img/logo-kiri.png') }}" alt="Logo Kiri">
    <div class="brand-center">
      <div class="brand-title">Sarana &amp; Prasarana</div>
      <div class="brand-sub">SRMP 3 Pekanbaru</div>
    </div>
    <img src="{{ asset('img/logo-kanan.png') }}" alt="Logo Kanan">
  </div>

  <div class="page">

    {{-- ================= HEADER SUMMARY ================= --}}
    <div class="head-card">
      <div class="head-left">
        <div>
          <div class="item-name">{{ $label->barang->nama_barang ?? '-' }}</div>
          <div class="item-code">{{ $label->kode_label }}</div>
          <div class="mt-2">
            <span class="badge-kondisi k-{{ $label->kondisi }}">
              <i class="bi bi-{{ $label->kondisi === 'baik' ? 'check-circle-fill' : ($label->kondisi === 'rusak' ? 'x-circle-fill' : 'exclamation-triangle-fill') }}"></i>
              {{ strtoupper(str_replace('_',' ', $label->kondisi)) }}
            </span>
          </div>
        </div>
      </div>

      <div class="head-right">
        <div class="info-box">
          <div class="info-box-label">Terakhir diperbarui</div>
          <div class="info-box-value">{{ optional($label->updated_at)->translatedFormat('d F Y') ?? '-' }}</div>
        </div>

        @if(auth()->check() && auth()->user()->isPemohon())
          <div class="cta-row">
            <a href="{{ route('pengajuan-laporan.create', [
                'ruangan_id' => $label->ruangan_id,
                'barang_id'  => $label->barang_id,
                'label_id'   => $label->id,
              ]) }}" class="btn-cta btn-report">
              <i class="bi bi-exclamation-triangle"></i> Lapor Rusak
            </a>
          </div>
        @endif
      </div>
    </div>

    {{-- ================= GRID: KOLOM KIRI-KANAN ================= --}}
    <div class="grid-main">

      {{-- ---- Informasi Barang ---- --}}
      <div class="section">
        <div class="section-head"><i class="bi bi-info-circle"></i> Informasi Barang</div>

        <div class="row-detail">
          <span class="lbl">No urut unit</span>
          <span class="val">{{ str_pad($label->urutan, 2, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="row-detail">
          <span class="lbl">Kode Barang</span>
          <span class="val">{{ $label->barang->kode_barang ?? '-' }}</span>
        </div>
        <div class="row-detail">
          <span class="lbl">Kategori</span>
          <span class="val">{{ $label->barang->kategori->nama_kategori ?? '-' }}</span>
        </div>
        <div class="row-detail">
          <span class="lbl">Jumlah Keseluruhan</span>
          <span class="val">{{ $label->barang->jumlah ?? '-' }} unit</span>
        </div>
        <div class="row-detail">
          <span class="lbl">Harga Satuan</span>
          <span class="val">
            @if($label->barang->harga_satuan ?? null)
              Rp {{ number_format($label->barang->harga_satuan, 0, ',', '.') }}
            @else
              <span class="muted">-</span>
            @endif
          </span>
        </div>
        <div class="row-detail">
          <span class="lbl">Tanggal Masuk</span>
          <span class="val">{{ optional($label->barang->tanggal_masuk)->translatedFormat('d F Y') ?? '-' }}</span>
        </div>
        @if($label->barang->keterangan ?? null)
          <div class="row-detail">
            <span class="lbl">Keterangan</span>
            <span class="val">{{ $label->barang->keterangan }}</span>
          </div>
        @endif
      </div>

      {{-- ---- Lokasi & Distribusi ---- --}}
      <div class="section">
        <div class="section-head"><i class="bi bi-geo-alt"></i> Lokasi &amp; Distribusi</div>

        @if($label->ruangan)
          <div class="row-detail">
            <span class="lbl">Ruangan</span>
            <span class="val">{{ $label->ruangan->nama_ruangan }}</span>
          </div>
          <div class="row-detail">
            <span class="lbl">Kode Ruangan</span>
            <span class="val">{{ $label->ruangan->kode_ruangan ?? '-' }}</span>
          </div>
          @if($label->ruangan->jenis ?? null)
            <div class="row-detail">
              <span class="lbl">Jenis Ruangan</span>
              <span class="val">{{ ucwords(str_replace('_',' ', $label->ruangan->jenis)) }}</span>
            </div>
          @endif
          @if($label->ruangan->kapasitas ?? null)
            <div class="row-detail">
              <span class="lbl">Kapasitas Ruangan</span>
              <span class="val">{{ $label->ruangan->kapasitas }} orang</span>
            </div>
          @endif
          @if($label->ruangan->keterangan ?? null)
            <div class="row-detail">
              <span class="lbl">Keterangan Ruangan</span>
              <span class="val">{{ $label->ruangan->keterangan }}</span>
            </div>
          @endif
        @else
          <div class="row-detail">
            <span class="lbl">Status Distribusi</span>
            <span class="val muted">Belum didistribusikan (di gudang)</span>
          </div>
        @endif
      </div>

      {{-- ---- Riwayat Pengadaan ---- --}}
      @if($label->pengadaan)
        <div class="section">
          <div class="section-head"><i class="bi bi-clipboard-check"></i> Riwayat Pengadaan</div>

          <div class="row-detail">
            <span class="lbl">Kode Pengadaan</span>
            <span class="val">{{ $label->pengadaan->kode_pengadaan ?? '-' }}</span>
          </div>
          @if($label->pengadaan->sumber_dana ?? null)
            <div class="row-detail">
              <span class="lbl">Sumber Dana</span>
              <span class="val">{{ $label->pengadaan->sumber_dana }}</span>
            </div>
          @endif
          @if($label->pengadaan->tanggal_pengadaan ?? null)
            <div class="row-detail">
              <span class="lbl">Tanggal Pengadaan</span>
              <span class="val">{{ optional($label->pengadaan->tanggal_pengadaan)->translatedFormat('d F Y') }}</span>
            </div>
          @endif
          @if($label->pengadaan->status ?? null)
            <div class="row-detail">
              <span class="lbl">Status</span>
              <span class="val">
                <span class="status-pill s-{{ $label->pengadaan->status }}">
                  {{ strtoupper($label->pengadaan->status) }}
                </span>
              </span>
            </div>
          @endif
          @if($label->pengadaan->keterangan ?? null)
            <div class="row-detail">
              <span class="lbl">Keterangan</span>
              <span class="val">{{ $label->pengadaan->keterangan }}</span>
            </div>
          @endif
        </div>
      @endif

    </div>

    {{-- ================= CATATAN UNTUK GURU ================= --}}
    <div class="note-box">
      <i class="bi bi-info-circle-fill"></i>
      <div>
        Halaman ini menampilkan data terkini unit sarana &amp; prasarana.
        @if(auth()->check() && auth()->user()->isPemohon())
          Jika Bapak/Ibu menemukan unit dalam kondisi rusak atau perlu perbaikan, silakan laporkan melalui tombol
          <strong>"Lapor Rusak"</strong> di atas.
        @else
          Jika ditemukan unit dalam kondisi rusak atau perlu perbaikan, sampaikan ke guru/staff terkait
          agar dapat diajukan melalui menu Pengajuan Laporan Kerusakan.
        @endif
      </div>
    </div>

    <div class="footer-text">
      Sistem Sarpras — SRMP 3 Pekanbaru
      <span class="updated">
        Data label diperbarui: {{ optional($label->updated_at)->translatedFormat('d F Y, H:i') ?? '-' }} WIB
      </span>
    </div>

  </div>

</body>
</html>