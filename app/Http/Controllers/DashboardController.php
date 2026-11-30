<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ==========================================
    // 1. FUNGSI UNTUK HALAMAN ADMIN (DASHBOARD)
    // ==========================================
    public function index()
    {
        $data_asap = DB::table('sensor_asap')->orderBy('waktu_cek', 'desc')->take(10)->get();
        $data_getaran = DB::table('sensor_getaran')->orderBy('waktu_cek', 'desc')->take(10)->get();
        $data_aktuator = DB::table('aktuator')->get();
        $data_notifikasi = DB::table('notifikasi')->orderBy('waktu_kirim', 'desc')->take(10)->get();
        $data_warga = DB::table('warga')->get();

        return view('admin', compact('data_asap', 'data_getaran', 'data_aktuator', 'data_notifikasi', 'data_warga'));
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
    public function getLatestData()
    {
        $asap_terakhir = DB::table('sensor_asap')->orderBy('waktu_cek', 'desc')->first();
        $getaran_terakhir = DB::table('sensor_getaran')->orderBy('waktu_cek', 'desc')->first();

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

        return response()->json([
            'status' => $status,
            'asap_ppm' => $asap_terakhir->nilai_ppm ?? 0,
            'asap_status' => $asap_terakhir->status_asap ?? 'Aman',
            'getaran_sr' => $getaran_terakhir->sumbu_z ?? 0,
            'getaran_status' => $getaran_terakhir->status_getaran ?? 'Normal',
            'lokasi' => $perangkat_lokasi,
            'waktu' => $asap_terakhir->waktu_cek ?? '-',
        ]);
    }
}
