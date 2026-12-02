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
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->string('file_struk');
            $table->enum('jenis_bbm', ['premium', 'pertalite', 'pertamax']);
            $table->integer('jumlah_liter');
            $table->decimal('harga_perliter', 15, 2);
            $table->decimal('harga_total', 15, 2);
            $table->timestamp('tanggal_upload_struk')->useCurrent();
            $table->foreignId('operasional_id')->constrained('operasionals')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
