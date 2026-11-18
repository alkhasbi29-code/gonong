<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat_iot', function (Blueprint $table) {
            $table->string('id_perangkat', 5)->primary();
            $table->string('kode_perangkat', 20);
            $table->string('lokasi_pemasangan', 50);
            $table->string('status_koneksi', 15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_iot');
    }
};