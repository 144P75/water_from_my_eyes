<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('category_name','asc')->get();

        $query = Product::with('category','stock');

        // search
        if ($request->search) {
            $query->where('p_name','like','%'.$request->search.'%');
        }

        // filter category
        if ($request->category_id) {
            $query->where('category_id',$request->category_id);
        }

        $products = $query->paginate(10);
        $customers = DB::table('customers')->get();

        return view('sale',compact('products','categories','customers'));
    }
    //  public function customerList()
    // {
    //     $customers = DB::table('customers')->get();

    //     return response()->json($customers);
    // }
}