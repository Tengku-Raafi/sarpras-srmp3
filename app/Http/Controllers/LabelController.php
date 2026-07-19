<?php

namespace App\Http\Controllers;

use App\Models\BarangLabel;

class LabelController extends Controller
{
    public function show($id)
    {
        $label = BarangLabel::with(['barang.kategori', 'ruangan', 'pengadaan'])
            ->findOrFail($id);

        return view('label.label', compact('label'));
    }
}