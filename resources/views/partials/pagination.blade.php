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
  <div class="pagination-btns">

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
  @endif

</div>