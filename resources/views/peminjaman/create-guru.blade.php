@extends('layouts.app')
@section('title','Ajukan Peminjaman')

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Ajukan Peminjaman Barang</h1>
    <p class="page-subtitle">Isi formulir permohonan peminjaman fasilitas sekolah</p>
  </div>
</div>

<form method="POST" action="{{ route('peminjaman-barang.store') }}">
@csrf

<div class="form-card anim anim-2">
  <div class="form-section-title">
    <i class="bi bi-bag-check me-2" style="color:var(--primary)"></i>Informasi Peminjaman
  </div>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
      <input type="text" name="nama_kegiatan" class="form-control"
             value="{{ old('nama_kegiatan') }}" placeholder="Contoh: Seminar Alumni" required>
      @error('nama_kegiatan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label class="form-label">Catatan</label>
      <input type="text" name="catatan" class="form-control"
             value="{{ old('catatan') }}" placeholder="Keterangan tambahan (opsional)">
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" placeholder="Pilih tanggal pinjam" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
      @error('tanggal_pinjam')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-4">
      <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_kembali" id="tanggal_kembali" class="form-control"
               value="{{ old('tanggal_kembali') }}" placeholder="Pilih tanggal kembali" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
      @error('tanggal_kembali')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
  </div>
</div>

<div class="form-card mt-3 anim anim-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="form-section-title mb-0" style="border:none;padding:0">
      <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Barang yang Dipinjam
    </div>
    <button type="button" onclick="addRow()" class="btn-outline-custom btn-sm-custom">
      <i class="bi bi-plus-lg"></i> Tambah Barang
    </button>
  </div>
  @error('barang_ids')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
  <div class="item-head"><span>Barang</span><span class="ih-jml">Jumlah</span><span class="ih-del"></span></div>
  <div id="itemsTable"></div>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-send"></i> Kirim Permohonan
  </button>
  <a href="{{ route('peminjaman-barang.index') }}" class="btn-outline-custom">Batal</a>
</div>
</form>

@push('scripts')
<style>
  /* Barang | Jumlah | Hapus selalu satu baris, juga di layar HP */
  .item-head,.item-row{display:flex;align-items:center;gap:8px}
  .item-head{font-size:11px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:var(--text-muted);padding:0 2px 6px;border-bottom:1px solid var(--border);margin-bottom:10px}
  .item-head span:first-child{flex:1;min-width:0}
  .item-head .ih-jml{width:72px;text-align:center}
  .item-head .ih-del{width:36px}
  .item-row{margin-bottom:8px}
  .item-row .it-barang{flex:1;min-width:0;position:relative}
  .item-row .it-jml{width:72px;flex-shrink:0}
  .item-row .it-jml input{text-align:center;padding-left:6px;padding-right:6px;min-height:42px}
  .item-row .it-del{width:36px;flex-shrink:0;display:flex;justify-content:center}
  .item-row .b-trigger{padding-left:10px;padding-right:8px}
  .item-row .b-trigger>span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
</style>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
const today    = new Date(); today.setHours(0,0,0,0);
const tomorrow = new Date(today); tomorrow.setDate(tomorrow.getDate() + 1);
const fpPinjam = flatpickr('#tanggal_pinjam', {
  locale:'id', dateFormat:'Y-m-d', minDate:today, disableMobile:true,
  defaultDate:'{{ old("tanggal_pinjam", date("Y-m-d")) }}' || today,
  onChange(sel) {
    if (!sel[0]) return;
    const minK = new Date(sel[0]); minK.setDate(minK.getDate()+1);
    fpKembali.set('minDate', minK);
    if (fpKembali.selectedDates[0] && fpKembali.selectedDates[0] <= sel[0]) fpKembali.setDate(minK);
  }
});
const fpKembali = flatpickr('#tanggal_kembali', {
  locale:'id', dateFormat:'Y-m-d', minDate:tomorrow, disableMobile:true,
  defaultDate:'{{ old("tanggal_kembali") }}' || null,
});

const BARANGS = [
  @foreach($barangs as $b)
  { id:{{ $b->id }}, label:@json($b->nama_barang), kode:@json($b->kode_barang), stok:{{ $b->jumlah }}, search:@json(strtolower($b->nama_barang . ' ' . $b->kode_barang)) },
  @endforeach
];

const MENU_H = 320; 

function buildOptions() {
  return BARANGS.map(b =>
    `<div class="cd-option" data-val="${b.id}" data-label="${b.label}" data-stok="${b.stok}" data-search="${b.search}"
          style="padding:11px 14px;cursor:pointer;display:flex;align-items:center;gap:10px;font-size:14.5px;font-weight:600;color:var(--tx-body);border-bottom:.5px solid #F3F4F6">
      <i class="bi bi-box-seam" style="color:var(--tx-navy);font-size:15px;opacity:.7;flex-shrink:0"></i>
      <div style="flex:1;min-width:0">
        <div>${b.label}</div>
        <div style="font-size:12px;color:var(--text-muted);font-weight:400">${b.kode} — ${b.stok} tersedia</div>
      </div>
      <span style="color:#C0392B;opacity:0;font-size:15px;font-weight:800;flex-shrink:0">✓</span>
    </div>`
  ).join('');
}

let rowCount = 0;

function closeAll() {
  document.querySelectorAll('.b-popup').forEach(m => m.style.display = 'none');
  document.querySelectorAll('.b-trigger').forEach(t => {
    t.classList.remove('open');
    const svg = t.querySelector('svg');
    if (svg) svg.style.transform = '';
  });
}
document.addEventListener('click', e => {
  if (!e.target.closest('.b-trigger') && !e.target.closest('.b-popup')) closeAll();
});

function buildRow() {
  const id = ++rowCount;

  // Buat row
  const tr = document.createElement('div');
  tr.className = 'item-row';
  tr.innerHTML =
    `<div class="it-barang">
        <input type="hidden" name="barang_ids[]" id="bval-${id}">
        <div class="cd-trigger b-trigger" id="btrig-${id}" tabindex="0"
             style="cursor:pointer;user-select:none;display:flex;align-items:center;justify-content:space-between;gap:6px;min-height:42px">
          <span id="bdisp-${id}" style="color:rgba(100,100,100,.4);font-weight:600;font-size:13.5px">-- Pilih Barang --</span>
          <svg style="width:18px;height:18px;flex-shrink:0;color:#C0392B;transition:transform .2s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="6 9 12 15 18 9"/>
          </svg>
        </div>
    </div>
    <div class="it-jml"><input type="number" name="jumlah[]" id="bjml-${id}" class="form-control" value="1" min="1" required inputmode="numeric"></div>
    <div class="it-del">
      <button type="button" onclick="removeRow(this)" class="btn-icon btn-delete"><i class="bi bi-x-lg"></i></button>
    </div>`;
  document.getElementById('itemsTable').appendChild(tr);

  // Buat popup di body
  const popup = document.createElement('div');
  popup.id        = `bpopup-${id}`;
  popup.className = 'b-popup';
  popup.style.cssText = 'position:fixed;z-index:99999;display:none;background:white;border:1.5px solid #EAECF0;border-radius:12px;box-shadow:0 8px 32px rgba(27,46,74,.14);overflow:hidden';
  popup.innerHTML =
    `<div style="padding:8px 10px;background:linear-gradient(135deg,#1B2E4A,#2E5090)">
      <div style="position:relative">
        <i class="bi bi-search" style="position:absolute;left:9px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.6);font-size:13px;pointer-events:none"></i>
        <input id="bsrch-${id}" type="text" placeholder="Cari nama barang..."
               style="width:100%;padding:7px 10px 7px 30px;border-radius:7px;border:none;background:rgba(255,255,255,.15);color:white;font-size:13px;font-family:'Nunito',sans-serif;font-weight:600;outline:none">
      </div>
    </div>
    <div id="blist-${id}" style="overflow-y:auto">${buildOptions()}</div>
    <div id="bempt-${id}" style="display:none;padding:16px;text-align:center;font-size:13px;color:var(--text-muted)">
      <i class="bi bi-inbox" style="display:block;font-size:22px;margin-bottom:6px;opacity:.4"></i>Barang tidak ditemukan
    </div>`;
  document.body.appendChild(popup);

  const trig  = document.getElementById(`btrig-${id}`);
  const disp  = document.getElementById(`bdisp-${id}`);
  const val   = document.getElementById(`bval-${id}`);
  const jml   = document.getElementById(`bjml-${id}`);
  const srch  = document.getElementById(`bsrch-${id}`);
  const list  = document.getElementById(`blist-${id}`);
  const empt  = document.getElementById(`bempt-${id}`);
  const arrow = trig.querySelector('svg');

  function reposition() {
    const r          = trig.getBoundingClientRect();
    const vw         = window.innerWidth;
    const spaceBelow = window.innerHeight - r.bottom - 8;
    const spaceAbove = r.top - 8;
    const listH      = Math.min(240, Math.max(spaceBelow, spaceAbove) - 56); 

    const minWidth = 280;
    const width    = Math.min(Math.max(r.width, minWidth), vw - 16);
    let left       = r.left;
    if (left + width > vw - 8) left = vw - width - 8; 
    if (left < 8) left = 8;                           

    popup.style.width = width + 'px';
    popup.style.left  = left + 'px';
    list.style.maxHeight = listH + 'px';

    if (spaceBelow >= Math.min(200, listH + 56)) {

      popup.style.top    = (r.bottom + 4) + 'px';
      popup.style.bottom = 'auto';
    } else {

      popup.style.bottom = (window.innerHeight - r.top + 4) + 'px';
      popup.style.top    = 'auto';
    }
  }

  function openPopup() {
    closeAll();
    reposition();
    popup.style.display = 'block';
    trig.classList.add('open');
    arrow.style.transform = 'rotate(180deg)';
    setTimeout(() => srch.focus(), 40);
  }

  function closePopup() {
    popup.style.display = 'none';
    trig.classList.remove('open');
    arrow.style.transform = '';
  }

  trig.addEventListener('click', e => {
    e.stopPropagation();
    popup.style.display === 'block' ? closePopup() : openPopup();
  });

  srch.addEventListener('click', e => e.stopPropagation());
  srch.addEventListener('input', () => {
    const q = srch.value.toLowerCase();
    let n = 0;
    list.querySelectorAll('.cd-option').forEach(o => {
      const show = !q || o.dataset.search.includes(q);
      o.style.display = show ? '' : 'none';
      if (show) n++;
    });
    empt.style.display = n === 0 ? 'block' : 'none';
  });

  list.querySelectorAll('.cd-option').forEach(opt => {
    opt.addEventListener('mouseover', () => { if (!opt.classList.contains('selected')) opt.style.background = '#FFF5F5'; });
    opt.addEventListener('mouseout',  () => { if (!opt.classList.contains('selected')) opt.style.background = ''; });
  });

  list.addEventListener('click', e => {
    e.stopPropagation();
    const opt = e.target.closest('.cd-option');
    if (!opt) return;
    // Reset semua
    list.querySelectorAll('.cd-option').forEach(o => {
      o.classList.remove('selected');
      o.style.background = '';
      o.querySelector('span[style*="opacity"]').style.opacity = '0';
    });
    // Set terpilih
    opt.classList.add('selected');
    opt.style.background = '#FDECEA';
    opt.querySelector('span[style*="opacity"]').style.opacity = '1';
    disp.textContent   = opt.dataset.label;
    disp.style.color   = 'var(--tx-strong)';
    disp.style.fontWeight = '700';
    val.value = opt.dataset.val;
    jml.max   = opt.dataset.stok;
    // Reset search
    srch.value = '';
    list.querySelectorAll('.cd-option').forEach(o => o.style.display = '');
    empt.style.display = 'none';
    closePopup();
  });

  window.addEventListener('scroll', () => {
    if (popup.style.display === 'block') reposition();
  }, { passive: true });

  tr._removePopup = () => popup.remove();
}

function removeRow(btn) {
  if (document.querySelectorAll('#itemsTable .item-row').length <= 1) return;
  const tr = btn.closest('.item-row');
  if (tr._removePopup) tr._removePopup();
  tr.remove();
}

function addRow() { buildRow(); }

buildRow();
</script>
@endpush

@endsection