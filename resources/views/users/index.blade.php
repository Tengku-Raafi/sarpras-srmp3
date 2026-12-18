@extends('layouts.app')
@section('title','Kelola Pengguna')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Kelola Pengguna</h1>
    <p class="page-subtitle">Tambah, edit, dan hapus akun pengguna sistem</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('users.qr-print') }}" target="_blank" class="btn-outline-custom">
      <i class="bi bi-qr-code"></i> QR Registrasi Guru
    </a>
    <a href="{{ route('users.create') }}" class="btn-primary-custom">
      <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </a>
  </div>
</div>

{{-- Ringkasan per tingkat --}}
<div class="stat-grid anim anim-2" style="grid-template-columns:repeat(2,1fr)">
  @php
    // Dikelompokkan per tingkat permission, bukan per role spesifik, karena
    // petugas_sarpras/wakil_kepala/administrator punya akses identik (begitu juga
    // guru/wali/staff). Catatan: hitungan ini terbatas ke halaman saat ini (paginasi).
    $adminCount   = $users->filter(fn($u) => $u->isAdmin())->count();
    $pemohonCount = $users->filter(fn($u) => $u->isPemohon())->count();
  @endphp
  <div class="stat-card">
    <div class="stat-icon" style="background:#FDECEA">
      <i class="bi bi-person-gear" style="color:#C0392B;font-size:18px"></i>
    </div>
    <div class="stat-label">Petugas / Admin</div>
    <div class="stat-value" style="color:#C0392B">{{ $adminCount }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#EBF5FB">
      <i class="bi bi-person-workspace" style="color:#2E86C1;font-size:18px"></i>
    </div>
    <div class="stat-label">Pemohon (Guru/Wali/Staff)</div>
    <div class="stat-value" style="color:#2E86C1">{{ $pemohonCount }}</div>
  </div>
</div>

<div class="table-card anim anim-3" style="margin-top:20px">
  <form method="GET" class="table-toolbar">
    @if(request('reset'))<input type="hidden" name="reset" value="1">@endif
    <x-filter-dropdown name="role" :selected="request('role')"
      :options="['' => 'Semua Role',
        'Petugas / Admin' => ['petugas_sarpras' => 'Petugas Sarpras', 'wakil_kepala' => 'Wakil Kepala', 'administrator' => 'Administrator'],
        'Pemohon' => ['guru' => 'Guru', 'wali' => 'Wali Asrama', 'staff' => 'Staff']]" />
    @if($resetRequests->count())
      <a href="{{ request('reset') ? route('users.index', request()->except('reset', 'page')) : route('users.index', array_merge(request()->except('page'), ['reset' => 1])) }}"
         class="rq-chip {{ request('reset') ? 'on' : '' }}" title="Tampilkan hanya yang meminta reset password">
        <i class="bi bi-key-fill"></i> Minta reset <b>{{ $resetRequests->count() }}</b>@if(request('reset')) <i class="bi bi-x-lg"></i>@endif
      </a>
    @endif
    <div class="table-toolbar-right">
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email...">
      </div>
      <button type="submit" class="btn-outline-custom btn-sm-custom">Cari</button>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Lengkap</th>
        <th>Email</th>
        <th>NIP</th>
        <th>No. HP</th>
        <th>Role</th>
        <th>Bergabung</th>
        <th class="th-aksi">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $i => $u)
        @php $rq = $resetRequests[$u->id] ?? null; @endphp
        <tr @if($rq) class="rq-row" @endif>
          <td style="color:var(--text-muted)" data-label="No"><div class="td-val td-clip">{{ $users->firstItem() + $i }}</div></td>
          <td data-label="Nama Lengkap">
            <div class="td-val"><div style="display:flex;align-items:center;gap:10px">
              <div class="rq-av">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">
                  {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                @if($rq)
                  <button type="button" class="rq-badge" title="Minta reset password · klik untuk proses" aria-label="Minta reset password, klik untuk proses"
                          data-id="{{ $rq->id }}" data-name="{{ $u->name }}"
                          data-email="{{ $u->email }}" data-hp="{{ $u->no_hp }}" data-nip="{{ $u->nip }}"
                          data-time="{{ $rq->created_at->diffForHumans() }}"></button>
                @endif
              </div>
              <span style="font-weight:600">{{ $u->name }}</span>
              @if($u->id === auth()->id())
                <span style="font-size:11px;background:#E8F8F5;color:#27AE60;padding:2px 7px;border-radius:10px;font-weight:600">Anda</span>
              @endif
            </div></div>
          </td>
          <td style="color:var(--text-muted)" data-label="Email"><div class="td-val td-clip">{{ $u->email }}</div></td>
          <td style="color:var(--text-muted)" data-label="NIP"><div class="td-val td-clip">{{ $u->nip ?? '-' }}</div></td>
          <td style="color:var(--text-muted)" data-label="No. HP"><div class="td-val td-clip">{{ $u->no_hp ?? '-' }}</div></td>
          <td data-label="Role">
            <div class="td-val">@php
              $roleLabels = [
                'petugas_sarpras' => 'Petugas Sarpras',
                'wakil_kepala'    => 'Wakil Kepala',
                'administrator'   => 'Administrator',
                'guru'            => 'Guru',
                'wali'            => 'Wali Asrama',
                'staff'           => 'Staff',
              ];
              // Warna badge dikelompokkan per tingkat permission: admin (merah/hijau) vs pemohon (biru).
              $badgeStyle = $u->isAdmin()
                ? 'background:#FDEDEC;color:#C0392B'
                : 'background:#EBF5FB;color:#1A5276';
            @endphp
            <span class="badge-status" style="{{ $badgeStyle }}">{{ $roleLabels[$u->role] ?? $u->role }}</span></div>
          </td>
          <td style="color:var(--text-muted)" data-label="Bergabung"> <div class="td-val td-clip">{{ $u->created_at ? $u->created_at->translatedFormat('d M Y') : '-' }}</div></td>
          <td class="td-aksi" data-label="Aksi">
            <div class="td-val td-val--actions"><div class="action-btns">
              <a href="{{ route('users.edit', $u->id) }}" class="btn-icon btn-edit" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $u->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Hapus akun {{ $u->name }}? Tindakan ini tidak bisa dibatalkan."
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Pengguna"
                          data-confirm-ok="Ya, Hapus"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              @endif
            </div></div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada pengguna.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="pagination-wrap">
    <span class="pagination-info">{{ $users->total() }} pengguna</span>
    {{ $users->links('partials.pagination') }}
  </div>
</div>

@endsection

@push('scripts')
<style>
  .rq-chip{display:inline-flex;align-items:center;gap:6px;background:#FEF3C7;color:#92400E;border:1px solid #F5D08A;border-radius:10px;padding:8px 12px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap}
  .rq-chip.on{background:#F59E0B;color:#fff;border-color:#F59E0B}
  .rq-chip b{background:rgba(0,0,0,.12);border-radius:8px;padding:0 6px}
  .rq-av{position:relative;flex-shrink:0}
  .rq-badge{position:absolute;top:-4px;left:-4px;width:14px;height:14px;padding:0;border-radius:50%;background:#F59E0B;border:2px solid #fff;cursor:pointer;box-shadow:0 0 0 0 rgba(245,158,11,.6);animation:rqPulse 1.8s infinite}
  .rq-badge::after{content:"";position:absolute;inset:-12px}
  .rq-badge:hover{background:#D97706}
  @keyframes rqPulse{70%{box-shadow:0 0 0 7px rgba(245,158,11,0)}100%{box-shadow:0 0 0 0 rgba(245,158,11,0)}}
  tbody tr.rq-row,.table-cards tr.rq-row{background:#FFF8E6;box-shadow:inset 3px 0 0 #F59E0B}
  tbody tr.rq-row:hover{background:#FFF1CC}
  tr.rq-row{cursor:pointer}
  .rq-chip{flex:0 0 auto}
  @media (max-width:768px){
    .table-toolbar > .cd-filter{flex:1 1 0}
    .rq-chip{padding:7px 10px;font-size:12.5px}
  }
  [data-theme="dark"] tbody tr.rq-row,[data-theme="dark"] .table-cards tr.rq-row{background:rgba(245,158,11,.12)}
  .rq-stack{display:flex;flex-direction:column;gap:10px}
  .rq-stack .confirm-btn-ok,.rq-stack .confirm-btn-cancel{width:100%;flex:none}
  .rq-row2{display:flex;gap:10px}
  .rq-row2 .confirm-btn-cancel{flex:1}
  .tmp-box{max-width:460px;text-align:left}
  .tmp-box .confirm-icon-wrap,.tmp-box .confirm-title{text-align:center}
  .tmp-box textarea{width:100%;background:#F9FAFB;border:1.5px dashed #86C9A0;border-radius:10px;padding:10px 12px;font-size:13px;color:#111;resize:vertical;font-family:inherit}
  [data-theme="dark"] .tmp-box textarea{background:#181a20;color:#e5e7eb}
</style>

{{-- Popup: permintaan reset password --}}
<div class="confirm-overlay hidden" id="rqModal">
  <div class="confirm-box">
    <div class="confirm-icon-wrap warning"><i class="bi bi-key-fill"></i></div>
    <div class="confirm-title">Permintaan Reset Password</div>
    <div class="confirm-msg"><b id="rqName"></b><br><span id="rqInfo" style="font-size:12.5px"></span></div>
    <div class="confirm-msg" style="font-size:12.5px;margin-top:-6px">Password sementara akan dibuat. Password lamanya tidak berlaku lagi.</div>
    <form id="rqProses"  method="POST">@csrf</form>
    <form id="rqAbaikan" method="POST">@csrf</form>
    <div class="rq-stack">
      <button type="submit" form="rqProses" class="confirm-btn-ok warning">Buat password sementara</button>
      <div class="rq-row2">
        <button type="submit" form="rqAbaikan" class="confirm-btn-cancel">Abaikan</button>
        <button type="button" class="confirm-btn-cancel" id="rqClose">Tutup</button>
      </div>
    </div>
  </div>
</div>

{{-- Popup: password sementara siap dikirim (tampil sekali) --}}
@if(session('temp_password'))
  @php
    $tp  = session('temp_password');
    $wa  = preg_replace('/\D+/', '', (string) ($tp['no_hp'] ?? ''));
    if ($wa !== '' && str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
    $pesan = "Halo {$tp['name']}, permintaan reset password akun Sistem Informasi Sarpras SRMP 3 Pekanbaru sudah diproses.\n\n"
           . "Email/Username: {$tp['email']}\n"
           . "Password sementara: {$tp['password']}\n\n"
           . "Silakan login, lalu segera ganti password lewat menu Profil. Jangan bagikan password ini ke siapa pun. Terima kasih.";
  @endphp
  <div class="confirm-overlay" id="tmpModal">
    <div class="confirm-box tmp-box">
      <div class="confirm-icon-wrap success"><i class="bi bi-check-lg"></i></div>
      <div class="confirm-title">Password sementara dibuat</div>
      <div class="confirm-msg" style="text-align:center">Salin pesan ini lalu kirim ke {{ $tp['name'] }} (mis. lewat WhatsApp). Password hanya tampil sekali.</div>
      <textarea id="tmpMsg" readonly rows="8">{{ $pesan }}</textarea>
      <div class="rq-stack" style="margin-top:14px">
        <button type="button" class="confirm-btn-ok success" id="tmpCopy"><i class="bi bi-clipboard"></i> Salin pesan</button>
        <div class="rq-row2">
          @if($wa !== '')
            <a class="confirm-btn-cancel" style="text-decoration:none;text-align:center" target="_blank" rel="noopener"
               href="https://wa.me/{{ $wa }}?text={{ rawurlencode($pesan) }}"><i class="bi bi-whatsapp"></i> WhatsApp</a>
          @endif
          <button type="button" class="confirm-btn-cancel" id="tmpClose">Selesai</button>
        </div>
        @if($wa === '')<div style="font-size:12px;color:var(--text-muted);text-align:center">No. HP belum terisi, kirim manual.</div>@endif
      </div>
    </div>
  </div>
@endif

<script>
(() => {
  const modal = document.getElementById('rqModal');
  const urlProses  = @json(route('users.reset.proses', '__ID__'));
  const urlAbaikan = @json(route('users.reset.abaikan', '__ID__'));
  const bukaPopup = b => {
    const d = b.dataset;
    document.getElementById('rqName').textContent = d.name;
    document.getElementById('rqInfo').textContent = [d.email, d.hp, d.nip ? 'NIP ' + d.nip : '', 'diminta ' + d.time].filter(Boolean).join(' · ');
    document.getElementById('rqProses').action  = urlProses.replace('__ID__', d.id);
    document.getElementById('rqAbaikan').action = urlAbaikan.replace('__ID__', d.id);
    modal.classList.remove('hidden');
  };
  // Klik di bagian mana pun pada baris yang di-highlight membuka popup (kecuali tombol edit/hapus & link)
  document.querySelectorAll('tr.rq-row').forEach(tr => tr.addEventListener('click', e => {
    const t = e.target.closest('a,button,form,input,select,textarea');
    if (t && !t.classList.contains('rq-badge')) return;
    const b = tr.querySelector('.rq-badge');
    if (b) bukaPopup(b);
  }));
  const close = () => modal.classList.add('hidden');
  document.getElementById('rqClose').addEventListener('click', close);
  modal.addEventListener('click', e => { if (e.target === modal) close(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

  const tmp = document.getElementById('tmpModal');
  if (tmp) {
    document.getElementById('tmpClose').addEventListener('click', () => tmp.remove());
    document.getElementById('tmpCopy').addEventListener('click', function () {
      const ta = document.getElementById('tmpMsg');
      const done = () => { this.innerHTML = '<i class="bi bi-check2"></i> Tersalin'; };
      if (navigator.clipboard) navigator.clipboard.writeText(ta.value).then(done); else { ta.select(); document.execCommand('copy'); done(); }
    });
  }
})();
</script>
@endpush
