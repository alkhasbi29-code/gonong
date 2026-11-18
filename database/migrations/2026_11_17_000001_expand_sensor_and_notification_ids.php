<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensor_asap', function (Blueprint $table) {
            $table->string('id_sensor_asap', 36)->change();
        });

        Schema::table('sensor_getaran', function (Blueprint $table) {
            $table->string('id_sensor_getaran', 36)->change();
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->string('id_notifikasi', 36)->change();
        });
    }

    public function down(): void
    {
        // UUID baru panjangnya 36 karakter; jangan memotong ID dan merusak data.
    }
};
