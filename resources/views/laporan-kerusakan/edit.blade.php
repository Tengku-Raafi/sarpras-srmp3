@extends('layouts.app')
@section('title','Edit Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Laporan Kerusakan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  <a href="{{ route('laporan-kerusakan.show', $laporan->id) }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('laporan-kerusakan.update', $laporan->id) }}" enctype="multipart/form-data">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Kerusakan
  </div>
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label">Kode Laporan</label>
      <input type="text" class="form-control" value="{{ $laporan->kode_laporan }}"
             disabled style="background:#F9FAFB;color:#6B7280">
    </div>

    <div class="col-md-5">
      <label class="form-label">Barang <span class="text-danger">*</span></label>
      <select name="barang_id" class="form-select" required>
        @foreach($barangs as $b)
          <option value="{{ $b->id }}" {{ old('barang_id', $laporan->barang_id)===$b->id?'selected':'' }}>
            {{ $b->kode_barang }} — {{ $b->nama_barang }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Jumlah Rusak <span class="text-danger">*</span></label>
      <input type="number" name="jumlah_rusak" class="form-control"
             value="{{ old('jumlah_rusak', $laporan->jumlah_rusak) }}" min="1" required>
    </div>

    <div class="col-12">
      <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
      <textarea name="deskripsi_kerusakan" class="form-control" rows="4" required>{{ old('deskripsi_kerusakan', $laporan->deskripsi_kerusakan) }}</textarea>
    </div>

    <div class="col-md-6">
      <label class="form-label">Foto Kerusakan</label>
      @if($laporan->foto)
        <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}">
      @endif
      <input type="file" name="foto" class="form-control" accept="image/*">
      <div class="text-muted small mt-1">Kosongkan jika tidak ingin mengubah foto</div>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('laporan-kerusakan.show', $laporan->id) }}" class="btn-outline-custom">Batal</a>
</div>

</form>
@endsection