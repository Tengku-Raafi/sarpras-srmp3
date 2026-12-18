/*
 * Kartu yang bisa dibuka-tutup di HP (mis. Informasi Laporan).
 * Di laptop kartu selalu terbuka; di HP awalnya tertutup, ketuk judul/panah untuk membuka.
 */
(function () {
  'use strict';
  var mobile = window.matchMedia('(max-width: 768px)');

  document.addEventListener('click', function (e) {
    var head = e.target.closest('.collapsible-card .collapse-head');
    if (!head || !mobile.matches) return;
    var card = head.closest('.collapsible-card');
    var open = card.classList.toggle('is-open');
    head.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();
