<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('riwayats', function (Blueprint $table) {
        // Menambahkan user_id sebagai foreign key
        $table->foreignId('user_id')
              ->after('id') 
              ->nullable() 
              ->constrained() 
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('riwayats', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
};
