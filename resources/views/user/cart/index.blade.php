@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="fw-bold mb-2" style="color: #111827;">Keranjang Belanja</h1>
        <p class="text-muted mb-0">Kelola item yang ingin Anda beli</p>
    </div>

    @if($cartItems->count() > 0)
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" id="selectAllItems" checked>
                                <label class="form-check-label fw-semibold" for="selectAllItems">
                                    Pilih Semua Barang
                                </label>
                            </div>
                            <small class="text-muted" id="selectedItemInfo">Semua item dipilih</small>
                        </div>

                        @foreach($cartItems as $item)
                            <div class="row g-3 align-items-center border-bottom pb-3 mb-3 cart-item-row" data-item-id="{{ $item->id }}">
                                <!-- Checkbox -->
                                <div class="col-md-1 col-2">
                                    <div class="form-check m-0 d-flex justify-content-center">
                                        <input 
                                            class="form-check-input cart-item-checkbox" 
                                            type="checkbox" 
                                            value="{{ $item->id }}" 
                                            id="select-item-{{ $item->id }}"
                                            checked
                                        >
                                    </div>
                                </div>

                                <!-- Book Image -->
                                <div class="col-md-2 col-4">
                                    @if($item->buku->gambar)
                                        <img src="{{ asset('storage/' . $item->buku->gambar) }}" 
                                             alt="{{ $item->buku->judul }}"
                                             class="img-fluid rounded">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px;">
                                            <i class="bi bi-book text-secondary" style="font-size: 2rem;"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Book Info -->
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('user.catalog.show', $item->buku->id) }}" class="text-decoration-none text-dark">
                                        <h5 class="fw-bold mb-2">{{ $item->buku->judul }}</h5>
                                    </a>
                                    <p class="text-muted small mb-1">{{ $item->buku->penulis }}</p>
                                    <p class="text-muted small mb-2">{{ $item->buku->penerbit }}</p>
                                    <p class="fw-semibold mb-0" style="color: #7B3AED;">
                                        Rp {{ number_format($item->buku->harga, 0, ',', '.') }} / pcs
                                    </p>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="col-md-4 col-8">
                                    <label class="form-label small text-muted mb-2">Jumlah</label>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <button type="button" 
                                                class="btn btn-outline-primary d-flex align-items-center justify-content-center"
                                                onclick="updateQuantity({{ $item->id }}, 'decrease', {{ $item->buku->stok }})"
                                                style="width: 36px; height: 36px; border-radius: 8px;">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                        <input type="number" 
                                               id="quantity-{{ $item->id }}"
                                               value="{{ $item->jumlah }}" 
                                               min="1" 
                                               max="{{ $item->buku->stok }}"
                                                 data-price="{{ $item->buku->harga }}"
                                               class="form-control text-center fw-bold"
                                               style="width: 70px; border-radius: 8px;"
                                               onchange="updateQuantityDirect({{ $item->id }}, {{ $item->buku->stok }})"
                                               readonly>
                                        <button type="button" 
                                                class="btn btn-outline-primary d-flex align-items-center justify-content-center"
                                                onclick="updateQuantity({{ $item->id }}, 'increase', {{ $item->buku->stok }})"
                                                style="width: 36px; height: 36px; border-radius: 8px;">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Stok: {{ $item->buku->stok }} tersedia</small>
                                    
                                    <!-- Subtotal -->
                                    <div class="mt-3">
                                        <p class="text-muted small mb-1">Subtotal</p>
                                        <p class="h5 fw-bold mb-0" id="subtotal-{{ $item->id }}" style="color: #7B3AED;">
                                            Rp {{ number_format($item->buku->harga * $item->jumlah, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="col-md-2 col-4 text-end">
                                    <form action="{{ route('user.cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2 ms-auto"
                                                onclick="return confirm('Hapus item ini dari keranjang?')"
                                                style="border-radius: 8px;">
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-lg-inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('user.catalog') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Item Terpilih</span>
                            <span class="fw-semibold" id="totalItems">{{ $cartItems->sum('jumlah') }} item</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold" id="cartSubtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold mb-0">Total Pembayaran</span>
                            <span class="h4 fw-bold mb-0" id="cartTotal" style="color: #7B3AED;">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <form action="{{ route('user.checkout') }}" method="GET" id="checkoutSelectedForm">
                            <div id="selectedItemsContainer"></div>
                            <button type="submit" id="checkoutSelectedBtn" class="btn btn-primary btn-lg w-100 shadow-sm" style="border-radius: 12px;">
                                <i class="bi bi-credit-card me-2"></i>Lanjut ke Pembayaran
                            </button>
                        </form>
                        
                        <div class="alert alert-info mt-3 mb-0" style="border-radius: 12px; font-size: 0.875rem;">
                            <i class="bi bi-info-circle me-2"></i>
                            Harga dan stok dapat berubah sewaktu-waktu
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-secondary" style="font-size: 5rem;"></i>
            <h3 class="h4 fw-semibold mt-4 mb-2">Keranjang Anda Kosong</h3>
            <p class="text-muted mb-4">Belum ada item di keranjang belanja Anda</p>
            <a href="{{ route('user.catalog') }}" class="btn btn-primary">
                <i class="bi bi-book me-2"></i>Mulai Belanja
            </a>
        </div>
    @endif
</div>

<script>
        function formatRupiah(number) {
            return 'Rp ' + Number(number).toLocaleString('id-ID');
        }

        function getSelectedCheckboxes() {
            return Array.from(document.querySelectorAll('.cart-item-checkbox:checked'));
        }

        function syncCheckoutHiddenInputs() {
            const container = document.getElementById('selectedItemsContainer');
            if (!container) return;

            const selected = getSelectedCheckboxes();
            container.innerHTML = selected.map((checkbox) => {
                return `<input type="hidden" name="selected_cart[]" value="${checkbox.value}">`;
            }).join('');
        }

        function recalculateSelectedSummary() {
            const selected = getSelectedCheckboxes();
            let totalItems = 0;
            let totalPrice = 0;

            selected.forEach((checkbox) => {
                const itemId = checkbox.value;
                const quantityInput = document.getElementById(`quantity-${itemId}`);
                if (!quantityInput) return;

                const quantity = parseInt(quantityInput.value || '0', 10);
                const price = parseInt(quantityInput.dataset.price || '0', 10);

                totalItems += quantity;
                totalPrice += price * quantity;
            });

            document.getElementById('totalItems').textContent = `${totalItems} item`;
            document.getElementById('cartSubtotal').textContent = formatRupiah(totalPrice);
            document.getElementById('cartTotal').textContent = formatRupiah(totalPrice);

            const selectedInfo = document.getElementById('selectedItemInfo');
            if (selectedInfo) {
                selectedInfo.textContent = selected.length > 0
                    ? `${selected.length} produk dipilih`
                    : 'Belum ada item dipilih';
            }

            const checkoutButton = document.getElementById('checkoutSelectedBtn');
            if (checkoutButton) {
                checkoutButton.disabled = selected.length === 0;
                checkoutButton.classList.toggle('disabled', selected.length === 0);
            }

            syncCheckoutHiddenInputs();
        }

        function syncSelectAllState() {
            const allCheckboxes = Array.from(document.querySelectorAll('.cart-item-checkbox'));
            const selectAll = document.getElementById('selectAllItems');
            if (!selectAll || allCheckboxes.length === 0) return;

            const checkedCount = allCheckboxes.filter(cb => cb.checked).length;
            selectAll.checked = checkedCount === allCheckboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < allCheckboxes.length;
        }

    // CSRF Token
    const csrfToken = '{{ csrf_token() }}';
    
    // Update quantity via +/- buttons
    async function updateQuantity(cartId, action, maxStock) {
        const input = document.getElementById(`quantity-${cartId}`);
        let currentValue = parseInt(input.value);
        let newValue = currentValue;
        
        if (action === 'increase' && currentValue < maxStock) {
            newValue = currentValue + 1;
        } else if (action === 'decrease' && currentValue > 1) {
            newValue = currentValue - 1;
        } else {
            // Already at limit
            return;
        }
        
        input.value = newValue;
        await sendUpdateRequest(cartId, newValue);
    }
    
    // Update quantity via direct input change
    async function updateQuantityDirect(cartId, maxStock) {
        const input = document.getElementById(`quantity-${cartId}`);
        let value = parseInt(input.value);
        
        if (isNaN(value) || value < 1) {
            value = 1;
        } else if (value > maxStock) {
            value = maxStock;
            alert(`Jumlah maksimal adalah ${maxStock} (sesuai stok tersedia)`);
        }
        
        input.value = value;
        await sendUpdateRequest(cartId, value);
    }
    
    // Send AJAX request to update cart
    async function sendUpdateRequest(cartId, quantity) {
        try {
            // Show loading state
            const subtotalElement = document.getElementById(`subtotal-${cartId}`);
            const originalSubtotal = subtotalElement.innerHTML;
            subtotalElement.innerHTML = '<i class="bi bi-hourglass-split"></i> Updating...';
            
            const response = await fetch(`/user/cart/update/${cartId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ jumlah: quantity })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update subtotal for this item
                subtotalElement.innerHTML = data.subtotal_formatted;
                
                // Update cart totals
                recalculateSelectedSummary();
                
                // Show success animation
                subtotalElement.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    subtotalElement.style.transform = 'scale(1)';
                }, 200);
            } else {
                subtotalElement.innerHTML = originalSubtotal;
                alert('Gagal mengupdate keranjang. Silakan coba lagi.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan refresh halaman.');
        }
    }
    
    // Calculate and update total items
    function updateTotalItems() {
        recalculateSelectedSummary();
    }
    
    // Add smooth transition
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[id^="subtotal-"]').forEach(el => {
            el.style.transition = 'transform 0.2s ease';
        });

        const selectAll = document.getElementById('selectAllItems');
        const itemCheckboxes = document.querySelectorAll('.cart-item-checkbox');

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                itemCheckboxes.forEach((checkbox) => {
                    checkbox.checked = this.checked;
                });
                recalculateSelectedSummary();
                syncSelectAllState();
            });
        }

        itemCheckboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', function() {
                recalculateSelectedSummary();
                syncSelectAllState();
            });
        });

        recalculateSelectedSummary();
        syncSelectAllState();
    });
</script>

<style>
    /* Smooth animations */
    #subtotal-[id^="subtotal-"] {
        transition: all 0.3s ease;
    }
    
    /* Disable spinner in number input */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
    }
</style>
@endsection
