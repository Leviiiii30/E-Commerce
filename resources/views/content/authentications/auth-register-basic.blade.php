@extends('layouts/blankLayout')

@section('title', 'Daftar - AF TWO SPORTS')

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

  .register-wrapper {
    background: transparent;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    position: relative;
    overflow: hidden;
  }

  .register-wrapper::before {
    content: '';
    position: absolute;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    top: -150px;
    left: -150px;
    z-index: 0;
  }

  .register-wrapper::after {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    bottom: -200px;
    right: -100px;
    z-index: 0;
  }

  .register-card {
    border-radius: 2rem;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.8);
    background: rgba(255, 255, 255, 0.98);
    position: relative;
    overflow: hidden;
    z-index: 1;
    max-width: 550px;
    width: 100%;
    animation: slideInUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  .register-panel {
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
    font-size: 2.2rem;
    line-height: 1.1;
    margin-bottom: 1rem;
    color: #ffffff;
    font-weight: 900;
    letter-spacing: -0.03em;
  }

  .side-panel p {
    color: rgba(255, 255, 255, 0.95);
    font-size: 1rem;
    margin-bottom: 1.8rem;
    font-weight: 500;
    line-height: 1.6;
  }

  .promo-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.8rem 1rem;
    border-radius: 0.875rem;
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    font-weight: 800;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    font-size: 0.95rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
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
    padding: 1rem 1rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.12);
    color: #f7f7ff;
    font-weight: 700;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.3s ease;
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

  .register-card::before {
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

  .register-card .card-body {
    position: relative;
    z-index: 2;
    padding: 3.5rem !important;
  }

  .register-header {
    text-align: center;
    margin-bottom: 2.5rem;
  }

  .register-header img {
    width: 80px;
    height: 80px;
    margin-bottom: 1rem;
    border-radius: 1.25rem;
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15);
    background: linear-gradient(135deg, #f0f7ff 0%, #f3f0ff 100%);
    padding: 12px;
    animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
  }

  .register-header h1 {
    font-weight: 900;
    font-size: 2rem;
    letter-spacing: -0.6px;
    line-height: 1.1;
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
    animation: slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s backwards;
  }

  .register-header p {
    color: var(--text-muted);
    font-size: 0.95rem;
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

  .form-check {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
    margin-bottom: 1.5rem;
  }

  .form-check-input {
    margin-top: 0.25rem;
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid rgba(148, 163, 184, 0.3);
    border-radius: 0.375rem;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .form-check-input:checked {
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    border-color: #2563eb;
  }

  .form-check-label {
    font-weight: 600;
    color: var(--text-default);
    cursor: pointer;
    line-height: 1.5;
  }

  .form-check-label a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.2s ease;
  }

  .form-check-label a:hover {
    color: #06b6d4;
    text-decoration: underline;
  }

  .btn-register {
    background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    border: none;
    padding: 1rem;
    font-weight: 900;
    font-size: 1rem;
    border-radius: 0.875rem;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: white;
  }

  .btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.3);
    color: white;
  }

  .btn-register:focus {
    box-shadow: 0 12px 32px rgba(37, 99, 235, 0.3);
    color: white;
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

  .text-center a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 900;
    transition: all 0.25s ease;
  }

  .text-center a:hover {
    color: #06b6d4;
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

  small {
    color: var(--text-muted);
    font-weight: 500;
    line-height: 1.5;
  }

  @media (max-width: 576px) {
    .register-wrapper {
      padding: 1rem;
    }

    .register-card .card-body {
      padding: 2rem 1.5rem !important;
    }

    .register-header h1 {
      font-size: 1.5rem;
    }

    .register-header img {
      width: 60px;
      height: 60px;
    }

    .form-title {
      font-size: 1.1rem;
    }
  }

  @media (max-width: 991px) {
    .register-panel {
      display: block;
      grid-template-columns: 1fr;
    }

    .side-panel {
      display: none !important;
    }
  }
</style>
@endsection

@section('content')
<div class="register-wrapper d-flex align-items-center">
    <div class="container-xxl">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="register-panel">
                  <div class="side-panel d-none d-lg-flex flex-column">
                    <span class="panel-badge">🎯 Member Eksklusif</span>
                    <h2>Akses Promo & Penawaran</h2>
                    <p>Dapatkan diskon spesial, produk terbaik, dan pengiriman cepat khusus anggota.</p>
                    <div class="promo-chip">
                      <i class="bx bx-gift"></i> Diskon 20% + Gratis Ongkir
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
                    </ul>
                  </div>

                  <div class="register-card px-sm-6 px-0">
                    <div class="card-body p-6">
                        <div class="register-header">
                            <img src="{{ asset('assets/img/icons/logo.png') }}" alt="AF TWO SPORTS" />
                            <h1>AF TWO SPORTS</h1>
                            <p class="mt-2">Toko Perlengkapan Olahraga Online</p>
                        </div>

                        <h4 class="form-title">Buat Akun Baru</h4>
                        <p class="form-subtitle">Daftar sekarang dan dapatkan akses ke penawaran eksklusif</p>

                        @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 0.875rem; border: 1px solid rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.05);">
                            <i class="bx bx-x-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <form id="formAuthentication" method="POST" action="{{ url('auth/register') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input 
                                    type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    placeholder="Masukkan nama lengkap Anda"
                                    value="{{ old('name') }}" 
                                    autofocus 
                                />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <input 
                                    type="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    placeholder="masukkan@email.com"
                                    value="{{ old('email') }}" 
                                />
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input 
                                    type="tel" 
                                    class="form-control @error('phone') is-invalid @enderror" 
                                    id="phone" 
                                    name="phone" 
                                    placeholder="08XXXXXXXXXX"
                                    value="{{ old('phone') }}" 
                                />
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="admin_code" class="form-label">Kode Admin <span style="color: var(--text-muted);">(Opsional)</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('admin_code') is-invalid @enderror" 
                                    id="admin_code" 
                                    name="admin_code" 
                                    placeholder="Hanya untuk pendaftar admin"
                                    value="{{ old('admin_code') }}" 
                                />
                                <small>Isi kode admin jika ingin membuat akun admin. (Default: <strong>ADMIN123</strong>)</small>
                                @error('admin_code')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-password-toggle mb-4">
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
                                <small>Minimal 8 karakter</small>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-password-toggle mb-4">
                                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                                <div class="input-group input-group-merge">
                                    <input 
                                        type="password" 
                                        id="password_confirmation" 
                                        class="form-control" 
                                        name="password_confirmation" 
                                        placeholder="••••••••"
                                        aria-describedby="password_confirmation"
                                    />
                                    <span class="input-group-text cursor-pointer">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-6">
                                <div class="form-check">
                                    <input 
                                        class="form-check-input @error('terms') is-invalid @enderror" 
                                        type="checkbox" 
                                        id="terms-conditions" 
                                        name="terms" 
                                        value="1" 
                                    />
                                    <label class="form-check-label" for="terms-conditions">
                                        Saya setuju dengan 
                                        <a href="javascript:void(0);">kebijakan privasi & syarat ketentuan</a>
                                    </label>
                                </div>
                                @error('terms')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn btn-register d-grid w-100" type="submit">
                                <i class="bx bx-user-plus"></i> Daftar Sekarang
                            </button>
                        </form>

                        <div class="divider">
                            <div class="divider-text">atau</div>
                        </div>

                        <p class="text-center mb-0" style="font-size: 0.95rem;">
                            <span style="color: var(--text-muted); font-weight: 600;">Sudah punya akun?</span>
                            <a href="{{ route('login') }}" class="fw-bold" style="margin-left: 0.3rem;">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('page-script')
<script>
  (function(){
    document.querySelectorAll('.form-password-toggle').forEach(function(wrapper){
      var toggle = wrapper.querySelector('.input-group-text');
      var input = wrapper.querySelector('input');
      if(toggle && input){
        toggle.addEventListener('click', function(){
          if(input.type === 'password'){
            input.type = 'text';
            toggle.innerHTML = '<i class="bx bx-show"></i>';
          } else {
            input.type = 'password';
            toggle.innerHTML = '<i class="bx bx-hide"></i>';
          }
        });
      }
    });
  })();
</script>
@endsection