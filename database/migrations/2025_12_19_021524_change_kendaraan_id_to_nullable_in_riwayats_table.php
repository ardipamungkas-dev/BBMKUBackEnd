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
        if (! Schema::hasColumn('riwayats', 'kendaraan_id')) {
            Schema::table('riwayats', function (Blueprint $table) {
                $table->foreignId('kendaraan_id')
                    ->nullable()
                    ->constrained('kendaraans')
                    ->nullOnDelete();
            });
        } else {
            Schema::table('riwayats', function (Blueprint $table) {
                $table->foreignId('kendaraan_id')->nullable()->change();
            });
        }
}

public function down(): void
{
    Schema::table('riwayats', function (Blueprint $table) {
        $table->foreignId('kendaraan_id')->nullable(false)->change();
    });
}
};
