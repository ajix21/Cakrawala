<?php

namespace App\Http\Controllers;

use App\Models\{Aksi, Wilayah, Leader};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AksiController extends Controller
{
    public function index(Request $request)
    {
        $q      = $request->query('q');
        $sort   = in_array($request->query('sort'), ['tanggal','massa','nama_aksi','wilayah','leader'])
                    ? $request->query('sort') : 'tanggal';
        $order  = strtoupper($request->query('order', 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $limit  = min(200, max(1, (int)$request->query('limit', 50)));
        $page   = max(1, (int)$request->query('page', 1));

        $sortMap = [
            'wilayah'   => 'w.nama',
            'leader'    => 'l.nama',
            'tanggal'   => 'a.tanggal',
            'massa'     => 'a.massa',
            'nama_aksi' => 'a.nama_aksi',
        ];
        $sortCol = $sortMap[$sort] ?? 'a.tanggal';

        $query = Aksi::from('aksi as a')
            ->join('wilayah as w', 'w.id', '=', 'a.wilayah_id')
            ->leftJoin('leader as l', 'l.id', '=', 'a.leader_id')
            ->select('a.*', 'w.nama as wilayah', 'w.lat', 'w.lng', 'l.nama as leader', 'l.kontak');

        if ($q)                                     $query->where('a.nama_aksi', 'like', "%{$q}%");
        if ($request->query('wilayah_id'))          $query->where('a.wilayah_id', (int)$request->query('wilayah_id'));
        if ($request->query('leader_id'))           $query->where('a.leader_id',  (int)$request->query('leader_id'));
        if ($request->query('kategori'))            $query->where('a.kategori',   $request->query('kategori'));
        if ($request->query('start'))               $query->where('a.tanggal',    '>=', $request->query('start'));
        if ($request->query('end'))                 $query->where('a.tanggal',    '<=', $request->query('end'));
        if ($request->query('belum_lengkap'))       $query->whereNull('a.akun_sosmed')->whereNull('a.link_postingan');

        $total      = $query->count();
        $belumTotal = Aksi::whereNull('akun_sosmed')->whereNull('link_postingan')->count();

        $rows = $query->orderByRaw("{$sortCol} {$order}")
                      ->skip(($page - 1) * $limit)->take($limit)->get();

        $rows->transform(function ($r) {
            $r->tanggal_fmt = Carbon::parse($r->tanggal)->format('d/m/Y');
            $r->massa       = (int)$r->massa;
            return $r;
        });

        return response()->json([
            'status'      => 'ok',
            'data'        => $rows,
            'total'       => $total,
            'page'        => $page,
            'limit'       => $limit,
            'pages'       => (int)ceil($total / $limit),
            'belum_total' => $belumTotal,
        ]);
    }

    public function store(Request $request)
    {
        $b = $request->validate([
            'tanggal'        => 'required|date',
            'wilayah_id'     => 'required|integer|exists:wilayah,id',
            'nama_aksi'      => 'nullable|string|max:200',
            'massa'          => 'nullable|integer|min:0',
            'leader_id'      => 'nullable|integer|exists:leader,id',
            'keterangan'     => 'nullable|string',
            'kategori'       => 'nullable|string|max:50',
            'akun_sosmed'    => 'nullable|string|max:200',
            'link_postingan' => 'nullable|url|max:500',
            'sosmed_gambar'  => 'nullable|string',
            'sosmed_caption' => 'nullable|string',
        ]);
        $aksi = Aksi::create($b);
        return response()->json(['status' => 'ok', 'id' => $aksi->id]);
    }

    public function update(Request $request, int $id)
    {
        $aksi = Aksi::findOrFail($id);
        $b = $request->validate([
            'tanggal'        => 'sometimes|date',
            'wilayah_id'     => 'sometimes|integer|exists:wilayah,id',
            'nama_aksi'      => 'nullable|string|max:200',
            'massa'          => 'nullable|integer|min:0',
            'leader_id'      => 'nullable|integer|exists:leader,id',
            'keterangan'     => 'nullable|string',
            'kategori'       => 'nullable|string|max:50',
            'akun_sosmed'    => 'nullable|string|max:200',
            'link_postingan' => 'nullable|url|max:500',
            'sosmed_gambar'  => 'nullable|string',
            'sosmed_caption' => 'nullable|string',
        ]);
        $aksi->update($b);
        return response()->json(['status' => 'ok']);
    }

    public function destroy(int $id)
    {
        Aksi::findOrFail($id)->delete();
        return response()->json(['status' => 'ok']);
    }

    public function bulk(Request $request)
    {
        $rows = $request->input('rows', []);
        $inserted = 0;
        $skipped  = 0;

        DB::transaction(function () use ($rows, &$inserted, &$skipped) {
            foreach ($rows as $r) {
                $tgl = $this->normDate($r['tanggal'] ?? '');
                if (!$tgl) { $skipped++; continue; }

                $wilayah = Wilayah::where('nama', trim($r['wilayah'] ?? ''))->first();
                if (!$wilayah) { $skipped++; continue; }

                $leaderId = null;
                if (!empty($r['leader'])) {
                    $leader   = Leader::firstOrCreate(['nama' => trim($r['leader'])]);
                    $leaderId = $leader->id;
                }

                Aksi::create([
                    'tanggal'    => $tgl,
                    'wilayah_id' => $wilayah->id,
                    'nama_aksi'  => trim($r['aksi'] ?? ''),
                    'massa'      => (int)($r['massa'] ?? 0),
                    'leader_id'  => $leaderId,
                    'keterangan' => trim($r['keterangan'] ?? ''),
                ]);
                $inserted++;
            }
        });

        return response()->json(['status' => 'ok', 'inserted' => $inserted, 'skipped' => $skipped]);
    }

    private function normDate(string $d): ?string
    {
        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $d);
            if ($dt) return $dt->format('Y-m-d');
        }
        return null;
    }
}
