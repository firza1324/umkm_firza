<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        .company-info {
            text-align: center;
            margin-top: 5px;
            color: #7f8c8d;
        }
        .invoice-info {
            margin-bottom: 20px;
        }
        .invoice-info table {
            width: 100%;
        }
        .invoice-info td {
            padding: 5px;
        }
        .customer-info {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.items th, table.items td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table.items th {
            background: #f8f9fa;
        }
        .totals {
            width: 300px;
            margin-left: auto;
        }
        .totals table {
            width: 100%;
        }
        .totals td {
            padding: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #7f8c8d;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-paid { background: #28a745; color: #fff; }
        .status-shipped { background: #17a2b8; color: #fff; }
        .status-completed { background: #007bff; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MIKONOS PARFUME</h1>
        <div class="company-info">
            Jl. Raya No. 123, Cirebon<br>
            Telp: 0812-3456-7890 | Email: cs@mykonos.com
        </div>
    </div>

    <div class="invoice-info">
        <table>
            <tr>
                <td width="50%">
                    <strong>INVOICE</strong><br>
                    No: {{ $transaction->invoice_code }}<br>
                    Tanggal: {{ $transaction->created_at->format('d/m/Y H:i') }}
                </td>
                <td width="50%" style="text-align: right;">
                    Status: 
                    <span class="status status-{{ $transaction->status }}">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="customer-info">
        <strong>Informasi Pelanggan</strong><br>
        Nama: {{ $transaction->user->name }}<br>
        Email: {{ $transaction->user->email }}<br>
        Telepon: {{ $transaction->user->phone ?? '-' }}<br>
        Alamat Kirim: {{ $transaction->shipping_address ?? '-' }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Kuantitas</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
            <tr>
                <td>{{ $detail->product->name }}</td>
                <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td width="60%"><strong>Subtotal</strong></td>
                <td width="40%" style="text-align: right;">
                    Rp {{ number_format($transaction->total_amount - $transaction->shipping_cost, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td><strong>Biaya Pengiriman ({{ ucfirst($transaction->shipping_method) }})</strong></td>
                <td style="text-align: right;">Rp {{ number_format($transaction->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            <tr style="border-top: 1px solid #ddd;">
                <td><strong>TOTAL</strong></td>
                <td style="text-align: right;">
                    <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 30px;">
        <strong>Metode Pembayaran:</strong> {{ ucfirst($transaction->payment_method) }}<br>
        <strong>Metode Pengiriman:</strong> {{ ucfirst($transaction->shipping_method) }}
    </div>

    <div class="footer">
        Terima kasih telah berbelanja di Mykonos Parfume<br>
        Barang yang sudah dibeli tidak dapat dikembalikan
    </div>
</body>
</html>