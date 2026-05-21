@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
@endphp

<style>
    .navbar-brand-link {
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
    }
    
    .navbar-brand-link:hover {
        transform: translateY(-2px);
    }
    
    .navbar-brand-text {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        letter-spacing: -0.5px;
    }
    
    .navbar-search {
        position: relative;
    }
    
    .navbar-search-input {
        border-radius: 0.875rem;
        border: 2px solid rgba(148, 163, 184, 0.16);
        padding: 0.6rem 1.25rem 0.6rem 2.5rem !important;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.98);
        transition: all 0.3s ease;
    }
    
    .navbar-search-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }
    
    .navbar-search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
    }
    
    .nav-icon {
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .nav-icon:hover {
        transform: translateY(-3px);
        color: #2563eb;
    }
    
    .avatar-wrapper {
        display: inline-block;
        padding: 3px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(37,99,235,0.12), rgba(6,182,212,0.08));
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        overflow: hidden;
        position: relative;
    }

    .avatar-wrapper:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.12);
    }

    .user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        object-position: top center;
        display: block;
        border: 2px solid rgba(255,255,255,0.9);
    }

    .avatar-status {
        position: absolute;
        right: 2px;
        bottom: 2px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #10b981; /* green */
        border: 2px solid #fff;
        box-shadow: 0 2px 6px rgba(16,185,129,0.18);
    }
</style>

<!--  Brand demo (display only for navbar-full and hide on below xl) -->
@if(isset($navbarFull))
<div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
    <a href="{{url('/')}}" class="navbar-brand-link">
        <span class="app-brand-logo demo">@include('_partials.macros')</span>
        <span class="navbar-brand-text">{{config('variables.templateName')}}</span>
    </a>
</div>
@endif

<!-- ! Not required for layout-without-menu -->
@if(!isset($navbarHideToggle))
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
    <a class="nav-item nav-link px-0 me-xl-6 nav-icon" href="javascript:void(0)">
        <i class="icon-base bx bx-menu icon-md"></i>
    </a>
</div>
@endif

<div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">
    <ul class="navbar-nav flex-row align-items-center ms-auto gap-3">
        @auth
        @if(Auth::user()->role !== 'admin')
        <li class="nav-item lh-1">
            <a class="nav-link nav-icon" href="{{ route('cart.index') }}" title="Keranjang">
                <i class="bx bx-shopping-bag fs-5"></i>
            </a>
        </li>
        @endif
        @endauth
        
        @auth
        <!-- User Dropdown -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                <span class="avatar-wrapper position-relative">
                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('assets/img/avatars/1.png') }}" alt="User Avatar" class="user-avatar">
                    <span class="avatar-status"></span>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-header pb-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar-wrapper position-relative">
                            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('assets/img/avatars/1.png') }}" alt="User Avatar" class="user-avatar">
                            <span class="avatar-status"></span>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                            <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                        </div>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="@if(Auth::user()->role === 'admin'){{ route('admin.profile.show') }}@else{{ route('profile.show') }}@endif">
                        <i class="icon-base bx bx-user me-2"></i><span>Profil</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('shop.index') }}">
                        <i class="icon-base bx bx-store me-2"></i><span>Toko</span>
                    </a>
                </li>
                @if(Auth::user()->role !== 'admin')
                <li>
                    <a class="dropdown-item" href="{{ route('orders.index') }}">
                        <i class="icon-base bx bx-package me-2"></i><span>Pesanan Saya</span>
                    </a>
                </li>
                @endif
                @if(Auth::user()->role === 'admin')
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('dashboard-admin') }}">
                        <i class="icon-base bx bx-shield-quarter me-2"></i><span>Admin Panel</span>
                    </a>
                </li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('auth-logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="icon-base bx bx-power-off me-2"></i><span>Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </li>
        @else
        <li class="nav-item">
            <a class="btn btn-sm btn-outline-primary fw-bold" href="{{ route('login') }}">Masuk</a>
        </li>
        <li class="nav-item">
            <a class="btn btn-sm btn-primary fw-bold" href="{{ route('auth-register-basic') }}">Daftar</a>
        </li>
        @endauth
        <!--/ User -->
    </ul>
</div>