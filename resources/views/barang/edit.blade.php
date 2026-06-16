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

<form method="POST" action="{{ route('barang.update', $barang->id) }}" id="form-edit-barang">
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
      <div class="cd-wrap {{ $errors->has('kategori_id') ? 'has-error' : '' }}" id="cd-kategori">
        <input type="hidden" name="kategori_id" id="cd-kategori-val" value="{{ old('kategori_id', $barang->kategori_id) }}">
        <div class="cd-trigger" id="cd-kategori-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-kategori-display" class="cd-selected">
            {{ $kategoris->firstWhere('id', old('kategori_id', $barang->kategori_id))?->nama_kategori ?? '-- Pilih Mitra --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-kategori-menu" role="listbox">
          <div class="cd-menu-header">Mitra Penyalur</div>
          @foreach($kategoris as $k)
            <div class="cd-option {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}"
                 data-val="{{ $k->id }}" data-label="{{ $k->nama_kategori }}" role="option">
              <i class="bi bi-building" style="color:#1B2E4A;font-size:15px;opacity:.7"></i>
              <span>{{ $k->nama_kategori }}</span>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('kategori_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
      <label class="form-label">Jumlah <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" class="form-control"
             value="{{ old('jumlah', $barang->jumlah) }}" min="1" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Kondisi <span class="text-danger">*</span></label>
      @php $kondisiLabels = ['baik'=>'Baik','perlu_perbaikan'=>'Perlu Perbaikan','rusak'=>'Rusak']; @endphp
      <div class="cd-wrap {{ $errors->has('kondisi') ? 'has-error' : '' }}" id="cd-kondisi">
        <input type="hidden" name="kondisi" id="cd-kondisi-val" value="{{ old('kondisi', $barang->kondisi) }}">
        <div class="cd-trigger" id="cd-kondisi-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-kondisi-display" class="cd-selected">
            {{ $kondisiLabels[old('kondisi', $barang->kondisi)] ?? '-- Pilih Kondisi --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-kondisi-menu" role="listbox">
          <div class="cd-menu-header">Kondisi Barang</div>
          <div class="cd-option {{ old('kondisi', $barang->kondisi)==='baik' ? 'selected' : '' }}"
               data-val="baik" data-label="Baik" role="option">
            <span class="cd-dot" style="background:#16A34A"></span>
            <div><div>Baik</div><div class="cd-sub">Barang dalam kondisi prima</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('kondisi', $barang->kondisi)==='perlu_perbaikan' ? 'selected' : '' }}"
               data-val="perlu_perbaikan" data-label="Perlu Perbaikan" role="option">
            <span class="cd-dot" style="background:#D97706"></span>
            <div><div>Perlu Perbaikan</div><div class="cd-sub">Masih bisa digunakan, perlu dicek</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('kondisi', $barang->kondisi)==='rusak' ? 'selected' : '' }}"
               data-val="rusak" data-label="Rusak" role="option">
            <span class="cd-dot" style="background:#DC2626"></span>
            <div><div>Rusak</div><div class="cd-sub">Tidak bisa digunakan</div></div>
            <span class="cd-check">✓</span>
          </div>
        </div>
      </div>
      @error('kondisi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
      <label class="form-label">Tanggal Masuk</label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_masuk" id="tanggal_masuk" class="form-control"
               value="{{ old('tanggal_masuk', $barang->tanggal_masuk?->format('Y-m-d')) }}"
               placeholder="Pilih tanggal" readonly>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
flatpickr('#tanggal_masuk', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_masuk', $barang->tanggal_masuk?->format('Y-m-d')) }}',
  disableMobile: true,
});
initDropdown('cd-kategori-trigger', 'cd-kategori-menu', 'cd-kategori-display', 'cd-kategori-val');
initDropdown('cd-kondisi-trigger',  'cd-kondisi-menu',  'cd-kondisi-display',  'cd-kondisi-val');
</script>
@endpush

@endsection