<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->uuid('id_notifikasi')->primary();
            $table->string('id_warga', 5)->nullable();
            $table->string('id_perangkat', 5);
            $table->string('kategori_pesan', 30);
            $table->string('isi_pesan', 100);
            $table->dateTime('waktu_kirim');
            
            $table->foreign('id_warga')->references('id_warga')->on('warga')->onDelete('set null');
            $table->foreign('id_perangkat')->references('id_perangkat')->on('perangkat_iot')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
