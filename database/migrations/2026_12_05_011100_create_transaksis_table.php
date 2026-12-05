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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade');
        $table->date('tgl_sewa');
        $table->date('tgl_kembali_rencana');
        $table->date('tgl_kembali_aktual')->nullable();
        $table->integer('total_harga');
        $table->integer('denda')->default(0);
        $table->enum('status', ['disewa', 'selesai'])->default('disewa');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
