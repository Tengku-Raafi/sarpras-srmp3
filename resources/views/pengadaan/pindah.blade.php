@extends('layouts.app')
@section('title','Perpindahan Barang')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Perpindahan Barang</h1>
    <p class="page-subtitle">{{ $p->kode_pengadaan }} — pindahkan unit ke ruangan atau area luar lain</p>
  </div>
</div>

<form method="POST" action="{{ route('pengadaan.pindah.store', $p->id) }}" id="form-pindah">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Barang yang dipindahkan
  </div>
  <div class="row g-3">
    <div class="col-md-5">
      <label class="form-label">Nama Barang</label>
      <input type="text" class="form-control" value="{{ $p->nama_barang }}" disabled>
    </div>
    <div class="col-md-4">
      <label class="form-label">Ruangan Saat Ini</label>
      <input type="text" class="form-control" value="{{ $p->ruangan->nama_ruangan ?? '-' }} ({{ $p->ruangan->jenis_label ?? '-' }})" disabled>
    </div>
    <div class="col-md-3">
      <label class="form-label">Unit di Ruangan Ini</label>
      <input type="text" class="form-control" value="{{ $maks }} unit" disabled>
    </div>
  </div>
</div>

<div class="form-card anim anim-3 mt-3">
  <div class="form-section-title">
    <i class="bi bi-arrow-left-right me-2" style="color:var(--primary)"></i>Pindah ke
  </div>
  <div class="row g-3">

    {{-- Ruangan Tujuan --}}
    <div class="col-md-6">
      <label class="form-label">Ruangan Tujuan <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('ruangan_id') ? 'has-error' : '' }}" id="cd-ruangan">
        <input type="hidden" name="ruangan_id" id="cd-ruangan-val" value="{{ old('ruangan_id') }}">
        <div class="cd-trigger" id="cd-ruangan-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-ruangan-display" class="{{ old('ruangan_id') ? 'cd-selected' : 'cd-placeholder' }}">
            @if(old('ruangan_id'))
              {{ $ruangans->firstWhere('id', old('ruangan_id'))?->nama_ruangan ?? '-- Pilih Ruangan --' }}
            @else
              -- Pilih Ruangan --
            @endif
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-ruangan-menu" role="listbox">
          <div class="cd-menu-header">Ruangan Tujuan</div>
          @foreach($ruangans as $r)
            <div class="cd-option {{ old('ruangan_id') == $r->id ? 'selected' : '' }}"
                 data-val="{{ $r->id }}" data-label="{{ $r->nama_ruangan }}" role="option">
              <i class="bi {{ $r->jenis === 'area_luar' ? 'bi-tree' : 'bi-door-open' }}" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
              <div>
                <div>{{ $r->nama_ruangan }}</div>
                <div class="cd-sub">{{ $r->kode_ruangan }} &mdash; {{ $r->jenis_label }}</div>
              </div>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('ruangan_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Jumlah --}}
    <div class="col-md-3">
      <label class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $maks) }}" min="1" max="{{ $maks }}" required>
      <div class="form-text" style="font-size:12px;color:var(--text-muted)">Maksimal {{ $maks }} unit.</div>
      @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Tanggal --}}
    <div class="col-md-3">
      <label class="form-label">Tanggal Pindah <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_pindah" id="tanggal_pindah" class="form-control"
               value="{{ old('tanggal_pindah', date('Y-m-d')) }}" placeholder="Pilih tanggal" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
      @error('tanggal_pindah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Keterangan --}}
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3" maxlength="500"
                placeholder="Alasan / catatan perpindahan (opsional)...">{{ old('keterangan') }}</textarea>
      @error('keterangan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
      <div style="background:#F5F3FF;border:1px solid #DDD6FE;color:#5B21B6;border-radius:10px;padding:10px 14px;font-size:13px">
        <i class="bi bi-info-circle me-1"></i>
        Unit langsung berpindah ke ruangan tujuan, <strong>stok tidak berubah</strong>. DBR/DBL ruangan lama berkurang dan
        ruangan tujuan bertambah. Kalau hanya sebagian unit yang dipindah, dibuat satu catatan pengadaan baru untuk ruangan tujuan.
        Cetak ulang label jika nama ruangan tertera di label.
      </div>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-arrow-left-right"></i> Pindahkan
  </button>
  <a href="{{ route('pengadaan.index') }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/l10n/id.js') }}"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
flatpickr('#tanggal_pindah', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_pindah', date('Y-m-d')) }}',
  disableMobile: true,
});
initDropdown('cd-ruangan-trigger', 'cd-ruangan-menu', 'cd-ruangan-display', 'cd-ruangan-val');
validateDropdownsOnSubmit('form-pindah', ['cd-ruangan-val']);
</script>
@endpush

@endsection
