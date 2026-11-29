<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - SiTOKO</title>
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
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:13px; color:#475569;">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2 style="margin:0 0 4px; font-size:20px;">Manajemen Produk</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Atur daftar produk, harga jual, dan stok inventaris toko.</p>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="two-col">
            <section class="card">
                <h3>Tambah Produk</h3>
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="category_id">Kategori</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="name">Nama Produk</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ice Tea" required>
                    </div>
                    <div class="field">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" id="price" name="price" min="0" value="{{ old('price', 0) }}" required>
                    </div>
                    <div class="field">
                        <label for="stock">Stok Awal</label>
                        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', 0) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:10px;">Simpan Produk</button>
                </form>
            </section>

            <section class="card">
                <h3>Daftar Produk ({{ $products->count() }})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td><span class="cat-pill">{{ $product->category->name ?? '-' }}</span></td>
                                <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if ($product->stock <= 0)
                                        <span class="stock-out">Habis (0)</span>
                                    @elseif ($product->stock <= 5)
                                        <span class="stock-low">{{ $product->stock }} pcs</span>
                                    @else
                                        <span class="stock-ok">{{ $product->stock }} pcs</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-soft">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="muted" style="text-align:center; padding:24px;">Belum ada produk ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>