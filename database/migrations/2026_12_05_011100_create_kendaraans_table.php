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
    Schema::create('kendaraans', function (Blueprint $table) {
        $table->id();
        $table->string('kode_kendaraan', 20)->unique();
        $table->string('nama_kendaraan', 100);
        $table->string('merk', 50);
        $table->string('plat_nomor', 20)->unique();
        $table->integer('harga_sewa'); // harga per hari
        $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
