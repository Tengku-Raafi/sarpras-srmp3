/* Foto Viewer SRMP 3 Pekanbaru
   Klik foto laporan -> pop-up dengan border merah sistem, zoom, putar, unduh, buka tab baru, layar penuh.
   Otomatis aktif untuk: img.foto-laporan-img, img.foto-preview-img, dan atribut data-foto-viewer. */
(function () {
  'use strict';
  const SELECTOR = 'img.foto-laporan-img, img.foto-preview-img, img[data-foto-viewer]';
  const NAMA_APP = 'SRMP 3 Pekanbaru';
  let overlay, stage, img, zoomLabel, titleSub, btnDownload, btnNewTab;
  let state = { zoom: 1, rot: 0, src: '', judul: '' };

  function logoUrl() {
    const m = document.querySelector('meta[name="stamp-logo"]');
    return (m && m.content) || '';
  }

  function build() {
    if (overlay) return;
    overlay = document.createElement('div');
    overlay.className = 'fv-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.innerHTML =
      '<div class="fv-modal">' +
        '<div class="fv-header">' +
          (logoUrl() ? '<img class="fv-logo" src="' + logoUrl() + '" alt="Logo">' : '') +
          '<div class="fv-title"><strong>' + NAMA_APP + '</strong><span data-fv="sub">Foto</span></div>' +
          '<button type="button" class="fv-close" data-fv="close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>' +
        '</div>' +
        '<div class="fv-stage" data-fv="stage"><img alt="Foto" data-fv="img"></div>' +
        '<div class="fv-toolbar">' +
          '<div class="fv-tools">' +
            '<button type="button" class="fv-btn" data-fv="out" title="Perkecil"><i class="bi bi-zoom-out"></i></button>' +
            '<span class="fv-zoom-label" data-fv="zl">100%</span>' +
            '<button type="button" class="fv-btn" data-fv="in" title="Perbesar"><i class="bi bi-zoom-in"></i></button>' +
            '<button type="button" class="fv-btn" data-fv="reset" title="Ukuran asli"><i class="bi bi-arrows-angle-contract"></i></button>' +
            '<button type="button" class="fv-btn" data-fv="rot" title="Putar 90°"><i class="bi bi-arrow-clockwise"></i></button>' +
            '<button type="button" class="fv-btn" data-fv="full" title="Layar penuh"><i class="bi bi-fullscreen"></i></button>' +
          '</div>' +
          '<div class="fv-tools">' +
            '<a class="fv-btn" data-fv="tab" target="_blank" rel="noopener" title="Buka di tab baru"><i class="bi bi-box-arrow-up-right"></i><span class="fv-txt">Buka Tab</span></a>' +
            '<button type="button" class="fv-btn primary" data-fv="dl"><i class="bi bi-download"></i><span class="fv-txt">Unduh Foto</span></button>' +
          '</div>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    stage = overlay.querySelector('[data-fv="stage"]');
    img = overlay.querySelector('[data-fv="img"]');
    zoomLabel = overlay.querySelector('[data-fv="zl"]');
    titleSub = overlay.querySelector('[data-fv="sub"]');
    btnDownload = overlay.querySelector('[data-fv="dl"]');
    btnNewTab = overlay.querySelector('[data-fv="tab"]');

    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) return tutup();
      const b = e.target.closest('[data-fv]');
      if (!b) return;
      switch (b.dataset.fv) {
        case 'close': tutup(); break;
        case 'in': setZoom(state.zoom + 0.25); break;
        case 'out': setZoom(state.zoom - 0.25); break;
        case 'reset': state.rot = 0; setZoom(1); break;
        case 'rot': state.rot = (state.rot + 90) % 360; terapkan(); break;
        case 'full': layarPenuh(); break;
        case 'dl': unduh(); break;
      }
    });
    stage.addEventListener('wheel', function (e) {
      if (!e.ctrlKey && !e.metaKey) return;
      e.preventDefault();
      setZoom(state.zoom + (e.deltaY < 0 ? 0.2 : -0.2));
    }, { passive: false });
    img.addEventListener('dblclick', function () { setZoom(state.zoom > 1 ? 1 : 2); });
    document.addEventListener('keydown', function (e) {
      if (!overlay.classList.contains('show')) return;
      if (e.key === 'Escape') tutup();
      else if (e.key === '+' || e.key === '=') setZoom(state.zoom + 0.25);
      else if (e.key === '-') setZoom(state.zoom - 0.25);
      else if (e.key === 'r' || e.key === 'R') { state.rot = (state.rot + 90) % 360; terapkan(); }
    });
  }

  function setZoom(z) {
    state.zoom = Math.min(4, Math.max(0.5, Math.round(z * 100) / 100));
    terapkan();
  }

  function terapkan() {
    // saat zoom > 1 gambar diperbesar lewat lebar agar bisa di-scroll; rotasi lewat transform
    const zoomed = state.zoom > 1;
    stage.classList.toggle('zoomed', zoomed);
    if (zoomed && img.naturalWidth) {
      const base = Math.min(stage.clientWidth - 24, img.naturalWidth);
      img.style.width = Math.round(base * state.zoom) + 'px';
      img.style.transform = state.rot ? 'rotate(' + state.rot + 'deg)' : '';
    } else {
      img.style.width = '';
      img.style.transform = 'rotate(' + state.rot + 'deg) scale(' + state.zoom + ')';
    }
    zoomLabel.textContent = Math.round(state.zoom * 100) + '%';
  }

  function namaFile() {
    const tgl = new Date();
    const p = n => String(n).padStart(2, '0');
    const stamp = tgl.getFullYear() + p(tgl.getMonth() + 1) + p(tgl.getDate()) + '-' + p(tgl.getHours()) + p(tgl.getMinutes());
    const bersih = (state.judul || 'foto').replace(/[^\w\- ]+/g, '').trim().replace(/\s+/g, '-');
    const m = state.src.split('?')[0].match(/\.(jpe?g|png|webp)$/i);
    return 'SRMP3-' + bersih + '-' + stamp + '.' + (m ? m[1].toLowerCase() : 'jpg');
  }

  async function unduh() {
    const label = btnDownload.innerHTML;
    btnDownload.setAttribute('disabled', '');
    btnDownload.innerHTML = '<i class="bi bi-hourglass-split"></i><span class="fv-txt">Mengunduh…</span>';
    try {
      const res = await fetch(state.src, { credentials: 'same-origin' });
      if (!res.ok) throw new Error('gagal');
      const blob = await res.blob();
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = namaFile();
      document.body.appendChild(a); a.click(); a.remove();
      setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
    } catch (e) {
      // fallback (mis. foto dari domain lain): buka di tab baru
      window.open(state.src, '_blank', 'noopener');
    } finally {
      btnDownload.removeAttribute('disabled');
      btnDownload.innerHTML = label;
    }
  }

  function layarPenuh() {
    const el = overlay.querySelector('.fv-modal');
    if (document.fullscreenElement) document.exitFullscreen();
    else if (el.requestFullscreen) el.requestFullscreen().catch(function () {});
  }

  function buka(src, judul) {
    build();
    state = { zoom: 1, rot: 0, src: src, judul: judul };
    img.style.width = '';
    img.onload = terapkan;
    img.src = src;
    img.alt = judul;
    titleSub.textContent = judul;
    btnNewTab.href = src;
    terapkan();
    overlay.classList.add('show');
    document.documentElement.style.overflow = 'hidden';
  }

  function tutup() {
    if (document.fullscreenElement) document.exitFullscreen();
    overlay.classList.remove('show');
    document.documentElement.style.overflow = '';
    img.removeAttribute('src');
  }

  function judulDari(el) {
    const wrap = el.closest('.foto-laporan-wrap');
    const lbl = wrap && wrap.querySelector('.foto-laporan-label');
    const kartu = el.closest('.form-card');
    const jdl = kartu && kartu.querySelector('.form-section-title');
    return (lbl && lbl.textContent.trim()) || (el.alt && el.alt.trim()) || (jdl && jdl.textContent.trim()) || 'Foto';
  }

  function bungkus(el) {
    if (el.dataset.fvReady) return;
    el.dataset.fvReady = '1';
    if (!el.parentElement.classList.contains('fv-frame')) {
      const frame = document.createElement('div');
      frame.className = 'fv-frame';
      el.parentNode.insertBefore(frame, el);
      frame.appendChild(el);
      const hint = document.createElement('span');
      hint.className = 'fv-hint';
      hint.innerHTML = '<i class="bi bi-arrows-fullscreen"></i> Perbesar';
      frame.appendChild(hint);
    }
    el.style.cursor = 'zoom-in';
  }

  function init() {
    document.querySelectorAll(SELECTOR).forEach(function (el) {
      // preview upload baru disembunyikan sampai ada foto; bungkus tetap aman karena display diatur CSS pada img
      if (el.classList.contains('foto-preview-img')) { el.dataset.fvReady = '1'; el.style.cursor = 'zoom-in'; return; }
      bungkus(el);
    });
  }

  // delegasi klik (juga untuk thumbnail dinamis hasil upload)
  document.addEventListener('click', function (e) {
    const el = e.target.closest ? e.target.closest(SELECTOR + ', .foto-info img, .fv-frame') : null;
    if (!el) return;
    let target = el;
    if (el.classList.contains('fv-frame')) target = el.querySelector('img');
    if (!target || !target.src || target.closest('.fv-overlay')) return;
    e.preventDefault();
    buka(target.currentSrc || target.src, judulDari(target));
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
