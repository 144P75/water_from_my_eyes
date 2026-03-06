<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'p_name' => 'required',
            'category_id' => 'required',
            'p_price' => 'required|numeric',
            'p_size' => 'required|integer',
            'barcode' => 'nullable'
        ]);

        Product::create([
            'p_name' => $request->p_name,
            'category_id' => $request->category_id,
            'p_price' => $request->p_price,
            'p_size' => $request->p_size,
            'barcode' => $request->barcode,
        ]);

        return redirect()->route('inventory')
            ->with('success', 'Product added!');
    }

    public function index(Request $request)
    {
        $mode = $request->get('mode', 'list');
        $categoryId = $request->get('category_id');

        $query = Product::with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('inventory', compact('products', 'categories', 'mode', 'categoryId'));
    }
}
