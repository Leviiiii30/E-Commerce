@extends('layouts/contentNavbarLayout')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-card {
        border: none;
        overflow: hidden;
        border-radius: 2rem;
        box-shadow: 0 35px 90px rgba(15, 23, 42, 0.12);
        background: #ffffff;
    }
    .profile-card::before {
        content: '';
        position: absolute;
        top: 12px;
        right: 12px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(45, 212, 191, 0.16);
        filter: blur(32px);
        z-index: 0;
    }
    .profile-sidebar {
        position: relative;
        background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
        color: #fff;
        min-height: 100%;
    }
    .profile-sidebar::after {
        content: '';
        position: absolute;
        bottom: -18px;
        left: -18px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
    }
    .profile-sidebar h4,
    .profile-sidebar p {
        color: rgba(255, 255, 255, 0.95);
        position: relative;
        z-index: 1;
    }
    .profile-sidebar .badge-soft {
        background: rgba(255,255,255,0.18);
        color: #fff;
        border-radius: 999px;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }
    .profile-info-card {
        border-radius: 1.4rem;
        border: none;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.06);
        background: #f8fbff;
    }
    .profile-field-label {
        color: #64748b;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .profile-badge-light {
        background: rgba(37, 99, 235, 0.16);
        color: #2563eb;
        font-weight: 700;
        padding: 0.5rem 0.85rem;
        border-radius: 999px;
    }
    .profile-value {
        font-size: 1.02rem;
        font-weight: 700;
        color: #0f172a;
    }
    .profile-stat {
        background: linear-gradient(145deg, #ffffff 0%, #e1efff 100%);
        border-radius: 1.35rem;
        padding: 1.25rem;
        border: 1px solid rgba(148, 163, 184, 0.12);
    }
    .profile-stat h6 {
        margin-bottom: 0.65rem;
        font-weight: 800;
        color: #0f172a;
    }
    .profile-action-group .btn {
        min-width: 150px;
    }
    .profile-action-group .btn-outline-light {
        color: #fff;
        border-color: rgba(255,255,255,0.35);
    }
    .profile-action-group .btn-outline-light:hover {
        background: rgba(255,255,255,0.12);
    }
    .profile-card .card-body {
        position: relative;
        z-index: 1;
    }
</style>

<div class="card overflow-hidden profile-card position-relative">
    <div class="row g-0">
        <div class="col-lg-4 profile-sidebar p-4 d-flex flex-column justify-content-between">
            <div>
                <h4 class="text-white mb-3">Halo, {{ explode(' ', trim($user->name))[0] ?? $user->name }}</h4>
                <p class="text-white-75">Selamat datang di halaman profil Anda. Semua data akun tersimpan dengan aman dan bisa diubah kapan saja.</p>
            </div>
            <div class="d-flex flex-column gap-3 profile-action-group">
                <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">Edit Profil</a>
                <a href="{{ route('dashboard-buyer') }}" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if(session('verification_link'))
                <div class="alert alert-info">
                    Verifikasi email gagal dikirim. Klik tautan berikut untuk verifikasi langsung:
                    <a href="{{ session('verification_link') }}" class="fw-bold ms-1">Verifikasi akun sekarang</a>
                </div>
                @endif

                <div class="d-flex flex-column flex-md-row align-items-center gap-4 mb-4">
                    <div class="text-center">
                        @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="avatar" class="rounded-circle shadow" style="width:150px;height:150px;object-fit:cover;object-position:top center;border:4px solid #fff;">
                        @else
                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="avatar" class="rounded-circle shadow" style="width:150px;height:150px;object-fit:cover;object-position:top center;border:4px solid #fff;">
                        @endif
                    </div>
                    <div>
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <p class="text-muted mb-1"><i class="bx bx-envelope me-2"></i>{{ $user->email }}</p>
                        <p class="text-muted mb-0"><i class="bx bx-calendar me-2"></i>Bergabung sejak {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="profile-stat">
                            <h6>Telepon</h6>
                            <p class="profile-value">{{ $user->phone ?? 'Belum diisi' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="profile-stat">
                            <h6>Alamat</h6>
                            <p class="profile-value">{{ $user->address ?? 'Belum diisi' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 profile-info-card">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-sm-6 mb-4">
                                <span class="profile-field-label">Role</span>
                                <div class="profile-value">{{ ucfirst($user->role) }}</div>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <span class="profile-field-label">Status Email</span>
                                <div class="profile-value">{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}</div>
                                @if(!$user->email_verified_at)
                                    <div class="mt-3 d-flex gap-2">
                                        <form action="{{ route('verification.send') }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Kirim ulang verifikasi email</button>
                                        </form>
                                        <form action="{{ route('verification.manual') }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Verifikasi manual</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            <div class="col-sm-6 mb-4">
                                <span class="profile-field-label">Bergabung sejak</span>
                                <div class="profile-value">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</div>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <span class="profile-field-label">Terakhir diperbarui</span>
                                <div class="profile-value">{{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
