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

        return view('history', compact('orders'));
    }
    public function his2() {
        return view('history2');
    }
}