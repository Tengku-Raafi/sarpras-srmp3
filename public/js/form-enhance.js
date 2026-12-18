/* ══════════════════════════════════════════════════════════════
   FORM ENHANCE — Sistem Sarpras SRMP 3
   1. Foto (name="foto" / "foto_perbaikan"): cek format & ukuran saat dipilih,
      kecilkan otomatis, lalu beri cap kop (logo, hari/tanggal/jam, alamat, koordinat).
   2. Tombol simpan dikunci saat proses kirim (cegah klik ganda).
   Taruh di: public/js/form-enhance.js
   ══════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  const MAKS_ASLI_MB = 10;      // batas foto asli dari kamera/galeri
  const SISI_MAKS    = 1600;    // sisi terpanjang hasil kecilan (px)
  const KUALITAS     = 0.82;    // kualitas JPEG
  const HARI  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

  // ── Gaya ──────────────────────────────────────────────────────
  const st = document.createElement('style');
  st.textContent = `
    .foto-info { display:flex; gap:10px; align-items:flex-start; margin-top:8px; font-size:12.5px; line-height:1.4; }
    .foto-info .fi-msg { flex:1; min-width:0; }
    .foto-info.fi-load { color:#64748b; }
    .foto-info.fi-ok   { color:#15803d; }
    .foto-info.fi-err  { color:#C0392B; font-weight:600; }
    .foto-info .fi-warn { display:block; color:#B45309; margin-top:2px; }
    .foto-info img { width:84px; height:84px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; flex-shrink:0; }
    .btn-lock { opacity:.7; pointer-events:none; }
  `;
  document.head.appendChild(st);

  let sedangProses = 0;

  // ── Util ──────────────────────────────────────────────────────
  const fmtUkuran = b => b >= 1048576 ? (b / 1048576).toFixed(1).replace('.', ',') + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
  const pad = n => String(n).padStart(2, '0');

  function toast(type, judul, pesan) {
    if (typeof window.showToast === 'function') window.showToast(type, judul, pesan, 6000);
  }

  // ── Lokasi (GPS + alamat) ─────────────────────────────────────
  let lokasiCache = null;

  function ambilGps() {
    return new Promise(resolve => {
      if (!navigator.geolocation) return resolve({ error: 'Browser tidak mendukung lokasi.' });
      navigator.geolocation.getCurrentPosition(
        p => resolve({ lat: p.coords.latitude, lon: p.coords.longitude }),
        err => resolve({ error: err.code === 1
          ? 'Izin lokasi ditolak.'
          : 'Lokasi tidak bisa didapat.' }),
        { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 }
      );
    });
  }

  async function ambilAlamat(lat, lon) {
    const ctrl = new AbortController();
    const t = setTimeout(() => ctrl.abort(), 7000);
    try {
      const r = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=18&addressdetails=1&accept-language=id&lat='
        + lat + '&lon=' + lon, { signal: ctrl.signal });
      if (!r.ok) return null;
      const j = await r.json();
      const a = j.address || {};
      const bagian = [
        a.road,
        a.village || a.suburb || a.neighbourhood,
        a.city_district || a.subdistrict,
        a.city || a.town || a.county,
        a.state,
      ].filter(Boolean);
      let teks = bagian.join(', ');
      if (teks && a.postcode) teks += ' ' + a.postcode;
      return teks || (j.display_name || '').replace(/,\s*Indonesia$/, '') || null;
    } catch (e) {
      return null;
    } finally {
      clearTimeout(t);
    }
  }

  async function ambilLokasi() {
    if (lokasiCache && Date.now() - lokasiCache.waktu < 5 * 60 * 1000) return lokasiCache.data;
    const gps = await ambilGps();
    let data;
    if (gps.error) {
      data = { error: gps.error };
    } else {
      data = { lat: gps.lat, lon: gps.lon, alamat: await ambilAlamat(gps.lat, gps.lon) };
    }
    if (!data.error) lokasiCache = { waktu: Date.now(), data };
    return data;
  }

  // ── Cap kop di foto ───────────────────────────────────────────
  function bungkus(ctx, teks, lebarMaks) {
    const kata = teks.split(' ');
    const baris = [];
    let cur = '';
    kata.forEach(k => {
      const coba = cur ? cur + ' ' + k : k;
      if (ctx.measureText(coba).width > lebarMaks && cur) { baris.push(cur); cur = k; }
      else cur = coba;
    });
    if (cur) baris.push(cur);
    return baris;
  }

  // Muat logo, hapus latar putihnya (transparan), potong ruang kosong, ukuran asli (HD)
  let logoCache = null;
  function muatLogo() {
    const meta = document.querySelector('meta[name="stamp-logo"]');
    if (!meta || !meta.content) return Promise.resolve(null);
    if (logoCache) return logoCache;
    logoCache = new Promise(resolve => {
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = () => { try { resolve(hapusLatar(img)); } catch (e) { resolve(img); } };
      img.onerror = () => resolve(null);
      img.src = meta.content;
    });
    return logoCache;
  }

  function hapusLatar(img) {
    const W = img.naturalWidth, H = img.naturalHeight;
    const c = document.createElement('canvas');
    c.width = W; c.height = H;
    const x = c.getContext('2d', { willReadFrequently: true });
    x.drawImage(img, 0, 0);
    const d = x.getImageData(0, 0, W, H);
    const px = d.data;
    let minX = W, minY = H, maxX = 0, maxY = 0;
    for (let i = 0; i < px.length; i += 4) {
      const putih = Math.min(px[i], px[i + 1], px[i + 2]);       // makin putih makin transparan
      const f = Math.min(1, Math.max(0, (245 - putih) / 30));    // 245+ = bening, <=215 = utuh
      px[i + 3] = Math.round(px[i + 3] * f);
      if (px[i + 3] > 12) {
        const n = i / 4, X = n % W, Y = (n / W) | 0;
        if (X < minX) minX = X; if (X > maxX) maxX = X;
        if (Y < minY) minY = Y; if (Y > maxY) maxY = Y;
      }
    }
    x.putImageData(d, 0, 0);
    if (maxX <= minX || maxY <= minY) return img;
    const cw = maxX - minX + 1, ch = maxY - minY + 1;
    const out = document.createElement('canvas');
    out.width = cw; out.height = ch;
    out.getContext('2d').drawImage(c, minX, minY, cw, ch, 0, 0, cw, ch);
    return out;   // canvas: dipakai seperti gambar (width/height)
  }

  // Outline putih tipis di sekeliling logo agar teks gelap tetap terbaca di foto gelap
  function gambarLogo(ctx, logo, dx, dy, lw, lh) {
    const lwN = logo.naturalWidth || logo.width, lhN = logo.naturalHeight || logo.height;
    const tint = document.createElement('canvas');
    tint.width = lwN; tint.height = lhN;
    const t = tint.getContext('2d');
    t.drawImage(logo, 0, 0);
    t.globalCompositeOperation = 'source-in';
    t.fillStyle = '#ffffff';
    t.fillRect(0, 0, lwN, lhN);

    const r = Math.max(1.5, lw * 0.012);
    ctx.save();
    ctx.imageSmoothingQuality = 'high';
    // halo putih lembut di sekeliling logo
    ctx.shadowColor = 'rgba(255,255,255,.85)';
    ctx.shadowBlur = r * 3;
    ctx.globalAlpha = 0.9;
    for (let a = 0; a < 16; a++) {
      const ang = a / 16 * Math.PI * 2;
      ctx.drawImage(tint, dx + Math.cos(ang) * r, dy + Math.sin(ang) * r, lw, lh);
    }
    ctx.globalAlpha = 1;
    ctx.shadowBlur = 0;
    ctx.shadowColor = 'transparent';
    ctx.drawImage(logo, dx, dy, lw, lh);
    ctx.restore();
  }

  function cap(canvas, logo, lokasi) {
    const ctx = canvas.getContext('2d');
    const w = canvas.width, h = canvas.height;
    const sisi = Math.min(w, h * 0.75);
    const fBesar = Math.round(sisi * 0.042);
    const fKecil = Math.round(sisi * 0.034);
    const margin = Math.round(w * 0.055);
    const lebarTeks = w - margin - Math.round(w * 0.04);
    const font = 'Nunito, "Segoe UI", Arial, sans-serif';

    const now = new Date();
    const baris1 = HARI[now.getDay()] + ', ' + now.getDate() + ' ' + BULAN[now.getMonth()] + ' ' + now.getFullYear()
      + ' ' + pad(now.getHours()) + ':' + pad(now.getMinutes());

    // tiap blok: tanggal | alamat (maks 3 baris) | koordinat, diberi jarak antar blok
    const jedaBlok = Math.round(fKecil * 0.7);
    const teks = [{ t: baris1, f: fBesar, b: true, after: jedaBlok }];
    ctx.textBaseline = 'alphabetic';

    // perkecil font bila satu baris terlalu lebar, agar tidak melewati tepi foto
    function muat(t, f, tebal) {
      let ukuran = f;
      ctx.font = (tebal ? '700 ' : '500 ') + ukuran + 'px ' + font;
      while (ukuran > f * 0.6 && ctx.measureText(t).width > lebarTeks) {
        ukuran -= 1;
        ctx.font = (tebal ? '700 ' : '500 ') + ukuran + 'px ' + font;
      }
      return ukuran;
    }
    teks[0].f = muat(baris1, fBesar, true);

    ctx.font = '500 ' + fKecil + 'px ' + font;
    if (lokasi && !lokasi.error) {
      const alamat = lokasi.alamat || '';
      if (alamat) {
        let bar = bungkus(ctx, alamat, lebarTeks);
        if (bar.length > 3) {
          bar = bar.slice(0, 3);
          let akhir = bar[2];
          while (akhir.length > 1 && ctx.measureText(akhir + '…').width > lebarTeks) akhir = akhir.slice(0, -1);
          bar[2] = akhir.replace(/[\s,]+$/, '') + '…';
        }
        bar.forEach((b2, i) => teks.push({ t: b2, f: muat(b2, fKecil), after: i === bar.length - 1 ? jedaBlok : 0 }));
      }
      const ns = lokasi.lat >= 0 ? 'N' : 'S', ew = lokasi.lon >= 0 ? 'E' : 'W';
      const koor = Math.abs(lokasi.lat).toFixed(6) + '°' + ns + ', ' + Math.abs(lokasi.lon).toFixed(6) + '°' + ew;
      teks.push({ t: koor, f: muat(koor, fKecil), after: 0 });
    } else {
      teks[0].after = 0;
    }

    // tinggi blok teks
    const jarak = 1.45;
    let tinggi = 0;
    teks.forEach(x => { tinggi += x.f * jarak + (x.after || 0); });
    const padBawah = Math.round(w * 0.035);
    const topTeks = h - padBawah - tinggi;

    // bayangan gradasi bawah agar teks terbaca
    const gradTop = Math.max(0, topTeks - (logo ? w * 0.3 : fBesar * 2));
    const g = ctx.createLinearGradient(0, gradTop, 0, h);
    g.addColorStop(0, 'rgba(0,0,0,0)');
    g.addColorStop(1, 'rgba(0,0,0,0.5)');
    ctx.fillStyle = g;
    ctx.fillRect(0, gradTop, w, h - gradTop);

    // logo di kiri, tepat di atas blok teks (latar transparan)
    if (logo) {
      const lwN = logo.naturalWidth || logo.width, lhN = logo.naturalHeight || logo.height;
      const lw = Math.round(w * 0.16);
      const lh = Math.round(lw * lhN / lwN);
      gambarLogo(ctx, logo, Math.round(w * 0.035), Math.round(topTeks - lh - w * 0.02), lw, lh);
    }

    // garis kuning di kiri blok teks (seperti kop)
    ctx.fillStyle = '#F5B301';
    ctx.fillRect(Math.round(w * 0.03), Math.round(topTeks), Math.max(4, Math.round(w * 0.008)), Math.round(tinggi - (teks[teks.length - 1].after || 0)));

    // teks
    ctx.fillStyle = '#ffffff';
    ctx.shadowColor = 'rgba(0,0,0,.65)';
    ctx.shadowBlur = Math.round(fKecil * 0.3);
    let y = topTeks;
    teks.forEach((x, i) => {
      y += x.f * jarak - (x.f * 0.25);
      ctx.font = (x.b ? '700 ' : '500 ') + x.f + 'px ' + font;
      ctx.fillText(x.t, margin, y);
      y += x.f * 0.25 + (x.after || 0);
    });
    ctx.shadowBlur = 0;
  }

  // ── Proses foto ───────────────────────────────────────────────
  function infoEl(input) {
    let el = input.parentElement.querySelector(':scope > .foto-info');
    if (!el) {
      el = document.createElement('div');
      el.className = 'foto-info';
      const hint = input.parentElement.querySelector(':scope > .text-muted');
      (hint || input).insertAdjacentElement('afterend', el);
    }
    return el;
  }

  function tampil(input, kelas, html, thumb) {
    const el = infoEl(input);
    el.className = 'foto-info ' + kelas;
    el.innerHTML = (thumb ? '<img alt="Pratinjau foto" src="' + thumb + '">' : '') + '<div class="fi-msg">' + html + '</div>';
  }

  function tolak(input, pesan) {
    input.value = '';
    input.classList.add('cv-invalid');
    tampil(input, 'fi-err', '<i class="bi bi-exclamation-circle"></i> ' + pesan);
    toast('error', 'Foto tidak bisa dipakai', pesan);
  }

  async function prosesFoto(input) {
    const file = input.files && input.files[0];
    input.classList.remove('cv-invalid');
    const lama = input.parentElement.querySelector(':scope > .foto-info');
    if (!file) { if (lama) lama.remove(); return; }

    const nama = file.name || 'foto';
    const adaCap = input.dataset.cap !== 'off';

    if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
      const heic = /heic|heif/i.test(file.type) || /\.(heic|heif)$/i.test(nama);
      return tolak(input, heic
        ? 'Format HEIC (iPhone) belum didukung. Ubah pengaturan kamera ke "Paling Kompatibel" atau pilih foto JPG/PNG.'
        : 'File "' + nama + '" bukan gambar JPG, PNG, atau WEBP.');
    }
    if (file.size > MAKS_ASLI_MB * 1048576) {
      return tolak(input, 'Ukuran foto ' + fmtUkuran(file.size) + ', melebihi batas ' + MAKS_ASLI_MB + ' MB. Ambil ulang dengan resolusi lebih rendah.');
    }

    sedangProses++;
    tampil(input, 'fi-load', '<i class="bi bi-hourglass-split"></i> Memproses foto' + (adaCap ? ' dan mengambil lokasi…' : '…'));
    try {
      let bitmap;
      try {
        bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
      } catch (e) {
        return tolak(input, 'Foto tidak bisa dibaca (file rusak). Coba ambil ulang atau pilih foto lain.');
      }

      let w = bitmap.width, h = bitmap.height;
      const skala = Math.min(1, SISI_MAKS / Math.max(w, h));
      w = Math.round(w * skala); h = Math.round(h * skala);
      const canvas = document.createElement('canvas');
      canvas.width = w; canvas.height = h;
      const ctx = canvas.getContext('2d');
      ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, w, h);
      ctx.drawImage(bitmap, 0, 0, w, h);
      if (bitmap.close) bitmap.close();

      let lokasi = null, peringatan = '';
      if (adaCap) {
        const [logo, lok] = await Promise.all([muatLogo(), ambilLokasi()]);
        lokasi = lok;
        cap(canvas, logo, lokasi);
        if (lokasi.error) peringatan = lokasi.error + ' Cap hanya memuat hari, tanggal, dan jam. Aktifkan izin lokasi lalu pilih foto lagi untuk menambah alamat.';
        else if (!lokasi.alamat) peringatan = 'Alamat tidak bisa didapat, cap memuat koordinat saja.';
      }

      const blob = await new Promise(res => canvas.toBlob(res, 'image/jpeg', KUALITAS));
      if (!blob) return tolak(input, 'Foto gagal diproses. Coba pilih foto lagi.');

      const baru = new File([blob], nama.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
      const dt = new DataTransfer();
      dt.items.add(baru);
      input.files = dt.files;

      const thumb = URL.createObjectURL(blob);
      tampil(input, 'fi-ok',
        '<i class="bi bi-check-circle"></i> Foto siap: ' + fmtUkuran(file.size) + ' → ' + fmtUkuran(blob.size)
        + (adaCap && !lokasi.error ? ' · cap lokasi aktif' : '')
        + (peringatan ? '<span class="fi-warn"><i class="bi bi-geo-alt"></i> ' + peringatan + '</span>' : ''), thumb);
      if (typeof window.previewFoto === 'function' && document.getElementById('previewImg')) window.previewFoto(input);
    } catch (e) {
      // Jangan sampai foto asli yang masih besar ikut terkirim
      tolak(input, 'Foto gagal diproses. Coba pilih foto lain.');
    } finally {
      sedangProses--;
    }
  }

  // ── Pasang ────────────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    // data-enhance="off": diproses sendiri oleh halamannya (mis. foto profil: tanpa cap & tanpa izin lokasi)
    document.querySelectorAll('input[type="file"][name="foto"]:not([data-enhance="off"]), input[type="file"][name="foto_perbaikan"]:not([data-enhance="off"])').forEach(function (input) {
      input.setAttribute('accept', 'image/jpeg,image/png,image/webp,image/*');
      input.addEventListener('change', () => prosesFoto(input));
    });

    // Logo sekolah tidak dikecilkan (agar transparansi PNG tetap), cukup dibatasi 2 MB
    document.querySelectorAll('input[type="file"][name="logo"]').forEach(function (input) {
      input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        input.classList.remove('cv-invalid');
        const lama = input.parentElement.querySelector(':scope > .foto-info');
        if (lama) lama.remove();
        if (file && file.size > 2 * 1048576) tolak(input, 'Ukuran logo ' + fmtUkuran(file.size) + ', melebihi batas 2 MB.');
      });
    });

    document.querySelectorAll('form:not([data-chat])').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        if ((form.method || '').toLowerCase() !== 'post' || form.hasAttribute('data-no-lock')) return;
        if (!navigator.onLine) {
          e.preventDefault();
          toast('error', 'Tidak ada internet', 'Data belum dikirim. Sambungkan internet lalu simpan lagi.');
          return;
        }
        if (sedangProses > 0) {
          e.preventDefault();
          toast('warning', 'Tunggu sebentar', 'Foto masih diproses. Coba simpan lagi beberapa detik lagi.');
          return;
        }
        if (form.dataset.sending === '1') { e.preventDefault(); return; }
        form.dataset.sending = '1';
        setTimeout(function () {
          form.querySelectorAll('button[type="submit"]:not([name]), input[type="submit"]:not([name])').forEach(function (b) {
            b.classList.add('btn-lock');
            if (b.tagName === 'BUTTON' && !b.dataset.label) {
              b.dataset.label = b.innerHTML;
              b.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan…';
            }
          });
        }, 0);
      });
    });
  });

  // Kembali dari cache browser (tombol Back): lepas kunci
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    document.querySelectorAll('form:not([data-chat])').forEach(f => { f.dataset.sending = '0'; });
    document.querySelectorAll('.btn-lock').forEach(function (b) {
      b.classList.remove('btn-lock');
      if (b.dataset.label) { b.innerHTML = b.dataset.label; delete b.dataset.label; }
    });
  });
})();
