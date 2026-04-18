<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    // Pastikan fillable-nya sesuai dengan kolom di database kamu
    protected $fillable = [
        'id_petugas', 
        'nisn', 
        'tgl_bayar', 
        'bulan_dibayar', 
        'tahun_dibayar', 
        'id_spp', 
        'jumlah_bayar'
    ];

    // 1. INI RELASI YANG MEMBUAT ERROR TADI (Jembatan ke tabel siswas)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    // 2. INI RELASI KE PETUGAS/ADMIN (Jembatan ke tabel users)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id');
    }
}