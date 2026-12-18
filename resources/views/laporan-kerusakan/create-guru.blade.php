@extends('layouts.app')
@section('title','Ajukan Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Ajukan Laporan Kerusakan</h1>
    <p class="page-subtitle">Laporkan kerusakan barang yang Anda temukan di ruangan</p>
  </div>
</div>

<form method="POST" action="{{ route('pengajuan-laporan.store') }}" enctype="multipart/form-data" id="form-lk-guru">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Kerusakan
  </div>
  <p class="page-subtitle" style="margin:0 0 14px">
    Pilih ruangan dulu, daftar barang &amp; unit menyesuaikan otomatis.
  </p>
  <div class="row g-3">

    {{-- 1. RUANGAN — pemicu utama cascading --}}
    <div class="col-12 col-md-6">
      <label class="form-label">Ruangan Kejadian <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('ruangan_id') ? 'has-error' : '' }}" id="cd-ruangan">
        <input type="hidden" name="ruangan_id" id="cd-ruangan-val" value="{{ old('ruangan_id', $prefill['ruangan_id'] ?? '') }}">
        <div class="cd-trigger" id="cd-ruangan-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-ruangan-display" class="{{ old('ruangan_id', $prefill['ruangan_id'] ?? '') ? 'cd-selected' : 'cd-placeholder' }}">
            @if(old('ruangan_id', $prefill['ruangan_id'] ?? ''))
              {{ $ruangans->firstWhere('id', old('ruangan_id', $prefill['ruangan_id'] ?? ''))?->nama_ruangan ?? '-- Pilih Ruangan --' }}
            @else
              -- Pilih Ruangan --
            @endif
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-ruangan-menu" role="listbox">
          <div class="cd-menu-header">Ruangan</div>
          @foreach($ruangans as $r)
            <div class="cd-option {{ old('ruangan_id', $prefill['ruangan_id'] ?? '') == $r->id ? 'selected' : '' }}"
                 data-val="{{ $r->id }}" data-label="{{ $r->nama_ruangan }}" role="option">
              <i class="bi bi-door-open" style="color:var(--tx-navy);font-size:14px;opacity:.7"></i>
              <div>
                <div>{{ $r->nama_ruangan }}</div>
                <div class="cd-sub">{{ $r->kode_ruangan }}</div>
              </div>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('ruangan_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- 2. BARANG — terisi otomatis setelah ruangan dipilih --}}
    <div class="col-12 col-md-6">
      <label class="form-label">Barang yang Rusak <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('barang_id') ? 'has-error' : '' }}" id="cd-barang">
        <input type="hidden" name="barang_id" id="cd-barang-val" value="{{ old('barang_id') }}">
        <div class="cd-trigger" id="cd-barang-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-barang-display" class="cd-placeholder">-- Pilih ruangan dulu --</span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-barang-menu" role="listbox">
          <div class="cd-menu-header">Pilih Barang</div>
          <div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Pilih ruangan dulu</div>
        </div>
      </div>
      @error('barang_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- 3. UNIT / LABEL — checklist multi-pilih, terisi otomatis setelah barang dipilih --}}
    <div class="col-12">
      <label class="form-label">
        Unit yang Rusak <span class="text-danger">*</span>
        <span id="unit-terpilih-count" class="badge-status ms-2" style="background:var(--chip-bg);color:var(--tx-body)">0 dipilih</span>
      </label>
      <div class="unit-search" id="unit-search-wrap" hidden>
        <i class="bi bi-search"></i>
        <input type="text" id="unit-search" class="form-control" placeholder="Cari kode unit..." autocomplete="off">
      </div>
      <div id="unit-checklist-wrap" class="{{ $errors->has('barang_label_id') ? 'has-error' : '' }}"
           style="border:1px solid var(--border);border-radius:10px;padding:8px;max-height:220px;overflow-y:auto">
        <div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Pilih barang dulu</div>
      </div>
      <div class="text-muted small mt-1">
        Centang unit yang rusak sesuai kode label di barang. Satu unit = satu laporan.
      </div>
      @error('barang_label_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
      <label class="form-label">Deskripsi Kerusakan <span class="text-danger">*</span></label>
      <textarea name="deskripsi_kerusakan" class="form-control" rows="4"
                placeholder="Jelaskan kerusakan: lokasi, tingkat, dll." required>{{ old('deskripsi_kerusakan') }}</textarea>
      @error('deskripsi_kerusakan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
      <label class="form-label">Foto Kerusakan</label>
      <input type="file" name="foto" class="form-control" accept="image/*">
      <div class="text-muted small mt-1">Opsional. JPG/PNG/WEBP, maks 10 MB.</div>
    </div>
  </div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-3">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-send"></i> Kirim Laporan
  </button>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">Batal</a>
</div>

</form>

@push('scripts')
<style>
  /* Ruangan & Barang sebaris di HP: teks dipotong "…" agar tidak turun baris */
  #cd-ruangan .cd-trigger,#cd-barang .cd-trigger{padding-left:10px;padding-right:8px;gap:6px}
  #cd-ruangan .cd-trigger>span,#cd-barang .cd-trigger>span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  #unit-checklist-wrap.has-error { border-color: #DC2626 !important; }
  .unit-check-row:hover { background: var(--field-off-bg); }

  /* ===== Custom checkbox unit — pakai warna sistem, bukan biru bawaan browser ===== */
  .unit-check-row { position: relative; }
  .unit-native-cb {
    position: absolute; inset: 0; width: 100%; height: 100%;
    margin: 0; opacity: 0; cursor: pointer; z-index: 1;
  }
  .unit-checkbox {
    width: 20px; height: 20px; border-radius: 6px;
    border: 2px solid #D1D5DB; background: #fff; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    transition: background .15s ease, border-color .15s ease;
  }
  .unit-checkbox i {
    font-size: 13px; color: #fff; opacity: 0; transform: scale(.4);
    transition: opacity .12s ease, transform .12s ease;
  }
  .unit-check-row:hover .unit-checkbox { border-color: var(--primary); }
  .unit-native-cb:checked ~ .unit-checkbox {
    background: var(--primary); border-color: var(--primary);
  }
  .unit-native-cb:checked ~ .unit-checkbox i { opacity: 1; transform: scale(1); }
  .unit-native-cb:focus-visible ~ .unit-checkbox {
    outline: 2px solid var(--primary); outline-offset: 2px;
  }
</style>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
const KONDISI_DOTS   = { baik: '#16A34A', perlu_perbaikan: '#D97706', rusak: '#DC2626' };
const KONDISI_LABELS = { baik: 'Baik', perlu_perbaikan: 'Perlu Perbaikan', rusak: 'Rusak' };

const ruanganVal  = document.getElementById('cd-ruangan-val');
const barangVal   = document.getElementById('cd-barang-val');
const barangDisp  = document.getElementById('cd-barang-display');
const barangMenu  = document.getElementById('cd-barang-menu');
const checklistWrap = document.getElementById('unit-checklist-wrap');
const countBadge     = document.getElementById('unit-terpilih-count');

function renderBarangMenu(items, placeholder) {
  barangVal.value = '';
  barangDisp.textContent = placeholder;
  barangDisp.className = 'cd-placeholder';

  if (!items.length) {
    barangMenu.innerHTML = `<div class="cd-menu-header">Pilih Barang</div>
      <div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">
        <i class="bi bi-inbox" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>
        Tidak ada barang tercatat di ruangan ini
      </div>`;
  } else {
    barangMenu.innerHTML = `<div class="cd-menu-header">Pilih Barang</div>` + items.map(b => `
      <div class="cd-option" data-val="${b.id}" data-label="${b.nama_barang}" role="option">
        <i class="bi bi-box-seam" style="color:var(--tx-navy);font-size:14px;opacity:.7"></i>
        <div>
          <div>${b.nama_barang}</div>
          <div class="cd-sub">${b.kode_barang}</div>
        </div>
        <span class="cd-check">✓</span>
      </div>`).join('');
  }
  initDropdown('cd-barang-trigger', 'cd-barang-menu', 'cd-barang-display', 'cd-barang-val');
  renderChecklist([], '-- Pilih barang dulu --');
  attachBarangChangeListener();
}

function updateCountBadge() {
  const n = checklistWrap.querySelectorAll('input[type=checkbox]:checked').length;
  countBadge.textContent = `${n} dipilih`;
  countBadge.style.background = n > 0 ? '#DCFCE7' : 'var(--chip-bg)';
  countBadge.style.color      = n > 0 ? '#166534' : 'var(--tx-body)';
  checklistWrap.classList.remove('has-error');
}

const unitSearchWrap = document.getElementById('unit-search-wrap');
const unitSearch     = document.getElementById('unit-search');

function filterUnit() {
  const q = unitSearch.value.trim().toLowerCase();
  let shown = 0;
  checklistWrap.querySelectorAll('.unit-check-row').forEach(r => {
    const hit = !q || r.textContent.toLowerCase().includes(q);
    r.style.display = hit ? 'flex' : 'none';
    if (hit) shown++;
  });
  let note = checklistWrap.querySelector('.unit-none');
  if (!note) {
    note = document.createElement('div');
    note.className = 'unit-none';
    note.style.cssText = 'padding:16px;text-align:center;font-size:13px;color:var(--text-muted)';
    note.textContent = 'Unit tidak ditemukan';
    checklistWrap.append(note);
  }
  note.style.display = shown ? 'none' : 'block';
}
unitSearch.addEventListener('input', filterUnit);

function renderChecklist(items, emptyMessage) {
  updateCountBadge();
  unitSearch.value = '';
  unitSearchWrap.hidden = !items.length;

  if (!items.length) {
    checklistWrap.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">
      <i class="bi bi-upc-scan" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>
      ${emptyMessage}
    </div>`;
    updateCountBadge();
    return;
  }

  checklistWrap.innerHTML = items.map(l => `
    <label style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;cursor:pointer" class="unit-check-row">
      <input type="checkbox" class="unit-native-cb" name="barang_label_id[]" value="${l.id}">
      <span class="unit-checkbox"><i class="bi bi-check-lg"></i></span>
      <span class="cd-dot" style="background:${KONDISI_DOTS[l.kondisi] || '#9CA3AF'};flex-shrink:0"></span>
      <span style="flex:1;font-size:13px">
        <strong>Unit ${l.urutan}</strong>
        <span style="color:var(--tx-soft)"> — ${l.kode_label} (${KONDISI_LABELS[l.kondisi] || l.kondisi})</span>
      </span>
    </label>`).join('');

  checklistWrap.querySelectorAll('input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', updateCountBadge);
  });
  updateCountBadge();
}

async function loadBarangByRuangan(ruanganId) {
  if (!ruanganId) {
    renderBarangMenu([], '-- Pilih ruangan dulu --');
    return;
  }
  barangDisp.textContent = 'Memuat...';
  barangMenu.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Memuat...</div>`;

  const res  = await fetch(`/pengajuan-laporan/barang-by-ruangan/${ruanganId}`);
  const data = await res.json();
  renderBarangMenu(data, '-- Pilih Barang --');
}

async function loadLabelsByBarang(barangId, ruanganId) {
  if (!barangId || !ruanganId) {
    renderChecklist([], 'Pilih barang dulu');
    return;
  }
  checklistWrap.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">Memuat...</div>`;

  const res  = await fetch(`/pengajuan-laporan/labels-by-barang/${barangId}/${ruanganId}`);
  const data = await res.json();
  renderChecklist(data, 'Tidak ada unit tersedia untuk dilaporkan');
}

function attachBarangChangeListener() {
  document.getElementById('cd-barang-menu').addEventListener('click', e => {
    if (!e.target.closest('.cd-option')) return; // klik kolom cari jangan memuat ulang data
    setTimeout(() => loadLabelsByBarang(barangVal.value, ruanganVal.value), 0);
  }, true);
}

document.getElementById('cd-ruangan-menu').addEventListener('click', e => {
    if (!e.target.closest('.cd-option')) return; // klik kolom cari jangan memuat ulang data
  setTimeout(() => loadBarangByRuangan(ruanganVal.value), 0);
}, true);

initDropdown('cd-ruangan-trigger', 'cd-ruangan-menu', 'cd-ruangan-display', 'cd-ruangan-val');
initDropdown('cd-barang-trigger', 'cd-barang-menu', 'cd-barang-display', 'cd-barang-val');
attachBarangChangeListener();

// Validasi manual: minimal 1 unit harus dicentang sebelum submit.
document.getElementById('form-lk-guru').addEventListener('submit', e => {
  let valid = true;
  if (!ruanganVal.value) { document.getElementById('cd-ruangan').classList.add('has-error'); valid = false; }
  if (!barangVal.value)  { document.getElementById('cd-barang').classList.add('has-error'); valid = false; }
  if (checklistWrap.querySelectorAll('input[type=checkbox]:checked').length === 0) {
    checklistWrap.classList.add('has-error');
    valid = false;
  }
  if (!valid) e.preventDefault();
});

document.addEventListener('DOMContentLoaded', async () => {
  const oldRuangan = '{{ old('ruangan_id', $prefill['ruangan_id'] ?? '') }}';
  const oldBarang  = '{{ old('barang_id', $prefill['barang_id'] ?? '') }}';
  const oldLabels  = @json(old('barang_label_id', !empty($prefill['label_id']) ? [$prefill['label_id']] : []));
  if (!oldRuangan) return;

  await loadBarangByRuangan(oldRuangan);

  if (oldBarang) {
    // Pilih opsi barang secara langsung (bukan lewat .click()) supaya nggak
    // kejebak race dengan listener klik menu (yang juga manggil
    // loadLabelsByBarang lewat setTimeout) — urutan load unit jadi pasti.
    const sel = barangMenu.querySelector(`.cd-option[data-val="${oldBarang}"]`);
    if (sel) {
      barangMenu.querySelectorAll('.cd-option').forEach(o => o.classList.remove('selected'));
      sel.classList.add('selected');
      barangDisp.textContent = sel.dataset.label;
      barangDisp.className   = 'cd-selected';
    }
    barangVal.value = oldBarang;

    await loadLabelsByBarang(oldBarang, oldRuangan);

    oldLabels.forEach(id => {
      const cb = checklistWrap.querySelector(`input[value="${id}"]`);
      if (cb) cb.checked = true;
    });
    updateCountBadge();
  }
});
</script>
@endpush

@endsection