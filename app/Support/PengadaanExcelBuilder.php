<?php

namespace App\Support;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

/**
 * Logic pembuatan file Excel untuk modul Pengadaan. Dipisah dari
 * PengadaanController biar controllernya tetap tipis.
 */
class PengadaanExcelBuilder
{
    public static function dataTable(Collection $pengadaans): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengadaan Barang');

        $totalDiajukan   = $pengadaans->where('status', 'diajukan')->count();
        $totalDiproses   = $pengadaans->where('status', 'diproses')->count();
        $totalSelesai    = $pengadaans->where('status', 'selesai')->count();
        $totalDibatalkan = $pengadaans->where('status', 'dibatalkan')->count();

        $infoLine    = 'Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$pengadaans->count()} pengadaan  |  Diajukan: {$totalDiajukan}  |  " .
            "Diproses: {$totalDiproses}  |  Selesai: {$totalSelesai}  |  Dibatalkan: {$totalDibatalkan}";

        $headers = ['No', 'Kode', 'Nama Barang', 'Kategori/Mitra', 'Ruangan Tujuan', 'Jumlah', 'Tgl Pengadaan', 'Status'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN PENGADAAN BARANG — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        foreach ($pengadaans as $i => $p) {
            $row = $headerRow + 1 + $i;

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $p->kode_pengadaan);
            $sheet->setCellValue("C$row", $p->nama_barang);
            $sheet->setCellValue("D$row", $p->kategori->nama_kategori ?? '-');
            $sheet->setCellValue("E$row", $p->ruangan->nama_ruangan ?? '-');
            $sheet->setCellValue("F$row", $p->jumlah);
            $sheet->setCellValue("G$row", $p->tanggal_pengadaan?->format('d/m/Y') ?? '-');

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "H$row", ucfirst($p->status), $p->status);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0" unit"');
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $widths = [5, 16, 28, 16, 20, 12, 14, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $pengadaans->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:H{$lastRow}");

        return $spreadsheet;
    }
}