<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Resi Laundry - {{ $transaksi->kode_invoice }}</title>
    <style>
        @page {
            margin: 1cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #374151;
            line-height: 1.5;
        }

        .header-container {
            border-bottom: 2px solid #1e40af;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .header-container h2 {
            margin: 0;
            color: #1e3a8a;
            font-size: 20px;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .label {
            color: #9ca3af;
            text-transform: uppercase;
            font-size: 9px;
            font-weight: bold;
        }

        .value {
            font-size: 12px;
            color: #111827;
            font-weight: bold;
        }

        .invoice-badge {
            background-color: #eff6ff;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: 'Courier', monospace;
            border: 1px solid #dbeafe;
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table.main-table th {
            background-color: #1e40af;
            color: #ffffff;
            text-align: left;
            padding: 10px;
            text-transform: uppercase;
        }

        table.main-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .total-section {
            width: 200px;
            float: right;
            background-color: #1e40af;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: right;
        }

        .total-label {
            font-size: 10px;
            display: block;
            opacity: 0.8;
        }

        .total-value {
            font-size: 16px;
            font-weight: bold;
        }

        .clear {
            clear: both;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px dashed #e5e7eb;
            padding-top: 10px;
        }

        .est-box {
            margin-top: 10px;
            padding: 10px;
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #166534;
            display: inline-block;
            border-radius: 5px;
        }

        .payment-info {
            margin-top: 8px;
            font-size: 10px;
            color: #4b5563;
        }
    </style>
</head>

<body>
    <div class="header-container">
        <h2>LAUNDRY MELATI</h2>
        <p style="margin: 2px 0; color: #6b7280;">Struk Bukti Transaksi Resmi</p>
        <p style="margin: 2px 0; color: #6b7280;">Komplek Griya Damai Indah Jl. Melati</p>
        <p style="margin: 2px 0; color: #6b7280;">HP/WA - 0812 782 3929</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="50%">
                <span class="label">No. Invoice</span><br>
                <span class="invoice-badge">{{ $transaksi->kode_invoice }}</span>
            </td>
            <td width="50%" align="right">
                <span class="label">Tanggal Masuk</span><br>
                <span class="value">{{ \Carbon\Carbon::parse($transaksi->tgl_masuk)->format('d/m/Y H:i') }}</span>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 15px;">
                <span class="label">Pelanggan</span><br>
                <span class="value">{{ $transaksi->pelanggan->nama }}</span>
            </td>
            <td style="padding-top: 15px;" align="right">
                <span class="label">Status Pembayaran</span><br>
                <span class="value" style="text-transform: uppercase; color: {{ $transaksi->status_pembayaran == 'lunas' ? '#166534' : '#991b1b' }};">
                    {{ str_replace('_', ' ', $transaksi->status_pembayaran) }}
                </span>
            </td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th>Layanan / Item</th>
                <th width="20%">Qty</th>
                <th width="30%" style="text-align: right;">Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <span style="font-weight: bold; color: #111827;">{{ $transaksi->layanan->nama_layanan }}</span>
                </td>
                <td>{{ $transaksi->qty }} x Rp {{ number_format($transaksi->layanan->harga, 0, ',', '.') }}</td>
                <td align="right" style="font-weight: bold;">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="float: left;">
        <div class="est-box">
            <strong>Estimasi Selesai:</strong> {{ \Carbon\Carbon::parse($transaksi->estimasi_selesai)->translatedFormat('d F Y') }}
        </div>

        <div class="payment-info">
            <strong>Pembayaran via Transfer:</strong><br>
            Bank BRI - 7975 0101 5646 530<br>
            A/N : M.Irdasyam Lubis
        </div>
    </div>

    <div class="total-section">
        <span class="total-label">TOTAL TAGIHAN</span>
        <span class="total-value">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
    </div>

    <div class="clear"></div>

    <div class="footer">
        <p>Harap simpan struk ini sebagai bukti pengambilan pakaian.<br>
            Terima kasih telah mempercayakan pakaian Anda kepada kami!</p>
        <p style="font-size: 8px; margin-top: 10px;">Dicetak otomatis oleh Laundry Melati pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>