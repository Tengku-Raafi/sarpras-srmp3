@extends('layouts.app')
@section('title','Detail Laporan Kerusakan')
@section('content')

<div class="page-header anim anim-1">
  <div>
    <h1 class="page-title">Detail Laporan Kerusakan</h1>
    <p class="page-subtitle">{{ $laporan->kode_laporan }}</p>
  </div>
  <a href="{{ route('laporan-kerusakan.index') }}" class="btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row g-4 anim anim-2">

  {{-- ── Kolom kiri: info laporan ── --}}
  <div class="col-lg-7">
    {{-- Informasi Laporan (HP) --}}
    @php
      $miRows = [
        ['icon'=>'bi-upc-scan','label'=>'Unit / Label','value'=>$laporan->barangLabel->kode_label ?? '-','mono'=>true],
        ['icon'=>'bi-door-open','label'=>'Ruangan','value'=>$laporan->ruangan->nama_ruangan ?? '-'],
        ['icon'=>'bi-person','label'=>'Pelapor','value'=>$laporan->pelapor->name ?? '-'],
        ['icon'=>'bi-calendar3','label'=>'Tanggal Lapor','value'=>$laporan->tanggal_lapor?->translatedFormat('d F Y') ?? '-'],
        ['icon'=>'bi-card-text','label'=>'Deskripsi','value'=>$laporan->deskripsi_kerusakan,'block'=>true],
      ];
      if ($laporan->catatan_petugas && !$laporan->foto_perbaikan) $miRows[] = ['icon'=>'bi-chat-left-text','label'=>'Catatan','value'=>$laporan->catatan_petugas,'block'=>true];
      if ($laporan->konfirmator) {
        $miRows[] = ['icon'=>'bi-person-check','label'=>'Dikonfirmasi Oleh','value'=>$laporan->konfirmator->name];
        $miRows[] = ['icon'=>'bi-clock','label'=>'Waktu Konfirmasi','value'=>$laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i') ?? '-'];
      }
      if ($laporan->tanggal_selesai) $miRows[] = ['icon'=>'bi-check2-all','label'=>'Tanggal Selesai','value'=>$laporan->tanggal_selesai->translatedFormat('d F Y')];
      $miRows[] = ['icon'=>'bi-clock-history','label'=>'Dilaporkan','value'=>$laporan->created_at->translatedFormat('d M Y, H:i')];
      $miFoto = $laporan->foto ? (str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto)) : null;
    @endphp
    @include('partials.info-mobile', [
      'title' => 'Informasi Laporan',
      'icon'  => 'bi-exclamation-triangle',
      'hero'  => ['icon'=>'bi-exclamation-triangle','title'=>$laporan->barang->nama_barang ?? '-','code'=>$laporan->kode_laporan,'badge'=>$laporan->status_badge],
      'stats' => [['num'=>$laporan->jumlah_rusak,'label'=>'Jumlah Rusak (unit)','tone'=>'red']],
      'foto'  => $miFoto,
      'fotoLabel' => 'Foto Kerusakan',
      'rows'  => $miRows,
    ])

    <div class="form-card collapsible-card mi-desk">
      <button type="button" class="collapse-head" aria-expanded="false">
        <span class="collapse-head-title">
          <i class="bi bi-exclamation-triangle" style="color:var(--primary)"></i>Informasi Laporan
        </span>
        <span class="collapse-hint"><span class="when-closed">Lihat detail</span><span class="when-open">Tutup</span></span>
        <i class="bi bi-chevron-down collapse-arrow"></i>
      </button>

      {{-- Ringkasan: selalu terlihat di HP --}}
      <div class="collapse-summary">
        <div class="collapse-summary-row">
          <span class="collapse-summary-kode">{{ $laporan->kode_laporan }}</span>
          {!! $laporan->status_badge !!}
        </div>
        <div class="collapse-summary-sub">
          {{ $laporan->barang->nama_barang ?? '-' }}
          @if($laporan->ruangan) &bull; {{ $laporan->ruangan->nama_ruangan }} @endif
        </div>
      </div>

      <div class="collapse-body"><div class="collapse-inner">

      @if($laporan->foto)
        <div class="inf-foto">
          <div class="foto-laporan-label">Foto Kerusakan</div>
          <img src="{{ str_starts_with($laporan->foto, 'http') ? $laporan->foto : asset('storage/'.$laporan->foto) }}"
               class="foto-laporan-img" alt="Foto Kerusakan">
        </div>
      @endif

      <div class="inf-list">
        <div class="inf-item dup-summary">
          <div class="inf-ico"><i class="bi bi-hash"></i></div>
          <div class="inf-body">
            <div class="inf-label">Kode Laporan</div>
            <div class="inf-value is-kode">{{ $laporan->kode_laporan }}</div>
          </div>
        </div>
        <div class="inf-item dup-summary">
          <div class="inf-ico"><i class="bi bi-flag"></i></div>
          <div class="inf-body">
            <div class="inf-label">Status</div>
          </div>
          <div class="inf-side">{!! $laporan->status_badge !!}</div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-box-seam"></i></div>
          <div class="inf-body">
            <div class="inf-label">Barang</div>
            <div class="inf-value">{{ $laporan->barang->nama_barang ?? '-' }}</div>
          </div>
          <div class="inf-side"><span class="inf-pill">{{ $laporan->jumlah_rusak }} unit</span></div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-upc-scan"></i></div>
          <div class="inf-body">
            <div class="inf-label">Unit / Label</div>
            <div class="inf-value is-mono">{{ $laporan->barangLabel->kode_label ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-door-open"></i></div>
          <div class="inf-body">
            <div class="inf-label">Ruangan Kejadian</div>
            <div class="inf-value">{{ $laporan->ruangan->nama_ruangan ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-person"></i></div>
          <div class="inf-body">
            <div class="inf-label">Pelapor</div>
            <div class="inf-value">{{ $laporan->pelapor->name ?? '-' }}</div>
          </div>
        </div>
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-calendar3"></i></div>
          <div class="inf-body">
            <div class="inf-label">Tanggal Lapor</div>
            <div class="inf-value">{{ $laporan->tanggal_lapor?->translatedFormat('d F Y') }}</div>
          </div>
        </div>
        <div class="inf-item is-top">
          <div class="inf-ico"><i class="bi bi-card-text"></i></div>
          <div class="inf-body">
            <div class="inf-label">Deskripsi Kerusakan</div>
            <div class="inf-value is-desc">{{ $laporan->deskripsi_kerusakan }}</div>
          </div>
        </div>
        @if($laporan->catatan_petugas && !$laporan->foto_perbaikan)
          <div class="inf-item is-top">
            <div class="inf-ico"><i class="bi bi-chat-left-text"></i></div>
            <div class="inf-body">
              <div class="inf-label">Catatan</div>
              <div class="inf-value is-desc">{{ $laporan->catatan_petugas }}</div>
            </div>
          </div>
        @endif
        @if($laporan->konfirmator)
          <div class="inf-item">
            <div class="inf-ico"><i class="bi bi-person-check"></i></div>
            <div class="inf-body">
              <div class="inf-label">Dikonfirmasi Oleh</div>
              <div class="inf-value">{{ $laporan->konfirmator->name }}</div>
              <div class="inf-sub">{{ $laporan->dikonfirmasi_at?->translatedFormat('d F Y, H:i') }}</div>
            </div>
          </div>
        @endif
        @if($laporan->tanggal_selesai)
          <div class="inf-item">
            <div class="inf-ico"><i class="bi bi-check2-all"></i></div>
            <div class="inf-body">
              <div class="inf-label">Tanggal Selesai</div>
              <div class="inf-value">{{ $laporan->tanggal_selesai->translatedFormat('d F Y') }}</div>
            </div>
          </div>
        @endif
        <div class="inf-item">
          <div class="inf-ico"><i class="bi bi-clock-history"></i></div>
          <div class="inf-body">
            <div class="inf-label">Dilaporkan</div>
            <div class="inf-value">{{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</div>
          </div>
        </div>
      </div>
      </div></div>
    </div>

    {{-- Cetak Surat --}}
    <div class="form-card mt-3">
      <div class="form-section-title">
        <i class="bi bi-printer me-2" style="color:var(--primary)"></i>Cetak Dokumen
      </div>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">
        Unduh surat laporan kerusakan ini dalam format Word (bisa diedit) lengkap dengan tanda tangan.
      </p>
      <a href="{{ route('laporan-kerusakan.pdf.single', $laporan->id) }}"
         target="_blank"
         class="btn-outline-custom w-100 justify-content-center"
         style="border-color:#FECACA;color:#C0392B;text-decoration:none;display:flex;align-items:center;gap:8px">
        <i class="bi bi-file-earmark-word"></i> Cetak Surat Laporan Kerusakan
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
        <form method="POST" action="{{ route('laporan-kerusakan.konfirmasi', $laporan->id) }}"
              id="formKonfirmasi">
          @csrf @method('PATCH')
          <input type="hidden" name="status" id="inputStatus" value="">
          <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px">
            Setujui laporan untuk diproses, atau tolak jika unit tidak bisa diperbaiki.
          </p>
          <div class="d-flex gap-2" id="aksiKonfirmasi">
            <button type="button" class="btn-primary-custom flex-fill justify-content-center"
                    onclick="submitSetuju()">
              <i class="bi bi-check-lg"></i> Setujui
            </button>
            <button type="button" class="btn-outline-custom flex-fill justify-content-center"
                    style="border-color:#FECACA;color:#C0392B"
                    onclick="bukaTolak()">
              <i class="bi bi-x-lg"></i> Tolak
            </button>
          </div>

          {{-- Muncul setelah klik Tolak --}}
          <div id="panelTolak" style="display:none">
            <div class="mb-3">
              <label class="form-label">Alasan ditolak <span class="text-danger">*</span></label>
              <textarea name="catatan_petugas" id="alasanTolak" class="form-control" rows="3" maxlength="1000"
                        placeholder="Jelaskan alasan penolakan / mengapa unit tidak bisa diperbaiki..." disabled></textarea>
              @if($laporan->barang_label_id)
                <div style="font-size:11.5px;color:#C0392B;margin-top:4px">
                  Setelah dikirim, unit <strong>{{ $laporan->barangLabel->kode_label ?? '' }}</strong> ditandai
                  <strong>rusak total</strong> dan dipindah ke Gudang Barang Rusak.
                </div>
              @endif
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn-outline-custom flex-fill justify-content-center" onclick="batalTolak()">Batal</button>
              <button type="button" class="btn-primary-custom flex-fill justify-content-center"
                      style="background:#C0392B;border-color:#C0392B" onclick="submitTolak()">
                <i class="bi bi-send"></i> Kirim
              </button>
            </div>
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
            <div style="font-size:11.5px;color:var(--text-muted);margin-top:4px">Maks 10 MB. JPG, PNG, atau WEBP.</div>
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
        <div class="inf-status-box">
          <div class="inf-status-cap">Status saat ini</div>
          {!! $laporan->status_badge !!}
          @if($laporan->konfirmator)
            <div class="inf-status-by">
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
          <div class="inf-foto">
            <img src="{{ str_starts_with($laporan->foto_perbaikan, 'http') ? $laporan->foto_perbaikan : asset('storage/'.$laporan->foto_perbaikan) }}"
                 class="foto-laporan-img foto-perbaikan" alt="Foto Bukti Perbaikan">
          </div>
          <div style="font-size:12px;color:#16A34A;margin-top:8px;font-weight:700">
            <i class="bi bi-check-circle-fill me-1"></i>Barang telah selesai diperbaiki
          </div>
          @if($laporan->catatan_petugas)
            <div class="inf-note">
              <div class="inf-note-lbl">Catatan Penyelesaian</div>
              <div class="inf-note-txt">{{ $laporan->catatan_petugas }}</div>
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
           'title'=>$laporan->konfirmator?($laporan->status==='ditolak'?($laporan->rusak_total?'Ditolak — Rusak Total':'Ditolak'):'Disetujui — Diproses'):'Menunggu Konfirmasi',
           'sub'=>$laporan->konfirmator?$laporan->konfirmator->name.' • '.$laporan->dikonfirmasi_at?->translatedFormat('d M Y, H:i'):null],
          ['done'=>$laporan->status==='selesai',
           'icon'=>'bi-check-all',
           'bg'=>$laporan->status==='selesai'?'#DCFCE7':'#F3F4F6',
           'color'=>$laporan->status==='selesai'?'#16A34A':'#9CA3AF',
           'title'=>$laporan->status==='selesai'?'Selesai Ditangani':'Belum Selesai',
           'sub'=>$laporan->status==='selesai'?$laporan->tanggal_selesai?->translatedFormat('d M Y'):null],
        ];
      @endphp
      <div class="tl-list">
        @foreach($steps as $step)
          <div class="tl-step">
            <div class="tl-dot" style="background:{{ $step['bg'] }}">
              <i class="bi {{ $step['icon'] }}" style="color:{{ $step['color'] }}"></i>
            </div>
            @if(!$loop->last)<div class="tl-line"></div>@endif
            <div class="tl-text">
              <div class="tl-title {{ $step['done'] ? '' : 'is-off' }}">{{ $step['title'] }}</div>
              @if($step['sub'])<div class="tl-sub">{{ $step['sub'] }}</div>@endif
            </div>
          </div>
        @endforeach
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script>
function submitSetuju() {
  document.getElementById('inputStatus').value = 'diproses';
  document.getElementById('alasanTolak').disabled = true;
  showConfirm({ title: 'Setujui Laporan', msg: 'Setujui laporan ini untuk diproses?', type: 'success', okText: 'Ya, Setujui', onOk: () => document.getElementById('formKonfirmasi').submit() });
}
function bukaTolak() {
  document.getElementById('aksiKonfirmasi').style.display = 'none';
  document.getElementById('panelTolak').style.display = 'block';
  const t = document.getElementById('alasanTolak');
  t.disabled = false; t.focus();
}
function batalTolak() {
  document.getElementById('panelTolak').style.display = 'none';
  document.getElementById('aksiKonfirmasi').style.display = 'flex';
  const t = document.getElementById('alasanTolak');
  t.value = ''; t.disabled = true;
}
function submitTolak() {
  const t = document.getElementById('alasanTolak');
  if (!t.value.trim()) {
    showToast('warning', 'Perhatian!', 'Alasan ditolak wajib diisi.');
    t.focus();
    return;
  }
  document.getElementById('inputStatus').value = 'ditolak';
  showConfirm({ title: 'Tolak Laporan', msg: 'Tolak laporan ini? Unit akan ditandai rusak total.', type: 'danger', okText: 'Ya, Tolak', onOk: () => document.getElementById('formKonfirmasi').submit() });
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