<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Layanan Baru</h2>
        <p class="text-sm text-gray-500 mt-1">Silakan isi detail paket layanan laundry di bawah ini.</p>
    </x-slot>

    <form action="{{ route('layanan.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Layanan</label>
            <input type="text" name="nama_layanan" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="Contoh: Cuci Setrika Komplit" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                <input type="number" name="harga" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="Contoh: 7000" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tipe Satuan</label>
                <select name="tipe_harga" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="kg">Per Kilogram (Kg)</option>
                    <option value="pcs">Per Potong (Pcs)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nilai Estimasi</label>
                <input type="number" name="estimasi_value" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" placeholder="Contoh: 2" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Satuan Estimasi</label>
                <select name="estimasi_type" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="hari">Hari</option>
                    <option value="jam">Jam</option>
                </select>
            </div>
        </div>

        <div class="pt-6 flex space-x-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl shadow-md transition-all">Simpan Layanan</button>
            <a href="{{ route('layanan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-xl transition-all">Batal</a>
        </div>
    </form>
</x-app-layout>