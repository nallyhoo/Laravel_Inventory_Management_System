<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary Stats
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $lowStockProducts = Product::where('stock', '<', 10)->get();

        // Chart 1: Stock by Category
        $stockByCategory = Product::selectRaw('categories.name as category, SUM(products.stock) as total_stock')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->get();

        // Chart 2: Recent Transactions (Last 7 Days)
        $recentTransactions = \App\Models\StockTransaction::selectRaw('DATE(created_at) as date, type, SUM(quantity) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact('totalProducts', 'totalStock', 'lowStockProducts', 'stockByCategory', 'recentTransactions'));
    }
}
