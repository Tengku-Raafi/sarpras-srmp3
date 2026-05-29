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

<div class="row anim anim-2">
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
          <label class="form-label">NIP <span class="text-muted small">(opsional)</span></label>
          <input type="text" name="nip" class="form-control"
                 value="{{ old('nip', $user->nip) }}" placeholder="198xxx">
        </div>

        <div class="col-md-6">
          <label class="form-label">No. HP <span class="text-muted small">(opsional)</span></label>
          <input type="text" name="no_hp" class="form-control"
                 value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xx">
        </div>

        <div class="col-12">
          <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
          <select name="role" class="form-select" required>
            <option value="guru"            {{ old('role', $user->role)==='guru'?'selected':'' }}>Guru / Wali Asrama</option>
            <option value="petugas_sarpras" {{ old('role', $user->role)==='petugas_sarpras'?'selected':'' }}>Petugas Sarpras</option>
            <option value="wakil_kepala"    {{ old('role', $user->role)==='wakil_kepala'?'selected':'' }}>Wakil Kepala Sarpras</option>
          </select>
          @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
          <input type="password" name="password" class="form-control"
                 placeholder="Min. 6 karakter">
          @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Konfirmasi Password Baru</label>
          <input type="password" name="password_confirmation" class="form-control"
                 placeholder="Ulangi password baru">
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

  {{-- Info user --}}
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
          @if($user->role === 'petugas_sarpras')
            <span class="badge-status" style="background:#FDEDEC;color:#C0392B">Petugas Sarpras</span>
          @elseif($user->role === 'guru')
            <span class="badge-status" style="background:#EBF5FB;color:#1A5276">Guru / Wali Asrama</span>
          @else
            <span class="badge-status" style="background:#EAFAF1;color:#1E8449">Wakil Kepala</span>
          @endif
        </div>
      </div>
      <div style="border-top:1px solid var(--border);padding-top:14px;margin-top:8px">
        <div class="detail-row">
          <span class="detail-label">NIP</span>
          <span class="detail-value">{{ $user->nip ?? '-' }}</span>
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

@endsection