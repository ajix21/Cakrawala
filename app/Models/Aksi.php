<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aksi extends Model
{
    protected $table = 'aksi';
    protected $fillable = [
        'tanggal', 'wilayah_id', 'nama_aksi', 'massa', 'leader_id',
        'keterangan', 'kategori', 'akun_sosmed', 'link_postingan',
        'sosmed_gambar', 'sosmed_caption',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function leader()
    {
        return $this->belongsTo(Leader::class);
    }
}
