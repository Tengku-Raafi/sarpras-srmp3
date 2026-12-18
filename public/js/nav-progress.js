/* Bar progres tipis di atas layar: umpan balik instan saat klik tautan / kirim form,
   jadi halaman tidak terasa "menggantung" sambil menunggu server. */
(function () {
  var bar = document.createElement('div');
  bar.id = 'navProgress';
  bar.setAttribute('aria-hidden', 'true');
  document.documentElement.appendChild(bar);

  var timer = null, width = 0;

  function start() {
    clearInterval(timer);
    width = 8;
    bar.style.transition = 'none';
    bar.style.opacity = '1';
    bar.style.width = width + '%';
    void bar.offsetWidth;
    bar.style.transition = 'width .25s ease, opacity .25s ease';
    // Melambat mendekati 90%, tidak pernah penuh sebelum halaman benar-benar pindah
    var mulai = Date.now();
    timer = setInterval(function () {
      width += (90 - width) * 0.08;
      bar.style.width = width + '%';
      if (Date.now() - mulai > 20000) reset();   // pengaman: unduhan/aksi yang tidak pindah halaman
    }, 200);
  }

  function reset() {
    clearInterval(timer);
    bar.style.opacity = '0';
    bar.style.width = '0';
  }

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-progress')) return;
    var href = a.getAttribute('href') || '';
    if (!href || href.charAt(0) === '#' || /^(javascript:|mailto:|tel:)/i.test(href)) return;
    try { if (new URL(a.href, location.href).origin !== location.origin) return; } catch (_) { return; }
    if (a.hasAttribute('data-bs-toggle')) return;
    // Tautan unduhan/cetak tidak memindah halaman, jadi bar tidak perlu muncul
    if (/(export|excel|pdf|cetak|print|download|unduh)/i.test(new URL(a.href, location.href).pathname)) return;
    start();
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    setTimeout(function () {
      if (e.defaultPrevented || (form && form.target === '_blank')) return;
      if (form && /(export|excel|pdf|cetak|print|download|unduh)/i.test(form.getAttribute('action') || '')) return;
      start();
    }, 0);
  });

  window.addEventListener('pageshow', reset);   // tombol Back / cache browser
  window.addEventListener('pagehide', function () { clearInterval(timer); });
})();
