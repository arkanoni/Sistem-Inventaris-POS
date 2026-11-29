<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyawan Kasir - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('payment-methods.index') }}">Metode Pembayaran</a>
            <a href="{{ route('employees.index') }}" class="active">Karyawan Kasir</a>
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
        <h2 style="margin:0 0 4px; font-size:20px;">Manajemen Karyawan Kasir</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Buat akun login terpisah untuk tiap pegawai kasir agar riwayat transaksi tercatat per orang.</p>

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
                <h3>Tambah Akun Kasir</h3>
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="name">Nama Karyawan</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina (Kasir Pagi)" required>
                    </div>
                    <div class="field">
                        <label for="email">Email Login</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="rina@toko.test" required>
                    </div>
                    <div class="field">
                        <label for="password">Password Awal</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                    <label class="check-row">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        <span>Akun aktif</span>
                    </label>
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:10px;">Buat Akun Kasir</button>
                </form>
            </section>

            <section class="card">
                <h3>Daftar Karyawan Kasir ({{ $employees->count() }})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama & Email</th>
                            <th>Transaksi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td>
                                    <strong>{{ $employee->name }}</strong><br>
                                    <span class="muted">{{ $employee->email }}</span>
                                </td>
                                <td><strong>{{ $employee->transactions_count }}</strong> trx</td>
                                <td>
                                    @if ($employee->is_active)
                                        <span class="status-on">Aktif</span>
                                    @else
                                        <span class="status-off">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('employees.toggle', $employee) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-soft" style="padding:5px 10px; font-size:12px;">
                                            {{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('employees.password', $employee) }}" method="POST" class="reset-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="password" name="password" placeholder="Password baru" required>
                                        <button type="submit" class="btn btn-soft" style="padding:5px 9px; font-size:12px;">Reset</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted" style="text-align:center; padding:24px;">Belum ada akun karyawan kasir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>