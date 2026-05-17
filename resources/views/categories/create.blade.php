<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center">
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-white text-primary me-2">
                <i class="fas fa-arrow-left"></i>
            </a>
            {{ __('Tambah Kategori Baru') }}
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">Nama Kategori</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Contoh: Gaji Karyawan, Modal Awal, dll">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="type" class="form-label fw-bold">Tipe Kategori</label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="" selected disabled>Pilih Tipe</option>
                                    <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                                    <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                    <option value="product" {{ old('type') == 'product' ? 'selected' : '' }}>Produk</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="color" class="form-label fw-bold">Label Warna</label>
                                <div class="d-flex align-items-center">
                                    <input type="color" name="color" id="color" class="form-control form-control-color me-3" value="{{ old('color', '#4e73df') }}" title="Pilih warna label">
                                    <span class="text-muted small">Pilih warna untuk identitas kategori di grafik</span>
                                </div>
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Deskripsi (Opsional)</label>
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Penjelasan singkat mengenai kategori ini...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                            <a href="{{ route('categories.index') }}" class="btn btn-light px-4 me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill">
                                <i class="fas fa-save me-1"></i> Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
