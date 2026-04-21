<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Manajemen Layanan</h2>
                <p class="text-sm text-gray-500">Atur daftar paket laundry dan harga</p>
            </div>
            <a href="{{ route('layanan.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-2xl shadow-md transition-all font-semibold flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Layanan
            </a>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto rounded-2xl border border-blue-50">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-blue-50 text-blue-700 uppercase text-xs font-bold tracking-wider">
                    <th class="px-6 py-4">Nama Layanan</th>
                    <th class="px-6 py-4 text-center">Harga / Satuan</th>
                    <th class="px-6 py-4 text-center">Estimasi Selesai</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($layanans as $l)
                <tr class="hover:bg-blue-50/50 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-700">
                        {{ $l->nama_layanan }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-gray-800 font-medium">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-lg ml-1">/{{ $l->tipe_harga }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                            {{ $l->estimasi_value }} {{ ucfirst($l->estimasi_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end items-center space-x-4">
                            <a href="{{ route('layanan.edit', $l->id) }}" class="text-blue-500 hover:text-blue-700 font-bold text-sm flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                                Edit
                            </a>

                            <form action="{{ route('layanan.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ $l->nama_layanan }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 font-bold text-sm flex items-center">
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
                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">
                        Belum ada layanan. Klik "Tambah Layanan" untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>