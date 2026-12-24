<?php

namespace App\Support;

use App\Models\SchoolSetting;
use App\Models\User;
use ZipArchive;

/**
 * Surat peminjaman & laporan kerusakan dalam format Word (.docx).
 * Kop surat diambil dari resources/kop-surat.docx (edit file itu di Word
 * untuk mengubah kop semua surat). Tampil di halaman pertama saja.
 * Nama & NIP kepala sekolah diambil dari Pengaturan Sekolah.
 * Satuan: twip untuk tata letak, setengah-poin untuk ukuran huruf.
 */
class SuratWord
{
    private const LEBAR = 9072; // A4 dikurangi margin kiri-kanan 25 mm

    public static function peminjaman($p, SchoolSetting $s, ?User $petugas): string
    {
        $barang = [['No', 'Nama Barang', 'Jumlah', 'Kondisi Awal', 'Keterangan']];
        foreach ($p->items as $i => $item) {
            $barang[] = [
                $i + 1,
                $item->barang->nama_barang ?? '-',
                $item->jumlah . ' Unit',
                ucfirst(str_replace('_', ' ', $item->barang->kondisi ?? '-')),
                ($item->barang->keterangan ?? null) ?: '-',
            ];
        }

        $isi = self::pembuka('Surat Peminjaman Barang', $p->peminjam, $p->nama_kegiatan)
            . self::p("Melalui surat ini, kami melaporkan peminjaman barang inventaris {$s->nama_sekolah} untuk mendukung kegiatan tersebut. Berikut adalah rincian barang yang dipinjam:")
            . self::tabelData($barang, [544, 3084, 1089, 1814, 2541], [1, 4])
            . self::p('Tanggal Peminjaman: ' . ($p->tanggal_pinjam?->isoFormat('D MMMM Y') ?? '-')
                . "\nTanggal Pengembalian (Estimasi): " . ($p->tanggal_kembali?->isoFormat('D MMMM Y') ?? '-'), 'left')
            . self::p('Barang-barang tersebut akan digunakan dengan penuh tanggung jawab dan akan dikembalikan tepat waktu dalam kondisi yang sama. Biaya pemeliharaan yang timbul akibat penyalahgunaan akan menjadi tanggung jawab peminjam.')
            . self::penutup()
            . self::ttd($p->peminjam, $petugas, $s, count($p->items) <= 2);

        return self::simpan($isi, $s);
    }

    public static function kerusakan($l, SchoolSetting $s, ?User $petugas): string
    {
        $data = [
            ['No', 'Nama Barang', 'Deskripsi Kerusakan', 'Jumlah Rusak', 'Status'],
            [1, $l->barang->nama_barang ?? '-', $l->deskripsi_kerusakan, $l->jumlah_rusak . ' Unit', ucfirst($l->status ?? '-')],
        ];
        $pendek = mb_strlen($l->deskripsi_kerusakan . $l->catatan_petugas) <= 200;

        $isi = self::pembuka('Laporan Kerusakan Barang', $l->pelapor, 'Melaporkan kerusakan barang inventaris sekolah')
            . self::p("Melalui surat ini, kami melaporkan adanya kerusakan pada barang inventaris {$s->nama_sekolah} agar dapat segera ditindaklanjuti. Berikut adalah rincian kerusakan barang tersebut:")
            . self::tabelData($data, [544, 2177, 3629, 1270, 1452], [1, 2])
            . self::p('Tanggal Laporan: ' . ($l->tanggal_lapor?->isoFormat('D MMMM Y') ?? '-')
                . "\nTanggal Selesai (Estimasi/Aktual): " . ($l->tanggal_selesai?->isoFormat('D MMMM Y') ?? '-'), 'left')
            . ($l->catatan_petugas ? self::p('Catatan Petugas: ' . $l->catatan_petugas) : '')
            . self::p('Laporan ini dibuat berdasarkan kondisi barang yang sebenarnya. Kami berharap agar kerusakan tersebut dapat segera ditindaklanjuti demi menunjang kelancaran kegiatan di lingkungan sekolah.')
            . self::penutup()
            . self::ttd($l->pelapor, $petugas, $s, $pendek);

        return self::simpan($isi, $s);
    }

    private static function pembuka(string $judul, $orang, $maksud): string
    {
        $baris = '';
        foreach (['Nama' => $orang->name ?? '-', 'NIP/NIS' => $orang->nip ?? '-', 'Jabatan' => $orang->role_label ?? '-', 'Maksud' => $maksud] as $label => $nilai) {
            $baris .= '<w:tr>'
                . self::sel(1600, self::p($label, 'left', 22, false, 0))
                . self::sel(280, self::p(':', 'center', 22, false, 0))
                . self::sel(7192, self::p($nilai, 'left', 22, $label === 'Nama', 0))
                . '</w:tr>';
        }

        return self::p('', 'center', 12, false, 0)
            . self::p(mb_strtoupper($judul), 'center', 26, true, 0)
            . self::p('Nomor:      /      /      /      /', 'center', 22, false, 260)
            . self::p("Hormat kami,\nYang bertanda tangan di bawah ini:", 'left')
            . self::tabel($baris, [1600, 280, 7192])
            . self::p('', 'left', 12, false, 80);
    }

    private static function tabelData(array $rows, array $lebar, array $rataKiri): string
    {
        $xml = '';
        foreach ($rows as $r => $row) {
            $xml .= '<w:tr>' . ($r === 0 ? '<w:trPr><w:tblHeader/></w:trPr>' : '');
            foreach (array_values($row) as $c => $nilai) {
                $rata = $r > 0 && in_array($c, $rataKiri) ? 'left' : 'center';
                $xml .= self::sel($lebar[$c], self::p($nilai, $rata, 21, $r === 0, 0), $r === 0 ? 'F0F0F0' : null);
            }
            $xml .= '</w:tr>';
        }

        return self::tabel($xml, $lebar) . self::p('', 'left', 12, false, 80);
    }

    /** Kalimat penutup ikut pindah bersama tanda tangan bila halaman tidak cukup. */
    private static function penutup(): string
    {
        return str_replace('<w:pPr>', '<w:pPr><w:keepNext/>', self::p('Demikian laporan ini dibuat untuk dipergunakan sebagaimana mestinya.'));
    }

    /**
     * Tanda tangan: peminjam/pelapor (kiri), penanggung jawab inventaris (kanan),
     * dan kepala sekolah (tengah bawah, diisi lewat Pengaturan Sekolah).
     * Surat pendek: ditempel di dasar halaman.
     */
    private static function ttd($orang, ?User $petugas, SchoolSetting $s, bool $diBawah): string
    {
        $kosong = '..............................';
        // keepNext: seluruh blok tanda tangan tidak terpisah halaman
        $teks = fn ($isi, $ukuran = 22, $tebal = false, $jarak = 0, $garis = false) =>
            str_replace('<w:pPr>', '<w:pPr><w:keepNext/>', self::p($isi, 'center', $ukuran, $tebal, $jarak, $garis));
        $blok = fn ($atas, $nama, $nip, $ket = '') =>
            $teks($atas, 22, false, 760)
            . $teks($nama, 22, true, 0, true)
            . $teks($nip, 20)
            . ($ket ? $teks($ket, 19) : '');

        $baris = '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
            . self::sel(4536, $blok('Hormat kami,', ($orang->name ?? null) ?: $kosong, 'NIP/NIS. ' . (($orang->nip ?? null) ?: $kosong)), null, 'top')
            . self::sel(4536, $blok('Pekanbaru, ' . now()->isoFormat('D MMMM Y'), ($petugas->name ?? null) ?: $kosong,
                'NIP. ' . (($petugas->nip ?? null) ?: $kosong), 'Penanggung Jawab Inventaris'), null, 'top')
            . '</w:tr>'
            . '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . self::LEBAR . '" w:type="dxa"/><w:gridSpan w:val="2"/></w:tcPr>'
            . $blok("\nMengetahui,\nKepala " . ($s->singkatan ?: $s->nama_sekolah), $s->nama_kepsek ?: $kosong, 'NIP. ' . ($s->nip_kepsek ?: $kosong))
            . '</w:tc></w:tr>';

        $posisi = $diBawah ? '<w:tblpPr w:vertAnchor="margin" w:horzAnchor="margin" w:tblpYSpec="bottom"/>' : '';

        return self::tabel($baris, [4536, 4536], false, $posisi) . self::p('', 'left', 2, false, 0);
    }

    private static function p($teks, string $rata = 'both', int $ukuran = 23, bool $tebal = false, int $jarak = 200, bool $garisBawah = false): string
    {
        $teks = preg_replace('/[^\x{9}\x{A}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string) $teks);
        $isi = implode('<w:br/>', array_map(
            fn ($t) => '<w:t xml:space="preserve">' . htmlspecialchars($t, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</w:t>',
            explode("\n", $teks)
        ));
        $rpr = ($tebal ? '<w:b/>' : '') . "<w:sz w:val=\"{$ukuran}\"/>" . ($garisBawah ? '<w:u w:val="single"/>' : '');

        return "<w:p><w:pPr><w:spacing w:after=\"{$jarak}\"/><w:jc w:val=\"{$rata}\"/></w:pPr><w:r><w:rPr>{$rpr}</w:rPr>{$isi}</w:r></w:p>";
    }

    private static function sel(int $lebar, string $isi, ?string $warna = null, string $atas = 'center'): string
    {
        $shd = $warna ? "<w:shd w:val=\"clear\" w:color=\"auto\" w:fill=\"{$warna}\"/>" : '';

        return "<w:tc><w:tcPr><w:tcW w:w=\"{$lebar}\" w:type=\"dxa\"/>{$shd}<w:vAlign w:val=\"{$atas}\"/></w:tcPr>{$isi}</w:tc>";
    }

    private static function tabel(string $baris, array $lebar, bool $garis = true, string $posisi = ''): string
    {
        $border = '';
        foreach (['top', 'left', 'bottom', 'right', 'insideH', 'insideV'] as $sisi) {
            $border .= "<w:{$sisi} w:val=\"" . ($garis ? 'single' : 'nil') . '" w:sz="6" w:color="000000"/>';
        }
        $grid = implode('', array_map(fn ($w) => "<w:gridCol w:w=\"{$w}\"/>", $lebar));

        return "<w:tbl><w:tblPr>{$posisi}<w:tblW w:w=\"" . self::LEBAR . '" w:type="dxa"/>'
            . "<w:tblBorders>{$border}</w:tblBorders><w:tblLayout w:type=\"fixed\"/>"
            . '<w:tblCellMar><w:top w:w="70" w:type="dxa"/><w:left w:w="110" w:type="dxa"/><w:bottom w:w="70" w:type="dxa"/><w:right w:w="110" w:type="dxa"/></w:tblCellMar>'
            . "</w:tblPr><w:tblGrid>{$grid}</w:tblGrid>{$baris}</w:tbl>";
    }

    /** Ambil header (beserta logo & relasinya) dari file kop surat. */
    private static function kop(): array
    {
        $zip = new ZipArchive();
        if ($zip->open(dirname(__DIR__, 2) . '/resources/kop-surat.docx') !== true) {
            throw new \RuntimeException('File resources/kop-surat.docx tidak bisa dibuka.');
        }

        // Jika ada beberapa header, pakai yang paling berisi
        $nama = null;
        $xml = '';
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $n = $zip->getNameIndex($i);
            if (preg_match('#^word/header\d*\.xml$#', $n) && strlen($isi = $zip->getFromName($n)) > strlen($xml)) {
                [$nama, $xml] = [basename($n), $isi];
            }
        }
        if ($nama === null) {
            $zip->close();
            throw new \RuntimeException('Kop surat harus berada di bagian Header pada kop-surat.docx.');
        }

        $berkas = ['word/header1.xml' => $xml];
        $rels = $zip->getFromName("word/_rels/{$nama}.rels");
        if ($rels !== false) {
            $berkas['word/_rels/header1.xml.rels'] = $rels;
        }
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $n = $zip->getNameIndex($i);
            if (str_starts_with($n, 'word/media/')) {
                $berkas[$n] = $zip->getFromName($n);
            }
        }
        $zip->close();

        return $berkas;
    }

    private static function simpan(string $isi, SchoolSetting $s): string
    {
        $ns = 'xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
            . ' xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"'
            . ' xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"'
            . ' xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"';
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/';
        $rels = fn ($daftar) => $xml . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $daftar . '</Relationships>';
        $r = fn ($id, $tipe, $target) => "<Relationship Id=\"{$id}\" Type=\"{$rel}{$tipe}\" Target=\"{$target}\"/>";
        $tipe = 'application/vnd.openxmlformats-officedocument.wordprocessingml.';

        $catatan = "Dicetak otomatis oleh Sistem Informasi Sarpras {$s->nama_sekolah}  |  " . now()->format('d/m/Y H:i') . ' WIB';

        $berkas = [
            '[Content_Types].xml' => $xml . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Default Extension="png" ContentType="image/png"/><Default Extension="jpeg" ContentType="image/jpeg"/>'
                . '<Default Extension="jpg" ContentType="image/jpeg"/><Default Extension="gif" ContentType="image/gif"/>'
                . "<Override PartName=\"/word/document.xml\" ContentType=\"{$tipe}document.main+xml\"/>"
                . "<Override PartName=\"/word/styles.xml\" ContentType=\"{$tipe}styles+xml\"/>"
                . "<Override PartName=\"/word/header1.xml\" ContentType=\"{$tipe}header+xml\"/>"
                . "<Override PartName=\"/word/footer1.xml\" ContentType=\"{$tipe}footer+xml\"/></Types>",
            '_rels/.rels' => $rels($r('rId1', 'officeDocument', 'word/document.xml')),
            'word/_rels/document.xml.rels' => $rels($r('rIdStyle', 'styles', 'styles.xml') . $r('rIdKop', 'header', 'header1.xml') . $r('rIdKaki', 'footer', 'footer1.xml')),
            'word/styles.xml' => $xml . "<w:styles {$ns}><w:docDefaults><w:rPrDefault><w:rPr>"
                . '<w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/><w:sz w:val="23"/><w:lang w:val="id-ID"/>'
                . '</w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="264" w:lineRule="auto"/></w:pPr></w:pPrDefault></w:docDefaults>'
                . '<w:style w:type="paragraph" w:styleId="Header"><w:name w:val="header"/><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr><w:rPr><w:sz w:val="22"/></w:rPr></w:style>'
                . '<w:style w:type="character" w:styleId="Hyperlink"><w:name w:val="Hyperlink"/><w:rPr><w:color w:val="0563C1"/><w:u w:val="single"/></w:rPr></w:style></w:styles>',
            'word/footer1.xml' => $xml . "<w:ftr {$ns}>" . self::p($catatan, 'center', 17, false, 0) . '</w:ftr>',
            'word/document.xml' => $xml . "<w:document {$ns}><w:body>{$isi}<w:sectPr>"
                . '<w:headerReference w:type="first" r:id="rIdKop"/><w:footerReference w:type="default" r:id="rIdKaki"/><w:footerReference w:type="first" r:id="rIdKaki"/>'
                . '<w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1417" w:bottom="1417" w:left="1417" w:header="454" w:footer="708" w:gutter="0"/><w:titlePg/>'
                . '</w:sectPr></w:body></w:document>',
        ];
        $berkas += self::kop();

        $path = tempnam(sys_get_temp_dir(), 'surat');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);
        foreach ($berkas as $nama => $konten) {
            $zip->addFromString($nama, $konten);
        }
        $zip->close();

        return $path;
    }
}
