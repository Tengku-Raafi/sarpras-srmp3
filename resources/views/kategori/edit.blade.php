@extends('layouts.app')
@section('title', 'Edit Mitra')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Mitra</h1>
    <p class="page-subtitle">Ubah data mitra penyalur</p>
  </div>
</div>

@php $ikonDipilih = old('ikon', $mitra->ikon ?: \App\Models\Kategori::IKON_DEFAULT); @endphp
<form method="POST" action="{{ route('kategori.update', $mitra->id) }}">
@csrf
@method('PUT')
<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-person-badge me-2" style="color:var(--primary)"></i>Informasi Mitra
  </div>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Nama Mitra <span class="text-danger">*</span></label>
      <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori', $mitra->nama_kategori) }}"
             placeholder="Contoh: Dinas Pendidikan" maxlength="255" required>
      @error('nama_kategori')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Deskripsi</label>
      <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $mitra->deskripsi) }}"
             placeholder="Opsional">
      @error('deskripsi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Ikon Mitra <span class="text-danger">*</span></label>
      <div>
        @include('kategori._ikon-picker', ['dipilih' => $ikonDipilih])
      </div>
      @error('ikon')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('kategori.index') }}" class="btn-outline-custom">Batal</a>
</div>
</form>


@endsection
