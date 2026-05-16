<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $days     = min(90, max(1, (int)$request->query('days', 7)));
        $warnAt   = max(1, (int)$request->query('warn', 3));
        $kritisAt = max($warnAt + 1, (int)$request->query('kritis', 5));

        $rows = DB::select("
            SELECT w.id AS wilayah_id, w.nama AS wilayah, w.lat, w.lng,
                   COUNT(a.id) AS count,
                   MAX(a.tanggal) AS tanggal_terbaru,
                   SUM(a.massa) AS massa_total,
                   GROUP_CONCAT(DISTINCT a.kategori ORDER BY a.tanggal DESC SEPARATOR ', ') AS kategori_list,
                   (SELECT a2.nama_aksi FROM aksi a2
                    WHERE a2.wilayah_id=w.id
                      AND a2.tanggal>=DATE_SUB(CURDATE(),INTERVAL ? DAY)
                    ORDER BY a2.tanggal DESC,a2.id DESC LIMIT 1) AS aksi_terbaru
            FROM aksi a
            JOIN wilayah w ON w.id=a.wilayah_id
            WHERE a.tanggal >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
            GROUP BY w.id, w.nama, w.lat, w.lng
            HAVING count >= ?
            ORDER BY count DESC
        ", [$days, $days, $warnAt]);

        $alerts = collect($rows)->map(function ($r) use ($kritisAt) {
            return array_merge((array)$r, [
                'count'       => (int)$r->count,
                'massa_total' => (int)$r->massa_total,
                'level'       => $r->count >= $kritisAt ? 'KRITIS' : 'WARNING',
            ]);
        });

        return response()->json([
            'status'       => 'ok',
            'alerts'       => $alerts,
            'kritis_count' => $alerts->where('level', 'KRITIS')->count(),
            'warn_count'   => $alerts->where('level', 'WARNING')->count(),
            'total_count'  => $alerts->count(),
            'config'       => ['days' => $days, 'warn' => $warnAt, 'kritis' => $kritisAt],
        ]);
    }
}
