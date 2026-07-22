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
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id('kode_karyawan');
            $table->string('nama');
            $table->text('alamat');
            $table->string('jabatan');
            $table->string('no_telp');
            $table->string('email')->unique();
            $table->integer('no_rekening');
            $table->integer('rek_bank');
            $table->foreignId('perusahaan_id')->constrained(
                table: 'perusahaan',
                indexName: 'id_perusahaan'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
