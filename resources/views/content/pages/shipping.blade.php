@extends('layouts/contentNavbarLayout')

@section('title', 'Pengiriman - SportHub')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="fw-bold">Informasi Pengiriman</h4>
        <p class="mb-4">Selamat datang di halaman Pengiriman SportHub. Lihat detail opsi pengiriman dan estimasi waktu sampai.</p>
        <div class="card">
            <div class="card-body">
                <h5>Opsi Pengiriman</h5>
                <ul>
                    <li>Standard: 3-5 hari kerja</li>
                    <li>Ekspres: 1-2 hari kerja</li>
                </ul>
                <h5>Biaya Pengiriman</h5>
                <p>Biaya dihitung berdasarkan lokasi dan berat produk saat checkout.</p>
            </div>
        </div>
    </div>
</div>
@endsection
