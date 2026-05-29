@extends('layouts.app')
@section('title','Edit Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Ruangan</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $ruangan->nama_ruangan }}</strong></p>
  </div>
  <a href="{{ route('ruangan.show', $ruangan->id) }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('ruangan.update', $ruangan->id) }}">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-building me-2" style="color:var(--primary)"></i>Informasi Ruangan
  </div>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="kode_ruangan" class="form-control"
             value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}" required>
      @error('kode_ruangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="nama_ruangan" class="form-control"
             value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Jenis <span class="text-danger">*</span></label>
      <select name="jenis" class="form-select" required>
        <option value="sekolah" {{ old('jenis',$ruangan->jenis)==='sekolah'?'selected':'' }}>Sekolah</option>
        <option value="asrama"  {{ old('jenis',$ruangan->jenis)==='asrama'?'selected':'' }}>Asrama</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Kapasitas (orang)</label>
      <input type="number" name="kapasitas" class="form-control"
             value="{{ old('kapasitas', $ruangan->kapasitas) }}" min="1">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $ruangan->keterangan) }}</textarea>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('ruangan.show', $ruangan->id) }}" class="btn-outline-custom">Batal</a>
</div>
</form>
@endsection