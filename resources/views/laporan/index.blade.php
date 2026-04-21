<x-app-layout>
    {{-- Tambahkan CSS Flatpickr di slot head jika ada, atau taruh di sini --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-blue-800 leading-tight">
                    📊 Laporan Keuangan Laundry
                </h2>
                <p class="text-blue-500 text-sm">Data Tanggal: <b>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</b></p>
            </div>

            <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl shadow-sm border border-blue-50">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari invoice/pelanggan..."
                    class="rounded-xl border-gray-100 focus:ring-blue-500 text-sm text-gray-600 w-full md:w-48">

                {{-- Input Tanggal yang sudah dimodifikasi --}}
                <div class="relative">
                    <input type="text" id="datepicker" name="tanggal" value="{{ $tanggal }}"
                        class="rounded-xl border-gray-100 focus:ring-blue-500 text-sm text-gray-600 bg-gray-50 cursor-pointer w-full md:w-56"
                        placeholder="Pilih Tanggal">
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl text-sm font-bold transition-all shadow-md">
                    Filter
                </button>
            </form>
        </div>
    </x-slot>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .pagination-wrapper nav div div span,
        .pagination-wrapper nav div div a {
            border-radius: 0.75rem !important;
            margin: 0 2px;
        }

        /* Custom style untuk flatpickr agar senada dengan UI kamu */
        .flatpickr-calendar {
            border-radius: 1.5rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #e5e7eb !important;
            padding: 5px;
        }
    </style>

    <div x-data="{ tab: 'harian' }" class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex p-1 bg-blue-50 rounded-2xl w-fit">
                <button @click="tab = 'harian'" :class="tab === 'harian' ? 'bg-white text-blue-600 shadow-sm' : 'text-blue-400 hover:text-blue-600'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all">Harian</button>
                <button @click="tab = 'mingguan'" :class="tab === 'mingguan' ? 'bg-white text-blue-600 shadow-sm' : 'text-blue-400 hover:text-blue-600'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all">Mingguan</button>
                <button @click="tab = 'bulanan'" :class="tab === 'bulanan' ? 'bg-white text-blue-600 shadow-sm' : 'text-blue-400 hover:text-blue-600'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all">Bulanan</button>
            </div>

            <div class="flex gap-2">
                <a :href="'{{ route('laporan.pdf') }}?tanggal={{ $tanggal }}&tab=' + tab"
                    class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>PDF</span>
                </a>

                <a :href="'{{ route('laporan.excel') }}?tanggal={{ $tanggal }}&tab=' + tab"
                    class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Excel</span>
                </a>
            </div>
        </div>

        {{-- Section Ringkasan Laba --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-blue-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Laba Bersih Hari Ini</p>
                <h3 class="text-2xl font-black mt-1 text-blue-600">Rp {{ number_format($totalHarian - $totalPengeluaranHarian, 0, ',', '.') }}</h3>
                <div class="mt-2 flex justify-between text-[10px] font-medium border-t pt-2">
                    <span class="text-emerald-500">In: Rp {{ number_format($totalHarian, 0, ',', '.') }}</span>
                    <span class="text-rose-500">Out: Rp {{ number_format($totalPengeluaranHarian, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-emerald-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Laba Bersih Minggu Ini</p>
                <h3 class="text-2xl font-black mt-1 text-emerald-600">Rp {{ number_format($totalMingguan - $totalPengeluaranMingguan, 0, ',', '.') }}</h3>
                <div class="mt-2 flex justify-between text-[10px] font-medium border-t pt-2">
                    <span class="text-emerald-500">In: Rp {{ number_format($totalMingguan, 0, ',', '.') }}</span>
                    <span class="text-rose-500">Out: Rp {{ number_format($totalPengeluaranMingguan, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-indigo-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Laba Bersih Bulan Ini</p>
                <h3 class="text-2xl font-black mt-1 text-indigo-600">Rp {{ number_format($totalBulanan - $totalPengeluaranBulanan, 0, ',', '.') }}</h3>
                <div class="mt-2 flex justify-between text-[10px] font-medium border-t pt-2">
                    <span class="text-emerald-500">In: Rp {{ number_format($totalBulanan, 0, ',', '.') }}</span>
                    <span class="text-rose-500">Out: Rp {{ number_format($totalPengeluaranBulanan, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-blue-50 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-700" x-text="'Detail Laporan ' + tab.charAt(0).toUpperCase() + tab.slice(1)"></h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold italic text-center">No</th>
                            <th class="px-6 py-4 font-semibold italic">Invoice</th>
                            <th class="px-6 py-4 font-semibold italic">Pelanggan</th>
                            <th class="px-6 py-4 font-semibold italic">Layanan</th>
                            <th class="px-6 py-4 font-semibold italic">Total</th>
                            <th class="px-6 py-4 font-semibold italic text-blue-600">Tanggal / Jam</th>
                        </tr>
                    </thead>

                    <tbody x-show="tab === 'harian'" class="divide-y divide-gray-50">
                        @forelse($harian as $index => $item)
                        <tr class="hover:bg-blue-50/50 transition-colors text-sm">
                            <td class="px-6 py-4 text-center text-gray-400">{{ $harian->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-blue-600 italic">{{ $item->kode_invoice }}</td>
                            <td class="px-6 py-4 font-medium">{{ $item->pelanggan->nama ?? 'Umum' }}</td>
                            <td class="px-6 py-4">{{ $item->layanan->nama_layanan ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-xs">
                                <span class="text-gray-700 font-medium block">{{ $item->created_at->format('d/m/Y') }}</span>
                                <span class="text-blue-500 font-bold">{{ $item->created_at->format('H:i:s') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tbody x-show="tab === 'mingguan'" x-cloak class="divide-y divide-gray-50">
                        @forelse($mingguan as $index => $item)
                        <tr class="hover:bg-blue-50/50 transition-colors text-sm">
                            <td class="px-6 py-4 text-center text-gray-400">{{ $mingguan->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-blue-600 italic">{{ $item->kode_invoice }}</td>
                            <td class="px-6 py-4 font-medium">{{ $item->pelanggan->nama ?? 'Umum' }}</td>
                            <td class="px-6 py-4">{{ $item->layanan->nama_layanan ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-xs">
                                <span class="text-gray-700 font-medium block">{{ $item->created_at->format('d/m/Y') }}</span>
                                <span class="text-blue-500 font-bold">{{ $item->created_at->format('H:i:s') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tbody x-show="tab === 'bulanan'" x-cloak class="divide-y divide-gray-50">
                        @forelse($bulanan as $index => $item)
                        <tr class="hover:bg-blue-50/50 transition-colors text-sm">
                            <td class="px-6 py-4 text-center text-gray-400">{{ $bulanan->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-blue-600 italic">{{ $item->kode_invoice }}</td>
                            <td class="px-6 py-4 font-medium">{{ $item->pelanggan->nama ?? 'Umum' }}</td>
                            <td class="px-6 py-4">{{ $item->layanan->nama_layanan ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-xs">
                                <span class="text-gray-700 font-medium block">{{ $item->created_at->format('d/m/Y') }}</span>
                                <span class="text-blue-500 font-bold">{{ $item->created_at->format('H:i:s') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-gray-50/50 border-t border-gray-50 pagination-wrapper">
                <div x-show="tab === 'harian'">{{ $harian->links() }}</div>
                <div x-show="tab === 'mingguan'" x-cloak>{{ $mingguan->links() }}</div>
                <div x-show="tab === 'bulanan'" x-cloak>{{ $bulanan->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Script Flatpickr --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#datepicker", {
                locale: "id", // Bahasa Indonesia
                altInput: true,
                altFormat: "l, d F Y", // Minggu, 05 April 2026
                dateFormat: "Y-m-d", // Format kirim ke DB: 2026-04-05
                disableMobile: "true"
            });
        });
    </script>
</x-app-layout>