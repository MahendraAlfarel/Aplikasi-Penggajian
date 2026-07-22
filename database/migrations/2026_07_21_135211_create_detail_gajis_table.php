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
        Schema::create('detail_gaji', function (Blueprint $table) {
            $table->foreignId('no')->constrained(
                table: 'keterangan_gaji',
                column: 'no',
                indexName: 'keterangan_gaji_id'
            );
            $table->foreignId('no_ref')->constrained(
                table: 'slip_gaji',
                column: 'no_ref',
                indexName: 'slip_gaji_id'
            );
            $table->integer('nominal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail__gajis');
    }
};
