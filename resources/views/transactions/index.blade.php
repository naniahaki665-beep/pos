@extends('layouts.app')

@section('content')

<style>
    /* ================= GLOBAL DARK THEME ================= */
    .pos-page {
        min-height: calc(100vh - 70px);
        background-color: #0f172a;
        color: #f1f5f9;
        padding: 28px 0 40px;
        font-family: inherit;
    }

    .pos-container {
        width: min(1450px, calc(100% - 40px));
        margin: auto;
    }

    /* ================= HEADER ================= */
    .pos-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .pos-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .pos-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 25px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.25);
    }

    .pos-title h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        color: #ffffff;
    }

    .pos-title p {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 14px;
    }

    .cashier-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #1e293b;
        padding: 9px 14px;
        border-radius: 14px;
        border: 1px solid #334155;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .cashier-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cashier-box strong {
        display: block;
        font-size: 13px;
        color: #f8fafc;
    }

    .cashier-box span {
        display: block;
        font-size: 11px;
        color: #94a3b8;
    }

    /* ================= LAYOUT ================= */
    .pos-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 400px;
        gap: 22px;
        align-items: start;
    }

    .product-panel,
    .cart-panel {
        background: #1e293b;
        border-radius: 20px;
        border: 1px solid #334155;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    }

    .product-panel {
        padding: 22px;
    }

    /* ================= SEARCH ================= */
    .search-row {
        display: grid;
        grid-template-columns: 1fr auto auto;
        gap: 10px;
        margin-bottom: 18px;
    }

    .search-box {
        position: relative;
    }

    .search-box span {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
    }

    .search-box input {
        width: 100%;
        height: 45px;
        border: 1px solid #334155;
        background: #0f172a;
        color: #f8fafc;
        border-radius: 12px;
        padding: 0 15px 0 42px;
        outline: none;
        font-size: 13px;
        box-sizing: border-box;
        transition: .2s;
    }

    .search-box input::placeholder {
        color: #64748b;
    }

    .search-box input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .btn-search,
    .btn-reset {
        height: 45px;
        border: 0;
        border-radius: 12px;
        padding: 0 20px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-search {
        color: white;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
    }

    .btn-reset {
        color: #94a3b8;
        background: #334155;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-reset:hover {
        background: #475569;
        color: #f8fafc;
    }

    /* ================= CATEGORY ================= */
    .category-title {
        font-size: 12px;
        font-weight: 700;
        color: #94a3b8;
        margin-bottom: 9px;
    }

    .categories {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .category-btn {
        border: 1px solid #334155;
        border-radius: 999px;
        padding: 8px 16px;
        background: #0f172a;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .category-btn:hover {
        background: #1e293b;
        color: #f8fafc;
    }

    .category-btn.active {
        color: white;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border-color: transparent;
        box-shadow: 0 5px 12px rgba(99, 102, 241, 0.3);
    }

    /* ================= PRODUCT ================= */
    .product-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .product-heading h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #f8fafc;
    }

    .product-count {
        font-size: 12px;
        color: #64748b;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .product-card {
        border: 1px solid #334155;
        border-radius: 16px;
        padding: 13px;
        background: #0f172a;
        transition: .25s;
        min-width: 0;
    }

    .product-card:hover {
        transform: translateY(-3px);
        border-color: #6366f1;
        box-shadow: 0 12px 25px rgba(99, 102, 241, 0.15);
    }

    .product-image {
        height: 125px;
        border-radius: 13px;
        background: #1e293b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        margin-bottom: 12px;
    }

    .product-name {
        font-size: 13px;
        font-weight: 800;
        color: #f8fafc;
        min-height: 36px;
        line-height: 1.4;
    }

    .product-sku {
        font-size: 10px;
        color: #818cf8;
        font-weight: 700;
        margin-top: 3px;
    }

    .product-category {
        font-size: 10px;
        color: #64748b;
        margin-top: 3px;
    }

    .product-price {
        font-size: 15px;
        font-weight: 800;
        color: #38bdf8;
        margin-top: 10px;
    }

    .product-stock {
        font-size: 10px;
        color: #94a3b8;
        margin: 4px 0 10px;
    }

    .stock-number {
        color: #34d399;
        font-weight: 800;
    }

    .add-btn {
        width: 100%;
        border: 0;
        border-radius: 9px;
        padding: 9px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .add-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 7px 15px rgba(99, 102, 241, 0.3);
    }

    /* ================= CART ================= */
    .cart-panel {
        position: sticky;
        top: 20px;
        overflow: hidden;
    }

    .cart-header {
        padding: 20px;
        color: white;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .cart-header-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .cart-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .cart-title-icon {
        font-size: 25px;
    }

    .cart-title h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
    }

    .cart-title p {
        margin: 3px 0 0;
        color: #e0e7ff;
        font-size: 11px;
    }

    .clear-cart {
        border: 0;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 9px;
        cursor: pointer;
    }

    .clear-cart:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .cart-body {
        padding: 18px;
    }

    .empty-cart {
        text-align: center;
        padding: 55px 10px;
        color: #64748b;
    }

    .empty-cart .emoji {
        font-size: 48px;
        margin-bottom: 10px;
    }

    .empty-cart strong {
        display: block;
        color: #94a3b8;
        font-size: 14px;
    }

    .empty-cart p {
        font-size: 12px;
        margin-top: 5px;
    }

    .cart-items {
        max-height: 340px;
        overflow-y: auto;
    }

    .cart-item {
        display: flex;
        gap: 11px;
        padding-bottom: 15px;
        margin-bottom: 15px;
        border-bottom: 1px solid #334155;
    }

    .cart-item-image {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .cart-item-content {
        flex: 1;
        min-width: 0;
    }

    .cart-item-top {
        display: flex;
        justify-content: space-between;
        gap: 5px;
    }

    .cart-item-name {
        font-size: 12px;
        font-weight: 800;
        color: #f8fafc;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .remove-item {
        border: 0;
        background: none;
        color: #ef4444;
        cursor: pointer;
    }

    .cart-item-price {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 3px;
    }

    .cart-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 9px;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .qty-control button {
        width: 27px;
        height: 27px;
        border: 0;
        border-radius: 8px;
        background: #334155;
        color: #f8fafc;
        font-weight: 800;
        cursor: pointer;
    }

    .qty-control button:hover {
        background: #475569;
    }

    .qty-control span {
        width: 20px;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        color: #f8fafc;
    }

    .cart-subtotal {
        font-size: 12px;
        font-weight: 800;
        color: #38bdf8;
    }

    /* ================= SUMMARY ================= */
    .summary {
        border-top: 1px solid #334155;
        padding-top: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px dashed #334155;
        padding-top: 14px;
        margin-top: 4px;
    }

    .total-row span:first-child {
        font-weight: 800;
        color: #f8fafc;
    }

    .total-value {
        color: #38bdf8;
        font-size: 22px;
        font-weight: 900;
    }

    /* ================= PAYMENT ================= */
    .payment-label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: #94a3b8;
        margin: 17px 0 7px;
    }

    .payment-input {
        width: 100%;
        height: 43px;
        box-sizing: border-box;
        border: 1px solid #334155;
        background: #0f172a;
        color: #f8fafc;
        border-radius: 11px;
        padding: 0 13px;
        outline: none;
        font-size: 14px;
        font-weight: 600;
    }

    .payment-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .change-box {
        display: flex;
        justify-content: space-between;
        padding: 11px 13px;
        border-radius: 10px;
        margin-top: 8px;
        font-size: 12px;
        font-weight: 800;
    }

    .change-ok {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .change-less {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .methods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }

    .method-btn {
        height: 39px;
        border-radius: 9px;
        border: 1px solid #334155;
        background: #0f172a;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .method-btn.active {
        border-color: #6366f1;
        background: rgba(99, 102, 241, 0.2);
        color: #818cf8;
    }

    /* ================= CHECKOUT ================= */
    .checkout-btn {
        width: 100%;
        height: 46px;
        margin-top: 17px;
        border: 0;
        border-radius: 11px;
        color: white;
        font-weight: 900;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        cursor: pointer;
        transition: .2s;
    }

    .checkout-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }

    .checkout-btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .payment-warning {
        margin-top: 8px;
        padding: 9px 12px;
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1200px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1050px) {
        .pos-layout {
            grid-template-columns: 1fr;
        }

        .cart-panel {
            position: relative;
            top: 0;
        }

        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .pos-container {
            width: calc(100% - 24px);
        }

        .pos-header {
            align-items: flex-start;
        }

        .cashier-box {
            display: none;
        }

        .search-row {
            grid-template-columns: 1fr;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 430px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pos-page" x-data="posApp()">
    <div class="pos-container">

        {{-- HEADER --}}
        <div class="pos-header">
            <div class="pos-title">
                <div class="pos-icon">🛒</div>
                <div>
                    <h1>Transaksi Kasir</h1>
                    <p>Pilih produk untuk dimasukkan ke keranjang.</p>
                </div>
            </div>

            <div class="cashier-box">
                <div>
                    <strong>Kasir</strong>
                    <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                </div>
                <div class="cashier-avatar">👤</div>
            </div>
        </div>

        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div style="margin-bottom:20px; padding:13px 16px; background:rgba(239, 68, 68, 0.15); color:#f87171; border:1px solid rgba(239, 68, 68, 0.3); border-radius:12px; font-size:13px; font-weight:700;">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        {{-- PESAN SUCCESS --}}
        @if(session('success'))
            <div style="margin-bottom:20px; padding:13px 16px; background:rgba(16, 185, 129, 0.15); color:#34d399; border:1px solid rgba(16, 185, 129, 0.3); border-radius:12px; font-size:13px; font-weight:700;">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="pos-layout">

            {{-- PRODUK PANEL --}}
            <div class="product-panel">
                {{-- SEARCH --}}
                <form method="GET" action="{{ route('transactions.index') }}" class="search-row">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau SKU produk...">
                    </div>
                    <button type="submit" class="btn-search">🔍 Cari</button>
                    <a href="{{ route('transactions.index') }}" class="btn-reset">↻ Reset</a>
                </form>

                {{-- KATEGORI --}}
                <div class="category-title">Kategori Produk</div>
                <div class="categories">
                    <a href="{{ route('transactions.index', ['search' => $search ?? '']) }}" class="category-btn {{ !($categoryId ?? false) ? 'active' : '' }}">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('transactions.index', ['category_id' => $category->id, 'search' => $search ?? '']) }}" class="category-btn {{ ($categoryId ?? null) == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                {{-- JUDUL PRODUK --}}
                <div class="product-heading">
                    <h2>Daftar Produk</h2>
                    <span class="product-count">{{ $products->count() }} produk tersedia</span>
                </div>

                {{-- LIST PRODUK --}}
                @if($products->count())
                    <div class="product-grid">
                        @foreach($products as $product)
                            <div class="product-card">
                                <div class="product-image">📦</div>
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-sku">SKU {{ $product->sku ?? '-' }}</div>
                                <div class="product-category">{{ $product->category->name ?? 'Tanpa Kategori' }}</div>
                                <div class="product-price">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</div>
                                <div class="product-stock">
                                    Stok: <span class="stock-number">{{ $product->stock }} pcs</span>
                                </div>
                                <button type="button" class="add-btn" @click="addProduct({
                                    id: {{ $product->id }},
                                    name: @js($product->name),
                                    price: {{ $product->sell_price }},
                                    stock: {{ $product->stock }}
                                })">
                                    ＋ Tambah
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-cart">
                        <div class="emoji">🔍</div>
                        <strong>Produk tidak ditemukan</strong>
                        <p>Coba gunakan pencarian atau kategori lain.</p>
                    </div>
                @endif
            </div>

            {{-- KERANJANG PANEL --}}
            <div class="cart-panel">
                <div class="cart-header">
                    <div class="cart-header-top">
                        <div class="cart-title">
                            <div class="cart-title-icon">🛒</div>
                            <div>
                                <h2>Keranjang Belanja</h2>
                                <p><span x-text="cart.length"></span> jenis produk</p>
                            </div>
                        </div>
                        <button type="button" class="clear-cart" x-show="cart.length > 0" @click="clearCart()">🗑</button>
                    </div>
                </div>

                <div class="cart-body">
                    {{-- CART KOSONG --}}
                    <div class="empty-cart" x-show="cart.length === 0">
                        <div class="emoji">🛒</div>
                        <strong>Keranjang masih kosong</strong>
                        <p>Pilih produk di sebelah kiri</p>
                    </div>

                    {{-- CART ITEM --}}
                    <div class="cart-items" x-show="cart.length > 0">
                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="cart-item">
                                <div class="cart-item-image">📦</div>
                                <div class="cart-item-content">
                                    <div class="cart-item-top">
                                        <div class="cart-item-name" x-text="item.name"></div>
                                        <button type="button" class="remove-item" @click="removeItem(index)">✕</button>
                                    </div>
                                    <div class="cart-item-price" x-text="'Rp ' + formatNumber(item.price)"></div>
                                    <div class="cart-bottom">
                                        <div class="qty-control">
                                            <button type="button" @click="decrease(index)">−</button>
                                            <span x-text="item.quantity"></span>
                                            <button type="button" @click="increase(index)">+</button>
                                        </div>
                                        <div class="cart-subtotal" x-text="'Rp ' + formatNumber(item.price * item.quantity)"></div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- RINGKASAN & CHECKOUT --}}
                    <div x-show="cart.length > 0" class="summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp <span x-text="formatNumber(total())"></span></span>
                        </div>

                        <div class="total-row">
                            <span>Total</span>
                            <span class="total-value">Rp <span x-text="formatNumber(total())"></span></span>
                        </div>

                        {{-- UANG DIBAYAR --}}
                        <label class="payment-label">Uang Dibayar</label>
                        <input type="text" class="payment-input" inputmode="numeric" autocomplete="off" x-model="paidDisplay" @input="formatPaidAmount()" placeholder="Masukkan uang pembayaran">

                        <div class="change-box" :class="paid >= total() ? 'change-ok' : 'change-less'">
                            <span>Kembalian</span>
                            <span x-text="'Rp ' + formatNumber(Math.max(0, paid - total()))"></span>
                        </div>

                        <div class="payment-warning" x-show="paid > 0 && paid < total()">
                            ⚠️ Uang pembayaran masih kurang.
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <label class="payment-label">Metode Pembayaran</label>
                        <div class="methods">
                            <button type="button" class="method-btn" :class="paymentMethod === 'cash' ? 'active' : ''" @click="paymentMethod = 'cash'">CASH</button>
                            <button type="button" class="method-btn" :class="paymentMethod === 'qris' ? 'active' : ''" @click="paymentMethod = 'qris'">QRIS</button>
                            <button type="button" class="method-btn" :class="paymentMethod === 'debit' ? 'active' : ''" @click="paymentMethod = 'debit'">DEBIT</button>
                        </div>

                        {{-- FORM CHECKOUT --}}
                        <form method="POST" action="{{ route('transactions.store') }}" @submit="prepareCheckout($event)">
                            @csrf
                            <input type="hidden" name="paid_amount" :value="paid">
                            <input type="hidden" name="payment_method" :value="paymentMethod">

                            <template x-for="(item, index) in cart" :key="item.id">
                                <div>
                                    <input type="hidden" :name="'items[' + index + '][product_id]'" :value="item.id">
                                    <input type="hidden" :name="'items[' + index + '][quantity]'" :value="item.quantity">
                                </div>
                            </template>

                            <button type="submit" class="checkout-btn" :disabled="cart.length === 0 || (paymentMethod === 'cash' && paid < total())">
                                💳 Checkout
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT ALPINE JS --}}
<script>
    function posApp() {
        return {
            cart: [],
            paid: 0,
            paidDisplay: '',
            paymentMethod: 'cash',

            addProduct(product) {
                let existing = this.cart.find(item => item.id === product.id);
                if (existing) {
                    if (existing.quantity < product.stock) {
                        existing.quantity++;
                    } else {
                        alert('Stok produk telah mencapai batas maksimum.');
                    }
                } else {
                    if (product.stock > 0) {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            stock: product.stock,
                            quantity: 1
                        });
                    } else {
                        alert('Stok produk habis.');
                    }
                }
            },

            increase(index) {
                if (this.cart[index].quantity < this.cart[index].stock) {
                    this.cart[index].quantity++;
                } else {
                    alert('Stok produk tidak mencukupi.');
                }
            },

            decrease(index) {
                if (this.cart[index].quantity > 1) {
                    this.cart[index].quantity--;
                } else {
                    this.removeItem(index);
                }
            },

            removeItem(index) {
                this.cart.splice(index, 1);
            },

            clearCart() {
                this.cart = [];
                this.paid = 0;
                this.paidDisplay = '';
            },

            total() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },

            formatPaidAmount() {
                let rawValue = this.paidDisplay.replace(/\D/g, '');
                this.paid = rawValue ? parseInt(rawValue, 10) : 0;
                this.paidDisplay = rawValue ? this.formatNumber(this.paid) : '';
            },

            formatNumber(val) {
                return new Intl.NumberFormat('id-ID').format(val || 0);
            },

            prepareCheckout(e) {
                if (this.cart.length === 0) {
                    e.preventDefault();
                    alert('Keranjang belanjaan masih kosong.');
                    return;
                }

                if (this.paymentMethod === 'cash' && this.paid < this.total()) {
                    e.preventDefault();
                    alert('Uang pembayaran masih kurang.');
                    return;
                }
            }
        }
    }
</script>

@endsection