@php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
@endphp

<style>
    /* Enhanced Sidebar Styling */
    #layout-menu {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
        border-right: 1px solid rgba(148, 163, 184, 0.12) !important;
        box-shadow: 2px 0 12px rgba(15, 23, 42, 0.06) !important;
    }

    #layout-menu .app-brand {
        padding: 1.25rem 1rem !important;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border-radius: 0 0 1rem 0;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
    }

    #layout-menu .app-brand-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    #layout-menu .app-brand-logo {
        width: 40px !important;
        height: 40px !important;
        border-radius: 8px !important;
        background: rgba(255, 255, 255, 0.15) !important;
        padding: 4px !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    #layout-menu .app-brand-text {
        color: white !important;
        font-size: 1.1rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.3px;
    }

    #layout-menu .menu-divider {
        margin: 0.75rem 0 !important;
        border-color: rgba(148, 163, 184, 0.15) !important;
    }

    #layout-menu .menu-inner {
        padding: 0.5rem 0.5rem !important;
    }

    #layout-menu .menu-item {
        margin-bottom: 0.25rem !important;
    }

    #layout-menu .menu-link {
        padding: 0.75rem 1rem !important;
        border-radius: 0.75rem !important;
        color: #1f2937 !important;
        font-weight: 600 !important;
        font-size: 0.95rem !important;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative;
        overflow: hidden;
        background: transparent !important;
    }

    #layout-menu .menu-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 3px;
        height: 100%;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        border-radius: 0 3px 3px 0;
        transform: scaleY(0);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    #layout-menu .menu-link:hover {
        background: rgba(59, 130, 246, 0.12) !important;
        color: #1d4ed8 !important;
        padding-left: 1.25rem !important;
    }

    #layout-menu .menu-link:hover::before {
        transform: scaleY(1);
    }

    #layout-menu .menu-item.active > .menu-link {
        background: rgba(59, 130, 246, 0.14) !important;
        color: #1e40af !important;
        box-shadow: inset 2px 0 0 rgba(59, 130, 246, 0.4);
    }

    #layout-menu .menu-item.active > .menu-link::before {
        transform: scaleY(1);
    }

    #layout-menu .menu-icon {
        font-size: 1.25rem !important;
        color: inherit !important;
    }

    #layout-menu .menu-header-text {
        color: #475569 !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.8px !important;
        margin: 1rem 1rem 0.5rem 1rem !important;
    }

    #layout-menu .menu-sub {
        padding-left: 0.5rem !important;
        margin-top: 0.25rem !important;
    }

    #layout-menu .menu-sub .menu-item > .menu-link {
        padding-left: 2.5rem !important;
        font-weight: 500 !important;
        font-size: 0.9rem !important;
        color: #334155 !important;
        background: transparent !important;
    }

    #layout-menu .menu-sub .menu-item.active > .menu-link {
        background: rgba(59, 130, 246, 0.18) !important;
        color: #1e40af !important;
    }

    #layout-menu .menu-sub .menu-item > .menu-link:hover {
        background: rgba(37, 99, 235, 0.1) !important;
        color: #2563eb !important;
    }

    #layout-menu .menu-toggle::after {
        border-color: currentColor !important;
    }

    #layout-menu .menu-item.open > .menu-link {
        background: rgba(59, 130, 246, 0.1) !important;
        color: #1d4ed8 !important;
    }

    /* Scrollbar styling */
    #layout-menu .menu-inner::-webkit-scrollbar {
        width: 6px;
    }

    #layout-menu .menu-inner::-webkit-scrollbar-track {
        background: transparent;
    }

    #layout-menu .menu-inner::-webkit-scrollbar-thumb {
        background: rgba(37, 99, 235, 0.2);
        border-radius: 3px;
    }

    #layout-menu .menu-inner::-webkit-scrollbar-thumb:hover {
        background: rgba(37, 99, 235, 0.4);
    }

    /* Badge styling */
    #layout-menu .badge {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%) !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        font-weight: 700;
        padding: 0.4rem 0.75rem !important;
        border-radius: 999px !important;
    }

    /* Responsive adjustments */
    @media (max-width: 1199px) {
        #layout-menu .app-brand-text {
            font-size: 0.95rem !important;
        }

        #layout-menu .menu-link {
            font-size: 0.9rem !important;
        }
    }
</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <!-- ! Hide app brand if navbar-full -->
    <div class="app-brand demo">
        <a href="{{url('/')}}" class="app-brand-link">
            <img src="{{ asset('assets/img/icons/logo.png') }}" alt="{{config('variables.templateName')}}" class="app-brand-logo demo" style="width: 32px; height: 32px; border-radius: 6px;">
            <span class="app-brand-text demo menu-text fw-bold ms-2">{{config('variables.templateName')}}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="icon-base bx bx-chevron-left icon-sm d-flex align-items-center justify-content-center"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @foreach ($menuData[0]->menu as $menu)

        {{-- adding active and open class if child is active --}}

        {{-- menu headers --}}
        @if (isset($menu->menuHeader))
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
        </li>
        @else

        @if(Auth::check() && Auth::user()->role === 'admin' && isset($menu->route) && $menu->route === 'profile.show')
            @continue
        @endif

        {{-- active menu method --}}
        @php
        $activeClass = null;
        $currentRouteName = Route::currentRouteName();

        if ($currentRouteName === $menu->slug) {
        $activeClass = 'active';
        }
        elseif ($currentRouteName === 'shop.index' && request()->filled('category') && $menu->slug === 'categories') {
        $activeClass = 'active open';
        }
        elseif (isset($menu->submenu)) {
        if (gettype($menu->slug) === 'array') {
        foreach($menu->slug as $slug){
        if (str_contains($currentRouteName,$slug) and strpos($currentRouteName,$slug) === 0) {
        $activeClass = 'active open';
        }
        }
        }
        else{
        if (str_contains($currentRouteName,$menu->slug) and strpos($currentRouteName,$menu->slug) === 0) {
        $activeClass = 'active open';
        }
        }
        }
        @endphp

        {{-- main menu --}}
        <li class="menu-item {{$activeClass}}">
            <a href="{{ isset($menu->route) ? route($menu->route) : (isset($menu->url) ? url($menu->url) : 'javascript:void(0);') }}" class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
                @isset($menu->icon)
                <i class="{{ $menu->icon }}"></i>
                @endisset
                <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
                @isset($menu->badge)
                <div class="badge rounded-pill bg-{{ $menu->badge[0] }} text-uppercase ms-auto">{{ $menu->badge[1] }}</div>
                @endisset
            </a>

            {{-- submenu --}}
            @isset($menu->submenu)
            @include('layouts.sections.menu.submenu',['menu' => $menu->submenu])
            @endisset
        </li>
        @endif
        @endforeach

        @if(Auth::check() && Auth::user()->role === 'admin')
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Admin</span>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin') ? 'active open' : '' }}">
            <a href="{{ route('dashboard-admin') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-shield-quarter"></i>
                <div>Dashboard Admin</div>
            </a>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'admin.profile.show' ? 'active open' : '' }}">
            <a href="{{ route('admin.profile.show') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-user"></i>
                <div>Profil Admin</div>
            </a>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'admin.products.index' || Route::currentRouteName() === 'admin.products.create' || Route::currentRouteName() === 'admin.products.edit' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-store"></i>
                <div>Produk</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ Route::currentRouteName() === 'admin.products.index' ? 'active' : '' }}">
                    <a href="{{ route('admin.products.index') }}" class="menu-link">
                        <i class="menu-icon icon-base bx bx-list-ul"></i>
                        <div>Daftar Produk</div>
                    </a>
                </li>
                <li class="menu-item {{ Route::currentRouteName() === 'admin.products.create' ? 'active' : '' }}">
                    <a href="{{ route('admin.products.create') }}" class="menu-link">
                        <i class="menu-icon icon-base bx bx-plus-circle"></i>
                        <div>Tambah Produk</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'admin.orders.index' ? 'active open' : '' }}">
            <a href="{{ route('admin.orders.index') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-receipt"></i>
                <div>Daftar Pesanan</div>
            </a>
        </li>
        @endif

        @if(Auth::check() && Auth::user()->role === 'seller')
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Seller</span>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'seller.products.index' || Route::currentRouteName() === 'seller.products.create' || Route::currentRouteName() === 'seller.products.edit' ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-store"></i>
                <div>Produk Saya</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ Route::currentRouteName() === 'seller.products.index' ? 'active' : '' }}">
                    <a href="{{ route('seller.products.index') }}" class="menu-link">Daftar Produk</a>
                </li>
                <li class="menu-item {{ Route::currentRouteName() === 'seller.products.create' ? 'active' : '' }}">
                    <a href="{{ route('seller.products.create') }}" class="menu-link">Tambah Produk</a>
                </li>
            </ul>
        </li>
        @endif
    </ul>

</aside>
