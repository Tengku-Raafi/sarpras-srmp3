<?php

namespace App\Support;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

class RuanganExcelBuilder
{
    /** Laporan data ruangan — dipakai oleh RuanganController::exportExcel(). */
    public static function dataTable(Collection $ruangans, ?string $jenisAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Ruangan');

        $totalSekolah   = $ruangans->where('jenis', 'sekolah')->count();
        $totalAsrama    = $ruangans->where('jenis', 'asrama')->count();
        $totalAreaLuar  = $ruangans->where('jenis', 'area_luar')->count();
        $totalKapasitas = $ruangans->sum('kapasitas');

        $jenisLabel = match ($jenisAktif) {
            'sekolah' => 'Jenis: Sekolah',
            'asrama'  => 'Jenis: Asrama',
            'area_luar' => 'Jenis: Area Luar',
            default   => 'Semua Jenis Ruangan',
        };
        $infoLine    = $jenisLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$ruangans->count()} ruangan  |  Sekolah: {$totalSekolah}  |  Asrama: {$totalAsrama}  |  Area Luar: {$totalAreaLuar}  |  " .
            'Total Kapasitas: ' . number_format($totalKapasitas) . ' orang';

        $headers = ['No', 'Kode Ruangan', 'Nama Ruangan', 'Jenis', 'Kapasitas', 'Jumlah Distribusi', 'Keterangan'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN DATA RUANGAN — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];

        foreach ($ruangans as $i => $r) {
            $row = $headerRow + 1 + $i;

            $jenisLabelCell = \App\Models\Ruangan::JENIS[$r->jenis] ?? ucfirst($r->jenis);

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $r->kode_ruangan);
            $sheet->setCellValue("C$row", $r->nama_ruangan);
            $sheet->setCellValue("F$row", $r->pengadaan_count ?? 0);
            $sheet->setCellValue("G$row", $r->keterangan ?: '-');

            if ($r->kapasitas) {
                $sheet->setCellValue("E$row", $r->kapasitas);
                $sheet->getStyle("E$row")->getNumberFormat()->setFormatCode('#,##0" orang"');
            } else {
                $sheet->setCellValue("E$row", '-');
            }

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "D$row", $jenisLabelCell, $r->jenis);

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("E$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("F$row")->getNumberFormat()->setFormatCode('#,##0" distribusi"');
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        $widths = [5, 16, 32, 14, 14, 18, 30];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $ruangans->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:G{$lastRow}");

        return $spreadsheet;
    }
}