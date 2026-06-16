@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
<div class="auth-bg">

  {{-- Header --}}
  <div class="text-center text-white pt-5 pb-4 px-3" style="z-index:2">
    <img src="{{ asset('img/Logo SRMP 3.png') }}"
         alt="Logo" class="auth-logo mb-3"
         style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.3)">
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