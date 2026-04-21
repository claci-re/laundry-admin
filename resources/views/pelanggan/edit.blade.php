<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Data Pelanggan</h2>
                <p class="text-sm text-gray-500 mt-1">Mengubah data profil: <span class="font-bold text-blue-600">{{ $pelanggan->nama }}</span></p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" class="p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- Bagian 1: Informasi Profil --}}
            <div class="space-y-6">
                <div class="flex items-center space-x-3 pb-2 border-b border-gray-50">
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-700 text-lg">Informasi Profil</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ $pelanggan->nama }}"
                            class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                            placeholder="Masukkan nama..." required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nomor HP / WhatsApp</label>
                        <input type="text" name="nomor_hp" value="{{ $pelanggan->nomor_hp }}"
                            class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                            placeholder="0812..." required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3"
                        class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="Masukkan alamat lengkap...">{{ $pelanggan->alamat }}</textarea>
                </div>
            </div>

            {{-- Bagian 2: Preferensi & Statistik (Baru Ditambahkan) --}}
            <div class="space-y-6 pt-4">
                <div class="flex items-center space-x-3 pb-2 border-b border-gray-50">
                    <div class="p-2 bg-yellow-50 text-yellow-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-700 text-lg">Preferensi & Statistik</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Layanan Favorit</label>
                        <select name="layanan_id" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none appearance-none transition-all">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($layanans as $l)
                            <option value="{{ $l->id }}" {{ $pelanggan->layanan_id == $l->id ? 'selected' : '' }}>
                                {{ $l->nama_layanan }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Total Berat (Kg)</label>
                        <div class="relative">
                            <input type="number" name="total_kg" value="{{ $pelanggan->total_kg ?? 0 }}"
                                class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            <span class="absolute right-4 top-3 text-gray-400">Kg</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Total Transaksi</label>
                        <div class="relative">
                            <input type="number" name="total_transaksi" value="{{ $pelanggan->total_transaksi ?? 0 }}"
                                class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            <span class="absolute right-4 top-3 text-gray-400 text-sm">Order</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="pt-8 flex items-center space-x-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-10 py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-95 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11l5 5m0-5l-5 5"></path>
                    </svg>
                    Update Pelanggan
                </button>
                <a href="{{ route('pelanggan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-10 py-4 rounded-2xl transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>