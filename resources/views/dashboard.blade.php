<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Panel Monitoring Bencana') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notifikasi Sukses Global -->
            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg shadow-md font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 1. Card Status Aktuator -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Status Alarm (Aktuator)</h3>
                @foreach($data_aktuator as $akt)
                    <div class="p-4 mb-2 rounded {{ $akt->kondisi_status == 'Menyala' ? 'bg-red-500 text-white font-bold' : 'bg-green-500 text-white' }}">
                        Perangkat: {{ $akt->id_perangkat }} | Status: <strong>{{ $akt->kondisi_status }}</strong>
                    </div>
                @endforeach
                @if($data_aktuator->isEmpty())
                    <p class="text-gray-500">Belum ada data aktuator.</p>
                @endif
            </div>

            <!-- 2. Card Riwayat Asap -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">10 Riwayat Sensor Asap (MQ-2)</h3>
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th>Waktu</th>
                            <th>Perangkat</th>
                            <th>Nilai PPM</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_asap as $asap)
                        <tr class="border-b dark:border-gray-700">
                            <td>{{ $asap->waktu_cek }}</td>
                            <td>{{ $asap->id_perangkat }}</td>
                            <td>{{ $asap->nilai_ppm }}</td>
                            <td class="{{ $asap->status_asap == 'Bahaya' ? 'text-red-500 font-bold' : '' }}">{{ $asap->status_asap }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- 3. Card Riwayat Getaran -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">10 Riwayat Sensor Getaran (MPU6050)</h3>
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th>Waktu</th>
                            <th>Sumbu X</th>
                            <th>Sumbu Y</th>
                            <th>Sumbu Z</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_getaran as $getar)
                        <tr class="border-b dark:border-gray-700">
                            <td>{{ $getar->waktu_cek }}</td>
                            <td>{{ $getar->sumbu_x }}</td>
                            <td>{{ $getar->sumbu_y }}</td>
                            <td>{{ $getar->sumbu_z }}</td>
                            <td class="{{ $getar->status_getaran == 'Bahaya' ? 'text-red-500 font-bold' : '' }}">{{ $getar->status_getaran }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- 4. Card Form Tambah Warga -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Tambah Data Warga</h3>

                <form action="{{ route('warga.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input type="text" name="id_warga" placeholder="ID Warga (Misal: W002)" class="border p-2 rounded text-black" required maxlength="5">
                    <input type="text" name="nama" placeholder="Nama Lengkap" class="border p-2 rounded text-black" required>
                    <input type="text" name="no_telepon" placeholder="No Telepon" class="border p-2 rounded text-black" required>
                    <input type="email" name="email" placeholder="Email" class="border p-2 rounded text-black" required>
                    <input type="text" name="alamat_lokasi" placeholder="Alamat Lokasi" class="border p-2 rounded text-black col-span-2" required>
                    <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded col-span-2 hover:bg-blue-700">Simpan Data Warga</button>
                </form>
            </div>

            <!-- 5. Card Daftar Warga (Dengan Tombol Hapus) -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Daftar Warga Terdaftar</h3>
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_warga as $warga)
                        <tr class="border-b dark:border-gray-700">
                            <td>{{ $warga->id_warga }}</td>
                            <td>{{ $warga->nama }}</td>
                            <td>{{ $warga->no_telepon }}</td>
                            <td>{{ $warga->email }}</td>
                            <td>{{ $warga->alamat_lokasi }}</td>
                            <td>
                                <form action="{{ route('warga.destroy', $warga->id_warga) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @if($data_warga->isEmpty())
                        <tr><td colspan="6" class="text-center py-4">Belum ada data warga.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>