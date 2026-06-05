<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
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
        <h3>Laporan Stok Barang</h3>
        <p>Periode: {{ now()->format('d/m/Y') }}</p>
    </div>
    
    <p><strong>Total Nilai Stok:</strong> Rp {{ number_format($totalStockValue, 0, ',', '.') }}</p>
    <p><strong>Total Nilai Jual:</strong> Rp {{ number_format($totalSellingValue, 0, ',', '.') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Stok</th><th>Min Stok</th><th>Harga Beli</th><th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->code }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->unit->name ?? '-' }}</td>
                <td>{{ number_format($product->stock) }}</td>
                <td>{{ number_format($product->min_stock) }}</td>
                <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>