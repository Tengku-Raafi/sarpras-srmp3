@extends('layouts.app')
@section('title','Edit Pengadaan')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Pengadaan</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $pengadaan->kode_pengadaan }}</strong></p>
  </div>
  <a href="{{ route('pengadaan.show', $pengadaan->id) }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('pengadaan.update', $pengadaan->id) }}" id="form-pengadaan-edit">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-cart-plus me-2" style="color:var(--primary)"></i>Informasi Pengadaan
  </div>
  <div class="row g-3">

    {{-- Kode readonly --}}
    <div class="col-md-3">
      <label class="form-label">Kode</label>
      <input type="text" class="form-control" value="{{ $pengadaan->kode_pengadaan }}"
             disabled style="background:#F9FAFB;color:#6B7280">
    </div>

    {{-- Mitra --}}
    <div class="col-md-4">
      <label class="form-label">Kategori / Mitra <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('kategori_id') ? 'has-error' : '' }}" id="cd-mitra">
        <input type="hidden" name="kategori_id" id="cd-mitra-val" value="{{ old('kategori_id', $pengadaan->kategori_id) }}">
        <div class="cd-trigger" id="cd-mitra-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-mitra-display" class="cd-selected">
            {{ $kategoris->firstWhere('id', old('kategori_id', $pengadaan->kategori_id))?->nama_kategori ?? '-- Pilih Mitra --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-mitra-menu" role="listbox">
          <div class="cd-menu-header">Mitra Penyalur</div>
          @foreach($kategoris as $k)
            <div class="cd-option {{ old('kategori_id', $pengadaan->kategori_id) == $k->id ? 'selected' : '' }}"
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

    {{-- Gudang Asal (opsional — barang yang tidak disimpan di gudang manapun tetap bisa diajukan) --}}
    <div class="col-md-4">
      @php $curGudangId = old('gudang_asal_id', $pengadaan->gudang_asal_id); @endphp
      <label class="form-label">Gudang Asal</label>
      <div class="cd-wrap {{ $errors->has('gudang_asal_id') ? 'has-error' : '' }}" id="cd-gudang">
        <input type="hidden" name="gudang_asal_id" id="cd-gudang-val" value="{{ $curGudangId }}">
        <div class="cd-trigger" id="cd-gudang-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-gudang-display" class="cd-selected">
            @if($curGudangId)
              {{ $gudangs->firstWhere('id', $curGudangId)?->nama_gudang ?? '-- Pilih Gudang --' }}
            @else
              Tanpa Gudang (Stok Langsung)
            @endif
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-gudang-menu" role="listbox">
          <div class="cd-menu-header">Gudang Asal (Opsional)</div>
          <div class="cd-option {{ !$curGudangId ? 'selected' : '' }}"
               data-val="" data-label="Tanpa Gudang (Stok Langsung)" role="option">
            <i class="bi bi-slash-circle" style="color:#9CA3AF;font-size:15px;opacity:.7"></i>
            <span>Tanpa Gudang (Stok Langsung)</span>
            <span class="cd-check">✓</span>
          </div>
          @foreach($gudangs as $g)
            <div class="cd-option {{ $curGudangId == $g->id ? 'selected' : '' }}"
                 data-val="{{ $g->id }}" data-label="{{ $g->nama_gudang }}" role="option">
              <i class="bi bi-building" style="color:#1B2E4A;font-size:15px;opacity:.7"></i>
              <span>{{ $g->nama_gudang }}</span>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('gudang_asal_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Barang (native select, diisi via AJAX) --}}
    <div class="col-md-5">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <select name="barang_id" id="barang_id" class="form-select" required onchange="setStok(this)">
        @foreach($barangs as $b)
          <option value="{{ $b->id }}" data-stok="{{ $b->jumlah }}"
            {{ old('barang_id', $pengadaan->barang_id) == $b->id ? 'selected' : '' }}>
            {{ $b->kode_barang }} — {{ $b->nama_barang }}
          </option>
        @endforeach
      </select>
      <div id="stokInfo" style="font-size:12px;color:var(--text-muted);margin-top:4px"></div>
      @error('barang_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Ruangan --}}
    <div class="col-md-6">
      <label class="form-label">Ruangan Tujuan <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('ruangan_id') ? 'has-error' : '' }}" id="cd-ruangan">
        <input type="hidden" name="ruangan_id" id="cd-ruangan-val" value="{{ old('ruangan_id', $pengadaan->ruangan_id) }}">
        <div class="cd-trigger" id="cd-ruangan-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-ruangan-display" class="cd-selected">
            {{ $ruangans->firstWhere('id', old('ruangan_id', $pengadaan->ruangan_id))?->nama_ruangan ?? '-- Pilih Ruangan --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-ruangan-menu" role="listbox">
          <div class="cd-menu-header">Ruangan Tujuan</div>
          @foreach($ruangans as $r)
            <div class="cd-option {{ old('ruangan_id', $pengadaan->ruangan_id) == $r->id ? 'selected' : '' }}"
                 data-val="{{ $r->id }}" data-label="{{ $r->nama_ruangan }}" role="option">
              <i class="bi bi-door-open" style="color:#1B2E4A;font-size:15px;opacity:.7"></i>
              <div>
                <div>{{ $r->nama_ruangan }}</div>
                <div class="cd-sub">{{ $r->kode_ruangan }} &mdash; {{ ucfirst($r->jenis) }}</div>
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
      <label class="form-label">Jumlah Diambil <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" id="jumlah" class="form-control"
             value="{{ old('jumlah', $pengadaan->jumlah) }}" min="1" required>
      @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Tanggal --}}
    <div class="col-md-3">
      <label class="form-label">Tanggal Pengadaan <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_pengadaan" id="tanggal_pengadaan" class="form-control"
               value="{{ old('tanggal_pengadaan', $pengadaan->tanggal_pengadaan?->format('Y-m-d')) }}"
               placeholder="Pilih tanggal" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
    </div>

    {{-- Keterangan --}}
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $pengadaan->keterangan) }}</textarea>
    </div>

  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('pengadaan.show', $pengadaan->id) }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
flatpickr('#tanggal_pengadaan', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_pengadaan', $pengadaan->tanggal_pengadaan?->format('Y-m-d')) }}',
  disableMobile: true,
});

initDropdown('cd-ruangan-trigger', 'cd-ruangan-menu', 'cd-ruangan-display', 'cd-ruangan-val');

// Mitra dengan side effect loadBarang
(function() {
  const trigger = document.getElementById('cd-mitra-trigger');
  const menu    = document.getElementById('cd-mitra-menu');
  const display = document.getElementById('cd-mitra-display');
  const val     = document.getElementById('cd-mitra-val');
  if (!trigger || !menu) return;
  const opts = menu.querySelectorAll('.cd-option');
  trigger.addEventListener('click', () => {
    const isOpen = menu.classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) { menu.classList.add('open'); trigger.classList.add('open'); }
  });
  opts.forEach(opt => {
    opt.addEventListener('click', () => {
      opts.forEach(o => o.classList.remove('selected'));
      opt.classList.add('selected');
      display.textContent = opt.dataset.label;
      display.className   = 'cd-selected';
      val.value           = opt.dataset.val;
      menu.classList.remove('open');
      trigger.classList.remove('open');
      loadBarang(opt.dataset.val, document.getElementById('cd-gudang-val').value);
    });
  });
})();

// Gudang dengan side effect loadBarang (sama seperti Mitra)
(function() {
  const trigger = document.getElementById('cd-gudang-trigger');
  const menu    = document.getElementById('cd-gudang-menu');
  const display = document.getElementById('cd-gudang-display');
  const val     = document.getElementById('cd-gudang-val');
  if (!trigger || !menu) return;
  const opts = menu.querySelectorAll('.cd-option');
  trigger.addEventListener('click', () => {
    const isOpen = menu.classList.contains('open');
    closeAllDropdowns();
    if (!isOpen) { menu.classList.add('open'); trigger.classList.add('open'); }
  });
  opts.forEach(opt => {
    opt.addEventListener('click', () => {
      opts.forEach(o => o.classList.remove('selected'));
      opt.classList.add('selected');
      display.textContent = opt.dataset.label;
      display.className   = 'cd-selected';
      val.value           = opt.dataset.val;
      menu.classList.remove('open');
      trigger.classList.remove('open');
      loadBarang(document.getElementById('cd-mitra-val').value, opt.dataset.val);
    });
  });
})();

async function loadBarang(kategoriId, gudangId, selectedId = null) {
  const select   = document.getElementById('barang_id');
  const stokInfo = document.getElementById('stokInfo');
  select.innerHTML = '<option value="">Memuat...</option>';
  stokInfo.textContent = '';
  if (!kategoriId) { select.innerHTML = '<option value="">-- Pilih mitra dulu --</option>'; return; }
  const gudangParam = gudangId || 'none';
  const res  = await fetch(`/pengadaan/barang-by-kategori/${kategoriId}/${gudangParam}`);
  const data = await res.json();
  if (data.length === 0) { select.innerHTML = '<option value="">Tidak ada stok nganggur untuk kombinasi ini</option>'; return; }
  select.innerHTML = '<option value="">-- Pilih Barang --</option>' +
    data.map(b => `<option value="${b.id}" data-stok="${b.jumlah}">${b.kode_barang} — ${b.nama_barang} (${b.jumlah} tersedia)</option>`).join('');
  const target = selectedId || '{{ old('barang_id', $pengadaan->barang_id) }}';
  if (target) { select.value = target; setStok(select); }
}

function setStok(select) {
  const opt   = select.options[select.selectedIndex];
  const stok  = opt ? opt.dataset.stok : null;
  const info  = document.getElementById('stokInfo');
  const input = document.getElementById('jumlah');
  if (stok) { info.innerHTML = `<i class="bi bi-box-seam me-1"></i>Stok tersedia: <strong>${stok}</strong>`; input.max = stok; }
  else { info.textContent = ''; input.removeAttribute('max'); }
}

document.addEventListener('DOMContentLoaded', () => {
  const kategoriId = document.getElementById('cd-mitra-val').value;
  const gudangId   = document.getElementById('cd-gudang-val').value;
  if (kategoriId) loadBarang(kategoriId, gudangId);
  else {
    const barangSelect = document.getElementById('barang_id');
    if (barangSelect.value) setStok(barangSelect);
  }
});
</script>
@endpush

@endsection