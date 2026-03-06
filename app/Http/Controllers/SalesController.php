<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class SalesController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::orderBy('category_name','asc')->get();

        return view('sale', compact('products','categories'));
    }
}
