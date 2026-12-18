@extends('layouts.app')
@section('title','Tambah Pengguna')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Pengguna</h1>
    <p class="page-subtitle">Buat akun baru untuk petugas sarpras atau wakil kepala</p>
  </div>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('users.store') }}" id="form-user">
    @csrf

    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-person-gear me-2" style="color:var(--primary)"></i>Informasi Akun
      </div>

      <div style="background:#FEF9C3;border-radius:10px;padding:12px 14px;margin-bottom:20px;font-size:13px;color:#854D0E;display:flex;gap:10px;align-items:flex-start">
        <i class="bi bi-info-circle-fill" style="flex-shrink:0;margin-top:1px"></i>
        <div>Halaman ini untuk menambah akun jenis apa saja (Petugas Sarpras, Wakil Kepala, Administrator, Guru, Wali Asrama, Staff). Untuk guru yang mendaftar sendiri, bisa juga pakai <strong>QR Registrasi</strong> di halaman Kelola Pengguna.</div>
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control"
                 value="{{ old('name') }}"
                 placeholder="Contoh: Ahmad Fauzi" required autocapitalize="words" data-nama-orang>
          <div class="small text-muted mt-1">Tanpa gelar. Contoh: <b>Ahmad Fauzi</b></div>
          @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email') }}"
                 placeholder="nama@srmp3.sch.id" required>
          @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          @include('partials.email-domain-hint')
        </div>

        <div class="col-md-6">
          <label class="form-label">NIP <span class="text-danger">*</span></label>
          <input type="text" name="nip" class="form-control" inputmode="numeric"
                 value="{{ old('nip') }}" placeholder="NIP / NUPTK" required>
          @error('nip')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">No. HP <span class="text-danger">*</span></label>
          <input type="text" name="no_hp" class="form-control" inputmode="tel"
                 value="{{ old('no_hp') }}" placeholder="0812-3456-7890" required>
          @error('no_hp')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>


        <div class="col-12">
          <label class="form-label">Jenis Kelamin</label>
          <div class="d-flex gap-3">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-laki" value="laki-laki"
                     {{ old('jenis_kelamin')==='laki-laki' ? 'checked' : '' }}>
              <label class="form-check-label" for="jk-laki" style="font-weight:600;font-size:13.5px">
                <i class="bi bi-gender-male me-1" style="color:#2563EB"></i> Laki-laki
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-perempuan" value="perempuan"
                     {{ old('jenis_kelamin')==='perempuan' ? 'checked' : '' }}>
              <label class="form-check-label" for="jk-perempuan" style="font-weight:600;font-size:13.5px">
                <i class="bi bi-gender-female me-1" style="color:#DB2777"></i> Perempuan
              </label>
            </div>
          </div>
        </div>

        <div class="col-12">
          <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
          <div class="cd-wrap {{ $errors->has('role') ? 'has-error' : '' }}" id="cd-role">
            <input type="hidden" name="role" id="cd-role-val" value="{{ old('role') }}">
            <div class="cd-trigger" id="cd-role-trigger" tabindex="0" role="combobox" aria-expanded="false">
              <span id="cd-role-display" class="{{ old('role') ? 'cd-selected' : 'cd-placeholder' }}">
                @php $roleLabels = ['petugas_sarpras'=>'Petugas Sarpras','wakil_kepala'=>'Wakil Kepala Sarpras','administrator'=>'Administrator','guru'=>'Guru','wali'=>'Wali Asrama','staff'=>'Staff']; @endphp
                {{ old('role') ? ($roleLabels[old('role')] ?? '-- Pilih Role --') : '-- Pilih Role --' }}
              </span>
              <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
            </div>
            <div class="cd-menu" id="cd-role-menu" role="listbox">
              <div class="cd-menu-header">Tingkat Petugas/Admin (akses penuh)</div>
              <div class="cd-option {{ old('role')==='petugas_sarpras' ? 'selected' : '' }}"
                   data-val="petugas_sarpras" data-label="Petugas Sarpras" role="option">
                <i class="bi bi-person-gear" style="color:#C0392B;font-size:15px"></i>
                <div><div>Petugas Sarpras</div><div class="cd-sub">Akses penuh ke semua modul</div></div>
                <span class="cd-check">✓</span>
              </div>
              <div class="cd-option {{ old('role')==='wakil_kepala' ? 'selected' : '' }}"
                   data-val="wakil_kepala" data-label="Wakil Kepala Sarpras" role="option">
                <i class="bi bi-person-badge" style="color:#2563EB;font-size:15px"></i>
                <div><div>Wakil Kepala Sarpras</div><div class="cd-sub">Akses penuh ke semua modul</div></div>
                <span class="cd-check">✓</span>
              </div>
              <div class="cd-option {{ old('role')==='administrator' ? 'selected' : '' }}"
                   data-val="administrator" data-label="Administrator" role="option">
                <i class="bi bi-person-vcard" style="color:#7C3AED;font-size:15px"></i>
                <div><div>Administrator</div><div class="cd-sub">Akses penuh ke semua modul</div></div>
                <span class="cd-check">✓</span>
              </div>
              <div class="cd-menu-header">Tingkat Pemohon (akses aktivitas sendiri)</div>
              <div class="cd-option {{ old('role')==='guru' ? 'selected' : '' }}"
                   data-val="guru" data-label="Guru" role="option">
                <i class="bi bi-person" style="color:#1A5276;font-size:15px"></i>
                <div><div>Guru</div><div class="cd-sub">Ajukan peminjaman & laporan sendiri</div></div>
                <span class="cd-check">✓</span>
              </div>
              <div class="cd-option {{ old('role')==='wali' ? 'selected' : '' }}"
                   data-val="wali" data-label="Wali Asrama" role="option">
                <i class="bi bi-person" style="color:#1A5276;font-size:15px"></i>
                <div><div>Wali Asrama</div><div class="cd-sub">Ajukan peminjaman & laporan sendiri</div></div>
                <span class="cd-check">✓</span>
              </div>
              <div class="cd-option {{ old('role')==='staff' ? 'selected' : '' }}"
                   data-val="staff" data-label="Staff" role="option">
                <i class="bi bi-person" style="color:#1A5276;font-size:15px"></i>
                <div><div>Staff</div><div class="cd-sub">Ajukan peminjaman & laporan sendiri</div></div>
                <span class="cd-check">✓</span>
              </div>
            </div>
          </div>
          @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Password <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control"
                 placeholder="Min. 8 karakter, huruf + angka" required>
          @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
          <input type="password" name="password_confirmation" class="form-control"
                 placeholder="Ulangi password" required>
        </div>
      </div>
    </div>

    <div class="d-flex gap-3 mt-4 anim anim-3">
      <button type="submit" class="btn-primary-custom">
        <i class="bi bi-person-plus"></i> Buat Akun
      </button>
      <a href="{{ route('users.index') }}" class="btn-outline-custom">Batal</a>
    </div>

    </form>
  </div>
</div>

@push('scripts')
<script src="{{ asset('js/nama-orang.js') }}"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-role-trigger', 'cd-role-menu', 'cd-role-display', 'cd-role-val');
validateDropdownsOnSubmit('form-user', ['cd-role-val']);
</script>
@endpush

@endsection