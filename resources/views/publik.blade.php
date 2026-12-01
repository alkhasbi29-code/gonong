<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOLCANO - Pemantauan Dini Gunung Api untuk Warga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @@keyframes soft-pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.65; } }
        .animate-soft-pulse { animation: soft-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

@php
    /* =====================================================================
       DATA DARI CONTROLLER (logika awal tetap dipakai):
       $status, $asap_terakhir, $getaran_terakhir, $perangkat_lokasi
       ===================================================================== */
    $statusKey = strtoupper((string) ($status ?? 'NORMAL'));          // 'BAHAYA' / 'NORMAL' (opsional 'WASPADA')
    $level = $statusKey === 'BAHAYA' ? 'bahaya' : ($statusKey === 'WASPADA' ? 'waspada' : 'normal');

    $sAsap  = strtolower($asap_terakhir->status_asap ?? 'normal');
    $sGetar = strtolower($getaran_terakhir->status_getaran ?? 'normal');

    $gasAdcNow = $asap_terakhir->nilai_ppm ?? 0;
    $srNow    = $getaran_terakhir->sumbu_z ?? 0;                      // nilai SR (sama seperti logika awal)
    $waktuNow = $asap_terakhir->waktu_cek ?? ($getaran_terakhir->waktu_cek ?? '-');
    $gasAdcNum = (float) $gasAdcNow;
    $srNum    = (float) $srNow;

    $themes = [
        'normal' => [
            'label' => 'NORMAL', 'level' => 'LEVEL I', 'title' => 'AMAN', 'tag' => 'Kondisi Terkendali', 'tagIcon' => 'fa-circle-check',
            'border' => 'border-emerald-600', 'hero' => 'from-emerald-900 via-teal-800 to-slate-900', 'tagBg' => 'bg-emerald-600',
            'titleColor' => 'text-emerald-300', 'topText' => 'text-emerald-300', 'accent' => 'text-emerald-600', 'accentDark' => 'text-emerald-700',
            'head' => 'bg-emerald-700', 'headBadge' => 'bg-emerald-900', 'iconBox' => 'bg-emerald-500/30', 'iconColor' => 'text-emerald-300',
            'boxLabel' => 'Status Sistem', 'boxTitle' => 'NORMAL', 'boxSub' => 'Aktivitas normal, warga dapat beraktivitas seperti biasa.', 'boxSubColor' => 'text-emerald-200',
            'boxIcon' => 'fa-shield-heart', 'anim' => 'animate-soft-pulse', 'hex' => '#10b981', 'rgba' => 'rgba(16,185,129,0.1)',
            'btn' => 'bg-blue-600 hover:bg-blue-700', 'btnText' => 'Gabung Grup Informasi Warga', 'hoverFoot' => 'hover:text-emerald-400', 'footTitle' => 'text-emerald-400',
            'summary' => 'Pembacaan sensor asap dan getaran berada dalam batas normal. Tidak ada tindakan khusus yang diperlukan.',
            'rekom' => 'Masyarakat beraktivitas normal.', 'rekomIcon' => 'fa-circle-check',
        ],
        'waspada' => [
            'label' => 'WASPADA', 'level' => 'LEVEL II', 'title' => 'WASPADA', 'tag' => 'Perlu Kewaspadaan', 'tagIcon' => 'fa-triangle-exclamation',
            'border' => 'border-amber-500', 'hero' => 'from-amber-800 via-orange-800 to-slate-900', 'tagBg' => 'bg-amber-600',
            'titleColor' => 'text-yellow-300', 'topText' => 'text-yellow-300', 'accent' => 'text-amber-600', 'accentDark' => 'text-amber-700',
            'head' => 'bg-amber-600', 'headBadge' => 'bg-amber-800', 'iconBox' => 'bg-amber-500/30', 'iconColor' => 'text-yellow-300',
            'boxLabel' => 'Imbauan', 'boxTitle' => 'TINGKATKAN KEWASPADAAN', 'boxSub' => 'Siapkan perlengkapan darurat dan pantau informasi terbaru.', 'boxSubColor' => 'text-amber-100',
            'boxIcon' => 'fa-bell', 'anim' => 'animate-soft-pulse', 'hex' => '#D97706', 'rgba' => 'rgba(217,119,6,0.12)',
            'btn' => 'bg-green-600 hover:bg-green-700', 'btnText' => 'Gabung Grup Siaga Warga', 'hoverFoot' => 'hover:text-amber-400', 'footTitle' => 'text-amber-400',
            'summary' => 'Terdeteksi peningkatan kadar asap/gas atau getaran minor. Tetap tenang, ikuti informasi dari petugas dan grup warga.',
            'rekom' => 'Tingkatkan kewaspadaan dan pantau informasi.', 'rekomIcon' => 'fa-eye',
        ],
        'bahaya' => [
            'label' => 'BAHAYA', 'level' => 'LEVEL III', 'title' => 'BAHAYA', 'tag' => 'Peringatan Dini Darurat', 'tagIcon' => 'fa-triangle-exclamation',
            'border' => 'border-red-600', 'hero' => 'from-red-900 via-red-800 to-slate-900', 'tagBg' => 'bg-red-600',
            'titleColor' => 'text-yellow-300', 'topText' => 'text-yellow-300', 'accent' => 'text-red-600', 'accentDark' => 'text-red-700',
            'head' => 'bg-red-700', 'headBadge' => 'bg-red-900', 'iconBox' => 'bg-red-500/40', 'iconColor' => 'text-yellow-300',
            'boxLabel' => 'Perintah Evakuasi', 'boxTitle' => 'SEGERA EVAKUASI', 'boxSub' => 'Menuju titik kumpul zona aman!', 'boxSubColor' => 'text-red-200',
            'boxIcon' => 'fa-person-running', 'anim' => 'animate-pulse', 'hex' => '#DC2626', 'rgba' => 'rgba(220,38,38,0.1)',
            'btn' => 'bg-green-600 hover:bg-green-700', 'btnText' => 'Gabung Grup Darurat Warga', 'hoverFoot' => 'hover:text-red-400', 'footTitle' => 'text-red-400',
            'summary' => 'Pembacaan sensor melewati ambang kritis. Segera ikuti arahan evakuasi dari petugas dan menuju titik kumpul.',
            'rekom' => 'Segera evakuasi & waspada letusan!', 'rekomIcon' => 'fa-triangle-exclamation',
        ],
    ];
    $T = $themes[$level];

    // Badge status per sensor
    $pill = fn($s) => match (strtolower((string) $s)) {
        'bahaya'  => 'bg-red-100 text-red-700',
        'waspada' => 'bg-amber-100 text-amber-800',
        default   => 'bg-emerald-100 text-emerald-700',
    };
    $statusText = fn($s, $nama) => match (strtolower((string) $s)) {
        'bahaya'  => 'BAHAYA - ' . $nama,
        'waspada' => 'WASPADA - ' . $nama,
        default   => 'NORMAL - AMAN',
    };
    $iconBg  = fn($s) => match (strtolower((string) $s)) { 'bahaya' => 'bg-red-100', 'waspada' => 'bg-amber-100', default => 'bg-emerald-50' };
    $iconCol = fn($s) => match (strtolower((string) $s)) { 'bahaya' => 'text-red-600', 'waspada' => 'text-amber-600', default => 'text-emerald-600' };

    // Panduan tindakan sesuai level
    $guides = [
        'normal' => [
            ['icon' => 'fa-mountain-sun', 'bg' => 'bg-emerald-50', 'col' => 'text-emerald-500', 'tag' => 'Status Normal', 'title' => 'Memahami Status Normal', 'text' => 'Tidak ada tanda peningkatan aktivitas. Warga tetap dianjurkan mengetahui jalur dan titik kumpul evakuasi.'],
            ['icon' => 'fa-suitcase-medical', 'bg' => 'bg-blue-50', 'col' => 'text-blue-500', 'tag' => 'Persiapan', 'title' => 'Siapkan Tas Siaga Bencana', 'text' => 'Siapkan dokumen penting, obat-obatan, senter, masker, dan air minum agar siap jika status berubah.'],
            ['icon' => 'fa-microchip', 'bg' => 'bg-slate-100', 'col' => 'text-slate-500', 'tag' => 'Teknologi', 'title' => 'Sensor Bekerja 24 Jam', 'text' => 'Sensor asap dan getaran mengirim data otomatis ke server dan memicu peringatan bila melewati ambang batas.'],
        ],
        'waspada' => [
            ['icon' => 'fa-eye', 'bg' => 'bg-amber-50', 'col' => 'text-amber-500', 'tag' => 'Kewaspadaan', 'title' => 'Pantau Informasi Resmi', 'text' => 'Pantau halaman ini dan grup Telegram warga. Jangan menyebarkan kabar yang belum jelas sumbernya.'],
            ['icon' => 'fa-suitcase-medical', 'bg' => 'bg-blue-50', 'col' => 'text-blue-500', 'tag' => 'Persiapan', 'title' => 'Siapkan Perlengkapan Darurat', 'text' => 'Kumpulkan tas siaga, masker, senter, dan dokumen penting di tempat yang mudah dijangkau.'],
            ['icon' => 'fa-people-roof', 'bg' => 'bg-orange-50', 'col' => 'text-orange-500', 'tag' => 'Keluarga', 'title' => 'Sepakati Titik Kumpul Keluarga', 'text' => 'Pastikan seluruh anggota keluarga tahu jalur dan titik kumpul, terutama anak-anak dan lansia.'],
        ],
        'bahaya' => [
            ['icon' => 'fa-person-walking-arrow-right', 'bg' => 'bg-orange-50', 'col' => 'text-orange-500', 'tag' => 'Evakuasi', 'title' => 'Menuju Titik Kumpul Aman', 'text' => 'Ikuti jalur evakuasi resmi dan arahan petugas. Hindari lembah sungai yang berhulu di puncak gunung.'],
            ['icon' => 'fa-head-side-mask', 'bg' => 'bg-red-50', 'col' => 'text-red-500', 'tag' => 'Perlindungan', 'title' => 'Lindungi Diri dari Abu dan Gas', 'text' => 'Gunakan masker basah atau respirator, lindungi mata, dan tutup rapat jendela jika masih berada di dalam rumah.'],
            ['icon' => 'fa-people-roof', 'bg' => 'bg-blue-50', 'col' => 'text-blue-500', 'tag' => 'Keluarga', 'title' => 'Dahulukan Anak, Lansia, dan Difabel', 'text' => 'Bantu kelompok rentan lebih dulu dan pastikan tidak ada anggota keluarga atau tetangga yang tertinggal.'],
        ],
    ];
    $G = $guides[$level];
@endphp

    <!-- 1. TOP BAR -->
    <div class="bg-[#005b9f] text-white text-xs py-2">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="tel:08888888888"><i class="fa-solid fa-phone mr-1"></i> Posko Siaga Bencana: 08888888888</a>
                <a href="mailto:trk@gmail.com" class="hidden md:inline"><i class="fa-regular fa-envelope mr-1"></i> trk@gmail.com</a>
            </div>
            <div class="flex items-center gap-4">
                <span><i class="fa-regular fa-clock mr-1"></i> <span id="top-time"></span> WIB</span>
                <span class="hidden md:inline border-l border-blue-400 pl-4 font-semibold {{ $T['topText'] }}">STATUS: {{ $T['title'] }} ({{ $T['level'] }})</span>
            </div>
        </div>
    </div>

    <!-- 2. NAVBAR -->
    <nav class="bg-white shadow-md sticky top-0 z-50 border-b-4 {{ $T['border'] }}">
        <div class="container mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <!-- Login Admin -->
                <a href="{{ route('login') }}" title="Login Admin" class="w-12 h-12 bg-white rounded-full flex items-center justify-center border-2 {{ $T['border'] }} p-1 shadow-sm hover:shadow-md transition group">
                    <img src="{{ asset('images/logo-gunung.svg') }}" alt="Logo Gunung VOLCANO" class="w-11 h-9 object-contain group-hover:scale-110 transition-transform">
                </a>
                <div>
                    <h1 class="text-lg md:text-xl font-bold text-slate-900 leading-tight">VOLCANO &mdash; PEMANTAUAN DINI GUNUNG API</h1>
                    <p class="text-xs text-slate-500">Sistem Monitoring dan Peringatan Dini Berbasis IoT untuk Warga</p>
                </div>
            </div>
        </div>
    </nav>

    @if($level !== 'normal')
    <!-- Banner peringatan -->
    <div class="{{ $level === 'bahaya' ? 'bg-red-600' : 'bg-amber-500' }} text-white text-sm font-semibold">
        <div class="container mx-auto px-6 py-2.5 flex items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation {{ $level === 'bahaya' ? 'animate-pulse' : '' }}"></i>
            <span>
                @if($level === 'bahaya')
                    PERINGATAN DARURAT: Ikuti arahan evakuasi dan menuju titik kumpul aman.
                @else
                    PERINGATAN DINI: Terdeteksi peningkatan aktivitas. Tetap waspada dan pantau informasi terbaru.
                @endif
            </span>
        </div>
    </div>
    @endif

    <!-- 3. HERO -->
    <div id="status" class="bg-gradient-to-r {{ $T['hero'] }} text-white py-10">
        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-left">
                <div class="inline-block {{ $T['tagBg'] }} text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                    <i class="fa-solid {{ $T['tagIcon'] }} mr-1"></i> {{ $T['tag'] }}
                </div>
                <h2 class="text-5xl md:text-7xl font-black {{ $T['titleColor'] }} drop-shadow-lg {{ $T['anim'] }}">{{ $T['title'] }} ({{ $T['level'] }})</h2>
                <p class="mt-4 text-slate-200 text-sm max-w-xl">
                    <i class="fa-solid fa-mountain mr-1"></i> Gunung Prototipe |
                    <i class="fa-solid fa-location-dot ml-2 mr-1"></i> {{ $perangkat_lokasi ?? 'Area Pemantauan' }} |
                    <i class="fa-regular fa-clock ml-2 mr-1"></i> Pembaruan: <span class="font-mono" id="hero-time">{{ $waktuNow }}</span>
                </p>
                <p class="mt-2 text-slate-100 text-sm max-w-xl">{{ $T['summary'] }}</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/30 p-6 rounded-2xl text-center min-w-[280px] max-w-xs">
                <div class="w-16 h-16 {{ $T['iconBox'] }} rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid {{ $T['boxIcon'] }} {{ $T['iconColor'] }} text-3xl {{ $level === 'bahaya' ? 'animate-bounce' : '' }}"></i>
                </div>
                <p class="text-xs uppercase tracking-widest opacity-80 mb-1">{{ $T['boxLabel'] }}</p>
                <h3 class="text-2xl font-bold text-white">{{ $T['boxTitle'] }}</h3>
                <p class="text-xs mt-2 {{ $T['boxSubColor'] }}">{{ $T['boxSub'] }}</p>
            </div>
        </div>
    </div>

    <!-- 4. MAIN -->
    <main class="container mx-auto px-6 py-10 flex-grow">

        <!-- Parameter utama -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="{{ $T['head'] }} text-white p-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold"><i class="fa-solid fa-wave-square mr-2"></i> Parameter Kegempaan & Gas Terkini</h3>
                    <span class="{{ $T['headBadge'] }} text-xs px-2 py-1 rounded">Sensor Aktif</span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-slate-500 text-sm font-semibold uppercase mb-1">Magnitudo Getaran Vulkanik</p>
                        <h2 class="text-6xl font-black {{ $T['accent'] }}">
                            <span id="param-sr">{{ $srNow }}</span> <span class="text-2xl text-slate-500 font-bold">SR</span>
                        </h2>
                        <p class="text-slate-500 mt-3 text-sm">Jenis Aktivitas: <span class="font-bold text-slate-800">{{ $getaran_terakhir->status_getaran ?? 'Normal' }}</span></p>
                        <p class="text-slate-500 mt-1 text-sm">Status asap: <span class="font-bold text-slate-800">{{ $asap_terakhir->status_asap ?? 'Normal' }}</span></p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase mb-1">Kondisi Asap & Gas Gunung</p>
                            <p class="font-bold text-slate-800 text-base">Asap {{ $asap_terakhir->status_asap ?? 'Nihil' }}</p>
                            <p class="text-sm text-slate-600 mt-1">Nilai MQ-2: <span id="param-gas-adc" class="font-semibold {{ $T['accent'] }}">{{ $gasAdcNow }} ADC</span></p>
                            <div class="mt-3 space-y-1 text-xs">
                                <div class="flex justify-between"><span class="font-bold text-emerald-600">Aman</span><span class="text-slate-500">&lt; 800 ADC DAN &lt; 1,5 SR</span></div>
                                <div class="flex justify-between"><span class="font-bold text-amber-600">Waspada</span><span class="text-slate-500">800–&lt;1500 ADC ATAU 1,5–2,9 SR</span></div>
                                <div class="flex justify-between"><span class="font-bold text-red-600">Bahaya</span><span class="text-slate-500">≥ 1500 ADC ATAU ≥ 3,0 SR</span></div>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-200">
                            <p class="text-xs text-slate-500 font-semibold uppercase mb-1">Rekomendasi Posko</p>
                            <p class="text-sm {{ $T['accentDark'] }} font-medium">
                                <i class="fa-solid {{ $T['rekomIcon'] }} mr-1"></i> {{ $T['rekom'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Card Asap -->
                <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase">Sensor Gas & Asap (MQ-2)</p>
                            <h4 class="text-4xl font-black text-slate-800 mt-1"><span id="card-gas-adc">{{ $gasAdcNow }}</span> <span class="text-sm text-slate-500 font-medium">ADC</span></h4>
                            <span class="inline-block mt-2 px-2 py-1 text-[10px] font-bold rounded-full {{ $pill($sAsap) }}">{{ $statusText($sAsap, 'GAS TINGGI') }}</span>
                        </div>
                        <div class="w-12 h-12 {{ $iconBg($sAsap) }} rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-smog {{ $iconCol($sAsap) }} text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card Getaran -->
                <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase">Getaran Seismik (MPU6050)</p>
                            <h4 class="text-4xl font-black text-slate-800 mt-1"><span id="card-sr">{{ $srNow }}</span> <span class="text-sm text-slate-500 font-bold">SR</span></h4>
                            <span class="inline-block mt-2 px-2 py-1 text-[10px] font-bold rounded-full {{ $pill($sGetar) }}">{{ $statusText($sGetar, 'GETARAN KUAT') }}</span>
                        </div>
                        <div class="w-12 h-12 {{ $iconBg($sGetar) }} rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-wave-square {{ $iconCol($sGetar) }} text-xl"></i>
                        </div>
                    </div>
                </div>

                <a href="https://t.me/+rpKMXF20D2VlZDU1" target="_blank" rel="noopener" class="block w-full {{ $T['btn'] }} text-white font-bold py-3 rounded-xl transition shadow-lg text-center text-sm">
                    <i class="fa-brands fa-telegram mr-2"></i> {{ $T['btnText'] }}
                </a>
            </div>
        </div>

        <!-- Grafik -->
        <div id="grafik" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-12">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-6">
                <div>
                    <h3 class="font-bold text-lg text-slate-800"><i class="fa-solid fa-chart-line {{ $T['accent'] }} mr-2"></i> Grafik Pemantauan Real-time</h3>
                    <p id="chart-desc" class="text-xs text-slate-500 mt-1"></p>
                </div>
                <div class="flex items-center gap-2">
                    <button id="btn-getar" onclick="showChart('getar')" class="text-xs font-bold px-3 py-1.5 rounded-full cursor-pointer">Getaran (SR)</button>
                    <button id="btn-asap" onclick="showChart('asap')" class="text-xs font-bold px-3 py-1.5 rounded-full cursor-pointer">Gas (ADC)</button>
                    <span class="text-xs {{ $pill($level) }} font-bold px-3 py-1.5 rounded-full"><i class="fa-solid fa-circle text-[8px] animate-pulse mr-1"></i> Live Stream</span>
                </div>
            </div>
            <div class="h-72 w-full"><canvas id="chartUtama"></canvas></div>
        </div>

        <!-- Panduan -->
        <div id="panduan" class="mb-12">
            <h3 class="text-xl font-bold text-slate-800 mb-6">
                <i class="fa-solid fa-shield-halved {{ $T['accent'] }} mr-2"></i>
                Panduan untuk Warga: Status {{ $T['label'] }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($G as $g)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition">
                    <div class="h-32 {{ $g['bg'] }} flex items-center justify-center">
                        <i class="fa-solid {{ $g['icon'] }} {{ $g['col'] }} text-5xl"></i>
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold {{ $g['col'] }} uppercase tracking-wider">{{ $g['tag'] }}</span>
                        <h4 class="font-bold text-slate-800 mt-1 leading-tight">{{ $g['title'] }}</h4>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $g['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </main>

    <!-- 5. FOOTER -->
    <footer class="bg-slate-900 text-white pt-12 pb-6 mt-auto border-t-4 {{ $T['border'] }}">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo-gunung.svg') }}" alt="Logo Gunung VOLCANO" class="h-9 w-14 object-contain">
                        <h4 class="font-bold text-lg {{ $T['footTitle'] }}">VOLCANO</h4>
                        @php($footerInstitutionLogo = collect(glob(public_path('images/*')) ?: [])->first(fn ($path) => is_file($path) && basename($path) !== 'logo-gunung.svg' && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'webp', 'svg', 'gif', 'avif'], true)))
                        @if($footerInstitutionLogo)
                            <img src="{{ asset('images/'.basename($footerInstitutionLogo)) }}" alt="Logo Jurusan Teknologi Informasi" class="h-8 max-w-60 object-contain bg-white px-1">
                        @endif
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">Sistem monitoring dan peringatan dini aktivitas gunung api berbasis sensor IoT (ESP32, MQ-2, sensor getaran) untuk keselamatan warga.</p>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4 text-slate-200">Menu Cepat</h4>
                    <ul class="space-y-2 text-sm text-slate-300">
                        <li><a href="#status" class="{{ $T['hoverFoot'] }} transition">Status Gunung</a></li>
                        <li><a href="#grafik" class="{{ $T['hoverFoot'] }} transition">Grafik Sensor</a></li>
                        <li><a href="#panduan" class="{{ $T['hoverFoot'] }} transition">Panduan Warga</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4 text-slate-200">Kontak Darurat</h4>
                    <ul class="space-y-2 text-sm text-slate-300">
                        <li><i class="fa-solid fa-location-dot mr-2 {{ $T['accent'] }}"></i> Posko Utama Siaga Bencana</li>
                        <li><i class="fa-solid fa-phone mr-2 {{ $T['accent'] }}"></i> <a href="tel:08888888888" class="{{ $T['hoverFoot'] }}">08888888888</a></li>
                        <li><i class="fa-brands fa-telegram mr-2 {{ $T['accent'] }}"></i> <a href="https://t.me/+rpKMXF20D2VlZDU1" target="_blank" rel="noopener" class="{{ $T['hoverFoot'] }}">Grup Telegram Warga</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-6 text-center text-xs text-slate-400">
                <p>&copy; 2026 VOLCANO &mdash; Sistem Monitoring dan Peringatan Dini Gunung Api Berbasis IoT. Prototipe Tugas Akhir/UAS.</p>
                <p class="mt-1">Nilai SR berasal dari sensor MPU6050 dan bersifat estimasi, bukan pengukuran seismograf resmi.</p>
            </div>
        </div>
    </footer>

    <script>
        // ===== 1. Jam real-time (WIB) =====
        function updateTime() {
            document.getElementById('top-time').innerText = new Date().toLocaleDateString('id-ID', {
                timeZone: 'Asia/Jakarta', weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        setInterval(updateTime, 1000);
        updateTime();

        // ===== 2. Data awal dari server =====
        const currentStatus = @json($status ?? 'NORMAL');
        const lineColor = @json($T['hex']);
        const fillColor = @json($T['rgba']);
        const timeOnly  = s => String(s).split(' ').pop();

        const MAX_POINT = 10;                                   // jumlah titik yang ditampilkan di grafik
        const labels    = [timeOnly(@json((string) $waktuNow))];
        const srSeries  = [@json($srNum)];
        const gasAdcSeries = [@json($gasAdcNum)];
        let lastWaktu   = @json((string) $waktuNow);
        let chartMode   = 'getar';

        // ===== 3. Grafik (toggle Getaran SR / Gas ADC) =====
        const chart = new Chart(document.getElementById('chartUtama').getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Magnitudo (SR)', data: srSeries,
                    borderColor: lineColor, backgroundColor: fillColor, borderWidth: 3,
                    pointBackgroundColor: lineColor, pointRadius: 4, pointHoverRadius: 6, fill: true, tension: 0.4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, animation: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => (chartMode === 'getar' ? 'Getaran: ' + c.parsed.y + ' SR' : 'Gas: ' + c.parsed.y + ' ADC') } } },
                scales: {
                    y: { beginAtZero: true, max: 8, grid: { color: '#e2e8f0' }, ticks: { color: '#64748b', font: { size: 11 } },
                         title: { display: true, text: 'Skala Richter (SR)', color: '#64748b', font: { size: 11, weight: 'bold' } } },
                    x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } }
                }
            }
        });

        function showChart(mode) {
            chartMode = mode;
            const isGetar = mode === 'getar';
            chart.data.datasets[0].data  = isGetar ? srSeries : gasAdcSeries;
            chart.data.datasets[0].label = isGetar ? 'Magnitudo (SR)' : 'Gas MQ-2 (ADC)';
            chart.options.scales.y.max   = isGetar ? 8 : undefined;
            chart.options.scales.y.title.text = isGetar ? 'Skala Richter (SR)' : 'Nilai MQ-2 (ADC)';
            chart.update('none');

            document.getElementById('chart-desc').innerText = isGetar
                ? 'Estimasi kekuatan getaran dalam satuan SR (data terbaru bertambah tiap 5 detik).'
                : 'Nilai ADC mentah dari sensor MQ-2 (data terbaru bertambah tiap 5 detik).';

            const on  = 'text-xs font-bold px-3 py-1.5 rounded-full cursor-pointer text-white';
            const off = 'text-xs font-bold px-3 py-1.5 rounded-full cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200';
            const g = document.getElementById('btn-getar'), a = document.getElementById('btn-asap');
            g.className = isGetar ? on : off;  a.className = isGetar ? off : on;
            g.style.backgroundColor = isGetar ? lineColor : '';  a.style.backgroundColor = isGetar ? '' : lineColor;
        }
        showChart('getar');

        // ===== 4. AUTO-REFRESH (polling) tanpa reload halaman, sesuai logika awal =====
        function fetchLatestData() {
            fetch('/api/latest-data')
                .then(response => response.json())
                .then(data => {
                    // Jika status berubah (mis. Normal -> Bahaya), reload agar seluruh tema berubah
                    if (data.status !== currentStatus) {
                        window.location.reload();
                        return;
                    }

                    // Update angka di layar tanpa reload
                    document.getElementById('param-sr').innerText  = data.getaran_sr;
                    document.getElementById('param-gas-adc').innerText = data.gas_adc + ' ADC';
                    document.getElementById('card-gas-adc').innerText  = data.gas_adc;
                    document.getElementById('card-sr').innerText   = data.getaran_sr;
                    document.getElementById('hero-time').innerText = data.waktu;

                    // Tambah titik baru ke grafik hanya jika ada data baru
                    if (data.waktu !== lastWaktu) {
                        lastWaktu = data.waktu;
                        labels.push(timeOnly(data.waktu));
                        srSeries.push(parseFloat(data.getaran_sr) || 0);
                        gasAdcSeries.push(parseFloat(data.gas_adc) || 0);
                        if (labels.length > MAX_POINT) { labels.shift(); srSeries.shift(); gasAdcSeries.shift(); }
                        chart.update('none');
                    }
                })
                .catch(error => console.log('Gagal mengambil data terbaru:', error));
        }

        // Panggil setiap 5 detik
        setInterval(fetchLatestData, 5000);
    </script>
</body>
</html>
