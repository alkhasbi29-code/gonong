<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const SENSOR_HEARTBEAT_TIMEOUT_SECONDS = 30;

    // ==========================================
    // 1. FUNGSI UNTUK HALAMAN ADMIN (DASHBOARD)
    // ==========================================
    public function index(): View
    {
        $data_asap = DB::table('sensor_asap')->orderBy('waktu_cek', 'desc')->take(10)->get();
        $data_getaran = DB::table('sensor_getaran')->orderBy('waktu_cek', 'desc')->take(10)->get();
        $data_aktuator = DB::table('aktuator')->get();
        $data_notifikasi = DB::table('notifikasi')->orderBy('waktu_kirim', 'desc')->take(10)->get();
        $data_warga = DB::table('warga')->get();
        $data_perangkat = DB::table('perangkat_iot')->get();
        $sensorAsapTerhubung = $this->isRecentReading($data_asap->first());
        $sensorGetaranTerhubung = $this->isRecentReading($data_getaran->first());
        $esp32Terhubung = $sensorAsapTerhubung || $sensorGetaranTerhubung;
        $jumlahSensorAktif = (int) $sensorAsapTerhubung + (int) $sensorGetaranTerhubung;

        return view('admin', compact(
            'data_asap',
            'data_getaran',
            'data_aktuator',
            'data_notifikasi',
            'data_warga',
            'data_perangkat',
            'sensorAsapTerhubung',
            'sensorGetaranTerhubung',
            'esp32Terhubung',
            'jumlahSensorAktif',
        ));
    }

    // ==========================================
    // 2. FUNGSI UNTUK MENYIMPAN WARGA (FORM ADMIN)
    // ==========================================
    public function storeWarga(Request $request)
    {
        $request->validate([
            'id_warga' => 'required|max:5|unique:warga,id_warga',
            'nama' => 'required|max:30',
            'no_telepon' => 'required|max:15',
            'email' => 'required|email|max:50',
            'alamat_lokasi' => 'required|max:100',
        ]);

        DB::table('warga')->insert([
            'id_warga' => strtoupper($request->id_warga),
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'alamat_lokasi' => $request->alamat_lokasi,
        ]);

        return redirect()->back()->with('success', 'Data warga berhasil ditambahkan!');
    }

    // ==========================================
    // 3. FUNGSI UNTUK MENGHAPUS WARGA
    // ==========================================
    public function destroyWarga($id)
    {
        DB::table('warga')->where('id_warga', $id)->delete();

        return redirect()->back()->with('success', 'Data warga berhasil dihapus!');
    }

    // ==========================================
    // 4. FUNGSI UNTUK PAPAN INFORMASI (LAYAR RAKSASA)
    // ==========================================
    public function publik()
    {
        return $this->publicDashboard();
    }

    // ==========================================
    // 5. FUNGSI UNTUK TAMPILAN WARGA (WEB SEPERTI APLIKASI HP)
    // ==========================================
    public function tampilanWarga()
    {
        return $this->publicDashboard();
    }

    private function publicDashboard()
    {
        $asap_terakhir = DB::table('sensor_asap')->orderBy('waktu_cek', 'desc')->first();
        $getaran_terakhir = DB::table('sensor_getaran')->orderBy('waktu_cek', 'desc')->first();

        $perangkat_lokasi = 'Area Pemantauan';
        if ($asap_terakhir) {
            $perangkat = DB::table('perangkat_iot')->where('id_perangkat', $asap_terakhir->id_perangkat)->first();
            $perangkat_lokasi = $perangkat->lokasi_pemasangan ?? $perangkat_lokasi;
        }

        $status = 'AMAN';
        $sensorStatuses = [
            strtolower((string) ($asap_terakhir->status_asap ?? '')),
            strtolower((string) ($getaran_terakhir->status_getaran ?? '')),
        ];
        if (in_array('bahaya', $sensorStatuses, true)) {
            $status = 'BAHAYA';
        } elseif (in_array('waspada', $sensorStatuses, true)) {
            $status = 'WASPADA';
        }

        return view('publik', compact('status', 'asap_terakhir', 'getaran_terakhir', 'perangkat_lokasi'));
    }

    // Fungsi untuk mengambil data terbaru via JavaScript
    public function getLatestData(): JsonResponse
    {
        $asap_terakhir = DB::table('sensor_asap')->orderBy('waktu_cek', 'desc')->first();
        $getaran_terakhir = DB::table('sensor_getaran')->orderBy('waktu_cek', 'desc')->first();
        $sensorAsapTerhubung = $this->isRecentReading($asap_terakhir);
        $sensorGetaranTerhubung = $this->isRecentReading($getaran_terakhir);

        $perangkat_lokasi = 'Area Pemantauan';
        if ($asap_terakhir) {
            $perangkat = DB::table('perangkat_iot')->where('id_perangkat', $asap_terakhir->id_perangkat)->first();
            if ($perangkat) {
                $perangkat_lokasi = $perangkat->lokasi_pemasangan;
            }
        }

        $sensorStatuses = [
            strtolower((string) ($asap_terakhir->status_asap ?? '')),
            strtolower((string) ($getaran_terakhir->status_getaran ?? '')),
        ];
        $status = in_array('bahaya', $sensorStatuses, true)
            ? 'BAHAYA'
            : (in_array('waspada', $sensorStatuses, true) ? 'WASPADA' : 'AMAN');

        $perangkat = DB::table('perangkat_iot')->get()->map(function (object $device) {
            $asap = DB::table('sensor_asap')
                ->where('id_perangkat', $device->id_perangkat)
                ->orderByDesc('waktu_cek')
                ->first();
            $getaran = DB::table('sensor_getaran')
                ->where('id_perangkat', $device->id_perangkat)
                ->orderByDesc('waktu_cek')
                ->first();

            return [
                'id_perangkat' => $device->id_perangkat,
                'lokasi' => $device->lokasi_pemasangan,
                'status_koneksi' => $device->status_koneksi,
                'asap_status' => $asap->status_asap ?? 'Aman',
                'getaran_status' => $getaran->status_getaran ?? 'Normal',
                'waktu_cek' => $asap->waktu_cek ?? $getaran->waktu_cek ?? null,
            ];
        });
        $asapHistory = DB::table('sensor_asap')
            ->orderByDesc('waktu_cek')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();
        $getaranHistory = DB::table('sensor_getaran')
            ->orderByDesc('waktu_cek')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();
        $aktuatorTerakhir = $asap_terakhir
            ? DB::table('aktuator')->where('id_perangkat', $asap_terakhir->id_perangkat)->first()
            : null;

        return response()->json([
            'status' => $status,
            'gas_adc' => $asap_terakhir->nilai_ppm ?? 0,
            'asap_status' => $asap_terakhir->status_asap ?? 'Aman',
            'getaran_sr' => $getaran_terakhir->sumbu_z ?? 0,
            'getaran_x' => $getaran_terakhir->sumbu_x ?? 0,
            'getaran_y' => $getaran_terakhir->sumbu_y ?? 0,
            'getaran_status' => $getaran_terakhir->status_getaran ?? 'Normal',
            'getaran_waktu' => $getaran_terakhir->waktu_cek ?? '-',
            'device_connected' => $sensorAsapTerhubung || $sensorGetaranTerhubung,
            'asap_connected' => $sensorAsapTerhubung,
            'getaran_connected' => $sensorGetaranTerhubung,
            'lokasi' => $perangkat_lokasi,
            'waktu' => $asap_terakhir->waktu_cek ?? '-',
            'perangkat' => $perangkat,
            'alarm_active' => $aktuatorTerakhir?->kondisi_status === 'Menyala',
            'asap_history' => $asapHistory->map(fn (object $reading): array => [
                'waktu' => $reading->waktu_cek,
                'nilai' => $reading->nilai_ppm,
            ]),
            'getaran_history' => $getaranHistory->map(fn (object $reading): array => [
                'waktu' => $reading->waktu_cek,
                'nilai' => $reading->sumbu_z,
            ]),
        ]);
    }

    public function deviceCommand(string $idPerangkat): JsonResponse
    {
        $actuator = DB::table('aktuator')
            ->where('id_perangkat', $idPerangkat)
            ->first();

        if (! $actuator) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Aktuator untuk perangkat tidak ditemukan.',
            ], 404);
        }

        DB::table('perangkat_iot')
            ->where('id_perangkat', $idPerangkat)
            ->update([
                'status_koneksi' => 'Terhubung',
                'updated_at' => now(),
            ]);

        return response()->json([
            'id_perangkat' => $idPerangkat,
            'alarm' => $actuator->kondisi_status === 'Menyala',
            'kondisi_status' => $actuator->kondisi_status,
        ]);
    }

    private function isRecentReading(?object $reading): bool
    {
        if (! $reading || empty($reading->waktu_cek)) {
            return false;
        }

        $lastSeen = Carbon::parse($reading->waktu_cek);
        $now = now();

        return $lastSeen->greaterThanOrEqualTo($now->copy()->subSeconds(self::SENSOR_HEARTBEAT_TIMEOUT_SECONDS))
            && $lastSeen->lessThanOrEqualTo($now);
    }
}
