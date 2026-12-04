@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    @include('partials.page-header', [
        'title' => 'Laporan Penjualan & Transaksi',
        'subtitle' => 'Filter riwayat transaksi berdasarkan tanggal, kasir, atau metode pembayaran lalu ekspor ke Excel / PDF.',
    ])

    <section class="card">
        <form action="{{ route('reports.index') }}" method="GET">
            <div>
                <div class="field">
                    <label for="start_date" class="form-label">Dari Tanggal</label>
                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                </div>
                <div class="field">
                    <label for="end_date" class="form-label">Sampai Tanggal</label>
                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                </div>
                <div class="field">
                    <label for="user_id" class="form-label">Kasir</label>
                    <select id="user_id" name="user_id" class="form-control">
                        <option value="">-- Semua Kasir --</option>
                        @foreach ($cashiers as $cashier)
                            <option value="{{ $cashier->id }}" @selected(request('user_id') == $cashier->id)>
                                {{ $cashier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="payment_method_id" class="form-label">Metode Pembayaran</label>
                    <select id="payment_method_id" name="payment_method_id" class="form-control">
                        <option value="">-- Semua Metode --</option>
                        @foreach ($paymentMethods as $method)
                            <option value="{{ $method->id }}" @selected(request('payment_method_id') == $method->id)>
                                {{ $method->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-soft">Reset</a>
                </div>

                <div class="flex flex-wrap gap-2">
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
            <div>{{ number_format($summary['total_transactions'], 0, ',', '.') }} trx</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pendapatan</div>
            <div>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Rata-rata Per Transaksi</div>
            <div>Rp {{ number_format($summary['average_transaction'], 0, ',', '.') }}</div>
        </div>
    </section>

    <section class="card">
        <h3 class="card-title">Rincian Transaksi ({{ $transactions->count() }})</h3>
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
                        <td colspan="6" class="muted p-6 text-center">Tidak ada transaksi yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
