<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->mode ?? 'list';

        $categories = Category::orderBy('category_name', 'asc')->get();

        $query = Product::with('category');

        // filter category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // search
        if ($request->search) {
            $query->where('p_name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();

        $totalItems = Stock::sum('quantity_remaining');

        $lowStock = Stock::where('quantity_remaining', '<', 50)
            ->where('quantity_remaining', '>', 0)
            ->groupBy('product_id')
            ->select('product_id')
            ->get()
            ->count();

        $outOfStock = Stock::where('quantity_remaining', 0)
            ->groupBy('product_id')
            ->select('product_id')
            ->get()
            ->count();

        $expiringSoon = Stock::whereBetween('exp_date', [now(), now()->addDays(7)])
            ->where('quantity_remaining', '>', 0)
            ->count();

        return view('inventory', compact(
            'products',
            'categories',
            'mode',
            'totalItems',
            'lowStock',
            'outOfStock',
            'expiringSoon'
        ));
    }

     public function inventorydetail() {
        return view('invendetail');
    }
}
