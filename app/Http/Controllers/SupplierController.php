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


    // public function supadd()
    // {

    //     $suppliers = DB::table('supplier')->get();



    //     $bill = [
    //         'supplier' => 'Singha Supplier',
    //         'invoice' => 'INV-001',
    //         'date' => '2026-03-06',
    //         'status' => 'Paid',
    //         'po_payment' => 'Cash'
    //     ];

    //     $products = [
    //         [
    //             'name' => 'COKE 1.25L',
    //             'qty' => 10,
    //             'price' => 320,
    //             'total' => 3200
    //         ],
    //         [
    //             'name' => 'NESCAFE',
    //             'qty' => 5,
    //             'price' => 204,
    //             'total' => 1020
    //         ]
    //     ];

    //     $total = 4220;

    //     return view('stock_add_supplier', compact('bill', 'products', 'total', 'suppliers'));
    // }

    public function index()
    {
        // $mode = 'list';

        // $suppliers = DB::table('supplier')->get();
        // $purchaseOrders = DB::table('purchase_orders')->orderBy('po_date', 'desc')->get();
        $purchaseOrders = DB::table('purchase_orders')
            ->join('supplier', 'purchase_orders.supplier_id', '=', 'supplier.id')
            ->select(
                'purchase_orders.*',
                'supplier.s_name'
            )->orderBy('created_at','desc')
            ->get();

        return view('suppliers', compact('purchaseOrders'));
    }

    // public function create()
    // {
    //     $mode = 'create';

    //     $suppliers = DB::table('supplier')->get();

    //     return view('suppliers', compact('mode', 'suppliers'));
    // }
}
