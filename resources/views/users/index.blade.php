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
    <select name="role" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Role</option>
      <optgroup label="Petugas / Admin">
        <option value="petugas_sarpras" {{ request('role')==='petugas_sarpras'?'selected':'' }}>Petugas Sarpras</option>
        <option value="wakil_kepala"    {{ request('role')==='wakil_kepala'?'selected':'' }}>Wakil Kepala</option>
        <option value="administrator"   {{ request('role')==='administrator'?'selected':'' }}>Administrator</option>
      </optgroup>
      <optgroup label="Pemohon">
        <option value="guru"  {{ request('role')==='guru'?'selected':'' }}>Guru</option>
        <option value="wali"  {{ request('role')==='wali'?'selected':'' }}>Wali Asrama</option>
        <option value="staff" {{ request('role')==='staff'?'selected':'' }}>Staff</option>
      </optgroup>
    </select>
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
        <th>NIP/NIK</th>
        <th>No. HP</th>
        <th>Role</th>
        <th>Bergabung</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $i => $u)
        <tr>
          <td style="color:var(--text-muted)" data-label="No">{{ $users->firstItem() + $i }}</td>
          <td data-label="Nama Lengkap">
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0">
                {{ strtoupper(substr($u->name, 0, 1)) }}
              </div>
              <span style="font-weight:600">{{ $u->name }}</span>
              @if($u->id === auth()->id())
                <span style="font-size:11px;background:#E8F8F5;color:#27AE60;padding:2px 7px;border-radius:10px;font-weight:600">Anda</span>
              @endif
            </div>
          </td>
          <td style="color:var(--text-muted)" data-label="Email">{{ $u->email }}</td>
          <td style="color:var(--text-muted)" data-label="NIP/NIK">{{ $u->nip ?? $u->nik ?? '-' }}</td>
          <td style="color:var(--text-muted)" data-label="No. HP">{{ $u->no_hp ?? '-' }}</td>
          <td data-label="Role">
            @php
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
            <span class="badge-status" style="{{ $badgeStyle }}">{{ $roleLabels[$u->role] ?? $u->role }}</span>
          </td>
          <td style="color:var(--text-muted)" data-label="Bergabung"> {{ $u->created_at ? $u->created_at->translatedFormat('d M Y') : '-' }}</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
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
            </div>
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