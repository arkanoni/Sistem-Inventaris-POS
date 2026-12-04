@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-soft">← Kembali ke Produk</a>

    @include('partials.alerts')

    <section class="card">
        <h2 class="mb-3.5 text-[18px] font-bold">Edit Produk</h2>
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="category_id" class="form-label">Kategori</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            <div class="field">
                <label for="price" class="form-label">Harga (Rp)</label>
                <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price) }}" class="form-control" required>
            </div>
            <div class="field">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock) }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary px-[18px] py-2.5">Simpan Perubahan</button>
        </form>
    </section>
@endsection
