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

class BarangExcelBuilder
{
    /** Laporan data barang — dipakai oleh BarangController::exportExcel(). */
    public static function dataTable(Collection $barangs, ?Kategori $kategoriAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

        $totalUnit  = $barangs->sum(fn($b) => $b->total_unit ?? $b->jumlah);
        $totalKeluar = $barangs->sum('unit_keluar');
        $totalStok  = $barangs->sum(fn($b) => ($b->total_unit ?? $b->jumlah) - ($b->unit_keluar ?? 0));
        $totalBaik  = $barangs->where('kondisi', 'baik')->count();
        $totalPerlu = $barangs->where('kondisi', 'perlu_perbaikan')->count();
        $totalRusak = $barangs->where('kondisi', 'rusak')->count();

        $mitraLabel  = $kategoriAktif ? 'Mitra: ' . $kategoriAktif->nama_kategori : 'Semua Mitra Penyalur';
        $infoLine    = $mitraLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$barangs->count()} item  |  Total Unit: " . number_format($totalUnit) .
            "  |  Keluar: " . number_format($totalKeluar) . "  |  Stok: " . number_format($totalStok) .
            "  |  Baik: {$totalBaik}  |  Perlu Perbaikan: {$totalPerlu}  |  Rusak: {$totalRusak}";

        $headers = ['No', 'Kode Barang', 'Nama Barang', 'Mitra/Kategori', 'Kondisi', 'Total Unit', 'Keluar', 'Stok', 'Harga Satuan', 'Tanggal Masuk'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN DATA BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];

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
            $sheet->setCellValue("F$row", $b->total_unit ?? $b->jumlah);
            $sheet->setCellValue("G$row", $b->unit_keluar ?? 0);
            $sheet->setCellValue("H$row", ($b->total_unit ?? $b->jumlah) - ($b->unit_keluar ?? 0));
            $sheet->setCellValue("J$row", $b->tanggal_masuk?->format('d/m/Y') ?? '-');

            if ($b->harga_satuan) {
                $sheet->setCellValue("I$row", $b->harga_satuan);
                $sheet->getStyle("I$row")->getNumberFormat()->setFormatCode('"Rp "#,##0');
            } else {
                $sheet->setCellValue("I$row", '-');
            }

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "E$row", $kondisiLabel, $b->kondisi);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0" unit"');
            $sheet->getStyle("F$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G$row")->getNumberFormat()->setFormatCode('#,##0" unit"');
            $sheet->getStyle("G$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("H$row")->getNumberFormat()->setFormatCode('#,##0" unit"');
            $sheet->getStyle("H$row")->getFont()->setBold(true);
            $sheet->getStyle("H$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("I$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("J$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $widths = [5, 16, 32, 18, 18, 12, 12, 12, 18, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $barangs->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:J{$lastRow}");

        ExcelReportStyle::pageSetup($sheet, $headerRow);

        return $spreadsheet;
    }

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
            $sheet->setCellValue("{$numCol}{$row}", $label->nomor);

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
            ->setPaperSize(PageSetup::PAPERSIZE_A4);

        return $spreadsheet;
    }
}