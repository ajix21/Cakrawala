<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    public $timestamps = false;
    protected $table = 'wilayah';
    protected $fillable = ['nama', 'lat', 'lng', 'radius'];

    public function aksi()
    {
        return $this->hasMany(Aksi::class);
    }
}
