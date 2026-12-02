<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kendaraan')->unique();
            $table->string('nama_kendaraan');
            $table->enum('jenis_kendaraan', ['mobil', 'motor']);
            $table->string('merek_kendaraan');
            $table->string('seri_model');
            $table->string('plat_nomor');
            $table->string('nomor_rangka');
            $table->string('tahun_perakitan');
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