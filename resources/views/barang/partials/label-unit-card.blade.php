{{--
  Kartu satu unit label, dipakai di barang/show.
  Dibuat 2 baris (bukan 1 baris sejajar) supaya kode label yang panjang dan
  tanpa spasi tetap dapat lebar penuh untuk wrap, dan badge gudang tidak
  memepetkannya sampai jadi wrap per-huruf di layar sempit.
  Variabel yang dibutuhkan: $label, $dotColor (closure kondisi -> warna).
--}}
<div class="label-unit-view-card">
  <div class="label-unit-view-top">
    <span class="label-unit-view-dot" style="background:{{ $dotColor($label->kondisi) }}"></span>
    <span class="label-unit-view-badge">Unit {{ $label->urutan }}</span>
    @if($label->gudang)
      <span class="badge-status label-unit-view-gudang" style="background:#DBEAFE;color:#1E40AF">
        <i class="bi bi-building"></i> {{ $label->gudang->nama_gudang }}
      </span>
    @else
      <span class="badge-status label-unit-view-gudang" style="background:var(--chip-bg);color:var(--tx-soft)">
        <i class="bi bi-slash-circle"></i> Tanpa Gudang
      </span>
    @endif
  </div>
  <div class="label-unit-view-code">{{ $label->kode_label }}</div>
</div>