<style>
  .chat-box{position:fixed;right:16px;bottom:16px;width:370px;max-width:calc(100vw - 24px);height:560px;max-height:calc(100vh - 90px);display:flex;flex-direction:column;background:#fff;color:#1f2937;border:1px solid var(--border);border-radius:18px;box-shadow:0 12px 40px rgba(0,0,0,.22);z-index:300;overflow:hidden}
  @media (max-width:520px){.chat-box{right:0;bottom:0;width:100vw;max-width:100vw;height:100dvh;max-height:100dvh;border-radius:0;border:0}}

  /* Header */
  .chat-head{display:flex;gap:10px;align-items:center;padding:10px 12px;background:var(--primary);color:#fff}
  .chat-head button{background:none;border:0;color:#fff;cursor:pointer;font-size:16px;padding:6px;border-radius:50%;line-height:1}
  .chat-head button:hover{background:rgba(255,255,255,.15)}
  .chat-head .cm-av{border:2px solid rgba(255,255,255,.35)}
  .chat-who{flex:1;min-width:0;line-height:1.2}
  .chat-who b{display:block;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .chat-who small{display:block;font-size:11.5px;font-weight:600;color:#fff !important;opacity:.95;text-shadow:0 1px 2px rgba(0,0,0,.25);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

  /* Avatar (foto / huruf awal) */
  .cm-av{width:var(--s,40px);height:var(--s,40px);border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:calc(var(--s,40px)*.42);overflow:hidden;flex-shrink:0}
  .cm-av img{width:100%;height:100%;object-fit:cover;display:block}
  .chat-head .cm-av{background:rgba(255,255,255,.22)}

  .chat-body{flex:1;overflow-y:auto;font-size:13.5px;background:#F4F5F7}
  .chat-body.is-room{padding:10px 10px 6px;background-color:#EFE9E1;background-image:url('{{ asset('img/chat-doodle-light.svg') }}');background-size:520px 520px;background-repeat:repeat;background-attachment:local}

  /* Daftar kontak (admin) */
  .chat-row{display:flex;gap:12px;align-items:center;width:100%;text-align:left;background:#fff;border:0;border-bottom:1px solid #F0F1F4;padding:11px 14px;color:inherit;cursor:pointer}
  .chat-row:hover{background:#F8F9FB}
  .chat-row .cr-main{flex:1;min-width:0}
  .chat-row .cr-top{display:flex;justify-content:space-between;gap:8px;align-items:baseline}
  .chat-row .cr-name{font-weight:700;font-size:14.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .chat-row .cr-time{font-size:11px;color:#8A93A3;flex-shrink:0}
  .chat-row.has-unread .cr-time{color:var(--primary);font-weight:700}
  .chat-row .cr-bot{display:flex;justify-content:space-between;gap:8px;align-items:center;margin-top:2px}
  .chat-row .cr-last{font-size:12.5px;color:#7A8394;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .chat-row.has-unread .cr-last{color:#374151;font-weight:600}
  .chat-row .cr-badge{background:var(--primary);color:#fff;font-size:11px;font-weight:700;min-width:20px;height:20px;border-radius:10px;padding:0 6px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .chat-empty{padding:40px 24px;text-align:center;color:#8A93A3;font-size:13px}
  .chat-empty i{display:block;font-size:34px;margin-bottom:8px;opacity:.5}

  /* Pemisah tanggal */
  .cm-day{display:flex;justify-content:center;margin:10px 0 8px}
  .cm-day span{background:rgba(255,255,255,.92);color:#6B7280;font-size:11px;font-weight:600;padding:3px 11px;border-radius:8px;box-shadow:0 1px 1px rgba(0,0,0,.08)}

  /* Bubble */
  .cm-line{display:flex;align-items:flex-end;gap:6px;margin-top:2px}
  .cm-line.first{margin-top:8px}
  .cm-line.mine{flex-direction:row-reverse}
  .cm-line .cm-spacer{width:28px;flex-shrink:0}
  .cm-bub{position:relative;max-width:78%;padding:6px 9px 5px;border-radius:10px;background:#fff;box-shadow:0 1px 1px rgba(0,0,0,.1);white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.38}
  .cm-line.mine .cm-bub{background:#FBE4E1}
  /* ekor bubble di pesan pertama tiap kelompok */
  .cm-line.first .cm-bub{border-top-left-radius:2px}
  .cm-line.first.mine .cm-bub{border-top-left-radius:10px;border-top-right-radius:2px}
  .cm-line.first .cm-bub::before{content:"";position:absolute;top:0;left:-7px;border-top:8px solid #fff;border-left:8px solid transparent}
  .cm-line.first.mine .cm-bub::before{left:auto;right:-7px;border-top-color:#FBE4E1;border-left:0;border-right:8px solid transparent}
  .cm-name{font-size:12px;font-weight:700;color:var(--primary);margin-bottom:1px}
  .cm-name em{font-style:normal;font-weight:500;color:#8A93A3;font-size:10.5px;margin-left:4px}
  .cm-meta{float:right;margin:7px 0 -3px 10px;font-size:10.5px;color:#8A93A3;display:inline-flex;align-items:center;gap:3px;user-select:none}
  .cm-meta .bi-check2-all{font-size:14px;color:#9CA3AF}
  .cm-meta .bi-check2-all.read{color:#2B9AF3}

  /* Input */
  .chat-form{display:flex;gap:8px;align-items:flex-end;padding:8px 10px;background:#F0F2F5}
  .chat-form textarea{flex:1;min-width:0;border:0;border-radius:22px;padding:9px 14px;background:#fff;color:inherit;font:inherit;font-size:14px;resize:none;max-height:96px;line-height:1.35;outline:none}
  .chat-form button{border:0;border-radius:50%;width:40px;height:40px;flex-shrink:0;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:16px}
  .chat-form button:active{transform:scale(.95)}

  /* Animasi buka/tutup bubble chat */
  .chat-box{visibility:hidden;opacity:0;pointer-events:none;transform:translateY(18px) scale(.94);transform-origin:bottom right;transition:opacity .2s ease,transform .32s cubic-bezier(.2,.9,.25,1.05),visibility 0s linear .32s}
  .chat-box.open{visibility:visible;opacity:1;pointer-events:auto;transform:none;transition:opacity .2s ease,transform .32s cubic-bezier(.2,.9,.25,1.05),visibility 0s}
  @media (max-width:520px){.chat-box{transform:translateY(48px);transform-origin:bottom center}}
  .chat-body.swap{animation:chatSwap .26s ease-out}
  @keyframes chatSwap{from{opacity:0;transform:translateX(var(--dx,24px))}to{opacity:1;transform:none}}
  .chat-row.anim-in{animation:cmPop .28s ease-out both}
  .cm-line.pop .cm-bub{animation:cmPop .24s cubic-bezier(.2,.9,.3,1.2)}
  .cm-line.pop.mine .cm-bub{transform-origin:bottom right}
  @keyframes cmPop{from{opacity:0;transform:translateY(10px) scale(.96)}to{opacity:1;transform:none}}
  #btnChat:active{transform:scale(.92)}

  /* Filter Semua / Belum dibaca */
  .chat-filter{position:sticky;top:0;z-index:2;display:flex;gap:8px;padding:10px 12px;background:#fff;border-bottom:1px solid #F0F1F4}
  .chat-filter button{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--border);background:#fff;color:#4B5563;border-radius:18px;padding:5px 13px;font-size:12.5px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .18s,color .18s,border-color .18s,transform .12s}
  .chat-filter button:active{transform:scale(.95)}
  .chat-filter button.on{background:var(--primary);border-color:var(--primary);color:#fff}
  .chat-filter button b{background:rgba(0,0,0,.12);border-radius:9px;padding:0 6px;font-size:11px}
  .chat-filter button:not(.on) b{background:var(--primary);color:#fff}

  /* Kartu peminjaman */
  .cm-card{margin:3px 0 2px;min-width:215px;border:1px solid rgba(0,0,0,.08);border-left:4px solid var(--st,#F59E0B);border-radius:8px;background:rgba(255,255,255,.75);padding:8px 10px;font-size:12.5px}
  .cm-bub.has-card{max-width:88%}
  .cc-top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:3px}
  .cc-kode{font-weight:800;color:var(--primary);font-size:12px}
  .cc-st{font-size:10px;font-weight:800;letter-spacing:.3px;padding:2px 8px;border-radius:10px;color:#fff;background:var(--st,#F59E0B);text-transform:uppercase}
  .cc-title{font-weight:700;margin-bottom:3px;overflow-wrap:anywhere}
  .cc-row{display:flex;gap:6px;align-items:center;color:#6B7280;font-size:12px;margin-top:1px}
  .cc-items{list-style:none;margin:6px 0 0;padding:6px 0 0;border-top:1px dashed rgba(0,0,0,.12);color:#374151}
  .cc-items li{display:flex;gap:6px;align-items:baseline;padding:1px 0}
  .cc-items li::before{content:"•";color:var(--primary)}
  .cc-items li.more{color:#8A93A3;font-style:italic}
  .cc-open{display:flex;justify-content:center;align-items:center;gap:6px;margin-top:8px;padding:7px;border-radius:8px;background:var(--primary);color:#fff;text-decoration:none;font-weight:700;font-size:12.5px;transition:filter .15s,transform .1s}
  .cc-open:hover{filter:brightness(1.08);color:#fff}
  .cc-open:active{transform:scale(.98)}
  .cc-gone{color:#8A93A3;font-style:italic}
  .cm-bub.has-card .cm-meta{float:none;display:flex;justify-content:flex-end;margin:5px 0 -3px}

  /* Reactions */
  .cm-line.has-react{margin-bottom:15px}
  .cm-bub.has-rx{padding-bottom:11px}
  /* Posisi sama untuk semua: di tepi bawah bubble, ujung yang dekat foto profil */
  .cm-reacts{position:absolute;bottom:-12px;left:6px;display:flex;gap:3px;z-index:1}
  .cm-line.mine .cm-reacts{left:auto;right:6px}
  .cm-react{display:inline-flex;align-items:center;gap:3px;height:22px;padding:0 7px;border:1px solid #E5E7EB;border-radius:11px;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.16);font-size:12px;line-height:1;cursor:pointer;font-family:inherit;color:#4B5563;transition:transform .12s}
  .cm-react:active{transform:scale(.9)}
  .cm-react b{font-size:11px;font-weight:700}
  .cm-react.new{animation:rxPop .34s cubic-bezier(.3,1.7,.5,1)}
  @keyframes rxPop{from{transform:scale(.3);opacity:0}to{transform:none;opacity:1}}
  .cm-add{align-self:center;flex-shrink:0;width:26px;height:26px;border:0;border-radius:50%;background:rgba(255,255,255,.92);color:#6B7280;box-shadow:0 1px 3px rgba(0,0,0,.2);display:flex;align-items:center;justify-content:center;font-size:14px;cursor:pointer;opacity:0;transform:scale(.8);transition:opacity .15s,transform .15s}
  .cm-line:hover .cm-add{opacity:1;transform:none}
  @media (hover:none){.cm-add{display:none}.cm-bub{-webkit-user-select:none;user-select:none;-webkit-touch-callout:none}}
  .rx-picker{position:absolute;z-index:20;display:flex;flex-wrap:wrap;justify-content:center;gap:2px;max-width:calc(100% - 16px);padding:5px 6px;background:#fff;border-radius:26px;box-shadow:0 6px 24px rgba(0,0,0,.28);transform-origin:bottom center;animation:rxIn .2s cubic-bezier(.3,1.4,.5,1)}
  @keyframes rxIn{from{opacity:0;transform:translateY(8px) scale(.85)}to{opacity:1;transform:none}}
  .rx-picker button{width:32px;height:34px;border:0;background:none;border-radius:50%;font-size:21px;line-height:1;cursor:pointer;animation:rxEm .26s cubic-bezier(.3,1.6,.5,1) both;transition:transform .12s}
  @keyframes rxEm{from{opacity:0;transform:translateY(6px) scale(.4)}to{opacity:1;transform:none}}
  .rx-picker button:hover{transform:scale(1.35) translateY(-3px)}
  @media (prefers-reduced-motion:reduce){.chat-box,.chat-box.open{transition:opacity .01s}.chat-body.swap,.chat-row.anim-in,.cm-line.pop .cm-bub,.rx-picker,.rx-picker button,.cm-react.new{animation:none}}

  /* Dark mode */
  [data-theme="dark"] .chat-who small{color:#fff !important}
  [data-theme="dark"] .chat-box{background:#1f2128;color:#e5e7eb;border-color:#2b2e37}
  [data-theme="dark"] .chat-body{background:#181a20}
  [data-theme="dark"] .chat-body.is-room{background-color:#0F1318;background-image:url('{{ asset('img/chat-doodle-dark.svg') }}')}
  [data-theme="dark"] .chat-row{background:#1f2128;border-color:#2b2e37}
  [data-theme="dark"] .chat-row:hover{background:#262932}
  [data-theme="dark"] .chat-row.has-unread .cr-last{color:#e5e7eb}
  [data-theme="dark"] .cm-bub{background:#262B33;box-shadow:none}
  [data-theme="dark"] .cm-line.first .cm-bub::before{border-top-color:#262B33}
  [data-theme="dark"] .cm-line.mine .cm-bub{background:#5A2A26}
  [data-theme="dark"] .cm-line.first.mine .cm-bub::before{border-top-color:#5A2A26}
  [data-theme="dark"] .cm-day span{background:rgba(38,43,51,.95);color:#9CA3AF}
  [data-theme="dark"] .cm-name{color:#F08A7E}
  [data-theme="dark"] .chat-form{background:#1b1e24}
  [data-theme="dark"] .chat-form textarea{background:#262B33}
  [data-theme="dark"] .chat-filter{background:#1f2128;border-color:#2b2e37}
  [data-theme="dark"] .chat-filter button{background:#1f2128;color:#cbd5e1;border-color:#2b2e37}
  [data-theme="dark"] .chat-filter button.on{background:var(--primary);color:#fff;border-color:var(--primary)}
  [data-theme="dark"] .cm-card{background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.1);border-left-color:var(--st,#F59E0B)}
  [data-theme="dark"] .cc-items{color:#cbd5e1;border-top-color:rgba(255,255,255,.15)}
  [data-theme="dark"] .cc-row{color:#9CA3AF}
  [data-theme="dark"] .cm-react{background:#262B33;border-color:#3a3f4a;color:#cbd5e1}
  [data-theme="dark"] .cm-add{background:#262B33;color:#cbd5e1}
  [data-theme="dark"] .rx-picker{background:#262B33}
  #chatBadge{position:absolute;top:2px;right:2px;background:#C0392B;color:#fff;font-size:10px;border-radius:9px;padding:0 5px}
</style>
<div class="chat-box" id="chatBox">
  <div class="chat-head">
    <button type="button" id="chatBack" aria-label="Kembali" hidden><i class="bi bi-arrow-left"></i></button>
    <span id="chatHeadAv"></span>
    <div class="chat-who"><b id="chatTitle"></b><small id="chatSub"></small></div>
    <button type="button" id="chatClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
  </div>
  <div class="chat-body" id="chatBody"></div>
  <form class="chat-form" id="chatForm" data-chat>
    <textarea id="chatInput" rows="1" maxlength="1000" placeholder="Tulis pesan..." autocomplete="off"></textarea>
    <button aria-label="Kirim"><i class="bi bi-send-fill"></i></button>
  </form>
</div>
<script>
(() => {
  const admin = @json(auth()->user()->isAdmin());
  const url = @json(route('chat.index')), reactUrl = @json(route('chat.react', '__ID__')), token = @json(csrf_token());
  const EMOJIS = @json(\App\Models\ChatReaction::EMOJIS);
  const STATUS = { menunggu: ['Menunggu', '#F59E0B'], disetujui: ['Disetujui', '#2E86C1'], selesai: ['Selesai', '#27AE60'], ditolak: ['Ditolak', '#C0392B'], batal: ['Batal', '#8A93A3'], diproses: ['Diproses', '#2E86C1'], ditunda: ['Ditunda', '#8A93A3'], rusak_total: ['Rusak Total', '#C0392B'] };
  const $ = id => document.getElementById(id);
  let open = false, room = 0, last = '', lastRoom = null, filter = 'all', data = null, maxId = 0, picker = null;
  const el = (cls, text, tag = 'div') => { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null && text !== '') e.textContent = text; return e; };

  // Avatar: foto jika ada, kalau tidak huruf awal nama
  function avatar(p, size) {
    const a = el('cm-av'); a.style.setProperty('--s', size + 'px');
    if (p.avatar) { const i = document.createElement('img'); i.src = p.avatar; i.alt = ''; i.loading = 'lazy'; a.append(i); }
    else a.textContent = p.initial || '?';
    return a;
  }

  function renderList(body, contacts, animate) {
    const unreadRooms = contacts.filter(c => c.unread).length;
    const bar = el('chat-filter');
    [['all', 'Semua'], ['unread', 'Belum dibaca']].forEach(([k, t]) => {
      const b = el(filter === k ? 'on' : '', t, 'button'); b.type = 'button';
      if (k === 'unread' && unreadRooms) b.append(el('', unreadRooms, 'b'));
      b.onclick = () => { if (filter !== k) { filter = k; paint('fade'); } };
      bar.append(b);
    });
    body.append(bar);

    const shown = filter === 'unread' ? contacts.filter(c => c.unread) : contacts;
    shown.forEach((c, i) => {
      const b = el('chat-row' + (c.unread ? ' has-unread' : '') + (animate ? ' anim-in' : ''), '', 'button');
      if (animate) b.style.animationDelay = Math.min(i, 8) * 30 + 'ms';
      const main = el('cr-main'), top = el('cr-top'), bot = el('cr-bot');
      top.append(el('cr-name', c.name), el('cr-time', c.time));
      bot.append(el('cr-last', c.last));
      if (c.unread) bot.append(el('cr-badge', c.unread > 99 ? '99+' : c.unread));
      main.append(top, bot);
      b.append(avatar(c, 46), main);
      b.onclick = () => { room = c.id; load(); };
      body.append(b);
    });
    if (!shown.length) {
      const e = el('chat-empty');
      if (filter === 'unread' && contacts.length) { e.append(el('bi bi-check2-all', '', 'i'), 'Semua pesan sudah dibaca.'); }
      else { e.append(el('bi bi-chat-dots', '', 'i'), 'Belum ada pesan dari guru.'); }
      body.append(e);
    }
  }

  function renderCard(c) {
    const card = el('cm-card');
    const laporan = c.kind === 'laporan';
    if (c.gone) { card.append(el('cc-gone', laporan ? 'Data laporan sudah tidak tersedia.' : 'Data peminjaman sudah tidak tersedia.')); return card; }
    const [label, color] = STATUS[c.status] || [c.status, '#8A93A3'];
    card.style.setProperty('--st', color);
    const top = el('cc-top'); top.append(el('cc-kode', c.kode), el('cc-st', label, 'span'));
    card.append(top, el('cc-title', laporan ? c.barang : c.kegiatan));
    if (laporan) {
      const lok = el('cc-row'); lok.append(el('bi bi-geo-alt', '', 'i'), c.ruangan);
      const tgl = el('cc-row'); tgl.append(el('bi bi-calendar-event', '', 'i'), `${c.tanggal} · ${c.jumlah} unit rusak`);
      card.append(lok, tgl);
      if (c.deskripsi) card.append(el('cc-row', c.deskripsi));
    } else {
      const tgl = el('cc-row'); tgl.append(el('bi bi-calendar-event', '', 'i'), `${c.pinjam} → ${c.kembali}`);
      card.append(tgl);
    }
    if (!laporan && c.items.length) {
      const ul = el('cc-items', '', 'ul');
      c.items.forEach(t => ul.append(el('', t, 'li')));
      if (c.more) ul.append(el('more', `+${c.more} barang lainnya`, 'li'));
      card.append(ul);
    }
    const a = el('cc-open', '', 'a'); a.href = c.url; a.append('Buka detail ', el('bi bi-arrow-right', '', 'i'));
    card.append(a);
    return card;
  }

  function renderRoom(body, msgs, swap) {
    let prev = null;
    msgs.forEach((m, i) => {
      if (!prev || prev.day !== m.day) { const d = el('cm-day'); d.append(el('', m.dayText, 'span')); body.append(d); prev = null; }
      const next = msgs[i + 1];
      const first = !prev || prev.sender !== m.sender;
      const lastOfGroup = !next || next.day !== m.day || next.sender !== m.sender;
      const isNew = !swap && m.id > maxId;

      const line = el('cm-line' + (m.mine ? ' mine' : '') + (first ? ' first' : '') + (m.reactions.length ? ' has-react' : '') + (isNew ? ' pop' : ''));
      line.append(lastOfGroup ? avatar(m, 28) : el('cm-spacer'));

      const bub = el('cm-bub' + (m.card ? ' has-card' : '') + (m.reactions.length ? ' has-rx' : ''));
      if (first && !m.mine) {
        const n = el('cm-name', m.name);
        if (m.role) n.append(el('', m.role, 'em'));
        bub.append(n);
      }
      if (m.card) { bub.append(el('cm-text', m.body), renderCard(m.card)); }
      else bub.append(document.createTextNode(m.body));
      const meta = el('cm-meta', m.time, 'span');
      if (m.mine) meta.append(el('bi bi-check2-all' + (m.read ? ' read' : ''), '', 'i'));
      bub.append(meta);

      if (m.reactions.length) {
        const rs = el('cm-reacts');
        m.reactions.forEach(r => {
          const b = el('cm-react' + (r.fresh ? ' new' : ''), r.emoji, 'button'); b.type = 'button';
          b.title = r.names.join(', ');
          if (r.count > 1) b.append(el('', r.count, 'b'));
          b.onclick = e => { e.stopPropagation(); react(m, r.emoji); };
          rs.append(b);
        });
        bub.append(rs);
      }
      line.append(bub);

      // Tombol reaksi saat hover (laptop); di HP tahan lama pada pesan
      const add = el('cm-add', '', 'button'); add.type = 'button'; add.title = 'Beri reaksi'; add.append(el('bi bi-emoji-smile', '', 'i'));
      add.onclick = e => { e.stopPropagation(); showPicker(m, bub); };
      line.append(add);
      bindPress(bub, m);

      body.append(line);
      prev = m;
    });
    if (msgs.length) maxId = Math.max(maxId, ...msgs.map(m => m.id));
    if (!msgs.length) { const e = el('chat-empty'); e.append(el('bi bi-chat-heart', '', 'i'), 'Belum ada pesan. Tulis pertanyaan Anda di bawah.'); body.append(e); }
  }

  // ── Reactions ───────────────────────────────────────────
  function bindPress(bub, m) {
    let t = null, x = 0, y = 0;
    const stop = () => { clearTimeout(t); t = null; };
    bub.addEventListener('pointerdown', e => {
      if (e.pointerType === 'mouse' || e.target.closest('a,button')) return;
      x = e.clientX; y = e.clientY;
      t = setTimeout(() => { t = null; if (navigator.vibrate) navigator.vibrate(12); showPicker(m, bub); }, 420);
    });
    bub.addEventListener('pointermove', e => { if (t && Math.hypot(e.clientX - x, e.clientY - y) > 8) stop(); });
    ['pointerup', 'pointercancel', 'pointerleave'].forEach(ev => bub.addEventListener(ev, stop));
    bub.addEventListener('contextmenu', e => { if (e.target.closest('a')) return; e.preventDefault(); showPicker(m, bub); });
  }

  function closePicker() { if (picker) { picker.el.remove(); picker = null; } }

  function showPicker(m, bub) {
    closePicker();
    const box = $('chatBox'), p = el('rx-picker');
    EMOJIS.forEach((e, i) => {
      const b = el('', e, 'button'); b.type = 'button';
      b.style.animationDelay = i * 20 + 'ms';
      b.onclick = ev => { ev.stopPropagation(); closePicker(); react(m, e); };
      p.append(b);
    });
    box.append(p);
    const br = bub.getBoundingClientRect(), bx = box.getBoundingClientRect(), pw = p.offsetWidth, ph = p.offsetHeight;
    // Selalu tepat di atas bubble; hanya pindah ke bawah kalau tidak muat di area pesan
    const bodyTop = $('chatBody').getBoundingClientRect().top - bx.top;
    let top = br.top - bx.top - ph - 6;
    if (top < bodyTop + 4) top = br.bottom - bx.top + 6;
    top = Math.max(bodyTop + 4, Math.min(top, bx.height - ph - 70));
    let left = m.mine ? br.right - bx.left - pw : br.left - bx.left;
    left = Math.max(8, Math.min(left, bx.width - pw - 8));
    p.style.top = top + 'px'; p.style.left = left + 'px';
    picker = { el: p };
  }
  document.addEventListener('pointerdown', e => { if (picker && !picker.el.contains(e.target) && !e.target.closest('.cm-add')) closePicker(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { if (picker) closePicker(); else if (open) toggle(false); } });
  $('chatBody').addEventListener('scroll', closePicker, { passive: true });

  async function react(m, emoji) {
    // Tampilkan dulu (optimistik), lalu sinkron ke server
    const cur = m.reactions.find(r => r.mine);
    if (cur) { cur.count--; cur.mine = false; if (cur.count <= 0) m.reactions = m.reactions.filter(r => r !== cur); else cur.names = cur.names.slice(0, -1); }
    if (!cur || cur.emoji !== emoji) {
      let r = m.reactions.find(x => x.emoji === emoji);
      if (!r) { r = { emoji, count: 0, mine: false, names: [], fresh: true }; m.reactions.push(r); }
      r.count++; r.mine = true;
    }
    paint();
    m.reactions.forEach(r => delete r.fresh);
    try {
      const res = await fetch(reactUrl.replace('__ID__', m.id), { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify({ emoji }) });
      if (!res.ok && window.showToast) showToast('error', 'Reaksi gagal', 'Periksa koneksi lalu coba lagi.');
    } catch (_) {}
    last = ''; load();
  }

  // ── Gambar ulang ────────────────────────────────────────
  // mode: 'swap' = pindah layar (daftar ↔ room), 'fade' = ganti filter, kosong = hanya perbarui isi
  function paint(mode) {
    const d = data; if (!d) return;
    const list = admin && !room, body = $('chatBody');
    const peer = d.peer || { name: d.title || 'Chat petugas Sarpras', sub: '', initial: 'S' };

    $('chatTitle').textContent = list ? 'Chat guru' : peer.name;
    $('chatSub').textContent   = list ? 'Pesan masuk dari pengguna' : (peer.sub || '');
    $('chatSub').hidden = false;
    $('chatHeadAv').replaceChildren(...(list ? [] : [avatar(peer, 38)]));
    $('chatBack').hidden = !admin || !room;
    $('chatForm').style.display = list ? 'none' : 'flex';
    body.classList.toggle('is-room', !list);

    const nearBottom = body.scrollHeight - body.scrollTop - body.clientHeight < 80;
    const keep = body.scrollTop;
    body.replaceChildren();
    if (list) renderList(body, d.contacts, mode === 'swap' || mode === 'fade');
    else renderRoom(body, d.messages, mode === 'swap');
    if (!list) body.scrollTop = (mode === 'swap' || nearBottom) ? body.scrollHeight : keep;
    else if (mode === 'fade') body.scrollTop = 0;
    else if (mode !== 'swap') body.scrollTop = keep;

    if (mode === 'swap') {
      body.style.setProperty('--dx', (list ? -24 : 24) + 'px');
      body.classList.remove('swap'); void body.offsetWidth; body.classList.add('swap');
    }
  }

  async function load() {
    const asked = room;
    const r = await fetch(`${url}?open=${open ? 1 : 0}&user=${asked}`, { headers: { Accept: 'application/json' } });
    if (!r.ok || asked !== room) return;
    const d = await r.json();
    $('chatBadge').textContent = d.unread; $('chatBadge').hidden = !d.unread;
    const sig = JSON.stringify([room, d.contacts, d.messages, d.peer]);
    if (!open || sig === last) return;
    if (picker) return; // jangan tutup pilihan emoji yang sedang dibuka
    last = sig; data = d;
    const swap = lastRoom !== room;
    if (swap) maxId = 0;
    paint(swap ? 'swap' : '');
    lastRoom = room;
  }

  const toggle = v => {
    open = v; last = ''; lastRoom = null; closePicker();
    // satu panel saja: buka chat -> tutup dropdown notifikasi
    if (v) { const dd = document.getElementById('notifDropdown'); if (dd) dd.classList.remove('open'); }
    $('chatBox').classList.toggle('open', v);
    load();
  };
  // dipakai tombol lonceng agar chat tertutup saat notifikasi dibuka
  window.srmpChat = { isOpen: () => open, close: () => toggle(false) };
  $('btnChat').onclick = () => toggle(!open);
  $('chatClose').onclick = () => toggle(false);
  $('chatBack').onclick = () => { room = 0; last = ''; load(); };

  const input = $('chatInput');
  const grow = () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 96) + 'px'; };
  input.addEventListener('input', grow);
  // Enter = kirim, Shift+Enter = baris baru
  input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); $('chatForm').requestSubmit(); } });

  $('chatForm').addEventListener('submit', async e => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    input.value = ''; grow();
    const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify({ body: text, user: room || null }) });
    if (!r.ok) { input.value = text; grow(); if (window.showToast) showToast('error', 'Pesan belum terkirim', 'Periksa koneksi lalu coba kirim lagi.'); }
    last = ''; load();
  });
  // Pembaruan otomatis: 2 detik saat chat terbuka, 10 detik saat tertutup (untuk badge), langsung saat tab dibuka lagi
  let busy = false;
  const poll = async () => { if (busy || document.hidden) return; busy = true; try { await load(); } finally { busy = false; } };
  const loop = () => { poll(); setTimeout(loop, open ? 2000 : 10000); };
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
  window.addEventListener('online', poll);
  loop();
})();
</script>
