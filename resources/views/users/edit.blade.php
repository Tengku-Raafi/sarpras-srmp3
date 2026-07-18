@extends('layouts.app')
@section('title','Edit Pengguna')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Pengguna</h1>
    <p class="page-subtitle">{{ $user->name }}</p>
  </div>
  <a href="{{ route('users.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf @method('PUT')

    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-person-gear me-2" style="color:var(--primary)"></i>Informasi Akun
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control"
                 value="{{ old('name', $user->name) }}" required>
          @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email', $user->email) }}" required>
          @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">NIP <span class="text-muted small">(untuk ASN)</span></label>
          <input type="text" name="nip" class="form-control"
                 value="{{ old('nip', $user->nip) }}" placeholder="198xxx">
          @error('nip')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">NIK <span class="text-muted small">(nomor KTP)</span></label>
          <input type="text" name="nik" class="form-control"
                 value="{{ old('nik', $user->nik) }}" placeholder="16 digit nomor KTP">
          @error('nik')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <small class="text-muted">Isi salah satu: NIP atau NIK. Wajib untuk verifikasi lupa password.</small>
        </div>

        <div class="col-md-6">
          <label class="form-label">No. HP <span class="text-muted small">(opsional)</span></label>
          <input type="text" name="no_hp" class="form-control"
                 value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xx">
        </div>

        <div class="col-12">
          <label class="form-label">Jenis Kelamin</label>
          <div class="d-flex gap-3">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-laki" value="laki-laki"
                     {{ old('jenis_kelamin', $user->jenis_kelamin)==='laki-laki' ? 'checked' : '' }}>
              <label class="form-check-label" for="jk-laki" style="font-weight:600;font-size:13.5px">
                <i class="bi bi-gender-male me-1" style="color:#2563EB"></i> Laki-laki
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-perempuan" value="perempuan"
                     {{ old('jenis_kelamin', $user->jenis_kelamin)==='perempuan' ? 'checked' : '' }}>
              <label class="form-check-label" for="jk-perempuan" style="font-weight:600;font-size:13.5px">
                <i class="bi bi-gender-female me-1" style="color:#DB2777"></i> Perempuan
              </label>
            </div>
          </div>
        </div>

        <div class="col-12">
          <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
          @php
            $roleAktif   = old('role', $user->role);
            $roleLabels  = ['petugas_sarpras'=>'Petugas Sarpras','wakil_kepala'=>'Wakil Kepala Sarpras','administrator'=>'Administrator','guru'=>'Guru','wali'=>'Wali Asrama','staff'=>'Staff'];
            $editingSelf = ($user->id === auth()->id());
          @endphp

          @if($editingSelf)
            {{-- Proteksi: role tidak bisa diubah saat edit akun sendiri --}}
            <input type="hidden" name="role" value="{{ $user->role }}">
            <div class="form-control d-flex align-items-center gap-2"
                 style="background:var(--bg-page);cursor:not-allowed;color:var(--text-muted)">
              <i class="bi bi-lock" style="font-size:13px"></i>
              {{ $roleLabels[$user->role] ?? $user->role }}
              <span style="font-size:11.5px;margin-left:auto">(tidak dapat diubah)</span>
            </div>
            <small class="text-muted" style="font-size:11.5px">
              Role akun Anda tidak dapat diubah dari sini untuk mencegah kehilangan akses admin.
            </small>
          @else
            <div class="cd-wrap" id="cd-role">
              <input type="hidden" name="role" id="cd-role-val" value="{{ $roleAktif }}">
              <div class="cd-trigger" id="cd-role-trigger" tabindex="0" role="combobox" aria-expanded="false">
                <span id="cd-role-display" class="cd-selected">
                  {{ $roleLabels[$roleAktif] ?? '-- Pilih Role --' }}
                </span>
                <i class="bi bi-chevron-down cd-arrow"></i>
              </div>
              <div class="cd-menu" id="cd-role-menu" role="listbox">
                <div class="cd-menu-header">Tingkat Petugas/Admin (akses penuh)</div>
                <div class="cd-option {{ $roleAktif === 'petugas_sarpras' ? 'selected' : '' }}"
                     data-val="petugas_sarpras" data-label="Petugas Sarpras" role="option">
                  <i class="bi bi-shield-check" style="color:#C0392B;font-size:14px"></i>
                  Petugas Sarpras
                </div>
                <div class="cd-option {{ $roleAktif === 'wakil_kepala' ? 'selected' : '' }}"
                     data-val="wakil_kepala" data-label="Wakil Kepala Sarpras" role="option">
                  <i class="bi bi-person-badge" style="color:#2980B9;font-size:14px"></i>
                  Wakil Kepala Sarpras
                </div>
                <div class="cd-option {{ $roleAktif === 'administrator' ? 'selected' : '' }}"
                     data-val="administrator" data-label="Administrator" role="option">
                  <i class="bi bi-person-vcard" style="color:#7C3AED;font-size:14px"></i>
                  Administrator
                </div>
                <div class="cd-menu-header">Tingkat Pemohon (akses aktivitas sendiri)</div>
                <div class="cd-option {{ $roleAktif === 'guru' ? 'selected' : '' }}"
                     data-val="guru" data-label="Guru" role="option">
                  <i class="bi bi-person" style="color:#6B7280;font-size:14px"></i>
                  Guru
                </div>
                <div class="cd-option {{ $roleAktif === 'wali' ? 'selected' : '' }}"
                     data-val="wali" data-label="Wali Asrama" role="option">
                  <i class="bi bi-person" style="color:#6B7280;font-size:14px"></i>
                  Wali Asrama
                </div>
                <div class="cd-option {{ $roleAktif === 'staff' ? 'selected' : '' }}"
                     data-val="staff" data-label="Staff" role="option">
                  <i class="bi bi-person" style="color:#6B7280;font-size:14px"></i>
                  Staff
                </div>
              </div>
            </div>
            @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          @endif
        </div>
      </div>
    </div>

    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-lock me-2" style="color:var(--primary)"></i>Ganti Password
      </div>
      <div style="font-size:13px;color:var(--text-muted);margin-bottom:16px">
        Kosongkan jika tidak ingin mengganti password.
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Password Baru</label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
          @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Konfirmasi Password Baru</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
        </div>
      </div>
    </div>

    <div class="d-flex gap-3 mt-4 anim anim-3">
      <button type="submit" class="btn-primary-custom">
        <i class="bi bi-check-lg"></i> Simpan Perubahan
      </button>
      <a href="{{ route('users.index') }}" class="btn-outline-custom">Batal</a>
    </div>

    </form>
  </div>

  <div class="col-lg-5">
    <div class="form-card anim anim-3">
      <div class="form-section-title">
        <i class="bi bi-person-circle me-2" style="color:var(--primary)"></i>Info Pengguna
      </div>
      <div style="text-align:center;padding:16px 0">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:24px;margin:0 auto 12px">
          {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div style="font-size:16px;font-weight:700;color:#1a1a1a">{{ $user->name }}</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:4px">{{ $user->email }}</div>
        <div style="margin-top:10px">
          @php
            $roleLabels = [
              'petugas_sarpras' => 'Petugas Sarpras',
              'wakil_kepala'    => 'Wakil Kepala',
              'administrator'   => 'Administrator',
              'guru'            => 'Guru',
              'wali'            => 'Wali Asrama',
              'staff'           => 'Staff',
            ];
            $badgeStyle = $user->isAdmin()
              ? 'background:#FDEDEC;color:#C0392B'
              : 'background:#EBF5FB;color:#1A5276';
          @endphp
          <span class="badge-status" style="{{ $badgeStyle }}">{{ $roleLabels[$user->role] ?? $user->role }}</span>
        </div>
      </div>
      <div style="border-top:1px solid var(--border);padding-top:14px;margin-top:8px">
        <div class="detail-row">
          <span class="detail-label">NIP</span>
          <span class="detail-value">{{ $user->nip ?? '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">NIK</span>
          <span class="detail-value">{{ $user->nik ?? '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">No. HP</span>
          <span class="detail-value">{{ $user->no_hp ?? '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Bergabung</span>
          <span class="detail-value">{{ $user->created_at->format('d M Y') }}</span>
        </div>
        @if($user->id === auth()->id())
          <div style="margin-top:12px;background:#E8F8F0;border-radius:8px;padding:8px 12px;font-size:12px;color:#1E8449;text-align:center">
            <i class="bi bi-person-check me-1"></i> Ini akun Anda sendiri
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-role-trigger', 'cd-role-menu', 'cd-role-display', 'cd-role-val');
</script>
@endpush

@endsection