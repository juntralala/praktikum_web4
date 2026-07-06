<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris_ruang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruang_id')->references('id')->on('ruang');
            $table->foreignId('kode_id')->references('id')->on('kode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris_ruang');
    }
};
