<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Laporan Inventaris & Stok') }}
            <div class="btn-group">
                <a href="{{ route('reports.stock.pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('reports.stock.csv', request()->all()) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-csv me-1"></i> Export CSV
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Summary Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-dark text-white">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Nilai Aset Inventaris (Modal)</h6>
                        <h2 class="fw-bold mb-0 text-warning">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</h2>
                        <small class="text-white-50">Dihitung dari (Stok * Harga Beli) semua produk terpilih</small>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.stock') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="small text-muted">Kategori Produk</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="small text-muted">Status Stok</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="normal" {{ request('status') == 'normal' ? 'selected' : '' }}>Normal (Aman)</option>
                        <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Menipis (Perlu Restock)</option>
                        <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis (Kosong)</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Nilai Aset</th>
                            <th class="text-end pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">{{ $product->name }}</span>
                                <br><small class="text-muted">{{ $product->sku }}</small>
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>
                                <span class="fw-bold">{{ $product->stock }}</span> 
                                <small class="text-muted">{{ $product->unit }}</small>
                            </td>
                            <td>Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                            <td class="fw-bold text-primary">Rp {{ number_format($product->stock * $product->buy_price, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                @if($product->stock <= 0)
                                    <span class="badge bg-danger rounded-pill">Habis</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="badge bg-warning text-dark rounded-pill">Menipis</span>
                                @else
                                    <span class="badge bg-success rounded-pill">Normal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Tidak ada data produk yang sesuai.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
