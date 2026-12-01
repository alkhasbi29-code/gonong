            <!-- ========================================== -->
            <!-- TAB 5: PERINGATAN                          -->
            <!-- Jumlah Normal, Waspada, dan Bahaya dihitung dari koleksi database. -->
            <!-- ========================================== -->
            <div id="tab-peringatan" class="tab-content space-y-6">

                <!-- 3 Kartu Tingkat Peringatan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Tingkat 1: AMAN -->
                    <div class="relative bg-[#ECFDF5] border border-emerald-400 rounded-2xl p-6 shadow-sm overflow-hidden">
                        <span class="absolute top-0 right-0 bg-[#059669] text-white text-[9px] font-bold px-3 py-1 rounded-bl-xl uppercase">TINGKAT 1</span>
                        <div class="w-10 h-10 rounded-xl bg-emerald-200/70 text-[#059669] flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid fa-shield-check">
</i>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#059669]">AMAN <span class="text-sm">({{ $data_asap->where('status_asap', 'Aman')->count() + $data_getaran->where('status_getaran', 'Normal')->count() }})</span>
</h3>
                        <p class="text-xs font-semibold text-slate-600 mt-0.5">Kondisi Aman / Stabil</p>
                        <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                            Gas &lt; 800 ADC DAN getaran &lt; 1,5 SR. Buzzer mati dan indikator LED hijau.
                        </p>
                    </div>

                    <!-- Tingkat 2: WASPADA -->
                    <div class="relative bg-[#FEFCE8] border border-amber-400 rounded-2xl p-6 shadow-sm overflow-hidden">
                        <span class="absolute top-0 right-0 bg-[#B45309] text-white text-[9px] font-bold px-3 py-1 rounded-bl-xl uppercase">TINGKAT 2</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-200/70 text-[#B45309] flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid fa-triangle-exclamation">
</i>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#B45309]">WASPADA <span class="text-sm">({{ $jumlahWaspada }})</span>
</h3>
                        <p class="text-xs font-semibold text-slate-600 mt-0.5">Perlu Perhatian</p>
                        <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                            Gas 800–&lt;1500 ADC ATAU getaran 1,5–2,9 SR. Sistem memberi peringatan dini kepada warga dan admin.
                        </p>
                    </div>

                    <!-- Tingkat 3: BAHAYA -->
                    <div class="relative bg-[#FEF2F2] border border-red-400 rounded-2xl p-6 shadow-sm overflow-hidden">
                        <span class="absolute top-0 right-0 bg-[#DC2626] text-white text-[9px] font-bold px-3 py-1 rounded-bl-xl uppercase">TINGKAT 3</span>
                        <div class="w-10 h-10 rounded-xl bg-red-200/70 text-[#DC2626] flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid fa-triangle-exclamation">
</i>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#DC2626]">BAHAYA <span class="text-sm">({{ $jumlahBahaya }})</span>
</h3>
                        <p class="text-xs font-semibold text-slate-600 mt-0.5">Kondisi Darurat / Evakuasi</p>
                        <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                            Gas ≥ 1500 ADC ATAU getaran ≥ 3,0 SR. Buzzer aktif, LED merah, dan notifikasi dikirim otomatis.
                        </p>
                    </div>
                </div>

                <!-- Riwayat Insiden & Peringatan Sistem -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-sm mb-4">Riwayat Insiden & Peringatan Sistem</h3>
                    <div id="incident-box" class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-start gap-3.5 transition-theme">
                        <div id="incident-icon-box" class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i id="incident-icon" class="fa-solid fa-check">
</i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span id="incident-title" class="font-bold text-slate-900 text-xs">{{ $statusUmum === 'BAHAYA' ? 'Peringatan Bahaya Terdeteksi' : ($statusUmum === 'WASPADA' ? 'Sistem dalam Status Waspada' : 'Sistem Berjalan Normal') }}</span>
                                <span id="incident-badge" class="px-2 py-0.5 rounded font-bold text-[9px] {{ $statusUmum === 'BAHAYA' ? 'bg-red-100 text-red-700' : ($statusUmum === 'WASPADA' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }}">{{ $statusUmum }}</span>
                            </div>
                            <p id="incident-desc" class="text-xs text-slate-500 mt-1">{{ $jumlahPeringatan > 0 ? "Terdapat {$jumlahPeringatan} catatan sensor berstatus Waspada atau Bahaya." : "Tidak ada catatan Waspada atau Bahaya pada data yang tersimpan." }}</p>
                            <p class="text-[10px] text-slate-400 font-mono mt-1.5">{{ $asapTerakhir->waktu_cek ?? $getaranTerakhir->waktu_cek ?? 'Belum ada waktu data' }}</p>
                        </div>
                    </div>
                </div>

            </div>
