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

        $query = Product::with('category', 'stocks');

        //filter category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // search
        if ($request->search) {
            $query->where('p_name', 'like', '%' . $request->search . '%')
                    ->orWhere('barcode', $request->search);
        }


        $allProducts = $query->get();

        if ($request->stock_status) {
            $products = $allProducts->filter(function ($product) use ($request) {
                $totalStock = $product->stocks->sum('quantity_remaining');

                switch ($request->stock_status) {
                    case 'low_stock':
                        return $totalStock > 0 && $totalStock <= 20;

                    case 'out_stock':
                        return $totalStock == 0;

                    case 'in_stock':
                        return $totalStock != 0;


                    default:
                        return $totalStock >= 0;
                }
            });
        } else {
            $products = $allProducts;
        }

        // Calculate statistics
        $totalItems = Stock::sum('quantity_remaining');

        $lowStock = Product::with('stocks')->get()->filter(function ($product) {
            $total = $product->stocks->sum('quantity_remaining');
            return $total > 0 && $total <= 20;
        })->count();

        $outOfStock = Product::with('stocks')->get()->filter(function ($product) {
            return $product->stocks->sum('quantity_remaining') == 0;
        })->count();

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


    public function view_detail($id)
    {
        $mode = 'detail';
        $categories = Category::all();
        $product = Product::with([
            'category',
            'stocks' => function ($query) {
                $query->orderBy('exp_date', 'asc');
            },
            'stocks.purchaseDetail.purchaseOrder.supplier'
        ])->findOrFail($id);

        return view('inventory', compact( 'product', 'mode', 'categories'));
    }
}



//$products = $query->get();

        // $totalItems = Stock::sum('quantity_remaining');

        // $lowStock = Stock::where('quantity_remaining', '<', 50)
        //     ->where('quantity_remaining', '>', 0)
        //     ->groupBy('product_id')
        //     ->select('product_id')
        //     ->get()
        //     ->count();

        // $outOfStock = Stock::where('quantity_remaining', 0)
        //     ->groupBy('product_id')
        //     ->select('product_id')
        //     ->get()
        //     ->count();

        // $expiringSoon = Stock::whereBetween('exp_date', [now(), now()->addDays(7)])
        //     ->where('quantity_remaining', '>', 0)
        //     ->count();

        // return view(
        //     'inventory',
        //     compact(
        //         'products',
        //         'categories',
        //         'mode',
        //         'totalItems',
        //         'lowStock',
        //         'outOfStock',
        //         'expiringSoon'
        //     )

        // );
