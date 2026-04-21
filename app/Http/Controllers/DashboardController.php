<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;    // Tambahkan ini
use App\Models\Pengeluaran;  // Tambahkan ini

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->format('Y-m-d');

        // Statistik Keuangan & Operasional
        $pendapatanHariIni = Transaksi::whereDate('created_at', $hariIni)
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        $piutangHariIni = Transaksi::whereDate('created_at', $hariIni)
            ->where('status_pembayaran', 'belum_bayar')
            ->sum('total_harga');

        $pengeluaranHariIni = Pengeluaran::whereDate('tanggal', $hariIni)->sum('nominal');
        $cucianProses = Transaksi::whereIn('status', ['proses', 'cuci', 'setrika'])->count();
        $belumBayarCount = Transaksi::where('status_pembayaran', 'belum_bayar')->count();

        // AMBIL DATA ORDERAN TERBARU (HANYA HARI INI)
        $transaksiHariIni = Transaksi::with(['pelanggan', 'layanan'])
            ->whereDate('created_at', $hariIni)
            ->latest()
            ->get();

        return view('dashboard', compact(
            'pendapatanHariIni',
            'piutangHariIni',
            'pengeluaranHariIni',
            'cucianProses',
            'belumBayarCount',
            'transaksiHariIni'
        ));
    }
}
