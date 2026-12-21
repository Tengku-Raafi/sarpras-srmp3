@extends('layouts.app')
@section('title','Edit Ruangan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Ruangan</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $ruangan->nama_ruangan }}</strong></p>
  </div>
</div>

<form method="POST" action="{{ route('ruangan.update', $ruangan->id) }}" id="form-ruangan-edit">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-building me-2" style="color:var(--primary)"></i>Informasi Ruangan
  </div>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="kode_ruangan" class="form-control"
             value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}" required>
      @error('kode_ruangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
      <label class="form-label">Bangunan</label>
      <input type="text" name="bangunan" class="form-control" list="saran-bangunan" autocomplete="off"
             value="{{ old('bangunan', $ruangan->bangunan) }}" placeholder="Contoh: Asrama Puri 1" maxlength="100">
      <datalist id="saran-bangunan">
        @foreach(\App\Models\Ruangan::daftarBangunan() as $b)<option value="{{ $b }}">@endforeach
      </datalist>
    </div>

    <div class="col-md-4">
      <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
      <input type="text" name="nama_ruangan" class="form-control"
             value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Jenis <span class="text-danger">*</span></label>
      @php $jenisAktif = old('jenis', $ruangan->jenis); @endphp
      <div class="cd-wrap" id="cd-jenis">
        <input type="hidden" name="jenis" id="cd-jenis-val" value="{{ $jenisAktif }}">
        <div class="cd-trigger" id="cd-jenis-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-jenis-display" class="cd-selected">
            {{ \App\Models\Ruangan::JENIS[$jenisAktif] ?? 'Sekolah' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-jenis-menu" role="listbox">
          <div class="cd-menu-header">Jenis Ruangan</div>
          <div class="cd-option {{ $jenisAktif === 'sekolah' ? 'selected' : '' }}"
               data-val="sekolah" data-label="Sekolah" role="option">
            <i class="bi bi-mortarboard" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Sekolah</div><div class="cd-sub">Kelas, lab, ruang guru, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ $jenisAktif === 'asrama' ? 'selected' : '' }}"
               data-val="asrama" data-label="Asrama" role="option">
            <i class="bi bi-house-door" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Asrama</div><div class="cd-sub">Kamar, aula asrama, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
          <div class="cd-option {{ $jenisAktif === 'area_luar' ? 'selected' : '' }}"
               data-val="area_luar" data-label="Area Luar" role="option">
            <i class="bi bi-tree" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
            <div><div>Area Luar</div><div class="cd-sub">Halaman, tandon, jemuran, dll.</div></div>
            <span class="cd-check">✓</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $ruangan->keterangan) }}</textarea>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('ruangan.show', $ruangan->id) }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
initDropdown('cd-jenis-trigger', 'cd-jenis-menu', 'cd-jenis-display', 'cd-jenis-val');
</script>
@endpush

@endsection