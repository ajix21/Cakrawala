<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $perBulan   = DB::select("SELECT DATE_FORMAT(tanggal,'%Y-%m') AS bulan, COUNT(*) AS count, SUM(massa) AS massa FROM aksi GROUP BY bulan ORDER BY bulan");
        $perKat     = DB::select("SELECT COALESCE(NULLIF(kategori,''),'Lainnya') AS kategori, COUNT(*) AS count, SUM(massa) AS massa FROM aksi GROUP BY kategori ORDER BY count DESC");
        $perWilayah = DB::select("SELECT w.nama AS wilayah, COUNT(*) AS count, SUM(a.massa) AS massa FROM aksi a JOIN wilayah w ON w.id=a.wilayah_id GROUP BY w.id, w.nama ORDER BY count DESC LIMIT 10");
        $kl         = DB::selectOne("SELECT SUM(CASE WHEN akun_sosmed IS NOT NULL OR link_postingan IS NOT NULL THEN 1 ELSE 0 END) AS lengkap, SUM(CASE WHEN akun_sosmed IS NULL AND link_postingan IS NULL THEN 1 ELSE 0 END) AS belum, COUNT(*) AS total, COALESCE(SUM(massa),0) AS massa FROM aksi");
        $belumPW    = DB::select("SELECT w.nama AS wilayah, COUNT(*) AS belum FROM aksi a JOIN wilayah w ON w.id=a.wilayah_id WHERE a.akun_sosmed IS NULL AND a.link_postingan IS NULL GROUP BY w.id, w.nama ORDER BY belum DESC LIMIT 8");

        return response()->json([
            'status'            => 'ok',
            'per_bulan'         => $perBulan,
            'per_kategori'      => $perKat,
            'per_wilayah'       => $perWilayah,
            'kelengkapan'       => $kl,
            'belum_per_wilayah' => $belumPW,
        ]);
    }
}
