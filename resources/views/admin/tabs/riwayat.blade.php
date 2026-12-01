            <!-- ========================================== -->
            <!-- TAB 4: RIWAYAT MONITORING                  -->
            <!-- ========================================== -->
            <div id="tab-riwayat" class="tab-content space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Riwayat Pembacaan Sensor</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Log historis lengkap pembacaan sensor Asap MQ-2 dan Getaran Digital dari database.</p>
                </div>

                <!-- Filter & Ekspor Data -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-xs mb-3">Filter & Ekspor Data</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Kata kunci</label>
                            <input type="text" id="filter-search" onkeyup="filterTable()" placeholder="Cari keterangan atau nilai..." class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Jenis sensor</label>
                            <select id="filter-sensor" onchange="filterTable()" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-orange-500 bg-white">
                                <option value="ALL">Semua Jenis Sensor</option>
                                <option value="Asap MQ-2">Asap MQ-2</option>
                                <option value="Getaran Digital">Getaran Digital</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Status</label>
                            <select id="filter-status" onchange="filterTable()" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-orange-500 bg-white">
                                <option value="ALL">Semua Status</option>
                                <option value="AMAN">AMAN</option>
                                <option value="NORMAL">NORMAL</option>
                                <option value="WASPADA">WASPADA</option>
                                <option value="BAHAYA">BAHAYA</option>
                            </select>
                        </div>
                        <div>
                            <button onclick="exportCSV()" class="w-full bg-[#C2410C] hover:bg-orange-800 text-white font-bold text-xs py-2 px-4 rounded-lg transition flex items-center justify-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-download"></i> Ekspor CSV
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Riwayat -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-slate-900 text-sm">Data Riwayat Monitoring</h3>
                        <span class="text-[11px] text-slate-500">Menampilkan data tersimpan</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs" id="history-table">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase border-y border-slate-200">
                                <tr>
                                    <th class="py-3 px-3">NO</th>
                                    <th class="py-3 px-3">TANGGAL</th>
                                    <th class="py-3 px-3">WAKTU</th>
                                    <th class="py-3 px-3">JENIS SENSOR</th>
                                    <th class="py-3 px-3">NILAI PEMBACAAN</th>
                                    <th class="py-3 px-3">STATUS</th>
                                    <th class="py-3 px-3">KETERANGAN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @php $nomorRiwayat = 1; @endphp
                                @foreach($data_asap as $asap)
                                <tr class="log-row" data-sensor="Asap MQ-2" data-status="{{ strtoupper($asap->status_asap) }}">
                                    <td class="py-3 px-3 font-mono">{{ $nomorRiwayat++ }}</td>
                                    <td class="py-3 px-3">{{ \Carbon\Carbon::parse($asap->waktu_cek)->format('d/m/Y') }}</td>
                                    <td class="py-3 px-3 font-mono">{{ \Carbon\Carbon::parse($asap->waktu_cek)->format('H:i:s') }}</td>
                                    <td class="py-3 px-3 font-medium">Asap MQ-2</td>
                                    <td class="py-3 px-3 font-semibold">{{ $asap->nilai_ppm }} ADC</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $asap->status_asap === 'Bahaya' ? 'bg-red-100 text-red-700' : ($asap->status_asap === 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">{{ strtoupper($asap->status_asap) }}</span>
                                    </td>
                                    <td class="py-3 px-3">Pembacaan sensor asap</td>
                                </tr>
                                @endforeach
                                @foreach($data_getaran as $getar)
                                <tr class="log-row" data-sensor="Getaran Digital" data-status="{{ strtoupper($getar->status_getaran) }}">
                                    <td class="py-3 px-3 font-mono">{{ $nomorRiwayat++ }}</td>
                                    <td class="py-3 px-3">{{ \Carbon\Carbon::parse($getar->waktu_cek)->format('d/m/Y') }}</td>
                                    <td class="py-3 px-3 font-mono">{{ \Carbon\Carbon::parse($getar->waktu_cek)->format('H:i:s') }}</td>
                                    <td class="py-3 px-3 font-medium">Getaran Digital</td>
                                    <td class="py-3 px-3 font-semibold">X: {{ $getar->sumbu_x }} | Y: {{ $getar->sumbu_y }} | Z: {{ $getar->sumbu_z }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $getar->status_getaran === 'Bahaya' ? 'bg-red-100 text-red-700' : ($getar->status_getaran === 'Waspada' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">{{ strtoupper($getar->status_getaran) }}</span>
                                    </td>
                                    <td class="py-3 px-3">Pembacaan sensor getaran</td>
                                </tr>
                                @endforeach
                                @if($data_asap->isEmpty() && $data_getaran->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-slate-400">Belum ada riwayat monitoring.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-between items-center mt-4 pt-3 border-t border-slate-100 text-xs">
                        <span class="text-slate-500">Total {{ $data_asap->count() + $data_getaran->count() }} data sensor</span>
                        <div class="flex gap-1">
                            <button class="px-2.5 py-1 rounded border border-slate-200 text-slate-400">Prev</button>
                            <button class="px-2.5 py-1 rounded bg-[#EA580C] text-white font-bold">1</button>
                            <button class="px-2.5 py-1 rounded border border-slate-200 text-slate-400">Next</button>
                        </div>
                    </div>
                </div>
            </div>
