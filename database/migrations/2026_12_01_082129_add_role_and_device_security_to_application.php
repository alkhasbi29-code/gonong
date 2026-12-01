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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('warga')->after('password');
        });

        Schema::table('perangkat_iot', function (Blueprint $table) {
            $table->string('api_token_hash', 64)->nullable()->after('kode_perangkat');
        });

        Schema::table('sensor_asap', function (Blueprint $table) {
            $table->index('waktu_cek', 'sensor_asap_waktu_cek_index');
        });

        Schema::table('sensor_getaran', function (Blueprint $table) {
            $table->decimal('sumbu_x', 6, 2)->change();
            $table->decimal('sumbu_y', 6, 2)->change();
            $table->decimal('sumbu_z', 6, 2)->change();
            $table->index('waktu_cek', 'sensor_getaran_waktu_cek_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_getaran', function (Blueprint $table) {
            $table->dropIndex('sensor_getaran_waktu_cek_index');
            $table->decimal('sumbu_x', 5, 2)->change();
            $table->decimal('sumbu_y', 5, 2)->change();
            $table->decimal('sumbu_z', 5, 2)->change();
        });

        Schema::table('sensor_asap', function (Blueprint $table) {
            $table->dropIndex('sensor_asap_waktu_cek_index');
        });

        Schema::table('perangkat_iot', function (Blueprint $table) {
            $table->dropColumn('api_token_hash');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
