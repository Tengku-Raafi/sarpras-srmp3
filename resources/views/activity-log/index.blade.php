@extends('layouts.app')
@section('title','Riwayat Aktivitas')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Riwayat Aktivitas</h1>
    <p class="page-subtitle">Catatan aktivitas pengguna dalam sistem</p>
  </div>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar" style="flex-wrap:wrap;gap:8px">
    <select name="modul" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Modul</option>
      @foreach($modulOptions as $m)
        <option value="{{ $m }}" {{ request('modul')===$m?'selected':'' }}>{{ $m }}</option>
      @endforeach
    </select>

    <select name="aksi" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Aksi</option>
      <option value="created" {{ request('aksi')==='created'?'selected':'' }}>Tambah</option>
      <option value="updated" {{ request('aksi')==='updated'?'selected':'' }}>Ubah</option>
      <option value="deleted" {{ request('aksi')==='deleted'?'selected':'' }}>Hapus</option>
    </select>

    <div class="table-toolbar-right">
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aktivitas...">
      </div>
      @if(request()->anyFilled(['modul','aksi','search']))
        <a href="{{ route('activity-log.index') }}" class="btn-outline-custom btn-sm-custom">
          <i class="bi bi-x-circle"></i> Reset
        </a>
      @endif
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Waktu</th>
        <th>Pengguna</th>
        <th>Modul</th>
        <th>Aksi</th>
        <th>Deskripsi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($logs as $log)
        <tr>
          <td data-label="Waktu" style="white-space:nowrap">
            {{ $log->created_at->translatedFormat('d M Y') }}
            <div style="font-size:11px;color:var(--text-muted)">{{ $log->created_at->format('H:i') }}</div>
          </td>
          <td style="font-weight:700" data-label="Pengguna">
            {{ $log->user->name ?? 'Pengguna terhapus' }}
            @if($log->user)
              <div style="font-size:11px;color:var(--text-muted);font-weight:400">{{ $log->user->role_label ?? $log->user->role }}</div>
            @endif
          </td>
          <td data-label="Modul">
            <span class="badge-status" style="background:#F3F4F6;color:#374151">{{ $log->modul }}</span>
          </td>
          <td data-label="Aksi">{!! $log->aksi_badge !!}</td>
          <td style="color:var(--text-muted);font-size:13px" data-label="Deskripsi">{{ $log->deskripsi }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-clock-history" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada aktivitas tercatat.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $logs->links('partials.pagination') }}
</div>
@endsection