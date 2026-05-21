@extends('layouts/contentNavbarLayout')

@section('title', 'Admin - Edit Produk')

@section('content')
<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" step="0.01" value="{{ old('price', $product->price) }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-control @error('category') is-invalid @enderror">
                            <option value="">Pilih kategori</option>
                            <option value="Futsal" {{ old('category', $product->category) === 'Futsal' ? 'selected' : '' }}>Futsal</option>
                            <option value="Sepak Bola" {{ old('category', $product->category) === 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                            <option value="Voli" {{ old('category', $product->category) === 'Voli' ? 'selected' : '' }}>Voli</option>
                            <option value="Badminton" {{ old('category', $product->category) === 'Badminton' ? 'selected' : '' }}>Badminton</option>
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Produk (opsional)</label>
                        <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror" multiple>
                        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        @if(\Illuminate\Support\Facades\Schema::hasTable('product_images') && $product->images->count())
                        <div class="form-text text-muted mb-2">Tarik gambar untuk mengubah urutan. Klik "Set Primary" untuk memilih gambar utama.</div>
                        <div class="mt-3" id="productImagesList" style="display:flex;gap:12px;flex-wrap:wrap;">
                            @foreach($product->images as $img)
                            <div class="card" draggable="true" style="width:150px;text-align:center;padding:6px;cursor:grab;" data-image-id="{{ $img->id }}">
                                <img src="{{ asset('storage/' . $img->path) }}" alt="" style="max-width:100%;height:100px;object-fit:cover;">
                                <div class="mt-2">
                                    @if($img->is_primary)
                                    <span class="badge bg-primary">Primary</span>
                                    @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary set-primary-btn" data-image-id="{{ $img->id }}">Set Primary</button>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-danger text-white delete-image-btn" data-image-id="{{ $img->id }}">Hapus</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = '{{ csrf_token() }}';
    const productId = '{{ $product->id }}';
    const list = document.getElementById('productImagesList');

    if (!list) return;

    list.addEventListener('click', function (event) {
        const deleteBtn = event.target.closest('.delete-image-btn');
        if (deleteBtn) {
            if (!confirm('Yakin ingin menghapus gambar ini?')) return;
            const id = deleteBtn.getAttribute('data-image-id');
            fetch('/admin/products/' + productId + '/images/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    const el = list.querySelector('[data-image-id="' + id + '"]');
                    if (el) el.remove();
                } else {
                    alert('Gagal menghapus gambar');
                }
            }).catch(() => alert('Gagal menghapus gambar'));
            return;
        }

        const primaryBtn = event.target.closest('.set-primary-btn');
        if (primaryBtn) {
            const id = primaryBtn.getAttribute('data-image-id');
            fetch('/admin/products/' + productId + '/images/' + id + '/primary', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Gagal mengatur primary');
                }
            }).catch(() => alert('Gagal mengatur primary'));
        }
    });

    let dragged = null;

    list.addEventListener('dragstart', function (event) {
        const item = event.target.closest('[data-image-id]');
        if (!item) return;
        dragged = item;
        item.classList.add('opacity-50');
        event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragend', function (event) {
        const item = event.target.closest('[data-image-id]');
        if (!item) return;
        item.classList.remove('opacity-50');
        dragged = null;
    });

    list.addEventListener('dragover', function (event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'move';
    });

    list.addEventListener('drop', function (event) {
        event.preventDefault();
        const target = event.target.closest('[data-image-id]');
        if (!dragged || !target || dragged === target) return;

        list.insertBefore(dragged, target);

        const order = Array.from(list.querySelectorAll('[data-image-id]')).map(node => Number(node.getAttribute('data-image-id')));
        fetch('/admin/products/' + productId + '/images/order', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order })
        }).then(r => r.json()).then(data => {
            if (!data.success) alert('Gagal menyimpan urutan');
        }).catch(() => alert('Gagal menyimpan urutan'));
    });
});
</script>

@endsection
