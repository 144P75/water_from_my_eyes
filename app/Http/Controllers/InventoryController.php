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

        $query = Product::query();
        $mode = $request->mode ?? 'list';
        

        $categories = Category::orderBy('category_name', 'asc')->get();

        $products = Product::with('category')
            ->when($request->category_id, function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->get();

        $totalItems = Stock::sum('quantity_remaining');

        $lowStock = Stock::where('quantity_remaining','<',50)
                    ->where('quantity_remaining','>',0)
                    ->count();

        $outOfStock = Stock::where('quantity_remaining',0)->count();

        $expiringSoon = Stock::whereDate('exp_date','<=',now()->addDays(7))->count();

        
        if ($request->search) {
            $query->where('p_name', 'like', '%' . $request->search . '%');
        }
        $products = $query->get();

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

}
