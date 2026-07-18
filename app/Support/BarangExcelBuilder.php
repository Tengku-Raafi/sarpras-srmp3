<?php

namespace App\Support;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * Semua logic pembuatan file Excel untuk modul Barang (laporan data barang
 * & cetak label per unit). Dipisah dari BarangController biar controllernya
 * tetap tipis — controller cuma query data & panggil method di sini.
 */
class BarangExcelBuilder
{
    /** Laporan data barang — dipakai oleh BarangController::exportExcel(). */
    public static function dataTable(Collection $barangs, ?Kategori $kategoriAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

        $totalUnit  = $barangs->sum('jumlah');
        $totalBaik  = $barangs->where('kondisi', 'baik')->count();
        $totalPerlu = $barangs->where('kondisi', 'perlu_perbaikan')->count();
        $totalRusak = $barangs->where('kondisi', 'rusak')->count();

        $mitraLabel  = $kategoriAktif ? 'Mitra: ' . $kategoriAktif->nama_kategori : 'Semua Mitra Penyalur';
        $infoLine    = $mitraLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$barangs->count()} item  |  Total Unit: " . number_format($totalUnit) .
            "  |  Baik: {$totalBaik}  |  Perlu Perbaikan: {$totalPerlu}  |  Rusak: {$totalRusak}";

        $headers = ['No', 'Kode Barang', 'Nama Barang', 'Mitra/Kategori', 'Kondisi', 'Jumlah', 'Harga Satuan', 'Tanggal Masuk'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN DATA BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        foreach ($barangs as $i => $b) {
            $row = $headerRow + 1 + $i;

            $kondisiLabel = match ($b->kondisi) {
                'baik'            => 'Baik',
                'perlu_perbaikan' => 'Perlu Perbaikan',
                'rusak'           => 'Rusak',
                default           => '-',
            };

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $b->kode_barang);
            $sheet->setCellValue("C$row", $b->nama_barang);
            $sheet->setCellValue("D$row", $b->kategori->nama_kategori ?? '-');
            $sheet->setCellValue("F$row", $b->jumlah);
            $sheet->setCellValue("H$row", $b->tanggal_masuk?->format('d/m/Y') ?? '-');

            if ($b->harga_satuan) {
                $sheet->setCellValue("G$row", $b->harga_satuan);
                $sheet->getStyle("G$row")->getNumberFormat()->setFormatCode('"Rp "#,##0');
            } else {
                $sheet->setCellValue("G$row", '-');
            }

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "E$row", $kondisiLabel, $b->kondisi);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0" unit"');
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("H$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $widths = [5, 16, 32, 18, 18, 14, 18, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $barangs->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:H{$lastRow}");

        return $spreadsheet;
    }

    /** Cetak label per unit — dipakai oleh BarangController::printLabel().
     *  Label disusun per 50 baris per pasang kolom: 1-50 di A/B, 51-100
     *  pindah ke C/D, 101-150 ke E/F, dst — supaya tidak jadi satu kolom
     *  yang sangat panjang ke bawah dan lebih enak dicetak. */
    public static function labelSheet(Barang $barang): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Label Barang');

        $perGroup = 50;

        foreach ($barang->labels as $i => $label) {
            $group      = intdiv($i, $perGroup);
            $row        = ($i % $perGroup) + 1;
            $textCol    = Coordinate::stringFromColumnIndex($group * 2 + 1); // 1,3,5,... -> A,C,E,...
            $numCol     = Coordinate::stringFromColumnIndex($group * 2 + 2); // 2,4,6,... -> B,D,F,...

            $sheet->setCellValue("{$textCol}{$row}", $label->kode_label);
            $sheet->setCellValue("{$numCol}{$row}", $label->urutan);

            $sheet->getStyle("{$textCol}{$row}")->applyFromArray([
                'font'      => ['name' => 'Times New Roman', 'size' => 11, 'bold' => true, 'italic' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'wrapText'   => true,
                ],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);

            $sheet->getStyle("{$numCol}{$row}")->applyFromArray([
                'font'      => ['name' => 'Times New Roman', 'size' => 11],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);

            $sheet->getRowDimension($row)->setRowHeight(70);
        }

        $totalGroups = max(1, (int) ceil($barang->labels->count() / $perGroup));
        for ($g = 0; $g < $totalGroups; $g++) {
            $textCol = Coordinate::stringFromColumnIndex($g * 2 + 1);
            $numCol  = Coordinate::stringFromColumnIndex($g * 2 + 2);
            $sheet->getColumnDimension($textCol)->setWidth(45.63);
            $sheet->getColumnDimension($numCol)->setWidth(6.63);
        }

        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_LEGAL);

        return $spreadsheet;
    }
}