<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrator Gonong',
            'email' => 'admin@gonong.test',
            'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
            'role' => 'admin',
        ]);

        $now = now();
        DB::table('perangkat_iot')->updateOrInsert(
            ['id_perangkat' => 'P001'],
            [
                'kode_perangkat' => 'ESP32-P001',
                'lokasi_pemasangan' => 'Pos Pemantauan Utama',
                'status_koneksi' => 'Terputus',
                'api_token_hash' => hash('sha256', env('IOT_P001_TOKEN', 'dev-P001-token-change-me')),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        DB::table('aktuator')->updateOrInsert(
            ['id_aktuator' => 'A001'],
            [
                'id_perangkat' => 'P001',
                'jenis_aktuator' => 'Alarm / Sirene',
                'kondisi_status' => 'Mati',
                'waktu_aktif' => null,
            ],
        );
    }
}
