{{--
  Kartu "Informasi ..." khusus HP (<=768px). Di laptop kartu ini disembunyikan
  dan tampilan lama (.mi-desk) tetap dipakai.
  Buka-tutup memakai mekanisme yang sama dengan Informasi Laporan
  (.collapsible-card + public/js/collapse-card.js + animasi di responsive.css).

  Variabel:
    $title   judul kartu, mis. "Informasi Barang"
    $icon    kelas bootstrap-icons judul, mis. "bi-box-seam"
    $hero    ['icon'=>'bi-..','title'=>'..','code'=>'..','badge'=>'<html badge>'(opsional)]
    $stats   (opsional) [['num'=>'11','label'=>'Total Unit','tone'=>'green|blue|red|'], ...]
    $rows    [['icon'=>'bi-..','label'=>'..','value'=>'..','html'=>false,'block'=>false,'mono'=>false], ...]
    $foto    (opsional) url foto;  $fotoLabel (opsional)
--}}
@php
  $stats     = $stats ?? [];
  $rows      = $rows ?? [];
  $foto      = $foto ?? null;
  $fotoLabel = $fotoLabel ?? 'Foto';
@endphp
<div class="form-card mi-card collapsible-card">
  <button type="button" class="collapse-head" aria-expanded="false">
    <span class="collapse-head-title">
      <i class="bi {{ $icon }}" style="color:var(--primary)"></i>{{ $title }}
    </span>
    <span class="collapse-hint"><span class="when-closed">Lihat detail</span><span class="when-open">Tutup</span></span>
    <i class="bi bi-chevron-down collapse-arrow"></i>
  </button>

  {{-- Ringkasan: selalu terlihat --}}
  <div class="mi-hero">
    <div class="mi-hero-ico"><i class="bi {{ $hero['icon'] }}"></i></div>
    <div class="mi-hero-body">
      <div class="mi-hero-title">{{ $hero['title'] }}</div>
      @if(!empty($hero['code']))<div class="mi-hero-code">{{ $hero['code'] }}</div>@endif
    </div>
    @if(!empty($hero['badge']))<div class="mi-hero-badge">{!! $hero['badge'] !!}</div>@endif
  </div>

  {{-- Detail: ditarik ke bawah / ke atas dengan animasi --}}
  <div class="collapse-body"><div class="collapse-inner"><div class="mi-inner">

    @if(count($stats))
      <div class="mi-stats" style="--n:{{ count($stats) }}">
        @foreach($stats as $st)
          <div class="mi-stat {{ !empty($st['tone']) ? 'is-'.$st['tone'] : '' }}">
            <div class="mi-stat-num">{{ $st['num'] }}</div>
            <div class="mi-stat-lbl">{{ $st['label'] }}</div>
          </div>
        @endforeach
      </div>
    @endif

    @if($foto)
      <div class="mi-foto">
        <div class="foto-laporan-label">{{ $fotoLabel }}</div>
        <img src="{{ $foto }}" class="foto-laporan-img" alt="{{ $fotoLabel }}">
      </div>
    @endif

    <div class="mi-rows">
      @foreach($rows as $r)
        @php $val = !empty($r['html']) ? $r['value'] : e($r['value']); @endphp
        @if(!empty($r['block']))
          <div class="mi-row is-block">
            <div class="mi-row-ico"><i class="bi {{ $r['icon'] }}"></i></div>
            <div class="mi-row-main">
              <div class="mi-row-label">{{ $r['label'] }}</div>
              <div class="mi-row-val">{!! $val !!}</div>
            </div>
          </div>
        @else
          <div class="mi-row">
            <div class="mi-row-ico"><i class="bi {{ $r['icon'] }}"></i></div>
            <div class="mi-row-label">{{ $r['label'] }}</div>
            <div class="mi-row-val {{ !empty($r['mono']) ? 'is-mono' : '' }}">{!! $val !!}</div>
          </div>
        @endif
      @endforeach
    </div>

  </div></div></div>
</div>
