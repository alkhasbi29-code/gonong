<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SensorController extends Controller
{
    public function terimaData(Request $request)
    {
        // Sketch ESP32 sering memakai nama berbeda atau mengirim JSON/form biasa.
        $input = $request->all();
        if (!$input && $request->getContent() !== '') {
            $input = json_decode($request->getContent(), true) ?: [];
            if (!$input) {
                parse_str($request->getContent(), $input);
            }
        }

        $ambil = function (array $keys, mixed $default = null) use ($input) {
            foreach ($keys as $key) {
                if (array_key_exists($key, $input)) {
                    return $input[$key];
                }
            }

            return $default;
        };

        $data = [
            'id_perangkat' => $ambil(['id_perangkat', 'device_id', 'idDevice'], 'P001'),
            'nilai_asap' => $ambil(['nilai_asap', 'nilai_gas', 'gas', 'gas_value', 'ppm']),
            'sumbu_x' => $ambil(['sumbu_x', 'mpu_x', 'ax', 'accel_x'], 0),
            'sumbu_y' => $ambil(['sumbu_y', 'mpu_y', 'ay', 'accel_y'], 0),
            'sumbu_z' => $ambil(['sumbu_z', 'mpu_z', 'az', 'accel_z'], 0),
            'level_guncangan' => $ambil(['level_guncangan', 'level_guncang', 'level', 'vibration_level'], 0),
        ];

        $validator = validator($data, [
            'id_perangkat' => ['required', 'string', 'max:5'],
            'nilai_asap' => ['required', 'numeric', 'min:0', 'max:100000'],
            'sumbu_x' => ['required', 'numeric', 'between:-1000,1000'],
            'sumbu_y' => ['required', 'numeric', 'between:-1000,1000'],
            'sumbu_z' => ['required', 'numeric', 'between:-1000,1000'],
            'level_guncangan' => ['nullable', 'integer', 'between:0,10'],
        ]);

        if ($validator->fails()) {
            Log::warning('Payload sensor ESP32 tidak valid.', [
                'content_type' => $request->header('Content-Type'),
                'fields_received' => array_keys($input),
                'errors' => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Payload sensor tidak valid.',
                'errors' => $validator->errors(),
                'field_diterima' => array_keys($input),
            ], 422);
        }

        $data = $validator->validated();

        $idPerangkat = $data['id_perangkat'];
        $nilaiAsap = (float) $data['nilai_asap'];
        $sumbuX = (float) $data['sumbu_x'];
        $sumbuY = (float) $data['sumbu_y'];
        $sumbuZ = (float) $data['sumbu_z'];
        $levelGuncangan = (int) ($data['level_guncangan'] ?? 1);
        $waktuSekarang = now();

        $perangkat = DB::table('perangkat_iot')->where('id_perangkat', $idPerangkat)->first();
        if (!$perangkat) {
            return response()->json(['status' => 'gagal', 'error' => 'Perangkat tidak terdaftar.'], 404);
        }

        $jenisBahaya = [];
        $statusAsap = 'Aman';
        $statusGetaran = 'Normal';

        if ($nilaiAsap > 300) {
            $statusAsap = 'Bahaya';
            $jenisBahaya[] = 'Asap';
        }

        if ($levelGuncangan >= 4 || abs($sumbuZ) > 12 || abs($sumbuX) > 3 || abs($sumbuY) > 3) {
            $statusGetaran = 'Bahaya';
            $jenisBahaya[] = 'Getaran';
        }

        $statusBahaya = count($jenisBahaya) > 0;
        $jenisBahayaStr = implode(' & ', $jenisBahaya);

        // Semua perubahan database berhasil bersama-sama atau dibatalkan bersama-sama.
        DB::transaction(function () use ($idPerangkat, $nilaiAsap, $sumbuX, $sumbuY, $sumbuZ, $statusAsap, $statusGetaran, $statusBahaya, $jenisBahayaStr, $waktuSekarang, $perangkat) {
            DB::table('sensor_asap')->insert([
                'id_sensor_asap' => (string) Str::uuid(),
                'id_perangkat' => $idPerangkat,
                'jenis_sensor' => 'MQ-2',
                'nilai_ppm' => (int) round($nilaiAsap),
                'status_asap' => $statusAsap,
                'waktu_cek' => $waktuSekarang,
            ]);

            DB::table('sensor_getaran')->insert([
                'id_sensor_getaran' => (string) Str::uuid(),
                'id_perangkat' => $idPerangkat,
                'jenis_sensor' => 'MPU6050',
                'sumbu_x' => $sumbuX,
                'sumbu_y' => $sumbuY,
                'sumbu_z' => $sumbuZ,
                'status_getaran' => $statusGetaran,
                'waktu_cek' => $waktuSekarang,
            ]);

            DB::table('aktuator')->where('id_perangkat', $idPerangkat)->update([
                'kondisi_status' => $statusBahaya ? 'Menyala' : 'Mati',
                'waktu_aktif' => $statusBahaya ? $waktuSekarang : null,
            ]);

            if ($statusBahaya) {
                DB::table('notifikasi')->insert([
                    'id_notifikasi' => (string) Str::uuid(),
                    'id_warga' => null,
                    'id_perangkat' => $idPerangkat,
                    'kategori_pesan' => 'Peringatan Dini',
                    'isi_pesan' => mb_substr($jenisBahayaStr.' terdeteksi di '.$perangkat->lokasi_pemasangan, 0, 100),
                    'waktu_kirim' => $waktuSekarang,
                ]);
            }
        });

        // Kirim setelah database commit agar timeout Telegram tidak pernah menghapus pembacaan.
        $telegramTerkirim = null;
        if ($statusBahaya) {
            $token = config('services.telegram.bot_token');
            $chatId = config('services.telegram.chat_id');

            if ($token && $chatId) {
                $pesan = "⚠️ PERINGATAN DINI BENCANA ⚠️\n\n";
                $pesan .= "Perangkat: {$idPerangkat} ({$perangkat->lokasi_pemasangan})\n";
                $pesan .= "Bahaya: {$jenisBahayaStr}\n";
                if ($statusAsap === 'Bahaya') $pesan .= "Asap: {$nilaiAsap} PPM\n";
                if ($statusGetaran === 'Bahaya') $pesan .= "Getaran: Level {$levelGuncangan} | X={$sumbuX}, Y={$sumbuY}, Z={$sumbuZ}\n";
                $pesan .= "\nMohon segera lakukan evakuasi!";

                try {
                    $response = Http::connectTimeout(2)->timeout(4)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $pesan,
                    ]);
                    $telegramTerkirim = $response->successful() && $response->json('ok') === true;
                    if (!$telegramTerkirim) {
                        Log::error('Telegram menolak peringatan sensor.', ['status' => $response->status(), 'body' => $response->body()]);
                    }
                } catch (\Throwable $e) {
                    $telegramTerkirim = false;
                    Log::error('Telegram gagal mengirim peringatan sensor.', ['error' => $e->getMessage()]);
                }
            } else {
                $telegramTerkirim = false;
                Log::warning('Telegram belum dikonfigurasi: TELEGRAM_BOT_TOKEN atau TELEGRAM_CHAT_ID kosong.');
            }
        }

        return response()->json([
            'status' => 'sukses',
            'bahaya' => $statusBahaya,
            'telegram_terkirim' => $telegramTerkirim,
            'pesan' => 'Data berhasil disimpan dan diproses.',
        ]);
    }
}
