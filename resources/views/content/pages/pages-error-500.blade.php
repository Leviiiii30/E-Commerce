@extends('layouts/blankLayout')

@section('title', '500 - Server Error')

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
        background: radial-gradient(circle, rgba(239, 68, 68, 0.15) 0%, transparent 70%);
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
        background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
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
        background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);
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
        animation: shake 0.5s infinite;
    }

    .error-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: slideInUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s backwards;
    }

    .btn-error-home {
        background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);
        border: none;
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 0.875rem;
        font-weight: 800;
        font-size: 1rem;
        box-shadow: 0 12px 30px rgba(239, 68, 68, 0.3);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-error-home:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(239, 68, 68, 0.4);
        color: white;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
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
        .btn-error-home {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="error-wrapper">
    <div class="error-container">
        <div class="error-icon">
            <i class="bx bx-error-circle"></i>
        </div>
        <h1 class="error-code">500</h1>
        <h2 class="error-title">Server Error</h2>
        <p class="error-description">
            Maaf, terjadi kesalahan pada server kami. Tim kami sedang bekerja untuk memperbaikinya. Silahkan coba kembali beberapa saat lagi.
        </p>

        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn-error-home">
                <i class="bx bx-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
