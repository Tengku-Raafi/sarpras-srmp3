@extends('layouts.app')
@section('title','Ajukan Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Ajukan Laporan Kerusakan</h1>
    <p class="page-subtitle">Laporkan kerusakan barang yang Anda temukan</p>
  </div>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('pengajuan-laporan.store') }}" enctype="multipart/form-data">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Kerusakan
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Barang yang Rusak <span class="text-danger">*</span></label>
      <select name="barang_id" class="form-select" required>
        <option value="">-- Pilih Barang --</option>
        @foreach($barangs as $b)
          <option value="{{ $b->id }}" {{ old('barang_id')===$b->id?'selected':'' }}>
            {{ $b->kode_barang }} — {{ $b->nama_barang }}
          </option>
        @endforeach
      </select>
      @error('barang_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
      <label class="form-label">Jumlah yang Rusak <span class="text-danger">*</span></label>
      <input type="number" name="jumlah_rusak" class="form-control"
             value="{{ old('jumlah_rusak', 1) }}" min="1" required>
      @error('jumlah_rusak')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
      <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
      <textarea name="deskripsi_kerusakan" class="form-control" rows="4"
                placeholder="Jelaskan kerusakan secara detail — lokasi, tingkat kerusakan, dll." required>{{ old('deskripsi_kerusakan') }}</textarea>
      @error('deskripsi_kerusakan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
      <label class="form-label">Foto Kerusakan</label>
      <input type="file" name="foto" class="form-control" accept="image/*">
      <div class="text-muted small mt-1">Opsional. Format: JPG/PNG, max 2MB</div>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-send"></i> Kirim Laporan
  </button>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">Batal</a>
</div>

</form>
@endsection