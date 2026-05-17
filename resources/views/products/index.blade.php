<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Daftar Produk / Inventaris') }}
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> Tambah Produk
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('products.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau SKU..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-light w-100 border">Cari</button>
                </div>
                @if(request('search'))
                <div class="col-md-2">
                    <a href="{{ route('products.index') }}" class="btn btn-link text-decoration-none pt-2">Reset</a>
                </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Foto</th>
                            <th>Nama Produk / SKU</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="ps-4">
                                @if($product->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted shadow-sm" style="width: 50px; height: 50px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                                <small class="text-muted text-uppercase">{{ $product->sku }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-3">{{ $product->category->name ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="fw-bold">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span>
                                <br><small class="text-muted">Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold me-2">{{ $product->stock }}</span>
                                    <small class="text-muted">{{ $product->unit }}</small>
                                </div>
                                @if($product->stock <= $product->min_stock)
                                    <span class="badge bg-danger rounded-pill mt-1">Stok Menipis</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-white btn-sm text-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-white btn-sm text-danger" onclick="if(confirm('Hapus produk ini?')) document.getElementById('delete-{{ $product->id }}').submit()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 d-block opacity-25"></i>
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
