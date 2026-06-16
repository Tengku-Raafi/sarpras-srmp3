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
      <div class="cd-wrap" id="cd-barang">
        <input type="hidden" name="barang_id" id="cd-barang-val" value="{{ old('barang_id', $laporan->barang_id) }}">
        <div class="cd-trigger" id="cd-barang-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-barang-display" class="cd-selected">
            {{ $barangs->firstWhere('id', old('barang_id', $laporan->barang_id))?->nama_barang ?? '-- Pilih Barang --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-barang-menu" role="listbox">
          <div class="cd-menu-header">Pilih Barang</div>
          @foreach($barangs as $b)
            <div class="cd-option {{ old('barang_id', $laporan->barang_id) == $b->id ? 'selected' : '' }}"
                 data-val="{{ $b->id }}" data-label="{{ $b->nama_barang }}" role="option">
              <i class="bi bi-box-seam" style="color:#1B2E4A;font-size:14px;opacity:.7"></i>
              <div>
                <div>{{ $b->nama_barang }}</div>
                <div class="cd-sub">{{ $b->kode_barang }}</div>
              </div>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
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
        <div class="foto-laporan-wrap">
          <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}"
               class="foto-laporan-img" alt="Foto saat ini">
        </div>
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

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-barang-trigger', 'cd-barang-menu', 'cd-barang-display', 'cd-barang-val');
</script>
@endpush

@endsection