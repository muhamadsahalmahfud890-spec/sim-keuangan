<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Manajemen Pemasukan') }}
            <a href="{{ route('incomes.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> Catat Pemasukan
            </a>
        </div>
    </x-slot>

    <!-- Total Summary Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Pemasukan (Sesuai Filter)</h6>
                        <h2 class="fw-bold mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
                    </div>
                    <i class="fas fa-hand-holding-usd fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('incomes.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="small text-muted">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small text-muted">Min. Nominal</label>
                    <input type="number" name="min_amount" class="form-control" value="{{ request('min_amount') }}">
                </div>
                <div class="col-md-2">
                    <label class="small text-muted">Max. Nominal</label>
                    <input type="number" name="max_amount" class="form-control" value="{{ request('max_amount') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-light border w-100">Filter</button>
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
                            <th class="ps-4">Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Bukti</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomes as $income)
                        <tr>
                            <td class="ps-4">{{ \Carbon\Carbon::parse($income->date)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3" style="background-color: {{ $income->category->color ?? '#4e73df' }}15; color: {{ $income->category->color ?? '#4e73df' }}; border: 1px solid {{ $income->category->color ?? '#4e73df' }}50;">
                                    {{ $income->category->name }}
                                </span>
                            </td>
                            <td>{{ Str::limit($income->description, 50) }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($income->attachment)
                                    <a href="{{ asset('storage/' . $income->attachment) }}" target="_blank" class="btn btn-light btn-sm rounded-circle">
                                        <i class="fas fa-file-alt"></i>
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('incomes.edit', $income) }}" class="btn btn-white btn-sm text-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-white btn-sm text-danger delete-btn" data-id="{{ $income->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $income->id }}" action="{{ route('incomes.destroy', $income) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada data pemasukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($incomes->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $incomes->links() }}
        </div>
        @endif
    </div>

    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data ini tidak dapat dikembalikan setelah dihapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4e73df',
                    cancelButtonColor: '#e74a3b',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
