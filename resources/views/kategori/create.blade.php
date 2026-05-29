@extends('layouts.app')
@section('title','Tambah Kategori')
@section('content')
<div class="page-header flex items-center justify-between">
  <div><h1 class="page-title">Tambah Kategori</h1></div>
  <a href="{{ route('kategori.index') }}" class="btn btn-outline">← Kembali</a>
</div>
<div class="form-card" style="max-width:520px">
  <form method="POST" action="{{ route('kategori.store') }}">
    @csrf
    <div class="form-group" style="margin-bottom:12px">
      <label class="form-label required">Nama Kategori</label>
      <input type="text" name="nama_kategori" class="form-input" value="{{ old('nama_kategori') }}" required>
      @error('nama_kategori')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group" style="margin-bottom:16px">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-textarea form-input">{{ old('deskripsi') }}</textarea>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
@endsection
