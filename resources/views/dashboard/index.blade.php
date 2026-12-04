@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    @include('partials.page-header', [
        'title' => 'Dashboard & Laporan Admin',
        'subtitle' => 'Pantauan stok, metode pembayaran, dan rekap transaksi kasir.',
    ])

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
            <div class="stat-value">{{ $totalProducts }} <span class="muted text-[14px] font-semibold">/ {{ $totalCategories }} kat</span></div>
        </div>
    </div>

    <div>
        <div class="card">
            <h3 class="card-title">Rekap Metode Pembayaran</h3>
            <table class="tbl">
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
            <h3 class="card-title">Stok Menipis (&le; 5)</h3>
            <table class="tbl">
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
        <h3 class="card-title">Laporan Transaksi Terbaru</h3>
        <table class="tbl">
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
@endsection
