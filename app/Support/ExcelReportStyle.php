<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ExcelReportStyle
{
    public const MERAH       = 'C0392B';
    public const MERAH_GELAP = '922B21';
    public const ABU         = 'F9FAFB';
    public const BORDER      = 'EAECF0';
    public const FONT        = 'Times New Roman';

    /** Warna badge status generik — dipetakan per kondisi/status di controller masing-masing. */
    public static function badgeColor(string $key): array
    {
        return match ($key) {
            'baik', 'hijau', 'selesai', 'aktif', 'asrama'                  => ['bg' => 'DCFCE7', 'fg' => '166534'],
            'perlu_perbaikan', 'kuning', 'area_luar', 'proses', 'menunggu', 'diajukan'  => ['bg' => 'FEF3C7', 'fg' => '92400E'],
            'rusak', 'merah', 'ditolak', 'batal', 'dibatalkan'             => ['bg' => 'FEE2E2', 'fg' => '991B1B'],
            'sekolah', 'biru', 'diproses', 'disetujui'                     => ['bg' => 'EBF5FB', 'fg' => '1A5276'],
            default                                                        => ['bg' => 'F3F4F6', 'fg' => '374151'],
        };
    }

    /** Set font default di seluruh sheet — panggil sekali setelah bikin Spreadsheet. */
    public static function baseFont(Spreadsheet $spreadsheet): void
    {
        $spreadsheet->getDefaultStyle()->getFont()->setName(self::FONT)->setSize(10.5);
    }

    public static function reportHeader(Worksheet $sheet, int $totalCols, string $title, string $infoLine, ?string $summaryLine = null): int
    {
        $lastCol = self::colLetter($totalCols);

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', $title);
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['name' => self::FONT, 'bold' => true, 'size' => 13, 'color' => ['rgb' => self::MERAH]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF5F5']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->setCellValue('A2', $infoLine);
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['name' => self::FONT, 'size' => 10, 'color' => ['rgb' => '6B7280']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $spacerRow = 3;
        if ($summaryLine !== null) {
            $sheet->mergeCells("A3:{$lastCol}3");
            $sheet->setCellValue('A3', $summaryLine);
            $sheet->getStyle('A3')->applyFromArray([
                'font'      => ['name' => self::FONT, 'size' => 10, 'bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
            ]);
            $spacerRow = 4;
        }

        $sheet->getRowDimension($spacerRow)->setRowHeight(6);
        return $spacerRow + 1;
    }

    /** Styling baris header tabel (row tempat nama-nama kolom). */
    public static function tableHeader(Worksheet $sheet, int $row, array $headers): void
    {
        $lastCol = self::colLetter(count($headers));
        foreach ($headers as $i => $h) {
            $sheet->setCellValue(self::colLetter($i + 1) . $row, $h);
        }
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font'      => ['name' => self::FONT, 'bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::MERAH]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::MERAH_GELAP]]],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(22);
    }

    /** Styling satu baris data (background zebra + border + font). */
    public static function dataRow(Worksheet $sheet, int $row, int $totalCols, bool $isEven): void
    {
        $lastCol = self::colLetter($totalCols);
        $bg = $isEven ? self::ABU : 'FFFFFF';
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font'      => ['name' => self::FONT, 'size' => 10.5],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(18);
    }

    /** Styling sel badge status (bg + font warna sesuai kondisi/status). */
    public static function badgeCell(Worksheet $sheet, string $cell, string $label, string $statusKey): void
    {
        $c = self::badgeColor($statusKey);
        $sheet->setCellValue($cell, $label);
        $sheet->getStyle($cell)->applyFromArray([
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $c['bg']]],
            'font'      => ['name' => self::FONT, 'bold' => true, 'color' => ['rgb' => $c['fg']]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
    }

    /** Baris footer kecil di bawah tabel (opsional dipakai). */
    public static function footer(Worksheet $sheet, int $row, int $totalCols, string $text): void
    {
        $lastCol = self::colLetter($totalCols);
        $sheet->mergeCells("A{$row}:{$lastCol}{$row}");
        $sheet->setCellValue("A{$row}", $text);
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font'      => ['name' => self::FONT, 'size' => 9, 'italic' => true, 'color' => ['rgb' => '9CA3AF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
    }

    /** Pengaturan cetak semua laporan tabel: A4 tegak, pas selebar 1 halaman. */
    public static function pageSetup(Worksheet $sheet, int $headerRow): void
    {
        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setHorizontalCentered(true)
            ->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);

        // Margin dalam inci (0.4 inci = sekitar 1 cm)
        $sheet->getPageMargins()->setTop(0.4)->setBottom(0.4)->setLeft(0.3)->setRight(0.3);
    }

    private static function colLetter(int $n): string
    {
        return Coordinate::stringFromColumnIndex($n);
    }
}