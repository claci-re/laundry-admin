<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div x-show="show" x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 transform -translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                    <div class="flex items-end gap-[2px] h-4 mb-1">
                        <div class="w-[3px] bg-blue-500 animate-wave-1 rounded-full"></div>
                        <div class="w-[3px] bg-blue-400 animate-wave-2 rounded-full"></div>
                        <div class="w-[3px] bg-blue-300 animate-wave-3 rounded-full"></div>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-1">Ringkasan operasional Laundry Melati hari ini.</p>
            </div>

            <a href="{{ route('transaksi.create') }}"
                class="animate-bounce-slow bg-blue-600 text-white font-bold px-6 py-3 rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 300)">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @php
            $stats = [
            ['title' => 'Uang Masuk (Lunas)', 'val' => 'Rp ' . number_format($pendapatanHariIni), 'color' => 'blue', 'tag' => 'CASH'],
            ['title' => 'Pengeluaran Hari Ini', 'val' => 'Rp ' . number_format($pengeluaranHariIni), 'color' => 'red', 'tag' => 'KELUAR'],
            ['title' => 'Cucian Diproses', 'val' => $cucianProses . ' Order', 'color' => 'yellow', 'tag' => 'KERJA'],
            ['title' => 'Total Piutang', 'val' => 'Rp ' . number_format($piutangHariIni), 'color' => 'purple', 'tag' => 'PIUTANG']
            ];
            @endphp

            @foreach($stats as $index => $stat)
            <div x-show="loaded"
                class="relative overflow-hidden bg-white p-6 rounded-3xl border border-{{ $stat['color'] }}-50 shadow-sm hover:shadow-md transition-all duration-500">

                <div class="absolute -bottom-2 -right-2 opacity-10">
                    <div class="flex items-end gap-1 h-12">
                        <div class="w-2 bg-{{ $stat['color'] }}-600 animate-wave-1 rounded-full"></div>
                        <div class="w-2 bg-{{ $stat['color'] }}-600 animate-wave-2 rounded-full"></div>
                        <div class="w-2 bg-{{ $stat['color'] }}-600 animate-wave-3 rounded-full"></div>
                        <div class="w-2 bg-{{ $stat['color'] }}-600 animate-wave-2 rounded-full"></div>
                    </div>
                </div>

                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 font-medium">{{ $stat['title'] }}</p>
                        <span class="px-2 py-1 bg-{{ $stat['color'] == 'blue' ? 'green' : $stat['color'] }}-50 text-{{ $stat['color'] == 'blue' ? 'green' : $stat['color'] }}-600 rounded-lg text-[9px] font-bold tracking-widest">{{ $stat['tag'] }}</span>
                    </div>
                    <h3 class="text-2xl font-bold text-{{ $stat['color'] }}-600 mt-2">{{ $stat['val'] }}</h3>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" x-show="loaded">
            <div class="px-8 py-5 border-b border-gray-50 flex justify-between items-center bg-white">
                <h3 class="font-bold text-gray-800 flex items-center gap-3">
                    <div class="flex items-center gap-[3px] h-5">
                        <div class="w-1 bg-blue-600 animate-wave-1 rounded-full"></div>
                        <div class="w-1 bg-blue-600 animate-wave-2 rounded-full"></div>
                        <div class="w-1 bg-blue-600 animate-wave-3 rounded-full"></div>
                        <div class="w-1 bg-blue-600 animate-wave-1 rounded-full"></div>
                    </div>
                    5 Orderan Terbaru Hari Ini
                </h3>
            </div>
            <div class="overflow-x-auto text-sm">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 font-bold uppercase text-[10px] tracking-wider">
                            <th class="px-8 py-4 uppercase">Invoice</th>
                            <th class="px-8 py-4 uppercase">Pelanggan</th>
                            <th class="px-8 py-4 text-center uppercase">Status</th>
                            <th class="px-8 py-4 text-right uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        {{-- Batasi hanya 5 data terbaru --}}
                        @forelse($transaksiHariIni->take(5) as $tr)
                        <tr class="hover:bg-blue-50/30 transition-all group">
                            <td class="px-8 py-4 font-mono font-bold text-blue-600 group-hover:scale-105 transition-transform inline-block">#{{ $tr->kode_invoice }}</td>
                            <td class="px-8 py-4 font-bold text-gray-800">{{ $tr->pelanggan->nama ?? 'Umum' }}</td>
                            <td class="px-8 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase {{ $tr->status == 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $tr->status }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-right font-black text-gray-800">Rp {{ number_format($tr->total_harga) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-gray-400 italic font-medium">Hening... belum ada orderan hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        /* Keyframes untuk Animasi Wave Kayak Musik */
        @keyframes wave-1 {

            0%,
            100% {
                height: 40%;
            }

            50% {
                height: 100%;
            }
        }

        @keyframes wave-2 {

            0%,
            100% {
                height: 70%;
            }

            50% {
                height: 30%;
            }
        }

        @keyframes wave-3 {

            0%,
            100% {
                height: 20%;
            }

            50% {
                height: 80%;
            }
        }

        .animate-wave-1 {
            animation: wave-1 0.8s ease-in-out infinite;
        }

        .animate-wave-2 {
            animation: wave-2 1.1s ease-in-out infinite;
        }

        .animate-wave-3 {
            animation: wave-3 0.9s ease-in-out infinite;
        }

        @keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(-5%);
            }

            50% {
                transform: translateY(0);
            }
        }

        .animate-bounce-slow {
            animation: bounce-slow 3s infinite;
        }
    </style>
</x-app-layout>