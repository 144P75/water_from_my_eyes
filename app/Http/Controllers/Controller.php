<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    // public function index()
    // {
    //     // Today's Sales
    //     $todaySales = DB::table('orders')
    //         ->whereDate('o_date', today())
    //         ->sum('total_amount');

    //     // Total Orders
    //     $totalOrders = DB::table('orders')->count();

    //     // Low Stock
    //     $lowStock = DB::table('stocks')
    //         ->select('product_id', DB::raw('SUM(quantity_remaining) as total_stock'))
    //         ->groupBy('product_id')
    //         ->having('total_stock', '<', 10)
    //         ->count();

    //     // New Customers
    //     $newCustomers = DB::table('customers')
    //         ->whereDate('created_at', today())
    //         ->count();


    //     // Sales Chart (7 days)
    //     $salesChart = DB::table('orders')
    //         ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
    //         ->where('created_at', '>=', now()->subDays(7))
    //         ->groupBy('date')
    //         ->get();


    //     // Top Selling Products
    //     $topProducts = DB::table('order_details')
    //         ->join('products', 'order_details.product_id', '=', 'products.id')
    //         ->select(
    //             'products.p_name',
    //             DB::raw('SUM(order_details.quantity) as sold'),
    //             DB::raw('SUM(order_details.subtotal) as revenue')
    //         )
    //         ->groupBy('products.p_name')
    //         ->orderByDesc('sold')
    //         ->limit(5)
    //         ->get();


    //     // Stock Warning
    //     $stockWarnings = DB::table('stocks')
    //         ->join('products', 'stocks.product_id', '=', 'products.id')
    //         ->where('stocks.quantity_remaining', '<', 10)
    //         ->select('products.p_name', 'stocks.quantity_remaining')
    //         ->get();


    //     return view('dash', compact(
    //         'todaySales',
    //         'totalOrders',
    //         'newCustomers',
    //         'lowStock',
    //         'salesChart',
    //         'topProducts',
    //         'stockWarnings'
    //     ));
    // }

    public function d() {
        return view('Login');
    }

    public function dash() {
        return view('dash');
    }

    public function history() {
        return view('history');
    }

    public function inventory() {
        return view('inventory');
    }

    public function sales() {
        return view('sale');
    }

    

    public function suppliers() {
        return view('suppliers');
    }


    public function showdash()
    {

        // Today's Sales
        $todaySales = DB::table('orders')
            ->whereDate('o_date', today())
            ->sum('total_amount');

        // Total Orders
        $totalOrders = DB::table('orders')->count();

        // Low Stock
        $lowStock = DB::table('stocks')
            ->select('product_id', DB::raw('SUM(quantity_remaining) as total_stock'))
            ->groupBy('product_id')
            ->having('total_stock', '<', 20)
            ->count();

        // New Customers
        $newCustomers = DB::table('customers')
            ->whereDate('created_at', today())
            ->count();


        // Sales Chart (7 days)
        $salesChart = DB::table('orders')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->get();


        // Top Selling Products
        $topProducts = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->select(
                'products.p_name',
                DB::raw('SUM(order_details.quantity) as sold'),
                DB::raw('SUM(order_details.subtotal) as revenue')
            )
            ->groupBy('products.p_name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();


        // Stock Warning
        $stockWarnings = DB::table('stocks')
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->where('stocks.quantity_remaining', '<', 10)
            ->select('products.p_name', 'stocks.quantity_remaining')
            ->get();


        return view('dash', compact(
            'todaySales',
            'totalOrders',
            'newCustomers',
            'lowStock',
            'salesChart',
            'topProducts',
            'stockWarnings'
        ));
    }
    

}


