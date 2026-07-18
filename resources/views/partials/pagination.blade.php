<div class="pagination-wrap">

  {{-- Info selalu tampil walau 1 halaman --}}
  <span class="pagination-info">
    @if($paginator->total() > 0)
      Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
      dari {{ $paginator->total() }} data
    @else
      Tidak ada data
    @endif
  </span>

  {{-- Tombol navigasi hanya muncul kalau lebih dari 1 halaman --}}
  @if($paginator->hasPages())

  {{-- Versi lengkap — desktop / tablet --}}
  <div class="pagination-btns pagination-btns-full">

    {{-- Prev --}}
    @if($paginator->onFirstPage())
      <span class="page-btn disabled">
        <i class="bi bi-chevron-left"></i> Prev
      </span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">
        <i class="bi bi-chevron-left"></i> Prev
      </a>
    @endif

    {{-- Nomor halaman --}}
    @foreach($elements as $element)
      @if(is_string($element))
        <span class="page-btn disabled">…</span>
      @endif
      @if(is_array($element))
        @foreach($element as $page => $url)
          @if($page == $paginator->currentPage())
            <span class="page-btn active">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next --}}
    @if($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">
        Next <i class="bi bi-chevron-right"></i>
      </a>
    @else
      <span class="page-btn disabled">
        Next <i class="bi bi-chevron-right"></i>
      </span>
    @endif

  </div>

  {{-- Versi ringkas — mobile: kalau halaman banyak, cuma 2 di awal … 2 di akhir --}}
  <div class="pagination-btns pagination-btns-compact">

    @if($paginator->onFirstPage())
      <span class="page-btn disabled"><i class="bi bi-chevron-left"></i></span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="page-btn"><i class="bi bi-chevron-left"></i></a>
    @endif

    @php
      $lastPage = $paginator->lastPage();
      $current  = $paginator->currentPage();
      $from     = max(1, $current - 1);
      $to       = min($lastPage, $current + 1);
      $showFirst     = $from > 1;
      $showLast      = $to < $lastPage;
      $showLeftDots  = $from > 2;
      $showRightDots = $to < $lastPage - 1;
    @endphp

    @if($showFirst)
      <a href="{{ $paginator->url(1) }}" class="page-btn">1</a>
    @endif
    @if($showLeftDots)
      <span class="page-btn disabled">…</span>
    @endif

    @for($p = $from; $p <= $to; $p++)
      @if($p == $current)
        <span class="page-btn active">{{ $p }}</span>
      @else
        <a href="{{ $paginator->url($p) }}" class="page-btn">{{ $p }}</a>
      @endif
    @endfor

    @if($showRightDots)
      <span class="page-btn disabled">…</span>
    @endif
    @if($showLast)
      <a href="{{ $paginator->url($lastPage) }}" class="page-btn">{{ $lastPage }}</a>
    @endif

    @if($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="page-btn"><i class="bi bi-chevron-right"></i></a>
    @else
      <span class="page-btn disabled"><i class="bi bi-chevron-right"></i></span>
    @endif

  </div>
  @endif

</div>