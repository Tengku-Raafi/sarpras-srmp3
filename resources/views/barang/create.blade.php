@extends('layouts.app')
@section('title','Tambah Barang')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Tambah Barang{{ $kategoriAktif ? ' — '.$kategoriAktif->nama_kategori : '' }}</h1>
    <p class="page-subtitle">Isi data barang yang masuk ke inventaris sarpras</p>
  </div>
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
      <input type="text" name="nama_barang" id="nama_barang" class="form-control"
             value="{{ old('nama_barang') }}" placeholder="Contoh: Meja Belajar Siswa" list="saran-nama" autocomplete="off" required>
      <datalist id="saran-nama"></datalist>
      @error('nama_barang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Mitra Penyalur --}}
    <div class="col-md-6">
      <label class="form-label">Mitra Penyalur <span class="text-danger">*</span></label>
      @if($kategoriAktif)
        <div class="cd-wrap">
          <div class="cd-trigger cd-locked">
            <span class="cd-selected">{{ $kategoriAktif->nama_kategori }}</span>
            <i class="bi bi-lock" style="color:var(--text-muted);font-size:14px"></i>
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
                <i class="bi bi-building" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
                <span>{{ $k->nama_kategori }}</span>
                <span class="cd-check">✓</span>
              </div>
            @endforeach
          </div>
        </div>
        @error('kategori_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      @endif
    </div>

    {{-- Gudang --}}
    <div class="col-md-4">
      <label class="form-label">Disimpan di Gudang</label>
      <div class="cd-wrap {{ $errors->has('gudang_id') ? 'has-error' : '' }}" id="cd-gudang">
        <input type="hidden" name="gudang_id" id="cd-gudang-val" value="{{ old('gudang_id') }}">
        <div class="cd-trigger" id="cd-gudang-trigger" tabindex="0" role="combobox" aria-expanded="false">
          <span id="cd-gudang-display" class="{{ old('gudang_id') ? 'cd-selected' : 'cd-placeholder' }}">
            @if(old('gudang_id'))
              {{ $gudangs->firstWhere('id', old('gudang_id'))?->nama_gudang ?? '-- Tidak Disimpan di Gudang --' }}
            @else
              -- Tidak Disimpan di Gudang --
            @endif
          </span>
          <i class="bi bi-chevron-down cd-arrow" style="font-size:14px"></i>
        </div>
        <div class="cd-menu" id="cd-gudang-menu" role="listbox">
          <div class="cd-menu-header">Gudang (Opsional)</div>
          <div class="cd-option {{ !old('gudang_id') ? 'selected' : '' }}"
               data-val="" data-label="-- Tidak Disimpan di Gudang --" role="option">
            <i class="bi bi-slash-circle" style="color:var(--text-muted);font-size:15px;opacity:.7"></i>
            <span>Tidak Disimpan di Gudang</span>
            <span class="cd-check">✓</span>
          </div>
          @foreach($gudangs as $g)
            <div class="cd-option {{ old('gudang_id') == $g->id ? 'selected' : '' }}"
                 data-val="{{ $g->id }}" data-label="{{ $g->nama_gudang }}" role="option">
              <i class="bi bi-building" style="color:var(--tx-navy);font-size:15px;opacity:.7"></i>
              <span>{{ $g->nama_gudang }}</span>
              <span class="cd-check">✓</span>
            </div>
          @endforeach
        </div>
      </div>
      @error('gudang_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Jumlah --}}
    <div class="col-md-4">
      <label class="form-label">Jumlah <span class="text-danger">*</span></label>
      <input type="number" name="jumlah" id="jumlah" class="form-control"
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
      <input type="text" inputmode="numeric" name="harga_satuan" class="form-control"
             value="{{ old('harga_satuan') }}" placeholder="Contoh: 500.000">
    </div>
    <div class="col-12">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="3"
                placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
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
    Otomatis dibuat dari nama barang, mitra, dan tahun — silakan diedit kalau ada yang perlu disesuaikan
    (misal Jumlah label mengikuti jumlah barang di atas.
  </p>
  @error('label')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
  <div id="info-nomor" class="small mb-2" style="color:var(--tx-soft)" aria-live="polite"></div>
  <div id="label-list" style="max-height:50vh;overflow-y:auto;padding-right:6px"></div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-check-lg"></i> Simpan Barang
  </button>
  <a href="{{ route('barang.index', array_filter(['kategori'=>request('kategori')])) }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/l10n/id.js') }}"></script>
<script src="{{ asset('js/custom-dropdown.js') }}"></script>
<script>
const fpMasuk = flatpickr('#tanggal_masuk', {
  locale: 'id', dateFormat: 'Y-m-d',
  defaultDate: '{{ old('tanggal_masuk', date('Y-m-d')) }}',
  disableMobile: true,
  onChange: () => { renderLabelList(); muatNomor(); },
});

initDropdown('cd-mitra-trigger', 'cd-mitra-menu', 'cd-mitra-display', 'cd-mitra-val');
initDropdown('cd-gudang-trigger', 'cd-gudang-menu', 'cd-gudang-display', 'cd-gudang-val');
initDropdown('cd-kondisi-trigger', 'cd-kondisi-menu', 'cd-kondisi-display', 'cd-kondisi-val');
validateDropdownsOnSubmit('form-barang', ['cd-mitra-val', 'cd-kondisi-val']);

// ── Label per unit ──────────────────────────────────────────
const OLD_LABELS = @json(old('label', []));
const OLD_MANUAL = @json(old('label_manual', []));
let labelValues = OLD_LABELS.map((v, i) => ({ value: v, edited: OLD_MANUAL[i] === '1' }));

const NAMA_BARANG = @json($namaBarang);
let nomorTerakhir = 0;
let timerNomor, permintaanNomor = 0;

function currentMitraId() {
  return document.querySelector('[name="kategori_id"]')?.value || '';
}

function isiSaranNama() {
  const list = document.getElementById('saran-nama');
  list.innerHTML = '';
  NAMA_BARANG.filter(b => String(b.kategori_id) === currentMitraId())
    .forEach(b => list.appendChild(new Option(b.nama_barang)));
}

// Ambil nomor terakhir untuk nama + mitra + tahun yang sedang diisi
function muatNomor() {
  clearTimeout(timerNomor);
  timerNomor = setTimeout(async () => {
    const urut  = ++permintaanNomor;
    const nama  = document.getElementById('nama_barang').value.trim();
    const mitra = currentMitraId();
    let terakhir = 0;
    if (nama && mitra) {
      try {
        const q = new URLSearchParams({ nama, kategori_id: mitra, tahun: currentTahun() });
        const res = await fetch(`{{ route('barang.nomor-label') }}?${q}`, { headers: { Accept: 'application/json' } });
        if (res.ok) terakhir = (await res.json()).terakhir;
      } catch (e) { /* nomor tetap ditentukan server saat disimpan */ }
    }
    if (urut !== permintaanNomor) return;
    nomorTerakhir = terakhir;
    document.getElementById('info-nomor').textContent = terakhir
      ? `Barang ini sudah punya label sampai nomor ${terakhir}, jadi dilanjutkan dari ${terakhir + 1}.`
      : '';
    renderLabelList();
  }, 300);
}

function currentMitraName() {
  const locked = document.querySelector('.cd-locked .cd-selected');
  if (locked) return locked.textContent.trim();
  const disp = document.getElementById('cd-mitra-display');
  return (disp && !disp.classList.contains('cd-placeholder')) ? disp.textContent.trim() : '';
}

function currentTahun() {
  const t = document.getElementById('tanggal_masuk').value;
  return t ? t.substring(0, 4) : new Date().getFullYear();
}

function defaultLabel(urutan) {
  const nama  = (document.getElementById('nama_barang').value || 'BARANG').trim().toUpperCase().replace(/\s+/g, '');
  const mitra = (currentMitraName() || 'MITRA').toUpperCase().replace(/\s+/g, '');
  const tahun = currentTahun();
  const nomor = String(nomorTerakhir + urutan).padStart(2, '0');
  return `${nama}/${mitra}/SRMP 3 PKU/${tahun}/${nomor}`;
}

function renderLabelList() {
  const jumlah = Math.max(0, parseInt(document.getElementById('jumlah').value) || 0);
  const wrap   = document.getElementById('label-list');
  wrap.innerHTML = '';

  for (let i = 1; i <= jumlah; i++) {
    const idx     = i - 1;
    const current = labelValues[idx];
    const val     = (current && current.edited) ? current.value : defaultLabel(i);
    labelValues[idx] = { value: val, edited: current ? current.edited : false };

    const row = document.createElement('div');
    row.style.cssText = 'display:flex;align-items:center;gap:10px;margin-bottom:8px';
    row.innerHTML = `
      <span style="flex-shrink:0;width:64px;font-size:12.5px;font-weight:700;color:var(--tx-soft)">Unit ${i}</span>
      <input type="text" name="label[]" class="form-control label-input" data-idx="${idx}"
             value="${val.replace(/"/g, '&quot;')}" required>
      <input type="hidden" name="label_manual[]" value="${labelValues[idx].edited ? '1' : '0'}">
    `;
    wrap.appendChild(row);
  }

  wrap.querySelectorAll('.label-input').forEach(inp => {
    inp.addEventListener('input', () => {
      const idx = +inp.dataset.idx;
      labelValues[idx] = { value: inp.value, edited: true };
      inp.nextElementSibling.value = '1';
    });
  });
}

document.getElementById('nama_barang').addEventListener('input', () => { renderLabelList(); muatNomor(); });
document.getElementById('jumlah').addEventListener('input', renderLabelList);
document.getElementById('cd-mitra-menu')?.addEventListener('click', () => setTimeout(() => { isiSaranNama(); renderLabelList(); muatNomor(); }, 0));

document.getElementById('btn-reset-label').addEventListener('click', () => {
  labelValues = [];
  renderLabelList();
});

renderLabelList();
isiSaranNama();
muatNomor();
</script>
@endpush

@endsection