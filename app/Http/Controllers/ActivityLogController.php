<?php

namespace App\Http\Controllers;

use App\Support\Pagination;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        if ($request->filled('search')) {
            $query->where('deskripsi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $modulOptions = ActivityLog::select('modul')->distinct()->orderBy('modul')->pluck('modul');

        return view('activity-log.index', [
            'logs'         => $query->latest('created_at')->paginate(Pagination::perPage(20))->withQueryString(),
            'modulOptions' => $modulOptions,
        ]);
    }
}