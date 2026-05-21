@extends('layouts/contentNavbarLayout')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<style>
    .payment-header {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border-radius: 1.25rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.15);
    }

    .payment-header h2 {
        font-weight: 900;
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }

    .payment-header p {
        font-size: 0.95rem;
        opacity: 0.95;
        margin: 0;
    }

    .payment-card,
    .payment-summary-card {
        border-radius: 1.5rem;
        box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.1);
        background: white;
    }

    .payment-card .card-header,
    .payment-summary-card .card-header {
        background: rgba(37, 99, 235, 0.08);
        border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    }

    .payment-instructions {
        margin-bottom: 1.5rem;
    }

    .payment-step {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .payment-step .step-badge {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: white;
        font-weight: 800;
        flex-shrink: 0;
    }

    .payment-step .step-details h6 {
        margin: 0 0 0.25rem;
        font-weight: 800;
    }

    .payment-step .step-details p {
        margin: 0;
        color: #6b7280;
    }

    .payment-summary-card .card-body {
        padding: 1.75rem;
    }

    .payment-summary-item {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .payment-summary-item:last-child {
        margin-bottom: 0;
    }

    .text-gradient {
        background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-fill-color: transparent;
    }
</style>

<div class="animate-slide-in-down">
    <div class="payment-header">
        <h2>✅ Pesanan Dibuat</h2>
        <p>Silakan lanjutkan ke instruksi pembayaran berdasarkan metode yang Anda pilih.</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bx bx-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('info'))
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="bx bx-info-circle"></i> {{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bx bx-x-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card payment-card">
            <div class="card-header p-4">
                <h5 class="mb-0 fw-bold"><i class="bx bx-credit-card"></i> Instruksi Pembayaran</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-success d-flex align-items-start gap-3" role="alert">
                    <i class="bx bx-check-circle fs-2"></i>
                    <div>
                        <strong>Pesanan #{{ $order->id }} berhasil dibuat.</strong>
                        <div class="mt-2">Metode pembayaran Anda: <strong>
                            @if($order->payment_method === 'cod')
                                Cash on Delivery (COD)
                            @elseif($order->payment_method === 'bank_transfer')
                                Transfer Bank
                            @elseif($order->payment_method === 'ewallet')
                                E-Wallet
                            @else
                                {{ ucfirst($order->payment_method) }}
                            @endif
                        </strong></div>
                    </div>
                </div>

                @if($order->payment_method === 'cod')
                <div class="payment-instructions">
                    <div class="payment-step">
                        <div class="step-badge">1</div>
                        <div class="step-details">
                            <h6>Bayar di Tempat</h6>
                            <p>Bayar pesanan saat kurir mengantarkan barang ke alamat Anda.</p>
                        </div>
                    </div>
                    <div class="payment-step">
                        <div class="step-badge">2</div>
                        <div class="step-details">
                            <h6>Siapkan Uang Tunai</h6>
                            <p>Pastikan Anda menyiapkan nominal yang cukup untuk total pesanan.</p>
                        </div>
                    </div>
                    <div class="payment-step">
                        <div class="step-badge">3</div>
                        <div class="step-details">
                            <h6>Tunggu Konfirmasi</h6>
                            <p>Tim kami akan menghubungi Anda jika ada pertanyaan tentang pengiriman.</p>
                        </div>
                    </div>
                </div>
                @elseif($order->payment_method === 'bank_transfer')
                <div class="payment-instructions">
                    <div class="payment-step">
                        <div class="step-badge">1</div>
                        <div class="step-details">
                            <h6>Transfer ke Rekening</h6>
                            <p>Gunakan nomor rekening berikut untuk menyelesaikan pembayaran.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-4" style="background: rgba(37, 99, 235, 0.08); border-left: 4px solid #2563eb;">
                        <p class="mb-1 fw-bold">Bank BCA</p>
                        <p class="mb-1">No. Rekening: <strong>1234567890</strong></p>
                        <p class="mb-0">A.N. PT E-Commerce Indonesia</p>
                    </div>
                    <div class="payment-step mt-3">
                        <div class="step-badge">2</div>
                        <div class="step-details">
                            <h6>Konfirmasi Transfer</h6>
                            <p>Unggah bukti transfer melalui menu profil atau email kami.</p>
                        </div>
                    </div>
                </div>
                @else
                <div class="payment-instructions">
                    <div class="payment-step">
                        <div class="step-badge">1</div>
                        <div class="step-details">
                            <h6>Pilih Aplikasi E-Wallet</h6>
                            <p>Gunakan OVO, GoPay, Dana, atau ShopeePay untuk membayar.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-4" style="background: rgba(37, 99, 235, 0.08); border-left: 4px solid #2563eb;">
                        <p class="mb-1 fw-bold">Nomor E-Wallet</p>
                        <p class="mb-0">082180987229</p>
                    </div>
                    <div class="payment-step mt-3">
                        <div class="step-badge">2</div>
                        <div class="step-details">
                            <h6>Selesaikan Pembayaran</h6>
                            <p>Transfer jumlah total pesanan sesuai nilai di bawah ini.</p>
                        </div>
                    </div>
                </div>
                @endif

                @if(in_array($order->payment_method, ['bank_transfer', 'ewallet']) && $order->status === 'pending')
                <form action="{{ route('orders.confirm-payment', $order) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg fw-bold w-100">
                        <i class="bx bx-check-circle"></i> Konfirmasi Pembayaran Selesai
                    </button>
                </form>
                @endif

                @if($order->status === 'completed')
                <div class="alert alert-success mt-4" role="alert">
                    <i class="bx bx-check-circle"></i> Pembayaran telah dikonfirmasi dan pesanan Anda selesai.
                </div>
                @endif

                <div class="d-grid gap-3 mt-4">
                    <a href="{{ route('orders.index') }}" class="btn btn-primary btn-lg fw-bold">
                        <i class="bx bx-list-ul"></i> Lihat Riwayat Pesanan
                    </a>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-lg fw-bold">
                        <i class="bx bx-store"></i> Kembali ke Toko
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card payment-summary-card">
            <div class="card-header p-4">
                <h5 class="mb-0 fw-bold"><i class="bx bx-receipt"></i> Ringkasan Pesanan</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Detail Pesanan</h6>
                    @foreach($order->items as $item)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div>
                            <p class="mb-1 fw-bold">{{ $item->product->name }}</p>
                            <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                        </div>
                        <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                    </div>
                    @endforeach
                </div>

                @php
                    $subtotal = $order->items->sum(function ($item) {
                        return $item->price * $item->quantity;
                    });
                    $taxAmount = round($subtotal * 0.1);
                @endphp
                <div class="payment-summary-item">
                    <span class="text-muted">Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="payment-summary-item">
                    <span class="text-muted">Pajak (10%)</span>
                    <span>Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                </div>
                <div class="payment-summary-item">
                    <span class="text-muted">Pengiriman</span>
                    <span class="fw-bold text-success">GRATIS</span>
                </div>

                <div class="border-top pt-3 mt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total Pembayaran</strong>
                        <strong class="text-gradient">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
