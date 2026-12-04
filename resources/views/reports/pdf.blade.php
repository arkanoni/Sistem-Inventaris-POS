@extends('layouts.app')

@section('title', 'Laporan Transaksi')
@section('body-class', 'm-7 text-[13px] leading-[1.45] text-ink print:m-3')

@section('body')
    <div class="mb-4 print:hidden">
        <button type="button" id="btn-print" class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-md bg-brand px-3.5 py-2 text-[13px] font-semibold text-white">Simpan sebagai PDF / Cetak</button>
    </div>

    <div class="mb-4 flex items-start justify-between border-b-2 border-ink pb-3">
        <div>
            <h1 class="mb-1 text-[20px] font-bold">SiTOKO — Laporan Transaksi Penjualan</h1>
            <div class="text-[12px] leading-normal text-[#475569]">
                Periode:
                Periode:
                <strong>{{ $filters['start_date'] ?: 'Awal' }}</strong> s.d.
                <strong>{{ $filters['end_date'] ?: 'Sekarang' }}</strong><br>
                Kasir: <strong>{{ $filters['cashier'] }}</strong> |
                Metode: <strong>{{ $filters['payment_method'] }}</strong>
            </div>
        </div>
        <div class="text-right text-[12px] leading-normal text-[#475569]">
            Dicetak pada:<br>
            <strong>{{ now()->format('d/m/Y H:i') }}</strong>
        </div>
    </div>

    <div class="mb-[18px] flex gap-6 rounded-lg border border-[#cbd5e1] bg-[#f8fafc] px-4 py-3">
        <div>Total Transaksi: <strong>{{ number_format($summary['total_transactions'], 0, ',', '.') }} trx</strong></div>
        <div>Total Pendapatan: <strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div>
    </div>

    <table class="tbl-print">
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
                    <td colspan="8" class="p-[18px] text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
    <script type="module">
        // Buka dialog cetak otomatis saat halaman selesai dimuat
        $(window).on('load', function () {
            window.print();
        });

        $('#btn-print').on('click', function () {
            window.print();
        });
    </script>
@endpush
