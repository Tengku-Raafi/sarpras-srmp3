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

{{-- Ringkasan per role --}}
<div class="stat-grid anim anim-2" style="grid-template-columns:repeat(3,1fr)">
  @php
    $roleConfig = [
      'petugas_sarpras' => ['label' => 'Petugas Sarpras',    'color' => '#C0392B', 'bg' => '#FDECEA', 'icon' => 'bi-person-gear'],
      'guru'            => ['label' => 'Guru / Wali Asrama',  'color' => '#2E86C1', 'bg' => '#EBF5FB', 'icon' => 'bi-person-workspace'],
      'wakil_kepala'    => ['label' => 'Wakil Kepala',        'color' => '#27AE60', 'bg' => '#E8F8F0', 'icon' => 'bi-person-badge'],
    ];
  @endphp
  @foreach($roleConfig as $key => $r)
    <div class="stat-card">
      <div class="stat-icon" style="background:{{ $r['bg'] }}">
        <i class="bi {{ $r['icon'] }}" style="color:{{ $r['color'] }};font-size:18px"></i>
      </div>
      <div class="stat-label">{{ $r['label'] }}</div>
      <div class="stat-value" style="color:{{ $r['color'] }}">{{ $users->where('role', $key)->count() }}</div>
    </div>
  @endforeach
</div>

<div class="table-card anim anim-3" style="margin-top:20px">
  <form method="GET" class="table-toolbar">
    <select name="role" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Role</option>
      <option value="petugas_sarpras" {{ request('role')==='petugas_sarpras'?'selected':'' }}>Petugas Sarpras</option>
      <option value="guru"            {{ request('role')==='guru'?'selected':'' }}>Guru / Wali Asrama</option>
      <option value="wakil_kepala"    {{ request('role')==='wakil_kepala'?'selected':'' }}>Wakil Kepala</option>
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
        <th>NIP</th>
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
          <td style="color:var(--text-muted)" data-label="NIP">{{ $u->nip ?? '-' }}</td>
          <td style="color:var(--text-muted)" data-label="No. HP">{{ $u->no_hp ?? '-' }}</td>
          <td data-label="Role">
            @if($u->role === 'petugas_sarpras')
              <span class="badge-status" style="background:#FDEDEC;color:#C0392B">Petugas Sarpras</span>
            @elseif($u->role === 'guru')
              <span class="badge-status" style="background:#EBF5FB;color:#1A5276">Guru / Wali Asrama</span>
            @else
              <span class="badge-status" style="background:#EAFAF1;color:#1E8449">Wakil Kepala</span>
            @endif
          </td>
          <td style="color:var(--text-muted)" data-label="Bergabung">{{ $u->created_at->format('d M Y') }}</td>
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