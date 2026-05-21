@extends('layouts/contentNavbarLayout')

@section('title', 'Toko - AF TWO SPORTS')

@section('content')
<style>
    .product-card {
        border: none;
        border-radius: 1.5rem;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        height: 100%;
        position: relative;
        background: rgba(255, 255, 255, 0.98);
    }

    .product-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%);
        z-index: 1;
    }

    .product-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 28px 56px rgba(15, 23, 42, 0.18);
        border-color: rgba(59, 130, 246, 0.2);
    }

    .product-card-image {
        position: relative;
        height: 240px;
        overflow: hidden;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    }

    .product-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .product-card:hover .product-card-image img {
        transform: scale(1.12);
    }

    .product-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.15) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .product-card:hover .product-card-overlay {
        opacity: 1;
    }

    .product-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        padding: 0.5rem 0.95rem;
        font-size: 0.8rem;
        font-weight: 800;
        border-radius: 0.75rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: white;
        letter-spacing: 0.3px;
    }

    .product-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .product-title {
        font-weight: 800;
        color: var(--text-default);
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 1.05rem;
    }

    .product-description {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 1.25rem;
        font-weight: 500;
    }

    .product-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 0;
        border-top: 2px solid rgba(148, 163, 184, 0.08);
        border-bottom: 2px solid rgba(148, 163, 184, 0.08);
        margin-bottom: 1.25rem;
    }

    .product-price {
        font-size: 1.4rem;
        font-weight: 900;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    }

    .product-stock {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .category-badge {
        display: inline-block;
        padding: 0.45rem 0.95rem;
        border-radius: 0.75rem;
        font-size: 0.75rem;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .category-futsal {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
    }

    .category-sepak-bola {
        background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
        color: white;
    }

    .category-voli {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
    }

    .category-badminton {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }

    .category-umum {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }

    .shop-header {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(6, 182, 212, 0.05) 100%);
        border-radius: 1.5rem;
        padding: 3rem 2rem;
        margin-bottom: 3rem;
        border: 1px solid rgba(59, 130, 246, 0.1);
        animation: slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .shop-title {
        font-weight: 900;
        color: var(--text-default);
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        letter-spacing: -0.03em;
    }

    .shop-subtitle {
        color: var(--text-muted);
        font-size: 1.05rem;
        font-weight: 500;
    }

    .search-form .input-group {
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.1);
        border-radius: 0.875rem;
        overflow: hidden;
        border: 2px solid rgba(148, 163, 184, 0.16);
        background: rgba(255, 255, 255, 0.98);
        transition: all 0.3s ease;
    }

    .search-form .input-group:focus-within {
        border-color: #2563eb;
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.2);
    }

    .search-form .form-control {
        border: none !important;
        padding: 0.9rem 1.5rem;
        font-size: 0.95rem;
        font-weight: 500;
        background: transparent;
    }

    .search-form .form-control:focus {
        box-shadow: none !important;
        border: none !important;
    }

    .search-form .btn {
        border: none;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: white;
        font-weight: 800;
        padding: 0.9rem 1.8rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-form .btn:hover {
        opacity: 0.95;
        transform: translateX(2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .view-btn {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        color: white;
        border-radius: 0.875rem;
        font-weight: 800;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        margin-top: auto;
        width: 100%;
        padding: 0.8rem;
        font-size: 0.95rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
    }

    .view-btn i {
        margin-right: 0.5rem;
        vertical-align: middle;
    }

    .view-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.25);
        color: white;
    }

    .view-btn:active {
        transform: translateY(-2px);
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        animation: slideInUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s backwards;
    }

    .product-grid > * {
        animation: fadeIn 0.6s ease;
    }

    .empty-state {
        grid-column: 1 / -1;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 3rem;
        animation: slideInUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
    }

    @media (max-width: 768px) {
        .shop-header {
            padding: 2rem 1.5rem;
        }

        .shop-title {
            font-size: 1.75rem;
        }

        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
        }

        .product-card-image {
            height: 160px;
        }

        .product-card-body {
            padding: 1rem;
        }
    }
</style>

<div class="shop-header">
    <div class="row">
        <div class="col-12">
            <h1 class="shop-title">🏪 Koleksi Produk</h1>
            <p class="shop-subtitle">Jelajahi perlengkapan olahraga berkualitas premium dengan harga terbaik</p>
        </div>

        <div class="col-12 mt-3">
            <form method="GET" action="{{ route('shop.index') }}" class="search-form">
                <div class="input-group">
                    <i class="bx bx-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b; z-index: 1;"></i>
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control border-0 shadow-sm" placeholder="Cari produk..." style="padding-left: 2.75rem;">
                    <button class="btn btn-outline-primary text-white" type="submit" style="color: #ffffff !important;">Cari</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($products->isEmpty())
<div class="card border-0 rounded-4 shadow-sm empty-state" style="margin-top: 3rem;">
    <div class="card-body py-5 text-center">
        <i class="bx bx-package" style="font-size: 4rem; color: rgba(148, 163, 184, 0.4);"></i>
        <h4 class="mt-4 fw-bold">Produk Tidak Ditemukan</h4>
        <p class="text-muted mb-4">Coba ubah filter pencarian Anda atau jelajahi kategori lain</p>
        <a href="{{ route('shop.index') }}" class="btn btn-primary fw-bold">
            <i class="bx bx-reset"></i> Lihat Semua Produk
        </a>
    </div>
</div>
@else
<div class="product-grid">
    @foreach($products as $product)
    <div class="card product-card animate-fade-in">
        <div class="product-card-image">
            @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
            @else
            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                <div class="text-center">
                    <i class="bx bx-image" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    <p style="font-size: 0.85rem; margin-top: 0.5rem;">No Image</p>
                </div>
            </div>
            @endif
            <div class="product-card-overlay"></div>
            <span class="product-badge">
                @if($product->stock > 0)
                    ✓ Tersedia
                @else
                    ✕ Habis
                @endif
            </span>
        </div>
        <div class="product-card-body">
            @php
                $categoryClass = 'category-umum';
                if ($product->category === 'Futsal') $categoryClass = 'category-futsal';
                elseif ($product->category === 'Sepak Bola') $categoryClass = 'category-sepak-bola';
                elseif ($product->category === 'Voli') $categoryClass = 'category-voli';
                elseif ($product->category === 'Badminton') $categoryClass = 'category-badminton';
            @endphp
            <span class="category-badge {{ $categoryClass }}">{{ $product->category ?: 'Umum' }}</span>
            
            <h5 class="product-title">{{ $product->name }}</h5>
            <p class="product-description">{{ $product->description }}</p>
            
            <div class="product-stats">
                <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="product-stock">
                    <i class="bx bx-box"></i> {{ $product->stock }}
                </span>
            </div>
            
            <div class="d-flex flex-column gap-2 mt-2">
                <a href="{{ route('shop.show', $product->slug) }}" class="btn view-btn shadow-sm animate__animated animate__pulse animate__faster">
                    <i class="icon-base bx bx-chevron-right"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="pagination-wrapper">
    {{ $products->links() }}
</div>
@endif
@endsection
