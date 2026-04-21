<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Penyesuaian agar Select2 mirip dengan gaya Tailwind kamu */
        .select2-container--default .select2-selection--single {
            border: 1px solid #D1D5DB !important;
            border-radius: 0.75rem !important;
            height: 50px !important;
            padding: 10px !important;
            background-color: #F9FAFB !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
        }
    </style>

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Buat Transaksi Baru</h2>
        <p class="text-sm text-gray-500 mt-1">Input orderan masuk dan hitung total harga secara otomatis.</p>
    </x-slot>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <form id="transaksiForm" action="{{ route('transaksi.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            @if ($errors->any())
            <div class="p-4 mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Invoice</label>
                        <input type="text" name="kode_invoice" value="{{ $invoice }}" class="w-full border border-gray-300 bg-gray-100 px-4 py-3 rounded-xl outline-none font-mono font-bold text-blue-600" readonly>
                    </div>

                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-200">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Pelanggan Terdaftar</label>
                        <select id="pelanggan_select" name="pelanggan_id" class="w-full select2 outline-none">
                            <option value="">-- Cari Nama atau No. HP --</option>
                            @foreach($pelanggans as $p)
                            <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }} ({{ $p->nomor_hp }})</option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-400 mt-2">* Gunakan kolom di atas untuk mencari pelanggan lama.</p>
                    </div>

                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink mx-4 text-gray-400 text-xs font-bold uppercase">Atau</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-blue-50 to-white border-2 border-dashed border-blue-200 rounded-3xl space-y-4">
                        <div class="flex items-center space-x-2">
                            <span class="p-1.5 bg-blue-500 rounded-lg text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </span>
                            <h3 class="text-sm font-bold text-blue-800 uppercase tracking-wider">Daftar Pelanggan Baru</h3>
                        </div>

                        <div class="space-y-3">
                            <input type="text" name="nama_baru" id="nama_baru" value="{{ old('nama_baru') }}" placeholder="Nama Lengkap" class="w-full border border-gray-300 px-4 py-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                            <input type="text" name="nomor_hp_baru" id="nomor_hp_baru" value="{{ old('nomor_hp_baru') }}" placeholder="Nomor WhatsApp" class="w-full border border-gray-300 px-4 py-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                            <textarea name="alamat_baru" id="alamat_baru" placeholder="Alamat Lengkap" rows="2" class="w-full border border-gray-300 px-4 py-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition-all">{{ old('alamat_baru') }}</textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status Pembayaran</label>
                        <select name="status_pembayaran" class="w-full border border-gray-300 bg-gray-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="belum_bayar" {{ old('status_pembayaran') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="lunas" {{ old('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas (Bayar Depan)</option>
                        </select>
                    </div>
                </div>

                <div class="p-6 bg-blue-50 rounded-3xl border border-blue-100 space-y-6 self-start">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Layanan</label>
                        <select id="layanan_select" name="layanan_id" class="w-full border border-gray-300 bg-white px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="" data-harga="0">-- Pilih Paket --</option>
                            @foreach($layanans as $l)
                            <option value="{{ $l->id }}" data-harga="{{ $l->harga }}" {{ old('layanan_id') == $l->id ? 'selected' : '' }}>
                                {{ $l->nama_layanan }} - Rp {{ number_format($l->harga) }}/{{ $l->tipe_harga }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Berat / Qty</label>
                            <input type="number" id="qty_input" name="qty" step="0.1" value="{{ old('qty', 1) }}" class="w-full border border-gray-300 bg-white px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Total Harga</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-500 font-bold">Rp</span>
                                <input type="text" id="total_tampilan" class="w-full border border-gray-300 bg-gray-100 pl-12 pr-4 py-3 rounded-xl outline-none font-bold text-xl text-gray-800" value="0" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 space-y-3">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg transition-all active:scale-95">
                            Selesaikan Transaksi
                        </button>

                        <button type="button" onclick="simpanDanCetak()" class="w-full bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold py-3 rounded-2xl transition-all flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            <span>Simpan & Cetak Resi (PDF)</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi Select2
            $('#pelanggan_select').select2();

            function hitungTotal() {
                const harga = $('#layanan_select option:selected').data('harga') || 0;
                const qty = $('#qty_input').val() || 0;
                const total = harga * qty;
                $('#total_tampilan').val(new Intl.NumberFormat('id-ID').format(total));
            }

            hitungTotal();

            $('#layanan_select, #qty_input').on('change input', function() {
                hitungTotal();
            });

            const pelangganSelect = $('#pelanggan_select');
            const inputsBaru = $('#nama_baru, #nomor_hp_baru, #alamat_baru');

            inputsBaru.on('input', function() {
                if ($('#nama_baru').val().trim() !== "" || $('#nomor_hp_baru').val().trim() !== "") {
                    pelangganSelect.val(null).trigger('change.select2');
                }
            });

            pelangganSelect.on('change', function() {
                if ($(this).val()) {
                    inputsBaru.val('');
                }
            });
        });

        function simpanDanCetak() {
            const form = document.getElementById('transaksiForm');

            // Cek validasi HTML5 (required dll)
            if (form.checkValidity()) {
                if (!document.querySelector('input[name="cetak_resi"]')) {
                    const inputCetak = document.createElement('input');
                    inputCetak.type = 'hidden';
                    inputCetak.name = 'cetak_resi';
                    inputCetak.value = '1';
                    form.appendChild(inputCetak);
                }
                form.submit();
            } else {
                form.reportValidity();
            }
        }
    </script>
</x-app-layout>