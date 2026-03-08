<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            's_name' => 'required',
            's_phone' => 'required',
            's_address' => 'required',
            's_email' => 'required|email'
        ]);

        DB::table('supplier')->insert([
            's_name' => $request->s_name,
            's_phone' => $request->s_phone,
            's_address' => $request->s_address,
            's_email' => $request->s_email,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }
    public function addbill()
    {
        $suppliers = DB::table('supplier')->get();
        $products = DB::table('products')->get();
        $categories = DB::table('categories')->get();
        return view('stock_add_bill', compact('suppliers', 'products', 'categories'));
    }


    public function index()
    {

        $purchaseOrders = DB::table('purchase_orders')
            ->join('supplier', 'purchase_orders.supplier_id', '=', 'supplier.id')
            ->select(
                'purchase_orders.*',
                'supplier.s_name'
            )->orderBy('created_at','desc')
            ->get();

        return view('suppliers', compact('purchaseOrders'));
    }


}
