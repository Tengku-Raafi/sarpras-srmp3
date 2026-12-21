@extends('layouts.app')
@section('title','Tambah Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Ruangan</h1>
    <p class="page-subtitle">Isi data ruangan yang akan ditambahkan</p>
  </div>
</div>

<form method="POST" action="{{ route('ruangan.store') }}" id="form-ruangan">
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
      <label class="form-label">Bangunan</label>
      <input type="text" name="bangunan" class="form-control" list="saran-bangunan" autocomplete="off"
             value="{{ old('bangunan') }}" placeholder="Contoh: Asrama Puri 1" maxlength="100">
      <datalist id="saran-bangunan">
        @foreach(\App\Models\Ruangan::daftarBangunan() as $b)<option value="{{ $b }}">@endforeach
      </datalist>
    </div>

    <div class="col-md-4">
      <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="nama_ruangan" class="form-control"
             value="{{ old('nama_ruangan') }}" placeholder="Contoh: Kelas A2" required>
      @error('nama_ruangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
      <label class="form-label">Jenis <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('jenis') ? 'has-error' : '' }}" id="cd-jenis">
        <input type="hidden" name="jenis" id="cd-jenis-val" value="{{ old('jenis', 'sekolah') }}">
        <div class="cd-trigger" id="cd-jenis-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-jenis-display" class="cd-selected">
            {{ \App\Models\Ruangan::JENIS[old('jenis', 'sekolah')] ?? 'Sekolah' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-jenis-menu" role="listbox">
          <div class="cd-menu-header">Jenis Ruangan</div>
          <div class="cd-option {{ old('jenis', 'sekolah') === 'sekolah' ? 'selected' : '' }}"
               data-val="sekolah" data-label="Sekolah" role="option">
            <i class="bi bi-mortarboard" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Sekolah</div><div class="cd-sub">Kelas, lab, ruang guru, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('jenis') === 'asrama' ? 'selected' : '' }}"
               data-val="asrama" data-label="Asrama" role="option">
            <i class="bi bi-house-door" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Asrama</div><div class="cd-sub">Kamar, aula asrama, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ old('jenis') === 'area_luar' ? 'selected' : '' }}"
               data-val="area_luar" data-label="Area Luar" role="option">
            <i class="bi bi-tree" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Area Luar</div><div class="cd-sub">Halaman, tandon, jemuran, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
        </div>
      </div>
      @error('jenis')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-jenis-trigger', 'cd-jenis-menu', 'cd-jenis-display', 'cd-jenis-val');
</script>
@endpush

@endsection