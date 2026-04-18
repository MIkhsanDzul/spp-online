<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('metode_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_metode'); // Contoh: Transfer Bank, E-Wallet
            $table->string('nama_bank')->nullable(); // Contoh: BCA, Mandiri, atau Nama Provider (GoPay)
            $table->string('nomor_rekening')->nullable(); // Ini adalah 'value' yang kamu maksud
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metode_pembayarans');
    }
};
