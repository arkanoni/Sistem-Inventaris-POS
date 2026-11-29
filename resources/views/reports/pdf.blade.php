<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; color: #0f172a; margin: 28px; font-size: 13px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
        h1 { margin: 0 0 4px; font-size: 20px; }
        .meta { color: #475569; font-size: 12px; line-height: 1.5; }
        .summary { display: flex; gap: 24px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 9px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; }
        .no-print { margin-bottom: 16px; }
        .btn { background: #2563eb; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        @media print { .no-print { display: none; } body { margin: 12px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button class="btn" onclick="window.print()">Simpan sebagai PDF / Cetak</button>
    </div>

    <div class="header">
        <div>
            <h1>SiTOKO — Laporan Transaksi Penjualan</h1>
            <div class="meta">
                Periode:
                <strong>{{ $filters['start_date'] ?: 'Awal' }}</strong> s.d.
                <strong>{{ $filters['end_date'] ?: 'Sekarang' }}</strong><br>
                Kasir: <strong>{{ $filters['cashier'] }}</strong> |
                Metode: <strong>{{ $filters['payment_method'] }}</strong>
            </div>
        </div>
        <div class="meta" style="text-align:right;">
            Dicetak pada:<br>
            <strong>{{ now()->format('d/m/Y H:i') }}</strong>
        </div>
    </div>

    <div class="summary">
        <div>Total Transaksi: <strong>{{ number_format($summary['total_transactions'], 0, ',', '.') }} trx</strong></div>
        <div>Total Pendapatan: <strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th>Item</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $index => $trx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $trx->invoice_number }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->customer_name ?? 'Umum' }}</td>
                    <td>{{ $trx->paymentMethod->name ?? '-' }}</td>
                    <td>
                        @foreach ($trx->items as $detail)
                            <div>{{ $detail->product->name ?? 'Produk' }} ({{ $detail->qty }}x)</div>
                        @endforeach
                    </td>
                    <td><strong>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:18px;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>