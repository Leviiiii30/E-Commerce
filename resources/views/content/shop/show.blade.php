@extends('layouts/contentNavbarLayout')

@section('title', $product->name)

@section('content')
<style>
    .product-detail-breadcrumb {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
        font-size: 0.95rem;
    }

    .product-detail-breadcrumb a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .product-detail-breadcrumb a:hover {
        color: #1d4ed8;
    }

    .product-detail-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    }

    .product-detail-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        padding: 2rem;
    }

    .product-image-container {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 1.25rem;
        min-height: 400px;
        overflow: hidden;
        position: relative;
    }

    .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .product-image-container:hover img {
        transform: scale(1.08);
    }

    .product-image-container::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.08) 100%);
        pointer-events: none;
    }

    .product-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-detail-title {
        font-size: 2rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .product-detail-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .product-detail-badge {
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-category-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
    }

    .product-seller-badge {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: white;
    }

    .product-detail-description {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .product-detail-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(6, 182, 212, 0.03) 100%);
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }

    .product-detail-meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .product-detail-meta-label {
        color: #6b7280;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .product-detail-meta-value {
        color: #1f2937;
        font-weight: 800;
        font-size: 1.25rem;
    }

    .product-price-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(148, 163, 184, 0.12);
        margin-bottom: 1.5rem;
    }

    .product-price {
        font-size: 2.25rem;
        font-weight: 900;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .product-stock-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .product-stock-indicator.in-stock {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(6, 182, 212, 0.08) 100%);
        color: #059669;
    }

    .product-stock-indicator.out-of-stock {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.08) 100%);
        color: #b91c1c;
    }

    .product-quantity-section {
        display: flex;
        align-items: flex-end;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .quantity-input-group {
        display: flex;
        align-items: center;
        border: 2px solid rgba(148, 163, 184, 0.16);
        border-radius: 0.75rem;
        overflow: hidden;
    }

    .quantity-input-group button {
        background: transparent;
        border: none;
        padding: 0.5rem 1rem;
        cursor: pointer;
        color: #6b7280;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .quantity-input-group button:hover {
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
    }

    .quantity-input-group input {
        border: none;
        padding: 0.5rem 0.75rem;
        text-align: center;
        font-weight: 700;
        width: 60px;
    }

    .product-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-add-cart {
        flex: 1;
        min-width: 200px;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        color: white;
        font-weight: 800;
        padding: 1rem;
        border-radius: 0.875rem;
        font-size: 1rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
    }

    .btn-add-cart:hover:not(:disabled) {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.35);
    }

    .btn-add-cart:disabled {
        background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-add-cart i {
        margin-right: 0.5rem;
    }

    .btn-login {
        flex: 1;
        min-width: 200px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: white;
        font-weight: 800;
        padding: 1rem;
        border-radius: 0.875rem;
        font-size: 1rem;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-login:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(16, 185, 129, 0.35);
        color: white;
    }

    .btn-login i {
        margin-right: 0.5rem;
    }

    @media (max-width: 768px) {
        .product-detail-row {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1.5rem;
        }

        .product-detail-title {
            font-size: 1.5rem;
        }

        .product-price {
            font-size: 1.75rem;
        }

        .product-image-container {
            min-height: 300px;
        }
    }
</style>

<div class="animate-slide-in-down">
    <div class="product-detail-breadcrumb">
        <a href="{{ route('shop.index') }}"><i class="bx bx-shop"></i> Toko</a>
        <span>/</span>
        <span style="color: #6b7280;">{{ $product->name }}</span>
    </div>

    <div class="product-detail-container animate-scale-in">
        <div class="product-detail-row">
            <!-- Product Image -->
            <div class="product-image-container">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div style="text-align: center; display: flex; align-items: center; justify-content: center; height: 100%; width: 100%;">
                        <div>
                            <i class="bx bx-image" style="font-size: 4rem; color: #d1d5db; opacity: 0.5;"></i>
                            <p style="color: #9ca3af; margin-top: 1rem; font-weight: 600;">Tidak ada gambar</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <div>
                    <!-- Badges -->
                    <div class="product-detail-badges">
                        <span class="product-detail-badge product-category-badge">
                            🏷️ {{ $product->category ?: 'Umum' }}
                        </span>
                        @if($product->seller)
                        <span class="product-detail-badge product-seller-badge">
                            👨‍💼 {{ $product->seller->name }}
                        </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="product-detail-title">{{ $product->name }}</h1>

                    <!-- Description -->
                    <p class="product-detail-description">
                        {{ $product->description }}
                    </p>

                    <!-- Meta Info -->
                    <div class="product-detail-meta">
                        <div class="product-detail-meta-item">
                            <span class="product-detail-meta-label">📦 Stok Tersedia</span>
                            <span class="product-detail-meta-value">{{ $product->stock }} unit</span>
                        </div>
                        <div class="product-detail-meta-item">
                            <span class="product-detail-meta-label">⭐ Rating</span>
                            <span class="product-detail-meta-value">4.8 / 5.0</span>
                        </div>
                    </div>

                    <!-- Price Section -->
                    <div class="product-price-section">
                        <div>
                            <div style="color: #6b7280; font-weight: 600; font-size: 0.85rem; margin-bottom: 0.25rem;">Harga</div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="product-stock-indicator {{ $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
                            {{ $product->stock > 0 ? '✓ Tersedia' : '✕ Habis' }}
                        </div>
                    </div>
                </div>

                <!-- Purchase Section -->
                @auth
                    @if(auth()->user()->role !== 'admin')
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf

                            <div class="product-quantity-section">
                                <div>
                                    <label for="quantity" style="display: block; color: #6b7280; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">📊 Jumlah</label>
                                    <div class="quantity-input-group">
                                        <button type="button" onclick="decreaseQuantity()" class="btn-qty">−</button>
                                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" readonly>
                                        <button type="button" onclick="increaseQuantity({{ $product->stock }})" class="btn-qty">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="product-actions">
                                <button type="submit" class="btn-add-cart" {{ $product->stock === 0 ? 'disabled' : '' }}>
                                    @if($product->stock === 0)
                                        <i class="bx bx-block"></i> Stok Habis
                                    @else
                                        <i class="bx bx-cart-add"></i> Tambah ke Keranjang
                                    @endif
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <div class="product-actions">
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="bx bx-log-in"></i> Login untuk Membeli
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<script>
function increaseQuantity(max) {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value) || 1;
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQuantity() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value) || 1;
    if (current > 1) {
        input.value = current - 1;
    }
}
</script>
@endsection
