<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $totalTransactions = Transaction::count();
        $totalRevenue = (int) Transaction::sum('total_amount');
        $todayRevenue = (int) Transaction::whereDate('created_at', today())->sum('total_amount');

        $paymentSummary = PaymentMethod::withCount('transactions')
            ->withSum('transactions', 'total_amount')
            ->orderBy('name')
            ->get();

        $transactions = Transaction::with(['user', 'paymentMethod', 'items.product'])
            ->latest()
            ->take(15)
            ->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalProducts',
            'lowStockProducts',
            'totalTransactions',
            'totalRevenue',
            'todayRevenue',
            'paymentSummary',
            'transactions'
        ));
    }
}
