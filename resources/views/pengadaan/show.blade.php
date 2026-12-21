@extends('layouts.app')
@section('title','Detail Pengadaan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Pengadaan</h1>
    <p class="page-subtitle">{{ $pengadaan->kode_pengadaan }}</p>
  </div>
  <div class="d-flex gap-2">
    @if($pengadaan->status === 'diajukan')
      <a href="{{ route('pengadaan.edit', $pengadaan->id) }}" class="btn-outline-custom">
        <i class="bi bi-pencil"></i> Edit
      </a>
    @endif
    @if($pengadaan->status === 'selesai')
      <a href="{{ route('pengadaan.pindah', $pengadaan->id) }}" class="btn-outline-custom"
         style="color:#6D28D9;border-color:#DDD6FE">
        <i class="bi bi-arrow-left-right"></i> Pindahkan
      </a>
    @endif
    @if(in_array($pengadaan->status, ['diproses', 'selesai']))
      <a href="{{ route('pengadaan.print-label', $pengadaan->id) }}" class="btn-outline-custom">
        <i class="bi bi-upc-scan"></i> Cetak Label
      </a>
    @endif
    <a href="{{ route('pengadaan.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

{{-- Banner status --}}
@php
  $bannerStyle = match($pengadaan->status) {
    'diajukan'   => 'background:#FEF3C7;border-color:#FDE68A;color:#92400E',
    'diproses'   => 'background:#DBEAFE;border-color:#BFDBFE;color:#1E40AF',
    'selesai'    => 'background:#DCFCE7;border-color:#BBF7D0;color:#166534',
    'dibatalkan' => 'background:#FEE2E2;border-color:#FECACA;color:#991B1B',
    default      => 'background:var(--chip-bg);border-color:#E5E7EB;color:var(--tx-body)',
  };
  $bannerIcon = match($pengadaan->status) {
    'diajukan'   => 'bi-hourglass-split',
    'diproses'   => 'bi-gear-fill',
    'selesai'    => 'bi-check-circle-fill',
    'dibatalkan' => 'bi-x-circle-fill',
    default      => 'bi-info-circle',
  };
@endphp

<div class="anim anim-2 mb-4 p-3 rounded-3 d-flex align-items-center gap-3 pengadaan-status-banner"
     style="border:1.5px solid;{{ $bannerStyle }}">
  <i class="bi {{ $bannerIcon }}" style="font-size:22px;flex-shrink:0"></i>
  <div>
    <div style="font-weight:800;font-size:14px">
      Status: {{ ucfirst($pengadaan->status) }}
    </div>
    <div style="font-size:12.5px;opacity:.8">
      @if($pengadaan->status === 'diajukan') Menunggu konfirmasi dari petugas.
      @elseif($pengadaan->status === 'diproses') Pengadaan sedang diproses. Tekan Selesai jika sudah terealisasi.
      @elseif($pengadaan->status === 'selesai') Pengadaan telah selesai dan terealisasi.
      @elseif($pengadaan->status === 'dibatalkan') Pengadaan ini telah ditolak/dibatalkan.
      @endif
    </div>
  </div>

  {{-- Tombol aksi di banner --}}
  <div class="ms-auto d-flex gap-2">
    @if($pengadaan->status === 'diajukan')
      <form method="POST" action="{{ route('pengadaan.status', $pengadaan->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="diproses">
        <button type="submit" class="btn-primary-custom"
                style="background:linear-gradient(135deg,#166534,#22C55E)"
                data-confirm="Terima pengadaan ini? Status akan berubah jadi Diproses."
                data-confirm-type="success"
                data-confirm-title="Konfirmasi Penerimaan"
                data-confirm-ok="Ya, Terima">
          <i class="bi bi-check-lg"></i> Terima
        </button>
      </form>
      <form method="POST" action="{{ route('pengadaan.status', $pengadaan->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="dibatalkan">
        <button type="submit" class="btn-outline-custom"
                style="color:#DC2626;border-color:#FECACA"
                data-confirm="Tolak pengadaan ini? Status akan berubah jadi Dibatalkan.">
          <i class="bi bi-x-lg"></i> Tolak
        </button>
      </form>
    @elseif($pengadaan->status === 'diproses')
      <form method="POST" action="{{ route('pengadaan.status', $pengadaan->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="selesai">
        <button type="submit" class="btn-primary-custom"
                style="background:linear-gradient(135deg,#1D4ED8,#3B82F6)"
                data-confirm="Tandai pengadaan ini sebagai Selesai?"
                data-confirm-type="info"
                data-confirm-title="Tandai Selesai"
                data-confirm-ok="Ya, Selesai">
          <i class="bi bi-check2-all"></i> Tandai Selesai
        </button>
      </form>
    @endif
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8 anim anim-3">
    {{-- Informasi Pengadaan (HP) --}}
    @php
      [$miBg, $miFg] = match($pengadaan->status) {
        'diajukan'   => ['#FEF3C7', '#92400E'],
        'diproses'   => ['#DBEAFE', '#1E40AF'],
        'selesai'    => ['#DCFCE7', '#166534'],
        'dibatalkan' => ['#FEE2E2', '#991B1B'],
        default      => ['#F3F4F6', '#4B5563'],
      };
      $miBadge = '<span class="badge-status" style="background:'.$miBg.';color:'.$miFg.'">'.e(strtoupper($pengadaan->status)).'</span>';
      $miRows = [];
      if ($pengadaan->barang?->kode_barang) $miRows[] = ['icon'=>'bi-upc-scan','label'=>'Kode Barang','value'=>$pengadaan->barang->kode_barang];
      $miRows[] = ['icon'=>'bi-tags','label'=>'Kategori / Mitra','value'=>$pengadaan->kategori->nama_kategori ?? '-'];
      $miRows[] = ['icon'=>'bi-calendar-event','label'=>'Tgl Pengadaan','value'=>$pengadaan->tanggal_pengadaan?->translatedFormat('d F Y') ?? '-'];
      $miRows[] = ['icon'=>'bi-card-text','label'=>'Keterangan','value'=>$pengadaan->keterangan ?? '-','block'=>mb_strlen($pengadaan->keterangan ?? '') > 28];
      $miRows[] = ['icon'=>'bi-clock-history','label'=>'Diajukan','value'=>$pengadaan->created_at->translatedFormat('d M Y, H:i')];
      $miRows[] = ['icon'=>'bi-arrow-repeat','label'=>'Terakhir Diupdate','value'=>$pengadaan->updated_at->diffForHumans()];
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Informasi Pengadaan',
      'icon'  => 'bi-cart',
      'hero'  => ['icon'=>'bi-cart','title'=>$pengadaan->nama_barang,'code'=>$pengadaan->kode_pengadaan,'badge'=>$miBadge],
      'stats' => [['num'=>number_format($pengadaan->jumlah),'label'=>'Jumlah (unit)','tone'=>'red']],
      'rows'  => $miRows,
    ])

    <div class="form-card mi-desk">
      <div class="form-section-title">
        <i class="bi bi-cart me-2" style="color:var(--primary)"></i>Informasi Pengadaan
      </div>
      <div class="detail-row">
        <span class="detail-label">Kode Pengadaan</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $pengadaan->kode_pengadaan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Nama Barang</span>
        <span class="detail-value">{{ $pengadaan->nama_barang }}</span>
      </div>
      @if($pengadaan->barang?->kode_barang)
      <div class="detail-row">
        <span class="detail-label">Kode Barang</span>
        <span class="detail-value" style="font-weight:700">{{ $pengadaan->barang->kode_barang }}</span>
      </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Kategori / Mitra</span>
        <span class="detail-value">{{ $pengadaan->kategori->nama_kategori ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Jumlah</span>
        <span class="detail-value">{{ number_format($pengadaan->jumlah) }} Unit</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Pengadaan</span>
        <span class="detail-value">{{ $pengadaan->tanggal_pengadaan?->translatedFormat('d F Y') ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Keterangan</span>
        <span class="detail-value">{{ $pengadaan->keterangan ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Diajukan</span>
        <span class="detail-value">{{ $pengadaan->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Terakhir Diupdate</span>
        <span class="detail-value">{{ $pengadaan->updated_at->diffForHumans() }}</span>
      </div>
    </div>
  </div>

  <div class="col-lg-4 anim anim-4">
    {{-- Timeline status --}}
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-arrow-right-circle me-2" style="color:var(--primary)"></i>Alur Status
      </div>

      @php
        $steps = [
          ['key'=>'diajukan',   'label'=>'Diajukan',   'icon'=>'bi-hourglass-split', 'color'=>'#D97706'],
          ['key'=>'diproses',   'label'=>'Diproses',   'icon'=>'bi-gear-fill',        'color'=>'#2563EB'],
          ['key'=>'selesai',    'label'=>'Selesai',    'icon'=>'bi-check-circle-fill','color'=>'#16A34A'],
        ];
        $statusOrder = ['diajukan'=>0,'diproses'=>1,'selesai'=>2,'dibatalkan'=>99];
        $current = $statusOrder[$pengadaan->status] ?? 0;
      @endphp

      @if($pengadaan->status === 'dibatalkan')
        <div style="text-align:center;padding:20px;color:#991B1B">
          <i class="bi bi-x-circle-fill" style="font-size:36px;display:block;margin-bottom:8px"></i>
          <div style="font-weight:800;font-size:14px">Pengadaan Dibatalkan</div>
        </div>
      @else
        @foreach($steps as $i => $step)
          @php $done = $current >= $i; @endphp
          <div style="display:flex;gap:12px;align-items:flex-start;padding:10px 0;
                      {{ $i < count($steps)-1 ? 'border-bottom:1px solid var(--border)' : '' }}">
            <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;
                        display:flex;align-items:center;justify-content:center;font-size:14px;
                        {{ $done ? 'background:'.$step['color'].';color:white' : 'background:var(--chip-bg);color:var(--text-muted)' }}">
              <i class="bi {{ $step['icon'] }}"></i>
            </div>
            <div>
              <div style="font-size:13px;font-weight:{{ $done ? '800' : '600' }};
                          color:{{ $done ? 'var(--tx-strong)' : 'var(--text-muted)' }}">
                {{ $step['label'] }}
              </div>
              @if($current === $i)
                <div style="font-size:11px;color:{{ $step['color'] }};font-weight:700">● Saat ini</div>
              @endif
            </div>
          </div>
        @endforeach
      @endif
    </div>

    @if($pengadaan->status === 'diajukan')
    <div class="mt-3">
      <form method="POST" action="{{ route('pengadaan.destroy', $pengadaan->id) }}">
        @csrf @method('DELETE')
        <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                style="color:#C0392B;border-color:#FECACA"
                data-confirm="Yakin hapus pengadaan {{ $pengadaan->kode_pengadaan }}?">
          <i class="bi bi-trash"></i> Hapus Pengadaan
        </button>
      </form>
    </div>
    @endif
  </div>
</div>
@endsection