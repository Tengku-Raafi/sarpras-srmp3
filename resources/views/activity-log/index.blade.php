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
    <x-filter-dropdown name="modul" :selected="request('modul')"
      :options="['' => 'Semua Modul'] + collect($modulOptions)->mapWithKeys(fn($m) => [$m => $m])->all()" />

    <x-filter-dropdown name="aksi" :selected="request('aksi')"
      :options="['' => 'Semua Aksi', 'created' => 'Tambah', 'updated' => 'Ubah', 'deleted' => 'Hapus']" />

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
            <div class="td-val td-clip">{{ $log->created_at->translatedFormat('d M Y') }}
            <div style="font-size:11px;color:var(--text-muted)">{{ $log->created_at->format('H:i') }}</div></div>
          </td>
          <td style="font-weight:700" data-label="Pengguna">
            <div class="td-val td-clip">{{ $log->user->name ?? 'Pengguna terhapus' }}
            @if($log->user)
              <div style="font-size:11px;color:var(--text-muted);font-weight:400">{{ $log->user->role_label ?? $log->user->role }}</div>
            @endif</div>
          </td>
          <td data-label="Modul">
            <div class="td-val"><span class="badge-status" style="background:var(--chip-bg);color:var(--tx-body)">{{ $log->modul }}</span></div>
          </td>
          <td data-label="Aksi"><div class="td-val">{!! $log->aksi_badge !!}</div></td>
          <td style="color:var(--text-muted);font-size:13px" data-label="Deskripsi"><div class="td-val td-clip">{{ $log->deskripsi }}</div></td>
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