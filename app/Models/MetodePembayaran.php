<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    use HasFactory;

    protected $fillable = ['nama_metode', 'nama_bank', 'nomor_rekening'];

    // Relasi: Satu metode pembayaran bisa digunakan di banyak transaksi
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_metode_pembayaran');
    }
}