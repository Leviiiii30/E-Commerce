@extends('layouts/contentNavbarLayout')

@section('title', 'Profil Admin')

@section('content')
<style>
    .admin-profile-card {
        border: none;
        overflow: hidden;
        border-radius: 2rem;
        box-shadow: 0 35px 95px rgba(15, 23, 42, 0.18);
        background: #ffffff;
    }
    .admin-profile-card::before {
        content: '';
        position: absolute;
        top: 20px;
        right: 24px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(37, 99, 235, 0.12);
        filter: blur(32px);
        z-index: 0;
    }
    .admin-profile-sidebar {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        color: #fff;
        min-height: 100%;
    }
    .admin-profile-sidebar::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: -20px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
    }
    .admin-profile-sidebar h4,
    .admin-profile-sidebar p {
        color: rgba(255, 255, 255, 0.95);
        position: relative;
        z-index: 1;
    }
    .admin-profile-sidebar .admin-badge {
        background: rgba(255,255,255,0.16);
        color: #fff;
        border-radius: 999px;
        padding: 0.45rem 0.95rem;
        font-size: 0.82rem;
    }
    .admin-profile-info-card {
        border-radius: 1.4rem;
        border: none;
        box-shadow: 0 20px 52px rgba(15, 23, 42, 0.08);
        background: #f7fbff;
    }
    .admin-profile-label {
        color: #64748b;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .admin-profile-badge {
        background: rgba(37, 99, 235, 0.18);
        color: #fff;
        padding: 0.5rem 0.95rem;
        border-radius: 999px;
        font-weight: 700;
    }
    .admin-profile-value {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }
    .admin-profile-metric {
        background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
        border-radius: 1.25rem;
        padding: 1.2rem 1.15rem;
        border: 1px solid rgba(148, 163, 184, 0.12);
    }
    .admin-profile-metric h6 {
        margin-bottom: 0.65rem;
        font-weight: 800;
        color: #0f172a;
    }
    .admin-action-group .btn {
        min-width: 150px;
    }
    .admin-profile-card .card-body {
        position: relative;
        z-index: 1;
    }
</style>

<div class="card overflow-hidden admin-profile-card position-relative">
    <div class="row g-0">
        <div class="col-lg-4 admin-profile-sidebar p-4 d-flex flex-column justify-content-between">
            <div>
                <h4 class="text-white mb-2">Profil Admin</h4>
                <p class="text-white-75">Kelola akun admin dengan cepat dan pastikan semua data tersinkron.</p>
            </div>
            <div class="d-flex flex-column gap-3 admin-action-group">
                <a href="{{ route('admin.profile.edit') }}" class="btn btn-light btn-sm">Edit Profil</a>
                <a href="{{ route('dashboard-admin') }}" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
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
                        <h5 class="mb-1">{{ $user->name }} <span class="badge bg-primary ms-2">Admin</span></h5>
                        <p class="text-muted mb-1"><i class="bx bx-envelope me-2"></i>{{ $user->email }}</p>
                        <p class="text-muted mb-1"><i class="bx bx-phone me-2"></i>{{ $user->phone ?? 'Tidak tersedia' }}</p>
                        <p class="text-muted mb-0"><i class="bx bx-map me-2"></i>{{ $user->address ?? 'Tidak tersedia' }}</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="admin-profile-metric">
                            <h6>Status Email</h6>
                            <p class="admin-profile-value">{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="admin-profile-metric">
                            <h6>Terakhir Diperbarui</h6>
                            <p class="admin-profile-value">{{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 admin-profile-info-card">
                    <div class="card-body p-4">
                        <h6 class="mb-3">Detail Akun</h6>
                        <div class="row">
                            <div class="col-sm-6 mb-4">
                                <span class="admin-profile-label">Bergabung sejak</span>
                                <div class="admin-profile-value">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</div>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <span class="admin-profile-label">Role</span>
                                <div class="admin-profile-value">{{ ucfirst($user->role) }}</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mb-3">
                                <span class="admin-profile-label">Status Email</span>
                                <div class="admin-profile-value">{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}</div>
                                @if(!$user->email_verified_at)
                                    <div class="mt-3 d-flex gap-2">
                                        <form action="{{ route('verification.send') }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-light">Kirim ulang verifikasi email</button>
                                        </form>
                                        <form action="{{ route('verification.manual') }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-light">Verifikasi manual</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <span class="admin-profile-label">Status Akun</span>
                                <div class="badge admin-profile-badge mt-1">Administrator</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
