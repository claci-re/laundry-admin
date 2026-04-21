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
        Schema::table('pelanggans', function (Blueprint $table) {
            // Relasi ke tabel layanan
            $table->foreignId('layanan_id')->nullable()->constrained('layanans')->onDelete('set null');
            $table->integer('total_kg')->default(0);
            $table->integer('total_transaksi')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            //
        });
    }
};
