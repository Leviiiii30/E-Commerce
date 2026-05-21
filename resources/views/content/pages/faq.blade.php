@extends('layouts/contentNavbarLayout')

@section('title', 'FAQ - SportHub')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="fw-bold">FAQ</h4>
        <p class="mb-4">Selamat datang di halaman FAQ SportHub. Berikut pertanyaan yang sering diajukan tentang toko dan pengiriman.</p>
        <div class="card">
            <div class="card-body">
                <h5>Bagaimana cara membeli produk?</h5>
                <p>Pilih produk yang Anda inginkan lalu klik tombol <strong>Tambah ke Keranjang</strong> atau <strong>Lihat</strong> untuk detail produk.</p>

                <h5>Apa metode pengiriman yang tersedia?</h5>
                <p>Kami menyediakan pengiriman standar dan ekspres. Informasi lengkap ada di halaman <a href="{{ route('shipping') }}">Pengiriman</a>.</p>

                <h5>Bagaimana cara menghubungi kami?</h5>
                <p>Silakan kunjungi halaman <a href="{{ route('contact') }}">Hubungi Kami</a> untuk informasi kontak.</p>
            </div>
        </div>
    </div>
</div>
@endsection
