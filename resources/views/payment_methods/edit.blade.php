<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Metode Pembayaran - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('payment-methods.index') }}" class="active">Metode Pembayaran</a>
            <a href="{{ route('employees.index') }}">Karyawan Kasir</a>
            <a href="{{ route('reports.index') }}">Laporan</a>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </header>

    <main class="container">
        <a href="{{ route('payment-methods.index') }}" class="btn btn-soft">← Kembali ke Metode Pembayaran</a>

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
            <h2 style="margin:0 0 14px; font-size:18px;">Edit Metode Pembayaran</h2>
            <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="name">Nama Metode</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" required>
                </div>
                <div class="field">
                    <label for="code">Kode</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $paymentMethod->code) }}" required>
                </div>
                <label class="check-row">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $paymentMethod->is_active))>
                    <span>Aktif digunakan di kasir</span>
                </label>
                <button type="submit" class="btn btn-primary" style="padding:10px 18px;">Simpan Perubahan</button>
            </form>
        </section>
    </main>
</body>
</html>