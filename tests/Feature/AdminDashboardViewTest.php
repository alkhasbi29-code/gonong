<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_each_split_tab(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSeeText('Dashboard')
            ->assertSeeText('Monitoring Gunung Prototipe')
            ->assertSeeText('Monitoring Aktivitas Getaran')
            ->assertSeeText('Riwayat Pembacaan Sensor')
            ->assertSeeText('Riwayat Insiden & Peringatan Sistem')
            ->assertSeeText('TERPUTUS')
            ->assertSeeText('Belum terdeteksi')
            ->assertSeeText('Nilai SR merupakan estimasi');
    }

    public function test_admin_dashboard_shows_connected_iot_device_when_recent_sensor_data_exists(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $now = now();

        DB::table('perangkat_iot')->insert([
            'id_perangkat' => 'P001',
            'kode_perangkat' => 'ESP32-001',
            'lokasi_pemasangan' => 'Area Pemantauan',
            'status_koneksi' => 'Terhubung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('sensor_asap')->insert([
            'id_sensor_asap' => (string) Str::uuid(),
            'id_perangkat' => 'P001',
            'jenis_sensor' => 'MQ-2',
            'nilai_ppm' => 100,
            'status_asap' => 'Aman',
            'waktu_cek' => $now,
        ]);
        DB::table('sensor_getaran')->insert([
            'id_sensor_getaran' => (string) Str::uuid(),
            'id_perangkat' => 'P001',
            'jenis_sensor' => 'MPU6050',
            'sumbu_x' => 0,
            'sumbu_y' => 0,
            'sumbu_z' => 1.25,
            'status_getaran' => 'Normal',
            'waktu_cek' => $now,
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSeeText('TERHUBUNG')
            ->assertSeeText('SR (estimasi): 1.25');
    }
}
