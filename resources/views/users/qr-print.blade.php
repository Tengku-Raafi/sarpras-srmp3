{{--
  views/users/qr-print.blade.php
  Poster QR registrasi guru — tema merah putih & biru navy
  Route: GET /users/qr-print  (name: users.qr-print)
  Controller: return view('users.qr-print', ['url' => route('register.guru')])
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>QR Registrasi Guru — SRMP 3 Pekanbaru</title>
  <link rel="icon" type="image/png" href="{{ asset('img/Logo SRMP 3.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:   #0F2347;
      --navy2:  #1A3560;
      --red:    #CC2229;
      --red2:   #E8333B;
      --white:  #FFFFFF;
      --offwhite: #F8F9FC;
      --silver: #E2E8F0;
    }

    /* ── Screen: center poster di tengah layar ── */
    html, body {
      min-height: 100vh;
      background: #E8ECF2;
      font-family: 'Plus Jakarta Sans', sans-serif;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 40px 20px 120px;
    }

    /* ── Print: full A4, no margin ── */
    @media print {
      @page { size: A4 portrait; margin: 0; }
      html, body {
        width: 210mm;
        height: 297mm;
        padding: 0;
        background: white;
        display: block;
      }
      .no-print { display: none !important; }
      .poster { box-shadow: none; }
    }

    /* ══ POSTER ══════════════════════════════════════════ */
    .poster {
      width: 210mm;
      min-height: 297mm;
      background: var(--navy);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      border-radius: 4px;
      box-shadow: 0 24px 80px rgba(0,0,0,.22), 0 4px 16px rgba(0,0,0,.12);
    }

    @media print {
      .poster {
        width: 210mm;
        height: 297mm;
        border-radius: 0;
        min-height: unset;
      }
    }

    /* ── Dekorasi background ── */
    .deco-dots {
      position: absolute; inset: 0;
      background-image: radial-gradient(rgba(255,255,255,.05) 1.5px, transparent 1.5px);
      background-size: 24px 24px;
      z-index: 0;
    }
    .deco-diag {
      position: absolute; inset: 0;
      background-image: repeating-linear-gradient(
        -45deg,
        rgba(255,255,255,.018) 0, rgba(255,255,255,.018) 1px,
        transparent 1px, transparent 36px
      );
      z-index: 0;
    }
    .deco-blob-tl {
      position: absolute;
      width: 500px; height: 500px; border-radius: 50%;
      background: radial-gradient(circle, rgba(204,34,41,.35) 0%, transparent 65%);
      top: -180px; left: -140px; z-index: 0;
    }
    .deco-blob-br {
      position: absolute;
      width: 400px; height: 400px; border-radius: 50%;
      background: radial-gradient(circle, rgba(26,53,96,.8) 0%, transparent 70%);
      bottom: -120px; right: -100px; z-index: 0;
    }

    /* ── Top stripe merah-putih-biru ── */
    .stripe-top {
      position: absolute; top: 0; left: 0; right: 0;
      display: flex; height: 8px; z-index: 10;
    }
    .stripe-top .s-red   { flex: 1; background: var(--red); }
    .stripe-top .s-white { flex: 1; background: var(--white); }
    .stripe-top .s-navy  { flex: 1; background: #2563EB; }

    /* ── Bottom stripe ── */
    .stripe-bot {
      position: absolute; bottom: 0; left: 0; right: 0;
      display: flex; height: 8px; z-index: 10;
    }
    .stripe-bot .s-navy  { flex: 1; background: #2563EB; }
    .stripe-bot .s-white { flex: 1; background: var(--white); }
    .stripe-bot .s-red   { flex: 1; background: var(--red); }

    /* ══ HEADER ══ */
    .header {
      position: relative; z-index: 2;
      padding: 26px 36px 22px;
      display: flex; align-items: center; gap: 16px;
      border-bottom: 1px solid rgba(255,255,255,.1);
      margin-top: 8px;
    }
    .logo-wrap {
      width: 62px; height: 62px;
      border-radius: 16px;
      background: rgba(255,255,255,.95);
      border: 1.5px solid rgba(255,255,255,.25);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0; overflow: hidden;
    }
    .logo-wrap img { width: 62px; height: 62px; object-fit: cover; border-radius: 16px; }
    .school-info { flex: 1; }
    .school-name {
      font-size: 16px; font-weight: 900; color: var(--white);
      letter-spacing: -.2px; line-height: 1.2;
    }
    .school-sub {
      font-size: 10.5px; color: #93C5FD;
      font-weight: 600; margin-top: 4px;
      letter-spacing: .5px; text-transform: uppercase;
    }
    .header-badge {
      display: flex; align-items: center; gap: 6px;
      background: var(--red);
      color: var(--white);
      font-size: 10px; font-weight: 800;
      padding: 7px 14px; border-radius: 20px;
      letter-spacing: .5px; text-transform: uppercase;
      white-space: nowrap;
      box-shadow: 0 3px 14px rgba(204,34,41,.5);
    }
    /* icon bangunan sekolah SVG inline */
    .header-badge svg { width: 13px; height: 13px; fill: white; flex-shrink: 0; }

    /* ══ HERO ══ */
    .hero {
      position: relative; z-index: 2;
      padding: 34px 36px 22px;
      text-align: center;
    }
    .hero-pill {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(204,34,41,.15);
      border: 1px solid rgba(204,34,41,.4);
      color: #FCA5A5;
      font-size: 10px; font-weight: 700;
      padding: 6px 16px; border-radius: 30px;
      letter-spacing: 1px; text-transform: uppercase;
      margin-bottom: 20px;
    }
    /* icon QR kecil SVG */
    .hero-pill svg { width: 12px; height: 12px; fill: #FCA5A5; flex-shrink: 0; }

    .hero-title {
      font-size: 50px; font-weight: 900;
      color: var(--white); line-height: 1;
      letter-spacing: -2px; margin-bottom: 14px;
    }
    .hero-title .red   { color: var(--red2); }
    .hero-title .white { color: var(--white); }

    .hero-desc {
      font-size: 13.5px; color: rgba(255,255,255,.55);
      font-weight: 500; line-height: 1.65;
      max-width: 420px; margin: 0 auto;
    }

    /* ══ QR SECTION ══ */
    .qr-section {
      position: relative; z-index: 2;
      display: flex; justify-content: center; align-items: center;
      padding: 4px 36px 4px;
      flex: 1;
    }
    .qr-outer {
      background: linear-gradient(135deg, rgba(204,34,41,.6), rgba(255,255,255,.3), rgba(37,99,235,.5));
      border-radius: 30px;
      padding: 3px;
      box-shadow: 0 0 50px rgba(204,34,41,.2), 0 24px 70px rgba(0,0,0,.45);
    }
    .qr-card {
      background: var(--white);
      border-radius: 28px;
      padding: 28px 28px 20px;
      display: flex; flex-direction: column; align-items: center;
      position: relative;
    }
    /* scan corner — biru navy */
    .qr-card::before {
      content: ''; position: absolute;
      top: -3px; left: -3px;
      width: 24px; height: 24px;
      border: 3px solid var(--navy); border-right: none; border-bottom: none;
      border-radius: 8px 0 0 0;
    }
    .qr-card::after {
      content: ''; position: absolute;
      top: -3px; right: -3px;
      width: 24px; height: 24px;
      border: 3px solid var(--navy); border-left: none; border-bottom: none;
      border-radius: 0 8px 0 0;
    }
    .corner-bl {
      position: absolute; bottom: -3px; left: -3px;
      width: 24px; height: 24px;
      border: 3px solid var(--navy); border-right: none; border-top: none;
      border-radius: 0 0 0 8px;
    }
    .corner-br {
      position: absolute; bottom: -3px; right: -3px;
      width: 24px; height: 24px;
      border: 3px solid var(--navy); border-left: none; border-top: none;
      border-radius: 0 0 8px 0;
    }

    /* label SCAN di atas QR */
    .qr-scan-label {
      font-size: 9px; font-weight: 800;
      letter-spacing: 2.5px; text-transform: uppercase;
      color: #94A3B8; margin-bottom: 14px;
      display: flex; align-items: center; gap: 8px;
    }
    .qr-scan-label::before, .qr-scan-label::after {
      content: ''; flex: 1; height: 1px; background: #E2E8F0;
    }

    .qr-inner {
      width: 228px; height: 228px;
      display: flex; align-items: center; justify-content: center;
    }
    .qr-inner svg { width: 228px; height: 228px; display: block; }

    .qr-url {
      margin-top: 12px;
      font-size: 9.5px; color: #94A3B8;
      font-family: 'Space Mono', monospace;
      text-align: center; word-break: break-all;
      max-width: 228px; line-height: 1.5;
    }

    /* ══ STEPS ══ */
    .steps {
      position: relative; z-index: 2;
      padding: 24px 36px 16px;
    }
    .steps-label {
      font-size: 9px; font-weight: 700;
      color: rgba(255,255,255,.3);
      letter-spacing: 2.5px; text-transform: uppercase;
      text-align: center; margin-bottom: 14px;
    }
    .steps-grid {
      display: grid; grid-template-columns: repeat(3,1fr); gap: 10px;
    }
    .step {
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.09);
      border-radius: 16px; padding: 16px 12px; text-align: center;
    }
    .step-icon {
      width: 36px; height: 36px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 10px;
    }
    .step-icon svg { width: 18px; height: 18px; flex-shrink: 0; }
    .step:nth-child(1) .step-icon { background: rgba(204,34,41,.2); border: 1px solid rgba(204,34,41,.3); }
    .step:nth-child(1) .step-icon svg { fill: #FCA5A5; }
    .step:nth-child(2) .step-icon { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); }
    .step:nth-child(2) .step-icon svg { fill: rgba(255,255,255,.9); }
    .step:nth-child(3) .step-icon { background: rgba(37,99,235,.2); border: 1px solid rgba(37,99,235,.35); }
    .step:nth-child(3) .step-icon svg { fill: #93C5FD; }
    .step-num {
      font-size: 9px; font-weight: 800; letter-spacing: 1px;
      color: rgba(255,255,255,.25); text-transform: uppercase;
      margin-bottom: 4px;
    }
    .step-text {
      font-size: 11px; font-weight: 600;
      color: rgba(255,255,255,.75); line-height: 1.5;
    }

    /* ══ INFO BANNER ══ */
    .info-banner {
      position: relative; z-index: 2;
      margin: 0 36px 20px;
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.1);
      border-left: 3px solid var(--red);
      border-radius: 12px; padding: 14px 18px;
      display: flex; align-items: flex-start; gap: 12px;
    }
    .info-icon {
      width: 32px; height: 32px; flex-shrink: 0;
      background: rgba(204,34,41,.15);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
    }
    .info-icon svg { width: 16px; height: 16px; fill: #FCA5A5; }
    .info-text {
      font-size: 11px; color: rgba(255,255,255,.6);
      line-height: 1.65; font-weight: 500;
    }
    .info-text strong { color: #FCA5A5; font-weight: 700; }

    /* ══ FOOTER ══ */
    .footer {
      position: relative; z-index: 2;
      border-top: 1px solid rgba(255,255,255,.08);
      padding: 14px 36px 20px;
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 8px;
    }
    .footer-left {
      display: flex; align-items: center; gap: 8px;
      font-size: 10px; color: rgba(255,255,255,.28); font-weight: 500;
    }
    .footer-left svg { width: 12px; height: 12px; fill: rgba(255,255,255,.25); }
    .footer-right {
      font-size: 10px; color: rgba(255,255,255,.28);
      font-family: 'Space Mono', monospace;
    }

    /* ══ PRINT BAR ══ */
    .print-bar {
      position: fixed; bottom: 28px; right: 28px;
      z-index: 9999; display: flex; gap: 10px;
    }
    .btn-print {
      background: var(--red); color: white; border: none;
      padding: 13px 26px; border-radius: 14px;
      font-size: 14px; font-weight: 700; cursor: pointer;
      font-family: 'Plus Jakarta Sans', sans-serif;
      box-shadow: 0 8px 24px rgba(204,34,41,.45);
      display: flex; align-items: center; gap: 8px;
      transition: transform .15s, box-shadow .15s;
    }
    .btn-print svg { width: 18px; height: 18px; fill: white; flex-shrink: 0; }
    .btn-print:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(204,34,41,.6); }
    .btn-back {
      background: white; color: var(--navy);
      border: 1px solid #CBD5E1;
      padding: 13px 20px; border-radius: 14px;
      font-size: 14px; font-weight: 600; cursor: pointer;
      text-decoration: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      display: flex; align-items: center; gap: 8px;
      transition: background .15s;
    }
    .btn-back svg { width: 16px; height: 16px; fill: var(--navy); flex-shrink: 0; }
    .btn-back:hover { background: #F1F5F9; }
  </style>
</head>
<body>

<div class="poster">
  <!-- Dekorasi -->
  <div class="stripe-top"><div class="s-red"></div><div class="s-white"></div><div class="s-navy"></div></div>
  <div class="stripe-bot"><div class="s-navy"></div><div class="s-white"></div><div class="s-red"></div></div>
  <div class="deco-dots"></div>
  <div class="deco-diag"></div>
  <div class="deco-blob-tl"></div>
  <div class="deco-blob-br"></div>

  <!-- ══ HEADER ══ -->
  <div class="header">
    <div class="logo-wrap">
      <img src="{{ asset('img/Logo SRMP 3.png') }}" alt="Logo SRMP 3 Pekanbaru">
    </div>
    <div class="school-info">
      <div class="school-name">SRMP 3 Pekanbaru</div>
      <div class="school-sub">Sistem Informasi Sarana &amp; Prasarana</div>
    </div>
    <div class="header-badge">
      <!-- ikon gedung sekolah -->
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 3L1 9.5V11h2v9h4v-5h2v5h4v-9h2V9.5L12 3zm0 2.19L19 9.3V11h-1v9h-2v-5H8v5H6v-9H5V9.3L12 5.19zM10 13h4v-2h-4v2z"/>
      </svg>
      Sarpras
    </div>
  </div>

  <!-- ══ HERO ══ -->
  <div class="hero">
    <div class="hero-pill">
      <!-- ikon QR scan -->
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 3h6v6H3V3zm2 2v2h2V5H5zm8-2h6v6h-6V3zm2 2v2h2V5h-2zM3 13h6v6H3v-6zm2 2v2h2v-2H5zm8 0h2v2h-2v-2zm4-2h2v2h-2v-2zm0 4h2v2h-2v-2zm-4 0h2v2h-2v-2z"/>
      </svg>
      Registrasi Guru &amp; Wali Asrama
    </div>
    <h1 class="hero-title">
      Scan &amp; <span class="red">Daftar</span><br>
      <span class="white">Sekarang</span>
    </h1>
    <p class="hero-desc">
      Arahkan kamera HP ke QR Code di bawah untuk membuat akun guru di sistem Sarpras secara langsung — tanpa bantuan admin.
    </p>
  </div>

  <!-- ══ QR CODE ══ -->
  <div class="qr-section">
    <div class="qr-outer">
      <div class="qr-card">
        <div class="corner-bl"></div>
        <div class="corner-br"></div>
        <div class="qr-scan-label">Scan QR ini</div>
        <div class="qr-inner">
          {!! QrCode::size(228)->color(15, 35, 71)->generate($url) !!}
        </div>
        <div class="qr-url">{{ $url }}</div>
      </div>
    </div>
  </div>

  <!-- ══ STEPS ══ -->
  <div class="steps">
    <div class="steps-label">Cara Penggunaan</div>
    <div class="steps-grid">
      <div class="step">
        <div class="step-icon">
          <!-- ikon kamera/scan -->
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.5 2L8 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2h-4l-1.5-2h-5zM12 17a4 4 0 110-8 4 4 0 010 8zm0-2a2 2 0 100-4 2 2 0 000 4z"/>
          </svg>
        </div>
        <div class="step-num">Langkah 1</div>
        <div class="step-text">Buka kamera HP &amp; arahkan ke QR Code</div>
      </div>
      <div class="step">
        <div class="step-icon">
          <!-- ikon form/clipboard -->
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 2a1 1 0 000 2h6a1 1 0 000-2H9zM4 5a2 2 0 012-2 3 3 0 003 3h6a3 3 0 003-3 2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h8a1 1 0 000-2H7zm0 4a1 1 0 000 2h5a1 1 0 000-2H7z"/>
          </svg>
        </div>
        <div class="step-num">Langkah 2</div>
        <div class="step-text">Isi data diri: nama, NIP &amp; password</div>
      </div>
      <div class="step">
        <div class="step-icon">
          <!-- ikon login/masuk -->
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2a5 5 0 100 10A5 5 0 0012 2zm-7 18a7 7 0 1114 0H5zm12-6h2v2h2v2h-2v2h-2v-2h-2v-2h2v-2z"/>
          </svg>
        </div>
        <div class="step-num">Langkah 3</div>
        <div class="step-text">Langsung login ke sistem Sarpras</div>
      </div>
    </div>
  </div>

  <!-- ══ INFO BANNER ══ -->
  <div class="info-banner">
    <div class="info-icon">
      <!-- ikon info -->
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2a10 10 0 100 20A10 10 0 0012 2zm1 14h-2v-6h2v6zm0-8h-2V6h2v2z"/>
      </svg>
    </div>
    <div class="info-text">
      <strong>Tidak perlu bantuan admin.</strong>
      Guru cukup scan QR ini, isi data diri, dan akun langsung aktif. Berlaku untuk seluruh guru dan wali asrama yang belum terdaftar di sistem.
    </div>
  </div>

  <!-- ══ FOOTER ══ -->
  <div class="footer">
    <div class="footer-left">
      <!-- ikon kalender -->
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M7 2v2H5a2 2 0 00-2 2v13a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2V2h-2v2H9V2H7zm-2 6h14v11H5V8zm2 2v2h2v-2H7zm4 0v2h2v-2h-2zm4 0v2h2v-2h-2z"/>
      </svg>
      {{ now()->isoFormat('MMMM YYYY') }} &middot; SRMP 3 Pekanbaru
    </div>
    <div class="footer-right">sarpras.srmp3.sch.id</div>
  </div>
</div>

<!-- Tombol (hilang saat print) -->
<div class="print-bar no-print">
  <a href="{{ url()->previous() }}" class="btn-back">
    <!-- ikon panah kiri -->
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 11H7.83l4.88-4.88-1.41-1.41L4.59 11 11.3 17.71l1.41-1.41L7.83 13H19v-2z"/></svg>
    Kembali
  </a>
  <button class="btn-print" onclick="window.print()">
    <!-- ikon printer -->
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 8H5a3 3 0 00-3 3v5h4v4h12v-4h4v-5a3 3 0 00-3-3zm-3 11H8v-5h8v5zm3-7a1 1 0 110-2 1 1 0 010 2zM17 3H7v4h10V3z"/></svg>
    Print Poster
  </button>
</div>

</body>
</html>