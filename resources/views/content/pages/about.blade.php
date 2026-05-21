@extends('layouts/contentNavbarLayout')

@section('title', 'Tentang AF TWO SPORTS')

@section('content')
<style>
    .about-hero {
        position: relative;
        overflow: hidden;
        border-radius: 2rem;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(37, 99, 235, 0.95));
        color: #f8fafc;
        box-shadow: 0 30px 80px rgba(15, 23, 42, 0.14);
    }

    .about-hero::before,
    .about-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        opacity: 0.35;
        pointer-events: none;
    }

    .about-hero::before {
        width: 220px;
        height: 220px;
        top: -80px;
        right: -60px;
        background: rgba(96, 165, 250, 0.25);
    }

    .about-hero::after {
        width: 160px;
        height: 160px;
        bottom: -60px;
        left: -40px;
        background: rgba(14, 165, 233, 0.2);
    }

    .about-hero::before {
        display: none;
    }

    .about-hero:hover {
        transform: none;
        box-shadow: 0 30px 80px rgba(15, 23, 42, 0.14);
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(37, 99, 235, 0.95));
    }

    .about-hero .card-body {
        background: transparent;
    }

    .about-hero-content {
        position: relative;
        z-index: 1;
    }

    .about-hero .badge {
        font-size: 0.85rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 0.85rem 1.15rem;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #dbeafe;
        border-radius: 999px;
    }

    .about-hero h4 {
        color: #eff6ff;
        font-size: 2.45rem;
        letter-spacing: 0.02em;
    }

    .about-hero p {
        color: rgba(226, 232, 240, 0.88);
        max-width: 680px;
        font-size: 1rem;
        line-height: 1.9;
    }

    .about-values {
        display: grid;
        grid-template-columns: repeat(3, minmax(220px, 1fr));
        gap: 1.5rem;
    }

    .about-card {
        border: none;
        border-radius: 1.75rem;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        background: #ffffff;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .about-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.12);
    }

    .about-card-body {
        padding: 2rem;
    }

    .about-card-icon {
        width: 3.15rem;
        height: 3.15rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        margin-bottom: 1.15rem;
        color: #1d4ed8;
        background: rgba(59, 130, 246, 0.12);
    }

    .about-card-title {
        font-weight: 800;
        margin-bottom: 0.9rem;
        font-size: 1.05rem;
    }

    .about-card-text {
        color: #475569;
        line-height: 1.85;
        margin-bottom: 0;
    }

    .about-values-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.85rem;
    }

    .about-values-list li {
        display: flex;
        gap: 0.75rem;
        padding: 1rem 1rem;
        border-radius: 1rem;
        background: #f8fafc;
        border: 1px solid rgba(203, 213, 225, 0.7);
        color: #334155;
    }

    .about-values-list li i {
        font-size: 1.1rem;
        color: #2563eb;
        min-width: 1.2rem;
        display: grid;
        place-items: center;
    }

    @media (max-width: 992px) {
        .about-values {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="row g-4">
    <div class="col-12">
        <div class="card about-hero border-0">
            <div class="card-body about-hero-content px-5 py-5">
                <span class="badge mb-3">Tentang Kami</span>
                <h4 class="fw-bold mb-3">AF TWO SPORTS: Solusi Olahraga Online</h4>
                <p>Selamat datang di halaman Tentang Kami SportHub. AF TWO SPORTS hadir untuk memberikan pengalaman belanja perlengkapan olahraga yang cepat, aman, dan lengkap bagi semua atlet dan penggemar olahraga di Indonesia.</p>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="about-values">
            <div class="about-card">
                <div class="about-card-body">
                    <div class="about-card-icon">
                        <i class="bx bx-bolt"></i>
                    </div>
                    <h5 class="about-card-title">Misi Kami</h5>
                    <p class="about-card-text">Memberikan akses cepat ke produk olahraga berkualitas, harga kompetitif, dan dukungan pelanggan yang selalu siap membantu.</p>
                </div>
            </div>

            <div class="about-card">
                <div class="about-card-body">
                    <div class="about-card-icon">
                        <i class="bx bx-show-alt"></i>
                    </div>
                    <h5 class="about-card-title">Visi Kami</h5>
                    <p class="about-card-text">Menjadi marketplace olahraga terpercaya yang memudahkan setiap orang tetap sehat dan aktif dengan produk pilihan dan layanan unggul.</p>
                </div>
            </div>

            <div class="about-card">
                <div class="about-card-body">
                    <div class="about-card-icon">
                        <i class="bx bx-heart"></i>
                    </div>
                    <h5 class="about-card-title">Nilai Kami</h5>
                    <ul class="about-values-list">
                        <li><i class="bx bx-check-circle"></i>Kepercayaan dan transparansi dalam setiap transaksi.</li>
                        <li><i class="bx bx-check-circle"></i>Kualitas produk yang selalu menjadi prioritas.</li>
                        <li><i class="bx bx-check-circle"></i>Pelayanan cepat dan ramah untuk pelanggan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
