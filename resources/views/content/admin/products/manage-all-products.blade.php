@extends('layouts/contentNavbarLayout')

@section('title', 'Admin - Manajemen Produk')

@section('content')
<style>
    .pagination li.page-item:first-child,
    .pagination li.page-item:last-child,
    .pagination li.page-item:first-child .page-link,
    .pagination li.page-item:last-child .page-link,
    .pagination li.page-item:first-child i,
    .pagination li.page-item:last-child i,
    .pagination li.page-item:first-child svg,
    .pagination li.page-item:last-child svg,
    .pagination .page-link .bx-chevron-left,
    .pagination .page-link .bx-chevron-right,
    .pagination .page-link .bx-chevrons-left,
    .pagination .page-link .bx-chevrons-right,
    .pagination .page-link .bx-arrow-back,
    .pagination .page-link .bx-arrow-to-right,
    .pagination .page-link i[class*="bx-chevron"],
    .pagination .page-link i[class*="bx-arrow"],
    .pagination .page-link svg {
        display: none !important;
    }

    .product-card {
        border: none;
        border-radius: 1.25rem;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        height: 100%;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.15);
    }
    .product-card-image {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    }
    .product-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .product-card:hover .product-card-image img {
        transform: scale(1.08);
    }
    .product-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.12) 100%);
    }
    .product-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 1;
        padding: 0.35rem 0.8rem;
        font-size: 0.7rem;
        font-weight: 700;
        border-radius: 9999px;
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }
    .product-badge.published {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .product-badge.draft {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }
    .product-card-body {
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
    }
    .product-title {
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.5rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .product-description {
        font-size: 0.875rem;
        color: #6b7280;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .product-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-top: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 1rem;
    }
    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .product-stock {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 600;
    }
    .product-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
    }
    .product-actions .btn {
        flex: 1;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.5rem 0.75rem;
        transition: all 0.25s ease;
    }
    .product-actions .btn-outline-secondary {
        border-color: #d1d5db;
        color: #374151;
    }
    .product-actions .btn-outline-secondary:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }
    .product-actions .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        color: white;
    }
    .product-actions .btn-danger:hover {
        opacity: 0.9;
    }
    .category-badge {
        display: inline-block;
        padding: 0.4rem 0.9rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(0,0,0,.08);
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
    .category-belum-dikategorikan {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }
</style>
<div class="row">
    <div class="col-12 mb-3 d-flex justify-content-between align-items-center">
        <h4>Manajemen Produk</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    @php
        $groupedProducts = $products->getCollection()->groupBy(function ($product) {
            return $product->category ?: 'Belum Dikategorikan';
        });
        $categoryMap = [
            'Futsal' => 'category-futsal',
            'Sepak Bola' => 'category-sepak-bola',
            'Voli' => 'category-voli',
            'Badminton' => 'category-badminton',
            'Belum Dikategorikan' => 'category-belum-dikategorikan',
        ];
    @endphp

    @if($products->count())
        @foreach($groupedProducts as $category => $group)
            <div class="col-12 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="category-badge {{ $categoryMap[$category] ?? 'category-belum-dikategorikan' }}">
                        {{ $category }}
                    </span>
                    <small class="text-muted fw-600">{{ $group->count() }} produk</small>
                </div>
                <hr class="my-3" style="border-top: 2px solid #f3f4f6;">
            </div>

            @foreach($group as $product)
                <div class="col-md-3 mb-4">
                    <div class="card product-card">
                        <div class="product-card-image">
                            @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <div class="text-center">
                                    <i class="bx bx-image" style="font-size: 3rem; opacity: 0.5;"></i>
                                    <p>No Image</p>
                                </div>
                            </div>
                            @endif
                            <div class="product-card-overlay"></div>
                            <span class="product-badge {{ $product->published ? 'published' : 'draft' }}">
                                {{ $product->published ? '✓ Terbit' : 'Draft' }}
                            </span>
                        </div>
                        <div class="product-card-body">
                            <h5 class="product-title">{{ $product->name }}</h5>
                            <p class="product-description">{{ $product->description }}</p>
                            <div class="product-stats">
                                <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="product-stock">📦 {{ $product->stock }}</span>
                            </div>
                            <div class="product-actions">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-secondary">✏️ Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" style="flex: 1;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger text-white w-100">🗑️ Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-info">Belum ada produk. Tambahkan produk pertama Anda.</div>
        </div>
    @endif

    <div class="col-12 mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
