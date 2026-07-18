@extends('layouts.app')
@section('title','Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

{{-- Page Header --}}
<div class="anim anim-1">
  @php
    $user   = auth()->user();
    $sapaan = $user->jenis_kelamin === 'perempuan' ? 'Ibu' : ($user->jenis_kelamin === 'laki-laki' ? 'Bapak' : '');
  @endphp
  <h1 class="page-title">Selamat Datang{{ $sapaan ? ', '.$sapaan : '' }} {{ $user->name }}</h1>
  <p class="page-subtitle">Pantau peminjaman dan laporan kerusakan yang Anda ajukan.</p>
</div>

{{-- ══ STAT CARDS (data milik guru sendiri) ══ --}}
<div class="stat-grid">
  <div class="stat-card anim anim-2">
    <div class="stat-icon blue">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2980B9" stroke-width="2">
        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 01-8 0"/>
      </svg>
    </div>
    <div class="stat-label">Total Peminjaman Saya</div>
    <div class="stat-value">{{ number_format($stats['peminjaman_total']) }}</div>
  </div>

  <div class="stat-card anim anim-3">
    <div class="stat-icon blue">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2980B9" stroke-width="2">
        <path d="M12 2a10 10 0 100 20 10 10 0 000-20z"/>
        <polyline points="12 6 12 12 16 14"/>
      </svg>
    </div>
    <div class="stat-label">Peminjaman Berjalan</div>
    <div class="stat-value">{{ number_format($stats['peminjaman_aktif']) }}</div>
  </div>

  <div class="stat-card anim anim-4">
    <div class="stat-icon yellow">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D68910" stroke-width="2">
        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
        <polyline points="14 2 14 8 20 8"/>
        <line x1="16" y1="13" x2="8" y2="13"/>
        <line x1="16" y1="17" x2="8" y2="17"/>
      </svg>
    </div>
    <div class="stat-label">Total Laporan Saya</div>
    <div class="stat-value">{{ number_format($stats['laporan_total']) }}</div>
  </div>

  <div class="stat-card anim anim-5">
    <div class="stat-icon red">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
      </svg>
    </div>
    <div class="stat-label">Laporan Diproses</div>
    <div class="stat-value">{{ number_format($stats['laporan_diproses']) }}</div>
  </div>
</div>

{{-- ══ ROW: Peminjaman Saya + Laporan Saya ══ --}}
<div class="chart-grid anim anim-6">

  {{-- Peminjaman Saya --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span class="dash-card-title">Peminjaman Saya Terbaru</span>
      <a href="{{ route('peminjaman-barang.index') }}" class="lihat-semua-link">
        Lihat Semua <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <div class="dashboard-list-scroll">
    @forelse($peminjamanSaya as $p)
      <div class="dash-list-item">
        <div class="dash-list-icon blue">
          <i class="bi bi-bag-check"></i>
        </div>
        <div class="dash-list-body">
          <div class="dash-list-name">{{ $p->nama_kegiatan }}</div>
          <div class="dash-list-meta">
            {{ $p->tanggal_pinjam?->translatedFormat('d M Y') ?? '-' }} • {{ $p->created_at->diffForHumans() }}
          </div>
        </div>
        {!! $p->status_badge !!}
      </div>
    @empty
      <div class="dash-empty">
        <i class="bi bi-inbox"></i>
        Anda belum pernah mengajukan peminjaman.
      </div>
    @endforelse
    </div>
  </div>

  {{-- Laporan Kerusakan Saya --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span class="dash-card-title">Laporan Kerusakan Saya Terbaru</span>
      <a href="{{ route('pengajuan-laporan.index') }}" class="lihat-semua-link">
        Lihat Semua <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <div class="dashboard-list-scroll">
    @forelse($laporanSaya as $l)
      <div class="dash-list-item">
        <div class="dash-list-icon grey">
          <i class="bi bi-wrench"></i>
        </div>
        <div class="dash-list-body">
          <div class="dash-list-name">{{ $l->barang->nama_barang ?? '-' }}</div>
          <div class="dash-list-meta">
            {{ Str::limit($l->deskripsi_kerusakan, 40) }} • {{ $l->created_at->diffForHumans() }}
          </div>
        </div>
        {!! $l->status_badge !!}
      </div>
    @empty
      <div class="dash-empty">
        <i class="bi bi-check2-circle"></i>
        Anda belum pernah membuat laporan kerusakan.
      </div>
    @endforelse
    </div>
  </div>

</div>

@endsection