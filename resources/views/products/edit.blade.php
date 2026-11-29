<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('products.index') }}" class="active">Produk</a>
            <a href="{{ route('payment-methods.index') }}">Metode Pembayaran</a>
            <a href="{{ route('employees.index') }}">Karyawan Kasir</a>
            <a href="{{ route('reports.index') }}">Laporan</a>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </header>

    <main class="container">
        <a href="{{ route('products.index') }}" class="btn btn-soft">← Kembali ke Produk</a>

        @if ($errors->any())
            <div class="alert-err">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card">
            <h2 style="margin:0 0 14px; font-size:18px;">Edit Produk</h2>
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="name">Nama Produk</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="field">
                    <label for="stock">Stok</label>
                    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>
                </div>
                <button type="submit" class="btn btn-primary" style="padding:10px 18px;">Simpan Perubahan</button>
            </form>
        </section>
    </main>
</body>
</html>