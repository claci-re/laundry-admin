<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laundry Melati Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* 1. Menghilangkan panah di Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* 2. Menghilangkan panah di Firefox & Standar Browser modern */
        input[type=number] {
            -moz-appearance: textfield;
            /* Untuk Firefox */
            appearance: none;
            /* Standar modern - Ini yang buat VS Code kuning tadi */
        }
    </style>
</head>

<body class="font-sans antialiased bg-[#f0f9ff] text-gray-900" x-data="{ sidebarOpen: true }">

    <div class="flex h-screen overflow-hidden">

        <aside
            :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="bg-white border-r border-blue-100 min-h-screen transition-all duration-300 flex flex-col overflow-hidden shrink-0 z-20">

            <div class="p-6 flex items-center justify-center h-20">
                <span class="text-2xl">🌠</span>
                <h1 x-show="sidebarOpen" x-transition class="ml-3 font-bold text-blue-600 text-xl tracking-tight whitespace-nowrap">Laundry Melati</h1>
            </div>

            <nav class="mt-4 px-3 space-y-2 flex-1">
                <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Dashboard">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">🏠</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <a href="{{ route('layanan.index') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('layanan.*') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Layanan">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">⚙️</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Layanan</span>
                </a>

                <a href="{{ route('pelanggan.index') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('pelanggan.*') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Pelanggan">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">👥</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Pelanggan</span>
                </a>

                <a href="{{ route('transaksi.index') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('transaksi.*') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Transaksi">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">🛒</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Transaksi</span>
                </a>

                <a href="{{ route('pengeluaran.index') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('pengeluaran.*') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Pengeluaran">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">💸</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Pengeluaran</span>
                </a>

                <a href="{{ route('laporan.index') }}" class="flex items-center p-3 rounded-xl transition-colors {{ request()->routeIs('laporan.*') ? 'bg-blue-100 text-blue-700 font-bold' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}" title="Laporan">
                    <span class="text-xl flex-shrink-0 flex items-center justify-center w-8">📊</span>
                    <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap">Laporan</span>
                </a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white border-b border-blue-100 p-4 flex justify-between items-center sticky top-0 z-10 h-20 shadow-sm"
                x-data="{ 
                    now: new Date(),
                    init() { setInterval(() => { this.now = new Date() }, 1000) },
                    get formatWaktu() {
                        return this.now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
                    },
                    get formatTanggal() {
                        return this.now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
                    },
                    get mingguKe() {
                        const d = new Date(Date.UTC(this.now.getFullYear(), this.now.getMonth(), this.now.getDate()));
                        const dayNum = d.getUTCDay() || 7;
                        d.setUTCDate(d.getUTCDate() + 4 - dayNum);
                        const yearStart = new Date(Date.UTC(d.getUTCFullYear(), 0, 1));
                        return Math.ceil((((d - yearStart) / 86400000) + 1) / 7);
                    }
                }">

                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl hover:bg-blue-50 text-blue-500 focus:outline-none transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="hidden md:flex flex-col border-l border-blue-100 pl-4">
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-black text-blue-900 tracking-tight" x-text="formatWaktu"></span>
                            <span class="bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-lg font-bold uppercase tracking-wider shadow-sm shadow-blue-200">
                                Minggu Ke-<span x-text="mingguKe"></span>
                            </span>
                        </div>
                        <span class="text-xs text-blue-400 font-bold uppercase tracking-widest" x-text="formatTanggal"></span>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-none mb-1">Laundry Melati</p>
                        <span class="text-sm font-black text-blue-600">Laundry Melati</span>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-100 border-2 border-white text-sm">
                        👤
                    </div>
                </div>
            </header>

            <main class="p-6 lg:p-8">
                <div class="bg-white rounded-3xl shadow-sm border border-blue-50 overflow-hidden p-6 lg:p-8">
                    @if (isset($header))
                    <div class="mb-8 border-b border-gray-100 pb-4">
                        {{ $header }}
                    </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>

</html>