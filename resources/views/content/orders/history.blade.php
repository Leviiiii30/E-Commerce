@extends('layouts/contentNavbarLayout')

@section('title', 'Riwayat Pesanan')

@section('content')
<style>
    .history-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 1.25rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 12px 30px rgba(16, 185, 129, 0.15);
    }

    .history-header h2 {
        font-weight: 900;
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }

    .history-header p {
        font-size: 0.95rem;
        opacity: 0.9;
        margin: 0;
    }

    .order-history-card {
        border: none;
        border-radius: 1.25rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        margin-bottom: 1.5rem;
        background: rgba(255, 255, 255, 0.98);
    }

    .order-history-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.15);
    }

    .order-history-header {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(6, 182, 212, 0.05) 100%);
        border-bottom: 2px solid rgba(148, 163, 184, 0.12);
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .order-history-header-left h5 {
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .order-history-header-left small {
        color: #6b7280;
        font-weight: 600;
    }

    .order-history-header-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .order-history-status {
        padding: 0.6rem 1rem;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.85rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .order-history-status.pending {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
    }

    .order-history-status.completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .order-history-status.cancelled {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .order-id-history {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
    }

    .order-history-body {
        padding: 1.5rem;
    }

    .order-history-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(148, 163, 184, 0.12);
    }

    .order-history-info-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .order-history-info-item i {
        font-size: 1.25rem;
        color: #10b981;
    }

    .order-history-info-item div small {
        display: block;
        color: #6b7280;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .order-history-info-item div strong {
        display: block;
        color: #1f2937;
        font-weight: 700;
    }

    .order-history-items-table {
        width: 100%;
        margin-bottom: 1.5rem;
    }

    .order-history-items-table thead {
        background: rgba(148, 163, 184, 0.06);
    }

    .order-history-items-table thead th {
        font-weight: 700;
        color: #374151;
        padding: 0.75rem 1rem;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .order-history-items-table tbody td {
        padding: 0.875rem 1rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        color: #374151;
        font-weight: 500;
    }

    .order-history-items-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-history-items-table tbody tr:hover {
        background: rgba(16, 185, 129, 0.02);
    }

    .order-history-product-name {
        font-weight: 600;
        color: #1f2937;
    }

    .order-history-price {
        color: #10b981;
        font-weight: 700;
    }

    .order-history-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
    }

    .order-history-total {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .order-history-total small {
        color: #6b7280;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .order-history-total strong {
        font-size: 1.25rem;
        color: #10b981;
        font-weight: 800;
    }

    .empty-state-history {
        text-align: center;
        padding: 3rem 1.5rem;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(6, 182, 212, 0.05) 100%);
        border-radius: 1.25rem;
        border: 2px dashed rgba(148, 163, 184, 0.3);
    }

    .empty-state-history i {
        font-size: 3.5rem;
        color: #9ca3af;
        margin-bottom: 1rem;
        opacity: 0.6;
    }

    .empty-state-history p {
        color: #6b7280;
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
    }

    .success-alert {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(6, 182, 212, 0.05) 100%);
        border: 2px solid rgba(16, 185, 129, 0.3);
        border-radius: 1rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        color: #059669;
        font-weight: 600;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }
</style>

@if(session('success'))
<div class="success-alert">
    <i class="bx bx-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="animate-slide-in-down">
    <div class="history-header">
        <div>
            <h2>📋 Riwayat Pesanan Saya</h2>
            <p>Lihat semua pesanan Anda dan lacak status pengiriman</p>
        </div>
    </div>
</div>

<div class="animate-slide-in-up" style="animation-delay: 0.1s;">
    @if($orders->isEmpty())
    <div class="empty-state-history">
        <i class="bx bx-shopping-bag"></i>
        <p>📭 Belum ada pesanan</p>
        <small style="color: #9ca3af; display: block; margin-top: 0.5rem;">Mulai berbelanja sekarang dan pesanan Anda akan muncul di sini.</small>
        <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3" style="margin-top: 1.5rem;">
            <i class="bx bx-shopping-bag"></i> Mulai Berbelanja
        </a>
    </div>
    @else
    @foreach($orders as $order)
    <div class="order-history-card animate-fade-in">
        <div class="order-history-header">
            <div class="order-history-header-left">
                <h5 class="order-id-history">#{{ $order->id }}</h5>
                <small>{{ $order->created_at->format('d M Y • H:i') }}</small>
            </div>
            <div class="order-history-header-right">
                <span class="order-history-status {{ strtolower($order->status) ?? 'pending' }}">
                    @if($order->status === 'pending')
                        ⏳ Tertunda
                    @elseif($order->status === 'completed')
                        ✓ Selesai
                    @else
                        ○ {{ ucfirst($order->status) }}
                    @endif
                </span>
                @if($order->status === 'pending' && in_array($order->payment_method, ['bank_transfer', 'ewallet']))
                <a href="{{ route('orders.payment', $order) }}" class="btn btn-sm btn-primary mt-2">
                    <i class="bx bx-credit-card"></i> Bayar Sekarang
                </a>
                @endif
            </div>
        </div>

        <div class="order-history-body">
            <div class="order-history-info">
                <div class="order-history-info-item">
                    <i class="bx bx-phone"></i>
                    <div>
                        <small>📞 Telepon</small>
                        <strong>{{ $order->phone ?? '-' }}</strong>
                    </div>
                </div>
                <div class="order-history-info-item">
                    <i class="bx bx-wallet"></i>
                    <div>
                        <small>💳 Metode Pembayaran</small>
                        <strong>
                            @if($order->payment_method === 'cod')
                                Cash on Delivery (COD)
                            @elseif($order->payment_method === 'bank_transfer')
                                Transfer Bank
                            @elseif($order->payment_method === 'ewallet')
                                E-Wallet
                            @elseif($order->payment_method)
                                {{ ucfirst($order->payment_method) }}
                            @else
                                -
                            @endif
                        </strong>
                    </div>
                </div>
                <div class="order-history-info-item" style="grid-column: 1 / -1;">
                    <i class="bx bx-location-plus"></i>
                    <div>
                        <small>📍 Alamat Pengiriman</small>
                        <strong>{{ $order->shipping_address ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="order-history-items-table">
                    <thead>
                        <tr>
                            <th>🛍️ Produk</th>
                            <th style="text-align: right;">💰 Harga</th>
                            <th style="text-align: center;">📦 Jumlah</th>
                            <th style="text-align: right;">💵 Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td><span class="order-history-product-name">{{ $item->product->name }}</span></td>
                            <td style="text-align: right;"><span class="order-history-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span></td>
                            <td style="text-align: center;"><strong>{{ $item->quantity }}</strong></td>
                            <td style="text-align: right;"><strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="order-history-footer">
                <div class="order-history-total">
                    <small>Total Pesanan:</small>
                    <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <div class="pagination-container">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
