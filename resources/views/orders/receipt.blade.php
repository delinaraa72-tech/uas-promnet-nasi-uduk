<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - {{ $order->kode_transaksi }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #111;
        }
        .receipt-container {
            max-width: 380px;
            margin: 0 auto;
            background: #fff;
            padding: 24px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-top: 5px solid #1B4332;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #1B4332;
        }
        .header p {
            margin: 4px 0;
            font-size: 12px;
            color: #555;
        }
        .divider {
            border-top: 1px dashed #999;
            margin: 12px 0;
        }
        .info-table, .items-table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .items-table th {
            text-align: left;
            border-bottom: 1px dashed #999;
            padding-bottom: 5px;
            font-size: 12px;
        }
        .items-table td {
            padding: 6px 0;
            vertical-align: top;
        }
        .total-row td {
            border-top: 1px dashed #999;
            padding-top: 8px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #1B4332;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 6px;
        }
        .actions {
            max-width: 380px;
            margin: 15px auto 0;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }
        .btn-print { background-color: #1B4332; color: #fff; }
        .btn-back { background-color: #e5e7eb; color: #111; }

        @media print {
            body { background: #fff; padding: 0; }
            .receipt-container { box-shadow: none; border-top: none; max-width: 100%; width: 80mm; }
            .actions { display: none !important; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header text-center">
        <h2>WARUNG NASI UDUK IBU DEDEH</h2>
        <p>Gurih Santan Asli & Lauk Komplit Nusantara</p>
        <p>Telp/WA: 0812-3456-7890</p>
        <div class="status-badge">STATUS: {{ strtoupper($order->status) }}</div>
    </div>

    <div class="divider"></div>

    <table class="info-table">
        <tr>
            <td style="width: 35%;">No. Nota</td>
            <td>: <strong>{{ $order->kode_transaksi }}</strong></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $order->created_at->format('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>: {{ $order->user->name ?? 'Pelanggan' }}</td>
        </tr>
        <tr>
            <td>No. HP</td>
            <td>: {{ $order->user->no_hp ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $order->alamat_pengiriman ?? ($order->user->alamat ?? '-') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Menu</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    {{ $item->product->nama_produk ?? 'Menu Dihapus' }}<br>
                    <small style="color: #666;">@ Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
                </td>
                <td class="text-center">{{ $item->jumlah }}x</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">TOTAL BAYAR</td>
                <td class="text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 11px; color: #555;">
        <p style="margin: 4px 0;">Terima kasih telah memesan di<br><strong>Warung Nasi Uduk Ibu Dedeh</strong></p>
        <p style="margin: 4px 0;">Simpan struk ini sebagai bukti transaksi sah.</p>
    </div>
</div>

<div class="actions">
    <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Simpan PDF</button>
    <a href="{{ url()->previous() }}" class="btn btn-back">← Kembali</a>
</div>

</body>
</html>