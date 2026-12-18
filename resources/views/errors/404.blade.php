<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Halaman Tidak Ditemukan | Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, body { font-family: 'Nunito', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --primary: #C0392B;
      --primary-dark: #922B21;
      --accent: #C0392B;
      --bg: #F5F6FA;
      --card-bg: #ffffff;
      --text: #1a1a1a;
      --text-muted: #9CA3AF;
      --border: #EAECF0;
    }
    [data-theme="dark"] {
      --bg: #0F172A;
      --card-bg: #1E293B;
      --text: #E2E8F0;
      --text-muted: #64748B;
      --border: #2D3748;
    }

    body {
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background .3s;
      overflow: hidden;
    }

    /* ── Floating dots background ── */
    .bg-dots {
      position: fixed;
      inset: 0;
      pointer-events: none;
      overflow: hidden;
    }
    .dot {
      position: absolute;
      border-radius: 50%;
      opacity: .06;
      background: var(--primary);
      animation: floatDot linear infinite;
    }
    [data-theme="dark"] .dot { background: #E74C3C; opacity: .12; }
    @keyframes floatDot {
      0%   { transform: translateY(100vh) scale(0); opacity: 0; }
      10%  { opacity: .06; }
      90%  { opacity: .06; }
      100% { transform: translateY(-100px) scale(1); opacity: 0; }
    }

    .error-wrap {
      text-align: center;
      padding: 32px 16px;
      max-width: 500px;
      width: 100%;
      position: relative;
      z-index: 1;
    }

    .error-card {
      background: var(--card-bg);
      border-radius: 24px;
      border: 1px solid var(--border);
      padding: 48px 40px;
      box-shadow: 0 20px 60px rgba(0,0,0,.08);
      animation: fadeIn .4s ease both;
    }
    [data-theme="dark"] .error-card { box-shadow: 0 20px 60px rgba(0,0,0,.3); }

    /* ── Astronaut / compass icon ── */
    .icon-wrap {
      position: relative;
      width: 110px;
      height: 110px;
      margin: 0 auto 28px;
    }
    .icon-bg {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
      display: flex;
      align-items: center;
      justify-content: center;
      animation: wobble 3s ease-in-out infinite;
    }
    [data-theme="dark"] .icon-bg { background: rgba(192,57,43,.2); }
    .icon-bg i { font-size: 50px; color: #C0392B; }
    [data-theme="dark"] .icon-bg i { color: #E74C3C; }

    @keyframes wobble {
      0%, 100% { transform: rotate(-6deg) translateY(0); }
      25%       { transform: rotate(6deg) translateY(-6px); }
      50%       { transform: rotate(-3deg) translateY(-3px); }
      75%       { transform: rotate(4deg) translateY(-8px); }
    }

    /* Orbit ring */
    .orbit {
      position: absolute;
      inset: -12px;
      border-radius: 50%;
      border: 2px dashed #FECACA;
      animation: orbitSpin 8s linear infinite;
    }
    [data-theme="dark"] .orbit { border-color: rgba(231,76,60,.25); }
    .orbit-dot {
      position: absolute;
      top: -4px;
      left: 50%;
      transform: translateX(-50%);
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #C0392B;
    }
    [data-theme="dark"] .orbit-dot { background: #E74C3C; }
    @keyframes orbitSpin { to { transform: rotate(360deg); } }

    /* ── 404 text ── */
    .error-code {
      font-size: 80px;
      font-weight: 800;
      line-height: 1;
      background: linear-gradient(135deg, #922B21, #C0392B);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: slideUp .5s ease .1s both;
      margin-bottom: 12px;
    }
    [data-theme="dark"] .error-code {
      background: linear-gradient(135deg, #E74C3C, #F1948A);
      -webkit-background-clip: text;
      background-clip: text;
    }

    .error-title {
      font-size: 22px;
      font-weight: 800;
      color: var(--text);
      animation: slideUp .5s ease .2s both;
      margin-bottom: 10px;
    }

    .error-desc {
      font-size: 14px;
      color: var(--text-muted);
      line-height: 1.7;
      animation: slideUp .5s ease .3s both;
      margin-bottom: 32px;
    }

    /* ── Tombol ── */
    .btn-group-err {
      display: flex;
      gap: 12px;
      justify-content: center;
      flex-wrap: wrap;
      animation: slideUp .5s ease .4s both;
    }

    .btn-dashboard {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, #922B21, #C0392B);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 12px 24px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: transform .15s, box-shadow .15s, opacity .15s;
      box-shadow: 0 4px 14px rgba(146,43,33,.3);
    }
    .btn-dashboard:hover {
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(146,43,33,.35);
      opacity: .9;
    }

    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: transparent;
      color: var(--text-muted);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      padding: 11px 20px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: border-color .15s, color .15s, transform .15s;
    }
    .btn-back:hover {
      border-color: #C0392B;
      color: #C0392B;
      transform: translateY(-2px);
    }

    @keyframes fadeIn  { from { opacity:0; transform:translateY(20px) } to { opacity:1; transform:translateY(0) } }
    @keyframes slideUp { from { opacity:0; transform:translateY(14px) } to { opacity:1; transform:translateY(0) } }

    @media (max-width: 480px) {
      .error-card { padding: 32px 20px; margin: 16px; }
      .error-code { font-size: 60px; }
      .error-title { font-size: 18px; }
      .icon-wrap { width: 90px; height: 90px; }
      .icon-bg { width: 90px; height: 90px; }
      .icon-bg i { font-size: 40px; }
      .btn-group-err { flex-direction: column; align-items: center; }
    }
  </style>
</head>
<body>

{{-- Floating dots --}}
<div class="bg-dots" id="bgDots"></div>

<div class="error-wrap">
  <div class="error-card">

    {{-- Ikon kompas melayang --}}
    <div class="icon-wrap">
      <div class="icon-bg">
        <i class="bi bi-compass"></i>
      </div>
      <div class="orbit">
        <div class="orbit-dot"></div>
      </div>
    </div>

    <div class="error-code">404</div>
    <div class="error-title">Halaman Tidak Ditemukan</div>
    <div class="error-desc">
      Sepertinya halaman yang kamu cari sudah dipindahkan,<br>
      dihapus, atau memang tidak pernah ada di sini.
    </div>

    <div class="btn-group-err">
      <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-dashboard">
        <i class="bi bi-grid-1x2-fill"></i>
        {{ auth()->check() ? 'Ke Dashboard' : 'Login' }}
      </a>
      <a href="javascript:history.back()" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>

  </div>
</div>

<script>
  // Sinkronisasi tema
  if (localStorage.getItem('sarpras-theme') === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
  }

  // Generate floating dots
  const container = document.getElementById('bgDots');
  for (let i = 0; i < 12; i++) {
    const dot = document.createElement('div');
    dot.className = 'dot';
    const size = Math.random() * 60 + 20;
    dot.style.cssText = `
      width:${size}px; height:${size}px;
      left:${Math.random()*100}%;
      animation-duration:${Math.random()*8+6}s;
      animation-delay:${Math.random()*6}s;
    `;
    container.appendChild(dot);
  }
</script>
</body>
</html>