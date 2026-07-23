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
        <div style="font-size:15px;font-weight:800;color:#1a1a1a">{{ $setting->nama_sekolah }}</div>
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

{{-- Kelola Gudang — data transit stok, jarang berubah, cukup section kecil --}}
<div class="row g-4 mt-1">
  <div class="col-12 anim anim-4">
    <div class="form-section-title mb-2">
      <i class="bi bi-building me-2" style="color:var(--primary)"></i>Kelola Gudang
    </div>
    <p class="text-muted small mb-3">Gudang dipakai sebagai titik transit stok barang sebelum didistribusikan ke ruangan.</p>

    <div class="table-card mb-3">
      <table class="table-cards" style="font-size:13.5px">
        <thead>
          <tr>
            <th>Nama Gudang</th>
            <th>Keterangan</th>
            <th style="width:110px">Barang</th>
            <th style="width:170px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($gudangs as $g)
            <tr id="gudang-row-{{ $g->id }}">
              <td data-label="Nama Gudang">
                <span class="gudang-display-{{ $g->id }}">{{ $g->nama_gudang }}</span>
                <form method="POST" action="{{ route('gudang.update', $g->id) }}" id="gudang-form-{{ $g->id }}"
                      class="gudang-edit-form-{{ $g->id }}" style="display:none">
                  @csrf @method('PUT')
                  <input type="text" name="nama_gudang" class="form-control form-control-sm mb-1" value="{{ $g->nama_gudang }}" required>
                </form>
              </td>
              <td data-label="Keterangan">
                <span class="gudang-ket-display-{{ $g->id }}">{{ $g->keterangan ?: '-' }}</span>
                <input type="text" name="keterangan" form="gudang-form-{{ $g->id }}"
                       class="form-control form-control-sm gudang-edit-ket-{{ $g->id }}" style="display:none"
                       value="{{ $g->keterangan }}" placeholder="Keterangan (opsional)">
              </td>
              <td data-label="Barang">{{ $g->labels_count }} unit</td>
              <td class="td-aksi" data-label="Aksi">
                <div class="action-btns">
                  <a href="{{ route('gudang.show', $g->id) }}" class="btn-icon btn-view" title="Detail">
                    <i class="bi bi-eye"></i>
                  </a>
                  <button type="button" class="btn-icon btn-edit" id="gudang-edit-{{ $g->id }}"
                          onclick="toggleEditGudang({{ $g->id }})" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button type="button" class="btn-icon btn-edit" id="gudang-save-{{ $g->id }}"
                          style="display:none" onclick="document.querySelector('.gudang-edit-form-{{ $g->id }}').submit()"
                          title="Simpan">
                    <i class="bi bi-check-lg"></i>
                  </button>
                  <form method="POST" action="{{ route('gudang.destroy', $g->id) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon btn-delete"
                            data-confirm="Yakin hapus gudang {{ $g->nama_gudang }}?"
                            data-confirm-type="danger"
                            data-confirm-title="Hapus Gudang"
                            data-confirm-ok="Ya, Hapus"
                            title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada gudang. Tambahkan di bawah.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="form-card" style="padding:18px">
      <form method="POST" action="{{ route('gudang.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
          <label class="form-label small mb-1">Tambah Gudang Baru</label>
          <input type="text" name="nama_gudang" class="form-control form-control-sm" placeholder="Contoh: Gudang Kantin" required>
          @error('nama_gudang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-5">
          <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Keterangan (opsional)">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn-primary-custom btn-sm w-100">
            <i class="bi bi-plus-lg"></i> Tambah
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
function toggleEditGudang(id) {
  const display    = document.querySelector(`.gudang-display-${id}`);
  const editForm   = document.querySelector(`.gudang-edit-form-${id}`);
  const ketDisplay = document.querySelector(`.gudang-ket-display-${id}`);
  const ketInput   = document.querySelector(`.gudang-edit-ket-${id}`);
  const saveBtn    = document.getElementById(`gudang-save-${id}`);
  const editBtn    = document.getElementById(`gudang-edit-${id}`);

  const isEditing = editForm.style.display !== 'none';

  display.style.display    = isEditing ? '' : 'none';
  editForm.style.display    = isEditing ? 'none' : '';
  ketDisplay.style.display = isEditing ? '' : 'none';
  ketInput.style.display   = isEditing ? 'none' : '';
  saveBtn.style.display     = isEditing ? 'none' : '';
  editBtn.style.display     = isEditing ? '' : 'none';
}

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