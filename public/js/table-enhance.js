/*
 * Tabel rapi: teks panjang dipotong "…", ketuk/klik untuk membuka penuh.
 * Berlaku untuk semua sel .td-clip di tabel .table-cards.
 */
(function () {
  'use strict';

  function measure(el) {
    if (el.classList.contains('is-open')) return;
    var over = el.scrollWidth > el.clientWidth + 1;
    el.classList.toggle('is-truncated', over);
    if (over) {
      el.setAttribute('title', (el.textContent || '').replace(/\s+/g, ' ').trim());
    } else {
      el.removeAttribute('title');
    }
  }

  function measureAll() {
    document.querySelectorAll('.table-cards .td-clip').forEach(measure);
  }

  document.addEventListener('click', function (e) {
    if (e.target.closest('a, button, input, select, label')) return;
    var el = e.target.closest('.table-cards .td-clip');
    if (!el) return;
    if (el.classList.contains('is-open')) {
      el.classList.remove('is-open');
      requestAnimationFrame(function () { measure(el); });
    } else if (el.classList.contains('is-truncated')) {
      el.classList.add('is-open');
      el.removeAttribute('title');
    }
  });

  var timer;
  window.addEventListener('resize', function () {
    clearTimeout(timer);
    timer = setTimeout(measureAll, 120);
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', measureAll);
  } else {
    measureAll();
  }
  window.addEventListener('load', measureAll);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(measureAll);
})();
