@extends('layouts/contentNavbarLayout')

@section('title', 'Verifikasi Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8">
        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-5">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="text-center mb-4">
                    <h3 class="fw-bold">Verifikasi Email</h3>
                    <p class="text-muted">Kami telah mengirim link verifikasi ke alamat email Anda. Silakan buka email dan klik tautan untuk menyelesaikan verifikasi.</p>
                </div>

                @if(session('verification_link'))
                    <div class="alert alert-info">
                        <p class="mb-1">Verifikasi manual tersedia karena email gagal dikirim.</p>
                        <a href="{{ session('verification_link') }}" class="text-decoration-underline">Klik di sini untuk verifikasi sekarang</a>
                    </div>
                @endif

                <div class="d-grid gap-3">
                    <form action="{{ route('verification.send') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">Kirim ulang email verifikasi</button>
                    </form>

                    @if(!Auth::user()->hasVerifiedEmail())
                        <form action="{{ route('verification.manual') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-lg">Verifikasi manual</button>
                        </form>
                    @endif

                    @php
                        $dashboardRoute = Auth::user()->role === 'admin' ? 'dashboard-admin' : 'dashboard-buyer';
                    @endphp
                    <a href="{{ route($dashboardRoute) }}" class="btn btn-outline-secondary btn-lg">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
