@extends('layouts.app')
@section('title', 'Edit Gudang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Gudang</h1>
    <p class="page-subtitle">Ubah data gudang</p>
  </div>
</div>

<form method="POST" action="{{ route('gudang.update', $gudang->id) }}">
@csrf
@method('PUT')
<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-house-gear me-2" style="color:var(--primary)"></i>Informasi Gudang
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nama Gudang <span class="text-danger">*</span></label>
      <input type="text" name="nama_gudang" class="form-control" value="{{ old('nama_gudang', $gudang->nama_gudang) }}"
             placeholder="Contoh: Gudang Utama" maxlength="255" required>
      @error('nama_gudang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label class="form-label">Keterangan</label>
      <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $gudang->keterangan) }}"
             placeholder="Opsional">
      @error('keterangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('gudang.index') }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@endsection
