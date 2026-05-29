@extends('layouts.app')
@section('title','Tambah Barang')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
.flatpickr-calendar {
  font-family: 'Nunito', sans-serif !important;
  border-radius: 20px !important;
  border: 1.5px solid #E5E7EB !important;
  box-shadow: 0 16px 48px rgba(27,46,74,.14), 0 2px 8px rgba(0,0,0,.06) !important;
  width: 320px !important;
  padding: 0 !important;
  overflow: hidden;
  background: #ffffff !important;
}
.flatpickr-calendar.arrowTop:before,
.flatpickr-calendar.arrowTop:after { display: none !important; }
.flatpickr-months { background: linear-gradient(135deg, #1B2E4A 0%, #2E5090 100%) !important; padding: 16px 12px 14px !important; align-items: center; }
.flatpickr-month { background: transparent !important; height: 32px !important; color: white !important; fill: white !important; }
.flatpickr-current-month { font-size: 15px !important; font-weight: 800 !important; color: white !important; padding-top: 2px !important; width: 100% !important; left: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; gap: 6px !important; }
.flatpickr-current-month .cur-month { font-weight: 800 !important; color: white !important; font-family: 'Nunito', sans-serif !important; letter-spacing: .3px; }
.flatpickr-current-month .flatpickr-monthDropdown-months { background: transparent !important; color: white !important; font-family: 'Nunito', sans-serif !important; font-weight: 800 !important; font-size: 15px !important; border: none !important; outline: none !important; cursor: pointer; -webkit-appearance: none; appearance: none; padding: 0; }
.flatpickr-current-month .flatpickr-monthDropdown-months option { background: #1B2E4A !important; color: white !important; }
.flatpickr-current-month input.cur-year { color: white !important; font-family: 'Nunito', sans-serif !important; font-weight: 800 !important; font-size: 15px !important; border: none !important; background: transparent !important; padding: 0 2px !important; width: 52px !important; }
.flatpickr-current-month input.cur-year:focus { outline: none !important; }
.numInputWrapper span { display: none !important; }
.flatpickr-prev-month, .flatpickr-next-month { top: 14px !important; padding: 6px 12px !important; color: rgba(255,255,255,.65) !important; fill: rgba(255,255,255,.65) !important; transition: all .15s !important; }
.flatpickr-prev-month:hover, .flatpickr-next-month:hover { color: white !important; fill: white !important; background: rgba(255,255,255,.12) !important; border-radius: 8px !important; }
.flatpickr-prev-month svg, .flatpickr-next-month svg { fill: inherit !important; width: 13px; height: 13px; }
.flatpickr-weekdays { background: white !important; padding: 12px 12px 4px !important; border-bottom: 1px solid #F3F4F6 !important; }
span.flatpickr-weekday { font-family: 'Nunito', sans-serif !important; font-size: 10px !important; font-weight: 700 !important; color: #C0392B !important; letter-spacing: .8px !important; text-transform: uppercase !important; background: transparent !important; }
.flatpickr-days { width: 320px !important; }
.dayContainer { width: 320px !important; min-width: 320px !important; max-width: 320px !important; padding: 10px 12px 14px !important; gap: 0 !important; }
.flatpickr-day { font-family: 'Nunito', sans-serif !important; font-size: 13px !important; font-weight: 600 !important; color: #374151 !important; border-radius: 10px !important; border: none !important; height: 38px !important; line-height: 38px !important; max-width: 38px !important; margin: 2px !important; transition: background .12s, color .12s, transform .1s !important; background: transparent !important; }
.flatpickr-day:hover:not(.flatpickr-disabled):not(.selected):not(.today) { background: #F5F6FA !important; color: #1B2E4A !important; border: none !important; transform: scale(1.08) !important; }
.flatpickr-day.today { background: #FDECEA !important; color: #C0392B !important; font-weight: 800 !important; border: none !important; }
.flatpickr-day.today:hover { background: #FDECEA !important; transform: scale(1.08) !important; }
.flatpickr-day.selected, .flatpickr-day.selected:hover { background: linear-gradient(135deg, #C0392B, #E74C3C) !important; border: none !important; color: white !important; font-weight: 800 !important; box-shadow: 0 4px 12px rgba(192,57,43,.35) !important; transform: scale(1.1) !important; }
.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover { color: #E5E7EB !important; background: transparent !important; cursor: not-allowed !important; transform: none !important; }
.flatpickr-day.prevMonthDay, .flatpickr-day.nextMonthDay { color: #D1D5DB !important; background: transparent !important; }
.date-input-wrap { position: relative; }
.date-input-wrap .form-control { padding-right: 42px; cursor: pointer; caret-color: transparent; font-weight: 600; }
.date-input-wrap .form-control:focus { border-color: #C0392B !important; box-shadow: 0 0 0 3px rgba(192,57,43,.1) !important; }
.date-input-wrap .cal-icon { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); color: #C0392B; font-size: 15px; pointer-events: none; opacity: .8; }
</style>
@endpush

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

<form method="POST" action="{{ route('barang.store') }}">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>Informasi Dasar
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <input type="text" name="nama_barang" class="form-control"
             value="{{ old('nama_barang') }}" placeholder="Contoh: Meja Belajar Siswa" required>
      @error('nama_barang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label class="form-label">Mitra Penyalur <span class="text-danger">*</span></label>
      <select name="kategori_id" class="form-select" required
              {{ $kategoriAktif ? 'disabled' : '' }}>
        <option value="">-- Pilih Mitra --</option>
        @foreach($kategoris as $k)
          <option value="{{ $k->id }}"
            {{ old('kategori_id', $kategoriAktif?->id) == $k->id ? 'selected' : '' }}>
            {{ $k->nama_kategori }}
          </option>
        @endforeach
      </select>
      @if($kategoriAktif)
        <input type="hidden" name="kategori_id" value="{{ $kategoriAktif->id }}">
      @endif
      @error('kategori_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Jumlah <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" class="form-control"
             value="{{ old('jumlah', 1) }}" min="1" required>
      @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label">Kondisi <span class="text-danger">*</span></label>
      <select name="kondisi" class="form-select" required>
        <option value="">-- Pilih Kondisi --</option>
        <option value="baik"            {{ old('kondisi')==='baik'?'selected':'' }}>Baik</option>
        <option value="perlu_perbaikan" {{ old('kondisi')==='perlu_perbaikan'?'selected':'' }}>Perlu Perbaikan</option>
        <option value="rusak"           {{ old('kondisi')==='rusak'?'selected':'' }}>Rusak</option>
      </select>
      @error('kondisi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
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
<script>
flatpickr('#tanggal_masuk', {
  locale       : 'id',
  dateFormat   : 'Y-m-d',
  defaultDate  : '{{ old('tanggal_masuk', date('Y-m-d')) }}',
  disableMobile: true,
});
</script>
@endpush

@endsection