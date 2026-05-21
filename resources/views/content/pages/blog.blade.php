@extends('layouts/contentNavbarLayout')

@section('title', 'Blog SportHub')

@section('content')
<style>
    .blog-hero-card {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(14, 165, 233, 0.08));
        border: 1px solid rgba(59, 130, 246, 0.14);
        border-radius: 1.75rem;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        padding-bottom: 10px;
    }

    .blog-hero-card .card-body {
        position: relative;
        z-index: 1;
        padding: 2.5rem 2.5rem 2rem;
    }

    .blog-hero-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.2), transparent 28%),
                    radial-gradient(circle at bottom right, rgba(6, 182, 212, 0.15), transparent 24%);
        opacity: 0.72;
        pointer-events: none;
    }

    .blog-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 0.95rem;
        border-radius: 999px;
        color: #1d4ed8;
        background: rgba(59, 130, 246, 0.12);
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 1rem;
        border: 1px solid rgba(59, 130, 246, 0.18);
        padding-bottom: 10px;
    }

    .blog-hero-title {
        font-size: clamp(2rem, 3vw, 2.7rem);
        line-height: 1.05;
        margin-bottom: 1rem;
        letter-spacing: -0.03em;
    }

    .blog-hero-text {
        color: #475569;
        font-size: 1rem;
        max-width: 760px;
        line-height: 1.85;
    }

    .blog-articles-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .blog-article-card {
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 1.5rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        background: #ffffff;
        margin-bottom: 10px;
    }

    .blog-article-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
    }

    .blog-article-card .card-body {
        padding: 1.8rem;
    }

    .blog-article-number {
        display: inline-flex;
        width: 2.8rem;
        height: 2.8rem;
        align-items: center;
        justify-content: center;
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
        border-radius: 1rem;
        font-weight: 800;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .blog-article-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 0.8rem;
        color: #0f172a;
        line-height: 1.4;
    }

    .blog-article-copy {
        color: #6b7280;
        line-height: 1.8;
        margin-bottom: 1.3rem;
        font-size: 0.96rem;
    }

    .blog-article-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .blog-article-meta span {
        color: #64748b;
        font-size: 0.85rem;
    }

    .blog-article-action {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .blog-article-action:hover {
        color: #1d4ed8;
    }

    @media (max-width: 992px) {
        .blog-articles-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .blog-articles-grid {
            grid-template-columns: 1fr;
        }

        .blog-hero-card .card-body {
            padding: 2rem;
        }
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card blog-hero-card border-0">
            <div class="card-body">
                <div class="blog-badge">Blog</div>
                <h1 class="blog-hero-title">Blog SportHub</h1>
                <p class="blog-hero-text">Selamat datang di Blog SportHub. Temukan berita olahraga, tips latihan, dan rekomendasi produk terbaik untuk gaya hidup aktif Anda.</p>

                <div class="blog-articles-grid mt-5">
                    <div class="card blog-article-card">
                        <div class="card-body">
                            <div class="blog-article-number">01</div>
                            <h5 class="blog-article-title">Panduan memilih sepatu futsal yang nyaman dan tahan lama</h5>
                            <p class="blog-article-copy">Pelajari cara memilih sepatu futsal dengan bantalan optimal, cengkeraman pas, dan bahan awet agar performa di lapangan tetap maksimal.</p>
                            <div class="blog-article-meta">
                                <span>Olahraga & Perlengkapan</span>
                                <a class="blog-article-action" href="#">Baca selengkapnya →</a>
                            </div>
                        </div>
                    </div>

                    <div class="card blog-article-card">
                        <div class="card-body">
                            <div class="blog-article-number">02</div>
                            <h5 class="blog-article-title">5 latihan kaki aktif untuk memperkuat performa olahraga</h5>
                            <p class="blog-article-copy">Kuatkan otot kaki dengan gerakan efektif yang membantu stabilitas, kecepatan, dan daya tahan untuk olahraga sehari-hari.</p>
                            <div class="blog-article-meta">
                                <span>Latihan & Kebugaran</span>
                                <a class="blog-article-action" href="#">Baca selengkapnya →</a>
                            </div>
                        </div>
                    </div>

                    <div class="card blog-article-card">
                        <div class="card-body">
                            <div class="blog-article-number">03</div>
                            <h5 class="blog-article-title">Tips merawat perlengkapan olahraga agar awet dan tetap bersih</h5>
                            <p class="blog-article-copy">Temukan cara mudah membersihkan dan menyimpan perlengkapan olahraga agar tahan lama tanpa mengurangi kenyamanan pemakaian.</p>
                            <div class="blog-article-meta">
                                <span>Perawatan & Tips</span>
                                <a class="blog-article-action" href="#">Baca selengkapnya →</a>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
@endsection
