<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kelas::create(['nama_kelas' => 'XII RPL 1', 'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak']);
        \App\Models\Kelas::create(['nama_kelas' => 'XII RPL 2', 'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak']);
        \App\Models\Kelas::create(['nama_kelas' => 'XII TKJ 1', 'kompetensi_keahlian' => 'Teknik Komputer Jaringan']);
    }
}
