<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Edit Transaksi: {{ $transaksi->kode_invoice }}</h2>
    </x-slot>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status Pembayaran</label>
                        <select name="status_pembayaran" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="belum_bayar" {{ $transaksi->status_pembayaran == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="lunas" {{ $transaksi->status_pembayaran == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status Cucian</label>
                        <select name="status" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            @foreach(['proses', 'cuci', 'setrika', 'selesai', 'diambil'] as $st)
                            <option value="{{ $st }}" {{ $transaksi->status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 rounded-3xl">
                    <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">Ringkasan Order</h4>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p>Pelanggan: <span class="font-bold text-gray-800">{{ $transaksi->pelanggan->nama }}</span></p>
                        <p>Layanan: <span class="font-bold text-gray-800">{{ $transaksi->layanan->nama_layanan }}</span></p>
                        <p>Jumlah: <span class="font-bold text-gray-800">{{ $transaksi->qty }} Kg/Pcs</span></p>
                        <p class="pt-4 text-lg">Total: <span class="font-bold text-blue-600">Rp {{ number_format($transaksi->total_harga) }}</span></p>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white font-bold px-8 py-3 rounded-xl">Simpan Perubahan</button>
                <a href="{{ route('transaksi.index') }}" class="bg-gray-100 text-gray-600 font-bold px-8 py-3 rounded-xl">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>