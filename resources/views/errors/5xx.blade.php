<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $exception->getStatusCode() }} — Terjadi Kesalahan Server | Sarpras SRMP 3</title>
<style>
  *{margin:0;padding:0;box-sizing:border-box}
  body{font-family:Nunito,system-ui,sans-serif;background:#F5F6FA;color:#1a1a1a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px}
  main{background:#fff;border:1px solid #EAECF0;border-radius:24px;padding:40px 24px;max-width:460px;width:100%;text-align:center}
  b{display:block;font-size:64px;color:rgb(var(--rgb));line-height:1}
  h1{font-size:20px;margin:14px 0 10px}
  p{font-size:14px;color:#6B7280;line-height:1.7;margin-bottom:26px}
  a{display:inline-block;margin:4px;padding:11px 22px;border-radius:12px;font-size:14px;font-weight:700;text-decoration:none;border:1.5px solid rgb(var(--rgb));color:rgb(var(--rgb))}
  a.utama{background:rgb(var(--rgb));color:#fff}
  @media (prefers-color-scheme:dark){body{background:#0F172A;color:#E2E8F0}main{background:#1E293B;border-color:#2D3748}p{color:#94A3B8}}
  body{overflow-x:hidden}
  main{position:relative;box-shadow:0 20px 60px rgba(0,0,0,.08);animation:muncul .5s ease both}
  .ikon{width:104px;height:104px;margin:0 auto 22px;border-radius:50%;background:rgba(var(--rgb),.1);display:flex;align-items:center;justify-content:center;position:relative}
  .ikon::before,.ikon::after{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid rgba(var(--rgb),.35);animation:riak 2.4s ease-out infinite}
  .ikon::after{animation-delay:1.2s}
  svg{width:48px;height:48px;fill:none;stroke:rgb(var(--rgb));stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
  .goyang{animation:goyang 2.4s ease-in-out infinite}
  .putar{animation:putar 3s ease-in-out infinite}
  .denyut{animation:denyut 1.6s ease-in-out infinite}
  .balik{animation:balik 2.4s ease-in-out infinite}
  .naik{animation:naik 1.8s ease-in-out infinite}
  .jarum{transform-origin:12px 12px;animation:jarum 2s linear infinite}
  b,h1,p,nav{animation:geser .5s ease .1s both}
  h1{animation-delay:.18s}p{animation-delay:.26s}nav{animation-delay:.34s}
  a{transition:transform .15s}a:hover{transform:translateY(-2px)}
  @keyframes muncul{from{opacity:0;transform:translateY(20px)}}
  @keyframes geser{from{opacity:0;transform:translateY(12px)}}
  @keyframes riak{from{opacity:1}to{opacity:0;transform:scale(1.45)}}
  @keyframes goyang{0%,60%,100%{transform:rotate(0)}70%,90%{transform:rotate(-12deg)}80%{transform:rotate(12deg)}}
  @keyframes putar{0%,40%{transform:rotate(0)}80%,100%{transform:rotate(360deg)}}
  @keyframes denyut{50%{transform:scale(1.14)}}
  @keyframes balik{0%,55%{transform:rotate(0)}85%,100%{transform:rotate(180deg)}}
  @keyframes naik{50%{transform:translateY(-7px)}}
  @keyframes jarum{to{transform:rotate(360deg)}}
  .bulat{position:fixed;inset:0;overflow:hidden;pointer-events:none}
  .bulat i{position:absolute;bottom:-90px;border-radius:50%;background:rgb(var(--rgb));opacity:0;animation:apung linear infinite}
  .geleng{animation:geleng 2.2s ease-in-out infinite}
  .colok{animation:colok 1.8s ease-in-out infinite}
  .kunci{transform-origin:30% 70%;animation:kunci 1.6s ease-in-out infinite}
  .detak{animation:detak 2s ease-in-out infinite}
  .getar{animation:getar 2s linear infinite}
  @keyframes apung{10%{opacity:.09}85%{opacity:.09}100%{transform:translateY(-115vh);opacity:0}}
  @keyframes geleng{0%,60%,100%{transform:translateX(0)}68%,84%{transform:translateX(-8px)}76%,92%{transform:translateX(8px)}}
  @keyframes colok{0%,100%{transform:translateY(-7px);opacity:.45}50%{transform:translateY(4px);opacity:1}}
  @keyframes kunci{0%,100%{transform:rotate(-22deg)}50%{transform:rotate(18deg)}}
  @keyframes detak{0%,100%{transform:scale(1)}15%,45%{transform:scale(1.15)}30%{transform:scale(1)}}
  @keyframes getar{0%,70%,100%{transform:none}74%,82%,90%{transform:translate(-3px,1px) rotate(-4deg)}78%,86%,94%{transform:translate(3px,-1px) rotate(4deg)}}
  @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
</style>
</head>
<body style="--rgb:192,57,43">
<div class="bulat" aria-hidden="true"><i style="left:4%;width:60px;height:60px;animation-duration:13s;animation-delay:-2s"></i><i style="left:16%;width:24px;height:24px;animation-duration:9s;animation-delay:-6s"></i><i style="left:28%;width:42px;height:42px;animation-duration:15s;animation-delay:-11s"></i><i style="left:44%;width:18px;height:18px;animation-duration:10s;animation-delay:-1s"></i><i style="left:58%;width:70px;height:70px;animation-duration:17s;animation-delay:-8s"></i><i style="left:70%;width:30px;height:30px;animation-duration:11s;animation-delay:-4s"></i><i style="left:82%;width:52px;height:52px;animation-duration:14s;animation-delay:-12s"></i><i style="left:92%;width:22px;height:22px;animation-duration:8s;animation-delay:-3s"></i></div>
<main>
  <div class="ikon" aria-hidden="true"><svg class="getar" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01"/></svg></div>
  <b>{{ $exception->getStatusCode() }}</b>
  <h1>Terjadi Kesalahan Server</h1>
  <p>Server mengalami masalah. Coba lagi beberapa saat lagi.</p>
  <nav>
  <a class="utama" href="javascript:history.back()">Kembali</a>
  <a href="{{ url('/') }}">Halaman Utama</a>
  </nav>
</main>
</body>
</html>
