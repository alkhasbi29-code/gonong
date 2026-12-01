<?php

namespace Tests\Feature;

use App\Jobs\SendTelegramAlert;
use App\Mail\EmergencyAlertMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SensorEndpointTest extends TestCase
{
    use RefreshDatabase;

    private function createDevice(string $token = 'device-token'): void
    {
        $now = now();
        DB::table('perangkat_iot')->insert([
            'id_perangkat' => 'P001',
            'kode_perangkat' => 'ESP32-001',
            'lokasi_pemasangan' => 'Pos Utama',
            'status_koneksi' => 'Terputus',
            'api_token_hash' => hash('sha256', $token),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('aktuator')->insert([
            'id_aktuator' => 'A001',
            'id_perangkat' => 'P001',
            'jenis_aktuator' => 'Alarm',
            'kondisi_status' => 'Mati',
            'waktu_aktif' => null,
        ]);
    }

    public function test_sensor_rejects_request_without_valid_device_token(): void
    {
        $this->createDevice();

        $this->postJson('/api/sensor/masuk', [
            'id_perangkat' => 'P001',
            'nilai_asap' => 100,
            'sumbu_x' => 0,
            'sumbu_y' => 0,
            'sumbu_z' => 1,
            'level_guncangan' => 1,
        ], ['X-Device-Token' => 'wrong-token'])
            ->assertUnauthorized();
    }

    public function test_sensor_rejects_incomplete_payload(): void
    {
        $this->createDevice();

        $this->withHeader('X-Device-Token', 'device-token')
            ->postJson('/api/sensor/masuk', [
                'id_perangkat' => 'P001',
                'nilai_asap' => 100,
            ])
            ->assertUnprocessable();
    }

    public function test_sensor_rejects_gas_adc_above_esp32_range(): void
    {
        $this->createDevice();

        $this->withHeader('X-Device-Token', 'device-token')
            ->postJson('/api/sensor/masuk', [
                'id_perangkat' => 'P001',
                'nilai_asap' => 4096,
                'sumbu_x' => 0,
                'sumbu_y' => 0,
                'sumbu_z' => 1,
                'level_guncangan' => 1,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nilai_asap');

        $this->assertDatabaseCount('sensor_asap', 0);
    }

    public function test_sensor_returns_warning_at_inclusive_upper_gas_and_vibration_boundaries(): void
    {
        $this->createDevice();
        Queue::fake();
        Mail::fake();

        $this->withHeader('X-Device-Token', 'device-token')
            ->postJson('/api/sensor/masuk', [
                'id_perangkat' => 'P001',
                'nilai_asap' => 800,
                'sumbu_x' => 0,
                'sumbu_y' => 0,
                'sumbu_z' => 1.5,
                'level_guncangan' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('level', 'Waspada')
            ->assertJsonPath('status_asap', 'Waspada')
            ->assertJsonPath('status_getaran', 'Waspada');

        $this->assertDatabaseHas('sensor_asap', [
            'id_perangkat' => 'P001',
            'nilai_ppm' => 800,
            'status_asap' => 'Waspada',
        ]);
        $this->assertDatabaseHas('sensor_getaran', [
            'id_perangkat' => 'P001',
            'sumbu_z' => 1.5,
            'status_getaran' => 'Waspada',
        ]);
    }

    public function test_danger_payload_creates_warning_and_queues_telegram(): void
    {
        $this->createDevice();
        Queue::fake();
        Mail::fake();

        DB::table('warga')->insert([
            'id_warga' => 'W001',
            'nama' => 'Warga Uji',
            'no_telepon' => '08123456789',
            'email' => 'warga@example.com',
            'alamat_lokasi' => 'Pos Utama',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withHeader('X-Device-Token', 'device-token')
            ->postJson('/api/sensor/masuk', [
                'id_perangkat' => 'P001',
                'nilai_asap' => 1500,
                'sumbu_x' => 0,
                'sumbu_y' => 0,
                'sumbu_z' => 0,
                'level_guncangan' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('level', 'Bahaya');

        $this->assertDatabaseHas('sensor_asap', [
            'id_perangkat' => 'P001',
            'nilai_ppm' => 1500,
            'status_asap' => 'Bahaya',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'id_warga' => 'W001',
            'id_perangkat' => 'P001',
        ]);
        Queue::assertPushed(SendTelegramAlert::class);
        Mail::assertQueued(EmergencyAlertMail::class);
    }

    public function test_danger_notification_handles_legacy_cached_timestamp(): void
    {
        $this->createDevice();
        Queue::fake();
        Mail::fake();

        Cache::put('sensor.alert.status.P001', 'Bahaya', now()->addDay());
        Cache::put('sensor.alert.sent.P001', true, now()->addDay());
        Cache::put('sensor.alert.sent.P001.time', 'legacy-timestamp', now()->addDay());

        $this->withHeader('X-Device-Token', 'device-token')
            ->postJson('/api/sensor/masuk', [
                'id_perangkat' => 'P001',
                'nilai_asap' => 1500,
                'sumbu_x' => 0,
                'sumbu_y' => 0,
                'sumbu_z' => 0,
                'level_guncangan' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('notifikasi_dijadwalkan', true);

        Queue::assertPushed(SendTelegramAlert::class);
    }

    public function test_telegram_job_sends_to_configured_chat(): void
    {
        Config::set('services.telegram.bot_token', 'test-token');
        Config::set('services.telegram.chat_id', '12345');
        Http::fake([
            'https://api.telegram.org/bottest-token/sendMessage' => Http::response(['ok' => true]),
        ]);

        (new SendTelegramAlert('Peringatan uji Gonong'))->handle();

        Http::assertSent(fn (Request $request) => $request->url() === 'https://api.telegram.org/bottest-token/sendMessage'
            && $request['chat_id'] === '12345'
        );
    }

    public function test_admin_can_store_and_delete_resident(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('warga.store'), [
                'id_warga' => 'W001',
                'nama' => 'Warga Uji',
                'no_telepon' => '08123456789',
                'email' => 'warga@example.com',
                'alamat_lokasi' => 'Pos Utama',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('warga', [
            'id_warga' => 'W001',
            'email' => 'warga@example.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('warga.destroy', 'W001'))
            ->assertRedirect();

        $this->assertDatabaseMissing('warga', ['id_warga' => 'W001']);
    }
}
