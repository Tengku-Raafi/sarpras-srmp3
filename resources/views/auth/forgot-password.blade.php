@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
<div class="auth-bg">

  {{-- Header --}}
  <div class="text-center text-white pt-5 pb-4 px-3" style="z-index:2">
    <img src="{{ asset('img/Logo SRMP 3.png') }}"
         alt="Logo" class="auth-logo mb-3"
         >
    <h1 class="fw-bold lh-sm mb-1" style="font-size:20px">
      Sistem Informasi<br>Sarana dan Prasarana
    </h1>
    <p class="mb-0" style="font-size:12.5px;opacity:.7;letter-spacing:.6px">SRMP 3 Pekanbaru</p>
  </div>

  {{-- Card --}}
  <div class="auth-card card px-4 pt-4 pb-4" style="z-index:2">

    <a href="{{ route('login') }}" class="link-red mb-3 d-inline-flex align-items-center gap-1"
       style="font-size:13px">
      <i class="bi bi-arrow-left"></i> Kembali ke Login
    </a>

    @if(session('reset_sent'))
      <div class="text-center mb-2">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:60px;height:60px;background:#DCFCE7">
          <i class="bi bi-check2-circle" style="font-size:28px;color:#16A34A"></i>
        </div>
        <h2 class="fw-bold mb-1" style="font-size:18px;color:#1a1a1a">Permintaan Terkirim</h2>
        <p class="mb-0" style="font-size:13px;color:#888">
          Permintaan reset password Anda sudah dikirim ke petugas sarpras.
          Mohon tunggu respon dari petugas, biasanya melalui WhatsApp, untuk menerima password sementara Anda.
          Setelah masuk, segera ganti password lewat menu Profil.
        </p>
      </div>
    @else
      <div class="text-center mb-3">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:60px;height:60px;background:#FEE2E2">
          <i class="bi bi-lock" style="font-size:26px;color:#C0392B"></i>
        </div>
        <h2 class="fw-bold mb-1" style="font-size:18px;color:#1a1a1a">Lupa Password?</h2>
        <p class="mb-0" style="font-size:13px;color:#888">
          Masukkan email atau NIP akun Anda. Permintaan akan dikirim ke petugas sarpras, lalu Anda diberi password sementara.
        </p>
      </div>

      <form method="POST" action="{{ route('password.request.store') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:13.5px">Email atau NIP</label>
          <input type="text" name="akun" value="{{ old('akun') }}" required autofocus autocomplete="username"
                 class="form-control @error('akun') is-invalid @enderror" placeholder="nama@srmp3.sch.id atau NIP">
          @error('akun')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn w-100 fw-bold text-white" style="background:#C0392B;border-radius:10px;padding:10px">
          Kirim Permintaan
        </button>
      </form>
    @endif

  </div>

  <p class="text-center mt-4 pb-5" style="font-size:11px;color:rgba(255,255,255,.4);z-index:2">
    © {{ date('Y') }} SRMP 3 Pekanbaru. All Rights Reserved.
  </p>

</div>

@endsection
