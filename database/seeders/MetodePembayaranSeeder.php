<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MetodePembayaran;

class MetodePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_metode' => 'Transfer Bank', 'nama_bank' => 'BCA', 'nomor_rekening' => '1234567890'],
            ['nama_metode' => 'Transfer Bank', 'nama_bank' => 'Mandiri', 'nomor_rekening' => '0987654321'],
            ['nama_metode' => 'E-Wallet', 'nama_bank' => 'GoPay/QRIS', 'nomor_rekening' => '081234567890'],
            ['nama_metode' => 'Tunai', 'nama_bank' => 'Loket Sekolah', 'nomor_rekening' => '-'],
        ];

        foreach ($data as $d) {
            MetodePembayaran::create($d);
        }
    }
}
