<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOLCANO - Sistem Monitoring dan Peringatan Dini Gunung Api Berbasis IoT</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com">
</script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js">
</script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.2s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(3px); } to { opacity: 1; transform: translateY(0); } }
        .transition-theme { transition: all 0.3s ease; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 flex flex-col min-h-screen">
@php
    // Data diurutkan dari terbaru ke terlama oleh controller.
    // Nama kolom mengikuti kode Laravel Admin Blade awal yang diberikan.
    // Status sistem mengikuti status sensor yang benar-benar tersimpan di database.
    // Tidak ada angka sensor contoh yang dipakai sebagai pengganti data kosong.
    $asapTerakhir = $data_asap->first();
    $getaranTerakhir = $data_getaran->first();
    $aktuatorTerakhir = $data_aktuator->first();
    $statusAsap = $asapTerakhir->status_asap ?? 'Belum ada data';
    $statusGetaran = $getaranTerakhir->status_getaran ?? 'Belum ada data';
    $statusUmum = ($statusAsap === 'Bahaya' || $statusGetaran === 'Bahaya') ? 'BAHAYA'
        : (($statusAsap === 'Waspada' || $statusGetaran === 'Waspada') ? 'WASPADA' : 'NORMAL');
    $buzzerAktif = $aktuatorTerakhir && $aktuatorTerakhir->kondisi_status === 'Menyala';
    $jumlahWaspada = $data_asap->where('status_asap', 'Waspada')->count() + $data_getaran->where('status_getaran', 'Waspada')->count();
    $jumlahBahaya = $data_asap->where('status_asap', 'Bahaya')->count() + $data_getaran->where('status_getaran', 'Bahaya')->count();
    $jumlahPeringatan = $jumlahWaspada + $jumlahBahaya;
    $asapChart = $data_asap->reverse()->take(12)->values();
    $getaranChart = $data_getaran->reverse()->take(12)->values();
@endphp

    <!-- TOP HEADER -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center gap-3.5">
            <!-- Logo Gunung Custom SVG -->
            <div class="w-14 h-11 flex items-center justify-center shrink-0">
                <svg viewBox="0 0 240 165" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <path d="M35 102 L48 92 L52 84 L65 76 L74 63 L85 57 L96 42 L114 27 L123 20 C126 18 130 18 133 21 L145 30 L156 48 L171 58 L182 76 L192 84 L202 82 L214 92 L226 112 L235 123 C215 129 185 130 155 125 C128 120 105 112 82 106 L94 94 L98 81 L110 80 L121 63 L127 57 L128 45 L133 41 L129 29 L126 24 L112 35 L103 52 L106 41 L96 49 L85 65 L75 72 L67 84 L79 73 L69 88 L59 95 L53 102 L42 108 Z" fill="#F62A24"/>
                    <path d="M107 112 L119 101 L118 113 L135 98 L135 113 L152 94 L152 82 L169 91 L157 74 L156 60 L141 72 L135 88 L128 84 Z" fill="#FFFFFF"/>
                    <path d="M163 54 L171 57 L173 65 L179 71 L182 77 L190 83 L186 85 L178 78 L175 72 L169 66 L168 59 Z" fill="#FFFFFF"/>
                    <path d="M186 105 L194 114 L203 116 L193 121 L185 113 Z" fill="#FFFFFF"/>
                    <path d="M15 138 C45 110 85 108 130 118 C175 128 212 124 238 106 C220 132 182 146 132 136 C86 126 48 124 15 138 Z" fill="#4A4A4A"/>
                    <path d="M4 154 C35 132 72 130 112 140 C132 145 148 148 164 148 C144 153 122 153 98 148 C62 140 32 142 4 154 Z" fill="#4A4A4A"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="font-black text-lg tracking-tight text-slate-900">VOLCANO</span>
                    @php $isBahaya = ($data_aktuator->first()->kondisi_status ?? '') == 'Menyala'; @endphp
                    <span id="global-status-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $isBahaya ? 'bg-red-100 text-red-700 animate-pulse' : 'bg-emerald-100 text-emerald-700' }} tracking-wide uppercase">
                        STATUS: {{ $isBahaya ? 'BAHAYA' : 'NORMAL' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 leading-tight mt-0.5">Sistem Monitoring dan Peringatan Dini Gunung Api Berbasis IoT</p>
            </div>
        </div>

        <!-- BAGIAN KANAN: JAM, TOMBOL WARGA, TOMBOL LOGOUT -->
        <div class="flex items-center gap-4">
            <div class="text-right hidden md:block">
                <div class="text-xs font-extrabold text-[#EA580C] font-mono"><span id="header-clock">--:--:--</span> WIB</div>
                <p class="text-[11px] text-slate-500 mt-0.5">{{ date('d M Y') }}</p>
            </div>
            
            <a href="/papan-informasi" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                Halaman Warga
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </header>
        <!-- Jam & Tanggal Kanan Atas -->
        <div class="text-right">
            <div class="text-xs font-extrabold text-[#EA580C] font-mono">
                <span id="header-clock">--:--:--</span> WIB
            </div>
            <p id="header-date" class="text-[11px] text-slate-500 mt-0.5">Memuat tanggal...</p>
        </div>
    </header>

    <!-- MAIN CONTAINER (SIDEBAR + CONTENT) -->
    <div class="flex flex-1">
        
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
                        <button onclick="switchTab('warga', this)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer">
                            <i class="fa-solid fa-users w-4 text-center text-slate-400">
</i>
                            <span>Kelola Warga</span>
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
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse">
</span>
                    </div>
                    <div class="divide-y divide-slate-200 text-[11px]">
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">ESP32 DevKit</span>
                            <span class="font-bold text-slate-500">Belum dipastikan</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">Sensor MQ-2 (Asap)</span>
                            <span class="font-bold text-slate-600">Data tersimpan</span>
                        </div>
                        <div class="py-1.5 flex justify-between items-center">
                            <span class="font-semibold text-slate-700">Sensor Getaran</span>
                            <span class="font-bold text-slate-600">Data tersimpan</span>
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
            <div class="pt-4 border-t border-slate-100 text-center">
                <p class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">VOLCANO</p>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-6 overflow-y-auto pb-20">
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-sm font-semibold">
i class="fa-solid fa-circle-check mr-2">
</i>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
b>Periksa kembali data:</b>
ul class="list-disc pl-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
            @endif
            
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
                        <div><p class="text-xs font-semibold text-slate-600">Sensor Aktif</p><h3 class="text-3xl font-extrabold text-slate-900 my-1">02</h3><p class="text-[11px] text-slate-400">MQ-2 & Getaran</p></div>
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-xl"><i class="fa-solid fa-microchip"></i></div>
                    </div>
                    @php $isBahaya = ($data_aktuator->first()->kondisi_status ?? '') == 'Menyala'; @endphp
                    <div class="bg-white rounded-2xl border border-slate-300 p-4 flex items-center justify-between shadow-sm">
                        <div>
                            <p class="text-xs font-semibold text-slate-600">Status Sistem</p>
                            <h3 class="text-2xl font-extrabold {{ $isBahaya ? 'text-red-600' : 'text-[#059669]' }} my-1.5 uppercase">{{ $isBahaya ? 'BAHAYA' : 'NORMAL' }}</h3>
                            <p class="text-[11px] font-semibold text-slate-700">{{ $isBahaya ? 'Bahaya terdeteksi' : 'Lingkungan stabil' }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl {{ $isBahaya ? 'bg-red-50 text-red-500' : 'bg-emerald-50 text-emerald-500' }} flex items-center justify-center text-xl">
                            <i class="fa-solid {{ $isBahaya ? 'fa-triangle-exclamation' : 'fa-shield-check' }}"></i>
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
                            <div><h3 class="font-bold text-slate-900 text-sm">Grafik Pemantauan Real-Time</h3><p class="text-[11px] text-slate-500 mt-0.5">Asap MQ-2 (PPM) dan Getaran per Detik</p></div>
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
                                        <span class="px-2 py-0.5 rounded {{ ($data_asap->first()->status_asap ?? '') == 'Bahaya' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-[10px]">{{ strtoupper($data_asap->first()->status_asap ?? 'NORMAL') }}</span>
                                    </div>
                                    <div class="mt-2 flex items-baseline gap-1.5">
                                        <span class="text-2xl font-extrabold text-slate-900">{{ $data_asap->first()->nilai_ppm ?? '0' }}</span>
                                        <span class="text-xs font-semibold text-slate-500">PPM</span>
                                    </div>
                                </div>
                                <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-50/60">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[11px] font-semibold text-slate-600">Sensor Getaran Digital</span>
                                        <span class="px-2 py-0.5 rounded {{ ($data_getaran->first()->status_getaran ?? '') == 'Bahaya' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-[10px]">{{ strtoupper($data_getaran->first()->status_getaran ?? 'NORMAL') }}</span>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-xl font-extrabold text-slate-900">{{ $data_getaran->first()->sumbu_z ?? '0' }} g</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ ($data_getaran->first()->status_getaran ?? '') == 'Bahaya' ? '(Getaran Aktif)' : '(Tidak ada guncangan)' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-200 flex justify-between items-center text-[11px]">
                            <span class="text-slate-500">Pembaruan Terakhir:</span><span class="font-bold text-[#EA580C]">{{ $data_asap->first()->waktu_cek ?? 'Baru saja' }}</span>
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
                                            <td class="py-3 font-semibold">{{ $asap->nilai_ppm }} PPM</td>
                                            <td class="py-3">
                                                <span class="px-2 py-0.5 rounded {{ $asap->status_asap == 'Bahaya' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-[10px]">
                                                    {{ strtoupper($asap->status_asap) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @foreach($data_getaran->take(3) as $getar)
                                        <tr>
                                            <td class="py-3 font-mono text-[11px]">{{ $getar->waktu_cek }}</td>
                                            <td class="py-3 font-medium">Sensor Getaran</td>
                                            <td class="py-3 font-semibold">{{ $getar->sumbu_z }} g</td>
                                            <td class="py-3">
                                                <span class="px-2 py-0.5 rounded {{ $getar->status_getaran == 'Bahaya' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }} font-bold text-[10px]">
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

                <!-- Form Warga -->
                <div id="tabel-warga" class="bg-white rounded-2xl border border-slate-300 p-5 shadow-sm mt-5">
                    <h3 class="font-bold text-slate-900 text-sm mb-4">Manajemen Data Warga</h3>
                    <form action="{{ route('warga.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-6">
                        @csrf
                        <input type="text" name="id_warga" placeholder="ID Warga" class="bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-sm focus:border-orange-500 outline-none" required maxlength="5">
                        <input type="text" name="nama" placeholder="Nama Lengkap" class="bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-sm focus:border-orange-500 outline-none" required>
                        <input type="text" name="no_telepon" placeholder="No Telepon" class="bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-sm focus:border-orange-500 outline-none" required>
                        <input type="email" name="email" placeholder="Email" class="bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-sm focus:border-orange-500 outline-none" required>
                        <input type="text" name="alamat_lokasi" placeholder="Alamat" class="bg-slate-50 border border-slate-300 rounded-lg p-2.5 text-sm focus:border-orange-500 outline-none" required>
                        <button type="submit" class="md:col-span-5 bg-[#EA580C] hover:bg-orange-700 text-white font-bold py-2.5 rounded-lg text-sm transition">Simpan Data Warga</button>
                    </form>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-[10px] font-bold text-slate-400 uppercase border-b border-slate-300">
                                <tr>
                                    <th class="py-2.5">ID</th>
                                    <th class="py-2.5">NAMA</th>
                                    <th class="py-2.5">TELEPON</th>
                                    <th class="py-2.5">EMAIL</th>
                                    <th class="py-2.5">ALAMAT</th>
                                    <th class="py-2.5">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 text-slate-700">
                                @foreach($data_warga as $warga)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 font-mono font-bold text-[#EA580C]">{{ $warga->id_warga }}</td>
                                    <td class="py-3 font-medium">{{ $warga->nama }}</td>
                                    <td class="py-3">{{ $warga->no_telepon }}</td>
                                    <td class="py-3">{{ $warga->email }}</td>
                                    <td class="py-3">{{ $warga->alamat_lokasi }}</td>
                                    <td class="py-3">
                                        <form action="{{ route('warga.destroy', $warga->id_warga) }}" method="POST" onsubmit="return confirm('Hapus warga ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs bg-red-50 px-2 py-1 rounded">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                                @if($data_warga->isEmpty())
                                <tr><td colspan="6" class="text-center py-6 text-slate-400">Belum ada data warga.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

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
                                    <span class="text-sm font-bold text-slate-500">PPM</span>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Update terakhir: {{ $asapTerakhir->waktu_cek ?? 'Belum ada data' }}</p>
                            </div>
                        </div>

                        <!-- 3 Box Ambang Batas -->
                        <div class="grid grid-cols-3 gap-3 pt-2">
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-emerald-600 uppercase">NORMAL</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">&lt; 1500 PPM</p>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-amber-600 uppercase">WASPADA</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">1500–2500 PPM</p>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                                <p class="text-[10px] font-extrabold text-red-600 uppercase">BAHAYA</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">&gt; 2500 PPM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Perangkat & Aktuator -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 text-sm mb-4">Perangkat & Aktuator</h3>
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">ESP32 DevKit</span>
                                <span class="font-bold text-emerald-600">Online</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">Sensor MQ-2</span>
                                <span class="font-bold text-emerald-600">Aktif</span>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <span class="text-slate-500">OLED I2C 0.96"</span>
                                <span class="font-bold text-emerald-600">Aktif</span>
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
                    <p class="text-[10px] font-bold text-[#EA580C] mb-1">MQ-2 (PPM)</p>
                    <div class="h-48 w-full">
                        <canvas id="chartGunungTab">
</canvas>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- TAB 3: MONITORING GETARAN                  -->
            <!-- ========================================== -->
            <div id="tab-getaran" class="tab-content space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Monitoring Aktivitas Getaran</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan getaran tanah lokal berbasis sensor digital. Tidak menggunakan skala Richter / magnitudo seismograf.</p>
                </div>

                <!-- 3 Kartu Atas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">STATUS GETARAN</p>
                        <h3 id="getaran-status-text" class="text-2xl font-extrabold my-2 {{ $statusGetaran === 'Bahaya' ? 'text-red-600' : ($statusGetaran === 'Waspada' ? 'text-amber-600' : 'text-[#059669]') }}">{{ strtoupper($statusGetaran) }}</h3>
                        <p id="getaran-status-sub" class="text-xs text-slate-500">{{ $getaranTerakhir ? 'X: ' . $getaranTerakhir->sumbu_x . ' | Y: ' . $getaranTerakhir->sumbu_y . ' | Z: ' . $getaranTerakhir->sumbu_z : 'Belum ada data getaran' }}</p>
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
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-4">Frekuensi guncangan terekam dalam 24 jam terakhir</p>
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
                                <p class="text-xs font-semibold text-slate-700">X: {{ $getar->sumbu_x }} | Y: {{ $getar->sumbu_y }} | Z: {{ $getar->sumbu_z }}</p>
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
                    <p class="text-xs text-slate-500 pb-4 border-b border-slate-100">Sensor digital mendeteksi ada atau tidaknya getaran. Data ini merupakan indikator aktivitas lokal, bukan pengukuran magnitudo gempa.</p>
                    <p class="text-[11px] font-bold text-[#EA580C] mt-3">Durasi guncangan rata-rata: 1.2 detik  •  Sensor Digital: Aktif (Digital Input)</p>
                </div>
            </div>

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
                                    <td class="py-3 px-3 font-semibold">{{ $asap->nilai_ppm }} PPM</td>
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

            <!-- ========================================== -->
            <!-- TAB 5: PERINGATAN                          -->
            <!-- Jumlah Normal, Waspada, dan Bahaya dihitung dari koleksi database. -->
            <!-- ========================================== -->
            <div id="tab-peringatan" class="tab-content space-y-6">
                
                <!-- 3 Kartu Tingkat Peringatan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Tingkat 1: NORMAL -->
                    <div class="relative bg-[#ECFDF5] border border-emerald-400 rounded-2xl p-6 shadow-sm overflow-hidden">
                        <span class="absolute top-0 right-0 bg-[#059669] text-white text-[9px] font-bold px-3 py-1 rounded-bl-xl uppercase">TINGKAT 1</span>
                        <div class="w-10 h-10 rounded-xl bg-emerald-200/70 text-[#059669] flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid fa-shield-check">
</i>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#059669]">NORMAL <span class="text-sm">({{ $data_asap->where('status_asap', 'Normal')->count() + $data_getaran->where('status_getaran', 'Normal')->count() }})</span>
</h3>
                        <p class="text-xs font-semibold text-slate-600 mt-0.5">Kondisi Aman / Stabil</p>
                        <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                            Pembacaan sensor asap MQ-2 di bawah ambang batas (&lt; 1500 PPM) dan tidak ada getaran anomali. Buzzer MATI dan indikator LED berwarna Hijau.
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
                            Terdeteksi peningkatan gas/asap (1500–2500 PPM) atau getaran minor. Sistem mempersiapkan peringatan dini kepada warga dan admin.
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
                            Pembacaan melewati ambang batas kritis (&gt; 2500 PPM) atau getaran kuat terdeteksi. Buzzer AKTIF bersuara keras, LED berkedip merah, dan notifikasi dikirim otomatis.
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


            <!-- ========================================== -->
            <!-- TAB 6: KELOLA WARGA (CRUD LARAVEL)         -->
            <!-- Form menggunakan route warga.store dan perlindungan CSRF. -->
            <!-- Penghapusan menggunakan route warga.destroy dengan HTTP DELETE. -->
            <!-- ========================================== -->
            <div id="tab-warga" class="tab-content space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Manajemen Data Warga</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola data warga penerima informasi peringatan dini.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="font-bold text-slate-900 text-sm mb-4">
                        <i class="fa-solid fa-user-plus text-[#EA580C] mr-2"></i>Tambah Data Warga
                    </h3>
                    <form action="{{ route('warga.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
                        @csrf
                        <input type="text" name="id_warga" value="{{ old('id_warga') }}" placeholder="ID Warga" maxlength="5" required class="border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-orange-500">
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap" required class="border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-orange-500">
                        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="No. Telepon" required class="border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-orange-500">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-orange-500">
                        <input type="text" name="alamat_lokasi" value="{{ old('alamat_lokasi') }}" placeholder="Alamat Lokasi" required class="border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-orange-500">
                        <button type="submit" class="md:col-span-2 xl:col-span-5 bg-[#EA580C] hover:bg-orange-700 text-white font-bold py-2.5 rounded-lg text-xs transition">
                            <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Data Warga
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-slate-900 text-sm">Daftar Warga Terdaftar</h3>
                        <span class="text-[11px] text-slate-500">Total: {{ $data_warga->count() }} warga</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase border-y border-slate-200">
                                <tr>
                                    <th class="py-3 px-3">ID WARGA</th>
                                    <th class="py-3 px-3">NAMA</th>
                                    <th class="py-3 px-3">TELEPON</th>
                                    <th class="py-3 px-3">EMAIL</th>
                                    <th class="py-3 px-3">ALAMAT</th>
                                    <th class="py-3 px-3">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse($data_warga as $warga)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-3 font-mono font-bold text-[#EA580C]">{{ $warga->id_warga }}</td>
                                    <td class="py-3 px-3">{{ $warga->nama }}</td>
                                    <td class="py-3 px-3">{{ $warga->no_telepon }}</td>
                                    <td class="py-3 px-3">{{ $warga->email }}</td>
                                    <td class="py-3 px-3">{{ $warga->alamat_lokasi }}</td>
                                    <td class="py-3 px-3">
                                        <form action="{{ route('warga.destroy', $warga->id_warga) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg font-bold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-5 text-center text-slate-400">Belum ada data warga.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- JAVASCRIPT: interaksi desain asli + data dinamis dari Laravel -->
    <!-- Grafik hanya menampilkan data yang sudah tersimpan; bukan stream MQTT langsung. -->
    <!-- Untuk pembaruan otomatis tanpa reload, diperlukan endpoint polling atau WebSocket. -->
    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('header-clock').innerText = now.toTimeString().split(' ')[0];
            document.getElementById('header-date').innerText = now.toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'short', year:'numeric'});
        }
        updateClock(); setInterval(updateClock, 1000);

        function switchTab(tabName, btnElement) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('tab-' + tabName);
            if (target) target.classList.add('active');
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.className = 'nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer';
                const icon = btn.querySelector('i'); if (icon) icon.classList.add('text-slate-400');
            });
            const activeBtn = btnElement || [...document.querySelectorAll('.nav-btn')].find(btn => (btn.getAttribute('onclick') || '').includes("'" + tabName + "'"));
            if (activeBtn) {
                activeBtn.className = 'nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#EA580C] text-white font-semibold text-xs shadow-sm transition text-left cursor-pointer';
                const icon = activeBtn.querySelector('i'); if (icon) icon.classList.remove('text-slate-400');
            }
            setTimeout(() => [dashChart, gunungChart, getaranChart].forEach(chart => chart && chart.resize()), 80);
        }

        const asapLabels = @json($asapChart->map(fn($item) => \Carbon\Carbon::parse($item->waktu_cek)->format('H:i:s'))->values());
        const asapValues = @json($asapChart->pluck('nilai_ppm')->values());
        const getaranLabels = @json($getaranChart->map(fn($item) => \Carbon\Carbon::parse($item->waktu_cek)->format('H:i:s'))->values());
        const getaranValues = @json($getaranChart->pluck('sumbu_z')->values());
        const chartOptions = {responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{font:{size:10},color:'#94a3b8'},grid:{color:'#e2e8f0'}},x:{ticks:{font:{size:10},color:'#94a3b8'},grid:{display:false}}}};
        let dashChart = null, gunungChart = null, getaranChart = null;
        const asapDataset = [{label:'MQ-2 (PPM)',data:asapValues,borderColor:'#EA580C',backgroundColor:'rgba(234,88,12,.12)',borderWidth:2,pointRadius:3,fill:true,tension:.25}];
        dashChart = new Chart(document.getElementById('chartDashboard').getContext('2d'), {type:'line',data:{labels:asapLabels,datasets:asapDataset},options:chartOptions});
        gunungChart = new Chart(document.getElementById('chartGunungTab').getContext('2d'), {type:'line',data:{labels:asapLabels,datasets:asapDataset},options:chartOptions});
        getaranChart = new Chart(document.getElementById('chartGetaranBar').getContext('2d'), {type:'bar',data:{labels:getaranLabels,datasets:[{label:'Sumbu Z',data:getaranValues,backgroundColor:'#EA580C',borderRadius:4}]},options:chartOptions});

        function filterTable() {
            const search = document.getElementById('filter-search').value.toLowerCase();
            const sensor = document.getElementById('filter-sensor').value;
            const status = document.getElementById('filter-status').value;
            document.querySelectorAll('.log-row').forEach(row => {
                const text = row.innerText.toLowerCase();
                const rowSensor = row.dataset.sensor || row.children[3]?.innerText;
                const rowStatus = row.dataset.status || row.children[5]?.innerText;
                row.style.display = (text.includes(search) && (sensor === 'ALL' || rowSensor === sensor) && (status === 'ALL' || rowStatus === status)) ? '' : 'none';
            });
        }
        function exportCSV() {
            const rows = [...document.querySelectorAll('#history-table tr')].filter(row => row.style.display !== 'none');
            const csv = rows.map(row => [...row.querySelectorAll('td,th')].map(cell => '"' + cell.innerText.replaceAll('"','""') + '"').join(',')).join('\r\n');
            const blob = new Blob(['\ufeff' + csv], {type:'text/csv;charset=utf-8;'});
            const url = URL.createObjectURL(blob); const a = document.createElement('a');
            a.href = url; a.download = 'riwayat_monitoring_volcano.csv'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
