@extends('layouts/contentNavbarLayout')

@section('title', 'Keranjang')

@section('content')
<style>
        /* Skeleton Loader */
        .skeleton {
            background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 37%, #f3f4f6 63%);
            background-size: 400% 100%;
            animation: skeleton-loading 1.4s ease infinite;
            border-radius: 0.75rem;
            min-height: 24px;
        }
        .skeleton-avatar {
            width: 56px;
            height: 56px;
            border-radius: 0.875rem;
            margin-right: 1rem;
        }
        .skeleton-text {
            height: 18px;
            width: 80%;
            margin-bottom: 0.5rem;
        }
        .skeleton-btn {
            width: 70px;
            height: 36px;
            border-radius: 0.5rem;
            margin: 0 0.25rem;
        }
        @keyframes skeleton-loading {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }
    .cart-header {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(6, 182, 212, 0.05) 100%);
        border-radius: 1.5rem;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(59, 130, 246, 0.1);
        animation: slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .cart-title {
        font-weight: 900;
        color: var(--text-default);
        font-size: 2.25rem;
        margin-bottom: 0.5rem;
        letter-spacing: -0.03em;
    }

    .cart-subtitle {
        color: var(--text-muted);
        font-size: 1rem;
        font-weight: 500;
    }

    .items-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.5rem;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.1);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    }

    .items-card-header {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(6, 182, 212, 0.03) 100%);
        border-bottom: 2px solid rgba(148, 163, 184, 0.08);
        padding: 1.5rem;
    }

    .items-count {
        font-weight: 900;
        color: var(--text-default);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .items-count i {
        color: #2563eb;
    }

    .table-responsive {
        animation: slideInUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s backwards;
    }

    .cart-table {
        border: none !important;
    }

    .cart-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: none;
    }

    .cart-table thead th {
        font-weight: 900;
        color: var(--text-default);
        border: none;
        padding: 1.25rem;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .cart-table tbody tr {
        border-bottom: 1px solid rgba(148, 163, 184, 0.08);
        transition: all 0.3s ease;
    }

    .cart-table tbody tr:hover {
        background: rgba(37, 99, 235, 0.02);
    }

    .cart-table tbody tr:last-child {
        border-bottom: none;
    }

    .cart-table tbody td {
        padding: 1.5rem 1.25rem;
        border: none;
        vertical-align: middle;
        color: var(--text-default);
        font-weight: 600;
    }

    .product-cell {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .product-avatar {
        width: 56px;
        height: 56px;
        border-radius: 0.875rem;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.15);
    }

    .product-name {
        font-weight: 800;
        color: var(--text-default);
    }

    .price-cell {
        color: #2563eb !important;
        font-weight: 900;
        font-size: 1.05rem;
    }

    .subtotal-cell {
        color: #10b981 !important;
        font-weight: 900;
        font-size: 1.1rem;
    }

    .quantity-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        justify-content: center;
    }

    .quantity-form input {
        width: 70px;
        border-radius: 0.5rem;
        border: 2px solid rgba(148, 163, 184, 0.2);
        padding: 0.5rem;
        font-weight: 700;
        text-align: center;
    }

    .quantity-form input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .quantity-form .btn-update {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: white;
        border: none;
        border-radius: 0.5rem;
        font-weight: 800;
        padding: 0.5rem 0.9rem;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    }

    .quantity-form .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.25);
        color: white;
    }

    .delete-btn {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        border-radius: 0.5rem;
        color: white;
        font-weight: 800;
        padding: 0.5rem 0.9rem;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);
    }

    .delete-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.25);
        color: white;
    }

    .summary-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.5rem;
        border: 1px solid rgba(148, 163, 184, 0.1);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        animation: slideInUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
    }

    .summary-title {
        font-weight: 900;
        color: var(--text-default);
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-divider {
        border-top: 2px solid rgba(148, 163, 184, 0.08);
        padding-top: 1.25rem;
        padding-bottom: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .summary-label {
        color: var(--text-muted);
        font-weight: 600;
    }

    .summary-value {
        color: var(--text-default);
        font-weight: 800;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .summary-total-label {
        color: var(--text-muted);
        font-weight: 800;
        font-size: 0.95rem;
    }

    .summary-total-value {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        font-size: 1.5rem;
    }

    .checkout-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 0.875rem;
        color: white;
        font-weight: 900;
        padding: 1rem;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        width: 100%;
        margin-bottom: 1rem;
        font-size: 1rem;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);
    }

    .checkout-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .continue-shop-btn {
        background: transparent;
        border: 2px solid #2563eb;
        border-radius: 0.875rem;
        color: #2563eb;
        font-weight: 900;
        padding: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        font-size: 0.95rem;
    }

    .continue-shop-btn:hover {
        background: #2563eb;
        color: white;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(6, 182, 212, 0.04) 100%);
        border-radius: 0.875rem;
        border-left: 4px solid #2563eb;
        padding: 1rem;
        margin-top: 1.5rem;
    }

    .info-box small {
        color: var(--text-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .empty-state-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.5rem;
        border: 1px solid rgba(148, 163, 184, 0.1);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    }

    .empty-state-icon {
        font-size: 4.5rem;
        color: rgba(148, 163, 184, 0.3);
        margin-bottom: 1rem;
    }

    .empty-state-title {
        font-weight: 900;
        color: var(--text-default);
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 1.5rem;
    }

    .empty-state-btn {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        border-radius: 0.875rem;
        color: white;
        font-weight: 900;
        padding: 0.8rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
    }

    .empty-state-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.25);
        color: white;
    }

    @media (max-width: 768px) {
        .cart-header {
            padding: 2rem 1.5rem;
        }

        .cart-title {
            font-size: 1.5rem;
        }

        .cart-table thead th {
            font-size: 0.8rem;
            padding: 0.875rem;
        }

        .cart-table tbody td {
            padding: 1rem 0.875rem;
            font-size: 0.9rem;
        }

        .summary-card {
            margin-top: 1.5rem;
        }
    }
</style>

<div class="cart-header">
    <div class="mb-0">
        <h2 class="cart-title">🛒 Keranjang Belanja</h2>
        <p class="cart-subtitle">Tinjau dan kelola produk yang ingin Anda beli sebelum checkout</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show animate-slide-in-down" role="alert" style="border-radius: 0.875rem; border: 1px solid rgba(16, 185, 129, 0.2); background: rgba(16, 185, 129, 0.05);">
    <i class="bx bx-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show animate-slide-in-down" role="alert" style="border-radius: 0.875rem; border: 1px solid rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.05);">
    <i class="bx bx-x-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@php $loading = request()->query('loading', false); @endphp

@if($loading)
<!-- Skeleton Loader State -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="items-card">
            <div class="items-card-header">
                <div class="items-count">
                    <div class="skeleton skeleton-text" style="width: 180px; height: 24px;"></div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table cart-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="fw-bold">Produk</th>
                            <th class="fw-bold text-center">Harga</th>
                            <th class="fw-bold text-center">Jumlah</th>
                            <th class="fw-bold text-end">Subtotal</th>
                            <th class="fw-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i=0;$i<3;$i++)
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <div class="skeleton skeleton-avatar"></div>
                                    <div class="skeleton skeleton-text" style="width: 120px;"></div>
                                </div>
                            </td>
                            <td class="text-center"><div class="skeleton skeleton-text" style="width: 60px;"></div></td>
                            <td>
                                <div class="d-flex align-items-center gap-2 justify-content-center">
                                    <div class="skeleton skeleton-btn"></div>
                                </div>
                            </td>
                            <td class="text-end"><div class="skeleton skeleton-text" style="width: 70px;"></div></td>
                            <td class="text-center"><div class="skeleton skeleton-btn"></div></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="summary-card sticky-top" style="top: 100px;">
            <div class="card-body p-2">
                <h5 class="summary-title">
                    <div class="skeleton skeleton-text" style="width: 120px; height: 24px;"></div>
                </h5>
                <div class="summary-divider">
                    <div class="summary-row">
                        <span class="skeleton skeleton-text" style="width: 60px;"></span>
                        <span class="skeleton skeleton-text" style="width: 70px;"></span>
                    </div>
                    <div class="summary-row">
                        <span class="skeleton skeleton-text" style="width: 60px;"></span>
                        <span class="skeleton skeleton-text" style="width: 70px;"></span>
                    </div>
                    <div class="summary-row">
                        <span class="skeleton skeleton-text" style="width: 60px;"></span>
                        <span class="skeleton skeleton-text" style="width: 70px;"></span>
                    </div>
                </div>
                <div class="summary-total">
                    <span class="skeleton skeleton-text" style="width: 100px;"></span>
                    <span class="skeleton skeleton-text" style="width: 90px; height: 28px;"></span>
                </div>
                <div class="skeleton skeleton-btn" style="width:100%;height:48px;"></div>
                <div class="skeleton skeleton-btn" style="width:100%;height:48px;"></div>
                <div class="info-box mt-3">
                    <div class="skeleton skeleton-text" style="width: 180px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif($items->isEmpty())
<div class="empty-state-card">
    <div class="card-body py-5 text-center">
        <div class="empty-state-icon">
            <i class="bx bx-shopping-bag"></i>
        </div>
        <h4 class="empty-state-title">Keranjang Anda Kosong</h4>
        <p class="empty-state-text">Tambahkan produk favorit untuk memulai belanja</p>
        <a href="{{ route('shop.index') }}" class="btn empty-state-btn">
            <i class="bx bx-arrow-back"></i> Lanjutkan Belanja
        </a>
    </div>
</div>
@else
<div class="row g-4">
    <div class="col-lg-8">
        <div class="items-card">
            <div class="items-card-header">
                <div class="items-count">
                    <i class="bx bx-list-check"></i>
                    <span>{{ $items->count() }} Produk di Keranjang</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table cart-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="fw-bold">Produk</th>
                            <th class="fw-bold text-center">Harga</th>
                            <th class="fw-bold text-center">Jumlah</th>
                            <th class="fw-bold text-end">Subtotal</th>
                            <th class="fw-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr class="animate-fade-in">
                            <td>
                                <div class="product-cell">
                                    <div class="product-avatar">
                                        <i class="bx bx-box"></i>
                                    </div>
                                    <span class="product-name">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td class="text-center price-cell">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="quantity-form">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->stock }}" style="font-weight: 700;">
                                    <button type="submit" class="btn btn-update">Update</button>
                                </form>
                            </td>
                            <td class="text-end subtotal-cell">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <form action="{{ route('cart.remove', $item) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn delete-btn text-white" onclick="return confirm('Hapus item ini dari keranjang?')">
                                        <i class="bx bx-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="summary-card sticky-top" style="top: 100px;">
            <div class="card-body p-2">
                <h5 class="summary-title">
                    <i class="bx bx-receipt" style="color: #2563eb;"></i>
                    Ringkasan Belanja
                </h5>
                
                <div class="summary-divider">
                    <div class="summary-row">
                        <span class="summary-label">Subtotal:</span>
                        <span class="summary-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Pajak (10%):</span>
                        <span class="summary-value">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Pengiriman:</span>
                        <span class="summary-value" style="color: #10b981; font-weight: 900;">GRATIS</span>
                    </div>
                </div>

                <div class="summary-total">
                    <span class="summary-total-label">Total Pembayaran:</span>
                    <span class="summary-total-value">Rp {{ number_format($total + ($total * 0.1), 0, ',', '.') }}</span>
                </div>

                @if(auth()->user()->role !== 'admin')
                <a href="{{ route('cart.checkout') }}" class="btn checkout-btn">
                    <i class="bx bx-credit-card"></i> Lanjutkan Checkout
                </a>
                @endif
                <a href="{{ route('shop.index') }}" class="btn continue-shop-btn">
                    <i class="bx bx-arrow-back"></i> Lanjutkan Belanja
                </a>

                <div class="info-box">
                    <small>
                        <i class="bx bx-info-circle" style="color: #2563eb;"></i>
                        Anda akan menyelesaikan pembelian di halaman checkout berikutnya.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
