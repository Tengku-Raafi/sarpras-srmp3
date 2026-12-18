<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

/**
 * Cegah "formula injection": isian pengguna yang diawali "=" ditulis sebagai teks,
 * bukan rumus yang jalan saat file Excel dibuka admin.
 * Kalau kelak butuh rumus asli, pakai setCellValueExplicit(..., DataType::TYPE_FORMULA).
 */
class SafeValueBinder extends DefaultValueBinder
{
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value) && str_starts_with($value, '=')) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
