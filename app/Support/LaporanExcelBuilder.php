<?php

namespace App\Support;

use App\Models\Kategori;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

/**
 * Logic pembuatan file Excel untuk Laporan Sarpras (rekap barang, dipakai
 * petugas_sarpras & wakil_kepala). Dipisah dari LaporanController biar
 * controllernya tetap tipis.
 */
class LaporanExcelBuilder
{
    public static function dataTable(Collection $barangs, ?Kategori $kategoriAktif): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        ExcelReportStyle::baseFont($spreadsheet);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Sarpras');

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
            'LAPORAN SARANA DAN PRASARANA — SRMP 3 PEKANBARU',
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
}