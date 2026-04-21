<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Transaksi</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola semua orderan laundry yang masuk.</p>
            </div>

            <div class="flex items-center space-x-3 w-full md:w-auto">
                <form action="{{ route('transaksi.index') }}" method="GET" class="relative flex-1 md:w-64">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari Invoice / Nama..."
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm">
                    <div class="absolute left-3 top-3">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </form>

                <a href="{{ route('transaksi.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition-all flex items-center space-x-2 text-sm shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Transaksi Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        @if(request('search'))
        <div class="px-6 py-3 bg-blue-50 border-b border-blue-100 flex justify-between items-center">
            <p class="text-sm text-blue-700">
                Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
            </p>
            <a href="{{ route('transaksi.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Hapus Filter</a>
        </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">No</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Invoice</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Layanan / Qty</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Total Harga</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Waktu Masuk</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Waktu Selesai</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transaksis as $index => $t)
                    <tr class="hover:bg-gray-50/50 transition-all">
                        <td class="px-4 py-4 text-center text-xs text-gray-400 font-medium">
                            {{ $transaksis->firstItem() + $index }}
                        </td>

                        <td class="px-4 py-4 font-mono font-bold text-blue-600 text-sm">{{ $t->kode_invoice }}</td>

                        <td class="px-4 py-4">
                            <div class="text-sm font-bold text-gray-800">{{ $t->pelanggan->nama ?? 'Umum' }}</div>
                            <div class="text-xs text-gray-400">{{ $t->pelanggan->nomor_hp ?? '-' }}</div>
                        </td>

                        <td class="px-4 py-4">
                            <div class="text-sm text-gray-700">{{ $t->layanan->nama_layanan ?? '-' }}</div>
                            <div class="text-xs font-bold text-gray-500">{{ $t->qty }} {{ $t->layanan->tipe_harga ?? 'Kg' }}</div>
                        </td>

                        <td class="px-4 py-4 text-sm font-bold text-gray-800">
                            Rp {{ number_format($t->total_harga) }}
                            <div class="text-[10px] uppercase {{ $t->status_pembayaran == 'lunas' ? 'text-green-500' : 'text-red-400' }}">
                                {{ str_replace('_', ' ', $t->status_pembayaran) }}
                            </div>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <div class="text-xs font-medium text-gray-600">
                                {{ $t->tgl_masuk ? \Carbon\Carbon::parse($t->tgl_masuk)->format('d M Y') : '-' }}
                            </div>
                            <div class="text-[10px] text-gray-400">
                                {{ $t->tgl_masuk ? \Carbon\Carbon::parse($t->tgl_masuk)->format('H:i') : '' }}
                            </div>
                        </td>

                        <td class="px-4 py-4 text-center">
                            @if($t->status == 'selesai' || $t->status == 'diambil')
                            <div class="text-[10px] text-green-500 uppercase font-bold">Selesai:</div>
                            <div class="text-xs font-bold text-green-600">
                                {{ $t->tgl_selesai_asli ? \Carbon\Carbon::parse($t->tgl_selesai_asli)->format('d M Y H:i') : '-' }}
                            </div>
                            @else
                            <div class="text-[10px] text-blue-400 uppercase font-bold">Estimasi:</div>
                            <div class="text-xs font-bold text-blue-600">
                                {{ $t->estimasi_selesai ? \Carbon\Carbon::parse($t->estimasi_selesai)->format('d M Y H:i') : '-' }}
                            </div>
                            @endif
                        </td>

                        <td class="px-4 py-4">
                            @php
                            $colors = [
                            'proses' => 'bg-yellow-100 text-yellow-700',
                            'cuci' => 'bg-blue-100 text-blue-700',
                            'setrika' => 'bg-purple-100 text-purple-700',
                            'selesai' => 'bg-green-100 text-green-700',
                            'diambil' => 'bg-gray-100 text-gray-700'
                            ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $colors[$t->status] ?? 'bg-gray-100' }}">
                                {{ $t->status }}
                            </span>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <div class="flex justify-center items-center space-x-2">
                                @if($t->status !== 'diambil')
                                <div class="flex border-r border-gray-200 pr-2 space-x-1">
                                    @if($t->status !== 'selesai')
                                    <form action="{{ route('transaksi.updateStatus', $t->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" title="Tandai Selesai" class="p-1.5 bg-green-50 text-green-600 rounded-md hover:bg-green-600 hover:text-white transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif

                                    @if($t->status === 'selesai')
                                    <form action="{{ route('transaksi.updateStatus', $t->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="diambil">
                                        <button type="submit" title="Sudah Diambil" class="p-1.5 bg-gray-100 text-gray-600 rounded-md hover:bg-gray-600 hover:text-white transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif

                                    @if($t->status_pembayaran !== 'lunas')
                                    <form action="{{ route('transaksi.updateStatus', $t->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="pembayaran" value="lunas">
                                        <button type="submit" title="Lunaskan" class="p-1.5 bg-blue-50 text-blue-600 rounded-md hover:bg-blue-600 hover:text-white transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                                @endif

                                <a href="{{ route('transaksi.cetak', $t->id) }}" class="p-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-200 transition-all" title="Cetak Resi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                </a>

                                <a href="{{ route('transaksi.edit', $t->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-all" title="Edit Transaksi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center text-gray-400 italic">Belum ada transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksis->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $transaksis->links() }}
        </div>
        @endif
    </div>

    @if(session('download_pdf'))
    <script>
        window.onload = function() {
            window.open("{{ session('download_pdf') }}", "_blank");
        }
    </script>
    @endif
</x-app-layout>