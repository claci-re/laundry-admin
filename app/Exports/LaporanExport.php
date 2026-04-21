<?php

namespace App\Exports;

use App\Models\Transaksi;
use App\Models\Pengeluaran; // Tambahkan ini agar pengeluaran ikut terhitung
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;
    protected $tab;

    // Tambahkan $tab agar export tahu mau cetak harian, mingguan, atau bulanan
    public function __construct($tanggal, $tab = 'harian')
    {
        $this->tanggal = $tanggal;
        $this->tab = $tab;
    }

    public function collection()
    {
        $statusSah = ['LUNAS', 'lunas', 'SELESAI', 'selesai', 'DIAMBIL', 'diambil'];
        $query = Transaksi::with(['pelanggan', 'layanan'])->whereIn('status', $statusSah);

        // Filter berdasarkan TAB yang dipilih user
        if ($this->tab == 'mingguan') {
            $start = Carbon::parse($this->tanggal)->startOfWeek();
            $end = Carbon::parse($this->tanggal)->endOfWeek();
            return $query->whereBetween('created_at', [$start, $end])->get();
        } elseif ($this->tab == 'bulanan') {
            $bulan = Carbon::parse($this->tanggal)->month;
            $tahun = Carbon::parse($this->tanggal)->year;
            return $query->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun)->get();
        } else {
            // Default Harian
            return $query->whereDate('created_at', $this->tanggal)->get();
        }
    }

    public function headings(): array
    {
        return [
            'Invoice',
            'Pelanggan',
            'Layanan',
            'Total Harga',
            'Tanggal Transaksi',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->kode_invoice,
            $transaksi->pelanggan->nama ?? 'Umum',
            $transaksi->layanan->nama_layanan ?? '-',
            'Rp ' . number_format($transaksi->total_harga, 0, ',', '.'),
            $transaksi->created_at->format('d/m/Y H:i'),
        ];
    }
}
