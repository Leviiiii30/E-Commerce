@extends('layouts/contentNavbarLayout')

@section('title', 'Admin - Daftar Pesanan')

@section('content')
<style>
    .admin-header {
        background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%);
        border-radius: 1.5rem;
        padding: 2.25rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 24px 80px rgba(15, 23, 42, 0.18);
        position: relative;
        overflow: hidden;
    }

    .admin-header * {
        color: #fff !important;
    }

    .admin-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), transparent 35%);
        opacity: 0.45;
        pointer-events: none;
    }

    .admin-header h2 {
        font-weight: 900;
        font-size: 1.95rem;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .admin-header p {
        font-size: 1rem;
        opacity: 0.92;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .order-card {
        border: none;
        border-radius: 1.5rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 16px 60px rgba(15, 23, 42, 0.18);
        margin-bottom: 1.75rem;
        background: linear-gradient(180deg, #111827 0%, #0f172a 100%);
        position: relative;
        border-left: 6px solid rgba(59, 130, 246, 0.9);
        color: white;
    }

    .order-card, .order-card * {
        color: #fff !important;
    }

    .order-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 80px rgba(15, 23, 42, 0.28);
    }

    .order-card-header {
        background: rgba(15, 23, 42, 0.95);
        padding: 1.75rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        border-bottom: none;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }

    .order-card-header-left h5 {
        font-weight: 800;
        color: #f8fafc;
        margin-bottom: 0.65rem;
        font-size: 1.25rem;
    }

    .order-card-header-left small {
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
    }

    .order-card-header-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.6rem;
    }

    .order-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.8rem;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
        color: #fff !important;
        text-align: center;
        letter-spacing: 0.02em;
    }

    .order-status-badge.pending {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
    }

    .order-status-badge.completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .order-status-badge.cancelled {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .order-id {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 800;
        letter-spacing: 0.02em;
        font-size: 0.95rem;
        box-shadow: 0 10px 24px rgba(102, 126, 234, 0.18);
    }

    .order-status-badge.hidden {
        display: none;
    }

    .order-card-body {
        padding: 1.75rem;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.16);
    }

    .order-info-item {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.8rem 1rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.05);
    }

    .order-info-item i {
        font-size: 1.35rem;
        color: #60a5fa;
        min-width: 1.75rem;
    }

    .order-info-item div small {
        display: block;
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
        font-size: 0.82rem;
    }

    .order-info-item div strong {
        display: block;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.98rem;
    }

    .order-items-table {
        width: 100%;
        margin-bottom: 1.5rem;
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.18);
        background: rgba(15, 23, 42, 0.92);
    }

    .order-items-table thead {
        background: rgba(15, 23, 42, 0.9);
    }

    .order-items-table thead th {
        font-weight: 800;
        color: #e2e8f0;
        padding: 1rem 1.2rem;
        border: none;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .order-items-table tbody td {
        padding: 1rem 1.2rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        color: rgba(241, 245, 249, 0.92);
        font-weight: 600;
        font-size: 0.95rem;
    }

    .order-items-table tbody tr:nth-child(odd) {
        background: rgba(255, 255, 255, 0.03);
    }

    .order-items-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-items-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
    }

    .order-product-name {
        font-weight: 700;
        color: #f8fafc;
    }

    .order-price {
        color: #60a5fa;
        font-weight: 800;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        padding-top: 1.2rem;
    }

    .order-total {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .order-total small {
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
        font-size: 0.88rem;
    }

    .order-total strong {
        font-size: 1.35rem;
        color: #f8fafc;
        font-weight: 900;
    }

    .order-actions {
        display: flex;
        gap: 0.75rem;
    }

    .btn-view-order {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        font-weight: 700;
        padding: 0.6rem 1.25rem;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.25);
    }

    .btn-view-order:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.36);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.95) 100%);
        border-radius: 1.5rem;
        border: 1px dashed rgba(148, 163, 184, 0.25);
    }

    .empty-state i {
        font-size: 3.5rem;
        color: #93c5fd;
        margin-bottom: 1rem;
        opacity: 0.9;
    }

    .empty-state p {
        color: #e2e8f0;
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }
</style>

<div class="animate-slide-in-down">
    <div class="admin-header">
        <div>
            <div class="mb-2">
                <h2 class="mb-0">📋 Daftar Pesanan</h2>
            </div>
            <p>Kelola dan lacak semua pesanan pelanggan Anda dengan mudah</p>
        </div>
    </div>
</div>

<div class="animate-slide-in-up" style="animation-delay: 0.1s;">
    @if($orders->isEmpty())
    <div class="empty-state">
        <i class="bx bx-package"></i>
        <p>📭 Belum ada pesanan</p>
        <small style="color: #9ca3af; display: block; margin-top: 0.5rem;">Pesanan pelanggan akan muncul di sini setelah mereka melakukan pembelian.</small>
    </div>
    @else
    @foreach($orders as $order)
    <div class="order-card animate-fade-in">
        <div class="order-card-header">
            <div class="order-card-header-left">
                <h5 class="order-id">#{{ $order->id }}</h5>
                <small>{{ $order->created_at->format('d M Y • H:i') }}</small>
            </div>
            <div class="order-card-header-right">
                <span class="order-status-badge {{ strtolower($order->status) ?? 'pending' }}">
                    @if($order->status === 'pending')
                        ⏳ Tertunda
                    @elseif($order->status === 'completed')
                        ✓ Selesai
                    @else
                        ○ {{ ucfirst($order->status) }}
                    @endif
                </span>
            </div>
        </div>

        <div class="order-card-body">
            <div class="order-info">
                <div class="order-info-item">
                    <i class="bx bx-user-circle"></i>
                    <div>
                        <small>👤 Pelanggan</small>
                        <strong>{{ $order->user->name ?? 'Guest' }}</strong>
                    </div>
                </div>
                <div class="order-info-item">
                    <i class="bx bx-phone"></i>
                    <div>
                        <small>📞 Telepon</small>
                        <strong>{{ $order->phone ?? '-' }}</strong>
                    </div>
                </div>
                <div class="order-info-item" style="grid-column: 1 / -1;">
                    <i class="bx bx-location-plus"></i>
                    <div>
                        <small>📍 Alamat Pengiriman</small>
                        <strong>{{ $order->shipping_address ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="order-items-table">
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
                            <td><span class="order-product-name">{{ $item->product->name }}</span></td>
                            <td style="text-align: right;"><span class="order-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span></td>
                            <td style="text-align: center;"><strong>{{ $item->quantity }}</strong></td>
                            <td style="text-align: right;"><strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="order-footer">
                <div class="order-total">
                    <small>Total Pesanan:</small>
                    <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>
                <div class="order-actions">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-view-order">
                        <i class="bx bx-arrow-to-right"></i> Lihat Detail
                    </a>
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

</script>
@endsection
