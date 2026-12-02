<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('operasionals', function (Blueprint $table) {
            $table->string('foto_kendaraan')->nullable()->change();
            $table->string('foto_stnk')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('operasionals', function (Blueprint $table) {
            $table->string('foto_kendaraan')->nullable(false)->change();
            $table->string('foto_stnk')->nullable(false)->change();
        });
    }
};