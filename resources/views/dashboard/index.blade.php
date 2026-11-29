<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('payment-methods.index') }}">Metode Pembayaran</a>
            <a href="{{ route('employees.index') }}">Karyawan Kasir</a>
            <a href="{{ route('reports.index') }}">Laporan</a>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:13px; color:#475569;">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2 style="margin:0 0 4px; font-size:20px;">Dashboard & Laporan Admin</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Pantauan stok, metode pembayaran, dan rekap transaksi kasir.</p>

        <div class="stats-grid">
            <div class="card">
                <div class="stat-label">Omzet Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="card">
                <div class="stat-label">Total Omzet</div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTransactions }}</div>
            </div>
            <div class="card">
                <div class="stat-label">Produk / Kategori</div>
                <div class="stat-value">{{ $totalProducts }} <span class="muted" style="font-size:14px; font-weight:600;">/ {{ $totalCategories }} kat</span></div>
            </div>
        </div>

        <div class="two-col">
            <div class="card">
                <h3>Rekap Metode Pembayaran</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th>Jumlah Trx</th>
                            <th>Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paymentSummary as $method)
                            <tr>
                                <td><strong>{{ $method->name }}</strong> <span class="muted">({{ $method->code }})</span></td>
                                <td>{{ $method->transactions_count }}</td>
                                <td>Rp {{ number_format((int) ($method->transactions_sum_total_amount ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="muted">Belum ada metode pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Stok Menipis (&le; 5)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $item)
                            <tr>
                                <td><strong>{{ $item->name }}</strong></td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td><span class="badge-warn">{{ $item->stock }} tersisa</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="muted">Semua stok produk masih aman (&gt; 5).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3>Laporan Transaksi Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Item</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        <tr>
                            <td>
                                <strong>{{ $trx->invoice_number }}</strong><br>
                                <span class="muted">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td>{{ $trx->user->name ?? '-' }}</td>
                            <td>{{ $trx->customer_name ?? 'Umum' }}</td>
                            <td>{{ $trx->paymentMethod->name ?? '-' }}</td>
                            <td>
                                @foreach ($trx->items as $detail)
                                    <div>{{ $detail->product->name ?? 'Produk' }} &times; {{ $detail->qty }}</div>
                                @endforeach
                            </td>
                            <td><strong>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Belum ada transaksi yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>