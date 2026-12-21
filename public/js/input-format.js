/* Format otomatis saat mengetik: No. HP -> 0812-3456-7890, NIP -> 12345678 123456 1 123
   Berlaku untuk semua <input name="no_hp"> dan <input name="nip">.
   Server tetap menormalkan nilainya (strip spasi/tanda hubung), jadi data yang tersimpan tetap angka. */
(function () {
  'use strict';

  const digitsBefore = (s, pos) => (s.slice(0, pos).match(/\d/g) || []).length;
  function caretFor(s, n) {
    if (n <= 0) return 0;
    let c = 0;
    for (let i = 0; i < s.length; i++) if (/\d/.test(s[i]) && ++c === n) return i + 1;
    return s.length;
  }

  const formatters = {
    harga_satuan(raw) {                                  // 100000 -> 100.000
      const d = raw.replace(/\D/g, '').replace(/^0+(?=\d)/, '').slice(0, 13);
      return d.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    },
    no_hp(raw) {
      let d = raw.replace(/\D/g, '');
      if (d.startsWith('62')) d = '0' + d.slice(2);      // 62812... -> 0812...
      else if (d.startsWith('8')) d = '0' + d;           // 812...   -> 0812...
      d = d.slice(0, 13);
      return [d.slice(0, 4), d.slice(4, 8), d.slice(8)].filter(Boolean).join('-');
    },
    nip(raw) {
      const d = raw.replace(/\D/g, '').slice(0, 20);
      const out = [];
      let i = 0;
      for (const n of [8, 6, 1, 3]) {
        if (i >= d.length) break;
        out.push(d.slice(i, i + n));
        i += n;
      }
      if (i < d.length) out.push(d.slice(i));
      return out.join(' ');
    },
  };

  function attach(el, fmt) {
    const run = () => {
      const n = digitsBefore(el.value, el.selectionStart ?? el.value.length);
      const v = fmt(el.value);
      if (v === el.value) return;
      el.value = v;
      if (document.activeElement === el) {
        const c = caretFor(v, n);
        el.setSelectionRange(c, c);
      }
    };
    el.addEventListener('input', run);
    run(); // rapikan nilai awal (mis. data lama 6281... di form edit)
  }

  function init() {
    Object.keys(formatters).forEach(name =>
      document.querySelectorAll('input[name="' + name + '"]').forEach(el => attach(el, formatters[name]))
    );
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
