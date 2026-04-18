<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@spp.com',
            'password' => bcrypt('password'),
            'level' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Petugas TU',
            'email' => 'petugas@spp.com',
            'password' => bcrypt('password'),
            'level' => 'petugas',
        ]);
    }
}
