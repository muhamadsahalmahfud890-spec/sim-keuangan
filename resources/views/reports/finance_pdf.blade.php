<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        @page { size: a4 landscape; }
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .summary-box { background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .summary-item { display: inline-block; width: 23%; text-align: center; }
        .text-success { color: #1cc88a; }
        .text-danger { color: #e74a3b; }
        .text-primary { color: #4e73df; }
        .section-title { background: #333; color: white; padding: 5px 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KEUANGAN SIM KEUANGAN</h2>
        <p>Periode: {{ $startDate->format('d/m/Y') }} s/d {{ $endDate->format('d/m/Y') }}</p>
        <small>Dicetak pada: {{ date('d/m/Y H:i') }}</small>
    </div>

    <div class="summary-box">
        <div class="summary-item">
            <small>PEMASUKAN MANUAL</small><br>
            <strong>Rp {{ number_format($manualIncome, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            <small>PENDAPATAN KASIR</small><br>
            <strong>Rp {{ number_format($cashierIncome, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            <small>TOTAL PENGELUARAN</small><br>
            <strong class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            <small>LABA/RUGI BERSIH</small><br>
            <strong class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">Rp {{ number_format($netProfit, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="section-title">DETAIL PEMASUKAN</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incomes as $inc)
            <tr>
                <td>{{ \Carbon\Carbon::parse($inc->date)->format('d/m/Y') }}</td>
                <td>{{ $inc->category->name ?? '-' }}</td>
                <td>{{ $inc->description }}</td>
                <td>Rp {{ number_format($inc->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @foreach($cashierTransactions as $ctx)
            <tr>
                <td>{{ $ctx->created_at->format('d/m/Y') }}</td>
                <td>KASIR (Penjualan)</td>
                <td>Invoice: {{ $ctx->invoice_number }}</td>
                <td>Rp {{ number_format($ctx->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">DETAIL PENGELUARAN</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $exp)
            <tr>
                <td>{{ \Carbon\Carbon::parse($exp->date)->format('d/m/Y') }}</td>
                <td>{{ $exp->category->name ?? '-' }}</td>
                <td>{{ $exp->description }}</td>
                <td>Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
