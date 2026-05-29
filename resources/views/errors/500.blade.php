<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>500 — Server Error | Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, body { font-family: 'Nunito', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
    :root { --primary:#C0392B; --bg:#F5F6FA; --card-bg:#ffffff; --text:#1a1a1a; --text-muted:#9CA3AF; --border:#EAECF0; }
    [data-theme="dark"] { --bg:#0F172A; --card-bg:#1E293B; --text:#E2E8F0; --text-muted:#64748B; --border:#2D3748; }

    body { background:var(--bg); min-height:100vh; display:flex; align-items:center; justify-content:center; transition:background .3s; overflow:hidden; }

    /* ── Glitch lines background ── */
    .bg-glitch { position:fixed; inset:0; pointer-events:none; overflow:hidden; }
    .glitch-line {
      position:absolute; height:1px; background:var(--primary);
      opacity:0; animation:glitchLine linear infinite;
    }
    @keyframes glitchLine {
      0%,90%,100% { opacity:0; transform:scaleX(0); }
      92%          { opacity:.12; transform:scaleX(1); }
      94%          { opacity:.08; transform:scaleX(.6); }
      96%          { opacity:.15; transform:scaleX(1); }
    }

    .error-wrap { text-align:center; padding:32px 16px; max-width:500px; width:100%; position:relative; z-index:1; }

    .error-card {
      background:var(--card-bg); border-radius:24px; border:1px solid var(--border);
      padding:48px 40px; box-shadow:0 20px 60px rgba(0,0,0,.08);
      animation:fadeIn .4s ease both;
    }
    [data-theme="dark"] .error-card { box-shadow:0 20px 60px rgba(0,0,0,.3); }


    /* ── Floating dots ── */
    .bg-dots { position:fixed; inset:0; pointer-events:none; overflow:hidden; }
    .dot {
      position:absolute; border-radius:50%;
      background:var(--primary); opacity:0;
      animation:floatDot linear infinite;
    }
    [data-theme="dark"] .dot { opacity:.12; }
    @keyframes floatDot {
      0%   { transform:translateY(100vh) scale(0); opacity:0; }
      10%  { opacity:.07; }
      90%  { opacity:.07; }
      100% { transform:translateY(-100px) scale(1); opacity:0; }
    }

    /* ── Gear icon animasi ── */
    .icon-wrap { position:relative; width:110px; height:110px; margin:0 auto 28px; }
    .icon-bg {
      width:110px; height:110px; border-radius:50%;
      background:linear-gradient(135deg,#FEF2F2,#FEE2E2);
      display:flex; align-items:center; justify-content:center;
    }
    [data-theme="dark"] .icon-bg { background:rgba(192,57,43,.15); }
    .icon-bg .gear-main { font-size:48px; color:var(--primary); animation:gearSpin 3s linear infinite; display:block; }
    .icon-bg .gear-small {
      position:absolute; font-size:24px; color:#E74C3C; opacity:.7;
      bottom:8px; right:4px;
      animation:gearSpinReverse 2s linear infinite;
    }
    @keyframes gearSpin        { to { transform:rotate(360deg); } }
    @keyframes gearSpinReverse { to { transform:rotate(-360deg); } }

    /* Shake ring */
    .shake-ring {
      position:absolute; inset:-8px; border-radius:50%;
      border:2px solid #FECACA; animation:shakeRing 1.5s ease-in-out infinite;
    }
    [data-theme="dark"] .shake-ring { border-color:rgba(192,57,43,.3); }
    @keyframes shakeRing {
      0%,100% { transform:scale(1); opacity:.6; }
      50%      { transform:scale(1.08); opacity:1; }
    }

    .error-code {
      font-size:80px; font-weight:800; line-height:1;
      background:linear-gradient(135deg,#C0392B,#E74C3C);
      -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
      animation:slideUp .5s ease .1s both; margin-bottom:12px;
    }
    .error-title { font-size:22px; font-weight:800; color:var(--text); animation:slideUp .5s ease .2s both; margin-bottom:10px; }
    .error-desc  { font-size:14px; color:var(--text-muted); line-height:1.7; animation:slideUp .5s ease .3s both; margin-bottom:28px; }

    /* Error code snippet */
    .error-snippet {
      background:#FFF5F5; border:1px solid #FECACA; border-radius:10px;
      padding:10px 16px; font-size:12px; color:#991B1B;
      font-family:monospace; margin-bottom:28px; text-align:left;
      animation:slideUp .5s ease .35s both;
    }
    [data-theme="dark"] .error-snippet { background:rgba(192,57,43,.1); border-color:rgba(192,57,43,.2); color:#FCA5A5; }

    .btn-group-err { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; animation:slideUp .5s ease .4s both; }

    .btn-retry {
      display:inline-flex; align-items:center; gap:8px;
      background:linear-gradient(135deg,#C0392B,#E74C3C); color:white;
      border:none; border-radius:12px; padding:12px 24px;
      font-size:14px; font-weight:700; text-decoration:none; cursor:pointer;
      font-family:'Nunito',sans-serif; transition:transform .15s,box-shadow .15s,opacity .15s;
      box-shadow:0 4px 14px rgba(192,57,43,.3);
    }
    .btn-retry:hover { color:white; transform:translateY(-2px); box-shadow:0 8px 20px rgba(192,57,43,.35); opacity:.9; }

    .btn-dashboard {
      display:inline-flex; align-items:center; gap:8px;
      background:transparent; color:var(--text-muted);
      border:1.5px solid var(--border); border-radius:12px; padding:11px 20px;
      font-size:14px; font-weight:700; text-decoration:none; cursor:pointer;
      font-family:'Nunito',sans-serif; transition:border-color .15s,color .15s,transform .15s;
    }
    .btn-dashboard:hover { border-color:#C0392B; color:#C0392B; transform:translateY(-2px); }

    @keyframes fadeIn  { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
    @keyframes slideUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }

    @media (max-width:480px) {
      .error-card { padding:32px 20px; margin:16px; }
      .error-code { font-size:60px; }
      .error-title { font-size:18px; }
      .icon-wrap, .icon-bg { width:90px; height:90px; }
      .icon-bg .gear-main { font-size:38px; }
      .btn-group-err { flex-direction:column; align-items:center; }
    }
  </style>
</head>
<body>

<div class="bg-glitch" id="bgGlitch"></div>
<div class="bg-dots" id="bgDots"></div>

<div class="error-wrap">
  <div class="error-card">

    <div class="icon-wrap">
      <div class="icon-bg">
        <i class="bi bi-gear-fill gear-main"></i>
        <i class="bi bi-gear gear-small"></i>
      </div>
      <div class="shake-ring"></div>
    </div>

    <div class="error-code">500</div>
    <div class="error-title">Terjadi Kesalahan Server</div>
    <div class="error-desc">
      Server mengalami masalah dan tidak bisa memproses<br>
      permintaanmu saat ini. Tim teknis sedang menangani ini.
    </div>

    <div class="error-snippet">
      ⚠ Internal Server Error — Coba lagi dalam beberapa saat
    </div>

    <div class="btn-group-err">
      <a href="javascript:location.reload()" class="btn-retry">
        <i class="bi bi-arrow-clockwise"></i> Coba Lagi
      </a>
      <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-dashboard">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
    </div>

  </div>
</div>

<script>
  if (localStorage.getItem('sarpras-theme') === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
  }

  // Generate glitch lines
  const container = document.getElementById('bgGlitch');
  for (let i = 0; i < 8; i++) {
    const line = document.createElement('div');
    line.className = 'glitch-line';
    line.style.cssText = `
      top:${Math.random()*100}%;
      left:0; right:0;
      animation-duration:${Math.random()*3+2}s;
      animation-delay:${Math.random()*4}s;
    `;
    container.appendChild(line);
  }

  // Generate floating dots
  const dotsContainer = document.getElementById('bgDots');
  for (let i = 0; i < 10; i++) {
    const dot = document.createElement('div');
    dot.className = 'dot';
    const size = Math.random() * 55 + 15;
    dot.style.cssText = `width:${size}px;height:${size}px;left:${Math.random()*100}%;animation-duration:${Math.random()*8+6}s;animation-delay:${Math.random()*6}s;`;
    dotsContainer.appendChild(dot);
  }
</script>
</body>
</html>