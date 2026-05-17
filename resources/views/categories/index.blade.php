<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Manajemen Kategori') }}
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> Tambah Kategori
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Tipe</th>
                            <th>Warna</th>
                            <th>Jumlah Item</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">{{ $category->name }}</span>
                                @if($category->description)
                                    <br><small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($category->type) {
                                        'income' => 'bg-success',
                                        'expense' => 'bg-danger',
                                        'product' => 'bg-primary',
                                        default => 'bg-secondary'
                                    };
                                    $typeName = match($category->type) {
                                        'income' => 'Pemasukan',
                                        'expense' => 'Pengeluaran',
                                        'product' => 'Produk',
                                        default => $category->type
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} rounded-pill px-3">{{ $typeName }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-2" style="width: 20px; height: 20px; background-color: {{ $category->color ?? '#858796' }}; border: 1px solid rgba(0,0,0,0.1);"></div>
                                    <small class="text-uppercase">{{ $category->color ?? '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark">
                                    @php
                                        $count = match($category->type) {
                                            'income' => $category->incomes_count,
                                            'expense' => $category->expenses_count,
                                            'product' => $category->products_count,
                                            default => 0
                                        };
                                    @endphp
                                    {{ $count }} Item
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-white btn-sm text-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-white btn-sm text-danger" onclick="if(confirm('Hapus kategori ini?')) document.getElementById('delete-{{ $category->id }}').submit()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-{{ $category->id }}" action="{{ route('categories.destroy', $category) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25"></i>
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
