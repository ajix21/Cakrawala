<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sigmap.id'],
            ['name' => 'Administrator', 'password' => Hash::make('sigmap2024'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'viewer@sigmap.id'],
            ['name' => 'Viewer', 'password' => Hash::make('viewer2024'), 'role' => 'user']
        );
    }
}
