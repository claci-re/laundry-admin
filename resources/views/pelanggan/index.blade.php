<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Data Pelanggan</h2>
                <p class="text-sm text-gray-500">Kelola informasi profil dan riwayat pelanggan</p>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-3">
                {{-- Form Pencarian --}}
                <form action="{{ route('pelanggan.index') }}" method="GET" class="relative group w-full md:w-64">
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama pelanggan..."
                        class="pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all w-full shadow-sm">
                    <div class="absolute left-3.5 top-2.5 text-gray-400 group-focus-within:text-blue-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>

                <a href="{{ route('pelanggan.create') }}" class="w-full md:w-auto bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-2xl shadow-md transition-all font-semibold flex items-center justify-center whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Pelanggan
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Informasi Filter Aktif --}}
    @if(request('search'))
    <div class="mb-4 flex items-center justify-between bg-blue-50 border border-blue-100 p-3 rounded-2xl">
        <p class="text-sm text-blue-700">
            Menampilkan hasil untuk: <span class="font-bold">"{{ request('search') }}"</span>
        </p>
        <a href="{{ route('pelanggan.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 underline">Reset Pencarian</a>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-blue-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-50 text-blue-700 uppercase text-xs font-bold tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No.</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Layanan Favorit</th>
                        <th class="px-6 py-4 text-center">Statistik</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pelanggans as $p)
                    <tr class="hover:bg-blue-50/50 transition-colors row-pelanggan">
                        {{-- Kolom Nomor --}}
                        <td class="px-6 py-4 text-center text-sm font-medium text-gray-400">
                            {{ ($pelanggans->currentPage() - 1) * $pelanggans->perPage() + $loop->iteration }}
                        </td>

                        {{-- Kolom Pelanggan (Nama & WA) --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3 shadow-sm">
                                    {{ strtoupper(substr($p->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-800">{{ $p->nama }}</div>
                                    <div class="text-xs text-blue-500 font-medium">{{ $p->nomor_hp }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Kolom Alamat --}}
                        <td class="px-6 py-4">
                            <div class="text-xs text-gray-600 max-w-[200px] leading-relaxed">
                                @if($p->alamat)
                                <span class="line-clamp-2">{{ $p->alamat }}</span>
                                @else
                                <span class="text-gray-400 italic">Tidak ada alamat</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($p->layanan)
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                                {{ $p->layanan->nama_layanan }}
                            </span>
                            @else
                            <span class="text-gray-400 text-xs italic">Belum ada</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-6 text-center">
                                <div>
                                    <span class="block font-bold text-gray-800">{{ number_format($p->total_kg ?? 0, 0) }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Total Kg</span>
                                </div>
                                <div class="border-l border-gray-100 pl-6">
                                    <span class="block font-bold text-blue-600">{{ $p->total_transaksi ?? 0 }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Order</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-end items-center space-x-4">
                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="text-blue-500 hover:text-blue-700 font-bold text-sm flex items-center transition-colors">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                    Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pelanggan {{ $p->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 font-bold text-sm flex items-center transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">
                            @if(request('search'))
                            Tidak ada pelanggan yang ditemukan untuk "{{ request('search') }}".
                            @else
                            Belum ada pelanggan. Klik "Tambah Pelanggan" untuk memulai.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $pelanggans->appends(['search' => request('search')])->links() }}
        </div>
    </div>

    <style>
        .row-pelanggan {
            animation: fadeIn 0.3s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-app-layout>