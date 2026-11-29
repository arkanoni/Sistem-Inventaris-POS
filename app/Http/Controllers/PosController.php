<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('name')
            ->get();

        $recentTransactions = Transaction::with(['user', 'paymentMethod', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        return view('pos.index', compact(
            'products',
            'categories',
            'paymentMethods',
            'recentTransactions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'paid_amount' => ['required', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $aggregatedQty = [];
        foreach ($validated['items'] as $row) {
            $productId = (int) $row['product_id'];
            $qty = (int) $row['qty'];
            $aggregatedQty[$productId] = ($aggregatedQty[$productId] ?? 0) + $qty;
        }

        $transaction = DB::transaction(function () use ($request, $validated, $aggregatedQty) {
            $products = Product::whereIn('id', array_keys($aggregatedQty))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0;
            $linesToInsert = [];

            foreach ($aggregatedQty as $productId => $qty) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak ditemukan.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup (tersedia: {$product->stock}, diminta: {$qty}).",
                    ]);
                }

                $price = (int) $product->price;
                $subtotal = $price * $qty;
                $totalAmount += $subtotal;

                $linesToInsert[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $paidAmount = (int) $validated['paid_amount'];
            if ($paidAmount < $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Jumlah bayar kurang dari total belanja (Rp ' . number_format($totalAmount, 0, ',', '.') . ').',
                ]);
            }

            $changeAmount = $paidAmount - $totalAmount;
            $invoiceNumber = 'INV-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $trx = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()->id,
                'payment_method_id' => (int) $validated['payment_method_id'],
                'customer_name' => $validated['customer_name'] ?: 'Umum',
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
            ]);

            foreach ($linesToInsert as $line) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id' => $line['product']->id,
                    'qty' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('stock', $line['qty']);
            }

            return $trx;
        });

        return redirect()
            ->route('pos.index')
            ->with('success', 'Transaksi ' . $transaction->invoice_number . ' berhasil! Kembalian: Rp ' . number_format($transaction->change_amount, 0, ',', '.'));
    }
}
