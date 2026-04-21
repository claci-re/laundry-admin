<x-app-layout>
    {{-- CSS Flatpickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-blue-800 leading-tight">💸 Catat Pengeluaran</h2>
        </div>
    </x-slot>

    <style>
        .pagination-wrapper nav div div span,
        .pagination-wrapper nav div div a {
            border-radius: 0.75rem !important;
            margin: 0 2px;
        }

        .flatpickr-calendar {
            border-radius: 1.5rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #e5e7eb !important;
        }
    </style>

    <div class="py-12 space-y-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-3xl border border-blue-50 shadow-sm">
                <form action="{{ route('pengeluaran.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tanggal</label>
                        <input type="text" id="tanggal_pengeluaran" name="tanggal" value="{{ date('Y-m-d') }}"
                            class="w-full rounded-xl border-gray-100 focus:ring-blue-500 text-sm bg-gray-50 cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Kategori</label>
                        <select name="kategori" class="w-full rounded-xl border-gray-100 focus:ring-blue-500 text-sm">
                            <option value="Operasional">Operasional</option>
                            <option value="Sabun/Pewangi">Sabun/Pewangi</option>
                            <option value="Listrik/Air">Listrik/Air</option>
                            <option value="Gaji">Gaji</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" required placeholder="Contoh: 50000" class="w-full rounded-xl border-gray-100 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Keterangan</label>
                        <input type="text" name="keterangan" placeholder="Beli kopi, dll..." class="w-full rounded-xl border-gray-100 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-4 mt-2">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all shadow-md">
                            Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-blue-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4">Nominal</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($pengeluaran as $item)
                            <tr class="hover:bg-blue-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 italic">{{ $item->keterangan ?? '-' }}</td>
                                <td class="px-6 py-4 font-bold text-rose-600">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-400 hover:text-rose-600 transition-colors">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data pengeluaran.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="p-6 bg-gray-50/50 border-t border-gray-50 pagination-wrapper">
                    {{ $pengeluaran->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Script Flatpickr --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#tanggal_pengeluaran", {
                locale: "id",
                altInput: true,
                altFormat: "l, d F Y",
                dateFormat: "Y-m-d",
                defaultDate: "today"
            });
        });
    </script>
</x-app-layout>