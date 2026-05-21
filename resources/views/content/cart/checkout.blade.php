@extends('layouts/contentNavbarLayout')

@section('title', 'Checkout')

@section('content')
<style>
    .checkout-wrapper {
        background: linear-gradient(135deg, #f3f4f6 0%, #e0e7ef 100%);
        min-height: 100vh;
        padding: 1.25rem 0 2rem;
    }

    .checkout-header {
        margin-bottom: 1.5rem;
    }

    .checkout-steps {
        margin-bottom: 1.5rem;
    }

    /* Modern Form Field Styling */
    .form-control,
    .form-select,
    textarea.form-control {
        border-radius: 0.875rem !important;
        border: 2px solid rgba(148, 163, 184, 0.16) !important;
        background: rgba(255,255,255,0.98) !important;
        font-weight: 500;
        padding: 0.8rem 1.25rem !important;
        box-shadow: none !important;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .form-control:focus,
    .form-select:focus,
    textarea.form-control:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10) !important;
        background: #fff !important;
    }

    .form-label {
        font-weight: 700;
        color: #374151;
        font-size: 0.9rem;
        letter-spacing: 0.3px;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
    }

    .payment-method-group {
        display: grid;
        gap: 1rem;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .payment-option {
        border: 2px solid rgba(148, 163, 184, 0.16);
        border-radius: 1rem;
        padding: 1rem 1.25rem;
        background: rgba(255,255,255,0.98);
        transition: all 0.25s ease;
        cursor: pointer;
        position: relative;
    }

    .payment-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .payment-option:hover,
    .payment-option input:checked + label {
        border-color: #2563eb;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.12);
        background: #ffffff;
    }

    .payment-option label {
        display: block;
        cursor: pointer;
        margin: 0;
    }

    .payment-option .option-title {
        font-weight: 800;
        margin-bottom: 0.35rem;
    }

    .payment-option .option-description {
        color: #6b7280;
        font-size: 0.92rem;
    }

    /* Summary Card Gradient & Shadow */
    .order-summary-card {
        background: linear-gradient(135deg, #f3f4f6 0%, #e0e7ef 100%);
        border-radius: 1.5rem;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.08);
        overflow: hidden;
    }

    .order-summary-card .card-header {
        background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%);
        color: #fff;
        border-radius: 1.5rem 1.5rem 0 0;
        box-shadow: 0 6px 24px rgba(37,99,235,0.10);
    }

    .order-summary-card .card-title {
        font-weight: 900;
        letter-spacing: 0.01em;
    }

    .order-summary-card .text-gradient {
        background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-fill-color: transparent;
    }

    /* Animation for form and summary */
    .animate-slide-in-up {
        animation: slideInUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes slideInUp {
        0% { opacity: 0; transform: translateY(40px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .checkout-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1.25rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.15);
    }

    .checkout-header h2 {
        font-weight: 900;
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }

    .checkout-header p {
        font-size: 0.95rem;
        opacity: 0.9;
        margin: 0;
    }

    .checkout-steps {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        background: rgba(255, 255, 255, 0.95);
        padding: 1.5rem;
        border-radius: 1.25rem;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .step-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        position: relative;
    }

    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -0.5rem;
        height: 2px;
        width: 1rem;
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.3), transparent);
    }

    .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .step-item.active .step-number {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .step-text h6 {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.15rem;
        font-size: 0.95rem;
    }

    .step-text small {
        color: #6b7280;
        font-weight: 500;
        font-size: 0.8rem;
    }
</style>

<div class="checkout-wrapper">
    <div class="container">
        <div class="animate-slide-in-down">
            <div class="checkout-header">
                <h2>💳 Checkout Pesanan</h2>
                <p>Lengkapi data pengiriman Anda untuk menyelesaikan transaksi</p>
            </div>
        </div>

        <div class="checkout-steps animate-slide-in-up" style="animation-delay: 0.1s;">
            <div class="step-item active">
                <div class="step-number">1</div>
                <div class="step-text">
                    <h6>Informasi Pengiriman</h6>
                    <small>Lengkapi alamat & telepon</small>
                </div>
            </div>
            <div class="step-item">
                <div class="step-number">2</div>
                <div class="step-text">
                    <h6>Konfirmasi Pesanan</h6>
                    <small>Periksa kembali detail</small>
                </div>
            </div>
            <div class="step-item">
                <div class="step-number">3</div>
                <div class="step-text">
                    <h6>Pembayaran</h6>
                    <small>Selesaikan transaksi</small>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-lg-8 animate-slide-in-up" style="animation-delay: 0.2s">
        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-header border-0 bg-light p-4">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="bx bx-map-pin"></i> Informasi Pengiriman
                </h5>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bx bx-x-circle"></i> <strong>Mohon perbaiki kesalahan berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('cart.place-order') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">📍 Alamat Pengiriman</label>
                        <textarea name="shipping_address" class="form-control form-control-lg" rows="3" placeholder="Masukkan alamat lengkap Anda" required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<div class="text-danger fw-bold mt-2"><i class="bx bx-info-circle"></i> {{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">📱 Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control form-control-lg" placeholder="Contoh: 08123456789" required>
                        @error('phone')<div class="text-danger fw-bold mt-2"><i class="bx bx-info-circle"></i> {{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">💳 Metode Pembayaran</label>
                        <div class="payment-method-group">
                            <div class="payment-option">
                                <input type="radio" id="paymentCOD" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                                <label for="paymentCOD">
                                    <div class="option-title">Cash on Delivery (COD)</div>
                                    <div class="option-description">Bayar saat pesanan tiba di alamat Anda.</div>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="paymentBank" name="payment_method" value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>
                                <label for="paymentBank">
                                    <div class="option-title">Transfer Bank</div>
                                    <div class="option-description">Transfer ke rekening kami untuk konfirmasi cepat.</div>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="paymentEwallet" name="payment_method" value="ewallet" {{ old('payment_method') === 'ewallet' ? 'checked' : '' }}>
                                <label for="paymentEwallet">
                                    <div class="option-title">E-Wallet</div>
                                    <div class="option-description">Gunakan OVO, GoPay, Dana, atau ShopeePay.</div>
                                </label>
                            </div>
                        </div>
                        @error('payment_method')<div class="text-danger fw-bold mt-2"><i class="bx bx-info-circle"></i> {{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: rgba(59, 130, 246, 0.08); border-left: 4px solid #3b82f6;">
                                <h6 class="fw-bold mb-1">✓ Pengiriman Gratis</h6>
                                <small class="text-muted">Ke seluruh Indonesia</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: rgba(16, 185, 129, 0.08); border-left: 4px solid #10b981;">
                                <h6 class="fw-bold mb-1">✓ Garansi Aman</h6>
                                <small class="text-muted">Pembayaran aman 100%</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg fw-bold w-100 mb-3">
                        <i class="bx bx-credit-card"></i> Lanjutkan ke Pembayaran
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-lg fw-bold w-100">
                        <i class="bx bx-arrow-back"></i> Kembali ke Keranjang
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 animate-slide-in-up" style="animation-delay: 0.3s">
        <div class="order-summary-card card shadow-sm rounded-4 border-0 sticky-top" style="top: 80px;">
            <div class="card-header border-0 p-4">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="bx bx-list-check"></i> Ringkasan Pesanan
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-4 pb-4 border-bottom" style="max-height: 300px; overflow-y: auto;">
                    @foreach($items as $item)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                            <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                        </div>
                        <span class="fw-bold text-primary">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Pajak (10%):</span>
                        <span class="fw-bold">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Pengiriman:</span>
                        <span class="badge bg-success text-white fw-bold">GRATIS</span>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-muted mb-0 fw-bold">Total Pembayaran:</h6>
                        <h4 class="mb-0 text-gradient fw-bold">Rp {{ number_format($total + ($total * 0.1), 0, ',', '.') }}</h4>
                    </div>
                </div>

                <div class="p-3 rounded-3" style="background: rgba(59, 130, 246, 0.08); border-left: 4px solid #3b82f6;">
                    <small class="text-muted">
                        <i class="bx bx-shield-alt-2"></i> 
                        <strong>Pembayaran Aman</strong><br>
                        Semua transaksi dilindungi dengan enkripsi SSL 256-bit.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
