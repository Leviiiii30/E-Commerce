@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Profil')

@section('content')
<div class="card" style="border-radius:1rem;overflow:hidden;">
    <style>
        .profile-card-header { padding:1.5rem 1.75rem; background: linear-gradient(90deg,#06b6d4 0%,#2563eb 100%); color:#fff; }
        .profile-card-header h4{ margin:0; font-weight:800; font-size:1.25rem; }
        .profile-card-header .subtitle { opacity:0.92; font-size:0.95rem; margin-top:0.35rem; max-width: 420px; line-height:1.6; }
        .profile-card-body { padding:1.75rem; background: #f8fbff; }
        .profile-card-section { margin-bottom:1.5rem; padding:1.25rem; border-radius:1rem; background:#ffffff; box-shadow:0 4px 20px rgba(15,23,42,0.05); }
        .form-label { font-weight:700; color:#0f172a; letter-spacing:0.02em; }
        .form-text { color:#475569; font-size:0.92rem; margin-top:0.25rem; }
        .modern-input { border-radius:1rem; padding:0.92rem 1rem; border:1px solid #d1e3f8; background:#ffffff; color:#111827; transition:box-shadow .18s,transform .12s;border-width:1.5px; }
        .modern-input:focus { box-shadow: 0 12px 30px rgba(37,99,235,0.14); transform: translateY(-1px); outline: none; border-color: #93c5fd; }
        .form-control::placeholder { color:#94a3b8; opacity:1; }
        .btn-modern { background: linear-gradient(90deg,#06b6d4 0%,#2563eb 100%); color:#fff; border:none; border-radius:0.9rem; padding:0.78rem 1.4rem; box-shadow:0 12px 30px rgba(37,99,235,0.18); font-weight:700; }
        .btn-modern-outline { background: transparent; border:1px solid #cbd5e1; color:#334155; border-radius:0.9rem; padding:0.78rem 1.2rem; }
        .btn-modern-outline-white { background: rgba(255,255,255,0.16); border-color: rgba(255,255,255,0.55); color: #ffffff; }
        .btn-modern-outline-white:hover { background: rgba(255,255,255,0.24); }
        .avatar-preview { width:140px;height:140px;border-radius:50%;object-fit:cover;object-position:center; box-shadow: 0 18px 35px rgba(15,23,42,0.12); transition: transform .18s; }
        .avatar-preview:hover { transform: translateY(-3px); }
        .mb-3 > .form-label + .form-text { margin-top:0.35rem; }
        @media (max-width:768px){ .profile-card-body{padding:1rem} }
    </style>

    <div class="profile-card-header d-flex align-items-center justify-content-between">
        <div>
            <h4>Edit Profil</h4>
            <div style="opacity:0.9; font-size:0.9rem; margin-top:4px;">Perbarui informasi akun dan avatar Anda</div>
        </div>
        <div>
            <a href="{{ route('profile.show') }}" class="btn-modern-outline btn-modern-outline-white">Kembali</a>
        </div>
    </div>
    <div class="profile-card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="profile-card-section">
                <div class="row">
                <div class="col-md-4 text-center">
                        <div class="mb-3">
                        <label class="form-label d-block">Avatar</label>
                        <img id="avatarPreview" src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('assets/img/avatars/1.png') }}" alt="avatar" class="avatar-preview mb-2">
                        <div class="mt-2">
                            <input type="file" name="avatar" class="form-control modern-input" id="avatarInput">
                        </div>
                        </div>
                </div>

                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control modern-input" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" required>
                        <div class="form-text">Nama yang akan ditampilkan pada profil Anda.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control modern-input" value="{{ old('email', $user->email) }}" placeholder="contoh@domain.com" required>
                        <div class="form-text">Alamat email digunakan untuk login dan notifikasi.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control modern-input" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxx">
                        <div class="form-text">Nomor telepon akan memudahkan kami menghubungi Anda.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control modern-input" style="min-height:110px;" placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                        <div class="form-text">Alamat lengkap untuk kebutuhan pengiriman dan profil.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ubah Password (opsional)</label>
                        <input type="password" name="password" class="form-control modern-input" placeholder="Biarkan kosong jika tidak ingin mengganti">
                        <div class="form-text">Isi hanya jika ingin mengubah kata sandi.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control modern-input" placeholder="Ulangi kata sandi baru">
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-modern" type="submit">Simpan</button>
                        <a href="{{ route('profile.show') }}" class="btn btn-modern-outline">Batal</a>
                    </div>
                </div>
            </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('avatarInput').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = function(ev){
        document.getElementById('avatarPreview').src = ev.target.result;
    }
    reader.readAsDataURL(file);
});
</script>
@endsection
