<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with([
            'product',
            'user'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'stock-ins.index',
            compact('stockIns')
        );
    }

    public function create(Request $request)
    {
        $products = Product::all();

        $selectedProduct =
            $request->product;

        return view(
            'stock-ins.create',
            compact(
                'products',
                'selectedProduct'
            )
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|numeric|min:1',
            'description' => 'nullable'
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        StockIn::create([

            'transaction_code' =>
                'IN-' . now()->format('YmdHis'),

            'product_id' =>
                $request->product_id,

            'quantity' =>
                $request->quantity,

            'description' =>
                $request->description,

            'user_id' =>
                Auth::id(),

            'transaction_date' =>
                now()->toDateString()

        ]);

        $product->increment(
            'stock',
            $request->quantity
        );

        ActivityLogger::log(

            'Barang Masuk',

            $product->name .
            ' sebanyak ' .
            $request->quantity .
            ' unit'

        );

        return redirect()
            ->route('stock-ins.index')
            ->with(
                'success',
                'Transaksi barang masuk berhasil disimpan.'
            );
    }
}