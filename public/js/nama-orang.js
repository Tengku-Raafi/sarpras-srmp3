/* ══════════════════════════════════════════════════════════════
   NAMA ORANG — Sistem Sarpras SRMP 3
   Untuk input ber-atribut data-nama-orang:
   1. Saat selesai mengetik (blur): rapikan jadi "Ahmad Fauzi"
      (kapital hanya di awal kata, spasi ganda dibuang).
   2. Saat mengetik: tampilkan peringatan bila ada gelar/sapaan/jabatan.
   Server tetap memvalidasi ulang (App\Support\NamaOrang).
   Taruh di: public/js/nama-orang.js
   ══════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  var SAPAAN = ['bpk', 'bapak', 'pak', 'ibu', 'bu', 'sdr', 'sdri', 'dr', 'drs', 'dra', 'prof', 'hj', 'kh', 'ustadz', 'ustadzah'];
  var JABATAN = ['guru', 'tik', 'staff', 'staf', 'wali', 'admin', 'administrator', 'petugas', 'sarpras', 'kepala', 'wakil', 'operator', 'kelas'];

  function rapikan(v) {
    v = (v || '').replace(/\s+/g, ' ').trim().toLowerCase();
    // huruf pertama tiap kata, juga setelah tanda hubung (apostrof tidak: "Ma'ruf")
    return v.replace(/(^|[\s\-])(\p{L})/gu, function (_, sep, huruf) {
      return sep + huruf.toUpperCase();
    });
  }

  function cek(v) {
    v = (v || '').trim();
    if (!v) return '';
    if (/\d/.test(v)) return 'Nama tidak boleh mengandung angka.';
    if (v.indexOf(',') !== -1) return 'Tulis nama saja, tanpa gelar. Hapus bagian setelah koma.';
    if (/\p{L}\.\p{L}/u.test(v)) return 'Tanpa gelar (S.Pd, M.Pd, dll). Tulis nama saja.';
    var kata = v.toLowerCase().replace(/[.,]/g, ' ').split(/\s+/);
    for (var i = 0; i < kata.length; i++) {
      if (SAPAAN.indexOf(kata[i]) !== -1) return 'Tanpa sapaan/gelar ("' + kata[i] + '"). Tulis nama saja.';
      if (JABATAN.indexOf(kata[i]) !== -1) return 'Isi nama orang, bukan jabatan atau mapel ("' + kata[i] + '").';
    }
    return '';
  }

  function pasang(input) {
    var info = document.createElement('div');
    info.className = 'nama-orang-info';
    info.style.cssText = 'display:none;margin-top:6px;font-size:12.5px;font-weight:600;color:#B45309;line-height:1.4';
    var anchor = input.closest('.input-wrap') || input;
    anchor.insertAdjacentElement('afterend', info);

    function tampil() {
      var pesan = cek(input.value);
      info.textContent = pesan;
      info.style.display = pesan ? 'block' : 'none';
    }

    input.addEventListener('input', tampil);
    input.addEventListener('blur', function () {
      input.value = rapikan(input.value);
      tampil();
    });
    tampil();
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[data-nama-orang]').forEach(pasang);
  });
})();
