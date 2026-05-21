@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Produk')

@section('content')
<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $product->price) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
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
                        <label class="form-label">Gambar (opsional)</label>
                        <input type="file" name="image" class="form-control">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="" class="mt-2" style="max-width:150px;">
                        @endif
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
