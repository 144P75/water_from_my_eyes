<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;



class OrderController extends Controller
{
    public function receipt($id)
    {
        $order = Order::with('orderdetails.product')->findOrFail($id);

        $payment = Payment::where('order_id', $id)->first();

        return view('receipt', compact('order', 'payment'));
    }
}
