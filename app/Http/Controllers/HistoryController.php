<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{

    public function index()
    {
        $orders = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->leftJoin('payments', 'orders.id', '=', 'payments.order_id')
            ->select(
                'orders.id',
                'orders.o_date',
                'customers.c_name',
                'orders.user_id',
                'orders.total_amount',
                'payments.method'
            )
            ->orderBy('orders.id', 'desc')
            ->paginate(10);

        $totalSales = DB::table('orders')->sum('total_amount');
        $orderCount = DB::table('orders')->count();
        $averageOrder = DB::table('orders')->avg('total_amount');
        $activeAccounts = DB::table('orders')
            ->distinct()
            ->count('customer_id');

        return view('history', compact(
            'orders',
            'totalSales',
            'orderCount',
            'averageOrder',
            'activeAccounts'
        ));
    }


    public function his2($id)
    {
        $order = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->leftJoin('payments', 'orders.id', '=', 'payments.order_id')
            ->select(
                'orders.id',
                'orders.o_date',
                'orders.total_amount',
                'customers.c_name',
                'customers.c_phone',
                'customers.c_address',
                'users.name as cashier',
                'payments.amount',
                'payments.receive',
                'payments.change',
                'payments.method'
            )
            ->where('orders.id', $id)
            ->first();


        $items = DB::table('order_details')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->select(
                'products.p_name',
                'order_details.unit_price',
                'order_details.quantity',
                'order_details.subtotal'
            )
            ->where('order_details.order_id', $id)
            ->get();


        return view('history2', compact('order', 'items'));
    }
}
