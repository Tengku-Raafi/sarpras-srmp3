{{-- Dropdown pilihan ikon mitra (hanya untuk logo, tidak mengubah nama mitra) --}}
@php
  $ikonAktif = array_key_exists($dipilih, \App\Models\Kategori::IKON) ? $dipilih : \App\Models\Kategori::IKON_DEFAULT;
  $infoAktif = \App\Models\Kategori::IKON[$ikonAktif];
@endphp
<div class="ikon-dd" id="ikonDd">
  <input type="hidden" name="ikon" id="ikonInput" value="{{ $ikonAktif }}">
  <button type="button" class="ikon-dd-btn" id="ikonDdBtn" aria-haspopup="listbox" aria-expanded="false">
    <span class="ikon-dd-cur">
      <i class="bi {{ $ikonAktif }}" id="ikonDdIcon" style="color:{{ $infoAktif['color'] }}"></i>
      <span id="ikonDdLabel">{{ $infoAktif['label'] }}</span>
    </span>
    <i class="bi bi-chevron-down ikon-dd-arrow"></i>
  </button>
  <ul class="ikon-dd-menu" id="ikonDdMenu" role="listbox">
    @foreach(\App\Models\Kategori::IKON as $kode => $info)
      <li role="option" class="ikon-dd-item {{ $ikonAktif === $kode ? 'active' : '' }}"
          data-value="{{ $kode }}" data-label="{{ $info['label'] }}" data-color="{{ $info['color'] }}">
        <i class="bi {{ $kode }}" style="color:{{ $info['color'] }}"></i>
        <span>{{ $info['label'] }}</span>
        <i class="bi bi-check-lg ikon-dd-check"></i>
      </li>
    @endforeach
  </ul>
</div>

@push('styles')
<style>
  .form-card:has(.ikon-dd) { position:relative; z-index:20; }
  .ikon-dd { position:relative; width:100%; }
  .ikon-dd-btn { width:100%; display:flex; align-items:center; justify-content:space-between; gap:10px;
                 padding:10px 14px; border:1.5px solid var(--border); border-radius:12px; background:white;
                 font-size:14px; color:inherit; cursor:pointer; text-align:left; }
  .ikon-dd-btn:focus-visible, .ikon-dd.open .ikon-dd-btn { border-color:var(--primary); outline:none; box-shadow:0 0 0 3px rgba(192,57,43,.15); }
  .ikon-dd-cur { display:flex; align-items:center; gap:10px; min-width:0; }
  .ikon-dd-cur i, .ikon-dd-item > i:first-child { font-size:20px; width:24px; text-align:center; flex-shrink:0; }
  .ikon-dd-arrow { font-size:12px; transition:transform .15s; }
  .ikon-dd.open .ikon-dd-arrow { transform:rotate(180deg); }
  .ikon-dd-menu { display:none; position:absolute; z-index:50; left:0; right:0; top:calc(100% + 6px); margin:0; padding:6px;
                  list-style:none; max-height:260px; overflow-y:auto; -webkit-overflow-scrolling:touch;
                  background:white; border:1.5px solid var(--border); border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.12); }
  .ikon-dd.open .ikon-dd-menu { display:block; }
  /* Kalau di bawah tidak cukup tempat, menu dibuka ke atas supaya tidak terpotong layar */
  .ikon-dd.drop-up .ikon-dd-menu { top:auto; bottom:calc(100% + 6px); }
  .ikon-dd-item { display:flex; align-items:center; gap:10px; padding:10px; border-radius:8px; cursor:pointer; font-size:14px; }
  .ikon-dd-item:hover { background:#f1f5f9; }
  .ikon-dd-item.active { background:#fff7f6; font-weight:600; }
  .ikon-dd-check { margin-left:auto; color:var(--primary); visibility:hidden; }
  .ikon-dd-item.active .ikon-dd-check { visibility:visible; }
  [data-theme="dark"] .ikon-dd-btn { background:transparent; }
  [data-theme="dark"] .ikon-dd-menu { background:#1e293b; }
  [data-theme="dark"] .ikon-dd-item:hover, [data-theme="dark"] .ikon-dd-item.active { background:rgba(255,255,255,.08); }
</style>
@endpush

@push('scripts')
<script>
(function(){
  const dd = document.getElementById('ikonDd'); if(!dd) return;
  const btn = document.getElementById('ikonDdBtn'), menu = document.getElementById('ikonDdMenu');
  const input = document.getElementById('ikonInput'), icon = document.getElementById('ikonDdIcon'), label = document.getElementById('ikonDdLabel');
  // Posisi menu: ke bawah kalau muat, kalau mentok layar pindah ke atas
  const place = () => {
    const r = btn.getBoundingClientRect(), vh = window.innerHeight;
    const below = vh - r.bottom - 12, above = r.top - 12;
    const want  = Math.min(260, menu.scrollHeight || 260);
    const up    = below < want && above > below;
    dd.classList.toggle('drop-up', up);
    menu.style.maxHeight = Math.max(120, Math.min(260, up ? above : below)) + 'px';
  };
  const setOpen = o => {
    dd.classList.toggle('open', o);
    btn.setAttribute('aria-expanded', o);
    if (o) place();
  };
  window.addEventListener('resize', () => { if (dd.classList.contains('open')) place(); });
  window.addEventListener('scroll', () => { if (dd.classList.contains('open')) place(); }, { passive:true });
  btn.addEventListener('click', e => { e.stopPropagation(); setOpen(!dd.classList.contains('open')); });
  menu.addEventListener('click', e => {
    const li = e.target.closest('.ikon-dd-item'); if(!li) return;
    input.value = li.dataset.value;
    icon.className = 'bi ' + li.dataset.value; icon.style.color = li.dataset.color;
    label.textContent = li.dataset.label;
    menu.querySelectorAll('.ikon-dd-item').forEach(x => x.classList.toggle('active', x === li));
    setOpen(false);
  });
  document.addEventListener('click', e => { if(!dd.contains(e.target)) setOpen(false); });
  document.addEventListener('keydown', e => { if(e.key === 'Escape') setOpen(false); });
})();
</script>
@endpush
