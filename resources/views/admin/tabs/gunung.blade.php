            <!-- ========================================== -->
            <!-- TAB 2: MONITORING GUNUNG                   -->
            <!-- ========================================== -->
            <div id="tab-gunung" class="tab-content space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Monitoring Gunung Prototipe</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Halaman detail khusus pemantauan satu unit gunung api dengan perangkat keras ESP32 dan sensor MQ-2.</p>
                </div>

                <!-- Bar Info Unit -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-2 md:grid-cols-4 gap-4 shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">UNIT AKTIF</p>
                        <p class="text-sm font-extrabold text-slate-900 mt-1">Gunung</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">LOKASI PEMANTAUAN</p>
                        <p class="text-sm font-extrabold text-slate-900 mt-1">Wilayah Prototipe IoT</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">MIKROKONTROLER</p>
                        <p class="text-sm font-extrabold text-[#EA580C] mt-1">ESP32 DevKit</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">SENSOR ASAP</p>
                        <p class="text-sm font-extrabold text-slate-900 mt-1">MQ-2 Gas / Asap</p>
                    </div>
                </div>

                <!-- Grid Sensor MQ-2 & Perangkat Aktuator -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm">Sensor Asap MQ-2 (Gas & Partikulat)</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Memantau tingkat kepekatan gas dan asap vulkanik secara kontinyu</p>
                                </div>
                                <span id="gunung-mq2-badge" class="px-2.5 py-0.5 rounded font-bold text-[10px] {{ $statusAsap === 'Bahaya' ? 'bg-red-100 text-red-700' : ($statusAsap === 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">{{ strtoupper($statusAsap) }}</span>
                            </div>
                            <div class="my-5">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">KADAR ASAP TERUKUR</p>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <span id="gunung-mq2-val" class="text-5xl font-black text-[#EA580C]">{{ $asapTerakhir->nilai_ppm ?? '—' }}</span>
                                    <span class="text-sm font-bold text-slate-500">ADC</span>
                                </div>
                                <p id="gunung-mq2-time" class="text-[11px] text-slate-400 mt-1">Update terakhir: {{ $asapTerakhir->waktu_cek ?? 'Belum ada data' }}</p>
                            </div>
                        </div>

                        <!-- 3 Box Ambang Batas -->
                        <div class="grid grid-cols-3 gap-3 pt-2">
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-emerald-600 uppercase">AMAN</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">&lt; 800 ADC</p>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-amber-600 uppercase">WASPADA</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">800–&lt; 1500 ADC</p>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-red-600 uppercase">BAHAYA</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">≥ 1500 ADC</p>
                            </div>
                        </div>
                    </div>

                    <!-- Perangkat & Aktuator -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 text-sm mb-4">Perangkat & Aktuator</h3>
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">ESP32 DevKit</span>
                                <span id="gunung-device-status" class="font-bold {{ $esp32Terhubung ? 'text-emerald-600' : 'text-red-600' }}">{{ $esp32Terhubung ? 'Terhubung' : 'Terputus' }}</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">Sensor MQ-2</span>
                                <span id="gunung-mq2-status" class="font-bold {{ $sensorAsapTerhubung ? 'text-emerald-600' : 'text-slate-500' }}">{{ $data_asap->isEmpty() ? 'Belum terdeteksi' : ($sensorAsapTerhubung ? 'Aktif' : 'Tidak aktif') }}</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">Sensor Getaran</span>
                                <span id="gunung-vibration-status" class="font-bold {{ $sensorGetaranTerhubung ? 'text-emerald-600' : 'text-slate-500' }}">{{ $data_getaran->isEmpty() ? 'Belum terdeteksi' : ($sensorGetaranTerhubung ? 'Aktif' : 'Tidak aktif') }}</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">OLED I2C 0.96"</span>
                                <span class="font-bold text-slate-500">Tidak tersedia</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">Buzzer</span>
                                <span id="gunung-buzzer" class="font-bold {{ $buzzerAktif ? 'text-red-600' : 'text-emerald-600' }}">{{ $buzzerAktif ? 'AKTIF / MENYALA' : 'MATI / STANDBY' }}</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">LED Indikator</span>
                                <span id="gunung-led" class="font-bold {{ $statusUmum === 'BAHAYA' ? 'text-red-600' : ($statusUmum === 'WASPADA' ? 'text-amber-600' : 'text-emerald-600') }}">{{ $statusUmum === 'BAHAYA' ? 'Merah' : ($statusUmum === 'WASPADA' ? 'Kuning' : 'Hijau') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tren Pembacaan Asap MQ-2 -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-sm">Tren Pembacaan Asap MQ-2</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5 mb-3">Data pembacaan sensor yang tersimpan di database</p>
                    <p class="text-[10px] font-bold text-[#EA580C] mb-1">MQ-2 (ADC)</p>
                    <div class="h-48 w-full">
                        <canvas id="chartGunungTab">
</canvas>
                    </div>
                </div>
            </div>
