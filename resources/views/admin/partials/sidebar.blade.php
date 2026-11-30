        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0">
            <div class="space-y-6">
                <!-- Menu Navigasi -->
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">MENU UTAMA</p>
                    <nav class="space-y-1.5" id="sidebar-nav">
                        <button onclick="switchTab('dashboard', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#EA580C] text-white font-semibold text-xs shadow-sm transition text-left cursor-pointer">
                            <i class="fa-solid fa-chart-line w-4 text-center">
</i>
                            <span>Dashboard</span>
                        </button>
                        <button onclick="switchTab('gunung', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer">
                            <i class="fa-solid fa-mountain w-4 text-center text-slate-400">
</i>
                            <span>Monitoring Gunung</span>
                        </button>
                        <button onclick="switchTab('getaran', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer">
                            <i class="fa-solid fa-wave-square w-4 text-center text-slate-400">
</i>
                            <span>Monitoring Getaran</span>
                        </button>
                        <button onclick="switchTab('riwayat', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer">
                            <i class="fa-solid fa-clock-rotate-left w-4 text-center text-slate-400">
</i>
                            <span>Riwayat Monitoring</span>
                        </button>
                        <button onclick="switchTab('peringatan', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer">
                            <i class="fa-solid fa-triangle-exclamation w-4 text-center text-slate-400">
</i>
                            <span>Peringatan</span>
                        </button>
                    </nav>
                </div>

                <!-- Card Status Perangkat IoT -->
                <div class="border border-slate-300 rounded-2xl p-3.5 bg-white shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-microchip text-orange-600 text-xs">
</i>
                            <span class="text-[10px] font-bold text-slate-800 uppercase tracking-wide">STATUS PERANGKAT IoT</span>
                        </div>
                        <span id="sidebar-device-dot" class="w-2 h-2 rounded-full {{ $esp32Terhubung ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}">
</span>
                    </div>
                    <div class="divide-y divide-slate-200 text-[11px]">
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">ESP32 DevKit</span>
                            <span id="sidebar-device-status" class="font-bold {{ $esp32Terhubung ? 'text-emerald-600' : 'text-red-600' }}">{{ $esp32Terhubung ? 'TERHUBUNG' : 'TERPUTUS' }}</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">Sensor MQ-2 (Asap)</span>
                            <span id="sidebar-mq2-status" class="font-bold {{ $sensorAsapTerhubung ? 'text-emerald-600' : 'text-slate-500' }}">{{ $data_asap->isEmpty() ? 'Belum terdeteksi' : ($sensorAsapTerhubung ? 'Aktif' : 'Tidak aktif') }}</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">Sensor Getaran</span>
                            <span id="sidebar-vibration-status" class="font-bold {{ $sensorGetaranTerhubung ? 'text-emerald-600' : 'text-slate-500' }}">{{ $data_getaran->isEmpty() ? 'Belum terdeteksi' : ($sensorGetaranTerhubung ? 'Aktif' : 'Tidak aktif') }}</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">Buzzer Alarm</span>
                            <span id="sidebar-buzzer" class="font-bold {{ $buzzerAktif ? 'text-red-600' : 'text-emerald-600' }}">{{ $buzzerAktif ? 'ON (AKTIF)' : 'OFF' }}</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">LED Indikator</span>
                            <span id="sidebar-led" class="font-bold {{ $statusUmum === 'BAHAYA' ? 'text-red-600' : ($statusUmum === 'WASPADA' ? 'text-amber-600' : 'text-emerald-600') }}">{{ $statusUmum === 'BAHAYA' ? 'BAHAYA (MERAH)' : ($statusUmum === 'WASPADA' ? 'WASPADA (KUNING)' : 'NORMAL (HIJAU)') }}</span>
                        </div>
                        <div class="pt-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">OLED I2C (0.96")</span>
                            <span class="font-bold text-slate-500">Tidak tersedia</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Sidebar -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                <img src="{{ asset('images/banner-jti.svg') }}" alt="Logo Jurusan Teknologi Informasi" class="h-7 w-auto max-w-[150px] object-contain">
                <span class="text-[10px] font-bold text-slate-500 tracking-wider uppercase">VOLCANO</span>
            </div>
        </aside>
