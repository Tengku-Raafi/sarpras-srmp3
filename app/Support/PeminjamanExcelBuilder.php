<?php

namespace App\Support;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

class PeminjamanExcelBuilder
{
    public static function dataTable(Collection $peminjamans, ?string $statusAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peminjaman');

        $totalMenunggu  = $peminjamans->where('status', 'menunggu')->count();
        $totalDisetujui = $peminjamans->where('status', 'disetujui')->count();
        $totalSelesai   = $peminjamans->where('status', 'selesai')->count();
        $totalDitolak   = $peminjamans->where('status', 'ditolak')->count();

        $statusLabel = $statusAktif ? 'Status: ' . ucfirst($statusAktif) : 'Semua Status';
        $infoLine    = $statusLabel . '     |     Tanggal Export: ' . date('d/m/Y H:i') . ' WIB';
        $summaryLine = "Total: {$peminjamans->count()} peminjaman  |  Menunggu: {$totalMenunggu}  |  " .
            "Disetujui: {$totalDisetujui}  |  Selesai: {$totalSelesai}  |  Ditolak: {$totalDitolak}";

        $headers = ['No', 'Kode Peminjaman', 'Nama Kegiatan', 'Peminjam', 'Tanggal Pinjam', 'Tanggal Kembali', 'Barang Dipinjam', 'Status'];

        $headerRow = ExcelReportStyle::reportHeader(
            $sheet,
            count($headers),
            'LAPORAN DATA PEMINJAMAN BARANG — SRMP 3 PEKANBARU',
            $infoLine,
            $summaryLine
        );
        ExcelReportStyle::tableHeader($sheet, $headerRow, $headers);

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        foreach ($peminjamans as $i => $p) {
            $row = $headerRow + 1 + $i;

            $barangList = $p->items->map(fn($item) =>
                ($item->barang->nama_barang ?? '-') . ' (' . $item->jumlah . ' unit)'
            )->implode('; ');

            $sheet->setCellValue("A$row", $i + 1);
            $sheet->setCellValue("B$row", $p->kode_peminjaman);
            $sheet->setCellValue("C$row", $p->nama_kegiatan);
            $sheet->setCellValue("D$row", $p->peminjam->name ?? '-');
            $sheet->setCellValue("E$row", $p->tanggal_pinjam?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("F$row", $p->tanggal_kembali?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("G$row", $barangList);

            ExcelReportStyle::dataRow($sheet, $row, count($headers), $i % 2 === 1);
            ExcelReportStyle::badgeCell($sheet, "H$row", ucfirst($p->status ?? '-'), $p->status ?? '');

            $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B$row")->getFont()->setBold(true);
            $sheet->getStyle("B$row")->getFont()->setColor(new Color('FF' . ExcelReportStyle::MERAH));
            $sheet->getStyle("C$row")->getFont()->setBold(true);
            $sheet->getStyle("E$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G$row")->getAlignment()->setWrapText(true);
        }

        $widths = [5, 18, 28, 22, 14, 14, 45, 14];
        foreach ($cols as $i => $col) {
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }

        $lastRow = $headerRow + $peminjamans->count();
        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:H{$lastRow}");

        ExcelReportStyle::pageSetup($sheet, $headerRow);

        return $spreadsheet;
    }
}