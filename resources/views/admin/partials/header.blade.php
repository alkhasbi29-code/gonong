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
                    <span id="global-status-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusUmum === 'BAHAYA' ? 'bg-red-100 text-red-700 animate-pulse' : ($statusUmum === 'WASPADA' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') }} tracking-wide uppercase">
                        STATUS: {{ $statusUmum }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 leading-tight mt-0.5">Sistem Monitoring dan Peringatan Dini Gunung Api Berbasis IoT</p>
            </div>
        </div>

        <!-- BAGIAN KANAN: JAM, TOMBOL WARGA, TOMBOL LOGOUT -->
        <div class="flex items-center gap-4">
            <div class="text-right hidden md:block">
                <div class="text-xs font-extrabold text-[#EA580C] font-mono"><span id="header-clock">--:--:--</span> WIB</div>
                <p id="header-date" class="text-[11px] text-slate-500 mt-0.5">Memuat tanggal...</p>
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
