@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Buyer')

@section('content')
<style>
    .product-card-dashboard {
        position: relative;
        cursor: pointer;
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        height: 100%;
    }
    .product-card-dashboard a.stretched-link {
        z-index: 2;
    }
    .product-card-dashboard:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
    }
    .theme-hero-bg .card-body h1.display-5 {
        color: #ffffff !important;
    }
    .product-image-dashboard {
        position: relative;
        height: 140px;
        overflow: hidden;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    }
    .product-image-dashboard img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .product-card-dashboard:hover .product-image-dashboard img {
        transform: scale(1.05);
    }
    .product-overlay-dashboard {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.08) 100%);
    }
    .product-badge-dashboard {
        position: absolute;
        top: 8px;
        right: 8px;
        padding: 0.3rem 0.6rem;
        font-size: 0.65rem;
        font-weight: 700;
        border-radius: 9999px;
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        z-index: 1;
    }
    .product-body-dashboard {
        padding: 0.9rem;
    }
    .product-name-dashboard {
        font-weight: 700;
        color: #111827;
        font-size: 0.9rem;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 0.35rem;
    }
    .product-price-dashboard {
        font-size: 0.95rem;
        font-weight: 700;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .product-stock-dashboard {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
    }
</style>
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card rounded-4 border-0 shadow-md overflow-hidden animate-slide-in-down">
            <div class="theme-hero-bg" style="background: linear-gradient(135deg, #07203a 0%, #0ea5b6 100%);">
                <div class="card-body text-white py-5 px-4" style="color: #ffffff;">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">🛍️ Pembeli</span>
                            <h1 class="display-5 fw-bold mb-3">Halo, {{ auth()->user()->name ?? 'Pembeli' }}! 👋</h1>
                            <p class="lead" style="color: rgba(255, 255, 255, 0.85); font-weight: 500;">Jelajahi koleksi produk terbaru, kelola pesanan Anda, dan temukan penawaran eksklusif khusus untuk Anda.</p>
                        </div>
                        <div class="col-lg-4 text-center">
                            <i class="bx bx-shopping-bag" style="font-size: 5rem; opacity: 0.2;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4 animate-slide-in-up" style="animation-delay: 0.2s">
        <div class="card h-100 shadow-sm rounded-4 hover-lift border-start border-4 border-primary">
            <div class="card-body py-5 text-center">
                <div class="mb-3">
                    <i class="bx bx-shopping-bag" style="font-size: 3rem; color: #3b82f6;"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">🛒 Belanja Sekarang</h5>
                <p class="text-muted mb-4">Jelajahi ribuan produk pilihan dengan harga terbaik.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary fw-bold w-100">
                    <i class="bx bx-arrow-to-right"></i> Lihat Katalog
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 animate-slide-in-up" style="animation-delay: 0.3s">
        <div class="card h-100 shadow-sm rounded-4 hover-lift border-start border-4 border-success">
            <div class="card-body py-5 text-center">
                <div class="mb-3">
                    <i class="bx bx-list-check" style="font-size: 3rem; color: #10b981;"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">📋 Pesanan Saya</h5>
                <p class="text-muted mb-4">Pantau status pesanan dan lacak pengiriman Anda.</p>
                <a href="{{ route('orders.index') }}" class="btn btn-success fw-bold w-100">
                    <i class="bx bx-arrow-to-right"></i> Riwayat Pesanan
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 animate-slide-in-up" style="animation-delay: 0.4s">
        <div class="card h-100 shadow-sm rounded-4 hover-lift border-start border-4 border-info">
            <div class="card-body py-5 text-center">
                <div class="mb-3">
                    <i class="bx bx-home-heart" style="font-size: 3rem; color: #06b6d4;"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">🏠 Kembali ke Beranda</h5>
                <p class="text-muted mb-4">Lihat penawaran spesial dan produk rekomendasi.</p>
                <a href="{{ url('/') }}" class="btn btn-outline-primary fw-bold w-100">
                    <i class="bx bx-arrow-to-right"></i> Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-4">
    <div class="col-12">
        <div class="card shadow-sm rounded-4 animate-slide-in-up" style="animation-delay: 0.5s">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="card-title mb-1 fw-bold">💡 Tips Berbelanja</h5>
                        <p class="text-muted mb-0">Dapatkan pengalaman belanja yang lebih baik dengan tips dari kami.</p>
                    </div>
                    <i class="bx bx-lightbulb" style="font-size: 2rem; color: #f59e0b; opacity: 0.5;"></i>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="p-3 rounded-3" style="background: rgba(59, 130, 246, 0.08); border-left: 4px solid #3b82f6;">
                            <h6 class="fw-bold mb-2">✓ Cepat & Aman</h6>
                            <small class="text-muted">Checkout tercepat dengan berbagai metode pembayaran aman.</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 rounded-3" style="background: rgba(16, 185, 129, 0.08); border-left: 4px solid #10b981;">
                            <h6 class="fw-bold mb-2">📦 Garansi</h6>
                            <small class="text-muted">Semua produk dijamin keaslian dengan garansi resmi.</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 rounded-3" style="background: rgba(245, 158, 11, 0.08); border-left: 4px solid #f59e0b;">
                            <h6 class="fw-bold mb-2">🎁 Promosi</h6>
                            <small class="text-muted">Ikuti promosi mingguan dan dapatkan diskon hingga 50%.</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 rounded-3" style="background: rgba(6, 182, 212, 0.08); border-left: 4px solid #06b6d4;">
                            <h6 class="fw-bold mb-2">🚚 Pengiriman</h6>
                            <small class="text-muted">Pengiriman cepat ke seluruh Indonesia dengan tracking real-time.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-4 animate-slide-in-up" style="animation-delay: 0.6s">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="fw-bold mb-1">⭐ Produk Rekomendasi</h5>
                <small class="text-muted">Produk pilihan yang mungkin Anda sukai.</small>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-primary fw-bold">Lihat Semua →</a>
        </div>
        
        @if($recommendedProducts && $recommendedProducts->count())
        <div class="row g-2">
            @foreach($recommendedProducts as $product)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <div class="card product-card-dashboard">
                    <a href="{{ route('shop.show', $product->slug) }}" class="stretched-link"></a>
                    <div class="product-image-dashboard">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted" style="font-size: 1.5rem;">
                            📦
                        </div>
                        @endif
                        <div class="product-overlay-dashboard"></div>
                        <span class="product-badge-dashboard">⭐ {{ $product->stock }}</span>
                    </div>
                    <div class="product-body-dashboard">
                        <h6 class="product-name-dashboard" title="{{ $product->name }}">{{ $product->name }}</h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="product-price-dashboard">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="alert alert-info rounded-4 border-0">
            <i class="bx bx-info-circle me-2"></i> Lihat katalog produk kami untuk menemukan produk yang Anda cari.
        </div>
        @endif
    </div>
</div>
@endsection
