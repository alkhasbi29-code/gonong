<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardLatestDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_latest_data_reports_device_connected_only_while_sensor_heartbeats_are_recent(): void
    {
        $this->get(route('api.latest'))
            ->assertOk()
            ->assertJsonPaths([
                'device_connected' => false,
                'asap_connected' => false,
                'getaran_connected' => false,
            ]);

        $now = now();
        DB::table('perangkat_iot')->insert([
            'id_perangkat' => 'P001',
            'kode_perangkat' => 'ESP32-001',
            'lokasi_pemasangan' => 'Area Pemantauan',
            'status_koneksi' => 'Terhubung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->postJson(route('sensor.masuk'), [
            'id_perangkat' => 'P001',
            'nilai_asap' => 100,
            'sumbu_x' => 0,
            'sumbu_y' => 0,
            'sumbu_z' => 1.25,
            'level_guncangan' => 1,
        ])
            ->assertOk()
            ->assertJsonPath('status', 'sukses');

        $this->assertDatabaseHas('sensor_asap', [
            'id_perangkat' => 'P001',
            'nilai_ppm' => 100,
        ]);
        $this->assertDatabaseHas('sensor_getaran', [
            'id_perangkat' => 'P001',
            'sumbu_z' => 1.25,
        ]);

        $this->get(route('api.latest'))
            ->assertOk()
            ->assertJsonPaths([
                'device_connected' => true,
                'asap_connected' => true,
                'getaran_connected' => true,
            ]);

        $this->travel(31)->seconds();

        $this->get(route('api.latest'))
            ->assertOk()
            ->assertJsonPaths([
                'device_connected' => false,
                'asap_connected' => false,
                'getaran_connected' => false,
            ]);
    }
}
