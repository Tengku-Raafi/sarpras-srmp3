<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BarangLabel;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Perpindahan barang antar ruangan / area luar untuk pengadaan yang sudah SELESAI.
 *
 * Unit langsung berpindah ke ruangan tujuan (tidak lewat gudang), jadi stok tidak berubah.
 * DBR/DBL dibaca dari baris pengadaan, jadi:
 *  - semua unit dipindah  -> baris pengadaan itu dialihkan ke ruangan tujuan;
 *  - sebagian unit dipindah -> baris dipecah: baris lama berkurang, baris baru (selesai) untuk ruangan tujuan.
 * Alur pengadaan yang sudah ada (ajukan/proses/selesai/hapus) tidak diubah.
 */
class PerpindahanBarangController extends Controller
{
    /** Unit milik pengadaan ini yang saat ini benar-benar berada di ruangannya (unit rusak total sudah keluar). */
    private function unitDiRuangan(PengadaanBarang $p)
    {
        return BarangLabel::where('pengadaan_id', $p->id)
            ->where('ruangan_id', $p->ruangan_id)
            ->orderBy('urutan');
    }

    private function bolehDipindah(PengadaanBarang $p): ?string
    {
        if ($p->status !== 'selesai') {
            return 'Hanya pengadaan berstatus Selesai yang bisa dipindahkan.';
        }
        if (!$p->ruangan_id) {
            return 'Pengadaan ini belum punya ruangan tujuan.';
        }
        if ($this->unitDiRuangan($p)->count() < 1) {
            return 'Tidak ada unit yang sedang berada di ruangan ini (semua unit sudah ditarik atau rusak total).';
        }
        return null;
    }

    public function create($id)
    {
        $p = PengadaanBarang::with('ruangan', 'barang', 'kategori')->findOrFail($id);

        if ($alasan = $this->bolehDipindah($p)) {
            return redirect()->route('pengadaan.show', $p->id)->with('error', $alasan);
        }

        return view('pengadaan.pindah', [
            'p'        => $p,
            'maks'     => $this->unitDiRuangan($p)->count(),
            'ruangans' => Ruangan::where('id', '!=', $p->ruangan_id)->orderBy('nama_ruangan')->get(),
        ]);
    }

    public function store(Request $request, $id)
    {
        $p = PengadaanBarang::with('ruangan')->findOrFail($id);

        if ($alasan = $this->bolehDipindah($p)) {
            return redirect()->route('pengadaan.show', $p->id)->with('error', $alasan);
        }

        $request->validate([
            'ruangan_id'     => ['required', 'exists:ruangans,id', Rule::notIn([$p->ruangan_id])],
            'jumlah'         => 'required|integer|min:1',
            'tanggal_pindah' => 'required|date',
            'keterangan'     => 'nullable|string|max:500',
        ], [
            'ruangan_id.required' => 'Pilih ruangan tujuan.',
            'ruangan_id.not_in'   => 'Ruangan tujuan sama dengan ruangan saat ini.',
            'jumlah.required'     => 'Jumlah unit wajib diisi.',
            'jumlah.min'          => 'Minimal pindahkan 1 unit.',
        ]);

        $jumlah  = (int) $request->jumlah;
        $tujuan  = Ruangan::findOrFail($request->ruangan_id);
        $tanggal = Carbon::parse($request->tanggal_pindah);

        $hasil = DB::transaction(function () use ($id, $jumlah, $tujuan, $tanggal, $request) {
            // Kunci baris supaya dua petugas tidak memindahkan unit yang sama bersamaan
            $p    = PengadaanBarang::with('ruangan')->lockForUpdate()->findOrFail($id);
            $asal = $p->ruangan;

            if ($this->bolehDipindah($p)) {
                throw ValidationException::withMessages(['jumlah' => 'Data pengadaan baru saja berubah. Muat ulang halaman lalu coba lagi.']);
            }

            $unit = $this->unitDiRuangan($p)->lockForUpdate()->limit($jumlah)->get();
            if ($unit->count() < $jumlah) {
                $maks = $this->unitDiRuangan($p)->count();
                throw ValidationException::withMessages(['jumlah' => "Hanya {$maks} unit yang sedang berada di {$asal->nama_ruangan}."]);
            }

            $catatan = '[' . $tanggal->format('d/m/Y') . "] {$jumlah} unit dipindah dari {$asal->nama_ruangan} ke {$tujuan->nama_ruangan}"
                     . ($request->filled('keterangan') ? ': ' . trim($request->keterangan) : '');

            if ($jumlah === (int) $p->jumlah) {
                // Semua unit pindah: cukup alihkan baris pengadaannya
                BarangLabel::whereIn('id', $unit->pluck('id'))->update(['ruangan_id' => $tujuan->id]);
                $p->update([
                    'ruangan_id' => $tujuan->id,
                    'keterangan' => trim(($p->keterangan ? $p->keterangan . "\n" : '') . $catatan),
                ]);
                return $p;
            }

            // Sebagian unit pindah: pecah jadi baris baru untuk ruangan tujuan
            $baru = PengadaanBarang::create([
                'kode_pengadaan'    => $this->kodeBaru(),
                'barang_id'         => $p->barang_id,
                'nama_barang'       => $p->nama_barang,
                'kategori_id'       => $p->kategori_id,
                'ruangan_id'        => $tujuan->id,
                'gudang_asal_id'    => $p->gudang_asal_id,
                'jumlah'            => $jumlah,
                'sumber_dana'       => $p->sumber_dana,
                'tanggal_pengadaan' => $tanggal->toDateString(),
                'harga_satuan'      => $p->harga_satuan,
                'status'            => 'selesai',
                'keterangan'        => "Pindahan dari {$p->kode_pengadaan} ({$asal->nama_ruangan}), {$jumlah} unit"
                                     . ($request->filled('keterangan') ? ': ' . trim($request->keterangan) : ''),
            ]);

            BarangLabel::whereIn('id', $unit->pluck('id'))->update([
                'ruangan_id'   => $tujuan->id,
                'pengadaan_id' => $baru->id,
            ]);

            $p->update([
                'jumlah'     => $p->jumlah - $jumlah,
                'keterangan' => trim(($p->keterangan ? $p->keterangan . "\n" : '') . $catatan . " (menjadi {$baru->kode_pengadaan})"),
            ]);

            return $baru;
        });

        ActivityLog::catat('updated', 'Pengadaan',
            "Memindahkan {$jumlah} unit '{$p->nama_barang}' dari '{$p->ruangan?->nama_ruangan}' ke '{$tujuan->nama_ruangan}' (pengadaan {$p->kode_pengadaan})");

        return redirect()->route('pengadaan.show', $hasil->id)
            ->with('success', "{$jumlah} unit {$p->nama_barang} berhasil dipindahkan ke {$tujuan->nama_ruangan}. Cetak ulang label bila nama ruangan tertera di label.");
    }

    /** Kode berikutnya berdasarkan baris terakhir (id), dijamin belum dipakai. */
    private function kodeBaru(): string
    {
        $last = PengadaanBarang::orderByDesc('id')->first();
        $num  = $last ? ((int) substr($last->kode_pengadaan, -3)) + 1 : 1;

        do {
            $kode = 'PGA-' . date('Y') . '-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
            $num++;
        } while (PengadaanBarang::where('kode_pengadaan', $kode)->exists());

        return $kode;
    }
}
