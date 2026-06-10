<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;

class DashboardController extends Controller
{
   public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalStockIn = StockIn::sum('quantity');

        $totalStockOut = StockOut::sum('quantity');

        $totalUsers = User::count();

        $totalTransactions =
            StockIn::count() + StockOut::count();

        $lowStockItems = Product::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->get();

        $recentTransactions = collect();

        $stockIns = StockIn::with('product')
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($item) {

            return [
                'code' => $item->transaction_code,
                'type' => 'Masuk',
                'product' => $item->product->name,
                'quantity' => $item->quantity,
                'date' => $item->transaction_date,
            ];
        });

        $stockOuts = StockOut::with('product')
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($item) {

            return [
                'code' => $item->transaction_code,
                'type' => 'Keluar',
                'product' => $item->product->name,
                'quantity' => $item->quantity,
                'date' => $item->transaction_date,
            ];
        });

        $recentTransactions = $stockIns
        ->merge($stockOuts)
        ->sortByDesc('date')
        ->take(5);

        $topProducts = Product::orderByDesc('stock')
        ->orderByDesc('stock')
        ->take(5)
        ->get();

        $lowStockProducts = Product::with('category')
        ->orderBy('stock')
        ->take(5)
        ->get();

        $months = [];
        $monthlyStockIn = [];
        $monthlyStockOut = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $months[] = $date->format('M');

            $monthlyStockIn[] = StockIn::whereYear(
                'transaction_date',
                $date->year
            )
            ->whereMonth(
                'transaction_date',
                $date->month
            )
            ->sum('quantity');

            $monthlyStockOut[] = StockOut::whereYear(
                'transaction_date',
                $date->year
            )
            ->whereMonth(
                'transaction_date',
                $date->month
            )
            ->sum('quantity');
        }

        $activities = collect();

        $stockInActivities = StockIn::with('product')
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($item) {

            return [
                'message' =>
                    'Barang masuk: ' .
                    $item->product->name .
                    ' (' .
                    $item->quantity .
                    ' unit)',

                'date' =>
                    $item->created_at,

                'type' =>
                    'success'
            ];
        });
        
        $stockOutActivities = StockOut::with('product')
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($item) {

            return [
                'message' =>
                    'Barang keluar: ' .
                    $item->product->name .
                    ' (' .
                    $item->quantity .
                    ' unit)',

                'date' =>
                    $item->created_at,

                'type' =>
                    'danger'
            ];
        });

        $activities = ActivityLog::latest()
        ->take(8)
        ->get();

        return view(
            'dashboard',
            compact(
                'totalProducts',
                'totalCategories',
                'totalStockIn',
                'totalStockOut',
                'totalTransactions',
                'lowStockItems',
                'recentTransactions',
                'topProducts',
                'lowStockProducts',
                'months',
                'monthlyStockIn',
                'monthlyStockOut',
                'activities',
                'totalUsers'
            )
            
        );
    }
}