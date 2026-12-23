@extends('layouts.app')
@section('title','Detail Peminjaman')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Peminjaman</h1>
    <p class="page-subtitle">{{ $peminjaman->kode_peminjaman }}</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('peminjaman.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="row g-4 anim anim-2">
  <div class="col-lg-6">

    {{-- INFO PEMINJAMAN (HP) --}}
    @php
      $miRows = [
    ['icon'=>'bi-person','label'=>'Peminjam','value'=>$peminjaman->peminjam->name ?? '-'],
        ['icon'=>'bi-clipboard-check','label'=>'Nama Kegiatan','value'=>$peminjaman->nama_kegiatan,'block'=>true],
        ['icon'=>'bi-calendar-event','label'=>'Tanggal Pinjam','value'=>$peminjaman->tanggal_pinjam?->translatedFormat('d F Y') ?? '-'],
        ['icon'=>'bi-calendar-check','label'=>'Tanggal Kembali','value'=>$peminjaman->tanggal_kembali?->translatedFormat('d F Y') ?? '-'],
      ];
      if ($peminjaman->catatan) $miRows[] = ['icon'=>'bi-chat-left-text','label'=>'Catatan','value'=>$peminjaman->catatan,'block'=>true];
      if ($peminjaman->konfirmator) {
        $miRows[] = ['icon'=>'bi-person-check','label'=>'Dikonfirmasi Oleh','value'=>$peminjaman->konfirmator->name];
        $miRows[] = ['icon'=>'bi-clock','label'=>'Waktu Konfirmasi','value'=>$peminjaman->dikonfirmasi_at?->translatedFormat('d M Y, H:i') ?? '-'];
      }
      $miRows[] = ['icon'=>'bi-clock-history','label'=>'Dicatat','value'=>$peminjaman->created_at->translatedFormat('d M Y, H:i')];
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Informasi Peminjaman',
      'icon'  => 'bi-bag-check',
      'hero'  => ['icon'=>'bi-bag-check','title'=>$peminjaman->nama_kegiatan,'code'=>$peminjaman->kode_peminjaman,'badge'=>$peminjaman->status_badge],
      'stats' => [
        ['num'=>$peminjaman->items->count(),'label'=>'Jenis Barang'],
        ['num'=>$peminjaman->items->sum('jumlah'),'label'=>'Total Unit','tone'=>'red'],
      ],
      'rows'  => $miRows,
    ])

    {{-- INFO PEMINJAMAN --}}
    <div class="form-card mi-desk">
      <div class="form-section-title">
        <i class="bi bi-bag-check me-2" style="color:var(--primary)"></i>Informasi Peminjaman
      </div>
      <div class="detail-row">
        <span class="detail-label">Kode Peminjaman</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $peminjaman->kode_peminjaman }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Status</span>
        <span class="detail-value">{!! $peminjaman->status_badge !!}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Peminjam</span>
        <span class="detail-value">{{ $peminjaman->peminjam->name ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Nama Kegiatan</span>
        <span class="detail-value">{{ $peminjaman->nama_kegiatan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Pinjam</span>
        <span class="detail-value">{{ $peminjaman->tanggal_pinjam?->translatedFormat('d F Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Kembali</span>
        <span class="detail-value">{{ $peminjaman->tanggal_kembali?->translatedFormat('d F Y') }}</span>
      </div>
      @if($peminjaman->catatan)
        <div class="detail-row">
          <span class="detail-label">Catatan</span>
          <span class="detail-value">{{ $peminjaman->catatan }}</span>
        </div>
      @endif
      @if($peminjaman->konfirmator)
        <div class="detail-row">
          <span class="detail-label">Dikonfirmasi Oleh</span>
          <span class="detail-value">{{ $peminjaman->konfirmator->name }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Waktu Konfirmasi</span>
          <span class="detail-value">{{ $peminjaman->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</span>
        </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Dicatat</span>
        <span class="detail-value">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
    </div>

    {{-- CETAK SURAT (HP) --}}
    <div class="form-card mt-3 d-lg-none">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat bukti peminjaman ini dalam format Word (bisa diedit) lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('peminjaman.pdf.single', $peminjaman->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-word"></i> Cetak Surat Bukti Peminjaman
      </a>
    </div>

    {{-- KONFIRMASI --}}
    @if($peminjaman->status === 'menunggu')
      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-check2-circle me-2" style="color:var(--primary)"></i>Konfirmasi Permohonan
        </div>
        <div class="d-flex gap-2">
          <form method="POST" action="{{ route('peminjaman.updateStatus', $peminjaman->id) }}" style="flex:1">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="disetujui">
            <button type="submit" class="btn-primary-custom w-100 justify-content-center"
                    data-confirm="Setujui peminjaman ini? Stok barang akan dikurangi."
                    data-confirm-type="success"
                    data-confirm-title="Setujui Peminjaman"
                    data-confirm-ok="Ya, Setujui">
              <i class="bi bi-check-lg"></i> Setujui
            </button>
          </form>
          <form method="POST" action="{{ route('peminjaman.updateStatus', $peminjaman->id) }}" style="flex:1">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="ditolak">
            <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                    style="border-color:#FECACA;color:#C0392B"
                    data-confirm="Tolak peminjaman ini?"
                    data-confirm-type="danger"
                    data-confirm-title="Tolak Peminjaman"
                    data-confirm-ok="Ya, Tolak">
              <i class="bi bi-x-lg"></i> Tolak
            </button>
          </form>
        </div>
      </div>
    @endif

    @if($peminjaman->status === 'disetujui')
      <div class="form-card mt-3">
        <div class="form-section-title">
          <i class="bi bi-bag-check me-2" style="color:var(--primary)"></i>Selesaikan Peminjaman
        </div>
        <form method="POST" action="{{ route('peminjaman.updateStatus', $peminjaman->id) }}">
          @csrf @method('PATCH')
          <input type="hidden" name="status" value="selesai">
          <button type="submit" class="btn-primary-custom w-100 justify-content-center"
                  data-confirm="Tandai peminjaman ini selesai? Stok barang akan dikembalikan."
                  data-confirm-type="success"
                  data-confirm-title="Selesaikan Peminjaman"
                  data-confirm-ok="Ya, Selesai">
            <i class="bi bi-check-all"></i> Tandai Selesai
          </button>
        </form>
      </div>
    @endif

    @if(auth()->user()->isAdmin())
      <div class="mt-3">
        <form method="POST" action="{{ route('peminjaman.destroy', $peminjaman->id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn-outline-custom w-100 justify-content-center"
                  style="color:#C0392B;border-color:#FECACA"
                  data-confirm="Yakin hapus data peminjaman {{ $peminjaman->kode_peminjaman }}?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Peminjaman"
                  data-confirm-ok="Ya, Hapus">
            <i class="bi bi-trash"></i> Hapus Data Ini
          </button>
        </form>
      </div>
    @endif

  </div>

  {{-- DAFTAR BARANG --}}
  <div class="col-lg-6">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-box-seam me-2" style="color:var(--primary)"></i>Daftar Barang ({{ $peminjaman->items->count() }} item)
      </div>
      <div class="brg-list">
      @foreach($peminjaman->items as $item)
        <div class="brg-item">
          <div class="brg-ico"><i class="bi bi-box-seam"></i></div>
          <div class="brg-info">
            <div class="brg-nama">{{ $item->barang->nama_barang ?? '-' }}</div>
            @if($item->barang?->kode_barang)
              <div class="brg-kode">{{ $item->barang->kode_barang }}</div>
            @endif
          </div>
          <div class="brg-qty">
            <span class="brg-jml">{{ $item->jumlah }} unit</span>
            @if($item->kondisi_kembali)
              <span class="brg-kondisi">{{ ucfirst(str_replace('_', ' ', $item->kondisi_kembali)) }}</span>
            @endif
          </div>
        </div>
      @endforeach
      </div>
      <script>
        // Tampilkan maksimal 4 barang, sisanya digulir
        (function () {
          var list = document.currentScript.previousElementSibling;
          function atur() {
            var item = list.children;
            list.style.maxHeight = list.style.overflowY = list.style.paddingRight = '';
            // Hanya di laptop; di HP semua barang tampil seperti biasa
            if (item.length <= 4 || !window.matchMedia('(min-width: 992px)').matches) return;
            var tinggi = item[3].getBoundingClientRect().bottom - item[0].getBoundingClientRect().top;
            if (tinggi <= 0) return;
            list.style.maxHeight = Math.ceil(tinggi) + 'px';
            list.style.overflowY = 'auto';
            list.style.paddingRight = '6px';
          }
          atur();
          window.addEventListener('load', atur);
          window.addEventListener('resize', atur);
        })();
      </script>
      @if($peminjaman->items->isEmpty())
        <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px">
          <i class="bi bi-box-seam" style="font-size:28px;display:block;margin-bottom:8px;opacity:.35"></i>
          Tidak ada barang tercatat
        </div>
      @endif
    </div>

    {{-- CETAK SURAT (laptop) --}}
    <div class="form-card mt-3 d-none d-lg-block">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat bukti peminjaman ini dalam format Word (bisa diedit) lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('peminjaman.pdf.single', $peminjaman->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-word"></i> Cetak Surat Bukti Peminjaman
      </a>
    </div>
  </div>
</div>

@endsection