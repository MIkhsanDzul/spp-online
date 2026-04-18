<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Siswa::create([
            'nisn' => '0011223344',
            'nis' => '21220001',
            'nama' => 'Muhammad Ikhsan',
            'id_kelas' => 1,
            'alamat' => 'Jl. Raya Coding No. 1',
            'no_telp' => '081234567890',
            'id_spp' => 1,
        ]);

        \App\Models\Siswa::create([
            'nisn' => '0011223345',
            'nis' => '21220002',
            'nama' => 'Muhammad Akjmal',
            'id_kelas' => 1,
            'alamat' => 'Jl. Raya Coding No. 2',
            'no_telp' => '081234567891',
            'id_spp' => 1,
        ]);
    }
}
