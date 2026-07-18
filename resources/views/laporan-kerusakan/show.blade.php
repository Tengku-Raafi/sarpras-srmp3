@extends('layouts.app')
@section('title','Detail Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Laporan Kerusakan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  @if(auth()->user()->isAdmin())
    <a href="{{ route('konfirmasi-laporan.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  @else
    <a href="{{ route('laporan-kerusakan.index') }}" class="btn-outline-custom">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  @endif
</div>

<div class="row g-4 anim anim-2">

  {{-- ── Kolom kiri: info laporan ── --}}
  <div class="col-lg-7">
    <div class="form-card">
      <div class="form-section-title">
        <i class="bi bi-exclamation-triangle me-2" style="color:var(--primary)"></i>Informasi Laporan
      </div>

      @if($laporan->foto)
        <div class="foto-laporan-wrap">
          <div class="foto-laporan-label">Foto Kerusakan</div>
          <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}"
               class="foto-laporan-img" alt="Foto Kerusakan">
        </div>
      @endif



      <div class="detail-row">
        <span class="detail-label">Kode Laporan</span>
        <span class="detail-value" style="color:var(--primary);font-weight:800">{{ $laporan->kode_laporan }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Status</span>
        <span class="detail-value">{!! $laporan->status_badge !!}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Barang</span>
        <span class="detail-value">{{ $laporan->barang->nama_barang ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Ruangan Kejadian</span>
        <span class="detail-value">{{ $laporan->ruangan->nama_ruangan ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Unit / Label</span>
        <span class="detail-value">{{ $laporan->barangLabel->kode_label ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Jumlah Rusak</span>
        <span class="detail-value">{{ $laporan->jumlah_rusak }} Unit</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Pelapor</span>
        <span class="detail-value">{{ $laporan->pelapor->name ?? '-' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Tanggal Lapor</span>
        <span class="detail-value">{{ $laporan->tanggal_lapor?->translatedFormat('d F Y') }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Deskripsi Kerusakan</span>
        <span class="detail-value">{{ $laporan->deskripsi_kerusakan }}</span>
      </div>
      @if($laporan->catatan_petugas)
        <div class="detail-row">
          <span class="detail-label">Catatan</span>
          <span class="detail-value">{{ $laporan->catatan_petugas }}</span>
        </div>
      @endif
      @if($laporan->konfirmator)
        <div class="detail-row">
          <span class="detail-label">Dikonfirmasi Oleh</span>
          <span class="detail-value">{{ $laporan->konfirmator->name }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Waktu Konfirmasi</span>
          <span class="detail-value">{{ $laporan->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</span>
        </div>
      @endif
      @if($laporan->tanggal_selesai)
        <div class="detail-row">
          <span class="detail-label">Tanggal Selesai</span>
          <span class="detail-value">{{ $laporan->tanggal_selesai->translatedFormat('d F Y') }}</span>
        </div>
      @endif
      <div class="detail-row">
        <span class="detail-label">Dilaporkan</span>
        <span class="detail-value">{{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</span>
      </div>
    </div>

    {{-- Cetak Surat --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat laporan kerusakan ini dalam format PDF lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('laporan-kerusakan.pdf.single', $laporan->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-pdf"></i> Cetak Surat Laporan Kerusakan
      </a>
    </div>
  </div>

  {{-- ── Kolom kanan: aksi + timeline ── --}}
  <div class="col-lg-5">

    @if($laporan->status === 'menunggu')
      <div class="form-card">
        <div class="form-section-title">
          <i class="bi bi-check2-circle me-2" style="color:var(--primary)"></i>Konfirmasi Laporan
        </div>
        <form method="POST" action="{{ route('konfirmasi-laporan.konfirmasi', $laporan->id) }}"
              id="formKonfirmasi">
          @csrf @method('PATCH')
          <input type="hidden" name="status" id="inputStatus" value="">
          <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan_petugas" class="form-control" rows="3"
                      placeholder="Alasan atau catatan keputusan (opsional)..."></textarea>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn-primary-custom flex-fill justify-content-center"
                    onclick="submitKonfirmasi('diproses')"
                    data-confirm="Setujui laporan ini untuk diproses?"
                    data-confirm-type="success"
                    data-confirm-title="Setujui Laporan"
                    data-confirm-ok="Ya, Setujui">
              <i class="bi bi-check-lg"></i> Setujui
            </button>
            <button type="button" class="btn-outline-custom flex-fill justify-content-center"
                    style="border-color:#FECACA;color:#C0392B"
                    onclick="submitKonfirmasi('ditolak')"
                    data-confirm="Tolak laporan ini?"
                    data-confirm-type="danger"
                    data-confirm-title="Tolak Laporan"
                    data-confirm-ok="Ya, Tolak">
              <i class="bi bi-x-lg"></i> Tolak
            </button>
          </div>
        </form>
      </div>

    @elseif(in_array($laporan->status, ['diproses', 'ditunda']))
      <div class="form-card">
        <div class="form-section-title">
          <i class="bi bi-tools me-2" style="color:var(--primary)"></i>Selesaikan Perbaikan
        </div>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">
          Tandai laporan selesai setelah barang berhasil diperbaiki. Upload foto bukti perbaikan.
        </p>
        <form method="POST" action="{{ route('laporan-kerusakan.selesai', $laporan->id) }}"
              enctype="multipart/form-data" id="formSelesai">
          @csrf @method('PATCH')
          <div class="mb-3">
            <label class="form-label">Foto Bukti Perbaikan <span class="text-danger">*</span></label>
            <input type="file" name="foto_perbaikan" class="form-control" accept="image/*" required
                   onchange="previewFoto(this)">
            <div style="font-size:11.5px;color:var(--text-muted);margin-top:4px">Max 2MB. Format: JPG, PNG</div>
            <img id="previewImg" src="" alt="" class="foto-preview-img">
          </div>
          <div class="mb-3">
            <label class="form-label">Catatan Penyelesaian</label>
            <textarea name="catatan_petugas" class="form-control" rows="3"
                      placeholder="Keterangan perbaikan yang dilakukan...">{{ $laporan->catatan_petugas }}</textarea>
          </div>
          <button type="submit" id="btnSelesaiSubmit" style="display:none"></button>
          <button type="button" class="btn-primary-custom w-100 justify-content-center"
                  onclick="konfirmasiSelesai()">
            <i class="bi bi-check-all"></i> Tandai Selesai
          </button>
        </form>
      </div>

    @else
      <div class="form-card">
        <div class="form-section-title">
          <i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>Status Laporan
        </div>
        <div style="background:#F9FAFB;border-radius:10px;padding:20px;text-align:center">
          <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px">Status saat ini</div>
          {!! $laporan->status_badge !!}
          @if($laporan->konfirmator)
            <div style="font-size:12px;color:var(--text-muted);margin-top:10px">
              Oleh: {{ $laporan->konfirmator->name }}<br>
              {{ $laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i') }}
            </div>
          @endif
        </div>
      </div>

      @if($laporan->foto_perbaikan)
        <div class="form-card mt-3">
          <div class="form-section-title">
            <i class="bi bi-patch-check-fill me-2" style="color:#16A34A"></i>
            <span style="color:#16A34A">Foto Bukti Perbaikan</span>
          </div>
          <img src="{{ str_starts_with($laporan->foto_perbaikan, 'http') ? $laporan->foto_perbaikan : asset('storage/'.$laporan->foto_perbaikan) }}"
               class="foto-laporan-img foto-perbaikan" alt="Foto Bukti Perbaikan"
               style="width:100%">
          <div style="font-size:12px;color:#16A34A;margin-top:8px;font-weight:600">
            <i class="bi bi-check-circle-fill me-1"></i>Barang telah selesai diperbaiki
          </div>
          @if($laporan->catatan_petugas)
            <div style="margin-top:10px;padding:10px 12px;background:#F0FDF4;border-radius:8px;border:1px solid #DCFCE7">
              <div style="font-size:11px;font-weight:700;color:#16A34A;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Catatan Penyelesaian</div>
              <div style="font-size:13px;color:#374151;font-weight:600">{{ $laporan->catatan_petugas }}</div>
            </div>
          @endif
        </div>
      @endif
    @endif

    {{-- Timeline --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-clock-history me-2" style="color:var(--primary)"></i>Riwayat Alur
      </div>
      @php
        $steps = [
          ['done'=>true,'icon'=>'bi-file-earmark-plus','bg'=>'#DCFCE7','color'=>'#16A34A',
           'title'=>'Laporan Diajukan',
           'sub'=>($laporan->pelapor->name??'-').' • '.$laporan->tanggal_lapor?->translatedFormat('d M Y')],
          ['done'=>$laporan->konfirmator!==null,
           'icon'=>$laporan->status==='ditolak'?'bi-x':'bi-check2',
           'bg'=>$laporan->status==='ditolak'?'#FEE2E2':($laporan->konfirmator?'#DBEAFE':'#F3F4F6'),
           'color'=>$laporan->status==='ditolak'?'#DC2626':($laporan->konfirmator?'#2563EB':'#9CA3AF'),
           'title'=>$laporan->konfirmator?($laporan->status==='ditolak'?'Ditolak':'Disetujui — Diproses'):'Menunggu Konfirmasi',
           'sub'=>$laporan->konfirmator?$laporan->konfirmator->name.' • '.$laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i'):null],
          ['done'=>$laporan->status==='selesai',
           'icon'=>'bi-check-all',
           'bg'=>$laporan->status==='selesai'?'#DCFCE7':'#F3F4F6',
           'color'=>$laporan->status==='selesai'?'#16A34A':'#9CA3AF',
           'title'=>$laporan->status==='selesai'?'Selesai Ditangani':'Belum Selesai',
           'sub'=>$laporan->status==='selesai'?$laporan->tanggal_selesai?->translatedFormat('d M Y'):null],
        ];
      @endphp
      <div style="display:flex;flex-direction:column">
        @foreach($steps as $step)
          <div style="display:flex;gap:12px;align-items:flex-start;{{ !$loop->last?'padding-bottom:16px':'' }};position:relative">
            <div style="width:28px;height:28px;border-radius:50%;background:{{ $step['bg'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;z-index:1">
              <i class="bi {{ $step['icon'] }}" style="color:{{ $step['color'] }};font-size:13px"></i>
            </div>
            @if(!$loop->last)
              <div style="position:absolute;left:13px;top:28px;width:2px;height:calc(100% - 28px);background:#E5E7EB"></div>
            @endif
            <div>
              <div style="font-size:13px;font-weight:700;color:{{ $step['done']?'#1a1a1a':'#9CA3AF' }}">{{ $step['title'] }}</div>
              @if($step['sub'])<div style="font-size:12px;color:var(--text-muted)">{{ $step['sub'] }}</div>@endif
            </div>
          </div>
        @endforeach
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script>
function submitKonfirmasi(status) {
  document.getElementById('inputStatus').value = status;
  const btn = event.currentTarget;
  showConfirm({ title: btn.dataset.confirmTitle, msg: btn.dataset.confirm, type: btn.dataset.confirmType, okText: btn.dataset.confirmOk, onOk: () => document.getElementById('formKonfirmasi').submit() });
}
function previewFoto(input) {
  const img = document.getElementById('previewImg');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
function konfirmasiSelesai() {
  const form = document.getElementById('formSelesai');
  const fileInput = form.querySelector('input[type="file"]');
  if (!fileInput.files || !fileInput.files[0]) {
    showToast('warning', 'Perhatian!', 'Foto bukti perbaikan wajib diupload.');
    return;
  }
  showConfirm({
    title  : 'Selesaikan Perbaikan',
    msg    : 'Tandai laporan ini selesai dan simpan foto bukti perbaikan?',
    type   : 'success',
    okText : 'Ya, Selesai',
    onOk   : () => document.getElementById('btnSelesaiSubmit').click()
  });
}
</script>
@endpush

@endsection