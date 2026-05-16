<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    public $timestamps = false;
    protected $table = 'leader';
    protected $fillable = ['nama', 'kontak', 'foto', 'jabatan', 'organisasi'];

    public function aksi()
    {
        return $this->hasMany(Aksi::class);
    }
}
