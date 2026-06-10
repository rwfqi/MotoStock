<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|max:10|unique:categories,code',
            'description' => 'nullable'
        ]); 

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
    public function edit(Category $category)
    {
        return view(
            'categories.edit',
            compact('category')
        );
    }
    public function update(
        Request $request,
        Category $category
    )
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|max:10|unique:categories,code,' . $category->id,
            'description' => 'nullable'
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }
    public function trash()
    {
        $categories = Category::onlyTrashed()
            ->latest()
            ->get();

        return view(
            'categories.trash',
            compact('categories')
        );
    }
    public function restore($id)
    {
        $category = Category::onlyTrashed()
            ->findOrFail($id);

        $category->restore();

        return redirect()
            ->route('categories.trash')
            ->with(
                'success',
                'Kategori berhasil dipulihkan.'
            );
    }
}