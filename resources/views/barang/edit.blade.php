@extends('layouts.app')
@section('title','Edit Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Barang</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $barang->nama_barang }}</strong></p>
  </div>
  <a href="{{ route('barang.show', $barang->id) }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('barang.update', $barang->id) }}">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>Informasi Dasar
  </div>
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label">Kode Barang</label>
      <input type="text" class="form-control" value="{{ $barang->kode_barang }}" disabled
             style="background:#F9FAFB;color:#6B7280">
    </div>
    <div class="col-md-5">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <input type="text" name="nama_barang" class="form-control"
             value="{{ old('nama_barang', $barang->nama_barang) }}" required>
      @error('nama_barang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Mitra Penyalur <span class="text-danger">*</span></label>
      <select name="kategori_id" class="form-select" required>
        @foreach($kategoris as $k)
          <option value="{{ $k->id }}" {{ old('kategori_id',$barang->kategori_id)==$k->id?'selected':'' }}>
            {{ $k->nama_kategori }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Jumlah <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" class="form-control"
             value="{{ old('jumlah', $barang->jumlah) }}" min="1" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Kondisi <span class="text-danger">*</span></label>
      <select name="kondisi" class="form-select" required>
        <option value="baik"            {{ old('kondisi',$barang->kondisi)==='baik'?'selected':'' }}>Baik</option>
        <option value="perlu_perbaikan" {{ old('kondisi',$barang->kondisi)==='perlu_perbaikan'?'selected':'' }}>Perlu Perbaikan</option>
        <option value="rusak"           {{ old('kondisi',$barang->kondisi)==='rusak'?'selected':'' }}>Rusak</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" class="form-control"
             value="{{ old('tanggal_masuk', $barang->tanggal_masuk?->format('Y-m-d')) }}">
    </div>
  </div>
</div>

<div class="form-card anim anim-3" style="margin-top:16px">
  <div class="form-section-title">
    <i class="bi bi-tags me-2" style="color:var(--primary)"></i>Detail Tambahan
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Harga Satuan (Rp)</label>
      <input type="number" name="harga_satuan" class="form-control"
             value="{{ old('harga_satuan', $barang->harga_satuan) }}" min="0">
    </div>
    <div class="col-md-6">
      <label class="form-label">Merek</label>
      <input type="text" name="merek" class="form-control" value="{{ old('merek', $barang->merek) }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Nomor Seri</label>
      <input type="text" name="nomor_seri" class="form-control" value="{{ old('nomor_seri', $barang->nomor_seri) }}">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('barang.show', $barang->id) }}" class="btn-outline-custom">Batal</a>
</div>
</form>
@endsection