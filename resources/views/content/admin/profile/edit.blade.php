@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Profil Admin')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="card-title mb-0">Edit Profil Admin</h4>
            <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <label class="form-label d-block">Avatar</label>
                        <img id="adminAvatarPreview" src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('assets/img/avatars/1.png') }}" alt="avatar" class="rounded-circle shadow-sm mb-2" style="width:140px;height:140px;object-fit:cover;object-position:top center;">
                        <input type="file" name="avatar" class="form-control" id="adminAvatarInput">
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ubah Password (opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengganti">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.profile.show') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('adminAvatarInput').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = function(ev){
        document.getElementById('adminAvatarPreview').src = ev.target.result;
    }
    reader.readAsDataURL(file);
});
</script>
@endsection
