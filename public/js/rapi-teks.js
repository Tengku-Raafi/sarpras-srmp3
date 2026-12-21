/* Teks panjang dibuat rata kiri-kanan, kata dipenggal per suku kata (soft hyphen). */
(function () {
  var SKIP = 'table,.table-card,.table-cards,.detail-row,.collapse-summary,.riw-list,.tujuan-item,.unit-check-row,button,a.btn,input,textarea,select,option,script,style,nav,.sidebar,.topbar,h1,h2,h3,h4,h5,h6,code,pre,svg,[contenteditable]';
  var VOKAL = /^[aiueo]$/i;

  function penggal(kata) {
    var u = kata.match(/ng|ny|sy|kh|[a-z]/gi), hasil = '', adaVokal = false, pos = 0;
    for (var i = 0; i < u.length; i++) {
      if (adaVokal && !VOKAL.test(u[i]) && VOKAL.test(u[i + 1] || '') && pos >= 2 && kata.length - pos >= 3) hasil += '\u00AD';
      if (VOKAL.test(u[i])) adaVokal = true;
      hasil += u[i];
      pos += u[i].length;
    }
    return hasil;
  }

  function rapikan(el) {
    if (el.dataset.rapi || el.closest(SKIP)) return;
    var teks = Array.prototype.filter.call(el.childNodes, function (n) { return n.nodeType === 3; });
    // hanya blok yang memang berisi kalimat panjang
    if (!teks.length || el.textContent.trim().length < (matchMedia('(max-width: 768px)').matches ? 110 : 70)) return;
    var gaya = getComputedStyle(el);
    if (gaya.display === 'inline' || !/^(left|start|justify)$/.test(gaya.textAlign)) return;
    el.dataset.rapi = '1';
    el.style.textAlign = 'justify';
    el.style.textAlignLast = 'left';
    var jalan = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), n;
    while ((n = jalan.nextNode())) {
      if (n.parentElement.closest(SKIP)) continue;
      // lewati email, URL, kode, dan nama berhuruf kapital
      n.nodeValue = n.nodeValue.replace(/\S+/g, function (t) {
        var m = t.match(/^([("']*)([a-z]{6,})([)"'.,;:!?]*)$/);
        return m ? m[1] + penggal(m[2]) + m[3] : t;
      });
    }
  }

  function semua(akar) {
    if (akar.nodeType !== 1) return;
    rapikan(akar);
    akar.querySelectorAll('p,div,li,span,small,label,dd').forEach(rapikan);
  }

  semua(document.body);
  new MutationObserver(function (daftar) {
    daftar.forEach(function (d) { d.addedNodes.forEach(semua); });
  }).observe(document.body, { childList: true, subtree: true });
})();
