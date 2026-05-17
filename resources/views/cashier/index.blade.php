<x-app-layout>
    <x-slot name="header">
        {{ __('Kasir Pembayaran') }}
    </x-slot>

    <div x-data="cashierSystem()" class="row g-3">
        <!-- PANEL KIRI - Daftar Produk -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" x-model="searchQuery" @input.debounce.300ms="fetchProducts()" class="form-control border-start-0" placeholder="Cari nama produk atau scan barcode...">
                    </div>

                    <!-- Category Tabs -->
                    <ul class="nav nav-pills mb-3 overflow-auto flex-nowrap pb-2" style="white-space: nowrap;">
                        <li class="nav-item">
                            <button class="nav-link" :class="selectedCategory == null ? 'active' : 'bg-light text-dark ms-1'" @click="selectedCategory = null; fetchProducts()">Semua</button>
                        </li>
                        @foreach($categories as $category)
                        <li class="nav-item">
                            <button class="nav-link ms-1" :class="selectedCategory == {{ $category->id }} ? 'active' : 'bg-light text-dark'" @click="selectedCategory = {{ $category->id }}; fetchProducts()">{{ $category->name }}</button>
                        </li>
                        @endforeach
                    </ul>

                    <!-- Product Grid -->
                    <div class="row row-cols-2 row-cols-md-3 g-3 overflow-auto" style="max-height: 600px;">
                        <template x-for="product in products" :key="product.id">
                            <div class="col">
                                <div class="card h-100 border-0 shadow-sm product-card" @click="addToCart(product)">
                                    <img :src="product.image ? '/storage/' + product.image : 'https://placehold.co/200x150?text=No+Image'" class="card-img-top" style="height: 120px; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <h6 class="card-title mb-1 text-truncate" x-text="product.name"></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-primary" x-text="formatRupiah(product.sell_price)"></span>
                                            <span class="badge bg-light text-dark border" x-text="'Stok: ' + product.stock"></span>
                                        </div>
                                    </div>
                                    <div class="p-2 pt-0">
                                        <button class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                            <i class="fas fa-plus me-1"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL KANAN - Keranjang Belanja -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-top" style="top: 1rem;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-shopping-cart me-2"></i>Keranjang</h5>
                </div>
                <div class="card-body p-0 overflow-auto" style="max-height: 400px;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Item</th>
                                <th class="text-center">Qty</th>
                                <th>Subtotal</th>
                                <th class="text-end pe-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in cart" :key="item.id">
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold" x-text="item.name"></div>
                                        <small class="text-muted" x-text="formatRupiah(item.price)"></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm border rounded-pill overflow-hidden">
                                            <button class="btn btn-white border-0" @click="updateQty(index, -1)">-</button>
                                            <span class="px-2 py-1 bg-white border-0" x-text="item.qty"></span>
                                            <button class="btn btn-white border-0" @click="updateQty(index, 1)">+</button>
                                        </div>
                                    </td>
                                    <td x-text="formatRupiah(item.price * item.qty)"></td>
                                    <td class="text-end pe-3">
                                        <button class="btn btn-link text-danger p-0" @click="removeFromCart(index)"><i class="fas fa-times-circle"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-light p-4 border-0">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span class="fw-bold" x-text="formatRupiah(calculateSubtotal())"></span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small text-muted">Diskon (%)</label>
                            <input type="number" x-model="discountPercent" @input="calculateTotal()" class="form-control form-control-sm" min="0" max="100">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Pajak ({{ $taxPercent }}%)</label>
                            <input type="text" :value="formatRupiah(calculateTax())" class="form-control form-control-sm bg-white" readonly>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0 fw-bold">TOTAL</h4>
                        <h3 class="mb-0 fw-bold text-primary" x-text="formatRupiah(totalAmount)"></h3>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Metode Pembayaran</label>
                        <div class="d-flex gap-2">
                            <template x-for="method in ['tunai', 'transfer', 'qris']">
                                <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1 text-capitalize" 
                                        :class="paymentMethod == method ? 'active bg-primary text-white border-primary' : ''"
                                        @click="paymentMethod = method" x-text="method"></button>
                            </template>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Bayar (Nominal)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" x-model="paidAmount" class="form-control border-start-0" placeholder="0">
                        </div>
                        <div class="mt-2 d-flex justify-content-between">
                            <span class="text-muted small">Kembalian:</span>
                            <span class="fw-bold" :class="paidAmount < totalAmount ? 'text-danger' : 'text-success'" x-text="formatRupiah(paidAmount - totalAmount)"></span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-lg rounded-pill" :disabled="cart.length == 0 || paidAmount < totalAmount" @click="processPayment()">
                            <i class="fas fa-check-circle me-2"></i> PROSES BAYAR
                        </button>
                        <button class="btn btn-outline-danger btn-sm border-0" @click="resetCart()">Reset Keranjang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div class="modal fade" id="receiptModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-sm shadow-lg">
            <div class="modal-content border-0">
                <div class="modal-body p-0">
                    <div id="receiptArea" class="bg-white p-4 receipt-thermal" style="font-family: 'Courier New', Courier, monospace;">
                        <div class="text-center mb-3">
                            <h5 class="fw-bold mb-0 text-uppercase">{{ \App\Models\Setting::get('app_name', 'TOKO KAMI') }}</h5>
                            <small class="text-muted d-block">{{ \App\Models\Setting::get('app_address', 'Alamat belum diatur') }}</small>
                            <small class="text-muted d-block">Telp: {{ \App\Models\Setting::get('app_phone', '-') }}</small>
                        </div>
                        
                        <div class="small mb-2">
                            <div class="d-flex justify-content-between">
                                <span>No: <span x-text="receiptData.invoice_number"></span></span>
                                <span x-text="new Date().toLocaleDateString('id-ID')"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Kasir: {{ Auth::user()->name }}</span>
                                <span x-text="new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})"></span>
                            </div>
                        </div>

                        <hr class="dashed my-2">
                        
                        <div class="small">
                            <template x-for="item in receiptData.items">
                                <div class="mb-2">
                                    <div x-text="item.product_name"></div>
                                    <div class="d-flex justify-content-between">
                                        <span x-text="item.quantity + ' x ' + formatRupiah(item.price)"></span>
                                        <span x-text="formatRupiah(item.subtotal)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <hr class="dashed my-2">

                        <div class="small fw-bold">
                            <div class="d-flex justify-content-between">
                                <span>TOTAL</span>
                                <span x-text="formatRupiah(receiptData.total_amount)"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>BAYAR</span>
                                <span x-text="formatRupiah(receiptData.paid_amount)"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>KEMBALI</span>
                                <span x-text="formatRupiah(receiptData.change_amount)"></span>
                            </div>
                        </div>

                        <hr class="dashed my-2">
                        <div class="text-center mt-3 small">
                            <p class="mb-0">*** TERIMA KASIH ***</p>
                            <p class="mb-0 text-uppercase">{{ \App\Models\Setting::get('app_slogan', 'Selamat Belanja Kembali') }}</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column border-0 p-3 bg-light">
                    <button type="button" class="btn btn-success w-100 mb-2 rounded-pill shadow-sm" @click="printReceipt()">
                        <i class="fas fa-print me-2"></i> Cetak Struk
                    </button>
                    <button type="button" class="btn btn-outline-secondary w-100 rounded-pill" data-bs-dismiss="modal" @click="location.reload()">
                        Selesai & Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        function cashierSystem() {
            return {
                url: "{{ route('cashier.index') }}",
                searchQuery: '',
                selectedCategory: null,
                products: [],
                cart: [],
                discountPercent: 0,
                paymentMethod: 'tunai',
                paidAmount: 0,
                totalAmount: 0,
                receiptData: { items: [] },

                init() {
                    this.fetchProducts();
                },

                fetchProducts() {
                    let url = `{{ route('cashier.search') }}?q=${this.searchQuery}`;
                    if (this.selectedCategory) url += `&category_id=${this.selectedCategory}`;
                    
                    fetch(url)
                        .then(res => res.json())
                        .then(data => this.products = data);
                },

                addToCart(product) {
                    let index = this.cart.findIndex(item => item.id === product.id);
                    if (index > -1) {
                        if (this.cart[index].qty < product.stock) {
                            this.cart[index].qty++;
                        } else {
                            alert('Stok tidak mencukupi');
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.sell_price,
                            qty: 1,
                            stock: product.stock
                        });
                    }
                    this.calculateTotal();
                },

                updateQty(index, delta) {
                    let item = this.cart[index];
                    if (delta > 0 && item.qty >= item.stock) return;
                    item.qty += delta;
                    if (item.qty < 1) this.removeFromCart(index);
                    this.calculateTotal();
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                    this.calculateTotal();
                },

                calculateSubtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                calculateTax() {
                    return this.calculateSubtotal() * ({{ $taxPercent }} / 100);
                },

                calculateTotal() {
                    let subtotal = this.calculateSubtotal();
                    let discount = subtotal * (this.discountPercent / 100);
                    let tax = subtotal * ({{ $taxPercent }} / 100);
                    this.totalAmount = subtotal - discount + tax;
                },

                resetCart() {
                    this.cart = [];
                    this.discountPercent = 0;
                    this.paidAmount = 0;
                    this.calculateTotal();
                },

                processPayment() {
                    if (this.paidAmount < this.totalAmount) return;

                    fetch('/cashier', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            items: this.cart,
                            total_amount: this.totalAmount,
                            paid_amount: this.paidAmount,
                            payment_method: this.paymentMethod,
                            discount: this.discountPercent,
                            tax: this.calculateTax()
                        })
                    })
                    .then(async res => {
                        const text = await res.text();
                        try {
                            const data = JSON.parse(text);
                            if (data.success) {
                                this.receiptData = data.invoice;
                                this.receiptData.items = data.invoice.transaction_items;
                                var modal = new bootstrap.Modal(document.getElementById('receiptModal'));
                                modal.show();
                            } else {
                                alert(data.message || 'Terjadi kesalahan sistem.');
                            }
                        } catch (e) {
                            console.error('Raw Response:', text);
                            alert('Server Error: Respon tidak valid. Cek log server atau pastikan Anda sudah login.');
                        }
                    })
                    .catch(err => {
                        console.error('Fetch Error:', err);
                        alert('Terjadi kesalahan koneksi atau sistem.');
                    });
                },

                printReceipt() {
                    const printContents = document.getElementById('receiptArea').innerHTML;
                    const originalContents = document.body.innerHTML;
                    
                    document.body.innerHTML = `
                        <div style="width: 300px; margin: 0 auto; padding: 20px; font-family: 'Courier New', Courier, monospace;">
                            ${printContents}
                        </div>
                    `;
                    
                    window.print();
                    location.reload();
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
                }
            }
        }
    </script>

    <style>
        .product-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: scale(1.02);
        }
        .dashed {
            border-top: 2px dashed #ddd;
        }
    </style>
</x-app-layout>
