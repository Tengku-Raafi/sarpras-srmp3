@extends('layouts.app')
@section('title','Tambah Pengguna')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Pengguna</h1>
    <p class="page-subtitle">Buat akun baru untuk petugas sarpras atau wakil kepala</p>
  </div>
  <a href="{{ route('users.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row anim anim-2">
  <div class="col-lg-7">
    <form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-person-gear me-2" style="color:var(--primary)"></i>Informasi Akun
      </div>

      {{-- Info box --}}
      <div style="background:#FEF9C3;border-radius:10px;padding:12px 14px;margin-bottom:20px;font-size:13px;color:#854D0E;display:flex;gap:10px;align-items:flex-start">
        <i class="bi bi-info-circle-fill" style="flex-shrink:0;margin-top:1px"></i>
        <div>Halaman ini untuk menambah akun <strong>Petugas Sarpras</strong> atau <strong>Wakil Kepala</strong>. Untuk guru dan wali asrama, gunakan <strong>QR Registrasi</strong> di halaman Kelola Pengguna.</div>
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control"
                 value="{{ old('name') }}"
                 placeholder="Contoh: Bpk. Ahmad Fauzi, S.Pd" required>
          @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email') }}"
                 placeholder="nama@srmp3.sch.id" required>
          @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">NIP <span class="text-muted small">(opsional)</span></label>
          <input type="text" name="nip" class="form-control"
                 value="{{ old('nip') }}" placeholder="198xxx">
        </div>

        <div class="col-md-6">
          <label class="form-label">No. HP <span class="text-muted small">(opsional)</span></label>
          <input type="text" name="no_hp" class="form-control"
                 value="{{ old('no_hp') }}" placeholder="08xx">
        </div>

        <div class="col-12">
          <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
          <select name="role" class="form-select" required>
            <option value="">-- Pilih Role --</option>
            <option value="petugas_sarpras" {{ old('role')==='petugas_sarpras'?'selected':'' }}>Petugas Sarpras</option>
            <option value="wakil_kepala"    {{ old('role')==='wakil_kepala'?'selected':'' }}>Wakil Kepala Sarpras</option>
          </select>
          @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Password <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control"
                 placeholder="Min. 6 karakter" required>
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

@endsection