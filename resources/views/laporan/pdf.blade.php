<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Laundry - {{ $tanggal }}</title>
    <style>
        @page {
            margin: 1.5cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #374151;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .header-container {
            border-bottom: 3px double #1e40af;
            padding-bottom: 15px;
            margin-bottom: 25px;
            position: relative;
        }

        .header-container h2 {
            margin: 0;
            color: #1e3a8a;
            font-size: 22px;
            letter-spacing: 1px;
            text-align: center;
            text-transform: uppercase;
        }

        .header-container p {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 12px;
            text-align: center;
        }

        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-left {
            float: left;
            width: 50%;
        }

        .info-right {
            float: right;
            width: 50%;
            text-align: right;
        }

        .clear {
            clear: both;
        }

        .label {
            color: #9ca3af;
            text-transform: uppercase;
            font-size: 8px;
            font-weight: bold;
            display: block;
            margin-bottom: -2px;
        }

        .value {
            font-size: 11px;
            color: #1f2937;
            font-weight: bold;
        }

        h3.section-title {
            color: #1e40af;
            font-size: 12px;
            text-transform: uppercase;
            border-left: 4px solid #1e40af;
            padding-left: 8px;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        table.main-table th {
            background-color: #1e40af;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 12px 8px;
            border: none;
        }

        table.main-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        table.main-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .invoice-badge {
            background-color: #eff6ff;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: 'Courier', monospace;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #dbeafe;
        }

        .customer-name {
            font-weight: bold;
            color: #111827;
        }

        .service-name {
            color: #4b5563;
            font-style: italic;
        }

        .price {
            font-weight: bold;
            color: #111827;
        }

        /* Ringkasan Akhir */
        .summary-wrapper {
            margin-top: 20px;
            width: 250px;
            margin-left: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .summary-item {
            padding: 8px 12px;
            border-bottom: 1px solid #f3f4f6;
        }

        .total-final {
            background-color: #1e40af;
            color: white;
            padding: 10px 12px;
            font-weight: bold;
            font-size: 12px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
        }
    </style>
</head>

<body>
    <div class="header-container">
        <h2>Laporan Keuangan Laundry</h2>
        <p>Sistem Administrasi Laundry Modern</p>
    </div>

    <div class="summary-box">
        <div class="info-left">
            <span class="label">Periode Laporan ({{ ucfirst($tab ?? 'harian') }})</span>
            <span class="value">{{ $labelPeriode ?? \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</span>
        </div>
        <div class="info-right">
            <span class="label">Waktu Cetak</span>
            <span class="value">{{ now()->format('d/m/Y H:i') }} WIB</span>
        </div>
        <div class="clear"></div>
    </div>

    <h3 class="section-title">1. Rincian Pendapatan</h3>
    <table class="main-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">#</th>
                <th width="20%">No. Invoice</th>
                <th>Pelanggan</th>
                <th width="25%">Layanan</th>
                <th width="20%" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPendapatan = 0; @endphp
            @forelse($pendapatan as $index => $item)
            <tr>
                <td class="text-center" style="color: #9ca3af;">{{ $index + 1 }}</td>
                <td><span class="invoice-badge">{{ $item->kode_invoice }}</span></td>
                <td><span class="customer-name">{{ $item->pelanggan->nama ?? 'Umum' }}</span></td>
                <td><span class="service-name">{{ $item->layanan->nama_layanan ?? '-' }}</span></td>
                <td class="text-right"><span class="price">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</span></td>
            </tr>
            @php $totalPendapatan += $item->total_harga; @endphp
            @empty
            <tr>
                <td colspan="5" class="text-center" style="padding: 20px; color: #9ca3af;">Belum ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="section-title">2. Rincian Pengeluaran</h3>
    <table class="main-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">#</th>
                <th width="25%">Kategori</th>
                <th>Keterangan (Lain-lain)</th>
                <th width="20%" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPengeluaran = 0; @endphp
            @forelse($pengeluaran as $idx => $exp)
            <tr>
                <td class="text-center" style="color: #9ca3af;">{{ $idx + 1 }}</td>
                <td><span class="customer-name">{{ $exp->kategori }}</span></td>
                <td>{{ $exp->keterangan ?? '-' }}</td>
                <td class="text-right"><span class="price" style="color: #dc2626;">Rp {{ number_format($exp->nominal, 0, ',', '.') }}</span></td>
            </tr>
            @php $totalPengeluaran += $exp->nominal; @endphp
            @empty
            <tr>
                <td colspan="4" class="text-center" style="padding: 20px; color: #9ca3af;">Tidak ada pengeluaran hari ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-wrapper">
        <div class="summary-item">
            <span style="float: left; color: #6b7280;">Total Pendapatan</span>
            <span style="float: right; font-weight: bold;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            <div class="clear"></div>
        </div>
        <div class="summary-item">
            <span style="float: left; color: #6b7280;">Total Pengeluaran</span>
            <span style="float: right; font-weight: bold; color: #dc2626;">- Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
            <div class="clear"></div>
        </div>
        <div class="total-final">
            <span style="float: left;">LABA BERSIH</span>
            <span style="float: right;">Rp {{ number_format($totalPendapatan - $totalPengeluaran, 0, ',', '.') }}</span>
            <div class="clear"></div>
        </div>
    </div>

    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh sistem Laundry Admin — Dokumen Sah
    </div>
</body>

</html>