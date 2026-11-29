<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran - SiTOKO</title>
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
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:13px; color:#475569;">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2 style="margin:0 0 4px; font-size:20px;">Metode Pembayaran</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Kelola opsi pembayaran yang muncul di layar kasir saat checkout.</p>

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
                <h3>Tambah Metode Pembayaran</h3>
                <form action="{{ route('payment-methods.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="name">Nama Metode</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Tunai / QRIS" required>
                    </div>
                    <div class="field">
                        <label for="code">Kode</label>
                        <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="Contoh: CASH / QRIS" required>
                    </div>
                    <label class="check-row">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        <span>Aktif digunakan di kasir</span>
                    </label>
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:10px;">Simpan Metode</button>
                </form>
            </section>

            <section class="card">
                <h3>Daftar Metode Pembayaran ({{ $paymentMethods->count() }})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Status</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentMethods as $method)
                            <tr>
                                <td><strong>{{ $method->name }}</strong></td>
                                <td><span class="code-badge">{{ $method->code }}</span></td>
                                <td>
                                    @if ($method->is_active)
                                        <span class="status-on">Aktif</span>
                                    @else
                                        <span class="status-off">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('payment-methods.edit', $method) }}" class="btn btn-soft">Edit</a>
                                        <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" class="inline" onsubmit="return confirm('Hapus metode ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted" style="text-align:center; padding:24px;">Belum ada metode pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>