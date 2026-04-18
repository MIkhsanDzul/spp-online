<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Spp::create(['tahun' => 2024, 'nominal' => 300000]);
        \App\Models\Spp::create(['tahun' => 2025, 'nominal' => 350000]);
        \App\Models\Spp::create(['tahun' => 2026, 'nominal' => 400000]);
    }
}
