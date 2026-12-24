@extends('layouts.app')
@section('title','Pengaturan Sekolah')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Pengaturan Sekolah</h1>
    <p class="page-subtitle">Kelola informasi dan identitas sekolah</p>
  </div>
</div>

<div class="row g-4">
  {{-- Preview --}}
  <div class="col-lg-4 anim anim-2">
    <div class="form-card text-center">
      <div class="form-section-title">
        <i class="bi bi-eye me-2" style="color:var(--primary)"></i>Preview
      </div>
      <div style="margin:16px 0">
        @if($setting->logo)
          <img src="{{ str_starts_with($setting->logo,'img/') ? asset($setting->logo) : Storage::url($setting->logo) }}"
               alt="Logo"
               style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--border);margin:0 auto 12px;display:block">
        @else
          <div style="width:90px;height:90px;border-radius:50%;background:#1B2E4A;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:22px;font-weight:800;color:white">
            {{ strtoupper(substr($setting->singkatan ?? $setting->nama_sekolah, 0, 2)) }}
          </div>
        @endif
        <div style="font-size:15px;font-weight:800;color:var(--tx-strong)">{{ $setting->nama_sekolah }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px">{{ $setting->singkatan }}</div>
        @if($setting->deskripsi)
          <div style="font-size:12px;color:var(--text-muted);margin-top:10px;line-height:1.6;text-align:left;background:var(--bg-page);padding:10px;border-radius:8px">
            {{ $setting->deskripsi }}
          </div>
        @endif
      </div>
      <div style="border-top:1px solid var(--border);padding-top:12px;text-align:left">
        @if($setting->alamat)
          <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px">
            <i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>{{ $setting->alamat }}
          </div>
        @endif
        @if($setting->email)
          <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px">
            <i class="bi bi-envelope me-2" style="color:var(--primary)"></i>{{ $setting->email }}
          </div>
        @endif
        @if($setting->telepon)
          <div style="font-size:12px;color:var(--text-muted)">
            <i class="bi bi-telephone me-2" style="color:var(--primary)"></i>{{ $setting->telepon }}
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Form --}}
  <div class="col-lg-8 anim anim-3">
    <form method="POST" action="{{ route('school-setting.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="form-card">
        <div class="form-section-title">
          <i class="bi bi-building me-2" style="color:var(--primary)"></i>Identitas Sekolah
        </div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Nama Sekolah <span class="text-danger">*</span></label>
            <input type="text" name="nama_sekolah" class="form-control"
                   value="{{ old('nama_sekolah', $setting->nama_sekolah) }}" required>
            @error('nama_sekolah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Singkatan / Nama Pendek</label>
            <input type="text" name="singkatan" class="form-control"
                   value="{{ old('singkatan', $setting->singkatan) }}"
                   placeholder="Contoh: SRMP 3 Pekanbaru">
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control"
                   value="{{ old('alamat', $setting->alamat) }}"
                   placeholder="Contoh: Pekanbaru, Riau">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $setting->email) }}"
                   placeholder="email@sekolah.go.id">
          </div>
          <div class="col-md-6">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control"
                   value="{{ old('telepon', $setting->telepon) }}"
                   placeholder="0761-xxxxxx">
          </div>
          <div class="col-12">
            <label class="form-label">Deskripsi Sekolah</label>
            <textarea name="deskripsi" class="form-control" rows="4"
                      placeholder="Deskripsi singkat tentang sekolah...">{{ old('deskripsi', $setting->deskripsi) }}</textarea>
          </div>
        </div>
      </div>

      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-person-badge me-2" style="color:var(--primary)"></i>Kepala Sekolah
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nama Kepala Sekolah</label>
            <input type="text" name="nama_kepsek" class="form-control" maxlength="150"
                   value="{{ old('nama_kepsek', $setting->nama_kepsek) }}"
                   placeholder="Nama lengkap beserta gelar">
            @error('nama_kepsek')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">NIP Kepala Sekolah</label>
            <input type="text" name="nip_kepsek" class="form-control" inputmode="numeric" maxlength="30"
                   value="{{ old('nip_kepsek', $setting->nip_kepsek) }}"
                   placeholder="18 digit NIP">
            @error('nip_kepsek')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          </div>
          <div class="col-12 text-muted small">Tampil di bagian "Mengetahui" pada surat peminjaman dan laporan kerusakan.</div>
        </div>
      </div>

      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-image me-2" style="color:var(--primary)"></i>Logo Sekolah
        </div>
        <div class="row g-3 align-items-center">
          <div class="col-md-3 text-center">
            @if($setting->logo)
              <img src="{{ str_starts_with($setting->logo,'img/') ? asset($setting->logo) : Storage::url($setting->logo) }}"
                   id="logoPreview"
                   style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--border)">
            @else
              <div id="logoPreview" style="width:80px;height:80px;border-radius:50%;background:#1B2E4A;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:white;margin:0 auto">
                {{ strtoupper(substr($setting->singkatan ?? 'S', 0, 2)) }}
              </div>
            @endif
          </div>
          <div class="col-md-9">
            <label class="form-label">Upload Logo Baru</label>
            <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg"
                   onchange="previewLogo(this)">
            <div class="text-muted small mt-1">Format: PNG atau JPG. Maks 2MB. Disarankan ukuran sama (kotak).</div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn-primary-custom">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('dashboard') }}" class="btn-outline-custom">Batal</a>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function previewLogo(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      const prev = document.getElementById('logoPreview');
      if (prev.tagName === 'IMG') {
        prev.src = e.target.result;
      } else {
        const img = document.createElement('img');
        img.id = 'logoPreview';
        img.src = e.target.result;
        img.style = 'width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--border)';
        prev.replaceWith(img);
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
@endsection