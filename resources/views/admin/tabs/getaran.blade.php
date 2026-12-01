            <!-- ========================================== -->
            <!-- TAB 3: MONITORING GETARAN                  -->
            <!-- ========================================== -->
            <div id="tab-getaran" class="tab-content space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Monitoring Aktivitas Getaran</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Aman &lt; 1,5 SR, Waspada 1,5–2,9 SR, Bahaya ≥ 3,0 SR. Nilai SR merupakan estimasi, bukan pengukuran seismograf resmi.</p>
                </div>

                <!-- 3 Kartu Atas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">STATUS GETARAN</p>
                        <h3 id="getaran-status-text" class="text-2xl font-extrabold my-2 {{ $statusGetaran === 'Bahaya' ? 'text-red-600' : ($statusGetaran === 'Waspada' ? 'text-amber-600' : 'text-emerald-600') }}">{{ strtoupper($statusGetaran) }}</h3>
                        <p id="getaran-status-sub" class="text-xs text-slate-500">{{ $getaranTerakhir ? 'SR (estimasi): ' . $getaranTerakhir->sumbu_z . ' | X: ' . $getaranTerakhir->sumbu_x . ' | Y: ' . $getaranTerakhir->sumbu_y : 'Belum ada data getaran' }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">TOTAL DETEKSI HARI INI</p>
                        <h3 id="getaran-count-text" class="text-2xl font-extrabold text-[#B45309] my-2">{{ $data_getaran->count() }}</h3>
                        <p class="text-xs text-amber-700 font-medium">Anomali Minor</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">WAKTU DETEKSI TERAKHIR</p>
                        <h3 class="text-lg font-extrabold text-[#EA580C] my-2 font-mono">{{ $getaranTerakhir->waktu_cek ?? '—' }}</h3>
                        <p class="text-xs text-slate-500">WIB</p>
                    </div>
                </div>

                <!-- Baris Grafik Batang & Riwayat Deteksi Getaran -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 text-sm">Grafik Aktivitas Getaran per Waktu</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-4">Estimasi SR berdasarkan sumbu Z sensor MPU6050</p>
                        <div class="h-52 w-full">
                            <canvas id="chartGetaranBar">
</canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 text-sm mb-3">Riwayat Deteksi Getaran</h3>
                        <div class="space-y-3">
                            @forelse($data_getaran->take(5) as $getar)
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-mono text-[11px] text-slate-500">{{ $getar->waktu_cek }}</span>
                                    <span class="px-2 py-0.5 rounded font-bold text-[9px] {{ $getar->status_getaran === 'Bahaya' ? 'bg-red-100 text-red-700' : ($getar->status_getaran === 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">{{ strtoupper($getar->status_getaran) }}</span>
                                </div>
                                <p class="text-xs font-semibold text-slate-700">SR (estimasi): {{ $getar->sumbu_z }} | X: {{ $getar->sumbu_x }} | Y: {{ $getar->sumbu_y }}</p>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada riwayat getaran.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Catatan Pengukuran -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-sm mb-1.5">Catatan Pengukuran</h3>
                    <p class="text-xs text-slate-500 pb-4 border-b border-slate-100">SR ditampilkan sebagai estimasi dari nilai sumbu Z agar konsisten dengan halaman publik. MPU6050 bukan seismograf dan angka ini bukan magnitudo resmi.</p>
                    <p class="text-[11px] font-bold text-[#EA580C] mt-3">Sensor MPU6050: {{ $sensorGetaranTerhubung ? 'Aktif' : 'Tidak aktif' }}</p>
                </div>
            </div>
