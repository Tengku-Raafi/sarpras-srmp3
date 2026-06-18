@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
<div class="auth-bg">

  {{-- Header --}}
  <div class="text-center text-white pt-5 pb-4 px-3" style="z-index:2">
    <img
      src="data:image/png;base64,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"
      onerror="this.src='{{ asset('img/logo.png') }}'"
      alt="Logo Sekolah Rakyat"
      class="auth-logo mb-3"
    >
    <h1 class="fw-bold lh-sm mb-1" style="font-size:20px">
      Sistem Informasi<br>Sarana dan Prasarana
    </h1>
    <p class="mb-0" style="font-size:12.5px;opacity:.7;letter-spacing:.6px">SRMP 3 Pekanbaru</p>
  </div>

  {{-- Card --}}
  <div class="auth-card card px-4 pt-4 pb-4 mx-3" style="z-index:2">

    <a href="{{ route('login') }}" class="link-red mb-3 d-inline-flex align-items-center gap-1"
       style="font-size:13px">
      <i class="bi bi-arrow-left"></i> Kembali ke Login
    </a>

    <div class="text-center mb-4">
      <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
           style="width:60px;height:60px;background:#FEE2E2">
        <i class="bi bi-lock" style="font-size:26px;color:#C0392B"></i>
      </div>
      <h2 class="fw-bold mb-1" style="font-size:18px;color:#1a1a1a">Reset Password</h2>
      <p class="mb-0" style="font-size:13px;color:#888">Masukkan email dan password baru kamu</p>
    </div>

    @if(session('success'))
      <div class="rounded-3 p-3 mb-3 d-flex gap-2 align-items-start"
           style="background:#F0FDF4;border:1.5px solid #BBF7D0">
        <i class="bi bi-check-circle-fill mt-1" style="color:#16A34A;flex-shrink:0"></i>
        <span style="font-size:13px;color:#166534">{{ session('success') }}</span>
      </div>
    @endif

    @if(session('error'))
      <div class="rounded-3 p-3 mb-3 d-flex gap-2 align-items-start"
           style="background:#FEF2F2;border:1.5px solid #FECACA">
        <i class="bi bi-exclamation-circle-fill mt-1" style="color:#DC2626;flex-shrink:0"></i>
        <span style="font-size:13px;color:#991B1B">{{ session('error') }}</span>
      </div>
    @endif

    {{-- Step 1: Cek Email --}}
    <div id="stepEmail" {{ session('email_verified') ? 'style=display:none' : '' }}>
      <form method="POST" action="{{ route('password.check-email') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:13px">Email Akun</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 placeholder="email@contoh.com"
                 value="{{ old('email') }}" required autofocus
                 style="border-radius:10px;padding:10px 14px;font-size:14px">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:13px">NIP</label>
          <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                 placeholder="NIP terdaftar"
                 value="{{ old('nip') }}" required
                 style="border-radius:10px;padding:10px 14px;font-size:14px">
          @error('nip')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          <small class="text-muted" style="font-size:11.5px">Untuk verifikasi identitas. Hubungi petugas sarpras jika lupa NIP.</small>
        </div>
        <button type="submit" class="btn w-100 fw-bold py-2"
                style="background:#C0392B;color:white;border-radius:10px;font-size:14px">
          Verifikasi Identitas
        </button>
      </form>
    </div>

    {{-- Step 2: Set Password Baru --}}
    @if(session('email_verified'))
    <div id="stepReset">
      <div class="rounded-3 p-3 mb-3 d-flex gap-2 align-items-center"
           style="background:#EFF6FF;border:1.5px solid #BFDBFE">
        <i class="bi bi-person-check-fill" style="color:#2563EB;flex-shrink:0"></i>
        <span style="font-size:13px;color:#1E40AF">
          Email <strong>{{ session('verified_email') }}</strong> ditemukan. Silakan set password baru.
        </span>
      </div>

      <form method="POST" action="{{ route('password.reset-direct') }}">
        @csrf
        <input type="hidden" name="email" value="{{ session('verified_email') }}">
        <input type="hidden" name="nip" value="{{ session('verified_nip') }}">
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:13px">Password Baru</label>
          <div class="position-relative">
            <input type="password" name="password" id="newPassword"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 6 karakter" required
                   style="border-radius:10px;padding:10px 14px;font-size:14px;padding-right:44px">
            <button type="button" onclick="togglePass('newPassword','eyeNew')"
                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#9CA3AF;font-size:16px">
              <i class="bi bi-eye" id="eyeNew"></i>
            </button>
          </div>
          @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold" style="font-size:13px">Konfirmasi Password</label>
          <div class="position-relative">
            <input type="password" name="password_confirmation" id="confirmPassword"
                   class="form-control" placeholder="Ulangi password baru" required
                   style="border-radius:10px;padding:10px 14px;font-size:14px;padding-right:44px">
            <button type="button" onclick="togglePass('confirmPassword','eyeConfirm')"
                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#9CA3AF;font-size:16px">
              <i class="bi bi-eye" id="eyeConfirm"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn w-100 fw-bold py-2"
                style="background:#C0392B;color:white;border-radius:10px;font-size:14px">
          <i class="bi bi-check-lg me-1"></i> Simpan Password Baru
        </button>
      </form>
    </div>
    @endif

  </div>

  <p class="text-center mt-4 pb-5" style="font-size:11px;color:rgba(255,255,255,.4);z-index:2">
    © {{ date('Y') }} SRMP 3 Pekanbaru. All Rights Reserved.
  </p>

</div>

<script>
function togglePass(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon  = document.getElementById(iconId);
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
}
</script>
@endsection