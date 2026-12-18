/* ============================================================
   SARPRAS SRMP3 — Custom Dropdown JS
   Menu di-append ke body (position:fixed) agar tidak terpotong
   Taruh di public/js/custom-dropdown.js
   ============================================================ */

/* ── Kolom cari di dalam dropdown ─────────────────────────────
   Otomatis aktif untuk menu ruangan / barang / label (unit), atau menu
   mana pun yang diberi atribut data-search. Aman dipanggil berulang
   (menu yang di-render ulang lewat innerHTML otomatis dapat kolom cari lagi). */
const CD_SEARCH_PLACEHOLDER = { ruangan: 'Cari nama ruangan...', barang: 'Cari nama barang...', label: 'Cari kode unit...' };

function cdSearchKind(menu) {
  const m = /^cd-(ruangan|barang|label)-menu/.exec(menu.id || '');
  if (m) return m[1];
  return menu.hasAttribute('data-search') ? 'umum' : null;
}

function cdFilterMenu(menu, q) {
  q = q.trim().toLowerCase();
  let shown = 0;
  menu.querySelectorAll('.cd-option').forEach(o => {
    const hit = !q || o.textContent.toLowerCase().includes(q);
    o.style.display = hit ? '' : 'none';
    o.classList.remove('cd-active');
    if (hit) shown++;
  });
  const empty = menu.querySelector('.cd-search-empty');
  if (empty) empty.style.display = shown ? 'none' : 'block';
}

function cdSetupSearch(menu) {
  const kind = cdSearchKind(menu);
  const ada  = menu.querySelector('.cd-search');
  const hasOptions = menu.querySelector('.cd-option');
  if (!kind || !hasOptions) { ada?.remove(); menu.classList.remove('cd-searchable'); return; }
  if (ada) return;

  const bar = document.createElement('div');
  bar.className = 'cd-search';
  bar.innerHTML = '<i class="bi bi-search"></i><input type="text" class="cd-search-input" autocomplete="off" spellcheck="false">';
  const input = bar.querySelector('input');
  input.placeholder = CD_SEARCH_PLACEHOLDER[kind] || 'Cari...';
  menu.classList.add('cd-searchable');
  menu.prepend(bar);

  const empty = document.createElement('div');
  empty.className = 'cd-search-empty';
  empty.style.display = 'none';
  empty.innerHTML = '<i class="bi bi-inbox"></i>Tidak ditemukan';
  menu.append(empty);

  input.addEventListener('input', () => cdFilterMenu(menu, input.value));
  input.addEventListener('keydown', e => {
    const vis = Array.from(menu.querySelectorAll('.cd-option')).filter(o => o.style.display !== 'none');
    const cur = vis.findIndex(o => o.classList.contains('cd-active'));
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      if (!vis.length) return;
      vis.forEach(o => o.classList.remove('cd-active'));
      const next = e.key === 'ArrowDown' ? Math.min(cur + 1, vis.length - 1) : Math.max(cur - 1, 0);
      vis[next].classList.add('cd-active');
      vis[next].scrollIntoView({ block: 'nearest' });
    } else if (e.key === 'Enter') {
      e.preventDefault();
      (vis[cur] || vis[0])?.click();
    }
  });
}

function initDropdown(triggerId, menuId, displayId, valId) {
  const trigger = document.getElementById(triggerId);
  const menuSrc = document.getElementById(menuId);
  const display = document.getElementById(displayId);
  const val     = document.getElementById(valId);
  if (!trigger || !menuSrc) return;

  // Pindahkan menu ke body supaya tidak terpotong card/table
  menuSrc.style.position = 'fixed';
  menuSrc.style.zIndex   = '99999';
  menuSrc.style.display  = 'none';
  // Hapus transition opacity karena pakai display:none/block
  menuSrc.style.opacity  = '1';
  menuSrc.style.transform = 'none';
  menuSrc.style.pointerEvents = 'all';
  document.body.appendChild(menuSrc);
  cdSetupSearch(menuSrc);

  const arrow = trigger.querySelector('svg, .cd-arrow');

  function reposition() {
    const r          = trigger.getBoundingClientRect();
    const spaceBelow = window.innerHeight - r.bottom - 8;
    const spaceAbove = r.top - 8;
    const menuH      = Math.min(320, Math.max(spaceBelow, spaceAbove));

    menuSrc.style.width = r.width + 'px';
    menuSrc.style.left  = r.left  + 'px';
    menuSrc.style.maxHeight = menuH + 'px';
    menuSrc.style.overflowY = 'auto';

    // Cari div list di dalam menu (kalau ada)
    const innerList = menuSrc.querySelector('[style*="max-height"], .cd-barang-list');
    if (innerList) innerList.style.maxHeight = Math.max(100, menuH - 56) + 'px';

    if (spaceBelow >= Math.min(200, menuH)) {
      menuSrc.style.top    = (r.bottom + 4) + 'px';
      menuSrc.style.bottom = 'auto';
    } else {
      menuSrc.style.bottom = (window.innerHeight - r.top + 4) + 'px';
      menuSrc.style.top    = 'auto';
    }
  }

  function openMenu() {
    closeAllDropdowns();
    reposition();
    menuSrc.style.display = 'block';
    trigger.classList.add('open');
    if (arrow) arrow.style.transform = 'rotate(180deg)';
    trigger.setAttribute('aria-expanded', 'true');

    // Kolom cari: kosongkan dan langsung fokus supaya bisa langsung mengetik
    const cari = menuSrc.querySelector('.cd-search-input');
    if (cari) {
      cari.value = '';
      cdFilterMenu(menuSrc, '');
      menuSrc.scrollTop = 0;
      setTimeout(() => cari.focus({ preventScroll: true }), 0);
    }
  }

  function closeMenu() {
    menuSrc.style.display = 'none';
    trigger.classList.remove('open');
    if (arrow) arrow.style.transform = '';
    trigger.setAttribute('aria-expanded', 'false');
  }

  // initDropdown() bisa dipanggil berkali-kali untuk elemen yang sama
  // (misal tiap kali menu di-render ulang lewat JS, seperti dropdown
  // Barang/Unit yang isinya berubah-ubah). Listener trigger/keyboard
  // di bawah ini cukup dipasang SEKALI saja — kalau dipasang ulang tiap
  // kali, klik pada tombol akan memicu banyak listener sekaligus
  // (buka lalu langsung tertutup lagi di klik yang sama).
  if (!trigger.dataset.cdInit) {
    trigger.addEventListener('click', e => {
      e.stopPropagation();
      menuSrc.style.display === 'block' ? closeMenu() : openMenu();
    });

    trigger.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); trigger.click(); }
      if (e.key === 'Escape') closeMenu();
    });

    // Reposisi saat scroll
    window.addEventListener('scroll', () => {
      if (menuSrc.style.display === 'block') reposition();
    }, { passive: true });

    trigger.dataset.cdInit = '1';
  }

  const opts = menuSrc.querySelectorAll('.cd-option');
  opts.forEach(opt => {
    opt.addEventListener('click', e => {
      e.stopPropagation();
      opts.forEach(o => o.classList.remove('selected'));
      opt.classList.add('selected');
      display.textContent = opt.dataset.label;
      display.className   = 'cd-selected';
      val.value           = opt.dataset.val;
      trigger.closest('.cd-wrap')?.classList.remove('has-error');
      closeMenu();
    });
  });

  // Simpan referensi closeMenu di element untuk closeAllDropdowns
  trigger._closeMenu = closeMenu;
}

function closeAllDropdowns() {
  document.querySelectorAll('.cd-trigger').forEach(t => {
    if (t._closeMenu) t._closeMenu();
    else {
      t.classList.remove('open');
      t.setAttribute('aria-expanded', 'false');
    }
  });
}

function validateDropdownsOnSubmit(formId, valIds) {
  const form = document.getElementById(formId);
  if (!form) return;
  form.addEventListener('submit', e => {
    let valid = true;
    valIds.forEach(id => {
      const el = document.getElementById(id);
      if (el && !el.value) {
        el.closest('.cd-wrap')?.classList.add('has-error');
        valid = false;
      }
    });
    if (!valid) e.preventDefault();
  });
}

document.addEventListener('click', e => {
  if (!e.target.closest('.cd-trigger') && !e.target.closest('.cd-menu')) {
    closeAllDropdowns();
  }
});

// ── Dropdown filter (komponen <x-filter-dropdown>) ──────────────
function initFilterDropdown(uid, valId, autoSubmit) {
  const trigger = document.getElementById(uid + '-trigger');
  const menu    = document.getElementById(uid + '-menu');
  const val     = document.getElementById(valId);
  if (!trigger || !menu || !val) return;

  let last = val.value;
  initDropdown(uid + '-trigger', uid + '-menu', uid + '-display', valId);

  const opts = Array.from(menu.querySelectorAll('.cd-option'));
  const isOpen = () => menu.style.display === 'block';
  const focusSelected = () => (menu.querySelector('.cd-option.selected') || opts[0])?.focus();

  opts.forEach(opt => opt.addEventListener('click', () => {
    trigger.focus({ preventScroll: true });
    if (val.value === last) return;
    last = val.value;
    val.dispatchEvent(new Event('change', { bubbles: true }));
    if (autoSubmit) val.form?.submit();
  }));

  // Dijalankan setelah handler bawaan initDropdown (menu sudah terbuka)
  trigger.addEventListener('click', () => {
    if (!isOpen()) return;
    // jaga menu tetap di dalam layar
    const maxLeft = document.documentElement.clientWidth - menu.offsetWidth - 8;
    menu.style.left = Math.max(8, Math.min(parseFloat(menu.style.left), maxLeft)) + 'px';
    focusSelected();
  });

  trigger.addEventListener('keydown', e => {
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      isOpen() ? focusSelected() : trigger.click();
    }
  });

  menu.addEventListener('keydown', e => {
    const i = opts.indexOf(document.activeElement);
    if (e.key === 'ArrowDown') { e.preventDefault(); opts[Math.min(i + 1, opts.length - 1)].focus(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); opts[Math.max(i - 1, 0)].focus(); }
    else if ((e.key === 'Enter' || e.key === ' ') && i > -1) { e.preventDefault(); opts[i].click(); }
    else if (e.key === 'Escape' || e.key === 'Tab') {
      e.preventDefault();
      trigger._closeMenu();
      trigger.focus();
    }
  });
}
