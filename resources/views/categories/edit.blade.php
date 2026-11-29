<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}" class="active">Kategori</a>
            <a href="{{ route('products.index') }}">Produk</a>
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
        <a href="{{ route('categories.index') }}" class="btn btn-soft">← Kembali ke Kategori</a>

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
            <h2 style="margin:0 0 14px; font-size:18px;">Edit Kategori</h2>
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                </div>
                <div class="field">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="padding:10px 18px;">Simpan Perubahan</button>
            </form>
        </section>
    </main>
</body>
</html>