/* ============================================================
   SARPRAS SRMP3 — Custom Dropdown JS
   Menu di-append ke body (position:fixed) agar tidak terpotong
   Taruh di public/js/custom-dropdown.js
   ============================================================ */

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