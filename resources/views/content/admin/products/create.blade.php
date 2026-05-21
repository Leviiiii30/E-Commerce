@extends('layouts/contentNavbarLayout')

@section('title', 'Admin - Tambah Produk')

@section('content')
<style>
    .content-wrapper .layout-menu-toggle,
    .content-wrapper .page-link .bx-chevron-left,
    .content-wrapper .page-link .bx-chevron-right,
    .content-wrapper .page-link .bx-chevrons-left,
    .content-wrapper .page-link .bx-chevrons-right,
    .content-wrapper .page-link .bx-arrow-back,
    .content-wrapper .page-link .bx-arrow-to-right,
    .content-wrapper i.bx.bx-chevron-left,
    .content-wrapper i.bx.bx-chevron-right,
    .content-wrapper i.bx.bx-chevrons-left,
    .content-wrapper i.bx.bx-chevrons-right,
    .content-wrapper i.bx.bx-arrow-back,
    .content-wrapper i.bx.bx-arrow-to-right {
        display: none !important;
    }

    .top-menu-container {
        margin-bottom: 1rem;
        padding: 1rem 1.25rem;
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .top-menu-link {
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
        position: relative;
    }

    .top-menu-link::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 2px;
        width: 100%;
        background: rgba(37, 99, 235, 0.25);
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform 0.3s ease;
    }

    .top-menu-link:hover::after,
    .top-menu-link.active::after {
        transform: scaleX(1);
    }

    .admin-header {
        padding: 2.25rem 2rem;
        border-radius: 1.75rem;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: #fff;
        margin-bottom: 1.5rem;
        box-shadow: 0 24px 80px rgba(15, 23, 42, 0.18);
        position: relative;
        overflow: hidden;
    }

    .admin-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(255,255,255,0.35), transparent 30%);
        opacity: 0.5;
        pointer-events: none;
    }

    .admin-header-content {
        position: relative;
        z-index: 1;
    }

    .admin-header h2 {
        color: white;
        font-weight: 900;
        font-size: 2.15rem;
        margin-bottom: 0.5rem;
    }

    .admin-header p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        margin: 0;
    }

    .admin-badge {
        background: rgba(255, 255, 255, 0.95);
        color: #2563eb;
        padding: 0.6rem 1.2rem;
        border-radius: 999px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
    }

    .admin-page-shell {
        background: linear-gradient(135deg, #f3f4f6 0%, #e0e7ef 100%);
        min-height: 100vh;
        /* leave extra space so sticky action bar doesn't cover the site footer */
        padding-bottom: 5.5rem;
    }

    .admin-form-row {
        min-height: 90vh;
    }

    .admin-form-column {
        min-height: auto;
    }

    .form-actions-bar {
        z-index: 10;
        border-radius: 0 0 1.5rem 1.5rem;
        box-shadow: 0 -2px 16px rgba(37, 99, 235, 0.07);
        position: sticky;
        bottom: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(8px);
    }

    .form-section {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.5rem;
        padding: 2rem;
        border: 1px solid rgba(148, 163, 184, 0.08);
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.06);
        margin-bottom: 2rem;
    }

    .form-section-title {
        font-weight: 800;
        color: var(--text-default);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.25rem;
    }

    .form-section-title i {
        font-size: 1.5rem;
        color: #2563eb;
    }

    .form-floating {
        border-radius: 0.875rem !important;
        border: 2px solid rgba(148, 163, 184, 0.16) !important;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.98) !important;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .form-floating:focus-within {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
    }

    .form-control,
    .form-select {
        border: none !important;
        font-weight: 500;
        padding: 0.8rem 1.25rem !important;
    }

    .form-control:focus,
    .form-select:focus {
        box-shadow: none !important;
        border: none !important;
    }

    .form-label {
        font-weight: 700;
        color: var(--text-secondary);
        font-size: 0.9rem;
        letter-spacing: 0.3px;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
    }

    .product-preview-card {
        min-height: 580px;
        border: none;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        border-radius: 1.5rem;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: sticky;
        top: 20px;
    }

    .product-preview-card:hover {
        box-shadow: 0 35px 80px rgba(15, 23, 42, 0.2);
    }

    .product-preview-image {
        height: 280px;
        border-radius: 1.5rem 1.5rem 0 0;
        overflow: hidden;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        background-size: cover;
        background-position: center;
        transition: background 0.3s ease;
        display: grid;
        place-items: center;
        color: rgba(255, 255, 255, 0.95);
        position: relative;
        text-align: center;
    }

    .product-preview-image::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.22), transparent 35%);
        pointer-events: none;
    }

    .product-preview-image::after {
        content: '';
        position: absolute;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.16);
        right: -50px;
        bottom: -50px;
        filter: blur(20px);
        pointer-events: none;
    }

    .product-preview-image span {
        position: relative;
        z-index: 1;
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        max-width: 85%;
    }

    .product-preview-image .image-chip {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 1;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
        font-weight: 800;
        background: rgba(255, 255, 255, 0.95);
        color: #2563eb;
        border-radius: 999px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Slightly lower sticky top so card doesn't overlap header */
    .product-preview-card {
        top: 80px;
    }

    /* Better file input appearance */
    #productImage {
        display: block;
        width: 100%;
        padding: 0.6rem 1rem;
        background: transparent;
    }

    /* Tidy action bar */
    .form-actions-bar {
        padding: 1rem 1.5rem;
        border-top: 1px solid rgba(148,163,184,0.06);
    }

    /* Keep form columns aligned to start so preview doesn't stretch weirdly */
    .admin-form-row {
        align-items: flex-start;
    }

    .product-preview-card .card-body {
        padding: 2rem;
        background: rgba(255, 255, 255, 0.98);
    }

    .product-preview-meta {
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .product-preview-category {
        width: 100%;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .product-preview-metrics {
        border-top: 2px solid rgba(148, 163, 184, 0.12);
        padding-top: 1.5rem;
        margin: 1.5rem 0;
    }

    .product-preview-metrics div h4 {
        color: #111827;
        letter-spacing: 0.01em;
        font-weight: 800;
    }

    .product-preview-tags .badge {
        border-radius: 999px;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        font-weight: 700;
        padding: 0.55rem 0.95rem;
    }

    .form-divider {
        border-top: 2px solid rgba(148, 163, 184, 0.1);
        margin: 2rem 0;
    }

    .btn-submit {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        color: white;
        font-weight: 800;
        padding: 0.8rem 2rem;
        border-radius: 0.875rem;
        font-size: 1rem;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.25);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #0891b2 100%);
        box-shadow: 0 16px 40px rgba(37, 99, 235, 0.35);
        transform: translateY(-3px);
        color: white;
    }

    .form-check {
        border-radius: 0.875rem;
        border: 2px solid rgba(148, 163, 184, 0.16);
        padding: 1.25rem;
        background: rgba(255, 255, 255, 0.98);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .form-check:hover {
        border-color: #2563eb;
        background: rgba(37, 99, 235, 0.02);
    }

    .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        border-radius: 0.35rem;
        border: 2px solid rgba(148, 163, 184, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 0 0 auto;
        margin: 0;
    }

    .form-check-input:checked {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border-color: transparent;
    }

    .form-check-label {
        margin-left: 0;
        cursor: pointer;
        color: var(--text-default);
        flex: 1 1 auto;
        margin-bottom: 0;
    }

    .form-text {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 0.5rem;
        width: 100%;
        margin-left: 0;
    }

    /* Image uploader styles */
    .image-uploader {
        background: rgba(255,255,255,0.98);
        border-radius: 0.75rem;
        padding: 0.75rem;
    }

    .uploader-dropzone {
        border-radius: 0.5rem;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .uploader-dropzone.dragover {
        background: rgba(37,99,235,0.03);
        border-color: rgba(37,99,235,0.35) !important;
    }

    .thumb-wrapper {
        width: 78px;
        height: 78px;
        position: relative;
        cursor: grab;
    }

    .thumb-wrapper.dragging {
        opacity: 0.5;
    }

    .thumb {
        width: 72px;
        height: 72px;
        border-radius: 0.5rem;
        overflow: hidden;
        background: #f8fafc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(15,23,42,0.06);
    }

    .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .thumb-wrapper button {
        cursor: pointer;
    }

    .preview-status {
        display: inline-block;
        padding: 0.6rem 1.2rem;
        border-radius: 999px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
    }

    .preview-status.draft {
        background: rgba(148, 163, 184, 0.15);
        color: var(--text-muted);
    }

    .preview-status.published {
        background: rgba(16, 185, 129, 0.15);
        color: white;
    }

    @media (max-width: 1024px) {
        .product-preview-card {
            position: static;
            margin-top: 2rem;
        }
    }
</style>

<div class="animate-slide-in-down">

    <div class="admin-header">
        <div class="admin-header-content">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <span class="admin-badge">Dashboard Admin</span>
                    <h2 class="mt-3 mb-2">📦 Tambah Produk Baru</h2>
                    <p>Isi data produk dengan lengkap dan akurat untuk hasil optimal</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-0 admin-page-shell animate-slide-in-up" style="animation-delay: 0.1s;">
    <div class="row g-4 justify-content-center align-items-stretch w-100 mx-0 admin-form-row">
        <div class="col-12 col-lg-6 col-xl-6 d-flex flex-column order-2 order-lg-1 admin-form-column">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="position-relative">
            @csrf

            <!-- Product Information Section -->
            <div class="form-section animate__animated animate__fadeInUp" style="animation-delay:0.05s; box-shadow: 0 8px 32px rgba(37,99,235,0.10); position:relative;">
                <div class="form-section-title d-flex align-items-center gap-2 position-absolute w-100" style="background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%); color: #fff; border-radius: 1rem 1rem 0 0; padding: 1.1rem 1.5rem 1.1rem 1.5rem; box-shadow: 0 6px 24px rgba(37,99,235,0.10); top:-2.2rem; left:0; z-index:2;">
                    <span style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.18); border-radius: 50%; width: 2.5rem; height: 2.5rem; box-shadow: 0 2px 8px rgba(37,99,235,0.10);">
                        <i class="bx bx-info-circle" style="font-size: 1.5rem; color: #fff;"></i>
                    </span>
                    <span style="font-size: 1.25rem; font-weight: 900; letter-spacing: 0.01em;">Informasi Produk</span>
                    <span style="margin-left: auto; font-size: 0.95rem; font-weight: 600; background: rgba(255,255,255,0.18); padding: 0.4rem 1rem; border-radius: 999px; box-shadow: 0 2px 8px rgba(37,99,235,0.10);">Lengkapi data berikut</span>
                </div>
                <div style="padding-top:3.5rem;">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Produk</label>
                            <div class="shadow-sm rounded-3 overflow-hidden border">
                                <input type="text" name="name" class="form-control border-0 @error('name') is-invalid @enderror" id="productName" value="{{ old('name') }}" placeholder="Contoh: Sepatu Futsal Nike Mercurial" required>
                            </div>
                            @error('name')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi Produk</label>
                            <div class="shadow-sm rounded-3 overflow-hidden border">
                                <textarea name="description" class="form-control border-0 @error('description') is-invalid @enderror" placeholder="Jelaskan keunggulan dan spesifikasi produk" id="productDescription" style="height: 140px;">{{ old('description') }}</textarea>
                            </div>
                            @error('description')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Stock Section -->
            <div class="form-section animate__animated animate__fadeInUp" style="animation-delay:0.10s; box-shadow: 0 8px 32px rgba(34,197,94,0.10); position:relative;">
                <div class="form-section-title d-flex align-items-center gap-2 position-absolute w-100" style="background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%); color: #fff; border-radius: 1rem 1rem 0 0; padding: 1.1rem 1.5rem 1.1rem 1.5rem; box-shadow: 0 6px 24px rgba(34,197,94,0.10); top:-2.2rem; left:0; z-index:2;">
                    <span style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.18); border-radius: 50%; width: 2.5rem; height: 2.5rem; box-shadow: 0 2px 8px rgba(34,197,94,0.10);">
                        <i class="bx bx-money" style="font-size: 1.5rem; color: #fff;"></i>
                    </span>
                    <span style="font-size: 1.25rem; font-weight: 900; letter-spacing: 0.01em;">Harga & Stok</span>
                    <span style="margin-left: auto; font-size: 0.95rem; font-weight: 600; background: rgba(255,255,255,0.18); padding: 0.4rem 1rem; border-radius: 999px; box-shadow: 0 2px 8px rgba(34,197,94,0.10);">Atur harga & stok</span>
                </div>
                <div style="padding-top:3.5rem;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Harga Produk</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text bg-white border-0 fw-bold">Rp</span>
                                <input type="number" name="price" class="form-control border-0 @error('price') is-invalid @enderror" step="0.01" value="{{ old('price') ?? 0 }}" placeholder="0" required>
                            </div>
                            @error('price')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stok Produk</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <input type="number" name="stock" class="form-control border-0 @error('stock') is-invalid @enderror" value="{{ old('stock') ?? 0 }}" min="0" placeholder="0" required>
                                <span class="input-group-text bg-white border-0 fw-bold">unit</span>
                            </div>
                            @error('stock')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category & Image Section -->
            <div class="form-section animate__animated animate__fadeInUp" style="animation-delay:0.15s; box-shadow: 0 8px 32px rgba(245,158,66,0.10); position:relative;">
                <div class="form-section-title d-flex align-items-center gap-2 position-absolute w-100" style="background: linear-gradient(90deg, #f59e42 0%, #f97316 100%); color: #fff; border-radius: 1rem 1rem 0 0; padding: 1.1rem 1.5rem 1.1rem 1.5rem; box-shadow: 0 6px 24px rgba(245,158,66,0.10); top:-2.2rem; left:0; z-index:2;">
                    <span style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.18); border-radius: 50%; width: 2.5rem; height: 2.5rem; box-shadow: 0 2px 8px rgba(245,158,66,0.10);">
                        <i class="bx bx-tag" style="font-size: 1.5rem; color: #fff;"></i>
                    </span>
                    <span style="font-size: 1.25rem; font-weight: 900; letter-spacing: 0.01em;">Kategori & Media</span>
                    <span style="margin-left: auto; font-size: 0.95rem; font-weight: 600; background: rgba(255,255,255,0.18); padding: 0.4rem 1rem; border-radius: 999px; box-shadow: 0 2px 8px rgba(245,158,66,0.10);">Pilih kategori & upload gambar</span>
                </div>
                <div style="padding-top:3.5rem;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori Produk</label>
                            <select name="category" class="form-select shadow-sm rounded-3 border @error('category') is-invalid @enderror" id="productCategory">
                                <option value="">Pilih kategori</option>
                                <option value="Futsal" {{ old('category') === 'Futsal' ? 'selected' : '' }}>⚽ Futsal</option>
                                <option value="Sepak Bola" {{ old('category') === 'Sepak Bola' ? 'selected' : '' }}>🏀 Sepak Bola</option>
                                <option value="Voli" {{ old('category') === 'Voli' ? 'selected' : '' }}>🏐 Voli</option>
                                <option value="Badminton" {{ old('category') === 'Badminton' ? 'selected' : '' }}>🏸 Badminton</option>
                            </select>
                            @error('category')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar Produk</label>
                            <div class="image-uploader shadow-sm rounded-3 border p-3" id="imageUploader">
                                <input type="file" name="images[]" id="productImages" class="d-none @error('images') is-invalid @enderror" accept="image/*" multiple>
                                <div class="d-flex gap-2 align-items-center">
                                    <button type="button" class="btn btn-outline-secondary" id="selectImagesBtn"><i class="bx bx-image-add"></i> Pilih Gambar</button>
                                    <small class="text-muted ms-2">JPG/PNG, max 5MB per file</small>
                                </div>
                                <div id="uploaderDropzone" class="uploader-dropzone mt-3 p-3 text-center" style="border:1px dashed rgba(148,163,184,0.2); border-radius:8px;">
                                    Tarik &amp; lepas gambar di sini atau klik tombol Pilih Gambar
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2">
                                    <small id="uploadHint" class="text-muted">Maks. 5 gambar per produk</small>
                                    <small id="uploadCount" class="text-muted">Belum ada gambar terpilih</small>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-3" id="imagePreviewList"></div>
                            </div>
                            <div class="form-text"><i class="bx bx-info-circle"></i> JPG, PNG, multiple images supported</div>
                            @error('images')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                            @error('images.*')<div class="text-danger mt-2 small"><i class="bx bx-x-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Publishing Section -->
            <div class="form-section animate__animated animate__fadeInUp" style="animation-delay:0.20s; box-shadow: 0 8px 32px rgba(99,102,241,0.10); position:relative;">
                <div class="form-section-title d-flex align-items-center gap-2 position-absolute w-100" style="background: linear-gradient(90deg, #6366f1 0%, #06b6d4 100%); color: #fff; border-radius: 1rem 1rem 0 0; padding: 1.1rem 1.5rem 1.1rem 1.5rem; box-shadow: 0 6px 24px rgba(99,102,241,0.10); top:-2.2rem; left:0; z-index:2;">
                    <span style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.18); border-radius: 50%; width: 2.5rem; height: 2.5rem; box-shadow: 0 2px 8px rgba(99,102,241,0.10);">
                        <i class="bx bx-send" style="font-size: 1.5rem; color: #fff;"></i>
                    </span>
                    <span style="font-size: 1.25rem; font-weight: 900; letter-spacing: 0.01em;">Status Publikasi</span>
                    <span style="margin-left: auto; font-size: 0.95rem; font-weight: 600; background: rgba(255,255,255,0.18); padding: 0.4rem 1rem; border-radius: 999px; box-shadow: 0 2px 8px rgba(99,102,241,0.10);">Atur status produk</span>
                </div>
                <div style="padding-top:3.5rem;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="publishedToggle" name="published" value="1" {{ old('published') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="publishedToggle">Terbitkan Produk Sekarang</label>
                        <p class="form-text">Produk akan langsung ditampilkan di toko ketika Anda menerbitkannya</p>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-actions-bar d-flex gap-3 justify-content-end sticky-bottom py-3 bg-white">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary fw-bold btn-lg px-4">
                    <i class="bx bx-arrow-back"></i> Batal
                </a>
                <button type="submit" class="btn btn-submit btn-lg px-4">
                    <i class="bx bx-save"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>

    <!-- Preview Card -->
    <div class="col-12 col-lg-6 col-xl-5 mb-4 mb-lg-0 order-1 order-lg-2 d-flex align-items-stretch admin-form-column">
        <div class="card product-preview-card animate-scale-in w-100 h-100" style="animation-delay: 0.2s; min-height: 650px;">
            <div class="product-preview-image" style="height: 320px; border-radius:2rem 2rem 0 0;">
                <span style="font-size:1.1rem; font-weight:700;">Gambar Produk</span>
                <span class="image-chip">Preview</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-between h-100">
                <div>
                    <div class="d-flex align-items-start justify-content-between mb-3 product-preview-meta">
                        <div>
                            <h5 class="mb-1 fw-bold">📸 Pratinjau Produk</h5>
                            <p class="text-muted mb-0 small">Lihat hasil sebelum disimpan</p>
                        </div>
                        <span id="previewStatus" class="preview-status draft">Draft</span>
                    </div>
                    <div class="product-preview-category mb-2">
                        <span id="previewCategory" class="badge rounded-pill bg-info text-white fw-bold">Kategori: -</span>
                    </div>
                    <h5 id="previewName" class="fw-bold mb-2" style="font-size:1.2rem;">Nama Produk</h5>
                    <p id="previewDescription" class="text-muted small mb-3">Deskripsi akan tampil di sini...</p>
                    <div class="product-preview-metrics mb-2">
                        <div class="row">
                            <div class="col-6">
                                <p class="text-muted small mb-1">💰 Harga</p>
                                <h4 id="previewPrice" class="mb-0 text-gradient">Rp 0</h4>
                            </div>
                            <div class="col-6 text-end">
                                <p class="text-muted small mb-1">📦 Stok</p>
                                <h4 id="previewStock" class="mb-0">0</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 product-preview-tags">
                    <p class="text-muted small mb-2">✨ Tag Rekomendasi</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-info text-white fw-bold">Terlaris</span>
                        <span class="badge bg-success text-white fw-bold">Baru</span>
                        <span class="badge bg-warning text-dark fw-bold">Promo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const previewName = document.getElementById('previewName');
const previewDescription = document.getElementById('previewDescription');
const previewPrice = document.getElementById('previewPrice');
const previewStock = document.getElementById('previewStock');
const previewCategory = document.getElementById('previewCategory');
const previewStatus = document.getElementById('previewStatus');
const nameInput = document.getElementById('productName');
const descriptionInput = document.getElementById('productDescription');
const priceInput = document.querySelector('input[name="price"]');
const stockInput = document.querySelector('input[name="stock"]');
const categoryInput = document.getElementById('productCategory');
const publishedInput = document.getElementById('publishedToggle');

function formatCurrency(value) {
    const number = Number(value) || 0;
    return new Intl.NumberFormat('id-ID').format(number);
}

function updatePreview() {
    previewName.textContent = nameInput.value.trim() || 'Nama Produk';
    previewDescription.textContent = descriptionInput.value.trim() || 'Deskripsi akan tampil di sini...';
    previewPrice.textContent = 'Rp ' + formatCurrency(priceInput.value);
    previewStock.textContent = stockInput.value || '0';
    previewCategory.textContent = 'Kategori: ' + (categoryInput.value || '-');
    previewStatus.textContent = publishedInput.checked ? 'Terbitkan' : 'Draft';
    previewStatus.className = publishedInput.checked ? 'preview-status published fw-bold' : 'preview-status draft fw-bold';
}

[nameInput, descriptionInput, priceInput, stockInput, categoryInput, publishedInput].forEach(el => {
    el.addEventListener('input', updatePreview);
    el.addEventListener('change', updatePreview);
});
updatePreview();

// Image uploader behavior
const productImagesInput = document.getElementById('productImages');
const selectImagesBtn = document.getElementById('selectImagesBtn');
const uploaderDropzone = document.getElementById('uploaderDropzone');
const imagePreviewList = document.getElementById('imagePreviewList');
const uploadCountLabel = document.getElementById('uploadCount');
const productPreviewImage = document.querySelector('.product-preview-image');

selectImagesBtn.addEventListener('click', () => productImagesInput.click());

// Use DataTransfer to manage chosen files so we can remove/reorder before upload
const currentFiles = [];
const dtFiles = new DataTransfer();

function createThumbElement(file, index) {
    const wrapper = document.createElement('div');
    wrapper.className = 'thumb-wrapper';
    wrapper.setAttribute('draggable', 'true');
    wrapper.dataset.fileIndex = index;

    const thumb = document.createElement('div');
    thumb.className = 'thumb';
    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    img.onload = () => URL.revokeObjectURL(img.src);
    thumb.appendChild(img);

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm btn-danger';
    removeBtn.style.position = 'absolute';
    removeBtn.style.top = '4px';
    removeBtn.style.right = '4px';
    removeBtn.style.padding = '0.25rem 0.4rem';
    removeBtn.textContent = '×';
    removeBtn.title = 'Hapus';
    removeBtn.addEventListener('click', () => {
        const idx = Number(wrapper.dataset.fileIndex);
        if (!Number.isNaN(idx) && currentFiles[idx]) {
            currentFiles.splice(idx, 1);
            syncFilesFromCurrent();
            renderPreviewFromCurrent();
        }
    });

    wrapper.appendChild(thumb);
    wrapper.appendChild(removeBtn);

    wrapper.addEventListener('dragstart', () => {
        wrapper.classList.add('dragging');
    });
    wrapper.addEventListener('dragend', () => {
        wrapper.classList.remove('dragging');
    });

    return wrapper;
}

function syncFilesFromCurrent() {
    while (dtFiles.items.length > 0) {
        dtFiles.items.remove(0);
    }
    currentFiles.forEach(file => dtFiles.items.add(file));
    productImagesInput.files = dtFiles.files;
}

function updateUploadCount() {
    uploadCountLabel.textContent = currentFiles.length > 0
        ? `${currentFiles.length} gambar terpilih`
        : 'Belum ada gambar terpilih';
}

function updatePreviewImage(imageUrl) {
    if (!imageUrl) {
        productPreviewImage.style.backgroundImage = '';
        productPreviewImage.style.backgroundColor = '';
        return;
    }

    const tempImage = new Image();
    tempImage.onload = () => {
        URL.revokeObjectURL(imageUrl);
    };
    tempImage.src = imageUrl;
    productPreviewImage.style.backgroundImage = `url('${imageUrl}')`;
}

function renderPreviewFromCurrent() {
    imagePreviewList.innerHTML = '';
    currentFiles.forEach((file, idx) => {
        if (!file.type.startsWith('image/')) return;
        const el = createThumbElement(file, idx);
        imagePreviewList.appendChild(el);
    });
    productImagesInput.files = dtFiles.files;
    if (currentFiles.length > 0) {
        updatePreviewImage(URL.createObjectURL(currentFiles[0]));
    } else {
        updatePreviewImage(null);
    }
    updateUploadCount();
}

productImagesInput.addEventListener('change', (e) => {
    const files = Array.from(e.target.files || []);
    files.forEach(f => currentFiles.push(f));
    syncFilesFromCurrent();
    renderPreviewFromCurrent();
});

['dragenter','dragover'].forEach(ev => {
    uploaderDropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        e.stopPropagation();
        uploaderDropzone.classList.add('dragover');
    });
});

['dragleave','drop'].forEach(ev => {
    uploaderDropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        e.stopPropagation();
        uploaderDropzone.classList.remove('dragover');
    });
});

uploaderDropzone.addEventListener('drop', (e) => {
    const dt = e.dataTransfer;
    if (dt && dt.files && dt.files.length) {
        Array.from(dt.files).forEach(f => currentFiles.push(f));
        syncFilesFromCurrent();
        renderPreviewFromCurrent();
    }
});

imagePreviewList.addEventListener('dragover', (e) => e.preventDefault());
imagePreviewList.addEventListener('drop', (e) => {
    e.preventDefault();
    const dragging = document.querySelector('.thumb-wrapper.dragging');
    if (!dragging) return;

    const children = Array.from(imagePreviewList.children).filter(n => n !== dragging);
    let insertBefore = null;
    for (const child of children) {
        const rect = child.getBoundingClientRect();
        if (e.clientX < rect.left + rect.width / 2) {
            insertBefore = child;
            break;
        }
    }
    if (insertBefore) {
        imagePreviewList.insertBefore(dragging, insertBefore);
    } else {
        imagePreviewList.appendChild(dragging);
    }

    const reordered = Array.from(imagePreviewList.querySelectorAll('.thumb-wrapper')).map(node => Number(node.dataset.fileIndex));
    const newFiles = reordered.map(idx => currentFiles[idx]).filter(Boolean);
    currentFiles.length = 0;
    newFiles.forEach(file => currentFiles.push(file));
    syncFilesFromCurrent();
    renderPreviewFromCurrent();
});

if (productImagesInput.files && productImagesInput.files.length) {
    Array.from(productImagesInput.files).forEach(f => currentFiles.push(f));
    syncFilesFromCurrent();
    renderPreviewFromCurrent();
}
</script>
@endsection
