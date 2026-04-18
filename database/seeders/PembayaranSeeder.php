<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Pembayaran::create([
            'id_petugas' => 1,
            'nisn' => '0011223344',
            'tgl_bayar' => now(),
            'bulan_dibayar' => 'Januari',
            'tahun_dibayar' => '2024',
            'id_spp' => 1,
            'jumlah_bayar' => 500000,
        ]);
    }
}
