<x-app-layout>
    <x-slot name="header">
        {{ __('Pengaturan Website') }}
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-cog me-2"></i>Konfigurasi Sistem</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Identitas Website -->
                            <div class="col-md-12 mb-4">
                                <h6 class="text-uppercase small fw-bold text-muted mb-3 border-bottom pb-2">Identitas Website</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Aplikasi / Toko</label>
                                        <input type="text" name="app_name" class="form-control" value="{{ $settings['app_name'] ?? config('app.name') }}" placeholder="Contoh: SIM Keuangan Berkah">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Slogan</label>
                                        <input type="text" name="app_slogan" class="form-control" value="{{ $settings['app_slogan'] ?? '' }}" placeholder="Contoh: Solusi Keuangan UMKM">
                                    </div>
                                </div>
                            </div>

                            <!-- Kontak & Alamat -->
                            <div class="col-md-12 mb-4">
                                <h6 class="text-uppercase small fw-bold text-muted mb-3 border-bottom pb-2">Kontak & Alamat</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Email</label>
                                        <input type="email" name="app_email" class="form-control" value="{{ $settings['app_email'] ?? '' }}" placeholder="admin@toko.com">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">WhatsApp / Telp</label>
                                        <input type="text" name="app_phone" class="form-control" value="{{ $settings['app_phone'] ?? '' }}" placeholder="0812xxxx">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Mata Uang (Symbol)</label>
                                        <input type="text" name="app_currency" class="form-control" value="{{ $settings['app_currency'] ?? 'Rp' }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                                        <textarea name="app_address" class="form-control" rows="2">{{ $settings['app_address'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaturan Transaksi -->
                            <div class="col-md-12 mb-4">
                                <h6 class="text-uppercase small fw-bold text-muted mb-3 border-bottom pb-2">Pengaturan Transaksi & Pajak</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Pajak PPN (%)</label>
                                        <div class="input-group">
                                            <input type="number" name="app_tax" class="form-control" value="{{ $settings['app_tax'] ?? '11' }}">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Logo Website</label>
                                        <input type="file" name="app_logo" class="form-control">
                                        @if(isset($settings['app_logo']))
                                            <div class="mt-2">
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($settings['app_logo']) }}" alt="Logo" class="img-thumbnail" style="height: 50px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-5 rounded-pill">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
