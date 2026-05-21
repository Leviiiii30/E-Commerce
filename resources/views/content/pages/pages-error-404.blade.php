@extends('layouts/blankLayout')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<style>
    .error-wrapper {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        padding: 2rem;
    }

    .error-wrapper::before {
        content: '';
        position: absolute;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        top: -300px;
        left: -300px;
        z-index: 0;
    }

    .error-wrapper::after {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        bottom: -200px;
        right: -200px;
        z-index: 0;
    }

    .error-container {
        position: relative;
        z-index: 1;
        max-width: 800px;
        width: 100%;
        text-align: center;
    }

    .error-code {
        font-size: 12rem;
        font-weight: 900;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        line-height: 1;
        letter-spacing: -0.05em;
        animation: slideInDown 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .error-title {
        font-size: 2.5rem;
        font-weight: 900;
        color: white;
        margin: 1.5rem 0 1rem;
        letter-spacing: -0.02em;
        animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s backwards;
    }

    .error-description {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 3rem;
        font-weight: 500;
        line-height: 1.6;
        animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
    }

    .error-icon {
        font-size: 8rem;
        opacity: 0.3;
        margin-bottom: 2rem;
        animation: bounce 3s infinite;
    }

    .error-suggestions {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.5rem;
        padding: 2rem;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s backwards;
    }

    .error-suggestions h6 {
        color: white;
        font-weight: 900;
        margin-bottom: 1rem;
        font-size: 1.05rem;
    }

    .error-suggestions ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.75rem;
    }

    .error-suggestions li {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .error-suggestions li::before {
        content: '→';
        color: #06b6d4;
        font-weight: 900;
    }

    .error-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.4s backwards;
    }

    .btn-error-home {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border: none;
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 0.875rem;
        font-weight: 800;
        font-size: 1rem;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.3);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-error-home:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(37, 99, 235, 0.4);
        color: white;
    }

    .btn-error-shop {
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.8rem 2.3rem;
        border-radius: 0.875rem;
        font-weight: 800;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-error-shop:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        color: white;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-30px); }
    }

    @media (max-width: 768px) {
        .error-code {
            font-size: 6rem;
        }
        .error-title {
            font-size: 1.75rem;
        }
        .error-description {
            font-size: 1rem;
        }
        .error-icon {
            font-size: 5rem;
        }
        .error-actions {
            flex-direction: column;
        }
        .btn-error-home, .btn-error-shop {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="error-wrapper">
    <div class="error-container">
        <div class="error-icon">
            <i class="bx bx-search-alt"></i>
        </div>
        <h1 class="error-code">404</h1>
        <h2 class="error-title">Halaman Tidak Ditemukan</h2>
        <p class="error-description">
            Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan. Silahkan kembali ke halaman utama atau jelajahi produk kami.
        </p>

        <div class="error-suggestions">
            <h6>Kemungkinan masalahnya:</h6>
            <ul>
                <li>URL yang Anda masukkan salah atau tidak lengkap</li>
                <li>Halaman telah dihapus atau dipindahkan</li>
                <li>Tautan yang Anda klik sudah tidak berlaku</li>
            </ul>
        </div>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-error-home">
                <i class="bx bx-home"></i> Kembali ke Beranda
            </a>
            <a href="{{ route('shop.index') }}" class="btn-error-shop">
                <i class="bx bx-shopping-bag"></i> Jelajahi Toko
            </a>
        </div>
    </div>
</div>
@endsection
