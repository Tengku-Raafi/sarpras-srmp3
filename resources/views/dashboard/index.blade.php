@extends('layouts.app')
@section('title','Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

{{-- Page Header --}}
<div class="anim anim-1">
  @php
    $user    = auth()->user();
    $sapaan  = $user->jenis_kelamin === 'perempuan' ? 'Ibu' : ($user->jenis_kelamin === 'laki-laki' ? 'Bapak' : '');
  @endphp
  <h1 class="page-title">Selamat Datang{{ $sapaan ? ', '.$sapaan : '' }} {{ $user->name }}</h1>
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
    <div class="chart-head">
      <div class="chart-title mb-0">Kondisi Barang</div>
      <div class="chart-legend">
        <span class="legend-baik"><span class="legend-dot"></span>Baik</span>
        <span class="legend-perbaikan"><span class="legend-dot"></span>Perlu Perbaikan</span>
        <span class="legend-rusak"><span class="legend-dot"></span>Rusak</span>
      </div>
    </div>
    <div class="chart-canvas-wrap"><canvas id="chartKondisi"></canvas></div>
  </div>

  {{-- Distribusi per Ruangan --}}
  <div class="chart-card">
    <div class="chart-head">
      <div class="chart-title mb-0">Distribusi per Ruangan</div>
      <x-filter-dropdown id="filterRuangan" selected="top5" :submit="false"
        :options="['top5' => 'Top 5 Terbanyak', 'all' => 'Semua Ruangan'] + collect($distribusiRuanganAll)->mapWithKeys(fn($r) => [$r['nama'] => $r['nama']])->all()" />
    </div>
    <div class="chart-canvas-wrap" id="chartRuanganWrap"><canvas id="chartRuangan"></canvas></div>
  </div>
</div>

{{-- ══ ROW: Peminjaman + Laporan ══ --}}
<div class="chart-grid anim anim-6">

  {{-- Peminjaman Terbaru --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span class="dash-card-title">Peminjaman Terbaru</span>
      @if(auth()->user()->isPemohon())
        <a href="{{ route('peminjaman-barang.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @else
        <a href="{{ route('peminjaman.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @endif
    </div>
    <div class="dashboard-list-scroll">
    @forelse($peminjamanAktif ?? [] as $p)
      <div class="dash-list-item">
        <div class="dash-list-icon blue">
          <i class="bi bi-bag-check"></i>
        </div>
        <div class="dash-list-body">
          <div class="dash-list-name">{{ $p->nama_kegiatan }}</div>
          <div class="dash-list-meta">
            {{ $p->peminjam->name ?? '-' }} • {{ $p->created_at->diffForHumans() }}
          </div>
        </div>
        {!! $p->status_badge !!}
      </div>
    @empty
      <div class="dash-empty">
        <i class="bi bi-inbox"></i>
        Tidak ada peminjaman
      </div>
    @endforelse
    </div>
  </div>

  {{-- Laporan Kerusakan Terbaru --}}
  <div class="table-card" style="margin-top:0">
    <div class="table-toolbar">
      <span class="dash-card-title">Laporan Kerusakan Terbaru</span>
      @if(auth()->user()->isAdmin())
        <a href="{{ route('laporan-kerusakan.index') }}" class="lihat-semua-link">
          Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
      @endif
    </div>
    <div class="dashboard-list-scroll">
    @forelse($laporanTerbaru as $l)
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
        Belum ada laporan kerusakan.
      </div>
    @endforelse
    </div>
  </div>

</div>

@push('scripts')
<script>
const kondisiData = @json($kondisiChart);
const ruanganTop5 = @json($distribusiRuangan);
const ruanganAll  = @json($distribusiRuanganAll);

// Helper: baca warna dari tema aktif (sinkron light/dark) 
function themeColors() {
  const dark = document.documentElement.getAttribute('data-theme') === 'dark'
            || document.body.getAttribute('data-theme') === 'dark';
  return {
    grid:      dark ? 'rgba(148,163,184,.12)' : '#F5F6FA',
    tick:      dark ? '#94A3B8' : '#6B7280',
    tooltipBg: '#C0392B',                 
    tooltipTxt:'#ffffff',
  };
}

// Konfigurasi tooltip seragam (informatif) 
function tooltipConfig(total) {
  const c = themeColors();
  return {
    enabled: true,
    backgroundColor: c.tooltipBg,
    titleColor: c.tooltipTxt,
    bodyColor: c.tooltipTxt,
    titleFont: { family: 'Nunito', weight: '800', size: 13 },
    bodyFont:  { family: 'Nunito', weight: '600', size: 12.5 },
    padding: 12,
    cornerRadius: 10,
    displayColors: false,
    callbacks: {
      label: function(ctx) {
        const val = ctx.parsed.y;
        const lines = [`Jumlah: ${val.toLocaleString('id-ID')} unit`];
        if (total > 0) {
          const pct = ((val / total) * 100).toFixed(1);
          lines.push(`Porsi: ${pct}% dari total`);
        }
        return lines;
      }
    }
  };
}

// Counter animation kartu statistik 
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

// Chart 1: Kondisi Barang
const totalKondisi = kondisiData.baik + kondisiData.perbaikan + kondisiData.rusak;
const c1 = themeColors();
const chartKondisi = new Chart(document.getElementById('chartKondisi'), {
  type: 'bar',
  data: {
    labels: ['Baik', 'Perlu Perbaikan', 'Rusak'],
    datasets: [{
      data: [kondisiData.baik, kondisiData.perbaikan, kondisiData.rusak],
      backgroundColor: ['#A8E6CF', '#FFE082', '#FFCDD2'],
      hoverBackgroundColor: ['#6FCF97', '#F6CB5A', '#EB8C8C'],
      borderRadius: 10,
      borderSkipped: false,
      maxBarThickness: 80,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: tooltipConfig(totalKondisi),
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: { color: c1.grid },
        ticks: {
          font: { family: 'Nunito', weight: '600' },
          color: c1.tick,
          precision: 0,     // pastikan tick tetap bilangan bulat
          maxTicksLimit: 6  // biar jumlah garis tetap rapi walau datanya makin besar
        }
      },
      x: {
        grid: { display: false },
        ticks: { font: { family: 'Nunito', weight: '700' }, color: c1.tick }
      }
    },
    animation: { duration: 800, easing: 'easeOutQuart' }
  }
});

// ── Chart 2: Distribusi Ruangan (default: top 5 terbanyak, bisa difilter) ──
// Bentuk & gaya disamakan dengan chart Kondisi Barang (bar vertikal,
// rounded, maxBarThickness), hanya warnanya abu-abu solid.
let chartRuangan;
function buildRuanganChart(data) {
  if (chartRuangan) chartRuangan.destroy();
  const total = data.reduce((s, r) => s + r.jumlah, 0);
  const c2 = themeColors();

  const wrap = document.getElementById('chartRuanganWrap');
  const canvas = document.getElementById('chartRuangan');
  const barSlot = 90;       // lebar minimum per bar agar tetap enak dilihat
  const maxVisible = 6;     // di atas ini, canvas melebar & wrapper di-scroll horizontal

  if (data.length > maxVisible) {
    wrap.style.overflowX = 'auto';
    wrap.style.overflowY = 'hidden';
    canvas.style.position = 'static';
    canvas.style.height = '100%';
    canvas.style.width = Math.max(data.length * barSlot, wrap.clientWidth) + 'px';
  } else {
    wrap.style.overflowX = 'hidden';
    wrap.style.overflowY = 'hidden';
    canvas.style.position = 'absolute';
    canvas.style.inset = '0';
    canvas.style.width = '100%';
    canvas.style.height = '100%';
  }

  chartRuangan = new Chart(canvas, {
    type: 'bar',
    data: {
      labels: data.map(r => r.nama.replace(/\)$/, '').split(' (')), // bangunan di baris kedua
      datasets: [{
        label: 'Jumlah Barang',
        data: data.map(r => r.jumlah),
        backgroundColor: '#B0BEC5',
        hoverBackgroundColor: '#90A4AE',
        borderRadius: 10,
        borderSkipped: false,
        maxBarThickness: 80,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: tooltipConfig(total),
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: c2.grid },
          ticks: {
            font: { family: 'Nunito', weight: '600' },
            color: c2.tick,
            precision: 0,
            maxTicksLimit: 6
          }
        },
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Nunito', weight: '700' }, color: c2.tick }
        }
      },
      animation: { duration: 800, easing: 'easeOutQuart' }
    }
  });
}

// Warna garis & teks ikut berubah saat mode gelap/terang diganti tanpa muat ulang
function terapkanTema() {
  const c = themeColors();
  [chartKondisi, chartRuangan].forEach(chart => {
    if (!chart) return;
    chart.options.scales.y.grid.color = c.grid;
    chart.options.scales.x.ticks.color = c.tick;
    chart.options.scales.y.ticks.color = c.tick;
    chart.update('none');
  });
}
const pantauTema = new MutationObserver(terapkanTema);
[document.documentElement, document.body].forEach(el =>
  pantauTema.observe(el, { attributes: true, attributeFilter: ['data-theme'] })
);

// Tampilan awal: top 5 ruangan dengan barang terbanyak
buildRuanganChart(ruanganTop5);

document.getElementById('filterRuangan').addEventListener('change', function() {
  const val = this.value;
  if (val === 'top5') {
    buildRuanganChart(ruanganTop5);
  } else if (val === 'all') {
    buildRuanganChart(ruanganAll);
  } else {
    buildRuanganChart(ruanganAll.filter(r => r.nama === val));
  }
});
</script>
@endpush
@endsection