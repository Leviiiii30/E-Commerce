@extends('layouts/blankLayout')

@section('title', 'Login - AF TWO SPORTS')

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    background: linear-gradient(135deg, #f0f7ff 0%, #f3f0ff 100%);
    min-height: 100vh;
  }

  .login-wrapper {
    background: transparent;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    padding: 2rem;
  }

  .login-wrapper::before {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    top: -200px;
    left: -100px;
    z-index: 0;
  }

  .login-wrapper::after {
    content: '';
    position: absolute;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    bottom: -150px;
    right: -100px;
    z-index: 0;
  }

  .login-panel {
    max-width: 1200px;
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
    position: relative;
    z-index: 1;
  }

  .side-panel {
    border-radius: 2rem;
    padding: 3.5rem;
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    box-shadow: 0 25px 60px rgba(37, 99, 235, 0.25);
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
  }

  .side-panel::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    top: -80px;
    left: -80px;
    filter: blur(40px);
  }

  .side-panel::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
    bottom: -60px;
    right: -60px;
    filter: blur(35px);
  }

  .panel-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.6rem 1.2rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    font-weight: 900;
    font-size: 0.85rem;
    margin-bottom: 1.5rem;
    width: fit-content;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .side-panel h2 {
    font-size: 3rem;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    color: #ffffff;
    font-weight: 900;
    letter-spacing: -0.03em;
  }

  .side-panel p {
    color: rgba(255, 255, 255, 0.95);
    font-size: 1.05rem;
    margin-bottom: 2.5rem;
    font-weight: 500;
    line-height: 1.6;
  }

  .promo-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    padding: 1rem 1.3rem;
    border-radius: 0.875rem;
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    font-weight: 800;
    margin-bottom: 2.5rem;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    font-size: 0.95rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
  }

  .feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 1rem;
  }

  .feature-list li {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.2rem 1.5rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.12);
    color: #f7f7ff;
    font-weight: 700;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.3s ease;
  }

  .feature-list li:hover {
    background: rgba(255, 255, 255, 0.18);
    transform: translateX(5px);
  }

  .feature-list li::before {
    content: '✓';
    width: 2.2rem;
    height: 2.2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 900;
    flex-shrink: 0;
  }

  .login-card {
    border-radius: 2rem;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.8);
    background: rgba(255, 255, 255, 0.98);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  .login-card::before {
    content: '';
    position: absolute;
    width: 350px;
    height: 350px;
    background: rgba(37, 99, 235, 0.06);
    border-radius: 50%;
    top: -120px;
    right: -120px;
    filter: blur(40px);
  }

  .login-card .card-body {
    position: relative;
    z-index: 2;
    padding: 3.5rem !important;
  }

  .login-header {
    margin-bottom: 2.5rem;
  }

  .login-header img {
    width: 80px;
    height: 80px;
    margin-bottom: 1.5rem;
    border-radius: 1.25rem;
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15);
    background: linear-gradient(135deg, #f0f7ff 0%, #f3f0ff 100%);
    padding: 12px;
    animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
  }

  .login-header h1 {
    font-weight: 900;
    margin-bottom: 0.5rem;
    font-size: 2.2rem;
    letter-spacing: -0.6px;
    line-height: 1.1;
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s backwards;
  }

  .login-header p {
    color: var(--text-muted);
    font-size: 1rem;
    font-weight: 600;
    animation: slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s backwards;
  }

  .form-title {
    font-weight: 900;
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
    color: var(--text-default);
  }

  .form-subtitle {
    color: var(--text-muted);
    font-size: 0.95rem;
    font-weight: 500;
    margin-bottom: 2rem;
  }

  .form-label {
    font-weight: 800;
    color: var(--text-default);
    margin-bottom: 0.7rem;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.3px;
  }

  .form-control {
    border: 2px solid rgba(148, 163, 184, 0.2);
    border-radius: 0.875rem;
    padding: 0.95rem 1.25rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background-color: rgba(248, 250, 252, 0.8);
    font-weight: 500;
  }

  .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    background-color: rgba(248, 250, 252, 1);
  }

  .form-control::placeholder {
    color: var(--text-muted);
  }

  .input-group-merge {
    border: 2px solid rgba(148, 163, 184, 0.2);
    border-radius: 0.875rem;
    transition: all 0.3s ease;
    overflow: hidden;
  }

  .input-group-merge:focus-within {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
  }

  .input-group-merge .input-group-text {
    border: none;
    background-color: transparent;
    color: var(--text-muted);
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .input-group-merge .input-group-text:hover {
    color: #2563eb;
  }

  .input-group-merge .form-control {
    border: none;
  }

  .mb-8 {
    margin-bottom: 2rem;
  }

  .form-check-label {
    font-weight: 600;
    color: var(--text-default);
    margin-left: 0.5rem;
  }

  .btn-primary.w-100 {
    padding: 1rem;
    font-weight: 900;
    font-size: 1rem;
    border-radius: 0.875rem;
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    border: none;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .btn-primary.w-100:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.3);
  }

  .divider {
    margin: 2.5rem 0 !important;
    position: relative;
    text-align: center;
    color: var(--text-muted);
  }

  .divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.3), transparent);
  }

  .divider-text {
    background: rgba(255, 255, 255, 0.98);
    color: var(--text-muted);
    font-weight: 800;
    font-size: 0.9rem;
    padding: 0 1rem;
    position: relative;
    z-index: 1;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }

  .text-center a.text-primary {
    color: #2563eb !important;
    text-decoration: none;
    font-weight: 900;
    transition: all 0.25s ease;
  }

  .text-center a.text-primary:hover {
    color: #06b6d4 !important;
    text-decoration: underline;
  }

  .invalid-feedback {
    color: #ef4444;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
    font-weight: 600;
  }

  .is-invalid {
    border-color: #ef4444 !important;
  }

  @media (max-width: 991px) {
    .login-panel {
      display: block;
      grid-template-columns: 1fr;
    }

    .side-panel {
      display: none !important;
    }

    .login-card {
      max-width: 500px;
      margin: 0 auto;
    }
  }

  @media (max-width: 576px) {
    .login-wrapper {
      padding: 1rem;
    }

    .login-card {
      margin: 0;
    }

    .login-card .card-body {
      padding: 2rem 1.5rem !important;
    }

    .login-header h1 {
      font-size: 1.5rem;
    }

    .login-header img {
      width: 60px;
      height: 60px;
    }

    .form-title {
      font-size: 1.1rem;
    }
  }
</style>
@endsection

@section('content')
<div class="login-wrapper d-flex align-items-center">
    <div class="container-xxl">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="login-panel">
                    <div class="side-panel d-none d-lg-flex flex-column">
                        <span class="panel-badge">🎯 Member Eksklusif</span>
                        <h2>Akses Penuh Promo Terbaik</h2>
                        <p>Nikmati pengalaman berbelanja yang luar biasa dengan ribuan produk gear olahraga premium dari brand ternama.</p>
                        <div class="promo-chip">
                            <i class="bx bx-star"></i> Dapatkan Diskon 20% + Gratis Ongkir
                        </div>
                        <ul class="feature-list">
                            <li>
                                <i class="bx bx-gift"></i>
                                Promo eksklusif & terbatas
                            </li>
                            <li>
                                <i class="bx bx-check-shield"></i>
                                Produk original & terpercaya
                            </li>
                            <li>
                                <i class="bx bx-fast-forward"></i>
                                Pengiriman cepat & aman
                            </li>
                            <li>
                                <i class="bx bx-headphone"></i>
                                Dukungan pelanggan 24/7
                            </li>
                        </ul>
                    </div>

                    <div class="card login-card">
                        <div class="card-body">
                            <div class="login-header text-center">
                                <img src="{{ asset('assets/img/icons/logo.png') }}" alt="AF TWO SPORTS" />
                                <h1>AF TWO SPORTS</h1>
                                <p class="mt-2">Selamat Datang Kembali</p>
                            </div>

                            <h4 class="form-title">Masuk ke Akun Anda</h4>
                            <p class="form-subtitle">Nikmati pengalaman berbelanja yang personal dan promo eksklusif</p>

                            @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 0.875rem; border: 1px solid rgba(16, 185, 129, 0.2); background: rgba(16, 185, 129, 0.05);">
                                <i class="bx bx-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            <form id="formAuthentication" method="POST" action="{{ url('auth/login') }}">
                                @csrf

                                <div class="mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input 
                                        type="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        id="email" 
                                        name="email" 
                                        placeholder="masukkan@email.com" 
                                        value="{{ old('email') }}" 
                                        autofocus 
                                    />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-6 form-password-toggle">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input 
                                            type="password" 
                                            id="password" 
                                            class="form-control @error('password') is-invalid @enderror" 
                                            name="password" 
                                            placeholder="••••••••"
                                            aria-describedby="password"
                                        />
                                        <span class="input-group-text cursor-pointer">
                                            <i class="bx bx-hide"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-8">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="remember-me" name="remember" />
                                            <label class="form-check-label" for="remember-me">Ingat Saya</label>
                                        </div>
                                        <a href="{{ url('auth/forgot-password-basic') }}" class="text-primary" style="font-weight: 800; font-size: 0.9rem;">
                                            Lupa Password?
                                        </a>
                                    </div>
                                </div>

                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="bx bx-log-in-circle"></i> Masuk Sekarang
                                </button>
                            </form>

                            <div class="divider">
                                <div class="divider-text">atau</div>
                            </div>

                            <p class="text-center mb-0" style="font-size: 0.95rem;">
                                <span style="color: var(--text-muted); font-weight: 600;">Belum punya akun?</span>
                                <a href="{{ url('auth/register-basic') }}" class="text-primary fw-bold" style="margin-left: 0.3rem;">
                                    Daftar Gratis
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
