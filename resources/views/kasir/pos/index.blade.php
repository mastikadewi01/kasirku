@extends('layouts.app-bootstrap')

@section('title', 'Transaksi POS')
@section('header_title', 'Kasirku POS Terminal')

@section('content')
<div class="row g-4">
    <!-- Left Panel: Products List -->
    <div class="col-12 col-xl-7">
        <!-- Search and Category Filter Tabs -->
        <div class="card border-0 p-3 mb-3">
            <form action="{{ route('kasir.pos.index') }}" method="GET" class="row g-2">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari SKU atau Nama Produk..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-light border w-100"><i class="bi bi-funnel"></i> Cari</button>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 overflow-y-auto" style="max-height: calc(100vh - 280px);">
            @forelse($products as $product)
                <div class="col">
                    <div class="card border-0 h-100 hover-lift shadow-sm">
                        <div class="card-body d-flex flex-column p-3">
                            <span class="font-monospace text-secondary small fw-bold mb-1 d-block">{{ $product->sku }}</span>
                            <h6 class="card-title fw-bold text-dark text-truncate mb-2" title="{{ $product->nama_produk }}">{{ $product->nama_produk }}</h6>
                            <p class="card-text text-muted small mb-3">Kategori: {{ $product->category->nama_kategori }}</p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary fs-5">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                                    
                                    @if($product->stok == 0)
                                        <span class="badge bg-danger">STOK HABIS</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success">Stok: {{ $product->stok }}</span>
                                    @endif
                                </div>

                                @if($product->stok == 0)
                                    <button class="btn btn-sm btn-secondary w-100 py-2" disabled>
                                        <i class="bi bi-cart-x"></i> Stok Habis
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-primary w-100 py-2" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->nama_produk) }}', {{ $product->harga }}, {{ $product->stok }})">
                                        <i class="bi bi-cart-plus"></i> Tambah
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 w-100 text-center py-5 text-muted bg-white rounded">
                    <i class="bi bi-search fs-1 mb-2 d-block"></i>
                    Produk tidak ditemukan atau habis.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Panel: Shopping Cart -->
    <div class="col-12 col-xl-5">
        <div class="card border-0 p-4 shadow-sm h-100 d-flex flex-column" style="min-height: calc(100vh - 200px);">
            <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-cart3 me-1 text-primary"></i> Keranjang Belanja</h5>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()"><i class="bi bi-trash"></i> Kosongkan</button>
            </div>

            <!-- Cart items list -->
            <div class="flex-grow-1 overflow-y-auto mb-3" id="cart-container" style="max-height: 250px;">
                <!-- Dynamically populated via JS -->
            </div>

            <!-- Calculations and Vouchers -->
            <div class="border-top pt-3 bg-light p-3 rounded mb-3 mt-auto">
                <!-- Voucher Input -->
                <div class="mb-3">
                    <label for="voucher-code-input" class="form-label fw-semibold small">Gunakan Voucher Diskon</label>
                    <div class="input-group">
                        <input type="text" id="voucher-code-input" class="form-control text-uppercase" placeholder="Masukkan kode voucher...">
                        <button type="button" class="btn btn-primary" id="apply-voucher-btn" onclick="applyVoucher()">Terapkan</button>
                    </div>
                    <div id="voucher-status-feedback" class="form-text small"></div>
                </div>

                <hr>

                <!-- Pricing calculations -->
                <div class="d-flex justify-content-between small mb-2 text-secondary">
                    <span>Subtotal:</span>
                    <span class="fw-semibold text-dark" id="calc-subtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between small mb-2 text-danger" id="calc-discount-container" style="display: none !important;">
                    <span>Diskon Voucher (<span id="calc-voucher-label">-</span>):</span>
                    <span class="fw-bold" id="calc-discount">-Rp 0</span>
                </div>
                <div class="d-flex justify-content-between small mb-2 text-secondary">
                    <span>PPN (11%):</span>
                    <span class="fw-semibold text-dark" id="calc-ppn">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between border-top pt-2 mb-3">
                    <span class="fw-bold text-dark fs-5">Total Akhir:</span>
                    <span class="fw-bold text-primary fs-5" id="calc-total">Rp 0</span>
                </div>
            </div>

            <!-- Payment Input & Checkout Form -->
            <form action="{{ route('kasir.pos.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <input type="hidden" name="cart_items" id="cart_items_input">
                <input type="hidden" name="kode_voucher" id="kode_voucher_input">
                <input type="hidden" name="uang_bayar" id="uang_bayar_input">

                <div class="mb-3">
                    <label for="payment-cash-input" class="form-label fw-bold text-dark">Uang Bayar Tunai</label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold">Rp</span>
                        <input type="number" id="payment-cash-input" class="form-control form-control-lg fw-bold text-success" placeholder="Jumlah uang bayar..." oninput="calculateChange()" min="0">
                    </div>
                    <div class="invalid-feedback d-none" id="payment-error-feedback">Pembayaran kurang.</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-success bg-opacity-10 rounded">
                    <span class="fw-bold text-success">Kembalian:</span>
                    <h4 class="fw-bold text-success mb-0" id="calc-change">Rp 0</h4>
                </div>

                <button type="button" class="btn btn-success btn-lg w-100 py-3 fw-bold" id="checkout-submit-btn" onclick="submitCheckout()" disabled>
                    <i class="bi bi-wallet2 me-1"></i> Selesaikan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Shopping cart state
    let cart = [];
    let appliedVoucher = null;

    // Load cart from session storage if exists
    if (sessionStorage.getItem('pos_cart')) {
        try {
            cart = JSON.parse(sessionStorage.getItem('pos_cart'));
        } catch(e) {
            cart = [];
        }
    }
    
    if (sessionStorage.getItem('applied_voucher')) {
        try {
            appliedVoucher = JSON.parse(sessionStorage.getItem('applied_voucher'));
            document.getElementById('voucher-code-input').value = appliedVoucher.kode_voucher;
            document.getElementById('voucher-code-input').disabled = true;
            document.getElementById('apply-voucher-btn').textContent = "Hapus";
            document.getElementById('apply-voucher-btn').className = "btn btn-danger";
            document.getElementById('apply-voucher-btn').setAttribute("onclick", "removeVoucher()");
        } catch(e) {
            appliedVoucher = null;
        }
    }

    // Initialize display
    document.addEventListener("DOMContentLoaded", function() {
        renderCart();
    });

    /**
     * Add a product item to cart
     */
    function addToCart(id, name, price, stock) {
        let existingItem = cart.find(item => item.product_id === id);

        if (existingItem) {
            if (existingItem.qty < stock) {
                existingItem.qty += 1;
            } else {
                alert(`Kuantitas untuk "${name}" melebihi stok yang tersedia (${stock} pcs).`);
                return;
            }
        } else {
            if (stock >= 1) {
                cart.push({
                    product_id: id,
                    name: name,
                    price: parseFloat(price),
                    qty: 1,
                    stock: stock
                });
            } else {
                alert("Stok produk habis.");
                return;
            }
        }
        
        saveCartToStorage();
        renderCart();
    }

    /**
     * Update quantity of a cart item
     */
    function updateQty(id, newQty) {
        let item = cart.find(item => item.product_id === id);
        if (!item) return;

        let qty = parseInt(newQty);
        
        if (isNaN(qty) || qty < 1) {
            qty = 1;
        } else if (qty > item.stock) {
            alert(`Kuantitas melebihi stok yang tersedia! Kuantitas diset ke maksimal stok (${item.stock} pcs).`);
            qty = item.stock;
        }

        item.qty = qty;
        saveCartToStorage();
        renderCart();
    }

    /**
     * Delete an item from cart
     */
    function removeFromCart(id) {
        cart = cart.filter(item => item.product_id !== id);
        saveCartToStorage();
        renderCart();
    }

    /**
     * Clear all items from cart
     */
    function clearCart() {
        cart = [];
        removeVoucher();
        saveCartToStorage();
        renderCart();
    }

    /**
     * Save cart to session storage for persistence
     */
    function saveCartToStorage() {
        sessionStorage.setItem('pos_cart', JSON.stringify(cart));
    }

    /**
     * Render cart rows and compute values
     */
    function renderCart() {
        const container = document.getElementById('cart-container');
        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cart fs-2 mb-2 d-block"></i>
                    Keranjang kosong
                </div>
            `;
            updatePricing(0);
            return;
        }

        let subtotal = 0;

        cart.forEach(item => {
            let itemSubtotal = item.price * item.qty;
            subtotal += itemSubtotal;

            let rowHtml = `
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <div style="max-width: 60%;">
                        <h6 class="mb-0 fw-semibold text-dark text-truncate">${item.name}</h6>
                        <span class="text-muted small">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" class="form-control text-center p-1" style="width: 60px;" 
                               value="${item.qty}" min="1" max="${item.stock}" 
                               onchange="updateQty(${item.product_id}, this.value)">
                        <button type="button" class="btn btn-sm btn-outline-danger p-1" onclick="removeFromCart(${item.product_id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.innerHTML += rowHtml;
        });

        // If voucher is applied but subtotal falls below 100k, automatically revoke it
        if (appliedVoucher && subtotal < 100000) {
            alert('Voucher dicabut otomatis karena subtotal transaksi kurang dari Rp100.000.');
            removeVoucher();
        }

        updatePricing(subtotal);
    }

    /**
     * Recalculate totals and update UI labels
     */
    function updatePricing(subtotal) {
        let discount = 0;

        if (appliedVoucher) {
            if (appliedVoucher.tipe === 'persen') {
                discount = subtotal * (appliedVoucher.nilai / 100);
                if (discount > 50000) {
                    discount = 50000;
                }
            } else {
                discount = appliedVoucher.nilai;
                if (discount > subtotal) {
                    discount = subtotal;
                }
            }
        }

        const discountedSubtotal = subtotal - discount;
        const ppn = discountedSubtotal * 0.11; // 11% PPN
        const total = discountedSubtotal + ppn;

        // Update HTML Labels
        document.getElementById('calc-subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
        
        const discContainer = document.getElementById('calc-discount-container');
        if (discount > 0) {
            discContainer.style.setProperty('display', 'flex', 'important');
            document.getElementById('calc-voucher-label').textContent = appliedVoucher.kode_voucher;
            document.getElementById('calc-discount').textContent = '-Rp ' + new Intl.NumberFormat('id-ID').format(discount);
        } else {
            discContainer.style.setProperty('display', 'none', 'important');
        }

        document.getElementById('calc-ppn').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(ppn);
        document.getElementById('calc-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

        // Store calculations for checkout submission
        document.getElementById('cart_items_input').value = JSON.stringify(cart);
        document.getElementById('kode_voucher_input').value = appliedVoucher ? appliedVoucher.kode_voucher : '';
        
        // Update payment values
        calculateChange();
    }

    /**
     * AJAX action to apply voucher code
     */
    function applyVoucher() {
        if (cart.length === 0) {
            alert('Keranjang belanja Anda masih kosong.');
            return;
        }

        // Rule: Only one voucher allowed
        if (appliedVoucher !== null) {
            alert('Hanya satu voucher yang diperbolehkan.');
            return;
        }

        const codeInput = document.getElementById('voucher-code-input');
        const code = codeInput.value.trim().toUpperCase();
        const feedback = document.getElementById('voucher-status-feedback');

        if (code === '') {
            alert('Silakan masukkan kode voucher.');
            return;
        }

        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        feedback.innerHTML = `<span class="text-secondary"><i class="bi bi-hourglass-split"></i> Memvalidasi...</span>`;

        fetch('{{ route("kasir.pos.apply-voucher") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                kode_voucher: code,
                subtotal: subtotal
            })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            if (res.status === 200) {
                appliedVoucher = {
                    kode_voucher: res.body.kode_voucher,
                    tipe: res.body.tipe,
                    nilai: res.body.nilai
                };
                sessionStorage.setItem('applied_voucher', JSON.stringify(appliedVoucher));

                feedback.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill"></i> Voucher "${res.body.kode_voucher}" berhasil digunakan!</span>`;
                
                // Block input and modify button to delete/clear
                codeInput.disabled = true;
                const applyBtn = document.getElementById('apply-voucher-btn');
                applyBtn.textContent = "Hapus";
                applyBtn.className = "btn btn-danger";
                applyBtn.setAttribute("onclick", "removeVoucher()");

                renderCart();
            } else {
                feedback.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill"></i> ${res.body.message || 'Gagal menggunakan voucher.'}</span>`;
            }
        })
        .catch(err => {
            feedback.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Terjadi kesalahan koneksi.</span>`;
        });
    }

    /**
     * Remove applied voucher
     */
    function removeVoucher() {
        appliedVoucher = null;
        sessionStorage.removeItem('applied_voucher');

        const codeInput = document.getElementById('voucher-code-input');
        codeInput.disabled = false;
        codeInput.value = '';

        const applyBtn = document.getElementById('apply-voucher-btn');
        applyBtn.textContent = "Terapkan";
        applyBtn.className = "btn btn-primary";
        applyBtn.setAttribute("onclick", "applyVoucher()");

        document.getElementById('voucher-status-feedback').textContent = '';

        renderCart();
    }

    /**
     * Calculate and display payment change
     */
    function calculateChange() {
        const cashInput = document.getElementById('payment-cash-input');
        const errorFeedback = document.getElementById('payment-error-feedback');
        const submitBtn = document.getElementById('checkout-submit-btn');
        
        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        let discount = 0;

        if (appliedVoucher) {
            if (appliedVoucher.tipe === 'persen') {
                discount = subtotal * (appliedVoucher.nilai / 100);
                if (discount > 50000) discount = 50000;
            } else {
                discount = appliedVoucher.nilai;
                if (discount > subtotal) discount = subtotal;
            }
        }

        const total = (subtotal - discount) * 1.11; // subtotal - discount + 11% PPN
        const cashPaid = parseFloat(cashInput.value);

        if (cart.length === 0 || isNaN(cashPaid)) {
            document.getElementById('calc-change').textContent = 'Rp 0';
            submitBtn.disabled = true;
            errorFeedback.classList.add('d-none');
            return;
        }

        // Form fields bindings
        document.getElementById('uang_bayar_input').value = cashPaid;

        if (cashPaid < total) {
            document.getElementById('calc-change').textContent = 'Rp 0';
            errorFeedback.classList.remove('d-none');
            submitBtn.disabled = true;
        } else {
            const change = cashPaid - total;
            document.getElementById('calc-change').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(change);
            errorFeedback.classList.add('d-none');
            submitBtn.disabled = false;
        }
    }

    /**
     * Submit form checkout after clearing persistence cart session
     */
    function submitCheckout() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong.');
        return;
    }

    if (confirm('Selesaikan transaksi POS dan simpan?')) {
        document.getElementById('checkout-form').submit();
    }
}
</script>
@endsection
