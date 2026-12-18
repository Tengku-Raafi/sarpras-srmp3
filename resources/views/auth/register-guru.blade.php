<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <title>Registrasi Guru — Sarpras SRMP 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, body { font-family: 'Nunito', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
    :root { --primary: #C0392B; --primary-dark: #922B21; --border: #E5E7EB; --text-muted: #9CA3AF; --bg: #F5F6FA; }
    body { background: var(--bg); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 16px; }
    .card { background: white; border-radius: 20px; box-shadow: 0 8px 32px rgba(0,0,0,.10); width: 100%; max-width: 440px; overflow: hidden; }
    .card-header { background: linear-gradient(135deg, #1B2E4A, #2C3E6B); padding: 28px 28px 24px; text-align: center; }
    .card-header .logo { width: 56px; height: 56px; background: white; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.15); }
    .card-header .logo i { font-size: 26px; color: var(--primary); }
    .card-header h1 { font-size: 18px; font-weight: 800; color: white; margin-bottom: 4px; }
    .card-header p  { font-size: 13px; color: rgba(255,255,255,.65); }
    .card-body { padding: 28px; }
    .step-info { background: #EBF5FB; border-radius: 10px; padding: 12px 14px; margin-bottom: 20px; display: flex; gap: 10px; align-items: flex-start; }
    .step-info i { color: #2980B9; font-size: 16px; flex-shrink: 0; margin-top: 1px; }
    .step-info p { font-size: 12.5px; color: #1A5276; line-height: 1.5; margin: 0; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 6px; }
    .form-label .required { color: var(--primary); margin-left: 2px; }
    .form-label .optional { font-size: 11px; color: var(--text-muted); font-weight: 500; margin-left: 4px; }
    .input-wrap { position: relative; }
    .input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 15px; }
    .form-control { width: 100%; border: 1.5px solid var(--border); border-radius: 10px; padding: 11px 14px 11px 38px; font-size: 14px; font-family: 'Nunito', sans-serif; color: #1a1a1a; transition: border-color .15s, box-shadow .15s; -webkit-appearance: none; }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(192,57,43,.1); }
    .form-control.is-invalid { border-color: #EF4444; }
    .form-error { font-size: 12px; color: #EF4444; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
    .divider { display: flex; align-items: center; gap: 10px; margin: 6px 0 16px; color: var(--text-muted); font-size: 12px; }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    .btn-submit { width: 100%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border: none; border-radius: 12px; padding: 14px; font-size: 15px; font-weight: 700; font-family: 'Nunito', sans-serif; cursor: pointer; transition: opacity .15s, transform .1s; box-shadow: 0 4px 14px rgba(192,57,43,.3); margin-top: 8px; }
    .btn-submit:hover  { opacity: .92; }
    .btn-submit:active { transform: scale(.98); }
    .login-link { text-align: center; margin-top: 16px; font-size: 13px; color: var(--text-muted); }
    .login-link a { color: var(--primary); font-weight: 700; text-decoration: none; }
    .footer-note { text-align: center; margin-top: 20px; font-size: 11.5px; color: var(--text-muted); }
    .alert-error { background: #FEE2E2; border: 1px solid #FECACA; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; font-size: 13px; color: #991B1B; }
    .alert-error i { margin-right: 6px; }

    /* Gender toggle */
    .gender-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .gender-opt { position: relative; }
    .gender-opt input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .gender-label {
      display: flex; align-items: center; gap: 8px;
      border: 1.5px solid var(--border); border-radius: 10px;
      padding: 10px 14px; cursor: pointer; font-size: 13.5px; font-weight: 600;
      color: #374151; transition: all .15s;
    }
    .gender-label i { font-size: 16px; }
    .gender-opt input:checked + .gender-label {
      border-color: var(--primary);
      background: #FDECEA;
      color: var(--primary);
      box-shadow: 0 0 0 3px rgba(192,57,43,.1);
    }
    .gender-opt input:checked + .gender-label i { color: var(--primary); }

    @media (max-width: 480px) { .card-body { padding: 20px; } .card-header { padding: 22px 20px 18px; } }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header">
    <div class="logo"><i class="bi bi-person-badge"></i></div>
    <h1>Daftarkan Akun Anda</h1>
    <p>Sistem Informasi Sarpras SRMP 3 Pekanbaru</p>
  </div>

  <div class="card-body">

    <div class="step-info">
      <i class="bi bi-info-circle-fill"></i>
      <p>Isi data di bawah untuk membuat akun sebagai <strong>Guru / Wali Asrama</strong>. Akun ini digunakan untuk mengajukan laporan kerusakan dan peminjaman barang.</p>
    </div>

    @if($errors->any())
      <div class="alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('register.guru.store') }}">
      @csrf

      {{-- Nama --}}
      <div class="form-group">
        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-person"></i>
          <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                 value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzi" required autocomplete="name" autocapitalize="words" data-nama-orang>
        </div>
        <div class="form-hint" style="margin-top:6px;font-size:12px;color:#64748b;line-height:1.45">Tanpa gelar. Contoh: <b>Ahmad Fauzi</b></div>
        @error('name')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      {{-- Jenis Kelamin --}}
      <div class="form-group">
        <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
        <div class="gender-wrap">
          <div class="gender-opt">
            <input type="radio" name="jenis_kelamin" id="jk-laki" value="laki-laki"
                   {{ old('jenis_kelamin') === 'laki-laki' ? 'checked' : '' }}>
            <label class="gender-label" for="jk-laki">
              <i class="bi bi-gender-male"></i> Laki-laki
            </label>
          </div>
          <div class="gender-opt">
            <input type="radio" name="jenis_kelamin" id="jk-perempuan" value="perempuan"
                   {{ old('jenis_kelamin') === 'perempuan' ? 'checked' : '' }}>
            <label class="gender-label" for="jk-perempuan">
              <i class="bi bi-gender-female"></i> Perempuan
            </label>
          </div>
        </div>
        @error('jenis_kelamin')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      {{-- Email --}}
      <div class="form-group">
        <label class="form-label">Email <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-envelope"></i>
          <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                 value="{{ old('email') }}" placeholder="nama@srmp3.sch.id" required autocomplete="email">
        </div>
        <div class="form-hint" style="margin-top:6px;font-size:12px;color:#92400E;background:#FEF3C7;border-radius:8px;padding:6px 10px;line-height:1.45"><i class="bi bi-exclamation-triangle-fill"></i> Wajib berakhiran <b>@srmp3.sch.id</b></div>
        @error('email')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      {{-- NIP --}}
      <div class="form-group">
        <label class="form-label">NIP <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-card-text"></i>
          <input type="text" name="nip" class="form-control {{ $errors->has('nip') ? 'is-invalid' : '' }}" inputmode="numeric"
                 value="{{ old('nip') }}" placeholder="NIP / NUPTK" required>
        </div>
        @error('nip')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      {{-- No HP --}}
      <div class="form-group">
        <label class="form-label">No. HP <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-phone"></i>
          <input type="text" name="no_hp" class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}" inputmode="tel"
                 value="{{ old('no_hp') }}" placeholder="0812-3456-7890" required autocomplete="tel">
        </div>
        @error('no_hp')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      <div class="divider">Password</div>

      {{-- Password --}}
      <div class="form-group">
        <label class="form-label">Password <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-lock"></i>
          <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                 placeholder="Min. 8 karakter, huruf + angka" required autocomplete="new-password">
        </div>
        @error('password')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
      </div>

      {{-- Konfirmasi Password --}}
      <div class="form-group">
        <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
        <div class="input-wrap">
          <i class="bi bi-lock-fill"></i>
          <input type="password" name="password_confirmation" class="form-control"
                 placeholder="Ulangi password" required autocomplete="new-password">
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="bi bi-person-check"></i> Buat Akun Sekarang
      </button>
    </form>

    <div class="login-link">
      Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
  </div>
</div>

<div class="footer-note">
  &copy; {{ date('Y') }} Sistem Informasi Sarpras SRMP 3 Pekanbaru
</div>

  <script src="{{ asset('js/form-validation.js') }}"></script>
  <script src="{{ asset('js/input-format.js') }}"></script>
  <script src="{{ asset('js/nama-orang.js') }}"></script>
</body>
</html>