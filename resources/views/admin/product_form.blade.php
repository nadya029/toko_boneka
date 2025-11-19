@extends('layouts.app')

@section('content')
<style>
    .admin-layout { display:flex; gap:18px; padding:20px; }
    .main { flex:1; }
    .form-card { background:#fff; padding:16px; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.03); }
</style>

<div class="admin-layout container">
    @include('admin.partials.sidebar')

    <div class="main">
        <h3>{{ $product ? 'Edit Produk' : 'Tambah Produk' }}</h3>
        <div class="form-card">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $product ? route('admin.products.update', ['id' => $product['id']]) : route('admin.products.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $product['title'] ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product['price'] ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar (path)</label>
                    <input type="text" name="image" class="form-control" value="{{ old('image', $product['image'] ?? '') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $product['description'] ?? '') }}</textarea>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="sale" id="sale" class="form-check-input" {{ old('sale', $product['sale'] ?? false) ? 'checked' : '' }}>
                    <label for="sale" class="form-check-label">On Sale</label>
                </div>
                <div style="display:flex; gap:8px;">
                    <button class="btn btn-success" type="submit">Simpan</button>
                    <a href="{{ route('admin.products') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
     </div>
 </div>
 
 @endsection
