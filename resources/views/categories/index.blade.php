<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - SiTOKO</title>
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
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:13px; color:#475569;">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2 style="margin:0 0 4px; font-size:20px;">Manajemen Kategori</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Kelompokkan produk agar katalog kasir mudah difilter.</p>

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
                <h3>Tambah Kategori</h3>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="name">Nama Kategori</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Minuman" required>
                    </div>
                    <div class="field">
                        <label for="description">Deskripsi (Opsional)</label>
                        <textarea id="description" name="description" rows="3" placeholder="Catatan singkat kategori...">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:10px;">Simpan Kategori</button>
                </form>
            </section>

            <section class="card">
                <h3>Daftar Kategori ({{ $categories->count() }})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td class="muted">{{ $category->description ?: '-' }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-soft">Edit</a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="muted" style="text-align:center; padding:24px;">Belum ada kategori ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>