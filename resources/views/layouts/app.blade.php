<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') — Sarpras SRMP 3</title>
  <link rel="icon" type="image/png" href="{{ asset('img/Logo SRMP 3.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: time() }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}?v={{ @filemtime(public_path('css/components.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ @filemtime(public_path('css/responsive.css')) ?: time() }}">
  <meta name="stamp-logo" content="{{ $logoUrl ?? asset('img/Logo SRMP 3.png') }}">
  @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

@php
  $notifList      = collect();
  $kategoriBarang = \App\Models\Kategori::orderBy('nama_kategori')->get();
  $schoolSetting  = \App\Models\SchoolSetting::get();

  $logoUrl = $schoolSetting->logo
    ? (str_starts_with($schoolSetting->logo, 'img/')
        ? asset($schoolSetting->logo)
        : \Illuminate\Support\Facades\Storage::url($schoolSetting->logo))
    : asset('img/Logo SRMP 3.png');

  if (auth()->check()) {
    $role = auth()->user()->role;

    if (auth()->user()->isAdmin()) {
      // Petugas Sarpras, Wakil Kepala, Administrator: notifikasi identik
      // (semua tingkat admin punya akses yang sama untuk menindaklanjuti).
      $notifLaporan = \App\Models\LaporanKerusakan::with('barang')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($l) => ['id' => 'lk-'.$l->id, 'icon' => 'bi-exclamation-triangle', 'icon_class' => '', 'title' => 'Laporan Kerusakan Baru', 'sub' => ($l->barang->nama_barang ?? '-') . ' • ' . $l->created_at->diffForHumans(), 'url' => route('laporan-kerusakan.show', $l->id), 'time' => $l->created_at]);

      $notifPeminjaman = \App\Models\PeminjamanBarang::with('peminjam')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($p) => ['id' => 'pjm-'.$p->id, 'icon' => 'bi-bag-check', 'icon_class' => '', 'title' => 'Peminjaman Baru: ' . $p->nama_kegiatan, 'sub' => ($p->peminjam->name ?? '-') . ' • ' . $p->created_at->diffForHumans(), 'url' => route('peminjaman.show', $p->id), 'time' => $p->created_at]);

      $jatuhTempoList = \App\Models\PeminjamanBarang::with('peminjam')
        ->where('status', 'disetujui')
        ->whereDate('tanggal_kembali', \Carbon\Carbon::tomorrow())
        ->latest()->get()
        ->map(fn($p) => ['id' => 'jt-'.$p->id, 'icon' => 'bi-clock-history', 'icon_class' => 'yellow', 'title' => 'Jatuh Tempo Besok: ' . $p->nama_kegiatan, 'sub' => 'Peminjam: ' . ($p->peminjam->name ?? '-') . ' • Segera tandai selesai', 'url' => route('peminjaman.show', $p->id), 'time' => $p->updated_at]);

      // Permintaan reset password (lupa password) yang menunggu petugas
      $notifReset = \App\Models\PasswordResetRequest::with('user')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($r) => ['id' => 'pwr-'.$r->id, 'icon' => 'bi-key-fill', 'icon_class' => 'yellow', 'title' => 'Permintaan Reset Password', 'sub' => ($r->user->name ?? '-') . ' • ' . $r->created_at->diffForHumans(), 'url' => route('users.index', ['reset' => 1]), 'time' => $r->created_at]);

      $notifList = $notifLaporan->concat($notifPeminjaman)->concat($jatuhTempoList)->concat($notifReset)->sortByDesc('time')->values();

    } elseif (auth()->user()->isPemohon()) {
      // Guru, Wali, Staff (pemohon): notifikasi identik, hanya seputar
      // laporan/peminjaman milik mereka sendiri.
      // Laporan yang baru diupdate dalam 3 hari terakhir, status bukan menunggu
      // Selesai tidak perlu notif lagi — hanya diproses (sedang dikerjakan) dan ditolak
      $notifLaporan = \App\Models\LaporanKerusakan::with('barang')
        ->where('pelapor_id', auth()->id())
        ->whereIn('status', ['diproses', 'ditolak', 'selesai'])
        ->where('updated_at', '>=', \Carbon\Carbon::now()->subDays(3))
        ->latest()->take(5)->get()
        ->map(fn($l) => [
          'id'         => 'lk-'.$l->id,
          'icon'       => $l->status === 'ditolak' ? 'bi-x-circle' : ($l->status === 'selesai' ? 'bi-check-circle' : 'bi-tools'),
          'icon_class' => $l->status === 'ditolak' ? 'red' : '',
          'title'      => $l->status === 'ditolak'
                          ? 'Laporan Ditolak: ' . ($l->barang->nama_barang ?? '-')
                          : ($l->status === 'selesai'
                            ? 'Laporan Selesai: ' . ($l->barang->nama_barang ?? '-')
                            : 'Laporan Sedang Diproses: ' . ($l->barang->nama_barang ?? '-')),
          'sub'        => ($l->catatan_petugas ? Str::limit($l->catatan_petugas, 40) . ' • ' : '') . $l->updated_at->diffForHumans(),
          'url'        => route('pengajuan-laporan.show', $l->id),
          'time'       => $l->updated_at,
        ]);

      // Peminjaman yang baru diupdate dalam 3 hari terakhir, status bukan menunggu & selesai
      $notifPeminjaman = \App\Models\PeminjamanBarang::where('peminjam_id', auth()->id())
        ->whereIn('status', ['disetujui', 'ditolak', 'selesai'])
        ->where('updated_at', '>=', \Carbon\Carbon::now()->subDays(3))
        ->latest()->take(5)->get()
        ->map(fn($p) => [
          'id'         => 'pjm-'.$p->id,
          'icon'       => $p->status === 'ditolak' ? 'bi-bag-x' : ($p->status === 'selesai' ? 'bi-check-circle' : 'bi-bag-check'),
          'icon_class' => $p->status === 'ditolak' ? 'red' : '',
          'title'      => $p->status === 'ditolak'
                          ? 'Peminjaman Ditolak: ' . $p->nama_kegiatan
                          : ($p->status === 'selesai'
                            ? 'Peminjaman Selesai: ' . $p->nama_kegiatan
                            : 'Peminjaman Disetujui: ' . $p->nama_kegiatan),
          'sub'        => $p->updated_at->diffForHumans(),
          'url'        => route('peminjaman-barang.show', $p->id),
          'time'       => $p->updated_at,
        ]);

      $notifList = $notifLaporan->concat($notifPeminjaman)->sortByDesc('time')->values();
    }
  }
@endphp

<div class="toast-container" id="toastContainer"></div>

<div class="confirm-overlay hidden" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon-wrap danger" id="confirmIconWrap"><i class="bi bi-exclamation-triangle-fill" id="confirmIcon"></i></div>
    <div class="confirm-title" id="confirmTitle">Konfirmasi</div>
    <div class="confirm-msg" id="confirmMsg">Apakah kamu yakin?</div>

    <div class="confirm-require hidden" id="confirmRequireWrap">
      <label for="confirmRequireInput" id="confirmRequireLabel">Ketik untuk konfirmasi</label>
      <input type="text" id="confirmRequireInput" autocomplete="off">
    </div>

    <div class="confirm-btns">
      <button class="confirm-btn-cancel" id="confirmCancel">Batal</button>
      <button class="confirm-btn-ok danger" id="confirmOk">Ya, Lanjutkan</button>
    </div>
  </div>
</div>

{{-- School Info Modal --}}
<div class="school-modal-overlay" id="schoolModal">
  <div class="school-modal">
    <div class="school-modal-header">
      <button class="close-btn" onclick="closeSchoolModal()"><i class="bi bi-x"></i></button>
      <img src="{{ $logoUrl }}" alt="Logo" class="school-modal-logo">
      <div class="school-modal-name">{{ $schoolSetting->nama_sekolah }}</div>
      @if($schoolSetting->singkatan)
        <div class="school-modal-short">{{ $schoolSetting->singkatan }}</div>
      @endif
    </div>
    <div class="school-modal-body">
      @if($schoolSetting->deskripsi && $schoolSetting->deskripsi !== '-')
        <p class="school-modal-desc">{{ $schoolSetting->deskripsi }}</p>
      @endif
      <div class="school-modal-info">
        @if($schoolSetting->alamat)
          <div class="school-modal-info-row">
            <i class="bi bi-geo-alt-fill"></i>{{ $schoolSetting->alamat }}
          </div>
        @endif
        @if($schoolSetting->email)
          <div class="school-modal-info-row">
            <i class="bi bi-envelope-fill"></i>{{ $schoolSetting->email }}
          </div>
        @endif
        @if($schoolSetting->telepon && $schoolSetting->telepon !== '-')
          <div class="school-modal-info-row">
            <i class="bi bi-telephone-fill"></i>{{ $schoolSetting->telepon }}
          </div>
        @endif
      </div>
      @if(auth()->user()->isAdmin())
        <a href="{{ route('school-setting.edit') }}" class="school-modal-edit">
          <i class="bi bi-pencil-fill"></i> Edit Informasi Sekolah
        </a>
      @endif
    </div>
  </div>
</div>

@if(session('success'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('success','Berhasil!',@json(session('success'))));</script>@endif
@if(session('error'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('error','Gagal!',@json(session('error'))));</script>@endif
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
  const errs = @json($errors->messages());
  const keys = Object.keys(errs);
  const daftar = keys.map(k => errs[k][0]).slice(0, 3).join(' ');
  showToast('error', 'Data belum tersimpan', daftar + (keys.length > 3 ? ' (+' + (keys.length - 3) + ' kolom lain)' : ''), 7000);
  let pertama = null;
  keys.forEach(k => {
    const nama = k.replace(/\.\d+$/, '');
    const el = document.querySelector('[name="' + nama + '"], [name="' + nama + '[]"]');
    if (!el) return;
    el.classList.add('cv-invalid');
    if (!pertama) pertama = el;
  });
  if (pertama) {
    const t = pertama.type === 'hidden' ? (pertama.parentElement || pertama) : pertama;
    t.scrollIntoView({ behavior: 'smooth', block: 'center' });
    if (pertama.type !== 'hidden' && pertama.focus) pertama.focus({ preventScroll: true });
  }
});
</script>
@endif
@if(session('warning'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('warning','Perhatian!',@json(session('warning'))));</script>@endif

@if(auth()->check() && $notifList->count() > 0)
<script>
// Notif localStorage tracking 
const NOTIF_IDS = @json($notifList->pluck('id')->filter()->values());
const UID       = '{{ auth()->id() }}';
const JUST_LOGGED_IN = {{ session('just_logged_in') ? 'true' : 'false' }};

function getReadNotifs() {
  try {
    const today = new Date().toDateString();
    const stored = JSON.parse(localStorage.getItem('sarpras-notif-read-' + UID) || '{}');

    if (stored.date !== today) return [];
    return stored.ids || [];
  } catch(e) { return []; }
}

function saveReadNotifs(ids) {
  const today = new Date().toDateString();
  localStorage.setItem('sarpras-notif-read-' + UID, JSON.stringify({ date: today, ids }));
}

function markNotifRead(id) {
  if (!id) return;
  const read = getReadNotifs();
  if (!read.includes(id)) {
    read.push(id);
    saveReadNotifs(read);
  }

  const dot = document.getElementById('dot-' + id);
  if (dot) dot.style.opacity = '0';
  updateBadgeCount();
}

function updateBadgeCount() {
  const read    = getReadNotifs();
  const unread  = NOTIF_IDS.filter(id => !read.includes(id));
  const badge   = document.querySelector('.notif-badge');
  const badgeSm = document.querySelector('.badge.ms-1');
  if (badge) {
    if (unread.length > 0) { badge.style.display=''; badge.textContent = unread.length > 9 ? '9+' : unread.length; }
    else badge.style.display = 'none';
  }
  if (badgeSm) {
    if (unread.length > 0) badgeSm.textContent = unread.length + ' baru';
    else badgeSm.style.display = 'none';
  }
}

function applyReadState() {
  const read = getReadNotifs();
  NOTIF_IDS.forEach(id => {
    if (read.includes(id)) {
      const dot = document.getElementById('dot-' + id);
      if (dot) dot.style.opacity = '0';
    }
  });
  updateBadgeCount();
}

document.addEventListener('DOMContentLoaded', () => {
  applyReadState();

  const read   = getReadNotifs();
  const unread = NOTIF_IDS.filter(id => !read.includes(id));

  if (!JUST_LOGGED_IN) return; 
  if (unread.length === 0) return; 

  setTimeout(() => {
      const count = unread.length;
      @php
        $hasLaporan   = $notifList->contains(fn($n) => str_contains($n['icon'], 'exclamation') || str_contains($n['icon'], 'check2') || str_contains($n['icon'], 'info-circle'));
        $hasPeminjaman = $notifList->contains(fn($n) => str_contains($n['icon'], 'bag') || str_contains($n['icon'], 'clock'));
        $hasReset      = $notifList->contains(fn($n) => str_contains($n['icon'], 'key'));
      @endphp
      const hasLaporan   = {{ $hasLaporan ? 'true' : 'false' }};
      const hasPeminjaman = {{ $hasPeminjaman ? 'true' : 'false' }};
      const hasReset      = {{ $hasReset ? 'true' : 'false' }};
      let msg = '';
      if (hasLaporan && hasPeminjaman) msg = 'Ada laporan kerusakan dan peminjaman yang menunggu tindakan.';
      else if (hasLaporan)             msg = 'Ada laporan kerusakan yang menunggu tindakan.';
      else if (hasPeminjaman)          msg = 'Ada peminjaman barang yang menunggu konfirmasi.';
      if (hasReset)                    msg = (msg ? msg + ' ' : '') + 'Ada permintaan reset password dari pengguna.';
      if (!msg)                        msg = 'Kamu punya ' + count + ' notifikasi baru.';

      showNotifPopup(count, msg);
    }, 800);
});

function showNotifPopup(count, msg) {
  const popup = document.createElement('div');
  popup.id = 'notif-popup';
  popup.style.cssText = [
    'position:fixed','bottom:28px','right:28px','z-index:99999',
    'background:white','border-radius:16px',
    'box-shadow:0 8px 32px rgba(27,46,74,.18)',
    'padding:18px 20px','max-width:320px','width:calc(100vw - 48px)',
    'display:flex','gap:14px','align-items:flex-start',
    'animation:slideUpIn .35s cubic-bezier(.34,1.56,.64,1)',
    'border-left:4px solid #C0392B'
  ].join(';');
  popup.innerHTML = `
    <div style="width:40px;height:40px;border-radius:12px;background:#FDECEA;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="bi bi-bell-fill" style="color:#C0392B;font-size:18px"></i>
    </div>
    <div style="flex:1;min-width:0">
      <div style="font-size:14px;font-weight:800;color:var(--tx-strong);margin-bottom:4px">
        ${count} Notifikasi Baru
      </div>
      <div style="font-size:12.5px;color:var(--tx-soft);line-height:1.5;margin-bottom:10px">${msg}</div>
      <button onclick="document.getElementById('bellBtn').click();document.getElementById('notif-popup').remove()"
              style="background:#C0392B;color:white;border:none;border-radius:8px;padding:6px 14px;font-size:12.5px;font-weight:700;font-family:'Nunito',sans-serif;cursor:pointer">
        <i class="bi bi-bell me-1"></i> Cek Notifikasi
      </button>
    </div>
    <button onclick="this.closest('#notif-popup').remove()"
            style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:18px;line-height:1;padding:0;flex-shrink:0">
      <i class="bi bi-x"></i>
    </button>`;
  document.body.appendChild(popup);

  // Auto dismiss setelah 8 detik
  setTimeout(() => {
    if (document.getElementById('notif-popup')) {
      popup.style.animation = 'slideDownOut .3s ease forwards';
      setTimeout(() => popup.remove(), 300);
    }
  }, 8000);
}
</script>
{{-- keyframes di public/css/components.css --}}
@endif

<aside class="sidebar" id="sidebar">
  {{-- Brand / Logo — klik untuk popup info sekolah --}}
  <div class="sidebar-brand" id="schoolBrandBtn">
    <img src="{{ $logoUrl }}" alt="Logo">
    <div class="sidebar-brand-text">
      {{ $schoolSetting->singkatan ?? 'SRMP 3 Pekanbaru' }}
    </div>
    <i class="bi bi-info-circle sidebar-brand-info"></i>
  </div>

  <nav><ul class="p-0 m-0">
    <li class="sidebar-category">Utama</li>
    <li class="nav-item">
      <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
    </li>
    <li class="sidebar-category">Barang & Ruangan</li>
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuBarang" role="button" aria-expanded="{{ request()->routeIs('barang.*') ? 'true' : 'false' }}">
        <i class="bi bi-box-seam"></i> Data Barang Sarpras <i class="bi bi-chevron-down sub-arrow"></i>
      </a>
      <div class="collapse {{ request()->routeIs('barang.*') ? 'show' : '' }}" id="menuBarang" data-bs-parent="#sidebar">
        <ul class="sub-menu">
          @foreach($kategoriBarang as $kat)
            @php
              $cfg = ['label' => $kat->nama_kategori] + $kat->ikon_info;
              $isActive = request('kategori') == $kat->id;
            @endphp
            <li class="nav-item">
              <a href="{{ route('barang.index', ['kategori' => $kat->id]) }}" class="nav-link {{ $isActive ? 'active' : '' }}">
                <i class="bi {{ $cfg['icon'] }}" style="color:{{ $isActive ? 'white' : $cfg['color'] }}"></i>
                {{ $cfg['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a href="{{ route('ruangan.index') }}" class="nav-link {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Data Ruangan
      </a>
    </li>
    @if(auth()->user()->isAdmin())
      <li class="nav-item">
        <a href="{{ route('pengadaan.index') }}" class="nav-link {{ request()->routeIs('pengadaan.*') ? 'active' : '' }}">
          <i class="bi bi-cart-plus"></i> Pengadaan
        </a>
      </li>
      @php $menuInput = request()->routeIs('gudang.*', 'kategori.*'); @endphp
      <li class="nav-item">
        <a class="nav-link {{ $menuInput ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuInput" role="button" aria-expanded="{{ $menuInput ? 'true' : 'false' }}">
          <i class="bi bi-shop"></i> Gudang &amp; Mitra <i class="bi bi-chevron-down sub-arrow"></i>
        </a>
        <div class="collapse {{ $menuInput ? 'show' : '' }}" id="menuInput" data-bs-parent="#sidebar">
          <ul class="sub-menu">
            <li class="nav-item">
              <a href="{{ route('gudang.index') }}" class="nav-link {{ request()->routeIs('gudang.*') ? 'active' : '' }}">
                <i class="bi bi-boxes"></i> Gudang
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> Tambah Mitra
              </a>
            </li>
          </ul>
        </div>
      </li>
    @endif
    <li class="sidebar-category">Peminjaman</li>
    @if(auth()->user()->isPemohon())
      <li class="nav-item">
        <a href="{{ route('peminjaman-barang.index') }}" class="nav-link {{ request()->routeIs('peminjaman-barang.*') ? 'active' : '' }}">
          <i class="bi bi-bag-check"></i> Peminjaman Barang
        </a>
      </li>
    @else
      <li class="nav-item">
        <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
          <i class="bi bi-bag-check"></i> Peminjaman Barang
        </a>
      </li>
    @endif
    <li class="sidebar-category">Laporan & Jadwal</li>
    @if(auth()->user()->isAdmin())
      <li class="nav-item">
        <a href="{{ route('laporan-kerusakan.index') }}" class="nav-link {{ request()->routeIs('laporan-kerusakan.*') ? 'active' : '' }}">
          <i class="bi bi-exclamation-triangle"></i> Laporan Kerusakan
        </a>
      </li>
    @endif
    @if(auth()->user()->isPemohon())
      <li class="nav-item">
        <a href="{{ route('pengajuan-laporan.index') }}" class="nav-link {{ request()->routeIs('pengajuan-laporan.*') ? 'active' : '' }}">
          <i class="bi bi-exclamation-triangle"></i> Laporan Kerusakan
        </a>
      </li>
    @endif
    @if(auth()->user()->isAdmin())
      <li class="sidebar-category">Rekap & Export</li>
      <li class="nav-item">
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
          <i class="bi bi-file-earmark-bar-graph"></i> Laporan & Export
        </a>
      </li>
    @endif
    @if(auth()->user()->isAdmin())
      <li class="sidebar-category">Administrasi</li>
      <li class="nav-item">
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
          <i class="bi bi-people"></i> Kelola Pengguna
          @php $resetPending = \App\Models\PasswordResetRequest::where('status', 'menunggu')->count(); @endphp
          @if($resetPending)
            <span style="margin-left:auto;background:#F59E0B;color:#fff;font-size:10.5px;font-weight:800;min-width:20px;height:20px;border-radius:10px;padding:0 6px;display:inline-flex;align-items:center;justify-content:center" title="{{ $resetPending }} permintaan reset password">{{ $resetPending }}</span>
          @endif
        </a>
      </li>
    @endif
  </ul></nav>
  @if(auth()->user()->isPemohon())
    @php
      $infoPinjam  = \App\Models\PeminjamanBarang::where('peminjam_id', auth()->id())->where('status', 'menunggu')->count();
      $infoLaporan = \App\Models\LaporanKerusakan::where('pelapor_id', auth()->id())->whereIn('status', ['menunggu', 'diproses'])->count();
      $infoFmt     = fn ($n) => $n > 99 ? '99+' : $n;
    @endphp
    <div class="sidebar-info">
      <div class="sidebar-info-head"><i class="bi bi-info-circle"></i> Informasi Sistem</div>
      <div class="sidebar-info-date"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l, d F Y') }}</div>
      <div class="sidebar-info-stats">
        <a href="{{ route('peminjaman-barang.index') }}" class="sidebar-info-stat">
          <span class="sidebar-info-num">{{ $infoFmt($infoPinjam) }}</span>
          <span class="sidebar-info-lbl">Peminjaman menunggu</span>
        </a>
        <a href="{{ route('pengajuan-laporan.index') }}" class="sidebar-info-stat">
          <span class="sidebar-info-num">{{ $infoFmt($infoLaporan) }}</span>
          <span class="sidebar-info-lbl">Laporan berjalan</span>
        </a>
      </div>
      <div class="sidebar-info-help">
        Butuh bantuan? Hubungi petugas sarpras lewat ikon chat di atas.
      </div>
    </div>
  @endif
  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" 
        style="cursor:pointer;color:#C0392B"
        data-confirm="Kamu akan keluar dari sistem. Sampai jumpa!"
        data-confirm-type="warning" data-confirm-title="Keluar dari Sistem?" data-confirm-ok="Ya, Keluar">
        <i class="bi bi-box-arrow-left"></i> Logout
      </button>
    </form>
  </div>
</aside>

<header class="topbar">
  <div style="display:flex;align-items:center;gap:10px">
    <button class="btn-hamburger" id="btnHamburger" type="button"><i class="bi bi-list"></i></button>
    <span class="topbar-title">Sistem Informasi Sarana &amp; Prasarana SRMP 3 Pekanbaru</span>
  </div>
  <div class="topbar-right">
    <button class="btn-theme-toggle" id="btnChat" type="button" title="Chat" style="position:relative">
      <i class="bi bi-chat-dots"></i><span id="chatBadge" hidden></span>
    </button>
    <button class="btn-theme-toggle" id="btnTheme" type="button" title="Ganti tema">
      <i class="bi bi-moon-fill" id="themeIcon"></i>
    </button>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('activity-log.index') }}" class="btn-theme-toggle" title="Riwayat Aktivitas">
        <i class="bi bi-clock-history"></i>
      </a>
    @endif
    <button class="topbar-bell-btn" id="bellBtn" type="button">
      <i class="bi bi-bell"></i>
      @if($notifList->count() > 0)
        <span class="notif-badge">{{ $notifList->count() > 9 ? '9+' : $notifList->count() }}</span>
      @endif
    </button>
    <div class="notif-dropdown" id="notifDropdown">
      <div class="notif-header">
        <i class="bi bi-bell-fill me-2" style="color:#C0392B"></i>Notifikasi
        @if($notifList->count() > 0)
          <span class="badge ms-1" style="background:#FDECEA;color:#C0392B;font-size:11px">{{ $notifList->count() }} baru</span>
        @endif
      </div>
      @forelse($notifList as $n)
        @php $notifId = $n['id'] ?? ''; $isRead = false; @endphp
        @if(!empty($n['url']))
          <a href="{{ $n['url'] }}" class="notif-item {{ $notifId ? 'notif-trackable' : '' }}"
             data-notif-id="{{ $notifId }}"
             style="text-decoration:none;display:flex;position:relative"
             onclick="markNotifRead('{{ $notifId }}');document.getElementById('notifDropdown').classList.remove('open')">
        @else
          <div class="notif-item">
        @endif
          <div class="notif-icon {{ $n['icon_class'] ?? '' }}"><i class="bi {{ $n['icon'] }}"></i></div>
          <div style="flex:1;min-width:0">
            <div class="notif-title">{{ $n['title'] }}</div>
            <div class="notif-sub">{{ $n['sub'] }}</div>
          </div>
          @if($notifId)
            <span class="notif-unread-dot" id="dot-{{ $notifId }}" style="width:8px;height:8px;border-radius:50%;background:#C0392B;flex-shrink:0;margin-top:4px;transition:opacity .2s"></span>
          @endif
        @if(!empty($n['url']))
          </a>
        @else
          </div>
        @endif
      @empty
        <div class="notif-empty">
          <i class="bi bi-bell-slash"></i>
          Tidak ada informasi yang diumumkan
        </div>
      @endforelse
    </div>
    <a href="{{ route('profile.edit') }}" class="topbar-user" style="cursor:pointer;text-decoration:none;color:inherit;">
      <div class="topbar-user-info">
        <div class="topbar-user-name">{{ auth()->user()->name }}</div>
        <div class="topbar-user-role">
          @php
            $roles = [
              'petugas_sarpras' => 'Petugas Sarpras',
              'wakil_kepala'    => 'Wakil Kepala',
              'administrator'  => 'Administrator',
              'guru'           => 'Guru',
              'wali'           => 'Wali Asrama',
              'staff'          => 'Staff',
            ];
            echo $roles[auth()->user()->role] ?? auth()->user()->role;
          @endphp
        </div>
      </div>
      <div class="topbar-avatar">@if(auth()->user()->foto_url)<img src="{{ auth()->user()->foto_url }}" alt="">@else{{ auth()->user()->inisial }}@endif</div>
    </a>
  </div>
</header>

<main class="main-content">@yield('content')</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // THEME TOGGLE 
  const btnTheme  = document.getElementById('btnTheme');
  const themeIcon = document.getElementById('themeIcon');
  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    localStorage.setItem('sarpras-theme', theme);
  }
  applyTheme(localStorage.getItem('sarpras-theme') || 'light');
  btnTheme.addEventListener('click', () => {
    applyTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  });

  // SCHOOL INFO MODAL
  const schoolModal     = document.getElementById('schoolModal');
  const schoolBrandBtn  = document.getElementById('schoolBrandBtn');
  function openSchoolModal()  { schoolModal.classList.add('open'); }
  function closeSchoolModal() { schoolModal.classList.remove('open'); }
  schoolBrandBtn.addEventListener('click', openSchoolModal);
  schoolModal.addEventListener('click', e => { if (e.target === schoolModal) closeSchoolModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSchoolModal(); });

  // SIDEBAR MOBILE
  const sidebar   = document.getElementById('sidebar');
  const overlay   = document.getElementById('sidebarOverlay');
  const hamburger = document.getElementById('btnHamburger');
  function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow='hidden'; }
  function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow=''; }
  if (hamburger) hamburger.addEventListener('click', openSidebar);
  if (overlay)   overlay.addEventListener('click', closeSidebar);
  document.querySelectorAll('.sidebar .nav-link:not([data-bs-toggle])').forEach(link => {
    link.addEventListener('click', () => { if (window.innerWidth <= 768) closeSidebar(); });
  });

  // BELL NOTIF 
  const bell = document.getElementById('bellBtn');
  const dd   = document.getElementById('notifDropdown');
  if (bell) {
    bell.addEventListener('click', e => {
      e.stopPropagation();
      const buka = !dd.classList.contains('open');
      // satu panel saja: buka notifikasi -> tutup chat
      if (buka && window.srmpChat && window.srmpChat.isOpen()) window.srmpChat.close();
      dd.classList.toggle('open', buka);
    });
  }
  document.addEventListener('click', () => dd && dd.classList.remove('open'));
  dd && dd.addEventListener('click', e => e.stopPropagation());

  // TOAST 
  const toastIcons  = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', warning:'bi-exclamation-triangle-fill', info:'bi-info-circle-fill' };
  const toastTitles = { success:'Berhasil!', error:'Gagal!', warning:'Perhatian!', info:'Info' };
  function showToast(type='success', title='', msg='', duration=4000) {
    const container = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast-notif ${type}`;
    t.innerHTML = `<div class="toast-icon"><i class="bi ${toastIcons[type]||'bi-bell'}"></i></div><div class="toast-body"><div class="toast-title">${title||toastTitles[type]}</div>${msg?`<div class="toast-msg">${msg}</div>`:''}</div><button type="button" class="toast-close" aria-label="Tutup"><i class="bi bi-x"></i></button><div class="toast-progress" style="animation-duration:${duration}ms"></div>`;
    container.appendChild(t);
    t._autoTimer = setTimeout(() => dismissToast(t), duration);
  }
  function dismissToast(el) {
    if (!el || el.classList.contains('hiding')) return;
    if (el._autoTimer) clearTimeout(el._autoTimer);
    el.classList.add('hiding');
    setTimeout(() => el.remove(), 250);
  }

  document.getElementById('toastContainer').addEventListener('click', e => {
    const btn = e.target.closest('.toast-close');
    if (btn) dismissToast(btn.closest('.toast-notif'));
  });

  // CONFIRM MODAL 
  let confirmCallback = null;
  function showConfirm({ title, msg, type='danger', okText='Ya, Lanjutkan', cancelText='Batal', onOk, requireText=null, requireLabel=null }) {
    const icons = { danger:'bi-trash-fill', warning:'bi-exclamation-triangle-fill', info:'bi-question-circle-fill', success:'bi-check-circle-fill' };
    document.getElementById('confirmIconWrap').className = `confirm-icon-wrap ${type}`;
    document.getElementById('confirmIcon').className     = `bi ${icons[type]||'bi-question-circle-fill'}`;
    document.getElementById('confirmTitle').textContent  = title || 'Konfirmasi';
    document.getElementById('confirmMsg').textContent    = msg   || 'Apakah kamu yakin?';
    document.getElementById('confirmOk').className       = `confirm-btn-ok ${type}`;
    document.getElementById('confirmOk').textContent     = okText;
    document.getElementById('confirmCancel').textContent = cancelText;

    const reqWrap  = document.getElementById('confirmRequireWrap');
    const reqInput = document.getElementById('confirmRequireInput');
    const okBtn    = document.getElementById('confirmOk');

    if (requireText) {
      reqWrap.classList.remove('hidden');
      document.getElementById('confirmRequireLabel').textContent = requireLabel || `Ketik "${requireText}" untuk melanjutkan`;
      reqInput.value = '';
      reqInput.placeholder = requireText;
      okBtn.disabled = true;
      reqInput.oninput = () => { okBtn.disabled = reqInput.value.trim() !== requireText; };
      setTimeout(() => reqInput.focus(), 100);
    } else {
      reqWrap.classList.add('hidden');
      reqInput.oninput = null;
      okBtn.disabled = false;
    }

    confirmCallback = onOk;
    document.getElementById('confirmOverlay').classList.remove('hidden');
  }
  document.getElementById('confirmOk').addEventListener('click', () => {
    if (document.getElementById('confirmOk').disabled) return;
    document.getElementById('confirmOverlay').classList.add('hidden');
    if (typeof confirmCallback === 'function') confirmCallback();
    confirmCallback = null;
  });
  document.getElementById('confirmCancel').addEventListener('click', () => {
    document.getElementById('confirmOverlay').classList.add('hidden');
    confirmCallback = null;
  });
  document.getElementById('confirmOverlay').addEventListener('click', e => {
    if (e.target === e.currentTarget) { document.getElementById('confirmOverlay').classList.add('hidden'); confirmCallback = null; }
  });

  // DATA-CONFIRM HANDLER 
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      const form   = btn.closest('form');
      const msg    = btn.dataset.confirm;
      const type   = btn.dataset.confirmType  || 'danger';
      const title  = btn.dataset.confirmTitle || (type==='danger'?'Konfirmasi Hapus':type==='warning'?'Keluar dari Sistem?':type==='success'?'Konfirmasi Penerimaan':'Konfirmasi');
      const okText = btn.dataset.confirmOk    || (type==='danger'?'Ya, Hapus':type==='warning'?'Ya, Keluar':type==='success'?'Ya, Terima':'Ya, Lanjutkan');
      const requireText  = btn.dataset.confirmRequire || null;
      const requireLabel = btn.dataset.confirmRequireLabel || null;
      showConfirm({ title, msg, type, okText, requireText, requireLabel, onOk: () => form && form.submit() });
    });
  });
</script>
@include('partials.chat')
@stack('scripts')
<script>

(function() {
  const TIMEOUT_MS   = 15 * 60 * 1000; 
  const WARN_BEFORE  = 60 * 1000; 
  let formTimer, warnTimer, toastEl;

  function hasForm() {
    return document.querySelector('form[method="POST"] input:not([type="hidden"]):not([name="_token"]):not([name="_method"]), form[method="post"] input:not([type="hidden"])') !== null
      || document.querySelector('form input[name="password"], form input[type="file"], form textarea[name]:not([name="search"])') !== null;
  }

  function resetTimer() {
    clearTimeout(formTimer);
    clearTimeout(warnTimer);
    if (toastEl) { toastEl.remove(); toastEl = null; }
    startTimer();
  }

  function startTimer() {
    if (!hasForm()) return;

    warnTimer = setTimeout(() => {
      // Tampilkan warning toast
      toastEl = document.createElement('div');
      toastEl.style.cssText = [
        'position:fixed','bottom:28px','right:28px','z-index:99999',
        'background:white','border-radius:16px',
        'box-shadow:0 8px 32px rgba(27,46,74,.18)',
        'padding:16px 20px','max-width:300px',
        'display:flex','gap:12px','align-items:flex-start',
        'border-left:4px solid #D97706'
      ].join(';');

      let sisa = Math.ceil(WARN_BEFORE / 1000);
      toastEl.innerHTML = `
        <div style="width:36px;height:36px;border-radius:10px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <i class="bi bi-clock-history" style="color:#D97706;font-size:16px"></i>
        </div>
        <div>
          <div style="font-size:13px;font-weight:800;color:var(--tx-strong);margin-bottom:2px">Sesi Form Hampir Berakhir</div>
          <div style="font-size:12px;color:var(--tx-soft)">Halaman akan di-refresh dalam <b id="timeoutCountdown">${sisa}</b> detik. Data yang belum tersimpan akan hilang.</div>
        </div>`;
      document.body.appendChild(toastEl);

      const interval = setInterval(() => {
        sisa--;
        const el = document.getElementById('timeoutCountdown');
        if (el) el.textContent = sisa;
        if (sisa <= 0) clearInterval(interval);
      }, 1000);

    }, TIMEOUT_MS - WARN_BEFORE);

    formTimer = setTimeout(() => {
      // Redirect ke halaman 419
      window.location.href = '/errors/419-timeout';
    }, TIMEOUT_MS);
  }

  // Reset timer saat user berinteraksi dengan form
  document.addEventListener('input',    resetTimer, { passive: true });
  document.addEventListener('change',   resetTimer, { passive: true });
  document.addEventListener('keypress', resetTimer, { passive: true });

  // Tampilkan error kalau dari redirect timeout
  document.addEventListener('DOMContentLoaded', () => {
    startTimer();
  });
})();
</script>

  <script src="{{ asset('js/form-validation.js') }}"></script>
  <script src="{{ asset('js/input-format.js') }}"></script>
  <script src="{{ asset('js/form-enhance.js') }}?v={{ @filemtime(public_path('js/form-enhance.js')) ?: time() }}"></script>
  <script src="{{ asset('js/collapse-card.js') }}?v={{ @filemtime(public_path('js/collapse-card.js')) ?: time() }}"></script>
  <script src="{{ asset('js/table-enhance.js') }}?v={{ @filemtime(public_path('js/table-enhance.js')) ?: time() }}"></script>
  <script src="{{ asset('js/foto-viewer.js') }}?v={{ @filemtime(public_path('js/foto-viewer.js')) ?: time() }}"></script>
</body>
</html>