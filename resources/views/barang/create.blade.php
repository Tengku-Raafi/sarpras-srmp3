@extends('layouts.app')
@section('title','Tambah Barang')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Barang{{ $kategoriAktif ? ' — '.$kategoriAktif->nama_kategori : '' }}</h1>
    <p class="page-subtitle">Isi data barang yang masuk ke inventaris sarpras</p>
  </div>
  <a href="{{ route('barang.index', array_filter(['kategori'=>request('kategori')])) }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('barang.store') }}" id="form-barang">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>Informasi Dasar
  </div>
  <div class="row g-3">

    {{-- Nama Barang --}}
    <div class="col-md-6">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <input type="text" name="nama_barang" class="form-control"
             value="{{ old('nama_barang') }}" placeholder="Contoh: Meja Belajar Siswa" required>
      @error('nama_barang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Mitra Penyalur --}}
    <div class="col-md-6">
      <label class="form-label">Mitra Penyalur <span class="text-danger">*</span></label>
      @if($kategoriAktif)
        <div class="cd-wrap">
          <div class="cd-trigger cd-locked">
            <span class="cd-selected">{{ $kategoriAktif->nama_kategori }}</span>
            <i class="bi bi-lock" style="color:#9CA3AF;font-size:14px"></i>
          </div>
        </div>
        <input type="hidden" name="kategori_id" value="{{ $kategoriAktif->id }}">
      @else
        <div class="cd-wrap {{ $errors->has('kategori_id') ? 'has-error' : '' }}" id="cd-mitra">
          <input type="hidden" name="kategori_id" id="cd-mitra-val" value="{{ old('kategori_id') }}">
          <div class="cd-trigger" id="cd-mitra-trigger" tabindex="0" role="combobox" aria-expanded="false">
            <span id="cd-mitra-display" class="{{ old('kategori_id') ? 'cd-selected' : 'cd-placeholder' }}">
              @if(old('kategori_id'))
                {{ $kategoris->firstWhere('id', old('kategori_id'))?->nama_kategori ?? '-- Pilih Mitra --' }}
              @else
                -- Pilih Mitra --
              @endif
            </span>
            <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
          </div>
          <div class="cd-menu" id="cd-mitra-menu" role="listbox">
            <div class="cd-menu-header">Mitra Penyalur</div>
            @foreach($kategoris as $k)
              <div class="cd-option {{ old('kategori_id') == $k->id ? 'selected' : '' }}"
                   data-val="{{ $k->id }}" data-label="{{ $k->nama_kategori }}" role="option">
                <i class="bi bi-building" style="color:#1B2E4A;font-size:15px;opacity:.7"></i>
                <span>{{ $k->nama_kategori }}</span>
                <span class="cd-check">✓</span>
              </div>
            @endforeach
          </div>
        </div>
        @error('kategori_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      @endif
    </div>

    {{-- Jumlah --}}
    <div class="col-md-4">
      <label class="form-label">Jumlah <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" class="form-control"
             value="{{ old('jumlah', 1) }}" min="1" required>
      @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Kondisi --}}
    <div class="col-md-4">
      <label class="form-label">Kondisi <span class="text-danger">*</span></label>
      @php $kondisiLabels = ['baik'=>'Baik','perlu_perbaikan'=>'Perlu Perbaikan','rusak'=>'Rusak']; @endphp
      <div class="cd-wrap {{ $errors->has('kondisi') ? 'has-error' : '' }}" id="cd-kondisi">
        <input type="hidden" name="kondisi" id="cd-kondisi-val" value="{{ old('kondisi') }}">
        <div class="cd-trigger" id="cd-kondisi-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-kondisi-display" class="{{ old('kondisi') ? 'cd-selected' : 'cd-placeholder' }}">
            {{ old('kondisi') ? ($kondisiLabels[old('kondisi')] ?? '-- Pilih Kondisi --') : '-- Pilih Kondisi --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-kondisi-menu" role="listbox">
          <div class="cd-menu-header">Kondisi Barang</div>
          <div class="cd-option {{ old('kondisi')==='baik' ? 'selected' : '' }}"
               data-val="baik" data-label="Baik" role="option">
            <span class="cd-dot" style="background:#16A34A"></span>
            <div><div>Baik</div><div class="cd-sub">Barang dalam kondisi prima</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('kondisi')==='perlu_perbaikan' ? 'selected' : '' }}"
               data-val="perlu_perbaikan" data-label="Perlu Perbaikan" role="option">
            <span class="cd-dot" style="background:#D97706"></span>
            <div><div>Perlu Perbaikan</div><div class="cd-sub">Masih bisa digunakan, perlu dicek</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('kondisi')==='rusak' ? 'selected' : '' }}"
               data-val="rusak" data-label="Rusak" role="option">
            <span class="cd-dot" style="background:#DC2626"></span>
            <div><div>Rusak</div><div class="cd-sub">Tidak bisa digunakan</div></div>
            <span class="cd-check">✓</span>
          </div>
        </div>
      </div>
      @error('kondisi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Tanggal Masuk --}}
    <div class="col-md-4">
      <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_masuk" id="tanggal_masuk" class="form-control"
               value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
               placeholder="Pilih tanggal" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
      @error('tanggal_masuk')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
             value="{{ old('harga_satuan') }}" placeholder="Contoh: 500000" min="0">
    </div>
    <div class="col-md-6">
      <label class="form-label">Merek</label>
      <input type="text" name="merek" class="form-control"
             value="{{ old('merek') }}" placeholder="Contoh: Epson, Canon">
    </div>
    <div class="col-md-6">
      <label class="form-label">Nomor Seri</label>
      <input type="text" name="nomor_seri" class="form-control"
             value="{{ old('nomor_seri') }}" placeholder="Serial number barang">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3"
                placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Barang
  </button>
  <a href="{{ route('barang.index', array_filter(['kategori'=>request('kategori')])) }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
flatpickr('#tanggal_masuk', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_masuk', date('Y-m-d')) }}',
  disableMobile: true,
});
initDropdown('cd-mitra-trigger', 'cd-mitra-menu', 'cd-mitra-display', 'cd-mitra-val');
initDropdown('cd-kondisi-trigger', 'cd-kondisi-menu', 'cd-kondisi-display', 'cd-kondisi-val');
validateDropdownsOnSubmit('form-barang', ['cd-mitra-val', 'cd-kondisi-val']);
</script>
@endpush

@endsection