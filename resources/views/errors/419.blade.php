<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>419 — Sesi Kedaluwarsa | Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, body { font-family:'Nunito',sans-serif; margin:0; padding:0; box-sizing:border-box; }
    :root { --primary:#C0392B; --accent:#D97706; --bg:#F5F6FA; --card-bg:#ffffff; --text:#1a1a1a; --text-muted:#9CA3AF; --border:#EAECF0; }
    [data-theme="dark"] { --bg:#0F172A; --card-bg:#1E293B; --text:#E2E8F0; --text-muted:#64748B; --border:#2D3748; }

    body { background:var(--bg); min-height:100vh; display:flex; align-items:center; justify-content:center; transition:background .3s; overflow:hidden; }

    /* ── Sand/hourglass particles ── */
    .bg-sand { position:fixed; inset:0; pointer-events:none; overflow:hidden; }
    .sand-dot {
      position:absolute; border-radius:50%;
      background:var(--accent); opacity:0;
      animation:sandFall linear infinite;
    }
    [data-theme="dark"] .sand-dot { background:#FBBF24; }
    @keyframes sandFall {
      0%   { transform:translateY(-20px); opacity:0; }
      10%  { opacity:.15; }
      90%  { opacity:.1; }
      100% { transform:translateY(100vh); opacity:0; }
    }

    .error-wrap { text-align:center; padding:32px 16px; max-width:480px; width:100%; position:relative; z-index:1; }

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
      background:var(--accent); opacity:0;
      animation:floatDot linear infinite;
    }
    [data-theme="dark"] .dot { background:#FBBF24; }
    @keyframes floatDot {
      0%   { transform:translateY(100vh) scale(0); opacity:0; }
      10%  { opacity:.07; }
      90%  { opacity:.07; }
      100% { transform:translateY(-100px) scale(1); opacity:0; }
    }

    /* ── Hourglass icon ── */
    .icon-wrap { position:relative; width:110px; height:110px; margin:0 auto 28px; }
    .icon-bg {
      width:110px; height:110px; border-radius:50%;
      background:linear-gradient(135deg,#FFFBEB,#FEF3C7);
      display:flex; align-items:center; justify-content:center;
    }
    [data-theme="dark"] .icon-bg { background:rgba(217,119,6,.15); }
    .icon-bg i { font-size:50px; color:#D97706; animation:hourglassFlip 2.5s ease-in-out infinite; }
    [data-theme="dark"] .icon-bg i { color:#FBBF24; }
    @keyframes hourglassFlip {
      0%,45%  { transform:rotate(0deg); }
      50%,95% { transform:rotate(180deg); }
      100%    { transform:rotate(360deg); }
    }

    /* Timer ring */
    .timer-ring {
      position:absolute; inset:-8px; border-radius:50%;
      border:2.5px solid transparent;
      border-top-color:#D97706; border-right-color:#D97706;
      animation:timerSpin 2.5s ease-in-out infinite;
      opacity:.5;
    }
    [data-theme="dark"] .timer-ring { border-top-color:#FBBF24; border-right-color:#FBBF24; }
    @keyframes timerSpin { to { transform:rotate(360deg); } }

    .error-code {
      font-size:80px; font-weight:800; line-height:1;
      background:linear-gradient(135deg,#D97706,#F59E0B);
      -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
      animation:slideUp .5s ease .1s both; margin-bottom:12px;
    }
    .error-title { font-size:22px; font-weight:800; color:var(--text); animation:slideUp .5s ease .2s both; margin-bottom:10px; }
    .error-desc  { font-size:14px; color:var(--text-muted); line-height:1.7; animation:slideUp .5s ease .3s both; margin-bottom:28px; }

    /* Info box */
    .info-box {
      background:#FFFBEB; border:1px solid #FDE68A; border-radius:10px;
      padding:12px 16px; font-size:13px; color:#92400E;
      margin-bottom:28px; text-align:left;
      display:flex; align-items:flex-start; gap:10px;
      animation:slideUp .5s ease .35s both;
    }
    [data-theme="dark"] .info-box { background:rgba(217,119,6,.1); border-color:rgba(217,119,6,.25); color:#FCD34D; }
    .info-box i { font-size:16px; flex-shrink:0; margin-top:1px; }

    .btn-group-err { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; animation:slideUp .5s ease .4s both; }

    .btn-refresh {
      display:inline-flex; align-items:center; gap:8px;
      background:linear-gradient(135deg,#D97706,#F59E0B); color:white;
      border:none; border-radius:12px; padding:12px 24px;
      font-size:14px; font-weight:700; text-decoration:none; cursor:pointer;
      font-family:'Nunito',sans-serif; transition:transform .15s,box-shadow .15s,opacity .15s;
      box-shadow:0 4px 14px rgba(217,119,6,.3);
    }
    .btn-refresh:hover { color:white; transform:translateY(-2px); box-shadow:0 8px 20px rgba(217,119,6,.35); opacity:.9; }

    .btn-login {
      display:inline-flex; align-items:center; gap:8px;
      background:transparent; color:var(--text-muted);
      border:1.5px solid var(--border); border-radius:12px; padding:11px 20px;
      font-size:14px; font-weight:700; text-decoration:none; cursor:pointer;
      font-family:'Nunito',sans-serif; transition:border-color .15s,color .15s,transform .15s;
    }
    .btn-login:hover { border-color:#D97706; color:#D97706; transform:translateY(-2px); }

    @keyframes fadeIn  { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
    @keyframes slideUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }

    @media (max-width:480px) {
      .error-card { padding:32px 20px; margin:16px; }
      .error-code { font-size:60px; }
      .error-title { font-size:18px; }
      .icon-wrap, .icon-bg { width:90px; height:90px; }
      .icon-bg i { font-size:40px; }
      .btn-group-err { flex-direction:column; align-items:center; }
    }
  </style>
</head>
<body>

<div class="bg-sand" id="bgSand"></div>
<div class="bg-dots" id="bgDots"></div>

<div class="error-wrap">
  <div class="error-card">

    <div class="icon-wrap">
      <div class="icon-bg">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div class="timer-ring"></div>
    </div>

    <div class="error-code">419</div>
    <div class="error-title">Sesi Kedaluwarsa</div>
    <div class="error-desc">
      Halaman ini sudah terlalu lama tidak aktif,<br>
      sehingga sesi keamananmu telah berakhir.
    </div>

    <div class="info-box">
      <i class="bi bi-info-circle-fill"></i>
      <span>Data yang kamu isi mungkin belum tersimpan. Kembali ke halaman sebelumnya dan coba kirim ulang formulirnya.</span>
    </div>

    <div class="btn-group-err">
      <a href="javascript:history.back()" class="btn-refresh">
        <i class="bi bi-arrow-counterclockwise"></i> Kembali & Coba Lagi
      </a>
      <a href="{{ route('login') }}" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Login Ulang
      </a>
    </div>

  </div>
</div>

<script>
  if (localStorage.getItem('sarpras-theme') === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
  }

  // Generate sand particles
  const container = document.getElementById('bgSand');
  for (let i = 0; i < 15; i++) {
    const dot = document.createElement('div');
    dot.className = 'sand-dot';
    const size = Math.random() * 5 + 2;
    dot.style.cssText = `
      width:${size}px; height:${size}px;
      left:${Math.random()*100}%;
      animation-duration:${Math.random()*4+3}s;
      animation-delay:${Math.random()*5}s;
    `;
    container.appendChild(dot);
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