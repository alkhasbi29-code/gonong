<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - VOLCANO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 min-h-screen">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- PANEL KIRI (branding) -->
        <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-orange-700 via-red-800 to-slate-900 text-white p-12">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-32 -left-20 w-[28rem] h-[28rem] rounded-full bg-black/10"></div>

            <div class="relative flex items-center gap-3.5">
                <div class="w-16 h-12 bg-white rounded-xl flex items-center justify-center p-1.5 shadow-lg">
                    <svg viewBox="0 0 240 165" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <path d="M35 102 L48 92 L52 84 L65 76 L74 63 L85 57 L96 42 L114 27 L123 20 C126 18 130 18 133 21 L145 30 L156 48 L171 58 L182 76 L192 84 L202 82 L214 92 L226 112 L235 123 C215 129 185 130 155 125 C128 120 105 112 82 106 L94 94 L98 81 L110 80 L121 63 L127 57 L128 45 L133 41 L129 29 L126 24 L112 35 L103 52 L106 41 L96 49 L85 65 L75 72 L67 84 L79 73 L69 88 L59 95 L53 102 L42 108 Z" fill="#F62A24"/>
                        <path d="M107 112 L119 101 L118 113 L135 98 L135 113 L152 94 L152 82 L169 91 L157 74 L156 60 L141 72 L135 88 L128 84 Z" fill="#FFFFFF" stroke="#e2e8f0" stroke-width="0.5"/>
                        <path d="M163 54 L171 57 L173 65 L179 71 L182 77 L190 83 L186 85 L178 78 L175 72 L169 66 L168 59 Z" fill="#FFFFFF" stroke="#e2e8f0" stroke-width="0.5"/>
                        <path d="M186 105 L194 114 L203 116 L193 121 L185 113 Z" fill="#FFFFFF" stroke="#e2e8f0" stroke-width="0.5"/>
                        <path d="M15 138 C45 110 85 108 130 118 C175 128 212 124 238 106 C220 132 182 146 132 136 C86 126 48 124 15 138 Z" fill="#4A4A4A"/>
                        <path d="M4 154 C35 132 72 130 112 140 C132 145 148 148 164 148 C144 153 122 153 98 148 C62 140 32 142 4 154 Z" fill="#4A4A4A"/>
                    </svg>
                </div>
                <span class="font-black text-2xl tracking-tight">VOLCANO</span>
            </div>

            <div class="relative max-w-md">
                <p class="inline-block bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-5">
                    <i class="fa-solid fa-lock mr-1.5"></i> Area Administrator
                </p>
                <h1 class="text-4xl font-black leading-tight">Sistem Monitoring dan Peringatan Dini Gunung Api</h1>
                <p class="mt-4 text-orange-100/90 text-sm leading-relaxed">
                    Masuk untuk memantau sensor secara real-time dan mengelola data warga penerima peringatan dini.
                </p>

                <ul class="mt-8 space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0"><i class="fa-solid fa-chart-line"></i></span>
                        <span><span class="font-bold block">Monitoring real-time</span><span class="text-orange-100/80 text-xs">Sensor asap MQ-2 dan getaran dari ESP32.</span></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <span><span class="font-bold block">Peringatan 3 tingkat</span><span class="text-orange-100/80 text-xs">Normal, Waspada, dan Bahaya otomatis.</span></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0"><i class="fa-brands fa-telegram"></i></span>
                        <span><span class="font-bold block">Notifikasi ke warga</span><span class="text-orange-100/80 text-xs">Kelola warga dan kirim peringatan lewat Telegram.</span></span>
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-orange-100/70">&copy; 2026 VOLCANO &mdash; Prototipe Tugas Akhir/UAS</p>
        </div>

        <!-- PANEL KANAN (form login) -->
        <div class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">

                <!-- Logo untuk layar kecil -->
                <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                    <div class="w-14 h-11 flex items-center justify-center">
                        <svg viewBox="0 0 240 165" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                            <path d="M35 102 L48 92 L52 84 L65 76 L74 63 L85 57 L96 42 L114 27 L123 20 C126 18 130 18 133 21 L145 30 L156 48 L171 58 L182 76 L192 84 L202 82 L214 92 L226 112 L235 123 C215 129 185 130 155 125 C128 120 105 112 82 106 L94 94 L98 81 L110 80 L121 63 L127 57 L128 45 L133 41 L129 29 L126 24 L112 35 L103 52 L106 41 L96 49 L85 65 L75 72 L67 84 L79 73 L69 88 L59 95 L53 102 L42 108 Z" fill="#F62A24"/>
                            <path d="M107 112 L119 101 L118 113 L135 98 L135 113 L152 94 L152 82 L169 91 L157 74 L156 60 L141 72 L135 88 L128 84 Z" fill="#FFFFFF"/>
                            <path d="M163 54 L171 57 L173 65 L179 71 L182 77 L190 83 L186 85 L178 78 L175 72 L169 66 L168 59 Z" fill="#FFFFFF"/>
                            <path d="M186 105 L194 114 L203 116 L193 121 L185 113 Z" fill="#FFFFFF"/>
                            <path d="M15 138 C45 110 85 108 130 118 C175 128 212 124 238 106 C220 132 182 146 132 136 C86 126 48 124 15 138 Z" fill="#4A4A4A"/>
                            <path d="M4 154 C35 132 72 130 112 140 C132 145 148 148 164 148 C144 153 122 153 98 148 C62 140 32 142 4 154 Z" fill="#4A4A4A"/>
                        </svg>
                    </div>
                    <span class="font-black text-2xl tracking-tight text-slate-900">VOLCANO</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-300 shadow-sm p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-slate-900">Login Admin</h2>
                        <p class="text-xs text-slate-500 mt-1">Masukkan email dan password untuk mengakses dashboard.</p>
                    </div>

                    @if(session('status'))
                        <div class="mb-5 bg-emerald-50 border border-emerald-300 text-emerald-700 p-3 rounded-xl text-xs font-semibold">
                            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 bg-red-50 border border-red-300 text-red-700 p-3 rounded-xl text-xs">
                            <p class="font-bold"><i class="fa-solid fa-circle-exclamation mr-2"></i>Login gagal</p>
                            <ul class="list-disc ml-6 mt-1 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-sm"><i class="fa-regular fa-envelope"></i></span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                       placeholder="admin@email.com"
                                       class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} rounded-xl pl-10 pr-3 py-3 text-sm bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-sm"><i class="fa-solid fa-lock"></i></span>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                       placeholder="Masukkan password"
                                       class="w-full border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} rounded-xl pl-10 pr-11 py-3 text-sm bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition">
                                <button type="button" onclick="togglePassword()" title="Tampilkan / sembunyikan password"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i id="eye-icon" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember + Lupa password -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 accent-orange-600">
                                <span class="text-xs text-slate-600">Ingat saya</span>
                            </label>
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#EA580C] hover:underline">Lupa password?</a>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold py-3 rounded-xl text-sm shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-right-to-bracket"></i> Masuk
                        </button>
                    </form>
                </div>

                <div class="text-center mt-6">
                    <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-500 hover:text-[#EA580C] transition">
                        <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Halaman Warga
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            const show  = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        }
    </script>
</body>
</html>