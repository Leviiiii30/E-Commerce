@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Admin')

@section('content')
<style>
    .product-card-dashboard {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        height: 100%;
    }
    .product-card-dashboard:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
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
        background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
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
        background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .product-stock-dashboard {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
    }
    .dashboard-card-button {
        display: block;
        text-decoration: none;
        color: inherit;
        background: #ffffff;
        border: none;
        border-radius: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
        height: 100%;
    }
    .dashboard-card-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.14);
        text-decoration: none;
    }
    .dashboard-card-button .card-body {
        padding: 1.5rem !important;
    }
    .dashboard-card-button .dashboard-stat {
        font-size: 2rem;
        font-weight: 800;
    }
    .dashboard-card-button .dashboard-subtext {
        font-size: 0.92rem;
        color: #6b7280;
    }
    .dashboard-card-button .dashboard-icon {
        width: 54px;
        height: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        box-shadow: 0 10px 26px rgba(59, 130, 246, 0.08);
    }
    .dashboard-card-button .dashboard-label {
        letter-spacing: 0.04em;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 0.85rem;
        display: inline-block;
    }
</style>
<div class="row mb-4">
    <div class="col-12">
        <div class="card rounded-4 border-0 shadow-sm overflow-hidden animate-slide-in-down" style="animation-delay: 0.1s">
            <div class="row g-0 align-items-center">
                <div class="col-lg-7 theme-hero-bg" style="background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%);">
                    <div class="card-body text-white py-5 px-4 h-100 d-flex flex-column justify-content-between" style="background: rgba(15, 23, 42, 0.15);">
                        <div>
                            <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">🏆 Admin Dashboard</span>
                            <h1 class="display-6 fw-bold mb-3" style="color: #ffffff;">Selamat datang, Admin!</h1>
                            <p class="lead" style="color: rgba(255, 255, 255, 0.95); font-weight: 500;">Kelola produk, pesanan, pelanggan, dan pendapatan dengan cepat dari satu tampilan yang elegan dan modern.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-sm fw-bold">+ Tambah Produk</a>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light btn-sm fw-bold">📋 Pesanan</a>
                            <a href="{{ route('pages-account-settings-notifications') }}" class="btn btn-outline-light btn-sm fw-bold">🔔 Notifikasi</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 theme-panel p-0">
                    <div class="card-body py-5 px-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h5 class="mb-1 fw-bold">Kinerja Hari Ini</h5>
                                <p class="text-muted mb-0">Ringkasan aktivitas terbaru.</p>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-white py-2 px-3 rounded-pill fw-bold">✓ Stabil</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="bg-white rounded-3 p-3 h-100 border border-2" style="border-color: rgba(59, 130, 246, 0.2); transition: all 0.3s ease;" onmouseover="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 8px 24px rgba(59, 130, 246, 0.15)'" onmouseout="this.style.borderColor='rgba(59, 130, 246, 0.2)'; this.style.boxShadow='none'">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-circle p-2 fs-5"><i class="bx bx-shopping-bag text-white"></i></span>
                                        <span class="text-muted fw-bold">Pesanan</span>
                                    </div>
                                    <h4 class="mb-0 fw-bold text-gradient">{{ number_format($totalOrders) }}</h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white rounded-3 p-3 h-100 border border-2" style="border-color: rgba(16, 185, 129, 0.2); transition: all 0.3s ease;" onmouseover="this.style.borderColor='#10b981'; this.style.boxShadow='0 8px 24px rgba(16, 185, 129, 0.15)'" onmouseout="this.style.borderColor='rgba(16, 185, 129, 0.2)'; this.style.boxShadow='none'">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-circle p-2 fs-5"><i class="bx bx-user-circle text-white"></i></span>
                                        <span class="text-muted fw-bold">Pelanggan</span>
                                    </div>
                                    <h4 class="mb-0 fw-bold" style="color: #10b981;">{{ number_format($totalUsers) }}</h4>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="bg-white rounded-3 p-3 border border-2" style="border-color: rgba(6, 182, 212, 0.2); transition: all 0.3s ease;" onmouseover="this.style.borderColor='#06b6d4'; this.style.boxShadow='0 8px 24px rgba(6, 182, 212, 0.15)'" onmouseout="this.style.borderColor='rgba(6, 182, 212, 0.2)'; this.style.boxShadow='none'">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-circle p-2 fs-5"><i class="bx bx-trending-up text-white"></i></span>
                                        <span class="text-muted fw-bold">Pendapatan</span>
                                    </div>
                                    <h4 class="mb-0 fw-bold" style="color: #06b6d4;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6 animate-slide-in-up" style="animation-delay: 0.2s">
        <a href="{{ route('admin.products.index') }}" class="dashboard-card-button">
            <div class="card-body d-flex flex-column justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dashboard-label">📦 Produk</div>
                    <div class="dashboard-icon" style="background: rgba(59, 130, 246, 0.12); color: #2563eb;"><i class="bx bx-box fs-3"></i></div>
                </div>
                <div>
                    <h3 class="dashboard-stat mb-1 text-gradient">{{ number_format($totalProducts) }}</h3>
                    <p class="dashboard-subtext mb-0">Katalog saat ini</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6 animate-slide-in-up" style="animation-delay: 0.3s">
        <a href="{{ route('admin.orders.index') }}" class="dashboard-card-button">
            <div class="card-body d-flex flex-column justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dashboard-label">📋 Pesanan</div>
                    <div class="dashboard-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;"><i class="bx bx-receipt fs-3"></i></div>
                </div>
                <div>
                    <h3 class="dashboard-stat mb-1" style="color: #10b981;">{{ number_format($totalOrders) }}</h3>
                    <p class="dashboard-subtext mb-0">Total pesanan</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6 animate-slide-in-up" style="animation-delay: 0.4s">
        <div class="dashboard-card-button" style="cursor: default;">
            <div class="card-body d-flex flex-column justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dashboard-label">👥 Pelanggan</div>
                    <div class="dashboard-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;"><i class="bx bx-user-circle fs-3"></i></div>
                </div>
                <div>
                    <h3 class="dashboard-stat mb-1" style="color: #f59e0b;">{{ number_format($totalUsers) }}</h3>
                    <p class="dashboard-subtext mb-0">Akun terdaftar</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 animate-slide-in-up" style="animation-delay: 0.5s">
        <div class="dashboard-card-button" style="cursor: default;">
            <div class="card-body d-flex flex-column justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dashboard-label">💰 Pendapatan</div>
                    <div class="dashboard-icon" style="background: rgba(14, 165, 233, 0.12); color: #06b6d4;"><i class="bx bx-trending-up fs-3"></i></div>
                </div>
                <div>
                    <h3 class="dashboard-stat mb-1" style="color: #06b6d4;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p class="dashboard-subtext mb-0">Total pendapatan</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4 animate-slide-in-up" style="animation-delay: 0.6s">
        <div class="card h-100 shadow-sm rounded-4 hover-lift">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title mb-0 fw-bold">📊 Ringkasan Cepat</h5>
                    <i class="bx bx-dots-vertical-rounded text-muted"></i>
                </div>
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 p-3 rounded-3" style="background: rgba(245, 158, 11, 0.08); border-left: 4px solid #f59e0b;">
                        <div>
                            <h6 class="mb-1 fw-bold">Pesanan Tertunda</h6>
                            <small class="text-muted">Pesanan yang belum diproses.</small>
                        </div>
                        <span class="badge bg-warning text-dark fw-bold">{{ $pendingOrders }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4 p-3 rounded-3" style="background: rgba(59, 130, 246, 0.08); border-left: 4px solid #3b82f6;">
                        <div>
                            <h6 class="mb-1 fw-bold">Produk Baru</h6>
                            <small class="text-muted">Perbarui katalog toko.</small>
                        </div>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary fw-bold">+ Tambah</a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background: rgba(16, 185, 129, 0.08); border-left: 4px solid #10b981;">
                        <div>
                            <h6 class="mb-1 fw-bold">Kelola Pesanan</h6>
                            <small class="text-muted">Atur status & pengiriman.</small>
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-success fw-bold">→ Buka</a>
                    </div>
                </div>
                <div>
                    <h6 class="mb-4 fw-bold">📈 Tingkat Kinerja</h6>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold">Konversi</span>
                            <span class="badge bg-primary bg-opacity-85 text-white fw-bold">68%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 68%;" aria-valuenow="68" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold">Pelanggan Baru</span>
                            <span class="badge bg-success bg-opacity-85 text-white fw-bold">42%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 42%;" aria-valuenow="42" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-bold">Pencapaian</span>
                            <span class="badge bg-info bg-opacity-85 text-white fw-bold">82%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 82%;" aria-valuenow="82" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 animate-slide-in-up" style="animation-delay: 0.7s">
        <div class="card h-100 shadow-sm rounded-4 hover-lift">
            <div class="card-header border-0 d-flex justify-content-between align-items-center py-4">
                <div>
                    <h5 class="card-title mb-1 fw-bold">📋 Pesanan Terbaru</h5>
                    <small class="text-muted">Lima pesanan terbaru dari pelanggan.</small>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary fw-bold">Lihat Semua →</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-bold">ID</th>
                                <th class="fw-bold">👤 Pelanggan</th>
                                <th class="fw-bold">💰 Total</th>
                                <th class="fw-bold">Status</th>
                                <th class="fw-bold">📅 Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr class="animate-fade-in">
                                <td class="fw-bold text-primary">#{{ $order->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm bg-primary bg-opacity-10 text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">{{ strtoupper(substr($order->user->name ?? 'G', 0, 1)) }}</span>
                                        <span class="fw-bold">{{ $order->user->name ?? 'Guest' }}</span>
                                    </div>
                                </td>
                                <td class="fw-bold" style="color: #10b981;">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill fw-bold 
                                    @if($order->status === 'pending') 
                                        bg-warning text-dark
                                    @elseif($order->status === 'completed') 
                                        bg-success text-white
                                    @else 
                                        bg-secondary text-white
                                    @endif
                                    " style="padding: 0.6rem 0.9rem;">
                                        @if($order->status === 'pending') ⏳ @elseif($order->status === 'completed') ✓ @else ○ @endif {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-muted fw-bold">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <p>📭 Belum ada pesanan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-4 animate-slide-in-up" style="animation-delay: 0.8s">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="fw-bold mb-1">🆕 Produk Terbaru</h5>
                <small class="text-muted">Lima produk terbaru di katalog toko.</small>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary fw-bold">Kelola Produk →</a>
        </div>
        
        @if($latestProducts && $latestProducts->count())
        <div class="row g-2">
            @foreach($latestProducts as $product)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <div class="card product-card-dashboard">
                    <div class="product-image-dashboard">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted" style="font-size: 1.5rem;">
                            📦
                        </div>
                        @endif
                        <div class="product-overlay-dashboard"></div>
                        <span class="product-badge-dashboard">{{ $product->published ? '✓' : '○' }}</span>
                    </div>
                    <div class="product-body-dashboard">
                        <h6 class="product-name-dashboard" title="{{ $product->name }}">{{ $product->name }}</h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="product-price-dashboard">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="product-stock-dashboard">{{ $product->stock }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="alert alert-info rounded-4 border-0">
            <i class="bx bx-info-circle me-2"></i> Belum ada produk. Tambahkan produk pertama Anda.
        </div>
        @endif
    </div>
</div>
@endsection
