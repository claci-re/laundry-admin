<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $transaksis = Transaksi::with(['pelanggan', 'layanan'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // Mencari yang BERAWALAN huruf tersebut (Hapus % di depan)
                    $q->where('kode_invoice', 'LIKE', "{$search}%")
                        ->orWhereHas('pelanggan', function ($sub) use ($search) {
                            $sub->where('nama', 'LIKE', "{$search}%");
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString(); // KRITIKAL: Agar search tetap ada saat klik page 2, 3, dst.

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $layanans = Layanan::all();

        // 1. Ambil waktu sekarang
        $tglSekarang = date('Ymd');
        $tahunSekarang = date('Y');

        // 2. Hitung jumlah transaksi yang sudah ada di TAHUN ini
        $jumlahTransaksiTahunan = Transaksi::whereYear('tgl_masuk', $tahunSekarang)->count();
        $nextNomer = $jumlahTransaksiTahunan + 1;

        // 3. Generate 4 digit angka urut (Contoh: 0001)
        $nomorUrutAngka = str_pad($nextNomer, 4, '0', STR_PAD_LEFT);

        // 4. Logika Generate 2 Huruf Urut (AA, AB, AC... dst)
        // Kita gunakan pembagian untuk huruf pertama dan sisa bagi untuk huruf kedua
        $huruf1 = chr(65 + intdiv($jumlahTransaksiTahunan, 26)); // Akan berubah jadi B setelah 26 transaksi
        $huruf2 = chr(65 + ($jumlahTransaksiTahunan % 26));      // Akan berputar A-Z setiap 1 transaksi

        $seriHuruf = $huruf1 . $huruf2;

        // 5. Gabungkan semua (Hasil: INV-20260405-0001AA)
        $invoice = 'INV-' . $tglSekarang . '-' . $nomorUrutAngka . $seriHuruf;

        return view('transaksi.create', compact('pelanggans', 'layanans', 'invoice'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'kode_invoice' => 'required|unique:transaksis,kode_invoice',
            'layanan_id' => 'required|exists:layanans,id',
            'qty' => 'required|numeric|min:0.1',
            'pelanggan_id' => 'required_without:nama_baru',
            'nama_baru' => 'required_without:pelanggan_id',
        ], [
            'layanan_id.required' => 'Silahkan pilih paket layanan',
            'pelanggan_id.required_without' => 'Pilih pelanggan yang sudah ada atau isi data pelanggan baru.',
            'nama_baru.required_without' => 'Nama pelanggan baru harus diisi jika tidak memilih pelanggan lama.',
        ]);

        // 2. Logika Pelanggan
        $pelangganId = $request->pelanggan_id;
        if (!$pelangganId && $request->nama_baru) {
            $newPelanggan = \App\Models\Pelanggan::create([
                'nama' => $request->nama_baru,
                'nomor_hp' => $request->nomor_hp_baru,
                'alamat' => $request->alamat_baru,
            ]);
            $pelangganId = $newPelanggan->id;
        }

        // 3. Hitung Harga & Estimasi Selesai (FIXED BUG JAM/HARI)
        $layanan = Layanan::findOrFail($request->layanan_id);
        $total_harga = $layanan->harga * $request->qty;

        $tgl_masuk = Carbon::now();
        $estimasi_value = (int) ($layanan->estimasi_value ?? 1);
        $estimasi_selesai = $tgl_masuk->copy();

        // Cek tipe estimasi dari database (jam atau hari)
        if (strtolower($layanan->estimasi_type) == 'jam') {
            $estimasi_selesai->addHours($estimasi_value);
        } else {
            $estimasi_selesai->addDays($estimasi_value);
        }

        // 4. Simpan Transaksi
        $transaksi = Transaksi::create([
            'kode_invoice' => $request->kode_invoice,
            'pelanggan_id' => $pelangganId,
            'layanan_id' => $request->layanan_id,
            'qty' => $request->qty,
            'total_harga' => $total_harga,
            'tgl_masuk' => $tgl_masuk,
            'estimasi_selesai' => $estimasi_selesai,
            'status_pembayaran' => $request->status_pembayaran,
            'status' => 'proses',
        ]);

        // 5. Jika klik Simpan & Cetak
        if ($request->has('cetak_resi')) {
            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil disimpan!')
                ->with('download_pdf', route('transaksi.cetak', $transaksi->id));
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $transaksi->update($request->only(['status_pembayaran', 'status']));
        return redirect()->route('transaksi.index')->with('success', 'Status transaksi diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi dihapus!');
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])->findOrFail($id);
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksi'));
        return $pdf->download('Resi-' . $transaksi->kode_invoice . '.pdf');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        if ($request->has('status')) {
            $dataUpdate = ['status' => $request->status];

            if ($request->status == 'selesai') {
                $dataUpdate['tgl_selesai_asli'] = now();
            }

            $transaksi->update($dataUpdate);
        }

        if ($request->has('pembayaran')) {
            $transaksi->update(['status_pembayaran' => $request->pembayaran]);
        }

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}
