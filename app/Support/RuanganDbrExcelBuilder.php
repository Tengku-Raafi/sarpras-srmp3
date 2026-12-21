<?php

namespace App\Support;

use App\Models\Ruangan;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Drawing as SharedDrawing;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Membangun file Excel "Daftar Barang Ruangan (DBR)" per ruangan,
 * meniru format resmi (kop surat + logo kiri-kanan + tabel + tanda tangan)
 * yang dipakai SRMP 3 Pekanbaru.
 */
class RuanganDbrExcelBuilder
{
    private const FONT = 'Calibri';

    public static function build(Ruangan $ruangan, Collection $distribusi): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName(self::FONT)->setSize(11);

        self::isiSheet($spreadsheet->getActiveSheet(), $ruangan, $distribusi);

        return $spreadsheet;
    }

    /**
     * Menambahkan satu sheet DBR (untuk satu ruangan) ke dalam workbook yang sudah ada.
     * Dipakai untuk fitur "Export DBR Semua Ruangan" (1 file, tiap ruangan jadi 1 sheet).
     */
    public static function addSheet(Spreadsheet $spreadsheet, Ruangan $ruangan, Collection $distribusi): Worksheet
    {
        $sheet = $spreadsheet->createSheet();
        self::isiSheet($sheet, $ruangan, $distribusi);

        return $sheet;
    }

    private static function isiSheet(Worksheet $sheet, Ruangan $ruangan, Collection $distribusi): void
    {
        $sheet->setTitle(self::uniqueSheetTitle(
            $sheet->getParent(),
            // Nama sheet Excel maksimal 31 huruf, jadi awalan "Asrama" dibuang
            $ruangan->bangunan
                ? preg_replace('/^Asrama\s+/i', '', $ruangan->bangunan) . ' - ' . $ruangan->nama_ruangan
                : $ruangan->nama_ruangan
        ));

        self::columnWidths($sheet);
        self::kopSurat($sheet);
        $headerRow  = self::identitas($sheet, $ruangan);

        // Area Luar memakai dokumen DBL (Daftar Barang Luar Ruangan), bukan DBR.
        $areaLuar = $ruangan->jenis === 'area_luar';
        if ($areaLuar) {
            $sheet->setCellValue('A7', 'DAFTAR BARANG LUAR RUANGAN (DBL)');
            $sheet->setCellValue('F9', 'Area/Lokasi');
            $sheet->setCellValue('F10', 'Kode Lokasi');
        }

        $dataEndRow = self::tabelBarang($sheet, $headerRow, $distribusi, $areaLuar);
        self::tandaTangan($sheet, $dataEndRow, $ruangan);
        self::pageSetup($sheet);
    }

    /** Kop surat: logo kiri-kanan + judul instansi + judul dokumen. */
    private static function kopSurat(Worksheet $sheet): void
    {
        $sheet->mergeCells('C1:G1');

        $sheet->mergeCells('C2:G2');
        $sheet->setCellValue('C2', 'PUSAT PENDIDIKAN PELATIHAN DAN PENGEMBANGAN PROFESI');
        $sheet->getStyle('C2')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
        ]);

        $sheet->mergeCells('C3:G3');
        $sheet->setCellValue('C3', 'KESEJAHTERAAN SOSIAL');
        $sheet->getStyle('C3')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
        ]);

        $sheet->mergeCells('C4:G4');
        $sheet->setCellValue('C4', 'SEKOLAH RAKYAT MENENGAH PERTAMA 3');
        $sheet->getStyle('C4')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 12],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->mergeCells('C5:G5');
        $sheet->setCellValue('C5', 'PEKANBARU');
        $sheet->getStyle('C5')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->mergeCells('A1:B5');
        $sheet->mergeCells('H1:I5');

        $sheet->getRowDimension(1)->setRowHeight(21);
        $sheet->getRowDimension(2)->setRowHeight(21);
        $sheet->getRowDimension(3)->setRowHeight(21);
        $sheet->getRowDimension(4)->setRowHeight(15.5);
        $sheet->getRowDimension(6)->setRowHeight(23.25);

        self::logo($sheet, public_path('img/logo-kiri.png'), 'A1', 'B5');
        self::logo($sheet, public_path('img/logo-kanan.png'), 'H1', 'I5');

        $sheet->mergeCells('A7:I7');
        $sheet->setCellValue('A7', 'DAFTAR BARANG RUANGAN (DBR)');
        $sheet->getStyle('A7')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(7)->setRowHeight(18.5);
    }

    /**
     * Menempatkan logo di dalam area merge ($topLeft:$bottomRight), diskalakan
     * secara proporsional supaya pas dengan lebar & tinggi kolom/baris yang di-merge
     * (bukan ukuran tetap), lalu diposisikan center biar rapi di kotak manapun ukurannya.
     */
    private static function logo(Worksheet $sheet, string $path, string $topLeft, string $bottomRight): void
    {
        if (! is_file($path)) {
            return;
        }

        [$boxWidth, $boxHeight] = self::mergedBoxPixels($sheet, $topLeft, $bottomRight);

        $imageSize = @getimagesize($path);
        [$imgWidth, $imgHeight] = $imageSize ? [$imageSize[0], $imageSize[1]] : [$boxWidth, $boxHeight];

        // Skala "contain": logo selalu utuh & proporsional di dalam kotak, dengan sedikit padding.
        $padding = 0.85;
        $scale   = min($boxWidth / max($imgWidth, 1), $boxHeight / max($imgHeight, 1)) * $padding;

        $drawWidth  = (int) round($imgWidth * $scale);
        $drawHeight = (int) round($imgHeight * $scale);

        $drawing = new Drawing();
        $drawing->setPath($path);
        $drawing->setResizeProportional(false);
        $drawing->setWidth($drawWidth);
        $drawing->setHeight($drawHeight);
        $drawing->setCoordinates($topLeft);
        $drawing->setOffsetX((int) max(0, round(($boxWidth - $drawWidth) / 2)));
        $drawing->setOffsetY((int) max(0, round(($boxHeight - $drawHeight) / 2)));
        $drawing->setWorksheet($sheet);
    }

    /** Menghitung lebar & tinggi (px) dari kotak sel yang di-merge, dari $topLeft s.d. $bottomRight. */
    private static function mergedBoxPixels(Worksheet $sheet, string $topLeft, string $bottomRight): array
    {
        [$colStart, $rowStart] = Coordinate::indexesFromString($topLeft);
        [$colEnd, $rowEnd]     = Coordinate::indexesFromString($bottomRight);

        $font = $sheet->getParent()->getDefaultStyle()->getFont();

        $widthPx = 0;
        for ($c = $colStart; $c <= $colEnd; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            $width     = $sheet->getColumnDimension($colLetter)->getWidth();
            $width     = $width > 0 ? $width : $sheet->getDefaultColumnDimension()->getWidth();
            $widthPx  += SharedDrawing::cellDimensionToPixels((float) $width, $font);
        }

        $heightPx = 0;
        for ($r = $rowStart; $r <= $rowEnd; $r++) {
            $height   = $sheet->getRowDimension($r)->getRowHeight();
            $height   = $height > 0 ? $height : $sheet->getDefaultRowDimension()->getRowHeight();
            $heightPx += SharedDrawing::pointsToPixels((float) $height);
        }

        return [$widthPx, $heightPx];
    }

    /** Blok identitas sekolah & ruangan. Mengembalikan baris awal header tabel (12). */
    private static function identitas(Worksheet $sheet, Ruangan $ruangan): int
    {
        $sheet->mergeCells('A9:B9');
        $sheet->setCellValue('A9', 'Nama Sekolah Rakyat');
        $sheet->setCellValue('C9', ': Sekolah Rakyat Menengah Pertama 3 Pekanbaru');

        $sheet->mergeCells('F9:G9');
        $sheet->setCellValue('F9', 'Nama Bagunan/Gedung');
        $sheet->mergeCells('H9:I9');
        $sheet->setCellValue('H9', ': ' . ($ruangan->bangunan ?: $ruangan->nama_ruangan));

        $sheet->mergeCells('A10:B10');
        $sheet->setCellValue('A10', 'Kode Sekolah Rakyat');
        $sheet->setCellValue('C10', ': ');

        $sheet->mergeCells('F10:G10');
        $sheet->setCellValue('F10', 'Nama Ruangan/Nomer');
        $sheet->mergeCells('H10:I10');
        $sheet->setCellValue('H10', ': ' . ($ruangan->bangunan ? $ruangan->nama_ruangan : $ruangan->kode_ruangan));

        foreach (['A9', 'F9', 'A10', 'F10'] as $cell) {
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        }

        return 12;
    }

    /** Tabel header (2 baris) + baris data barang. Mengembalikan baris terakhir data (bisa header row saja jika kosong). */
    private static function tabelBarang(Worksheet $sheet, int $headerRow, Collection $distribusi, bool $areaLuar = false): int
    {
        $row2 = $headerRow + 1;

        $sheet->mergeCells("A{$headerRow}:A{$row2}");
        $sheet->setCellValue("A{$headerRow}", 'No');

        $sheet->mergeCells("B{$headerRow}:C{$row2}");
        $sheet->setCellValue("B{$headerRow}", 'Nama Barang');

        $sheet->mergeCells("D{$headerRow}:F{$headerRow}");
        $sheet->setCellValue("D{$headerRow}", 'Identitas Barang');
        $sheet->setCellValue("D{$row2}", 'Merk');
        $sheet->setCellValue("E{$row2}", 'Kode Barang');
        $sheet->setCellValue("F{$row2}", 'Perolehan');

        $sheet->mergeCells("G{$headerRow}:G{$row2}");
        $sheet->setCellValue("G{$headerRow}", 'Jumlah Barang');

        $sheet->mergeCells("H{$headerRow}:H{$row2}");
        $sheet->setCellValue("H{$headerRow}", 'Status BMN');

        $sheet->mergeCells("I{$headerRow}:I{$row2}");
        $sheet->setCellValue("I{$headerRow}", 'Kondisi');

        $sheet->getStyle("A{$headerRow}:I{$row2}")->applyFromArray([
            'font'      => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $row = $row2;
        foreach ($distribusi as $i => $d) {
            $row = $row2 + 1 + $i;

            $sheet->mergeCells("B{$row}:C{$row}");
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $d->nama_barang);
            $sheet->setCellValue("D{$row}", '-'); // Merk: belum ada kolom ini di data barang
            $sheet->setCellValue("E{$row}", $d->barang?->kode_barang ?? '-');
            $sheet->setCellValue("F{$row}", $d->tanggal_pengadaan ? $d->tanggal_pengadaan->format('Y') : '-');
            $sheet->setCellValue("G{$row}", $d->jumlah);
            $sheet->setCellValue("H{$row}", $d->kategori?->nama_kategori ?: '-');
            $sheet->setCellValue("I{$row}", self::labelKondisi($d->barang?->kondisi));

            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G{$row}:I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        if ($distribusi->isEmpty()) {
            $row = $row2 + 1;
            $sheet->mergeCells("A{$row}:I{$row}");
            $sheet->setCellValue("A{$row}", ($areaLuar ? 'Belum ada barang yang didistribusikan ke lokasi ini.' : 'Belum ada barang yang didistribusikan ke ruangan ini.'));
            $sheet->getStyle("A{$row}")->applyFromArray([
                'font'      => ['italic' => true, 'color' => ['rgb' => '6B7280']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        $sheet->getStyle("A{$headerRow}:I{$row}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        return $row;
    }

    private static function labelKondisi(?string $kondisi): string
    {
        return match ($kondisi) {
            'baik'            => 'Baik',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'rusak'           => 'Rusak',
            default           => '-',
        };
    }

    /** Blok tanda tangan (Waka Sarpras & Penanggung Jawab Ruangan, mengetahui Kepala Sekolah). */
    private static function tandaTangan(Worksheet $sheet, int $dataEndRow, Ruangan $ruangan): void
    {
        $dateRow      = $dataEndRow + 3;
        $role1Row     = $dateRow + 1;
        $role2Row     = $dateRow + 2;
        $nameRow      = $role2Row + 4;
        $nipRow       = $nameRow + 1;
        $mengetahuiRow = $nipRow + 1;
        $kepsekRow    = $mengetahuiRow + 1;
        $kepsekNameRow = $kepsekRow + 4;
        $kepsekNipRow  = $kepsekNameRow + 1;

        $center = fn (string $range) => $sheet->getStyle($range)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("G{$dateRow}:H{$dateRow}");
        $sheet->setCellValue("G{$dateRow}", 'Pekanbaru, ' . now()->translatedFormat('d F Y'));
        $center("G{$dateRow}:H{$dateRow}");

        $sheet->mergeCells("G{$role1Row}:H{$role1Row}");
        $sheet->setCellValue("G{$role1Row}", 'Penanggung Jawab Ruangan');
        $center("G{$role1Row}:H{$role1Row}");

        $sheet->mergeCells("B{$role2Row}:C{$role2Row}");
        $sheet->setCellValue("B{$role2Row}", 'Waka Sarana Prasarana');
        $center("B{$role2Row}:C{$role2Row}");

        // Baris nama & NIP sengaja dikosongkan untuk ditandatangani manual,
        // karena sistem belum menyimpan data penanggung jawab per ruangan.
        $sheet->mergeCells("B{$nameRow}:C{$nameRow}");
        $sheet->mergeCells("G{$nameRow}:H{$nameRow}");
        $sheet->getStyle("B{$nameRow}:C{$nameRow}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle("G{$nameRow}:H{$nameRow}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

        $sheet->mergeCells("B{$nipRow}:C{$nipRow}");
        $sheet->setCellValue("B{$nipRow}", 'NIP. ');
        $sheet->mergeCells("G{$nipRow}:H{$nipRow}");
        $sheet->setCellValue("G{$nipRow}", 'NIP. ');
        $center("B{$nipRow}:C{$nipRow}");
        $center("G{$nipRow}:H{$nipRow}");

        $sheet->setCellValue("E{$mengetahuiRow}", 'Mengetahui,');
        $center("E{$mengetahuiRow}");

        $sheet->mergeCells("D{$kepsekRow}:F{$kepsekRow}");
        $sheet->setCellValue("D{$kepsekRow}", 'Kepala Sekolah');
        $center("D{$kepsekRow}:F{$kepsekRow}");

        $sheet->mergeCells("D{$kepsekNameRow}:F{$kepsekNameRow}");
        $sheet->getStyle("D{$kepsekNameRow}:F{$kepsekNameRow}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);

        $sheet->mergeCells("D{$kepsekNipRow}:F{$kepsekNipRow}");
        $sheet->setCellValue("D{$kepsekNipRow}", 'NIP. ');
        $center("D{$kepsekNipRow}:F{$kepsekNipRow}");
    }

    private static function columnWidths(Worksheet $sheet): void
    {
        $widths = ['A' => 4, 'B' => 18, 'C' => 12, 'D' => 12, 'E' => 16, 'F' => 12, 'G' => 12, 'H' => 14, 'I' => 12];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
    }

    private static function pageSetup(Worksheet $sheet): void
    {
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT)
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);

        $sheet->getPageMargins()->setLeft(0.4)->setRight(0.4)->setTop(0.6)->setBottom(0.6);
    }

    private static function safeSheetTitle(string $nama): string
    {
        $title = preg_replace('/[\[\]\*\/\\\\\?\:]/', '-', $nama);
        return mb_substr($title ?: 'Ruangan', 0, 31);
    }

    /** Judul sheet unik (PhpSpreadsheet melarang 2 sheet dengan nama sama dalam 1 workbook). */
    private static function uniqueSheetTitle(Spreadsheet $spreadsheet, string $nama): string
    {
        $base  = self::safeSheetTitle($nama);
        $title = $base;
        $i     = 2;

        while ($spreadsheet->sheetNameExists($title)) {
            $suffix = " ({$i})";
            $title  = mb_substr($base, 0, 31 - mb_strlen($suffix)) . $suffix;
            $i++;
        }

        return $title;
    }
}