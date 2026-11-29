<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('payment-methods.index') }}">Metode Pembayaran</a>
            <a href="{{ route('employees.index') }}">Karyawan Kasir</a>
            <a href="{{ route('reports.index') }}" class="active">Laporan</a>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:13px; color:#475569;">Admin: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2 style="margin:0 0 4px; font-size:20px;">Laporan Penjualan & Transaksi</h2>
        <p style="margin:0; color:#64748b; font-size:14px;">Filter riwayat transaksi berdasarkan tanggal, kasir, atau metode pembayaran lalu ekspor ke Excel / PDF.</p>

        <section class="card">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="filter-grid">
                    <div class="field">
                        <label for="start_date">Dari Tanggal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div class="field">
                        <label for="end_date">Sampai Tanggal</label>
                        <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">
                    </div>
                    <div class="field">
                        <label for="user_id">Kasir</label>
                        <select id="user_id" name="user_id">
                            <option value="">-- Semua Kasir --</option>
                            @foreach ($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" @selected(request('user_id') == $cashier->id)>
                                    {{ $cashier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="payment_method_id">Metode Pembayaran</label>
                        <select id="payment_method_id" name="payment_method_id">
                            <option value="">-- Semua Metode --</option>
                            @foreach ($paymentMethods as $method)
                                <option value="{{ $method->id }}" @selected(request('payment_method_id') == $method->id)>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-actions">
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-soft">Reset</a>
                    </div>

                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="{{ route('reports.export.excel', request()->query()) }}" class="btn btn-excel">
                            Export Excel (.csv)
                        </a>
                        <a href="{{ route('reports.export.pdf', request()->query()) }}" target="_blank" class="btn btn-pdf">
                            Export PDF / Cetak
                        </a>
                    </div>
                </div>
            </form>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Jumlah Transaksi</div>
                <div class="stat-val">{{ number_format($summary['total_transactions'], 0, ',', '.') }} trx</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-val">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata Per Transaksi</div>
                <div class="stat-val">Rp {{ number_format($summary['average_transaction'], 0, ',', '.') }}</div>
            </div>
        </section>

        <section class="card">
            <h3 style="margin:0 0 14px; font-size:16px;">Rincian Transaksi ({{ $transactions->count() }})</h3>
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
                            <td colspan="6" class="muted" style="text-align:center; padding:24px;">Tidak ada transaksi yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>