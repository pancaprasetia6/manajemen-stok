<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>TB RIZKI SARANA KONSTRUKSI</h2>
        <h3>Laporan Penjualan</h3>
        <p>Periode: {{ now()->format('d/m/Y') }}</p>
    </div>
    
    <h4>Ringkasan Penjualan Bulanan</h4>
    <table>
        <thead>
            <tr><th>Tahun</th><th>Bulan</th><th>Total Penjualan (Unit)</th><th>Jumlah Transaksi</th></tr>
        </thead>
        <tbody>
            @foreach($monthlySales as $sale)
            <tr>
                <td>{{ $sale->year }}</td>
                <td>{{ $sale->month }}</td>
                <td>{{ number_format($sale->total_quantity) }}</td>
                <td>{{ number_format($sale->total_transactions) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <h4>10 Produk Terlaris</h4>
    <table>
        <thead><tr><th>#</th><th>Nama Produk</th><th>Total Terjual</th></tr></thead>
        <tbody>
            @foreach($topProducts as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->product->name ?? '-' }}</td>
                <td>{{ number_format($product->total_sold) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>