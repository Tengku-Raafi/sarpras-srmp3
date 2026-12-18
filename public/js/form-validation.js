/* ══════════════════════════════════════════════════════════════
   VALIDASI FORM CUSTOM — Sistem Sarpras SRMP 3
   Mengganti popup bawaan browser dengan pesan bertema (merah #C0392B).
   Otomatis berlaku di semua <form>. Tidak perlu edit tiap blade.
   Taruh di: public/js/form-validation.js
   ══════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  // Inject CSS bertema sekali saja (berlaku di semua layout: app, auth, standalone)
  if (!document.getElementById('cv-style')) {
    const st = document.createElement('style');
    st.id = 'cv-style';
    st.textContent = `
      .cv-error {
        display: none;
        color: #C0392B;
        font-size: 12.5px;
        font-weight: 600;
        font-family: 'Nunito', sans-serif;
        margin-top: 5px;
        line-height: 1.3;
        align-items: center;
        gap: 5px;
      }
      .cv-error.show { display: flex; animation: cvFade .18s ease; }
      .cv-error::before {
        content: '\\F33A';
        font-family: 'bootstrap-icons';
        font-size: 13px;
        flex-shrink: 0;
      }
      .cv-invalid,
      .cv-invalid:focus {
        border-color: #C0392B !important;
        box-shadow: 0 0 0 3px rgba(192,57,43,.12) !important;
      }
      .input-group:has(.cv-invalid),
      .input-wrap:has(.cv-invalid) {
        border-color: #C0392B !important;
        box-shadow: 0 0 0 3px rgba(192,57,43,.12) !important;
      }
      @keyframes cvFade { from { opacity: 0; transform: translateY(-3px); } to { opacity: 1; transform: translateY(0); } }
    `;
    document.head.appendChild(st);
  }

  // Pesan dalam Bahasa Indonesia, menggantikan teks bawaan browser.
  function pesanUntuk(input) {
    const v = input.validity;
    const label = (input.getAttribute('data-label') || input.previousElementSibling?.textContent || 'Field ini').trim().replace('*', '').trim();

    if (v.valueMissing) {
      if (input.dataset.pesan) return input.dataset.pesan;
      const nama = label === 'Field ini' ? 'kolom ini' : label;
      if (input.tagName === 'SELECT') return `${nama} belum dipilih. Silakan pilih salah satu dari daftar.`;
      if (input.type === 'file') return `${nama} belum diunggah. Silakan pilih file terlebih dahulu.`;
      if (input.type === 'radio' || input.type === 'checkbox') return `${nama} belum dipilih. Silakan centang salah satu pilihan.`;
      const contoh = /^(contoh|cth|misal)/i.test(input.placeholder || '') ? ` ${input.placeholder}` : '';
      return `${nama} masih kosong. Silakan isi ${nama} terlebih dahulu.${contoh}`;
    }
    if (v.typeMismatch && input.type === 'email') return 'Format email tidak valid.';
    if (v.tooShort)       return `${label} minimal ${input.minLength} karakter.`;
    if (v.tooLong)        return `${label} maksimal ${input.maxLength} karakter.`;
    if (v.rangeUnderflow) return `Nilai minimal ${input.min}.`;
    if (v.rangeOverflow)  return input.id === 'jumlah'
                            ? `Jumlah maksimal ${input.max} (sesuai stok tersedia).`
                            : `Nilai maksimal ${input.max}.`;
    if (v.stepMismatch)   return 'Nilai tidak sesuai kelipatan yang diizinkan.';
    if (v.patternMismatch) return input.title || `${label} tidak sesuai format.`;
    if (v.badInput)       return `${label} harus berupa angka.`;
    return input.validationMessage || 'Input tidak valid.';
  }

  // Tentukan "kotak field" — kolom/grup tempat pesan harus tinggal.
  // Pesan ditaruh di AKHIR kotak ini, jadi tidak pernah lompat ke field sebelahnya.
  function kotakField(input) {
    return input.closest('.col-12, .col-md-1, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-10, .col-md-11, .col-md-12, .form-group, .mb-3, .mb-4')
        || input.closest('.input-group, .input-wrap')?.parentElement
        || input.parentElement;
  }

  // Buat / ambil elemen pesan error di dalam kotak field
  function pesanEl(input) {
    const kotak = kotakField(input);
    let el = kotak.querySelector(':scope > .cv-error');
    if (!el) {
      el = document.createElement('div');
      el.className = 'cv-error';
      kotak.appendChild(el);   // selalu di akhir kotak field-nya sendiri
    }
    return el;
  }

  function tampilkanError(input) {
    if (input.checkValidity()) return true;
    const el = pesanEl(input);
    el.textContent = pesanUntuk(input);
    el.classList.add('show');
    input.classList.add('cv-invalid');
    return false;
  }

  function bersihkanError(input) {
    const kotak = kotakField(input);
    const el = kotak.querySelector(':scope > .cv-error');
    if (el) { el.classList.remove('show'); el.textContent = ''; }
    input.classList.remove('cv-invalid');
  }

  function fieldValidasi(form) {
    return Array.from(form.querySelectorAll('input, select, textarea'))
      .filter(el => el.willValidate && el.type !== 'hidden' && !el.disabled);
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
      // Matikan popup bawaan browser, kita pakai pesan sendiri
      if (form.hasAttribute('data-chat')) return;
      form.setAttribute('novalidate', 'novalidate');

      // Validasi saat submit
      form.addEventListener('submit', function (e) {
        let valid = true;
        let pertamaSalah = null;
        fieldValidasi(form).forEach(function (input) {
          if (!tampilkanError(input)) {
            valid = false;
            if (!pertamaSalah) pertamaSalah = input;
          }
        });
        if (!valid) {
          e.preventDefault();
          if (pertamaSalah) {
            pertamaSalah.focus();
            pertamaSalah.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
        }
      });

      // Validasi real-time: saat user keluar dari field (blur) & saat memperbaiki (input)
      fieldValidasi(form).forEach(function (input) {
        input.addEventListener('blur', function () {
          if (input.value !== '' || input.required) tampilkanError(input);
        });
        input.addEventListener('input', function () {
          if (input.classList.contains('cv-invalid')) {
            if (input.checkValidity()) bersihkanError(input);
            else tampilkanError(input);
          }
        });
        input.addEventListener('change', function () {
          if (input.tagName === 'SELECT') {
            input.checkValidity() ? bersihkanError(input) : tampilkanError(input);
          }
        });
      });
    });
  });
})();