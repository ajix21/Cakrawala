<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $wilayah = [
            ['nama' => 'Kota Semarang',      'lat' => -6.9932, 'lng' => 110.4203, 'radius' => 15],
            ['nama' => 'Kab. Semarang',      'lat' => -7.1669, 'lng' => 110.3994, 'radius' => 20],
            ['nama' => 'Kota Salatiga',      'lat' => -7.3307, 'lng' => 110.5076, 'radius' => 10],
            ['nama' => 'Kab. Kendal',        'lat' => -6.9218, 'lng' => 110.1978, 'radius' => 20],
            ['nama' => 'Kab. Demak',         'lat' => -6.8943, 'lng' => 110.6386, 'radius' => 20],
            ['nama' => 'Kab. Grobogan',      'lat' => -7.0122, 'lng' => 110.9217, 'radius' => 25],
            ['nama' => 'Kab. Blora',         'lat' => -6.9686, 'lng' => 111.4124, 'radius' => 25],
            ['nama' => 'Kab. Rembang',       'lat' => -6.7050, 'lng' => 111.3437, 'radius' => 20],
            ['nama' => 'Kab. Pati',          'lat' => -6.7471, 'lng' => 111.0374, 'radius' => 25],
            ['nama' => 'Kab. Kudus',         'lat' => -6.8048, 'lng' => 110.8384, 'radius' => 15],
            ['nama' => 'Kab. Jepara',        'lat' => -6.5893, 'lng' => 110.6720, 'radius' => 20],
            ['nama' => 'Kab. Boyolali',      'lat' => -7.5343, 'lng' => 110.5952, 'radius' => 20],
            ['nama' => 'Kota Surakarta',     'lat' => -7.5755, 'lng' => 110.8243, 'radius' => 10],
            ['nama' => 'Kab. Sukoharjo',     'lat' => -7.6868, 'lng' => 110.8416, 'radius' => 15],
            ['nama' => 'Kab. Karanganyar',   'lat' => -7.5970, 'lng' => 111.0248, 'radius' => 20],
            ['nama' => 'Kab. Wonogiri',      'lat' => -7.8122, 'lng' => 110.9231, 'radius' => 25],
            ['nama' => 'Kab. Sragen',        'lat' => -7.4259, 'lng' => 111.0191, 'radius' => 20],
            ['nama' => 'Kab. Klaten',        'lat' => -7.7048, 'lng' => 110.6009, 'radius' => 15],
            ['nama' => 'Kab. Magelang',      'lat' => -7.4766, 'lng' => 110.2157, 'radius' => 20],
            ['nama' => 'Kota Magelang',      'lat' => -7.4702, 'lng' => 110.2179, 'radius' => 10],
            ['nama' => 'Kab. Temanggung',    'lat' => -7.3178, 'lng' => 110.1786, 'radius' => 20],
            ['nama' => 'Kab. Wonosobo',      'lat' => -7.3604, 'lng' => 109.9076, 'radius' => 20],
            ['nama' => 'Kab. Purworejo',     'lat' => -7.7135, 'lng' => 110.0174, 'radius' => 20],
            ['nama' => 'Kab. Kebumen',       'lat' => -7.6840, 'lng' => 109.6520, 'radius' => 20],
            ['nama' => 'Kab. Banjarnegara',  'lat' => -7.3920, 'lng' => 109.6942, 'radius' => 20],
            ['nama' => 'Kab. Purbalingga',   'lat' => -7.3896, 'lng' => 109.3638, 'radius' => 20],
            ['nama' => 'Kab. Banyumas',      'lat' => -7.5150, 'lng' => 109.3108, 'radius' => 20],
            ['nama' => 'Kota Purwokerto',    'lat' => -7.4249, 'lng' => 109.2342, 'radius' => 10],
            ['nama' => 'Kab. Cilacap',       'lat' => -7.7297, 'lng' => 109.0137, 'radius' => 25],
            ['nama' => 'Kab. Pemalang',      'lat' => -7.0168, 'lng' => 109.3808, 'radius' => 20],
            ['nama' => 'Kab. Tegal',         'lat' => -7.0318, 'lng' => 109.1447, 'radius' => 20],
            ['nama' => 'Kota Tegal',         'lat' => -6.8693, 'lng' => 109.1259, 'radius' => 10],
            ['nama' => 'Kab. Brebes',        'lat' => -6.8757, 'lng' => 108.9219, 'radius' => 20],
            ['nama' => 'Kab. Batang',        'lat' => -6.9073, 'lng' => 109.7289, 'radius' => 20],
            ['nama' => 'Kab. Pekalongan',    'lat' => -7.0958, 'lng' => 109.6747, 'radius' => 20],
            ['nama' => 'Kota Pekalongan',    'lat' => -6.8883, 'lng' => 109.6753, 'radius' => 10],
        ];

        DB::table('wilayah')->insertOrIgnore($wilayah);
    }
}
