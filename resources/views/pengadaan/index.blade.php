@extends('layouts.app')
@section('title','Pengadaan Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Pengadaan Barang</h1>
    <p class="page-subtitle">Kelola pengajuan dan konfirmasi pengadaan fasilitas sekolah</p>
  </div>
  <a href="{{ route('pengadaan.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Tambah Pengadaan
  </a>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <select name="status" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      <option value="diajukan"   {{ request('status')==='diajukan'?'selected':'' }}>Diajukan</option>
      <option value="diproses"   {{ request('status')==='diproses'?'selected':'' }}>Diproses</option>
      <option value="selesai"    {{ request('status')==='selesai'?'selected':'' }}>Selesai</option>
      <option value="dibatalkan" {{ request('status')==='dibatalkan'?'selected':'' }}>Dibatalkan</option>
    </select>

    <select name="sort" class="filter-select" onchange="this.form.submit()">
      <option value="desc" {{ request('sort','desc')==='desc'?'selected':'' }}>Terbaru</option>
      <option value="asc"  {{ request('sort')==='asc'?'selected':'' }}>Terlama</option>
    </select>

    <div class="table-toolbar-right">
      <a href="{{ route('pengadaan.excel') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#16A34A;border-color:#BBF7D0">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
      <a href="{{ route('pengadaan.pdf') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Kategori/Mitra</th>
        <th>Ruangan Tujuan</th>
        <th>Jumlah</th>
        <th>Tgl Pengadaan</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pengadaans as $p)
        <tr>
          <td data-label="Kode"><a href="{{ route('pengadaan.show', $p->id) }}" class="kode-link">{{ $p->kode_pengadaan }}</a></td>
          <td data-label="Nama Barang" style="font-weight:700">
            {{ $p->nama_barang }}
            @if($p->barang?->kode_barang)
              <span style="display:block;font-size:11px;color:var(--text-muted);font-weight:600">{{ $p->barang->kode_barang }}</span>
            @endif
          </td>
          <td data-label="Kategori/Mitra">{{ $p->kategori->nama_kategori ?? '-' }}</td>
          <td data-label="Ruangan Tujuan">
            @if($p->ruangan)
              <span style="font-size:12.5px;font-weight:700;color:#1B2E4A">
                {{ $p->ruangan->nama_ruangan }}
              </span>
              <div style="font-size:11px;color:var(--text-muted)">{{ $p->ruangan->kode_ruangan }}</div>
            @else
              <span style="color:var(--text-muted)">-</span>
            @endif
          </td>
          <td data-label="Jumlah">{{ number_format($p->jumlah) }} Unit</td>
          <td data-label="Tgl Pengadaan">{{ $p->tanggal_pengadaan?->translatedFormat('d M Y') ?? '-' }}</td>
          <td data-label="Status">{!! $p->status_badge !!}</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
              <a href="{{ route('pengadaan.show', $p->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>

              @if($p->status === 'diajukan')
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="diproses">
                  <button type="submit" class="btn-icon" title="Terima"
                          style="background:#DCFCE7;color:#166534"
                          data-confirm="Terima pengadaan {{ $p->nama_barang }}? Status akan berubah jadi Diproses."
                          data-confirm-type="success"
                          data-confirm-title="Konfirmasi Penerimaan"
                          data-confirm-ok="Ya, Terima">
                    <i class="bi bi-check-lg"></i>
                  </button>
                </form>
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="dibatalkan">
                  <button type="submit" class="btn-icon btn-delete" title="Tolak"
                          data-confirm="Tolak pengadaan {{ $p->nama_barang }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Tolak Pengadaan"
                          data-confirm-ok="Ya, Tolak">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </form>

              @elseif($p->status === 'diproses')
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="selesai">
                  <button type="submit" class="btn-icon" title="Tandai Selesai"
                          style="background:#DBEAFE;color:#1D4ED8"
                          data-confirm="Tandai pengadaan {{ $p->nama_barang }} selesai? Stok barang akan dikurangi."
                          data-confirm-type="info"
                          data-confirm-title="Tandai Selesai"
                          data-confirm-ok="Ya, Selesai">
                    <i class="bi bi-check2-all"></i>
                  </button>
                </form>
              @endif

              @if($p->status === 'diajukan')
                <a href="{{ route('pengadaan.edit', $p->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
              @endif

              <form method="POST" action="{{ route('pengadaan.destroy', $p->id) }}" style="display:inline">
                @csrf @method('DELETE')
                @if($p->status === 'selesai')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Pengadaan ini sudah SELESAI. Menghapusnya akan menarik {{ $p->jumlah }} unit {{ $p->nama_barang }} dari ruangan {{ $p->ruangan->nama_ruangan ?? '-' }} dan mengembalikannya ke stok gudang. Tindakan ini tidak bisa dibatalkan."
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Pengadaan Selesai?"
                          data-confirm-ok="Ya, Hapus & Kembalikan Stok"
                          data-confirm-require="{{ $p->kode_pengadaan }}"
                          data-confirm-require-label='Ketik kode "{{ $p->kode_pengadaan }}" untuk konfirmasi'
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                @else
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Yakin hapus pengadaan {{ $p->nama_barang }}?{{ $p->status === 'diproses' ? ' Stok barang akan dikembalikan.' : '' }}"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Pengadaan"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                @endif
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-cart" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada data pengadaan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $pengadaans->links('partials.pagination') }}
</div>
@endsection@extends('layouts.app')
@section('title','Pengadaan Barang')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Pengadaan Barang</h1>
    <p class="page-subtitle">Kelola pengajuan dan konfirmasi pengadaan fasilitas sekolah</p>
  </div>
  <a href="{{ route('pengadaan.create') }}" class="btn-primary-custom">
    <i class="bi bi-plus-lg"></i> Tambah Pengadaan
  </a>
</div>

<div class="table-card anim anim-2">
  <form method="GET" class="table-toolbar">
    <select name="status" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      <option value="diajukan"   {{ request('status')==='diajukan'?'selected':'' }}>Diajukan</option>
      <option value="diproses"   {{ request('status')==='diproses'?'selected':'' }}>Diproses</option>
      <option value="selesai"    {{ request('status')==='selesai'?'selected':'' }}>Selesai</option>
      <option value="dibatalkan" {{ request('status')==='dibatalkan'?'selected':'' }}>Dibatalkan</option>
    </select>

    <select name="sort" class="filter-select" onchange="this.form.submit()">
      <option value="desc" {{ request('sort','desc')==='desc'?'selected':'' }}>Terbaru</option>
      <option value="asc"  {{ request('sort')==='asc'?'selected':'' }}>Terlama</option>
    </select>

    <div class="table-toolbar-right">
      <a href="{{ route('pengadaan.excel') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#16A34A;border-color:#BBF7D0">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </a>
      <a href="{{ route('pengadaan.pdf') }}" class="btn-outline-custom btn-sm-custom"
         style="color:#C0392B;border-color:#FECACA" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </a>
      <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang...">
      </div>
    </div>
  </form>

  <table class="table-cards">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Kategori/Mitra</th>
        <th>Ruangan Tujuan</th>
        <th>Jumlah</th>
        <th>Tgl Pengadaan</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pengadaans as $p)
        <tr>
          <td data-label="Kode"><a href="{{ route('pengadaan.show', $p->id) }}" class="kode-link">{{ $p->kode_pengadaan }}</a></td>
          <td data-label="Nama Barang" style="font-weight:700">
            {{ $p->nama_barang }}
            @if($p->barang?->kode_barang)
              <span style="display:block;font-size:11px;color:var(--text-muted);font-weight:600">{{ $p->barang->kode_barang }}</span>
            @endif
          </td>
          <td data-label="Kategori/Mitra">{{ $p->kategori->nama_kategori ?? '-' }}</td>
          <td data-label="Ruangan Tujuan">
            @if($p->ruangan)
              <span style="font-size:12.5px;font-weight:700;color:#1B2E4A">
                {{ $p->ruangan->nama_ruangan }}
              </span>
              <div style="font-size:11px;color:var(--text-muted)">{{ $p->ruangan->kode_ruangan }}</div>
            @else
              <span style="color:var(--text-muted)">-</span>
            @endif
          </td>
          <td data-label="Jumlah">{{ number_format($p->jumlah) }} Unit</td>
          <td data-label="Tgl Pengadaan">{{ $p->tanggal_pengadaan?->translatedFormat('d M Y') ?? '-' }}</td>
          <td data-label="Status">{!! $p->status_badge !!}</td>
          <td class="td-aksi" data-label="Aksi">
            <div class="action-btns">
              <a href="{{ route('pengadaan.show', $p->id) }}" class="btn-icon btn-view" title="Detail">
                <i class="bi bi-eye"></i>
              </a>

              @if($p->status === 'diajukan')
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="diproses">
                  <button type="submit" class="btn-icon" title="Terima"
                          style="background:#DCFCE7;color:#166534"
                          data-confirm="Terima pengadaan {{ $p->nama_barang }}? Status akan berubah jadi Diproses."
                          data-confirm-type="success"
                          data-confirm-title="Konfirmasi Penerimaan"
                          data-confirm-ok="Ya, Terima">
                    <i class="bi bi-check-lg"></i>
                  </button>
                </form>
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="dibatalkan">
                  <button type="submit" class="btn-icon btn-delete" title="Tolak"
                          data-confirm="Tolak pengadaan {{ $p->nama_barang }}?"
                          data-confirm-type="danger"
                          data-confirm-title="Tolak Pengadaan"
                          data-confirm-ok="Ya, Tolak">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </form>

              @elseif($p->status === 'diproses')
                <form method="POST" action="{{ route('pengadaan.status', $p->id) }}" style="display:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="selesai">
                  <button type="submit" class="btn-icon" title="Tandai Selesai"
                          style="background:#DBEAFE;color:#1D4ED8"
                          data-confirm="Tandai pengadaan {{ $p->nama_barang }} selesai? Stok barang akan dikurangi."
                          data-confirm-type="info"
                          data-confirm-title="Tandai Selesai"
                          data-confirm-ok="Ya, Selesai">
                    <i class="bi bi-check2-all"></i>
                  </button>
                </form>
              @endif

              @if($p->status === 'diajukan')
                <a href="{{ route('pengadaan.edit', $p->id) }}" class="btn-icon btn-edit" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
              @endif

              <form method="POST" action="{{ route('pengadaan.destroy', $p->id) }}" style="display:inline">
                @csrf @method('DELETE')
                @if($p->status === 'selesai')
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Pengadaan ini sudah SELESAI. Menghapusnya akan menarik {{ $p->jumlah }} unit {{ $p->nama_barang }} dari ruangan {{ $p->ruangan->nama_ruangan ?? '-' }} dan mengembalikannya ke stok gudang. Tindakan ini tidak bisa dibatalkan."
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Pengadaan Selesai?"
                          data-confirm-ok="Ya, Hapus & Kembalikan Stok"
                          data-confirm-require="{{ $p->kode_pengadaan }}"
                          data-confirm-require-label='Ketik kode "{{ $p->kode_pengadaan }}" untuk konfirmasi'
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                @else
                  <button type="submit" class="btn-icon btn-delete"
                          data-confirm="Yakin hapus pengadaan {{ $p->nama_barang }}?{{ $p->status === 'diproses' ? ' Stok barang akan dikembalikan.' : '' }}"
                          data-confirm-type="danger"
                          data-confirm-title="Hapus Pengadaan"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                @endif
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">
            <i class="bi bi-cart" style="font-size:32px;display:block;margin-bottom:8px;opacity:.35"></i>
            Belum ada data pengadaan.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $pengadaans->links('partials.pagination') }}
</div>
@endsection