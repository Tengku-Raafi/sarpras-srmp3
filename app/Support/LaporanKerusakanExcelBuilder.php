<?php

namespace App\Support;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

class LaporanKerusakanExcelBuilder
{
    public static function dataTable(Collection $laporans, ?string $statusAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kerusakan');

        $totalMenunggu = $laporans->where('status', 'menunggu')->count();
        $totalDiproses = $laporans->where('status', 'diproses')->count();
        $totalSelesai  = $laporans->where('status', 'selesai')->count();
        $totalDitolak  = $laporans->where('status', 'ditolak')->count();

        $statusLabel = $statusAktif ? 'Status: ' . ucfirst($statusAktif) : 'Semua Status';
        $infoLine    = $statusLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$laporans->count()}  |  Menunggu: {$totalMenunggu}  |  " .
            "Diproses: {$totalDiproses}  |  Selesai: {$totalSelesai}  |  Ditolak: {$totalDitolak}";

        $headers = ['No', 'Kode Laporan', 'Nama Barang', 'Pelapor', 'Deskripsi Kerusakan',
                    'Jml Rusak', 'Status', 'Tgl Lapor', 'Dikonfirmasi Oleh', 'Tgl Konfirmasi', 'Tgl Selesai'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN KERUSAKAN BARANG SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'];

        foreach ($laporans as $i => $l) {
            $row = $headerRow + 1 + $i;

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $l->kode_laporan);
            $sheet->setCellValue("C$row", $l->barang->nama_barang ?? '-');
            $sheet->setCellValue("D$row", $l->pelapor->name ?? '-');
            $sheet->setCellValue("E$row", $l->deskripsi_kerusakan);
            $sheet->setCellValue("F$row", $l->jumlah_rusak);
            $sheet->setCellValue("H$row", $l->tanggal_lapor?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("I$row", $l->konfirmator->name ?? '-');
            $sheet->setCellValue("J$row", $l->dikonfirmasi_at?->format('d/m/Y H:i') ?? '-');
            $sheet->setCellValue("K$row", $l->tanggal_selesai?->format('d/m/Y') ?? '-');

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "G$row", ucfirst($l->status ?? '-'), $l->status ?? '');

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("K$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E$row")->getAlignment()->setWrapText(true);
        }

        $widths = [5, 16, 24, 18, 36, 10, 12, 13, 18, 18, 13];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $laporans->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:K{$lastRow}");

        ExcelReportStyle::pageSetup($sheet, $headerRow);

        return $spreadsheet;
    }
}