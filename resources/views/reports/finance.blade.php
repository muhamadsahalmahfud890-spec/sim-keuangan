<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Laporan Keuangan') }}
            <div class="btn-group">
                <a href="{{ route('reports.finance.pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('reports.finance.csv', request()->all()) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-csv me-1"></i> Export CSV
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.finance') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="small text-muted">Periode Laporan</label>
                    <select name="period" class="form-select" onchange="this.form.submit()">
                        <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Harian (Hari Ini)</option>
                        <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Mingguan (Minggu Ini)</option>
                        <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulanan (Bulan Ini)</option>
                        <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kustom (Pilih Tanggal)</option>
                    </select>
                </div>
                
                @if($period == 'custom')
                <div class="col-md-2">
                    <label class="small text-muted">Dari</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="small text-muted">Sampai</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                @endif

                <div class="col-md-3">
                    <label class="small text-muted">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white border-start border-primary border-4 h-100">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase">Total Pemasukan</h6>
                    <h3 class="fw-bold text-primary mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                    <div class="mt-2 small text-muted">
                        Manual: Rp {{ number_format($manualIncome, 0, ',', '.') }}<br>
                        Kasir: Rp {{ number_format($cashierIncome, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white border-start border-danger border-4 h-100">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase">Total Pengeluaran</h6>
                    <h3 class="fw-bold text-danger mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                    <p class="text-muted small mt-2">Biaya operasional & modal</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-white border-start border-success border-4 h-100">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase">Laba/Rugi Bersih</h6>
                    <h3 class="fw-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                        Rp {{ number_format($netProfit, 0, ',', '.') }}
                    </h3>
                    <p class="text-muted small mt-2">Selisih seluruh pendapatan & pengeluaran</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 fw-bold">Grafik Arus Kas (Harian)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="financeBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 fw-bold">Distribusi Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="expenseDonutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-0">
            <ul class="nav nav-tabs nav-fill" id="reportTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active py-3" data-bs-toggle="tab" data-bs-target="#tab-income">PEMASUKAN MANUAL</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link py-3" data-bs-toggle="tab" data-bs-target="#tab-expense">PENGELUARAN</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link py-3" data-bs-toggle="tab" data-bs-target="#tab-cashier">TRANSAKSI KASIR</button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="reportTabContent">
                <!-- Tab Pemasukan -->
                <div class="tab-pane fade show active" id="tab-income">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($incomes as $inc)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($inc->date)->format('d/m/Y') }}</td>
                                    <td>{{ $inc->category->name ?? '-' }}</td>
                                    <td>{{ $inc->description }}</td>
                                    <td class="text-end pe-4 text-success fw-bold">Rp {{ number_format($inc->amount, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Tab Pengeluaran -->
                <div class="tab-pane fade" id="tab-expense">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $exp)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($exp->date)->format('d/m/Y') }}</td>
                                    <td>{{ $exp->category->name ?? '-' }}</td>
                                    <td>{{ $exp->description }}</td>
                                    <td class="text-end pe-4 text-danger fw-bold">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab Kasir -->
                <div class="tab-pane fade" id="tab-cashier">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Waktu</th>
                                    <th>Invoice</th>
                                    <th>Kasir</th>
                                    <th>Metode</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cashierTransactions as $ctx)
                                <tr>
                                    <td class="ps-4">{{ $ctx->created_at->format('d/m/Y H:i') }}</td>
                                    <td><strong>{{ $ctx->invoice_number }}</strong></td>
                                    <td>{{ $ctx->user->name }}</td>
                                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $ctx->payment_method }}</span></td>
                                    <td class="text-end pe-4 fw-bold">Rp {{ number_format($ctx->total_amount, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Bar Chart
        const barCtx = document.getElementById('financeBarChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartDates) !!},
                datasets: [{
                    label: 'Pemasukan',
                    data: {!! json_encode($chartIncome) !!},
                    backgroundColor: '#4e73df',
                }, {
                    label: 'Pengeluaran',
                    data: {!! json_encode($chartExpense) !!},
                    backgroundColor: '#e74a3b',
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });

        // Donut Chart
        const donutCtx = document.getElementById('expenseDonutChart').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($donutLabels) !!},
                datasets: [{
                    data: {!! json_encode($donutValues) !!},
                    backgroundColor: {!! json_encode($donutColors) !!},
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</x-app-layout>
