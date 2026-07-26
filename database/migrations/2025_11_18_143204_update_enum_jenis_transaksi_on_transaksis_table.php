<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Mengubah enum jenis_transaksi dengan menambahkan 'penjualan'
            // Gunakan raw query karena Laravel tidak support langsung alter enum
            DB::statement("ALTER TABLE transaksis MODIFY jenis_transaksi ENUM('masuk', 'keluar', 'penjualan') NOT NULL");
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Kembalikan ke enum awal
            DB::statement("ALTER TABLE transaksis MODIFY jenis_transaksi ENUM('masuk', 'keluar') NOT NULL");
        });
    }
};