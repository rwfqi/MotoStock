<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with([
            'product',
            'user'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'stock-outs.index',
            compact('stockOuts')
        );
    }

    public function create()
    {
        $products = Product::where(
            'status',
            'available'
        )->orderBy('name')->get();

        return view(
            'stock-outs.create',
            compact('products')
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

        if ($request->quantity > $product->stock)
        {
            return back()
                ->withErrors([
                    'quantity' =>
                        'Jumlah keluar melebihi stok tersedia.'
                ])
                ->withInput();
        }

        StockOut::create([

            'transaction_code' =>
                'OUT-' . now()->format('YmdHis'),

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

        $product->decrement(
            'stock',
            $request->quantity
        );

        ActivityLogger::log(

            'Barang Keluar',

            $product->name .
            ' sebanyak ' .
            $request->quantity .
            ' unit'

        );

        return redirect()
            ->route('stock-outs.index')
            ->with(
                'success',
                'Transaksi barang keluar berhasil disimpan.'
            );
    }
}