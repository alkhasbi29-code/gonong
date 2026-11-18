<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papan Informasi Bencana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex flex-col items-center justify-center {{ $status == 'BAHAYA' ? 'bg-red-600' : 'bg-green-600' }} text-white transition-colors duration-500">
    
    <h1 class="text-4xl md:text-6xl font-bold mb-8">STATUS LINGKUNGAN</h1>
    
    <div class="text-8xl md:text-9xl font-black mb-12 animate-pulse">
        {{ $status }}
    </div>

    <div class="bg-black bg-opacity-30 p-6 rounded-lg text-xl md:text-2xl text-center">
        <p>Waktu Terakhir Dicek:</p>
        <p class="font-bold">{{ $asap_terakhir ? $asap_terakhir->waktu_cek : 'Belum ada data' }}</p>
        <br>
        <p>Asap Terakhir: {{ $asap_terakhir ? $asap_terakhir->nilai_ppm . ' PPM' : '-' }}</p>
        <p>Getaran Terakhir: {{ $getaran_terakhir ? $getaran_terakhir->sumbu_z . ' g' : '-' }}</p>
    </div>

    <div class="mt-12 text-sm opacity-50">
        Sistem Peringatan Dini Kebencanaan IoT
    </div>
</body>
</html>