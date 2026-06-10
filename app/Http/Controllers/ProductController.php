<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view(
            'products.index',
            compact('products')
        );
    }

    public function create()
    {
        $categories = Category::all();

        return view(
            'products.create',
            compact('categories')
        );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required',

            'category_id' => 'required',

            'price' => 'required|numeric',

            'stock' => 'required|numeric',

            'minimum_stock' => 'required|numeric'

        ]);

        $category = Category::findOrFail(
            $validated['category_id']
        );

        $lastProduct = Product::where(
            'category_id',
            $validated['category_id']
        )
        ->orderByDesc('id')
        ->first();

        if ($lastProduct) {

            $parts = explode(
            '-',
            $lastProduct->product_code
        );

        $lastNumber = isset($parts[1])
            ? (int) $parts[1]
            : 0;

            $nextNumber = $lastNumber + 1;

        } else {

            $nextNumber = 1;

        }

        $validated['product_code'] =
            $category->code .
            '-' .
            str_pad(
                $nextNumber,
                3,
                '0',
                STR_PAD_LEFT
            );

        Product::create($validated);
        
        ActivityLogger::log(
            'Tambah Barang',
             $request->name
        );

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil ditambahkan.'
            );
    }
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'products.edit',
            compact('product', 'categories')
        );
    }
    public function update(
        Request $request,
        Product $product
    )
    {
        $validated = $request->validate([

            'product_code' =>
                'required|unique:products,product_code,' . $product->id,

            'name' => 'required',

            'category_id' => 'required',

            'price' => 'required|numeric',

            'minimum_stock' => 'required|numeric'

        ]);

        $product->update($validated);

        ActivityLogger::log(
            'Update Barang',
             $request->name
        );

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil diperbarui.'
            );
    }
    public function destroy(Product $product)
    {
        $product->delete();

        ActivityLogger::log(
            'Hapus Barang',
            $product->name
        );

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Barang berhasil dihapus.'
            );
    }
}