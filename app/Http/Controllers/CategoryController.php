<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function inventoryDrop(Request $request)
{
    $categories = Category::all();
    $mode = $request->mode ?? 'list';

    return view('inventory', compact('categories', 'mode'));
}
}
