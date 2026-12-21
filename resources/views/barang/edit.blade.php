@extends('layouts.app')
@section('title','Edit Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Edit Barang</h1>
    <p class="page-subtitle">Perbarui data <strong>{{ $barang->nama_barang }}</strong></p>
  </div>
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
             style="background:var(--field-off-bg);color:var(--tx-soft)">
    </div>

    <div class="col-md-5">
      <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
      <input type="text" name="nama_barang" id="nama_barang" class="form-control"
             value="{{ old('nama_barang', $barang->nama_barang) }}" required>
      @error('nama_barang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
      <label class="form-label">Mitra Penyalur</label>
      <input type="text" class="form-control" value="{{ $barang->kategori->nama_kategori ?? '-' }}" disabled
             style="background:var(--field-off-bg);color:var(--tx-soft)">
    </div>

    <div class="col-md-3">
      <label class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" id="jumlah" class="form-control"
             value="{{ old('jumlah', $barang->labels->count()) }}" min="1" max="{{ $barang->labels->count() }}" required>
      <div id="jumlahHint" style="font-size:12px;color:var(--text-muted);margin-top:4px">
        Maks. {{ $barang->labels->count() }} unit (termasuk yang sudah didistribusikan ke ruangan) — tidak bisa ditambah lewat form edit.
      </div>
      @error('jumlah')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
      <input type="text" inputmode="numeric" name="harga_satuan" class="form-control"
             value="{{ old('harga_satuan', $barang->harga_satuan !== null ? (int) round($barang->harga_satuan) : '') }}">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
    </div>
  </div>
</div>

{{-- Label per Unit --}}
<div class="form-card anim anim-3" style="margin-top:16px">
  <div class="card-head mb-2">
    <div class="card-head-title form-section-title mb-0" style="border:none;padding:0">
      <i class="bi bi-upc-scan" style="color:var(--primary)"></i>
      <span>Label per Unit</span>
    </div>
    <div class="card-head-side">
      <button type="button" id="btn-reset-label" class="btn-outline-custom btn-sm-custom">
        <i class="bi bi-arrow-clockwise"></i> Reset ke Default
      </button>
    </div>
  </div>
  <p class="page-subtitle" style="margin:0 0 12px">
    Form ini buat mengoreksi data yang sudah ada — jumlah unit cuma bisa dikurangi
    (buat benerin salah input), <strong>tidak bisa ditambah</strong>. 
    <a href="{{ route('barang.create') }}">Tambah Barang</a>.
    Unit dengan ikon <i class="bi bi-lock-fill"></i> sudah didistribusikan lewat
    pengadaan ke suatu ruangan — lokasinya terkunci dan tidak bisa diubah dari sini.
  </p>
  @error('label')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
  <div id="label-list" style="max-height:50vh;overflow-y:auto;padding-right:6px"></div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Perubahan
  </button>
  <a href="{{ route('barang.show', $barang->id) }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/l10n/id.js') }}"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
flatpickr('#tanggal_masuk', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_masuk', $barang->tanggal_masuk?->format('Y-m-d')) }}',
  disableMobile: true,
  onChange: () => renderLabelList(),
});
initDropdown('cd-kondisi-trigger',  'cd-kondisi-menu',  'cd-kondisi-display',  'cd-kondisi-val');

// Label per unit
const OLD_LABELS   = @json(old('label', []));
const OLD_KONDISI  = @json(old('label_kondisi', []));
const OLD_GUDANG   = @json(old('gudang_label', []));
const SAVED_LABELS  = @json($barang->labels->pluck('kode_label')->values());
const SAVED_NOMOR = @json($barang->labels->map(fn($l) => $l->nomor)->values());
const SAVED_KONDISI = @json($barang->labels->pluck('kondisi')->values());
const SAVED_GUDANG  = @json($barang->labels->pluck('gudang_id')->values());
// Unit yang udah didistribusikan (ruangan_id terisi) — gudangnya dikunci di
// backend (lihat BarangController@update), jadi di form ini ditampilkan
// sebagai badge read-only, bukan dropdown, biar gak kesan bisa diubah
// padahal nanti diabaikan pas disimpan.
const SAVED_RUANGAN = @json($barang->labels->map(fn($l) => $l->ruangan->nama_ruangan ?? null)->values());
const GUDANGS = @json($gudangs->map(fn($g) => ['id' => (string) $g->id, 'nama' => $g->nama_gudang])->values());
const initialLabels  = OLD_LABELS.length ? OLD_LABELS : SAVED_LABELS;
const initialKondisi = OLD_KONDISI.length ? OLD_KONDISI : SAVED_KONDISI;
const initialGudang  = OLD_GUDANG.length ? OLD_GUDANG : SAVED_GUDANG;
let labelValues = initialLabels.map((v, i) => ({
  value: v, edited: true,
  kondisi: initialKondisi[i] || 'baik',
  gudang: initialGudang[i] ? String(initialGudang[i]) : '',
}));

function gudangNama(id) {
  if (!id) return 'Tanpa Gudang';
  const g = GUDANGS.find(x => x.id === String(id));
  return g ? g.nama : 'Tanpa Gudang';
}

// Mitra terkunci
const MITRA_TETAP = @json($barang->kategori->nama_kategori ?? '');

function currentMitraName() {
  return MITRA_TETAP;
}

function currentTahun() {
  const t = document.getElementById('tanggal_masuk').value;
  return t ? t.substring(0, 4) : new Date().getFullYear();
}

function defaultLabel(urutan) {
  const nama  = (document.getElementById('nama_barang').value || 'BARANG').trim().toUpperCase().replace(/\s+/g, '');
  const mitra = (currentMitraName() || 'MITRA').toUpperCase().replace(/\s+/g, '');
  const tahun = currentTahun();
  const nomor = String(SAVED_NOMOR[urutan - 1] ?? urutan).padStart(2, '0');
  return `${nama}/${mitra}/SRMP 3 PKU/${tahun}/${nomor}`;
}

const KONDISI_LABELS = { baik: 'Baik', perlu_perbaikan: 'Perlu Perbaikan', rusak: 'Rusak' };
const KONDISI_DOTS   = { baik: '#16A34A', perlu_perbaikan: '#D97706', rusak: '#DC2626' };

function renderLabelList() {
  const jumlah = Math.max(0, parseInt(document.getElementById('jumlah').value) || 0);
  const wrap   = document.getElementById('label-list');

  wrap.querySelectorAll('.label-input').forEach(inp => {
    const idx = +inp.dataset.idx;
    if (labelValues[idx]) labelValues[idx].value = inp.value;
  });
  wrap.querySelectorAll('[id^="cd-unitkondisi-val-"]').forEach(inp => {
    const idx = +inp.id.replace('cd-unitkondisi-val-', '');
    if (labelValues[idx]) labelValues[idx].kondisi = inp.value;
  });
  wrap.querySelectorAll('[id^="cd-unitgudang-val-"]').forEach(inp => {
    const idx = +inp.id.replace('cd-unitgudang-val-', '');
    if (labelValues[idx]) labelValues[idx].gudang = inp.value;
  });

  wrap.innerHTML = '';

  for (let i = 1; i <= jumlah; i++) {
    const idx     = i - 1;
    const current = labelValues[idx];
    const val     = (current && current.edited) ? current.value : defaultLabel(i);
    const kondisi = current ? current.kondisi : 'baik';
    const gudang  = current ? (current.gudang || '') : '';
    const ruanganTerkunci = SAVED_RUANGAN[idx] || null;
    labelValues[idx] = { value: val, edited: current ? current.edited : false, kondisi, gudang };

    const row = document.createElement('div');
    row.className = 'label-unit-row';
    row.innerHTML = `
      <div class="label-unit-top">
        <span class="label-unit-badge">Unit ${i}</span>
        <input type="text" name="label[]" class="form-control label-input" data-idx="${idx}"
               value="${val.replace(/"/g, '&quot;')}" required style="flex:1;min-width:0">
      </div>
      <div class="label-unit-bottom">
        <div class="cd-wrap">
          <span class="label-unit-field-label">Kondisi</span>
          <input type="hidden" name="label_kondisi[]" id="cd-unitkondisi-val-${idx}" value="${kondisi}">
          <div class="cd-trigger" id="cd-unitkondisi-trigger-${idx}" tabindex="0" role="combobox" aria-expanded="false">
            <span id="cd-unitkondisi-display-${idx}" class="cd-selected" style="display:flex;align-items:center;gap:6px">
              <span style="width:8px;height:8px;border-radius:50%;background:${KONDISI_DOTS[kondisi]};flex-shrink:0"></span>
              ${KONDISI_LABELS[kondisi]}
            </span>
            <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
          </div>
          <div class="cd-menu" id="cd-unitkondisi-menu-${idx}" role="listbox">
            <div class="cd-menu-header">Kondisi Unit</div>
            <div class="cd-option ${kondisi === 'baik' ? 'selected' : ''}" data-val="baik" data-label="Baik" role="option">
              <span class="cd-dot" style="background:#16A34A"></span>
              <span>Baik</span>
              <span class="cd-check">✓</span>
            </div>
            <div class="cd-option ${kondisi === 'perlu_perbaikan' ? 'selected' : ''}" data-val="perlu_perbaikan" data-label="Perlu Perbaikan" role="option">
              <span class="cd-dot" style="background:#D97706"></span>
              <span>Perlu Perbaikan</span>
              <span class="cd-check">✓</span>
            </div>
            <div class="cd-option ${kondisi === 'rusak' ? 'selected' : ''}" data-val="rusak" data-label="Rusak" role="option">
              <span class="cd-dot" style="background:#DC2626"></span>
              <span>Rusak</span>
              <span class="cd-check">✓</span>
            </div>
          </div>
        </div>
        ${ruanganTerkunci ? `
        <div class="cd-wrap">
          <span class="label-unit-field-label">Lokasi</span>
          <input type="hidden" name="gudang_label[]" id="cd-unitgudang-val-${idx}" value="${gudang}">
          <div class="cd-trigger" style="background:var(--chip-bg);color:var(--tx-soft);cursor:not-allowed" title="Unit ini sudah didistribusikan lewat pengadaan ke ruangan ini — lokasinya cuma bisa diubah lewat proses pengadaan (mis. batalkan pengadaannya), bukan lewat form edit barang.">
            <span style="display:flex;align-items:center;gap:6px">
              <i class="bi bi-lock-fill" style="font-size:12px;opacity:.6"></i>
              Ruangan ${ruanganTerkunci}
            </span>
          </div>
        </div>
        ` : `
        <div class="cd-wrap">
          <span class="label-unit-field-label">Gudang</span>
          <input type="hidden" name="gudang_label[]" id="cd-unitgudang-val-${idx}" value="${gudang}">
          <div class="cd-trigger" id="cd-unitgudang-trigger-${idx}" tabindex="0" role="combobox" aria-expanded="false">
            <span id="cd-unitgudang-display-${idx}" class="${gudang ? 'cd-selected' : 'cd-placeholder'}" style="display:flex;align-items:center;gap:6px">
              <i class="bi bi-building" style="font-size:12px;opacity:.6"></i>
              ${gudangNama(gudang)}
            </span>
            <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
          </div>
          <div class="cd-menu" id="cd-unitgudang-menu-${idx}" role="listbox">
            <div class="cd-menu-header">Gudang Unit</div>
            ${SAVED_GUDANG[idx] ? '' : `
            <div class="cd-option ${!gudang ? 'selected' : ''}" data-val="" data-label="Tanpa Gudang" role="option">
              <i class="bi bi-slash-circle" style="color:var(--text-muted);font-size:14px;opacity:.7"></i>
              <span>Tanpa Gudang</span>
              <span class="cd-check">✓</span>
            </div>`}
            ${GUDANGS.map(g => `
              <div class="cd-option ${gudang === g.id ? 'selected' : ''}" data-val="${g.id}" data-label="${g.nama}" role="option">
                <i class="bi bi-building" style="color:var(--tx-navy);font-size:14px;opacity:.7"></i>
                <span>${g.nama}</span>
                <span class="cd-check">✓</span>
              </div>
            `).join('')}
          </div>
        </div>
        `}
      </div>
    `;
    wrap.appendChild(row);
  }

  wrap.querySelectorAll('.label-input').forEach(inp => {
    inp.addEventListener('input', () => {
      const idx = +inp.dataset.idx;
      labelValues[idx] = { ...labelValues[idx], value: inp.value, edited: true };
    });
  });

  for (let i = 1; i <= jumlah; i++) {
    const idx = i - 1;
    initDropdown(
      `cd-unitkondisi-trigger-${idx}`,
      `cd-unitkondisi-menu-${idx}`,
      `cd-unitkondisi-display-${idx}`,
      `cd-unitkondisi-val-${idx}`
    );
    const trig = document.getElementById(`cd-unitkondisi-menu-${idx}`);
    trig?.querySelectorAll('.cd-option').forEach(opt => {
      opt.addEventListener('click', () => {
        const val = opt.dataset.val;
        labelValues[idx] = { ...labelValues[idx], kondisi: val };
        const disp = document.getElementById(`cd-unitkondisi-display-${idx}`);
        if (disp) {
          disp.innerHTML = `<span style="width:8px;height:8px;border-radius:50%;background:${KONDISI_DOTS[val]};flex-shrink:0"></span>${KONDISI_LABELS[val]}`;
          disp.style.display = 'flex';
          disp.style.alignItems = 'center';
          disp.style.gap = '6px';
        }
      });
    });

    if (SAVED_RUANGAN[idx]) continue; // unit terkunci, cuma badge — gak ada dropdown gudang

    initDropdown(
      `cd-unitgudang-trigger-${idx}`,
      `cd-unitgudang-menu-${idx}`,
      `cd-unitgudang-display-${idx}`,
      `cd-unitgudang-val-${idx}`
    );
    const trigGudang = document.getElementById(`cd-unitgudang-menu-${idx}`);
    trigGudang?.querySelectorAll('.cd-option').forEach(opt => {
      opt.addEventListener('click', () => {
        const val = opt.dataset.val;
        labelValues[idx] = { ...labelValues[idx], gudang: val };
        const disp = document.getElementById(`cd-unitgudang-display-${idx}`);
        if (disp) {
          disp.innerHTML = `<i class="bi bi-building" style="font-size:12px;opacity:.6"></i>${gudangNama(val)}`;
          disp.className = val ? 'cd-selected' : 'cd-placeholder';
          disp.style.display = 'flex';
          disp.style.alignItems = 'center';
          disp.style.gap = '6px';
        }
      });
    });
  }
}

document.getElementById('nama_barang').addEventListener('input', renderLabelList);

// Cegah nambah jumlah lewat form edit — cuma boleh dikurangi/sama, karena
// nambah stok harusnya lewat menu Tambah Barang (bukan edit data lama).
const jumlahInput = document.getElementById('jumlah');
const jumlahHint  = document.getElementById('jumlahHint');
const JUMLAH_MAKS = SAVED_LABELS.length;

function enforceJumlahMax() {
  let v = parseInt(jumlahInput.value) || 0;
  if (v > JUMLAH_MAKS) {
    v = JUMLAH_MAKS;
    jumlahInput.value = JUMLAH_MAKS;
    jumlahHint.innerHTML = `<span style="color:#DC2626;font-weight:700">` +
      `<i class="bi bi-exclamation-circle"></i> Gak bisa nambah lewat sini — maks ${JUMLAH_MAKS} unit. ` +
      `Kedatangan baru? Pakai menu <a href="{{ route('barang.create') }}">Tambah Barang</a>.</span>`;
  } else {
    jumlahHint.innerHTML = `Maks. ${JUMLAH_MAKS} unit (jumlah unit tercatat saat ini) — tidak bisa ditambah lewat form edit.`;
  }
}

jumlahInput.addEventListener('input', () => { enforceJumlahMax(); renderLabelList(); });

document.getElementById('btn-reset-label').addEventListener('click', () => {
  labelValues = [];
  renderLabelList();
});

enforceJumlahMax();
renderLabelList();
</script>
@endpush

@endsection