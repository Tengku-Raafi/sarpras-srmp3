@extends('layouts.app')
@section('title','Edit Kategori')
@section('content')
<div class="page-header flex items-center justify-between">
  <div><h1 class="page-title">Edit Kategori</h1></div>
  <a href="{{ route('kategori.index') }}" class="btn btn-outline">← Kembali</a>
</div>
<div class="form-card" style="max-width:520px">
  <form method="POST" action="{{ route('kategori.update',$kategori->id) }}">
    @csrf @method('PUT')
    <div class="form-group" style="margin-bottom:12px">
      <label class="form-label required">Nama Kategori</label>
      <input type="text" name="nama_kategori" class="form-input" value="{{ old('nama_kategori',$kategori->nama_kategori) }}" required>
    </div>
    <div class="form-group" style="margin-bottom:16px">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-textarea form-input">{{ old('deskripsi',$kategori->deskripsi) }}</textarea>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Perbarui</button>
      <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
@endsection
