<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoryController extends Controller
{
    public function inventoryDrop()
    {
        $categories = Category::all();
        return view('inventory', compact('categories'));
    }

    public function inventoryFirst()
    {
        $categories = Category::all();
        return view('first_inventory', compact('categories'));
    }

}
