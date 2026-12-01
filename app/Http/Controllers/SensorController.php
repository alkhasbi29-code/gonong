<?php

namespace App\Http\Controllers;

use App\Jobs\SendTelegramAlert;
use App\Mail\EmergencyAlertMail;
use App\Services\SensorAssessmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SensorController extends Controller
{
    public function terimaData(Request $request, SensorAssessmentService $assessment): JsonResponse
    {
        $input = $request->all();

        $value = function (array $keys) use ($input): mixed {
            foreach ($keys as $key) {
                if (array_key_exists($key, $input)) {
                    return $input[$key];
                }
            }

            return null;
        };

        $data = [
            'id_perangkat' => $value(['id_perangkat', 'device_id', 'idDevice']),
            'nilai_asap' => $value(['nilai_asap', 'nilai_gas', 'gas', 'gas_value', 'ppm']),
            'sumbu_x' => $value(['sumbu_x', 'mpu_x', 'ax', 'accel_x']),
            'sumbu_y' => $value(['sumbu_y', 'mpu_y', 'ay', 'accel_y']),
            'sumbu_z' => $value(['sumbu_z', 'mpu_z', 'az', 'accel_z']),
            'level_guncangan' => $value(['level_guncangan', 'level_guncang', 'level', 'vibration_level']),
        ];

        $validator = validator($data, [
            'id_perangkat' => ['required', 'string', 'max:5'],
            'nilai_asap' => ['required', 'integer', 'between:0,4095'],
            'sumbu_x' => ['required', 'numeric', 'between:-1000,1000'],
            'sumbu_y' => ['required', 'numeric', 'between:-1000,1000'],
            'sumbu_z' => ['required', 'numeric', 'between:-1000,1000'],
            'level_guncangan' => ['required', 'integer', 'between:0,10'],
        ]);

        if ($validator->fails()) {
            Log::warning('Payload sensor ESP32 tidak valid.', [
                'fields_received' => array_keys($input),
                'errors' => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Payload sensor tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $idPerangkat = $data['id_perangkat'];
        $nilaiGasAdc = (float) $data['nilai_asap'];
        $sumbuX = (float) $data['sumbu_x'];
        $sumbuY = (float) $data['sumbu_y'];
        $sumbuZ = (float) $data['sumbu_z'];
        $levelGuncangan = (int) $data['level_guncangan'];
        $waktuSekarang = now();

        $perangkat = DB::table('perangkat_iot')->where('id_perangkat', $idPerangkat)->first();
        if (! $perangkat) {
            return response()->json(['status' => 'gagal', 'pesan' => 'Perangkat tidak terdaftar.'], 404);
        }

        $hasil = $assessment->assess($nilaiGasAdc, $sumbuZ);

        $actuatorUpdated = false;
        DB::transaction(function () use (
            $idPerangkat,
            $nilaiGasAdc,
            $sumbuX,
            $sumbuY,
            $sumbuZ,
            $hasil,
            $waktuSekarang,
            &$actuatorUpdated,
        ) {
            DB::table('sensor_asap')->insert([
                'id_sensor_asap' => (string) Str::uuid(),
                'id_perangkat' => $idPerangkat,
                'jenis_sensor' => 'MQ-2',
                'nilai_ppm' => (int) round($nilaiGasAdc),
                'status_asap' => $hasil['status_asap'],
                'waktu_cek' => $waktuSekarang,
            ]);

            DB::table('sensor_getaran')->insert([
                'id_sensor_getaran' => (string) Str::uuid(),
                'id_perangkat' => $idPerangkat,
                'jenis_sensor' => 'MPU6050',
                'sumbu_x' => $sumbuX,
                'sumbu_y' => $sumbuY,
                'sumbu_z' => $sumbuZ,
                'status_getaran' => $hasil['status_getaran'],
                'waktu_cek' => $waktuSekarang,
            ]);

            $actuatorUpdated = DB::table('aktuator')->where('id_perangkat', $idPerangkat)->update([
                'kondisi_status' => $hasil['bahaya'] ? 'Menyala' : 'Mati',
                'waktu_aktif' => $hasil['bahaya'] ? $waktuSekarang : null,
            ]) > 0;

            DB::table('perangkat_iot')->where('id_perangkat', $idPerangkat)->update([
                'status_koneksi' => 'Terhubung',
                'updated_at' => $waktuSekarang,
            ]);
        });

        if (! $actuatorUpdated) {
            Log::error('Aktuator untuk perangkat tidak ditemukan.', ['id_perangkat' => $idPerangkat]);
        }

        $shouldNotify = $hasil['level'] !== 'Aman';
        $cacheKey = "sensor.alert.status.{$idPerangkat}";
        $sentAtKey = "sensor.alert.sent.{$idPerangkat}.time";
        $previousStatus = Cache::get($cacheKey);
        $lastSentAt = Cache::get($sentAtKey);
        $cooldownSeconds = ((int) config('sensor.notification_cooldown_minutes', 15)) * 60;
        $cooldownElapsed = ! is_numeric($lastSentAt)
            || now()->timestamp - (int) $lastSentAt >= $cooldownSeconds;
        $shouldNotify = $shouldNotify
            && ($previousStatus !== $hasil['level']
                || ! Cache::has("sensor.alert.sent.{$idPerangkat}")
                || $cooldownElapsed);

        $pesan = "⚠️ PERINGATAN {$hasil['level']} GONONG ⚠️\n\n";
        $pesan .= "Perangkat: {$idPerangkat} ({$perangkat->lokasi_pemasangan})\n";
        $pesan .= "Gas MQ-2: {$hasil['status_asap']} ({$nilaiGasAdc} ADC)\n";
        $pesan .= "Getaran: {$hasil['status_getaran']} (Level {$levelGuncangan})\n";

        if ($shouldNotify) {
            DB::transaction(function () use ($idPerangkat, $pesan, $waktuSekarang) {
                $warga = DB::table('warga')->get();
                if ($warga->isEmpty()) {
                    DB::table('notifikasi')->insert([
                        'id_notifikasi' => (string) Str::uuid(),
                        'id_warga' => null,
                        'id_perangkat' => $idPerangkat,
                        'kategori_pesan' => 'Peringatan Dini',
                        'isi_pesan' => mb_substr($pesan, 0, 100),
                        'waktu_kirim' => $waktuSekarang,
                    ]);
                } else {
                    foreach ($warga as $orang) {
                        DB::table('notifikasi')->insert([
                            'id_notifikasi' => (string) Str::uuid(),
                            'id_warga' => $orang->id_warga,
                            'id_perangkat' => $idPerangkat,
                            'kategori_pesan' => 'Peringatan Dini',
                            'isi_pesan' => mb_substr($pesan, 0, 100),
                            'waktu_kirim' => $waktuSekarang,
                        ]);

                        if (filter_var($orang->email, FILTER_VALIDATE_EMAIL)) {
                            Mail::to($orang->email)->queue(new EmergencyAlertMail($pesan));
                        }
                    }
                }
            });

            SendTelegramAlert::dispatch($pesan);
            Cache::put($cacheKey, $hasil['level'], now()->addHours(24));
            Cache::put("sensor.alert.sent.{$idPerangkat}", true, now()->addHours(24));
            Cache::put($sentAtKey, now()->timestamp, now()->addHours(24));
        }

        if ($hasil['level'] === 'Aman') {
            Cache::forget($cacheKey);
        }

        return response()->json([
            'status' => 'sukses',
            'level' => $hasil['level'],
            'bahaya' => $hasil['bahaya'],
            'status_asap' => $hasil['status_asap'],
            'status_getaran' => $hasil['status_getaran'],
            'notifikasi_dijadwalkan' => $shouldNotify,
            'aktuator_ditemukan' => $actuatorUpdated,
        ]);
    }
}
