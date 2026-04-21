<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport; // Pastikan file ini sudah dibuat

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $search = $request->input('search');
        $statusSah = ['LUNAS', 'lunas', 'SELESAI', 'selesai', 'DIAMBIL', 'diambil'];

        // Query Dasar Pendapatan
        $baseQuery = Transaksi::with(['pelanggan', 'layanan'])
            ->whereIn('status', $statusSah)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_invoice', 'like', "{$search}%")
                        ->orWhereHas('pelanggan', function ($p) use ($search) {
                            $p->where('nama', 'like', "{$search}%");
                        });
                });
            });

        // 1. Laporan Harian
        $queryHarian = (clone $baseQuery)->whereDate('created_at', $tanggal);
        $totalHarian = $queryHarian->sum('total_harga');
        $harian = $queryHarian->latest()->paginate(20, ['*'], 'harian_page')->withQueryString();
        $totalPengeluaranHarian = Pengeluaran::whereDate('tanggal', $tanggal)->sum('nominal');

        // 2. Laporan Mingguan
        $startWeek = Carbon::parse($tanggal)->startOfWeek()->startOfDay();
        $endWeek = Carbon::parse($tanggal)->endOfWeek()->endOfDay();
        $queryMingguan = (clone $baseQuery)->whereBetween('created_at', [$startWeek, $endWeek]);
        $totalMingguan = $queryMingguan->sum('total_harga');
        $mingguan = $queryMingguan->latest()->paginate(20, ['*'], 'mingguan_page')->withQueryString();
        $totalPengeluaranMingguan = Pengeluaran::whereBetween('tanggal', [$startWeek, $endWeek])->sum('nominal');

        // 3. Laporan Bulanan
        $bulan = Carbon::parse($tanggal)->month;
        $tahun = Carbon::parse($tanggal)->year;
        $queryBulanan = (clone $baseQuery)->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);
        $totalBulanan = $queryBulanan->sum('total_harga');
        $bulanan = $queryBulanan->latest()->paginate(20, ['*'], 'bulanan_page')->withQueryString();
        $totalPengeluaranBulanan = Pengeluaran::whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->sum('nominal');

        return view('laporan.index', compact(
            'harian',
            'totalHarian',
            'totalPengeluaranHarian',
            'mingguan',
            'totalMingguan',
            'totalPengeluaranMingguan',
            'bulanan',
            'totalBulanan',
            'totalPengeluaranBulanan',
            'tanggal',
            'search'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $tab = $request->tab ?? 'harian';
        $statusSah = ['LUNAS', 'lunas', 'SELESAI', 'selesai', 'DIAMBIL', 'diambil'];

        $queryPendapatan = Transaksi::with(['pelanggan', 'layanan'])->whereIn('status', $statusSah);
        $queryPengeluaran = Pengeluaran::query();

        if ($tab == 'mingguan') {
            $start = Carbon::parse($tanggal)->startOfWeek();
            $end = Carbon::parse($tanggal)->endOfWeek();
            $pendapatan = $queryPendapatan->whereBetween('created_at', [$start, $end])->get();
            $pengeluaran = $queryPengeluaran->whereBetween('tanggal', [$start, $end])->get();
            $labelPeriode = "Mingguan (" . $start->format('d M') . " - " . $end->format('d M Y') . ")";
        } elseif ($tab == 'bulanan') {
            $bulan = Carbon::parse($tanggal)->month;
            $tahun = Carbon::parse($tanggal)->year;
            $pendapatan = $queryPendapatan->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun)->get();
            $pengeluaran = $queryPengeluaran->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->get();
            $labelPeriode = "Bulanan (" . Carbon::parse($tanggal)->translatedFormat('F Y') . ")";
        } else {
            $pendapatan = $queryPendapatan->whereDate('created_at', $tanggal)->get();
            $pengeluaran = $queryPengeluaran->whereDate('tanggal', $tanggal)->get();
            $labelPeriode = Carbon::parse($tanggal)->translatedFormat('l, d F Y');
        }

        $pdf = Pdf::loadView('laporan.pdf', compact('pendapatan', 'pengeluaran', 'tanggal', 'labelPeriode', 'tab'));
        return $pdf->download('Laporan_' . ucfirst($tab) . '_' . $tanggal . '.pdf');
    }

    /**
     * TAMBAHKAN FUNGSI INI UNTUK FIX ERROR EXCEL
     */
    public function exportExcel(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $tab = $request->tab ?? 'harian';

        // Kita kirim parameter ke class LaporanExport
        return Excel::download(new LaporanExport($tanggal, $tab), 'Laporan_Laundry_' . ucfirst($tab) . '_' . $tanggal . '.xlsx');
    }
}
