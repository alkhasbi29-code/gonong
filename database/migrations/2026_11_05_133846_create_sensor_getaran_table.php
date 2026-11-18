<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_getaran', function (Blueprint $table) {
            $table->uuid('id_sensor_getaran')->primary();
            $table->string('id_perangkat', 5);
            $table->string('jenis_sensor', 20);
            $table->decimal('sumbu_x', 5, 2);
            $table->decimal('sumbu_y', 5, 2);
            $table->decimal('sumbu_z', 5, 2);
            $table->string('status_getaran', 20);
            $table->dateTime('waktu_cek');
            
            $table->foreign('id_perangkat')->references('id_perangkat')->on('perangkat_iot')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_getaran');
    }
};
