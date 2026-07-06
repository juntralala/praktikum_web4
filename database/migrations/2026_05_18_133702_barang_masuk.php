<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('sumber_dana');
            $table->foreignId('pemasok_id')->references('id')->on('pemasok');
            $table->foreignId('karyawan_id')->references('id')->on('karyawan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};
