            <!-- ========================================== -->
            <!-- TAB 1: DASHBOARD                           -->
            <!-- ========================================== -->
            <div id="tab-dashboard" class="tab-content active space-y-5">

                <!-- 4 Kartu Statistik Atas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-300 p-4 flex items-center justify-between shadow-sm">
                        <div><p class="text-xs font-semibold text-slate-600">Gunung Dipantau</p><h3 class="text-3xl font-extrabold text-slate-900 my-1">01</h3><p class="text-[11px] font-semibold text-[#EA580C]">Gunung Prototipe</p></div>
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-xl"><i class="fa-solid fa-mountain"></i></div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-300 p-4 flex items-center justify-between shadow-sm">
                        <div><p class="text-xs font-semibold text-slate-600">Sensor Aktif</p><h3 id="dashboard-sensor-active-count" class="text-3xl font-extrabold text-slate-900 my-1">{{ $jumlahSensorAktif }}</h3><p class="text-[11px] text-slate-400">MQ-2 & Getaran</p></div>
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-xl"><i class="fa-solid fa-microchip"></i></div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-300 p-4 flex items-center justify-between shadow-sm">
                        <div>
                            <p class="text-xs font-semibold text-slate-600">Status Sistem</p>
                            <h3 id="dashboard-status" class="text-2xl font-extrabold {{ $statusUmum === 'BAHAYA' ? 'text-red-600' : ($statusUmum === 'WASPADA' ? 'text-amber-600' : 'text-emerald-600') }} my-1.5 uppercase">{{ $statusUmum }}</h3>
                            <p id="dashboard-status-description" class="text-[11px] font-semibold text-slate-700">{{ $statusUmum === 'BAHAYA' ? 'Bahaya terdeteksi' : ($statusUmum === 'WASPADA' ? 'Perlu perhatian' : 'Lingkungan stabil') }}</p>
                        </div>
                        <div id="dashboard-status-icon-box" class="w-10 h-10 rounded-xl {{ $statusUmum === 'BAHAYA' ? 'bg-red-50 text-red-500' : ($statusUmum === 'WASPADA' ? 'bg-amber-50 text-amber-500' : 'bg-emerald-50 text-emerald-500') }} flex items-center justify-center text-xl">
                            <i id="dashboard-status-icon" class="fa-solid {{ $statusUmum === 'AMAN' || $statusUmum === 'NORMAL' ? 'fa-shield-check' : 'fa-triangle-exclamation' }}"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-300 p-4 flex items-center justify-between shadow-sm">
                        <div><p class="text-xs font-semibold text-slate-600">Warga Terdaftar</p><h3 class="text-3xl font-extrabold text-slate-900 my-1">{{ $data_warga->count() }}</h3><p class="text-[11px] font-semibold text-emerald-600">Terhubung Telegram</p></div>
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-xl"><i class="fa-solid fa-users"></i></div>
                    </div>
                </div>

                <!-- Baris 2: Grafik & Status Sensor Terbaru -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-300 p-5 shadow-sm">
                        <div class="flex items-start justify-between mb-4">
                            <div><h3 class="font-bold text-slate-900 text-sm">Grafik Pemantauan Real-Time</h3><p class="text-[11px] text-slate-500 mt-0.5">Gas MQ-2 (ADC)</p></div>
                            <span class="bg-[#C2410C] text-white text-[10px] font-bold px-3 py-1 rounded-md flex items-center gap-1.5"><i class="fa-solid fa-rotate text-[9px] animate-spin"></i> Live Stream</span>
                        </div>
                        <div class="h-52 w-full"><canvas id="chartDashboard"></canvas></div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-300 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm mb-3">Status Sensor Terbaru</h3>
                            <div class="space-y-3">
                                <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-50/60">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[11px] font-semibold text-slate-600">Sensor Asap (MQ-2)</span>
                                        <span id="dashboard-asap-status" class="px-2 py-0.5 rounded {{ ($data_asap->first()->status_asap ?? '') == 'Bahaya' ? 'bg-red-100 text-red-700' : (($data_asap->first()->status_asap ?? '') == 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }} font-bold text-[10px]">{{ strtoupper($data_asap->first()->status_asap ?? 'AMAN') }}</span>
                                    </div>
                                    <div class="mt-2 flex items-baseline gap-1.5">
                                        <span id="dashboard-asap-value" class="text-2xl font-extrabold text-slate-900">{{ $data_asap->first()->nilai_ppm ?? '0' }}</span>
                                        <span class="text-xs font-semibold text-slate-500">ADC</span>
                                    </div>
                                </div>
                                <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-50/60">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[11px] font-semibold text-slate-600">Sensor Getaran Digital</span>
                                        <span id="dashboard-vibration-status" class="px-2 py-0.5 rounded {{ ($data_getaran->first()->status_getaran ?? '') == 'Bahaya' ? 'bg-red-100 text-red-700' : (($data_getaran->first()->status_getaran ?? '') == 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }} font-bold text-[10px]">{{ strtoupper($data_getaran->first()->status_getaran ?? 'AMAN') }}</span>
                                    </div>
                                    <div class="mt-2">
                                        <p id="dashboard-vibration-value" class="text-xl font-extrabold text-slate-900">{{ $data_getaran->first()->sumbu_z ?? '—' }} SR (estimasi)</p>
                                        <p id="dashboard-vibration-description" class="text-[11px] text-slate-500 mt-0.5">{{ ($data_getaran->first()->status_getaran ?? '') == 'Bahaya' ? '(Getaran Aktif)' : '(Tidak ada guncangan)' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-200 flex justify-between items-center text-[11px]">
                            <span class="text-slate-500">Pembaruan Terakhir:</span>
                            <span id="dashboard-last-update" class="font-bold text-[#EA580C]">{{ $data_asap->first()->waktu_cek ?? 'Belum ada data' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Baris 3: Informasi Gunung & Log Sistem -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-slate-300 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 text-sm mb-3">Informasi Gunung Dipantau</h3>
                        <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-50 mb-4"><p class="font-bold text-slate-900 text-sm">Gunung Prototipe</p><p class="text-[11px] text-slate-500 mt-0.5">Lokasi Prototipe</p></div>
                        <div class="divide-y divide-slate-200 text-xs space-y-2.5">
                            <div class="pt-1"><p class="text-[11px] text-slate-500">Status Pemantauan</p><p class="font-bold text-emerald-600 mt-0.5">Aktif 24/7 (Real-time IoT)</p></div>
                            <div class="pt-2.5"><p class="text-[11px] text-slate-500">Protokol Komunikasi</p><p class="font-bold text-slate-800 mt-0.5">Wi-Fi</p></div>
                            <div class="pt-2.5"><p class="text-[11px] text-slate-500">Server Pengolah</p><p class="font-bold text-slate-800 mt-0.5">Laravel</p></div>
                        </div>
                    </div>

                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-300 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="font-bold text-slate-900 text-sm">Aktivitas Sensor Terbaru (Log Sistem)</h3>
                                <button onclick="switchTab('riwayat', document.querySelectorAll('.nav-btn')[3])" class="text-[11px] font-bold text-[#EA580C] hover:underline cursor-pointer">Lihat Semua →</button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="text-[10px] font-bold text-slate-400 uppercase border-b border-slate-300">
                                        <tr>
                                            <th class="py-2.5">WAKTU</th>
                                            <th class="py-2.5">JENIS SENSOR</th>
                                            <th class="py-2.5">NILAI</th>
                                            <th class="py-2.5">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 text-slate-700">
                                        @foreach($data_asap->take(3) as $asap)
                                        <tr>
                                            <td class="py-3 font-mono text-[11px]">{{ $asap->waktu_cek }}</td>
                                            <td class="py-3 font-medium">Asap MQ-2</td>
                                            <td class="py-3 font-semibold">{{ $asap->nilai_ppm }} ADC</td>
                                            <td class="py-3">
                                                <span class="px-2 py-0.5 rounded {{ $asap->status_asap == 'Bahaya' ? 'bg-red-100 text-red-700' : ($asap->status_asap == 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }} font-bold text-[10px]">
                                                    {{ strtoupper($asap->status_asap) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @foreach($data_getaran->take(3) as $getar)
                                        <tr>
                                            <td class="py-3 font-mono text-[11px]">{{ $getar->waktu_cek }}</td>
                                            <td class="py-3 font-medium">Sensor Getaran</td>
                                            <td class="py-3 font-semibold">{{ $getar->sumbu_z }} SR (estimasi)</td>
                                            <td class="py-3">
                                                <span class="px-2 py-0.5 rounded {{ $getar->status_getaran == 'Bahaya' ? 'bg-red-100 text-red-700' : ($getar->status_getaran == 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }} font-bold text-[10px]">
                                                    {{ strtoupper($getar->status_getaran) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
