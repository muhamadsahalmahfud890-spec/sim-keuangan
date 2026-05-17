<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .total { margin-top: 20px; text-align: right; font-weight: bold; font-size: 14px; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        .bg-danger { background-color: #e74a3b; color: white; }
        .bg-warning { background-color: #f6c23e; color: black; }
        .bg-success { background-color: #1cc88a; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN STOK & NILAI INVENTARIS</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Nilai Aset</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}<br><small>{{ $product->sku }}</small></td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->stock }} {{ $product->unit }}</td>
                <td>Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($product->stock * $product->buy_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Nilai Aset: Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
    </div>
</body>
</html>
