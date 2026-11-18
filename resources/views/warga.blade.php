<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Warga - Siaga Bencana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">
    <div class="max-w-md mx-auto bg-white min-h-screen shadow-lg pb-10">
        
        <!-- Header -->
        <div class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-md text-center">
            <h1 class="text-2xl font-bold mb-1">Siaga Bencana</h1>
            <p class="text-sm opacity-80">Sistem Informasi Warga</p>
        </div>

        <!-- Status Card -->
        <div class="px-4 -mt-6">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center border-t-4 {{ $status == 'BAHAYA' ? 'border-red-500' : 'border-green-500' }}">
                <p class="text-gray-500 text-sm mb-1">Status Lingkungan Saat Ini</p>
                <h2 class="text-4xl font-black {{ $status == 'BAHAYA' ? 'text-red-500' : 'text-green-500' }} mb-2 animate-pulse">
                    {{ $status }}
                </h2>
                <p class="text-xs text-gray-400">Update Terakhir: {{ $asap_terakhir ? $asap_terakhir->waktu_cek : '-' }}</p>
            </div>
        </div>

        <!-- Sensor Info -->
        <div class="p-4 grid grid-cols-2 gap-4 mt-2">
            <div class="bg-white p-4 rounded-xl shadow-sm text-center">
                <p class="text-xs text-gray-500 mb-1">Sensor Asap</p>
                <p class="text-2xl font-bold text-gray-800">{{ $asap_terakhir ? $asap_terakhir->nilai_ppm : '-' }} <span class="text-sm font-normal">PPM</span></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm text-center">
                <p class="text-xs text-gray-500 mb-1">Getaran</p>
                <p class="text-2xl font-bold text-gray-800">{{ $getaran_terakhir ? $getaran_terakhir->sumbu_z : '-' }} <span class="text-sm font-normal">g</span></p>
            </div>
        </div>

        <!-- Tombol Gabung Telegram -->
        <div class="px-4 mt-2 mb-4">
            <a href="https://t.me/+rpKMXF20D2VlZDU1" target="_blank" class="flex items-center justify-center w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition duration-300">
                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                Gabung Grup Telegram Warga
            </a>
        </div>

        <!-- Riwayat Notifikasi Warga -->
        <div class="p-4">
            <h3 class="font-bold text-gray-700 mb-3">Peringatan Terakhir</h3>
            <div class="space-y-3">
                @foreach($notifikasi as $notif)
                <div class="bg-white p-3 rounded-lg shadow-sm flex items-start gap-3 border-l-2 border-red-500">
                    <div class="text-red-500 mt-1">⚠️</div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ $notif->isi_pesan }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notif->waktu_kirim }}</p>
                    </div>
                </div>
                @endforeach
                @if($notifikasi->isEmpty())
                <p class="text-center text-gray-400 text-sm">Belum ada riwayat peringatan.</p>
                @endif
            </div>
        </div>

        <div class="text-center text-xs text-gray-400 pb-8">
            &copy; 2026 Tim TRK - Politeknik Negeri Jember
        </div>

    </div>
</body>
</html>