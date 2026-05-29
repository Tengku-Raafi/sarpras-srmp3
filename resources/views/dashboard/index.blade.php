@extends('layouts.app')
@section('title','Dashboard')
@section('content')

{{-- Page Header --}}
<div class="anim anim-1">
  <h1 class="page-title">Selamat Datang, {{ auth()->user()->name }}</h1>
  <p class="page-subtitle">Pantau dan kelola fasilitas sekolah secara efisien.</p>
</div>

{{-- ══ STAT CARDS ══ --}}
<div class="stat-grid">
  <div class="stat-card anim anim-2">
    <div class="stat-icon red">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
      </svg>
    </div>
    <div class="stat-label">Total Barang</div>
    <div class="stat-value">{{ number_format($stats['total_barang']) }}</div>
  </div>

  <div class="stat-card anim anim-3">
    <div class="stat-icon red">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
      </svg>
    </div>
    <div class="stat-label">Barang Rusak</div>
    <div class="stat-value">{{ number_format($stats['barang_rusak']) }}</div>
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
    <div class="stat-label">Laporan Masuk</div>
    <div class="stat-value">{{ number_format($stats['laporan_masuk']) }}</div>
  </div>

  <div class="stat-card anim anim-5">
    <div class="stat-icon blue">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2980B9" stroke-width="2">
        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 01-8 0"/>
      </svg>
    </div>
    <div class="stat-label">Peminjaman Aktif</div>
    <div class="stat-value">{{ number_format($stats['peminjaman_aktif']) }}</div>
  </div>
</div>

{{-- ══ CHARTS ══ --}}
<div class="chart-grid anim anim-5">

  {{-- Kondisi Barang --}}
  <div class="chart-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="chart-title mb-0">Kondisi Barang</div>
      <div class="d-flex gap-3" style="font-size:12px;font-weight:700">
        <span style="color:#166534"><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#A8E6CF;margin-right:4px"></span>Baik</span>
        <span style="color:#92400E"><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#FFE082;margin-right:4px"></span>Perlu Perbaikan</span>
        <span style="color:#991B1B"><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#FFCDD2;margin-right:4px"></span>Rusak</span>
      </div>
    </div>
    <canvas id="chartKondisi" height="180"></canvas>
  </div>

  {{-- Distribusi per Ruangan --}}
  <div class="chart-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="chart-title mb-0">Distribusi per Ruangan</div>
      <select class="form-select form-select-sm w-auto" id="filterRuangan"
              style="font-size:12px;border-radius:8px">
        <option value="all">Semua Ruangan</option>
        @foreach($distribusiRuangan as $r)
          <option value="{{ $r['nama'] }}">{{ $r['nama'] }}</option>
        @endforeach
      </select>
    </div>
    <canvas id="chartRuangan" height="180"></canvas>
  </div>
</div>

{{-- ══ ROW: Peminjaman + Laporan ══ --}}
<div class="chart-grid anim anim-6">

  {{-- Peminjaman Terbaru --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span style="font-size:14px;font-weight:800;color:#1a1a1a">Peminjaman Terbaru</span>
      @if(auth()->user()->role !== 'guru')
        <a href="{{ route('peminjaman.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @else
        <a href="{{ route('peminjaman-barang.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @endif
    </div>
    @forelse($peminjamanAktif ?? [] as $p)
      <div style="display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border)">
        <div style="width:34px;height:34px;border-radius:8px;background:#EBF5FB;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <i class="bi bi-bag-check" style="color:#2980B9;font-size:15px"></i>
        </div>
        <div style="flex:1;min-width:0">
          <div style="font-weight:700;font-size:13.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            {{ $p->nama_kegiatan }}
          </div>
          <div style="font-size:12px;color:var(--text-muted)">
            {{ $p->peminjam->name ?? '-' }} • {{ $p->created_at->diffForHumans() }}
          </div>
        </div>
        {!! $p->status_badge !!}
      </div>
    @empty
      <div style="padding:28px;text-align:center;color:var(--text-muted);font-size:13px">
        <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;opacity:.35"></i>
        Tidak ada peminjaman
      </div>
    @endforelse
  </div>

  {{-- Laporan Kerusakan Terbaru --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span style="font-size:14px;font-weight:800;color:#1a1a1a">Laporan Kerusakan Terbaru</span>
      @if(auth()->user()->role === 'petugas_sarpras')
        <a href="{{ route('laporan-kerusakan.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @elseif(auth()->user()->role === 'wakil_kepala')
        <a href="{{ route('konfirmasi-laporan.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @elseif(auth()->user()->role === 'guru')
        <a href="{{ route('pengajuan-laporan.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @endif
    </div>
    @forelse($laporanTerbaru as $l)
      <div style="display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border)">
        <div style="width:34px;height:34px;border-radius:8px;background:#F5F6FA;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <i class="bi bi-wrench" style="color:#6B7280;font-size:14px"></i>
        </div>
        <div style="flex:1;min-width:0">
          <div style="font-weight:700;font-size:13.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            {{ $l->barang->nama_barang ?? '-' }}
          </div>
          <div style="font-size:12px;color:var(--text-muted)">
            {{ Str::limit($l->deskripsi_kerusakan, 40) }} • {{ $l->created_at->diffForHumans() }}
          </div>
        </div>
        {!! $l->status_badge !!}
      </div>
    @empty
      <div style="padding:28px;text-align:center;color:var(--text-muted);font-size:13px">
        <i class="bi bi-check2-circle" style="font-size:28px;display:block;margin-bottom:8px;opacity:.35"></i>
        Belum ada laporan kerusakan.
      </div>
    @endforelse
  </div>

</div>

@push('styles')
<style>
  .lihat-semua-link {
    font-size: 13px;
    font-weight: 800;
    color: var(--primary);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 8px;
    background: #FDECEA;
    transition: background .15s, gap .15s;
    font-family: 'Nunito', sans-serif;
  }
  .lihat-semua-link:hover { background: #FECACA; color: var(--primary); gap: 8px; }
  .lihat-semua-link .bi { font-size: 12px; transition: transform .15s; }
  .lihat-semua-link:hover .bi { transform: translateX(2px); }
</style>
@endpush

@push('scripts')
<script>
const kondisiData = @json($kondisiChart);
const ruanganData = @json($distribusiRuangan);

// ── Counter animation ─────────────────────────────────────────
function animateCount(el, target, duration = 1200) {
  const start = performance.now();
  requestAnimationFrame(function tick(now) {
    const progress = Math.min((now - start) / duration, 1);
    const ease = 1 - Math.pow(1 - progress, 4);
    el.textContent = Math.floor(target * ease).toLocaleString('id-ID');
    if (progress < 1) requestAnimationFrame(tick);
  });
}
document.querySelectorAll('.stat-value').forEach(el => {
  const target = parseInt(el.textContent.replace(/\D/g, ''), 10);
  if (!isNaN(target)) animateCount(el, target);
});

// ── Chart 1: Kondisi Barang ───────────────────────────────────
new Chart(document.getElementById('chartKondisi'), {
  type: 'bar',
  data: {
    labels: ['Baik', 'Perlu Perbaikan', 'Rusak'],
    datasets: [{
      data: [kondisiData.baik, kondisiData.perbaikan, kondisiData.rusak],
      backgroundColor: ['#A8E6CF', '#FFE082', '#FFCDD2'],
      hoverBackgroundColor: ['#6FCF97', '#F6CB5A', '#EB8C8C'],
      borderRadius: 10,
      borderSkipped: false,
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: {
      y: {
        beginAtZero: true,
        grid: { color: '#F5F6FA' },
        ticks: { font: { family: 'Nunito', weight: '600' }, stepSize: 1 }
      },
      x: {
        grid: { display: false },
        ticks: { font: { family: 'Nunito', weight: '700' } }
      }
    },
    animation: { duration: 800, easing: 'easeOutQuart' }
  }
});

// ── Chart 2: Distribusi Ruangan ───────────────────────────────
let chartRuangan;
function buildRuanganChart(data) {
  if (chartRuangan) chartRuangan.destroy();
  chartRuangan = new Chart(document.getElementById('chartRuangan'), {
    type: 'bar',
    data: {
      labels: data.map(r => r.nama),
      datasets: [{
        label: 'Jumlah Barang',
        data: data.map(r => r.jumlah),
        backgroundColor: '#B0BEC5',
        hoverBackgroundColor: '#C0392B',
        borderRadius: 10,
        borderSkipped: false,
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: '#F5F6FA' },
          ticks: { font: { family: 'Nunito', weight: '600' } }
        },
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Nunito', weight: '600' }, maxRotation: 30 }
        }
      },
      animation: { duration: 500, easing: 'easeOutQuart' }
    }
  });
}
buildRuanganChart(ruanganData);

document.getElementById('filterRuangan').addEventListener('change', function() {
  const val = this.value;
  buildRuanganChart(val === 'all' ? ruanganData : ruanganData.filter(r => r.nama === val));
});
</script>
@endpush
@endsection