@extends('layouts.app')
@section('title','Edit Pengadaan')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Pengadaan</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $pengadaan->kode_pengadaan }}</strong></p>
  </div>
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
             disabled style="background:var(--field-off-bg);color:var(--tx-soft)">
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
              <i class="bi bi-building" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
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
            <i class="bi bi-slash-circle" style="color:var(--text-muted);font-size:15px;opacity:.7"></i>
            <span>Tanpa Gudang (Stok Langsung)</span>
            <span class="cd-check">✓</span>
          </div>
          @foreach($gudangs as $g)
            <div class="cd-option {{ $curGudangId == $g->id ? 'selected' : '' }}"
                 data-val="{{ $g->id }}" data-label="{{ $g->nama_gudang }}" role="option">
              <i class="bi bi-building" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
              <span>{{ $g->nama_gudang }}</span>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('gudang_asal_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Barang — custom dropdown popup dengan search (sama seperti create.blade.php) --}}
    <div class="col-md-5">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <input type="hidden" name="barang_id" id="barang-val" value="{{ old('barang_id', $pengadaan->barang_id) }}">
      <div class="cd-trigger" id="barang-trig" tabindex="0"
           style="cursor:pointer;user-select:none;color:rgba(100,100,100,.4)">
        <span id="barang-disp" style="font-size:13.5px;font-weight:600">-- Pilih mitra dulu --</span>
        <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
      </div>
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
              <i class="bi bi-door-open" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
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
<script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/l10n/id.js') }}"></script>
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

// ── Dropdown Barang — popup fixed dengan search (sama seperti create.blade.php) ──
const barangTrig  = document.getElementById('barang-trig');
const barangDisp  = document.getElementById('barang-disp');
const barangVal   = document.getElementById('barang-val');
const barangArrow = barangTrig.querySelector('.cd-arrow');

const barangPopup = document.createElement('div');
barangPopup.className = 'b-popup';
barangPopup.style.cssText = 'position:fixed;z-index:99999;display:none;background:white;border:1.5px solid #EAECF0;border-radius:12px;box-shadow:0 8px 32px rgba(27,46,74,.14);overflow:hidden';
barangPopup.innerHTML = `
  <div style="padding:8px 10px;background:linear-gradient(135deg,#1B2E4A,#2E5090)">
    <div style="position:relative">
      <i class="bi bi-search" style="position:absolute;left:9px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.6);font-size:13px;pointer-events:none"></i>
      <input id="barang-srch" type="text" placeholder="Cari nama barang..."
             style="width:100%;padding:7px 10px 7px 30px;border-radius:7px;border:none;background:rgba(255,255,255,.15);color:white;font-size:13px;font-family:'Nunito',sans-serif;font-weight:600;outline:none">
    </div>
  </div>
  <div id="barang-list" style="overflow-y:auto;max-height:240px">
    <div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Pilih mitra dulu</div>
  </div>`;
document.body.appendChild(barangPopup);

const barangSrch = document.getElementById('barang-srch');
const barangList = document.getElementById('barang-list');

function positionBarang() {
  const r          = barangTrig.getBoundingClientRect();
  const spaceBelow = window.innerHeight - r.bottom - 8;
  const spaceAbove = r.top - 8;
  barangPopup.style.width = r.width + 'px';
  barangPopup.style.left  = r.left + 'px';
  if (spaceBelow >= Math.min(200, spaceAbove)) {
    barangPopup.style.top    = (r.bottom + 4) + 'px';
    barangPopup.style.bottom = 'auto';
  } else {
    barangPopup.style.bottom = (window.innerHeight - r.top + 4) + 'px';
    barangPopup.style.top    = 'auto';
  }
}

function closeBarang() {
  barangPopup.style.display = 'none';
  barangTrig.classList.remove('open');
  barangArrow.style.transform = '';
}

function openBarang() {
  closeAllDropdowns();
  positionBarang();
  barangPopup.style.display = 'block';
  barangTrig.classList.add('open');
  barangArrow.style.transform = 'rotate(180deg)';
  setTimeout(() => barangSrch.focus(), 40);
}

// Daftarkan closeBarang ke _closeMenu supaya closeAllDropdowns() di
// custom-dropdown.js bisa ikut menutup popup Barang ini juga.
barangTrig._closeMenu = closeBarang;

barangTrig.addEventListener('click', e => {
  e.stopPropagation();
  barangPopup.style.display === 'block' ? closeBarang() : openBarang();
});

barangSrch.addEventListener('click', e => e.stopPropagation());
barangSrch.addEventListener('input', () => {
  const q = barangSrch.value.toLowerCase();
  let n = 0;
  barangList.querySelectorAll('.b-opt').forEach(o => {
    const show = !q || o.dataset.search.includes(q);
    o.style.display = show ? '' : 'none';
    if (show) n++;
  });
  const empt = barangList.querySelector('.b-empty');
  if (empt) empt.style.display = n === 0 ? 'block' : 'none';
});

barangList.addEventListener('click', e => {
  e.stopPropagation();
  const opt = e.target.closest('.b-opt');
  if (!opt) return;
  barangList.querySelectorAll('.b-opt').forEach(o => {
    o.style.background = '';
    const ck = o.querySelector('.b-ck');
    if (ck) ck.style.opacity = '0';
  });
  opt.style.background = '#FDECEA';
  const ck = opt.querySelector('.b-ck');
  if (ck) ck.style.opacity = '1';
  barangDisp.textContent   = opt.dataset.label;
  barangDisp.style.color   = 'var(--tx-strong)';
  barangDisp.style.fontWeight = '700';
  barangVal.value = opt.dataset.val;
  document.getElementById('jumlah').max = opt.dataset.stok;
  document.getElementById('stokInfo').innerHTML =
    `<i class="bi bi-box-seam me-1"></i>Stok tersedia: <strong>${opt.dataset.stok}</strong>`;
  barangSrch.value = '';
  barangList.querySelectorAll('.b-opt').forEach(o => o.style.display = '');
  closeBarang();
});

window.addEventListener('scroll', () => {
  if (barangPopup.style.display === 'block') positionBarang();
}, { passive: true });

document.addEventListener('click', e => {
  if (!e.target.closest('#barang-trig') && !barangPopup.contains(e.target)) {
    closeBarang();
  }
});

async function loadBarang(kategoriId, gudangId, selectedId = null) {
  barangVal.value = '';
  barangDisp.textContent = 'Memuat...';
  barangDisp.style.color = 'rgba(100,100,100,.4)';
  barangDisp.style.fontWeight = '600';
  document.getElementById('stokInfo').textContent = '';
  document.getElementById('jumlah').removeAttribute('max');
  barangList.innerHTML = '<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Memuat...</div>';

  if (!kategoriId) {
    barangDisp.textContent = '-- Pilih mitra dulu --';
    barangList.innerHTML = '<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Pilih mitra dulu</div>';
    return;
  }

  const gudangParam = gudangId || 'none';
  const res  = await fetch(`/pengadaan/barang-by-kategori/${kategoriId}/${gudangParam}`);
  const data = await res.json();

  if (data.length === 0) {
    barangDisp.textContent = '-- Tidak ada barang --';
    barangList.innerHTML = '<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)"><i class="bi bi-inbox" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>Tidak ada stok nganggur untuk pilihan mitra & gudang ini</div>';
    return;
  }

  barangDisp.textContent = '-- Pilih Barang --';

  const oldBarangId = selectedId || '{{ old('barang_id', $pengadaan->barang_id) }}';
  barangList.innerHTML = data.map(b => {
    const isSelected = String(b.id) === String(oldBarangId);
    return `<div class="b-opt" data-val="${b.id}" data-label="${b.nama_barang}"
                 data-stok="${b.jumlah}" data-search="${(b.nama_barang+' '+b.kode_barang).toLowerCase()}"
                 style="padding:10px 14px;cursor:pointer;display:flex;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:var(--tx-body);border-bottom:.5px solid #F3F4F6;background:${isSelected?'#FDECEA':''}">
      <i class="bi bi-box-seam" style="color:var(--tx-navy);font-size:14px;opacity:.7;flex-shrink:0"></i>
      <div style="flex:1;min-width:0">
        <div>${b.nama_barang}</div>
        <div style="font-size:11px;color:var(--text-muted);font-weight:400">${b.kode_barang} — ${b.jumlah} tersedia</div>
      </div>
      <span class="b-ck" style="color:#C0392B;font-size:15px;font-weight:800;opacity:${isSelected?1:0}">✓</span>
    </div>`;
  }).join('') + '<div class="b-empty" style="display:none;padding:16px;text-align:center;font-size:13px;color:var(--text-muted)"><i class="bi bi-inbox" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>Tidak ditemukan</div>';

  // Re-attach hover events
  barangList.querySelectorAll('.b-opt').forEach(opt => {
    opt.addEventListener('mouseover', () => { if (opt.dataset.val !== barangVal.value) opt.style.background = '#FFF5F5'; });
    opt.addEventListener('mouseout',  () => { if (opt.dataset.val !== barangVal.value) opt.style.background = ''; });
  });

  if (oldBarangId) {
    const sel = barangList.querySelector(`.b-opt[data-val="${oldBarangId}"]`);
    if (sel) {
      barangDisp.textContent = sel.dataset.label;
      barangDisp.style.color = 'var(--tx-strong)';
      barangDisp.style.fontWeight = '700';
      barangVal.value = sel.dataset.val;
      document.getElementById('jumlah').max = sel.dataset.stok;
      document.getElementById('stokInfo').innerHTML =
        `<i class="bi bi-box-seam me-1"></i>Stok tersedia: <strong>${sel.dataset.stok}</strong>`;
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const kategoriId = document.getElementById('cd-mitra-val').value;
  const gudangId   = document.getElementById('cd-gudang-val').value;
  if (kategoriId) loadBarang(kategoriId, gudangId);
});
</script>
@endpush

@endsection