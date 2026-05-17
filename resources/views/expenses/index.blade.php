<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            {{ __('Manajemen Pengeluaran') }}
            <a href="{{ route('expenses.create') }}" class="btn btn-danger btn-sm rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> Catat Pengeluaran
            </a>
        </div>
    </x-slot>

    <!-- Alert for Monthly Limit -->
    @if($isOverLimit)
    <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center p-4" role="alert">
        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
        <div>
            <h5 class="alert-heading fw-bold mb-1">Peringatan: Pengeluaran Bulanan Melebihi Batas!</h5>
            <p class="mb-0 small">Total pengeluaran bulan ini ({{ \Carbon\Carbon::now()->translatedFormat('F Y') }}) mencapai <strong>Rp {{ number_format($totalThisMonth, 0, ',', '.') }}</strong>, melampaui batas anggaran Rp {{ number_format($limit, 0, ',', '.') }}.</p>
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('expenses.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="small text-muted">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-5">
                    <label class="small text-muted">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori Pengeluaran</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-light border w-100">Filter Data</button>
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
                        @forelse($expenses as $expense)
                        <tr>
                            <td class="ps-4">{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3" style="background-color: {{ $expense->category->color ?? '#e74a3b' }}15; color: {{ $expense->category->color ?? '#e74a3b' }}; border: 1px solid {{ $expense->category->color ?? '#e74a3b' }}50;">
                                    {{ $expense->category->name }}
                                </span>
                            </td>
                            <td>{{ Str::limit($expense->description, 50) }}</td>
                            <td class="fw-bold text-danger">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($expense->attachment)
                                    <a href="{{ asset('storage/' . $expense->attachment) }}" target="_blank" class="btn btn-light btn-sm rounded-circle">
                                        <i class="fas fa-file-alt"></i>
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-white btn-sm text-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-white btn-sm text-danger delete-btn" data-id="{{ $expense->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $expense->id }}" action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada data pengeluaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($expenses->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $expenses->links() }}
        </div>
        @endif
    </div>

    <script>
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data pengeluaran ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e74a3b',
                    cancelButtonColor: '#858796',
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
