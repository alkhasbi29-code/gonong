<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktuator', function (Blueprint $table) {
            $table->string('id_aktuator', 5)->primary();
            $table->string('id_perangkat', 5);
            $table->string('jenis_aktuator', 30);
            $table->string('kondisi_status', 20);
            $table->dateTime('waktu_aktif')->nullable();
            
            $table->foreign('id_perangkat')->references('id_perangkat')->on('perangkat_iot')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktuator');
    }
};