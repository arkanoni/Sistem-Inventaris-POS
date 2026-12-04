@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    @include('partials.page-header', [
        'title' => 'Manajemen Produk',
        'subtitle' => 'Atur daftar produk, harga jual, dan stok inventaris toko.',
    ])

    @include('partials.alerts')

    <div>
        <section class="card">
            <h3 class="card-title">Tambah Produk</h3>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ice Tea" class="form-control" required>
                </div>
                <div class="field">
                    <label for="price" class="form-label">Harga (Rp)</label>
                    <input type="number" id="price" name="price" min="0" value="{{ old('price', 0) }}" class="form-control" required>
                </div>
                <div class="field">
                    <label for="stock" class="form-label">Stok Awal</label>
                    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', 0) }}" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-full p-2.5">Simpan Produk</button>
            </form>
        </section>

        <section class="card">
            <h3 class="card-title">Daftar Produk ({{ $products->count() }})</h3>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="w-[150px]">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td><span>{{ $product->category->name ?? '-' }}</span></td>
                            <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                            <td>
                                @if ($product->stock <= 0)
                                    <span>Habis (0)</span>
                                @else
                                    <span>{{ $product->stock }} pcs</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-soft">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" data-confirm="Hapus produk ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted p-6 text-center">Belum ada produk ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
