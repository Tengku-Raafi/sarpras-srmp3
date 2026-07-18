<!DOCTYPE html>
<html lang="id" id="htmlRoot">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 — Akses Ditolak | Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, body { font-family: 'Nunito', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --primary: #C0392B;
      --primary-dark: #922B21;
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
    }

    .error-wrap {
      text-align: center;
      padding: 48px 32px;
      max-width: 480px;
      width: 100%;
    }


    /* ── Floating dots ── */
    .bg-dots { position:fixed; inset:0; pointer-events:none; overflow:hidden; }
    .dot {
      position:absolute; border-radius:50%;
      background:var(--primary); opacity:0;
      animation:floatDot linear infinite;
    }
    [data-theme="dark"] .dot { opacity:.1; }
    @keyframes floatDot {
      0%   { transform:translateY(100vh) scale(0); opacity:0; }
      10%  { opacity:.06; }
      90%  { opacity:.06; }
      100% { transform:translateY(-100px) scale(1); opacity:0; }
    }

    /* ── Animated lock icon ── */
    .lock-wrap {
      position: relative;
      width: 120px;
      height: 120px;
      margin: 0 auto 32px;
    }
    .lock-circle {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: #FDECEA;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: pulse 2.4s ease-in-out infinite;
    }
    [data-theme="dark"] .lock-circle { background: rgba(192,57,43,.18); }
    .lock-circle i { font-size: 52px; color: var(--primary); }

    @keyframes pulse {
      0%, 100% { transform: scale(1);   box-shadow: 0 0 0 0 rgba(192,57,43,.25); }
      50%       { transform: scale(1.06); box-shadow: 0 0 0 18px rgba(192,57,43,0); }
    }

    /* ── Ring animasi di sekitar ikon ── */
    .lock-ring {
      position: absolute;
      inset: -8px;
      border-radius: 50%;
      border: 2.5px solid transparent;
      border-top-color: var(--primary);
      animation: spin 2s linear infinite;
      opacity: .4;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Kode 403 ── */
    .error-code {
      font-size: 80px;
      font-weight: 800;
      line-height: 1;
      background: linear-gradient(135deg, #C0392B, #E74C3C);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: slideUp .5s ease .1s both;
      margin-bottom: 12px;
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

    .btn-dashboard {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 12px 28px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      font-family: 'Nunito', sans-serif;
      transition: background .15s, transform .15s, box-shadow .15s;
      animation: slideUp .5s ease .4s both;
      box-shadow: 0 4px 14px rgba(192,57,43,.3);
    }
    .btn-dashboard:hover {
      background: var(--primary-dark);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(192,57,43,.35);
    }
    .btn-dashboard:active { transform: translateY(0); }

    /* ── Card wrapper ── */
    .error-card {
      background: var(--card-bg);
      border-radius: 24px;
      border: 1px solid var(--border);
      padding: 48px 40px;
      box-shadow: 0 20px 60px rgba(0,0,0,.08);
      animation: fadeIn .4s ease both;
    }
    [data-theme="dark"] .error-card { box-shadow: 0 20px 60px rgba(0,0,0,.3); }

    @keyframes fadeIn   { from { opacity:0; transform:translateY(20px) } to { opacity:1; transform:translateY(0) } }
    @keyframes slideUp  { from { opacity:0; transform:translateY(14px) } to { opacity:1; transform:translateY(0) } }

    /* ── Info role ── */
    .role-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #FDECEA;
      color: var(--primary);
      border-radius: 20px;
      padding: 5px 14px;
      font-size: 12.5px;
      font-weight: 700;
      margin-bottom: 20px;
      animation: slideUp .5s ease .15s both;
    }
    [data-theme="dark"] .role-badge { background: rgba(192,57,43,.15); }

    @media (max-width: 480px) {
      .error-card { padding: 32px 20px; margin: 16px; }
      .error-code { font-size: 60px; }
      .error-title { font-size: 18px; }
      .lock-wrap { width: 96px; height: 96px; }
      .lock-circle { width: 96px; height: 96px; }
      .lock-circle i { font-size: 40px; }
    }
  </style>
</head>
<body>

<div class="bg-dots" id="bgDots"></div>
<div class="error-wrap">
  <div class="error-card">

    {{-- Ikon kunci animasi --}}
    <div class="lock-wrap">
      <div class="lock-circle">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
      <div class="lock-ring"></div>
    </div>

    {{-- Kode error --}}
    <div class="error-code">403</div>

    {{-- Badge role kalau sudah login --}}
    @auth
      @php
        $roleLabel = match(auth()->user()->role) {
          'petugas_sarpras' => 'Petugas Sarpras',
          'wakil_kepala'    => 'Wakil Kepala',
          'administrator'   => 'Administrator',
          'guru'            => 'Guru',
          'wali'            => 'Wali Asrama',
          'staff'           => 'Staff',
          default           => auth()->user()->role,
        };
      @endphp
      <div class="role-badge">
        <i class="bi bi-person-fill"></i> {{ $roleLabel }}
      </div>
    @endauth

    <div class="error-title">Akses Tidak Diizinkan</div>
    <div class="error-desc">
      Halaman yang kamu coba akses membutuhkan hak akses yang lebih tinggi.<br>
      Silakan kembali ke dashboard atau hubungi administrator sistem.
    </div>

    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-dashboard">
      <i class="bi bi-grid-1x2-fill"></i>
      {{ auth()->check() ? 'Kembali ke Dashboard' : 'Login' }}
    </a>

  </div>
</div>

<script>
  // Sinkronisasi tema dengan pilihan user yang tersimpan
  const saved = localStorage.getItem('sarpras-theme');
  if (saved === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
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