@extends('layouts.app')
@section('title','Profil Saya')
@section('content')

@php
  $roleLabels = [
    'petugas_sarpras' => 'Petugas Sarpras',
    'wakil_kepala'    => 'Wakil Kepala',
    'administrator'   => 'Administrator',
    'guru'            => 'Guru',
    'wali'            => 'Wali Asrama',
    'staff'           => 'Staff',
  ];
  // Di HP, bagian data profil tertutup (hanya foto), kecuali ada error / data belum lengkap
  $profOpen = $errors->any() || session('error') || !$user->nip || !$user->no_hp;
@endphp

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Profil Saya</h1>
    <p class="page-subtitle">Kelola data akun Anda sendiri</p>
  </div>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-7 order-2 order-lg-1">
    <button type="button" class="form-card prof-toggle d-lg-none" id="profToggle"
            aria-expanded="{{ $profOpen ? 'true' : 'false' }}" aria-controls="profBody">
      <span><i class="bi bi-pencil-square me-2" style="color:var(--primary)"></i>Ubah data profil</span>
      <i class="bi bi-chevron-down prof-chev"></i>
    </button>
    <div id="profBody" class="prof-body {{ $profOpen ? 'open' : '' }}">
    <form method="POST" action="{{ route('profile.update') }}">
    @csrf @method('PUT')

    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-person-gear me-2" style="color:var(--primary)"></i>Informasi Akun
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control"
                 value="{{ old('name', $user->name) }}" placeholder="Contoh: Ahmad Fauzi" required autocapitalize="words" data-nama-orang>
          <div class="small text-muted mt-1">Tanpa gelar. Contoh: <b>Ahmad Fauzi</b></div>
          @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email', $user->email) }}" required>
          @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          @include('partials.email-domain-hint')
        </div>

        <div class="col-md-6">
          <label class="form-label">NIP <span class="text-danger">*</span></label>
          <input type="text" name="nip" class="form-control" inputmode="numeric"
                 value="{{ old('nip', $user->nip) }}" placeholder="NIP / NUPTK" required>
          @error('nip')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">No. HP <span class="text-danger">*</span></label>
          <input type="text" name="no_hp" class="form-control" inputmode="tel"
                 value="{{ old('no_hp', $user->no_hp) }}" placeholder="0812-3456-7890" required>
          @error('no_hp')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
          <label class="form-label">Role / Jabatan</label>
          <div class="form-control d-flex align-items-center gap-2"
               style="background:var(--bg-page);cursor:not-allowed;color:var(--text-muted)">
            <i class="bi bi-lock" style="font-size:13px"></i>
            {{ $roleLabels[$user->role] ?? $user->role }}
            <span style="font-size:11.5px;margin-left:auto">(tidak dapat diubah)</span>
          </div>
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
        <div class="col-12">
          <label class="form-label">Password Sementara / Lama</label>
          <input type="password" name="current_password" class="form-control" autocomplete="current-password" placeholder="Password dari petugas atau password lama">
          @error('current_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Password Baru</label>
          <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter, huruf + angka">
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
      <a href="{{ route('dashboard') }}" class="btn-outline-custom">Batal</a>
    </div>

    </form>
    </div>
  </div>

  <div class="col-lg-5 order-1 order-lg-2">
    <div class="form-card anim anim-3">
      <div class="form-section-title">
        <i class="bi bi-person-circle me-2" style="color:var(--primary)"></i>Info Akun
      </div>
      <div style="text-align:center;padding:16px 0">
        <div class="avatar-edit">
          <label for="fotoInput" class="avatar-big" title="Ganti foto profil">
            @if($user->foto_url)<img src="{{ $user->foto_url }}" alt="Foto profil" id="fotoPreview" class="avatar-img">
            @else<span id="fotoInitial">{{ $user->inisial }}</span><img src="" alt="" id="fotoPreview" class="avatar-img" hidden>@endif
          </label>
          <label for="fotoInput" class="avatar-cam" title="Ganti foto profil"><i class="bi bi-camera-fill"></i></label>
        </div>
        <form method="POST" action="{{ route('profile.foto') }}" enctype="multipart/form-data" id="fotoForm">
          @csrf
          <input type="file" name="foto" id="fotoInput" accept="image/png,image/jpeg,image/webp" data-enhance="off" hidden>
        </form>
        @error('foto')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
        <div style="margin-bottom:12px;font-size:12px;color:var(--text-muted)">
          Ketuk foto untuk memilih dari galeri.
          @if($user->foto)
            <form method="POST" action="{{ route('profile.foto.destroy') }}" class="d-inline">@csrf @method('DELETE')
              <button type="submit" class="btn btn-link p-0 text-danger" style="font-size:12px;vertical-align:baseline">Hapus foto</button>
            </form>
          @endif
        </div>
        <div style="font-size:16px;font-weight:700;color:var(--tx-strong)">{{ $user->name }}</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:4px">{{ $user->email }}</div>
        <div style="margin-top:10px">
          @php
            $badgeStyle = $user->isAdmin()
              ? 'background:#FDEDEC;color:#C0392B'
              : 'background:#EBF5FB;color:#1A5276';
          @endphp
          <span class="badge-status" style="{{ $badgeStyle }}">{{ $roleLabels[$user->role] ?? $user->role }}</span>
        </div>
      </div>
      <div class="d-none d-lg-block" style="border-top:1px solid var(--border);padding-top:14px;margin-top:8px">
        <div class="detail-row">
          <span class="detail-label">NIP</span>
          <span class="detail-value">{{ $user->nip ?? '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">No. HP</span>
          <span class="detail-value">{{ $user->no_hp ?? '-' }}
            @if($user->no_hp)
            @endif</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Bergabung</span>
          <span class="detail-value">{{ $user->created_at->format('d M Y') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<style>
  .prof-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:13px 16px;font-weight:800;font-size:14px;color:var(--tx-strong);cursor:pointer;margin-bottom:12px;font-family:inherit}
  .prof-chev{transition:transform .2s}
  .prof-toggle[aria-expanded="true"] .prof-chev{transform:rotate(180deg)}
  @media (max-width:991.98px){.prof-body{display:none}.prof-body.open{display:block}}
  .avatar-edit{position:relative;width:96px;height:96px;margin:0 auto 12px}
  .avatar-big{width:96px;height:96px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:36px;overflow:hidden;cursor:pointer}
  .avatar-big img[hidden]{display:none}
  .avatar-cam{position:absolute;right:0;bottom:2px;width:30px;height:30px;border-radius:50%;background:#fff;color:var(--primary);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;box-shadow:0 2px 6px rgba(0,0,0,.15)}
</style>
<script>
// Buka/tutup data profil (khusus HP)
document.getElementById('profToggle').addEventListener('click', function () {
  const open = document.getElementById('profBody').classList.toggle('open');
  this.setAttribute('aria-expanded', open ? 'true' : 'false');
});
// Pilih foto dari galeri -> dipotong persegi & dikecilkan (512px) di browser -> otomatis terkirim
(() => {
  const input = document.getElementById('fotoInput'), form = document.getElementById('fotoForm');
  input.addEventListener('change', () => {
    const f = input.files[0];
    if (!f) return;
    const img = new Image(), url = URL.createObjectURL(f);
    img.onload = () => {
      const side = Math.min(img.width, img.height), out = 512;
      const c = document.createElement('canvas'); c.width = c.height = out;
      c.getContext('2d').drawImage(img, (img.width - side) / 2, (img.height - side) / 2, side, side, 0, 0, out, out);
      c.toBlob(blob => {
        const dt = new DataTransfer();
        dt.items.add(new File([blob], 'avatar.jpg', { type: 'image/jpeg' }));
        input.files = dt.files;
        const pv = document.getElementById('fotoPreview'); pv.src = URL.createObjectURL(blob); pv.hidden = false;
        const ini = document.getElementById('fotoInitial'); if (ini) ini.hidden = true;
        form.submit();
      }, 'image/jpeg', 0.88);
      URL.revokeObjectURL(url);
    };
    img.onerror = () => { form.submit(); };
    img.src = url;
  });
})();
</script>
<script src="{{ asset('js/nama-orang.js') }}"></script>
@endpush

@endsection