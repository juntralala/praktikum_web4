<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_masuk_detail_id')->references('id')->on('barang_masuk_detail');
            $table->string('kode');
            $table->string('kondisi_barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode');
    }
};
