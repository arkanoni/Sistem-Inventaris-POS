<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function buildFilteredQuery(Request $request)
    {
        $query = Transaction::with(['user', 'paymentMethod', 'items.product'])
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('payment_method_id')) {
            $query->where('payment_method_id', $request->payment_method_id);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $transactions = $this->buildFilteredQuery($request)->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_revenue' => $transactions->sum('total_amount'),
            'average_transaction' => $transactions->count() > 0
                ? $transactions->avg('total_amount')
                : 0,
        ];

        $cashiers = User::where('role', 'pegawai')->orderBy('name')->get();
        $paymentMethods = PaymentMethod::orderBy('name')->get();

        return view('reports.index', compact(
            'transactions',
            'summary',
            'cashiers',
            'paymentMethods'
        ));
    }

    public function exportExcel(Request $request)
    {
        $transactions = $this->buildFilteredQuery($request)->get();
        $filename = 'laporan-transaksi-sitoko-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter & kolom dengan rapi
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No Invoice',
                'Tanggal & Waktu',
                'Kasir',
                'Pelanggan',
                'Metode Pembayaran',
                'Detail Item',
                'Total (Rp)',
            ], ';');

            foreach ($transactions as $trx) {
                $itemsText = $trx->items->map(function ($item) {
                    $name = $item->product->name ?? 'Produk';
                    return "{$name} ({$item->qty}x)";
                })->implode(', ');

                fputcsv($file, [
                    $trx->invoice_number,
                    $trx->created_at->format('d/m/Y H:i'),
                    $trx->user->name ?? '-',
                    $trx->customer_name ?? 'Umum',
                    $trx->paymentMethod->name ?? '-',
                    $itemsText,
                    $trx->total_amount,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $transactions = $this->buildFilteredQuery($request)->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_revenue' => $transactions->sum('total_amount'),
        ];

        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'cashier' => $request->filled('user_id')
                ? optional(User::find($request->user_id))->name
                : 'Semua Kasir',
            'payment_method' => $request->filled('payment_method_id')
                ? optional(PaymentMethod::find($request->payment_method_id))->name
                : 'Semua Metode',
        ];

        return view('reports.pdf', compact('transactions', 'summary', 'filters'));
    }
}
