@extends('layouts.app')
@section('title','Tambah Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Ruangan</h1>
    <p class="page-subtitle">Isi data ruangan yang akan ditambahkan</p>
  </div>
  <a href="{{ route('ruangan.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('ruangan.store') }}">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-building me-2" style="color:var(--primary)"></i>Informasi Ruangan
  </div>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="kode_ruangan" class="form-control"
             value="{{ old('kode_ruangan') }}" placeholder="Contoh: KLS-A2" required>
      @error('kode_ruangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="nama_ruangan" class="form-control"
             value="{{ old('nama_ruangan') }}" placeholder="Contoh: Kelas A2" required>
      @error('nama_ruangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Jenis <span class="text-danger">*</span></label>
      <select name="jenis" class="form-select" required>
        <option value="sekolah" {{ old('jenis')==='sekolah'?'selected':'' }}>Sekolah</option>
        <option value="asrama"  {{ old('jenis')==='asrama'?'selected':'' }}>Asrama</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Kapasitas (orang)</label>
      <input type="number" name="kapasitas" class="form-control"
             value="{{ old('kapasitas') }}" min="1" placeholder="Contoh: 30">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3"
                placeholder="Catatan tambahan tentang ruangan ini...">{{ old('keterangan') }}</textarea>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Ruangan
  </button>
  <a href="{{ route('ruangan.index') }}" class="btn-outline-custom">Batal</a>
</div>
</form>
@endsection