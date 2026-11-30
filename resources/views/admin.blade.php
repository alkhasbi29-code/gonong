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
@include('admin.partials.header')

    <div class="flex flex-1">
        @include('admin.partials.sidebar')

        <main class="flex-1 p-6 overflow-y-auto pb-20">
            @include('admin.partials.alerts')

            @include('admin.tabs.dashboard')
            @include('admin.tabs.gunung')
            @include('admin.tabs.getaran')
            @include('admin.tabs.riwayat')
            @include('admin.tabs.peringatan')
        </main>
    </div>

@include('admin.partials.scripts')
</body>
</html>
