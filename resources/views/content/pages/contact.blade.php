@extends('layouts/contentNavbarLayout')

@section('title', 'Hubungi Kami - AF TWO SPORTS')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="row g-0">
                <div class="col-xl-6 bg-primary bg-opacity-10 p-5 d-flex flex-column justify-content-center">
                    <span class="badge bg-primary bg-opacity-15 text-white mb-3" style="background-color: rgba(13, 110, 253, 0.15);">Hubungi Kami</span>
                    <h1 class="display-6 fw-bold">Hubungi Tim Support AF TWO Sports</h1>
                    <p class="text-muted fs-5">Kami siap membantu segala kebutuhan Anda mulai dari pesanan, produk, hingga dukungan teknis. Dapatkan jawaban cepat dan layanan personal dari tim kami.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="mailto:nuraisahsiregar889@gmail.com" class="btn btn-primary btn-lg">Kirim Email</a>
                        <a href="https://wa.me/6281260181715" target="_blank" rel="noreferrer" class="btn btn-outline-primary btn-lg">Chat WhatsApp</a>
                    </div>
                </div>
                <div class="col-xl-6 p-4 p-xl-5">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                                <div class="mb-3 text-primary" style="font-size: 1.8rem;">📞</div>
                                <h5 class="fw-semibold mb-2">Call Center</h5>
                                <p class="text-muted mb-1">+62 812 6018 1715</p>
                                <p class="text-muted mb-0">Senin - Jumat, 08:00 - 18:00 WIB</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                                <div class="mb-3 text-success" style="font-size: 1.8rem;">💬</div>
                                <h5 class="fw-semibold mb-2">WhatsApp</h5>
                                <p class="text-muted mb-1">+62 812 6018 1715</p>
                                <p class="text-muted mb-0">Live chat langsung dengan tim support.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                                <div class="mb-3 text-warning" style="font-size: 1.8rem;">📧</div>
                                <h5 class="fw-semibold mb-2">Email</h5>
                                <p class="text-muted mb-0">nuraisahsiregar889@gmail.com</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                                <div class="mb-3 text-info" style="font-size: 1.8rem;">📍</div>
                                <h5 class="fw-semibold mb-2">Kantor Pusat</h5>
                                <p class="text-muted mb-0">Jalan Lintas Simpang Bukit, Lasi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3" style="font-size: 1.65rem;">📩</div>
                        <div>
                            <h5 class="fw-semibold mb-1">Admin Support</h5>
                            <p class="text-muted mb-0">Customer Service</p>
                        </div>
                    </div>
                    <p class="text-muted mb-4">Bantuan umum, info produk, dan pertanyaan pesanan.</p>
                    <ul class="list-unstyled mb-4 text-muted">
                        <li>Email: <a href="mailto:nuraisahsiregar889@gmail.com" class="text-decoration-none">nuraisahsiregar889@gmail.com</a></li>
                        <li>WA: <a href="https://wa.me/6281260181715" target="_blank" rel="noreferrer" class="text-decoration-none">+62 812 6018 1715</a></li>
                    </ul>
                    <a href="https://wa.me/6281260181715" target="_blank" rel="noreferrer" class="btn btn-outline-primary">Chat Sekarang</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3" style="font-size: 1.65rem;">🛒</div>
                        <div>
                            <h5 class="fw-semibold mb-1">Admin Penjualan</h5>
                            <p class="text-muted mb-0">Sales</p>
                        </div>
                    </div>
                    <p class="text-muted mb-4">Pesanan, ketersediaan produk, dan penawaran khusus.</p>
                    <ul class="list-unstyled mb-4 text-muted">
                        <li>Email: <a href="mailto:mcfaiz05@gmail.com" class="text-decoration-none">mcfaiz05@gmail.com</a></li>
                        <li>WA: <a href="https://wa.me/6282163875886" target="_blank" rel="noreferrer" class="text-decoration-none">+62 821 6387 5886</a></li>
                    </ul>
                    <a href="https://wa.me/6282163875886" target="_blank" rel="noreferrer" class="btn btn-outline-success">Chat Sekarang</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3" style="font-size: 1.65rem;">🔧</div>
                        <div>
                            <h5 class="fw-semibold mb-1">Admin Teknis</h5>
                            <p class="text-muted mb-0">Technical Support</p>
                        </div>
                    </div>
                    <p class="text-muted mb-4">Bantuan teknis dan dukungan sistemal.</p>
                    <ul class="list-unstyled mb-4 text-muted">
                        <li>Email: <a href="mailto:mayathidup723@gmail.com" class="text-decoration-none">mayathidup723@gmail.com</a></li>
                        <li>WA: <a href="https://wa.me/6287711412870" target="_blank" rel="noreferrer" class="text-decoration-none">+62 877 1141 2870</a></li>
                    </ul>
                    <a href="https://wa.me/6287711412870" target="_blank" rel="noreferrer" class="btn btn-outline-warning text-dark">Chat Sekarang</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-info bg-opacity-10 text-info p-3" style="font-size: 1.65rem;">🧑‍💼</div>
                        <div>
                            <h5 class="fw-semibold mb-1">Admin Operasional</h5>
                            <p class="text-muted mb-0">Operations</p>
                        </div>
                    </div>
                    <p class="text-muted mb-4">Koordinasi operasional dan logistik layanan.</p>
                    <ul class="list-unstyled mb-4 text-muted">
                        <li>Email: <a href="mailto:ahmadaliramlan278@gmail.com" class="text-decoration-none">ahmadaliramlan278@gmail.com</a></li>
                        <li>WA: <a href="https://wa.me/6282180987229" target="_blank" rel="noreferrer" class="text-decoration-none">+62 821 8098 7229</a></li>
                    </ul>
                    <a href="https://wa.me/6282180987229" target="_blank" rel="noreferrer" class="btn btn-outline-info">Chat Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card rounded-4 border-0 shadow-sm h-100 p-4">
            <h5 class="fw-semibold mb-4">Kirim Pesan Cepat</h5>
            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-4" placeholder="Nama Anda" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-4" placeholder="nama@contoh.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subjek</label>
                    <input type="text" name="subject" class="form-control form-control-lg rounded-4" placeholder="Contoh: Pertanyaan Pesanan" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Pesan</label>
                    <textarea name="message" class="form-control form-control-lg rounded-4" rows="5" placeholder="Tuliskan pertanyaan atau permintaan Anda..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-4">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection
