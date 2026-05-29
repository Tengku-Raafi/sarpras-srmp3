@extends('layouts.app')
@section('title','Ajukan Peminjaman')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
/* ══════════════════════════════════════════════
   FLATPICKR — Clean Minimal + Gradient Header
   ══════════════════════════════════════════════ */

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

/* ── Header gradient ── */
.flatpickr-months {
  background: linear-gradient(135deg, #1B2E4A 0%, #2E5090 100%) !important;
  padding: 16px 12px 14px !important;
  align-items: center;
}
.flatpickr-month {
  background: transparent !important;
  height: 32px !important;
  color: white !important;
  fill: white !important;
}
.flatpickr-current-month {
  font-size: 15px !important;
  font-weight: 800 !important;
  color: white !important;
  padding-top: 2px !important;
  width: 100% !important;
  left: 0 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 6px !important;
}
.flatpickr-current-month .cur-month {
  font-weight: 800 !important;
  color: white !important;
  font-family: 'Nunito', sans-serif !important;
  letter-spacing: .3px;
}
.flatpickr-current-month .flatpickr-monthDropdown-months {
  background: transparent !important;
  color: white !important;
  font-family: 'Nunito', sans-serif !important;
  font-weight: 800 !important;
  font-size: 15px !important;
  border: none !important;
  outline: none !important;
  cursor: pointer;
  -webkit-appearance: none;
  appearance: none;
  padding: 0;
}
.flatpickr-current-month .flatpickr-monthDropdown-months option {
  background: #1B2E4A !important;
  color: white !important;
}
.flatpickr-current-month input.cur-year {
  color: white !important;
  font-family: 'Nunito', sans-serif !important;
  font-weight: 800 !important;
  font-size: 15px !important;
  border: none !important;
  background: transparent !important;
  padding: 0 2px !important;
  width: 52px !important;
}
.flatpickr-current-month input.cur-year:focus { outline: none !important; }
.numInputWrapper span { display: none !important; }

/* Panah navigasi */
.flatpickr-prev-month,
.flatpickr-next-month {
  top: 14px !important;
  padding: 6px 12px !important;
  color: rgba(255,255,255,.65) !important;
  fill: rgba(255,255,255,.65) !important;
  transition: all .15s !important;
}
.flatpickr-prev-month:hover,
.flatpickr-next-month:hover {
  color: white !important;
  fill: white !important;
  background: rgba(255,255,255,.12) !important;
  border-radius: 8px !important;
}
.flatpickr-prev-month svg,
.flatpickr-next-month svg {
  fill: inherit !important;
  width: 13px; height: 13px;
}

/* ── Nama hari ── */
.flatpickr-weekdays {
  background: white !important;
  padding: 12px 12px 4px !important;
}
span.flatpickr-weekday {
  font-family: 'Nunito', sans-serif !important;
  font-size: 10px !important;
  font-weight: 700 !important;
  color: #C0392B !important;
  letter-spacing: .8px !important;
  text-transform: uppercase !important;
  background: transparent !important;
}

/* Divider tipis */
.flatpickr-weekdays {
  border-bottom: 1px solid #F3F4F6 !important;
}

/* ── Grid hari ── */
.flatpickr-days { width: 320px !important; }
.dayContainer {
  width: 320px !important;
  min-width: 320px !important;
  max-width: 320px !important;
  padding: 10px 12px 14px !important;
  gap: 0 !important;
}
.flatpickr-day {
  font-family: 'Nunito', sans-serif !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  color: #374151 !important;
  border-radius: 10px !important;
  border: none !important;
  height: 38px !important;
  line-height: 38px !important;
  max-width: 38px !important;
  margin: 2px !important;
  transition: background .12s, color .12s, transform .1s !important;
  background: transparent !important;
}
.flatpickr-day:hover:not(.flatpickr-disabled):not(.selected):not(.today) {
  background: #F5F6FA !important;
  color: #1B2E4A !important;
  border: none !important;
  transform: scale(1.08) !important;
}

/* Hari ini */
.flatpickr-day.today {
  background: #FDECEA !important;
  color: #C0392B !important;
  font-weight: 800 !important;
  border: none !important;
}
.flatpickr-day.today:hover {
  background: #FDECEA !important;
  transform: scale(1.08) !important;
}

/* Dipilih */
.flatpickr-day.selected,
.flatpickr-day.selected:hover {
  background: linear-gradient(135deg, #C0392B, #E74C3C) !important;
  border: none !important;
  color: white !important;
  font-weight: 800 !important;
  box-shadow: 0 4px 12px rgba(192,57,43,.35) !important;
  transform: scale(1.1) !important;
}

/* Disabled & bulan lain */
.flatpickr-day.flatpickr-disabled,
.flatpickr-day.flatpickr-disabled:hover {
  color: #E5E7EB !important;
  background: transparent !important;
  cursor: not-allowed !important;
  transform: none !important;
}
.flatpickr-day.prevMonthDay,
.flatpickr-day.nextMonthDay {
  color: #D1D5DB !important;
  background: transparent !important;
}

/* ── Input field ── */
.date-input-wrap { position: relative; }
.date-input-wrap .form-control {
  padding-right: 42px;
  cursor: pointer;
  caret-color: transparent;
  font-weight: 600;
}
.date-input-wrap .form-control:focus {
  border-color: #C0392B !important;
  box-shadow: 0 0 0 3px rgba(192,57,43,.1) !important;
}
.date-input-wrap .cal-icon {
  position: absolute;
  right: 13px;
  top: 50%;
  transform: translateY(-50%);
  color: #C0392B;
  font-size: 15px;
  pointer-events: none;
  opacity: .8;
}
</style>
@endpush

@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Ajukan Peminjaman Barang</h1>
    <p class="page-subtitle">Isi formulir permohonan peminjaman fasilitas sekolah</p>
  </div>
  <a href="{{ route('peminjaman-barang.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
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
             value="{{ old('nama_kegiatan') }}"
             placeholder="Contoh: Seminar Alumni" required>
      @error('nama_kegiatan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
      <label class="form-label">Catatan</label>
      <input type="text" name="catatan" class="form-control"
             value="{{ old('catatan') }}"
             placeholder="Keterangan tambahan (opsional)">
    </div>

    <div class="col-md-4">
      <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
               placeholder="Pilih tanggal pinjam" readonly required>
        <i class="bi bi-calendar3 cal-icon"></i>
      </div>
      @error('tanggal_pinjam')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
      <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
      <div class="date-input-wrap">
        <input type="text" name="tanggal_kembali" id="tanggal_kembali" class="form-control"
               value="{{ old('tanggal_kembali') }}"
               placeholder="Pilih tanggal kembali" readonly required>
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

  <table>
    <thead>
      <tr>
        <th>Barang</th>
        <th style="width:130px">Jumlah</th>
        <th style="width:40px"></th>
      </tr>
    </thead>
    <tbody id="itemsTable">
      <tr class="item-row">
        <td>
          <select name="barang_ids[]" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($barangs as $b)
              <option value="{{ $b->id }}">{{ $b->kode_barang }} — {{ $b->nama_barang }} ({{ $b->jumlah }} tersedia)</option>
            @endforeach
          </select>
        </td>
        <td>
          <input type="number" name="jumlah[]" class="form-control" value="1" min="1" required>
        </td>
        <td style="text-align:center">
          <button type="button" onclick="removeRow(this)" class="btn-icon btn-delete">
            <i class="bi bi-x-lg"></i>
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<div class="d-flex gap-3 mt-4 anim anim-4">
  <button type="submit" class="btn-primary-custom">
    <i class="bi bi-send"></i> Kirim Permohonan
  </button>
  <a href="{{ route('peminjaman-barang.index') }}" class="btn-outline-custom">Batal</a>
</div>

</form>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
const today    = new Date(); today.setHours(0,0,0,0);
const tomorrow = new Date(today); tomorrow.setDate(tomorrow.getDate() + 1);

const fpPinjam = flatpickr('#tanggal_pinjam', {
  locale       : 'id',
  dateFormat   : 'Y-m-d',
  minDate      : today,
  defaultDate  : '{{ old('tanggal_pinjam', date('Y-m-d')) }}' || today,
  disableMobile: true,
  onChange(sel) {
    if (!sel[0]) return;
    const minK = new Date(sel[0]);
    minK.setDate(minK.getDate() + 1);
    fpKembali.set('minDate', minK);
    if (fpKembali.selectedDates[0] && fpKembali.selectedDates[0] <= sel[0]) {
      fpKembali.setDate(minK);
    }
  }
});

const fpKembali = flatpickr('#tanggal_kembali', {
  locale       : 'id',
  dateFormat   : 'Y-m-d',
  minDate      : tomorrow,
  defaultDate  : '{{ old('tanggal_kembali') }}' || null,
  disableMobile: true,
});

const barangOptions = `{!! collect($barangs)->map(fn($b) => '<option value="'.$b->id.'">'.$b->kode_barang.' — '.$b->nama_barang.' ('.$b->jumlah.' tersedia)</option>')->implode('') !!}`;

function addRow() {
  const row = document.querySelector('.item-row').cloneNode(true);
  row.querySelector('select').innerHTML = '<option value="">-- Pilih Barang --</option>' + barangOptions;
  row.querySelector('input[type="number"]').value = 1;
  document.getElementById('itemsTable').appendChild(row);
}

function removeRow(btn) {
  if (document.querySelectorAll('.item-row').length > 1) btn.closest('tr').remove();
}
</script>
@endpush

@endsection