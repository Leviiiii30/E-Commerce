@extends('layouts/contentNavbarLayout')

@section('title', 'AF TWO SPORTS - Toko Perlatan Olahraga Online')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-script')
@endsection

@section('content')
<!-- Hero Section -->
<div class="row mb-6">
    <div class="col-12">
        <div class="card bg-primary">
            <div class="d-flex align-items-start row">
                <div class="col-sm-7">
                    <div class="card-body text-white">
                        <h3 class="card-title text-white mb-3">🏋️ Selamat Datang di AF TWO SPORTS</h3>
                        <p class="mb-4 text-white-50">Toko olahraga terpercaya dengan koleksi lengkap perlatan olahraga berkualitas untuk semua kebutuhan Anda.</p>
                        <a href="javascript:;" class="btn btn-sm btn-light">Belanja Sekarang</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-6">
                        <img src="{{ asset('assets/img/illustrations/man-with-laptop.png') }}" height="175" alt="Welcome" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kategori Olahraga -->
<div class="row mb-6">
    <div class="col-12">
        <h5 class="mb-4">Kategori Populer</h5>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="card category-card h-100 cursor-pointer">
                    <div class="card-body text-center">
                        <div class="avatar flex-shrink-0 mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-warning" style="font-size: 2rem;"><i class="icon-base bx bx-dumbbell"></i></span>
                        </div>
                        <h6 class="card-title">Fitness & Gym</h6>
                        <small class="text-muted">Dumbbells, Barbell, Mats</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="card category-card h-100 cursor-pointer">
                    <div class="card-body text-center">
                        <div class="avatar flex-shrink-0 mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-success" style="font-size: 2rem;"><i class="icon-base bx bx-football"></i></span>
                        </div>
                        <h6 class="card-title">Olahraga Bola</h6>
                        <small class="text-muted">Sepak Bola, Basket, Voli</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="card category-card h-100 cursor-pointer">
                    <div class="card-body text-center">
                        <div class="avatar flex-shrink-0 mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-info" style="font-size: 2rem;"><i class="icon-base bx bx-cycling"></i></span>
                        </div>
                        <h6 class="card-title">Outdoor</h6>
                        <small class="text-muted">Sepeda, Camping, Hiking</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="card category-card h-100 cursor-pointer">
                    <div class="card-body text-center">
                        <div class="avatar flex-shrink-0 mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-danger" style="font-size: 2rem;"><i class="icon-base bx bx-swim"></i></span>
                        </div>
                        <h6 class="card-title">Olahraga Air</h6>
                        <small class="text-muted">Renang, Selancar, Diving</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk Unggulan -->
<div class="row mb-6">
    <div class="col-12">
        <h5 class="mb-4">Produk Unggulan</h5>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <div class="avatar flex-shrink-0 mx-auto mb-3" style="font-size: 3rem;">
                            <i class="icon-base bx bx-dumbbell text-warning"></i>
                        </div>
                        <h6 class="card-title text-center mb-2">Dumbbell Set Stainless</h6>
                        <p class="text-muted text-center small mb-3">Material berkualitas tinggi dengan grip yang nyaman</p>
                        <div class="text-center">
                            <div class="mb-3">
                                <h5 class="mb-0 text-primary">Rp 499.000</h5>
                                <small class="text-muted"><s>Rp 699.000</s></small>
                            </div>
                            @if(auth()->user()->role !== 'admin')
                            <button class="btn btn-sm btn-primary w-100">Tambah ke Keranjang</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <div class="avatar flex-shrink-0 mx-auto mb-3" style="font-size: 3rem;">
                            <i class="icon-base bx bx-football text-success"></i>
                        </div>
                        <h6 class="card-title text-center mb-2">Sepak Bola Professional</h6>
                        <p class="text-muted text-center small mb-3">Standar FIFA, kulit PU premium</p>
                        <div class="text-center">
                            <div class="mb-3">
                                <h5 class="mb-0 text-primary">Rp 299.000</h5>
                                <small class="text-muted"><s>Rp 399.000</s></small>
                            </div>
                            @if(auth()->user()->role !== 'admin')
                            <button class="btn btn-sm btn-primary w-100">Tambah ke Keranjang</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <div class="avatar flex-shrink-0 mx-auto mb-3" style="font-size: 3rem;">
                            <i class="icon-base bx bx-cycling text-info"></i>
                        </div>
                        <h6 class="card-title text-center mb-2">Sepeda Mountain Bike</h6>
                        <p class="text-muted text-center small mb-3">Suspensi ganda, rem disc hydraulic</p>
                        <div class="text-center">
                            <div class="mb-3">
                                <h5 class="mb-0 text-primary">Rp 2.499.000</h5>
                                <small class="text-muted"><s>Rp 3.299.000</s></small>
                            </div>
                            @if(auth()->user()->role !== 'admin')
                            <button class="btn btn-sm btn-primary w-100">Tambah ke Keranjang</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <div class="avatar flex-shrink-0 mx-auto mb-3" style="font-size: 3rem;">
                            <i class="icon-base bx bx-swim text-danger"></i>
                        </div>
                        <h6 class="card-title text-center mb-2">Kolam Renang Portable</h6>
                        <p class="text-muted text-center small mb-3">Ukuran 2.6m, tahan lama dan mudah dipasang</p>
                        <div class="text-center">
                            <div class="mb-3">
                                <h5 class="mb-0 text-primary">Rp 799.000</h5>
                                <small class="text-muted"><s>Rp 999.000</s></small>
                            </div>
                            @if(auth()->user()->role !== 'admin')
                            <button class="btn btn-sm btn-primary w-100">Tambah ke Keranjang</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Penawaran Spesial -->
<div class="row mb-6">
    <div class="col-12">
        <div class="card bg-light border">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="card-title mb-2">🎉 Promo Spesial Member</h5>
                        <p class="card-text mb-0">Dapatkan diskon hingga 50% untuk semua produk pilihan. Daftar sebagai member premium dan nikmati keuntungan eksklusif!</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="javascript:;" class="btn btn-primary">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
