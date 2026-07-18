@extends('layouts.app')
@section('title','Edit Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Laporan Kerusakan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('pengajuan-laporan.update', $laporan->id) }}" enctype="multipart/form-data" id="form-lk-guru-edit">
@csrf @method('PUT')

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Kerusakan
  </div>
  <div class="row g-3">

    {{-- 1. RUANGAN --}}
    <div class="col-md-6">
      <label class="form-label">Ruangan Kejadian <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('ruangan_id') ? 'has-error' : '' }}" id="cd-ruangan">
        <input type="hidden" name="ruangan_id" id="cd-ruangan-val" value="{{ old('ruangan_id', $laporan->ruangan_id) }}">
        <div class="cd-trigger" id="cd-ruangan-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-ruangan-display" class="cd-selected">
            {{ $ruangans->firstWhere('id', old('ruangan_id', $laporan->ruangan_id))?->nama_ruangan ?? '-- Pilih Ruangan --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-ruangan-menu" role="listbox">
          <div class="cd-menu-header">Ruangan</div>
          @foreach($ruangans as $r)
            <div class="cd-option {{ old('ruangan_id', $laporan->ruangan_id) == $r->id ? 'selected' : '' }}"
                 data-val="{{ $r->id }}" data-label="{{ $r->nama_ruangan }}" role="option">
              <i class="bi bi-door-open" style="color:#1B2E4A;font-size:14px;opacity:.7"></i>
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

    {{-- 2. BARANG (preload dari barangsAwal) --}}
    <div class="col-md-6">
      <label class="form-label">Barang yang Rusak <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('barang_id') ? 'has-error' : '' }}" id="cd-barang">
        <input type="hidden" name="barang_id" id="cd-barang-val" value="{{ old('barang_id', $laporan->barang_id) }}">
        <div class="cd-trigger" id="cd-barang-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-barang-display" class="cd-selected">
            {{ $barangsAwal->firstWhere('id', old('barang_id', $laporan->barang_id))?->nama_barang ?? '-- Pilih Barang --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-barang-menu" role="listbox">
          <div class="cd-menu-header">Pilih Barang</div>
          @forelse($barangsAwal as $b)
            <div class="cd-option {{ old('barang_id', $laporan->barang_id) == $b->id ? 'selected' : '' }}"
                 data-val="{{ $b->id }}" data-label="{{ $b->nama_barang }}" role="option">
              <i class="bi bi-box-seam" style="color:#1B2E4A;font-size:14px;opacity:.7"></i>
              <div>
                <div>{{ $b->nama_barang }}</div>
                <div class="cd-sub">{{ $b->kode_barang }}</div>
              </div>
              <span class="cd-check">✓</span>
            </div>
          @empty
            <div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">Tidak ada barang di ruangan ini</div>
          @endforelse
        </div>
      </div>
      @error('barang_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- 3. UNIT / LABEL (preload dari labelsAwal) --}}
    <div class="col-md-6">
      <label class="form-label">Unit yang Rusak <span class="text-danger">*</span></label>
      <div class="cd-wrap {{ $errors->has('barang_label_id') ? 'has-error' : '' }}" id="cd-label">
        <input type="hidden" name="barang_label_id[]" id="cd-label-val" value="{{ old('barang_label_id.0', $laporan->barang_label_id) }}">
        <div class="cd-trigger" id="cd-label-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-label-display" class="cd-selected">
            {{ $labelsAwal->firstWhere('id', old('barang_label_id.0', $laporan->barang_label_id))?->kode_label ?? '-- Pilih Unit --' }}
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-label-menu" role="listbox">
          <div class="cd-menu-header">Unit / Label Barang</div>
          @forelse($labelsAwal as $l)
            @php $dot = ['baik'=>'#16A34A','perlu_perbaikan'=>'#D97706','rusak'=>'#DC2626'][$l->kondisi] ?? '#9CA3AF'; @endphp
            <div class="cd-option {{ old('barang_label_id.0', $laporan->barang_label_id) == $l->id ? 'selected' : '' }}"
                 data-val="{{ $l->id }}" data-label="{{ $l->kode_label }}" role="option">
              <span class="cd-dot" style="background:{{ $dot }}"></span>
              <div>
                <div>Unit {{ $l->urutan }}</div>
                <div class="cd-sub">{{ $l->kode_label }}</div>
              </div>
              <span class="cd-check">✓</span>
            </div>
          @empty
            <div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">Tidak ada unit tersedia</div>
          @endforelse
        </div>
      </div>
      <div class="text-muted small mt-1">Cocokkan dengan kode label yang tertera fisik di barang.</div>
      @error('barang_label_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
      <label class="form-label">Jumlah Rusak</label>
      <input type="text" class="form-control" value="1 Unit" disabled style="background:#F9FAFB;color:#6B7280">
      <div class="text-muted small mt-1">Selalu 1 unit per laporan — kalau ada unit lain yang rusak, ajukan laporan terpisah.</div>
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
    <i class="bi bi-check-lg"></i> Perbarui Laporan
  </button>
  <a href="{{ route('pengajuan-laporan.index') }}" class="btn-outline-custom">Batal</a>
</div>

</form>

@push('scripts')
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
const KONDISI_LABELS = { baik: 'Baik', perlu_perbaikan: 'Perlu Perbaikan', rusak: 'Rusak' };
const KONDISI_DOTS   = { baik: '#16A34A', perlu_perbaikan: '#D97706', rusak: '#DC2626' };

const ruanganVal = document.getElementById('cd-ruangan-val');
const barangVal  = document.getElementById('cd-barang-val');
const barangDisp = document.getElementById('cd-barang-display');
const barangMenu = document.getElementById('cd-barang-menu');
const labelVal   = document.getElementById('cd-label-val');
const labelDisp  = document.getElementById('cd-label-display');
const labelMenu  = document.getElementById('cd-label-menu');

function renderBarangMenu(items, placeholder) {
  barangVal.value = '';
  barangDisp.textContent = placeholder;
  barangDisp.className = 'cd-placeholder';

  if (!items.length) {
    barangMenu.innerHTML = `<div class="cd-menu-header">Pilih Barang</div>
      <div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">
        <i class="bi bi-inbox" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>
        Tidak ada barang tercatat di ruangan ini
      </div>`;
  } else {
    barangMenu.innerHTML = `<div class="cd-menu-header">Pilih Barang</div>` + items.map(b => `
      <div class="cd-option" data-val="${b.id}" data-label="${b.nama_barang}" role="option">
        <i class="bi bi-box-seam" style="color:#1B2E4A;font-size:14px;opacity:.7"></i>
        <div>
          <div>${b.nama_barang}</div>
          <div class="cd-sub">${b.kode_barang}</div>
        </div>
        <span class="cd-check">✓</span>
      </div>`).join('');
  }
  initDropdown('cd-barang-trigger', 'cd-barang-menu', 'cd-barang-display', 'cd-barang-val');
  resetLabelMenu('-- Pilih barang dulu --');
  attachBarangChangeListener();
}

function resetLabelMenu(placeholder) {
  labelVal.value = '';
  labelDisp.textContent = placeholder;
  labelDisp.className = 'cd-placeholder';
  labelMenu.innerHTML = `<div class="cd-menu-header">Unit / Label Barang</div>
    <div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">${placeholder.replace('-- ', '').replace(' --', '')}</div>`;
  initDropdown('cd-label-trigger', 'cd-label-menu', 'cd-label-display', 'cd-label-val');
}

function renderLabelMenu(items) {
  if (!items.length) {
    labelMenu.innerHTML = `<div class="cd-menu-header">Unit / Label Barang</div>
      <div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">
        <i class="bi bi-upc-scan" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>
        Tidak ada unit tersedia untuk dilaporkan
      </div>`;
  } else {
    labelMenu.innerHTML = `<div class="cd-menu-header">Unit / Label Barang</div>` + items.map(l => `
      <div class="cd-option" data-val="${l.id}" data-label="${l.kode_label}" role="option">
        <span class="cd-dot" style="background:${KONDISI_DOTS[l.kondisi] || '#9CA3AF'}"></span>
        <div>
          <div>Unit ${l.urutan}</div>
          <div class="cd-sub">${l.kode_label} — ${KONDISI_LABELS[l.kondisi] || l.kondisi}</div>
        </div>
        <span class="cd-check">✓</span>
      </div>`).join('');
  }
  labelDisp.textContent = '-- Pilih Unit --';
  labelDisp.className = 'cd-placeholder';
  initDropdown('cd-label-trigger', 'cd-label-menu', 'cd-label-display', 'cd-label-val');
}

async function loadBarangByRuangan(ruanganId) {
  if (!ruanganId) {
    renderBarangMenu([], '-- Pilih ruangan dulu --');
    return;
  }
  barangDisp.textContent = 'Memuat...';
  barangMenu.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">Memuat...</div>`;

  const res  = await fetch(`/pengajuan-laporan/barang-by-ruangan/${ruanganId}`);
  const data = await res.json();
  renderBarangMenu(data, '-- Pilih Barang --');
}

async function loadLabelsByBarang(barangId, ruanganId) {
  if (!barangId || !ruanganId) {
    resetLabelMenu('-- Pilih barang dulu --');
    return;
  }
  labelDisp.textContent = 'Memuat...';
  labelMenu.innerHTML = `<div style="padding:16px;text-align:center;font-size:13px;color:#9CA3AF">Memuat...</div>`;

  const res  = await fetch(`/pengajuan-laporan/labels-by-barang/${barangId}/${ruanganId}`);
  const data = await res.json();
  renderLabelMenu(data);
}

function attachBarangChangeListener() {
  document.getElementById('cd-barang-menu').addEventListener('click', () => {
    setTimeout(() => loadLabelsByBarang(barangVal.value, ruanganVal.value), 0);
  }, true);
}

// Ganti ruangan -> muat ulang daftar barang dari server (barangsAwal cuma
// buat nilai render pertama kali, kalau user ganti ruangan harus fetch baru).
document.getElementById('cd-ruangan-menu').addEventListener('click', () => {
  setTimeout(() => loadBarangByRuangan(ruanganVal.value), 0);
}, true);

initDropdown('cd-ruangan-trigger', 'cd-ruangan-menu', 'cd-ruangan-display', 'cd-ruangan-val');
initDropdown('cd-barang-trigger', 'cd-barang-menu', 'cd-barang-display', 'cd-barang-val');
initDropdown('cd-label-trigger', 'cd-label-menu', 'cd-label-display', 'cd-label-val');
attachBarangChangeListener();

validateDropdownsOnSubmit('form-lk-guru-edit', ['cd-ruangan-val', 'cd-barang-val', 'cd-label-val']);
</script>
@endpush

@endsection