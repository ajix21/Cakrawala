<?php

namespace App\Http\Controllers;

use App\Models\{Wilayah, Leader};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterController extends Controller
{
    // ── WILAYAH ──────────────────────────────────────────────────

    public function indexWilayah()
    {
        return response()->json(['status' => 'ok', 'data' => Wilayah::orderBy('nama')->get()]);
    }

    public function storeWilayah(Request $request)
    {
        $b = $request->validate([
            'nama'   => 'required|string|max:80|unique:wilayah',
            'lat'    => 'required|numeric',
            'lng'    => 'required|numeric',
            'radius' => 'nullable|integer',
        ]);
        $w = Wilayah::create([
            'nama'   => trim($b['nama']),
            'lat'    => $b['lat'],
            'lng'    => $b['lng'],
            'radius' => $b['radius'] ?? 20,
        ]);
        return response()->json(['status' => 'ok', 'id' => $w->id]);
    }

    public function updateWilayah(Request $request, int $id)
    {
        $w = Wilayah::findOrFail($id);
        $b = $request->validate([
            'nama'   => 'required|string|max:80',
            'lat'    => 'required|numeric',
            'lng'    => 'required|numeric',
            'radius' => 'nullable|integer',
        ]);
        $w->update([
            'nama'   => trim($b['nama']),
            'lat'    => $b['lat'],
            'lng'    => $b['lng'],
            'radius' => $b['radius'] ?? 20,
        ]);
        return response()->json(['status' => 'ok']);
    }

    public function destroyWilayah(int $id)
    {
        try {
            Wilayah::findOrFail($id)->delete();
            return response()->json(['status' => 'ok']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['status' => 'error', 'message' => 'Data masih digunakan, tidak dapat dihapus.'], 409);
        }
    }

    // ── LEADER ────────────────────────────────────────────────────

    public function indexLeader()
    {
        $rows = Leader::withCount('aksi')->withSum('aksi', 'massa')->orderBy('nama')->get();
        $rows->transform(function ($l) {
            $l->total_aksi  = (int)$l->aksi_count;
            $l->total_massa = (int)$l->aksi_sum_massa;
            return $l;
        });
        return response()->json(['status' => 'ok', 'data' => $rows]);
    }

    public function storeLeader(Request $request)
    {
        $b = $request->validate([
            'nama'        => 'required|string|max:100|unique:leader',
            'kontak'      => 'nullable|string|max:100',
            'foto'        => 'nullable|string|max:500',
            'jabatan'     => 'nullable|string|max:150',
            'organisasi'  => 'nullable|string|max:200',
        ]);
        $l = Leader::create([
            'nama'       => trim($b['nama']),
            'kontak'     => trim($b['kontak'] ?? ''),
            'foto'       => $b['foto'] ?? null,
            'jabatan'    => $b['jabatan'] ?? null,
            'organisasi' => $b['organisasi'] ?? null,
        ]);
        return response()->json(['status' => 'ok', 'id' => $l->id]);
    }

    public function updateLeader(Request $request, int $id)
    {
        $l = Leader::findOrFail($id);
        $b = $request->validate([
            'nama'       => 'required|string|max:100',
            'kontak'     => 'nullable|string|max:100',
            'foto'       => 'nullable|string|max:500',
            'jabatan'    => 'nullable|string|max:150',
            'organisasi' => 'nullable|string|max:200',
        ]);
        $l->update([
            'nama'       => trim($b['nama']),
            'kontak'     => trim($b['kontak'] ?? ''),
            'foto'       => $b['foto'] ?? null,
            'jabatan'    => $b['jabatan'] ?? null,
            'organisasi' => $b['organisasi'] ?? null,
        ]);
        return response()->json(['status' => 'ok']);
    }

    public function destroyLeader(int $id)
    {
        try {
            Leader::findOrFail($id)->delete();
            return response()->json(['status' => 'ok']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['status' => 'error', 'message' => 'Leader masih memiliki aksi.'], 409);
        }
    }

    // ── LEADER PROFILE ────────────────────────────────────────────

    public function leaderProfile(int $id)
    {
        $leader = Leader::findOrFail($id);

        $stats = DB::selectOne(
            "SELECT COUNT(*) AS total_aksi, COALESCE(SUM(massa),0) AS total_massa FROM aksi WHERE leader_id=?",
            [$id]
        );
        $wTop = DB::selectOne(
            "SELECT w.nama AS wilayah FROM aksi a JOIN wilayah w ON w.id=a.wilayah_id WHERE a.leader_id=? GROUP BY w.id ORDER BY COUNT(*) DESC LIMIT 1",
            [$id]
        );
        $kTop = DB::selectOne(
            "SELECT COALESCE(NULLIF(kategori,''),'—') AS kat FROM aksi WHERE leader_id=? GROUP BY kategori ORDER BY COUNT(*) DESC LIMIT 1",
            [$id]
        );
        $perBulan = DB::select(
            "SELECT DATE_FORMAT(tanggal,'%Y-%m') AS bulan, COUNT(*) AS count, SUM(massa) AS massa FROM aksi WHERE leader_id=? AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY bulan ORDER BY bulan",
            [$id]
        );
        $riwayat = DB::select(
            "SELECT a.id, a.tanggal, a.nama_aksi, a.massa, a.kategori, w.nama AS wilayah, a.link_postingan, a.akun_sosmed FROM aksi a JOIN wilayah w ON w.id=a.wilayah_id WHERE a.leader_id=? ORDER BY a.tanggal DESC, a.id DESC LIMIT 15",
            [$id]
        );
        foreach ($riwayat as &$r) {
            $r->tanggal_fmt = Carbon::parse($r->tanggal)->format('d/m/Y');
            $r->massa = (int)$r->massa;
        }

        return response()->json([
            'status'    => 'ok',
            'leader'    => $leader,
            'stats'     => [
                'total_aksi'     => (int)$stats->total_aksi,
                'total_massa'    => (int)$stats->total_massa,
                'wilayah_utama'  => $wTop->wilayah ?? '—',
                'kategori_utama' => $kTop->kat ?? '—',
            ],
            'per_bulan' => $perBulan,
            'riwayat'   => $riwayat,
        ]);
    }
}
