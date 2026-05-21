@extends('layouts/contentNavbarLayout')

@section('title', 'Admin - Detail Pesanan')

@section('content')
<style>
    .order-detail-page {
        background: radial-gradient(circle at top left, rgba(99, 102, 241, 0.16), transparent 16%),
                    radial-gradient(circle at bottom right, rgba(16, 185, 129, 0.12), transparent 20%),
                    linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .order-detail-header {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #111827 100%);
        border-radius: 1.75rem;
        padding: 2.5rem 2rem;
        color: white;
        margin-bottom: 1.75rem;
        box-shadow: 0 30px 90px rgba(15, 23, 42, 0.22);
        overflow: hidden;
    }

    .order-detail-header::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.2);
        top: -70px;
        right: -70px;
    }

    .order-detail-header::after {
        content: '';
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.18);
        bottom: -50px;
        left: -40px;
    }

    .order-detail-header * {
        color: #fff !important;
    }

    .order-detail-header h2 {
        font-weight: 900;
        font-size: 2rem;
        margin-bottom: 0.65rem;
        position: relative;
        z-index: 1;
    }

    .order-detail-header p {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
        position: relative;
        z-index: 1;
        color: #fff !important;
    }

    .order-header-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.75rem;
        position: relative;
        z-index: 1;
    }

    .order-header-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.8rem 1.1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #e2e8f0;
        font-weight: 700;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .order-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.75rem;
    }

    @media (max-width: 992px) {
        .order-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .order-summary-grid {
            grid-template-columns: 1fr;
        }
    }

    .summary-card {
        background: white;
        border-radius: 1.5rem;
        padding: 1.5rem;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.16);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 26px 60px rgba(15, 23, 42, 0.12);
    }

    .summary-card-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
        color: #475569;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .summary-card-value {
        font-size: 1.85rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }

    .summary-card-note {
        color: #64748b;
        font-size: 0.92rem;
        margin-top: 0.75rem;
    }

    .order-detail-card {
        border: none;
        border-radius: 1.75rem;
        overflow: hidden;
        box-shadow: 0 30px 90px rgba(15, 23, 42, 0.12);
        background: white;
    }

    .order-detail-section {
        padding: 2rem 2.5rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }

    .order-detail-section:last-child {
        border-bottom: none;
    }

    .order-detail-section-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        position: relative;
    }

    .order-detail-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, rgba(59, 130, 246, 0.25), rgba(16, 185, 129, 0.25));
        border-radius: 999px;
    }

    .order-detail-section-title i {
        font-size: 1.4rem;
        color: #4338ca;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .order-info-item {
        display: flex;
        flex-direction: column;
    }

    .order-info-label {
        color: #64748b;
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 0.55rem;
    }

    .order-info-value {
        color: #0f172a;
        font-weight: 800;
        font-size: 1.05rem;
        word-break: break-word;
    }

    .order-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.2rem;
        border-radius: 999px;
        font-weight: 800;
        font-size: 0.9rem;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        width: fit-content;
        color: white !important;
    }

    .order-status-badge.pending {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
    }

    .order-status-badge.processing {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    }

    .order-status-badge.shipped {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    }

    .order-status-badge.completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .order-status-badge.cancelled {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .order-detail-items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-detail-items-table thead {
        background: #f8fafc;
    }

    .order-detail-items-table thead th {
        font-weight: 800;
        color: #334155;
        padding: 1rem 1.1rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.18);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .order-detail-items-table tbody td {
        padding: 1.1rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        color: #475569;
        font-weight: 600;
    }

    .order-detail-items-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-detail-items-table tbody tr:hover {
        background: rgba(59, 130, 246, 0.07);
        transform: translateX(4px);
    }

    .order-detail-product-name {
        font-weight: 700;
        color: #0f172a;
    }

    .order-detail-price {
        color: #2563eb;
        font-weight: 800;
    }

    .order-detail-total-section {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        box-shadow: 0 22px 60px rgba(59, 130, 246, 0.08);
    }

    .order-detail-total-label {
        color: #475569;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .order-detail-total-amount {
        font-size: 2rem;
        font-weight: 900;
        color: #0f172a;
    }

    .order-update-form {
        background: #f8fafc;
        border-radius: 1.25rem;
        padding: 1.75rem;
        border: 1px solid rgba(148, 163, 184, 0.16);
    }

    .order-update-form .form-label {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.75rem;
    }

    .order-update-form .form-select {
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 0.9rem;
        padding: 0.85rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        background: white;
    }

    .order-update-form .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .order-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.75rem;
        flex-wrap: wrap;
    }

    .btn-save-order {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        color: white;
        font-weight: 700;
        padding: 0.85rem 1.75rem;
        border-radius: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.22);
    }

    .btn-save-order:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 38px rgba(37, 99, 235, 0.28);
    }

    .btn-back-order {
        background: white;
        border: 1px solid rgba(148, 163, 184, 0.24);
        color: #0f172a;
        font-weight: 700;
        padding: 0.85rem 1.75rem;
        border-radius: 0.95rem;
        transition: all 0.3s ease;
    }

    .btn-back-order:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: rgba(37, 99, 235, 0.05);
    }
</style>

<div class="order-detail-page">
    <div class="animate-slide-in-down">
    <div class="order-detail-header">
        <div>
            <h2>📋 Detail Pesanan #{{ $order->id }}</h2>
            <p>Kelola dan perbarui status pesanan pelanggan</p>
        </div>
    </div>
</div>

<div class="order-summary-grid">
    <div class="summary-card">
        <div class="summary-card-title">
            <span>Nomor Pesanan</span>
            <i class="bx bx-hash"></i>
        </div>
        <div class="summary-card-value">#{{ $order->id }}</div>
        <div class="summary-card-note">Dibuat pada {{ $order->created_at->format('d M Y H:i') }}</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-title">
            <span>Status Pesanan</span>
            <i class="bx bx-check-circle"></i>
        </div>
        <div class="summary-card-value">
            <span class="order-status-badge {{ strtolower($order->status) ?? 'pending' }}">
                @if($order->status === 'pending')
                    ⏳ Tertunda
                @elseif($order->status === 'processing')
                    ⚙️ Diproses
                @elseif($order->status === 'shipped')
                    🚚 Dikirim
                @elseif($order->status === 'completed')
                    ✓ Selesai
                @elseif($order->status === 'cancelled')
                    ✕ Dibatalkan
                @else
                    ○ {{ ucfirst($order->status) }}
                @endif
            </span>
        </div>
        <div class="summary-card-note">Status saat ini pada order ini</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-title">
            <span>Total Bayar</span>
            <i class="bx bx-wallet"></i>
        </div>
        <div class="summary-card-value">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
        <div class="summary-card-note">Total pembayaran pelanggan</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-title">
            <span>Item & Qty</span>
            <i class="bx bx-package"></i>
        </div>
        <div class="summary-card-value">{{ $order->items->count() }} produk</div>
        <div class="summary-card-note">Total {{ $order->items->sum('quantity') }} unit</div>
    </div>
</div>

<div class="animate-slide-in-up" style="animation-delay: 0.1s;">
    <div class="order-detail-card">
        <!-- Customer Information -->
        <div class="order-detail-section">
            <div class="order-detail-section-title">
                <i class="bx bx-user-circle"></i>
                Informasi Pelanggan
            </div>
            <div class="order-info-grid">
                <div class="order-info-item">
                    <span class="order-info-label">👤 Nama Pelanggan</span>
                    <span class="order-info-value">{{ optional($order->user)->name ?? 'Guest' }}</span>
                </div>
                <div class="order-info-item">
                    <span class="order-info-label">📧 Email</span>
                    <span class="order-info-value">{{ optional($order->user)->email ?? '-' }}</span>
                </div>
                <div class="order-info-item">
                    <span class="order-info-label">📞 Telepon</span>
                    <span class="order-info-value">{{ $order->phone ?? '-' }}</span>
                </div>
                <div class="order-info-item">
                    <span class="order-info-label">📅 Tanggal Pesanan</span>
                    <span class="order-info-value">{{ $order->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="order-info-item" style="grid-column: 1 / -1;">
                    <span class="order-info-label">📍 Alamat Pengiriman</span>
                    <span class="order-info-value">{{ $order->shipping_address }}</span>
                </div>
            </div>
        </div>

        <!-- Order Status -->
        <div class="order-detail-section">
            <div class="order-detail-section-title">
                <i class="bx bx-checkmark-circle"></i>
                Status Pesanan
            </div>
            <span class="order-status-badge {{ strtolower($order->status) ?? 'pending' }}">
                @if($order->status === 'pending')
                    ⏳ Tertunda
                @elseif($order->status === 'processing')
                    ⚙️ Diproses
                @elseif($order->status === 'shipped')
                    🚚 Dikirim
                @elseif($order->status === 'completed')
                    ✓ Selesai
                @elseif($order->status === 'cancelled')
                    ✕ Dibatalkan
                @else
                    ○ {{ ucfirst($order->status) }}
                @endif
            </span>
        </div>

        <!-- Order Items -->
        <div class="order-detail-section">
            <div class="order-detail-section-title">
                <i class="bx bx-package"></i>
                Item Pesanan
            </div>
            <div class="table-responsive">
                <table class="order-detail-items-table">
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
                            <td><span class="order-detail-product-name">{{ $item->product->name }}</span></td>
                            <td style="text-align: right;"><span class="order-detail-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span></td>
                            <td style="text-align: center;"><strong>{{ $item->quantity }}</strong></td>
                            <td style="text-align: right;"><strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Order Total -->
        <div class="order-detail-section">
            <div class="order-detail-total-section">
                <span class="order-detail-total-label">💰 Total Pesanan</span>
                <span class="order-detail-total-amount">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Update Status Form -->
        <div class="order-detail-section">
            <div class="order-detail-section-title">
                <i class="bx bx-edit"></i>
                Perbarui Status
            </div>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="order-update-form">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="status" class="form-label">Ubah Status Pesanan</label>
                    <select name="status" id="status" class="form-select">
                        @php
                        $statuses = [
                            'pending' => '⏳ Tertunda',
                            'processing' => '⚙️ Diproses',
                            'shipped' => '🚚 Dikirim',
                            'completed' => '✓ Selesai',
                            'cancelled' => '✕ Dibatalkan'
                        ];
                        @endphp
                        @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="order-actions">
                    <button type="submit" class="btn btn-save-order">
                        <i class="bx bx-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-back-order">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
