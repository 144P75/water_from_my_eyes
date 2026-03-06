<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function store(Request $request)
    {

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
    public function addbill() {
        return view('stock_add_bill');
    }

     public function supadd() {

        $bill = [
            'supplier' => 'Singha Supplier',
            'invoice' => 'INV-001',
            'date' => '2026-03-06',
            'status' => 'Paid',
            'payment' => 'Cash'
        ];

        $products = [
            [
                'name' => 'COKE 1.25L',
                'qty' => 10,
                'price' => 320,
                'total' => 3200
            ],
            [
                'name' => 'NESCAFE',
                'qty' => 5,
                'price' => 204,
                'total' => 1020
            ]
        ];

        $total = 4220;

        return view('stock_add_supplier', compact('bill','products','total'));
    }

     public function index()
    {
        $mode = 'list';

        $suppliers = DB::table('supplier')->get();

        return view('suppliers', compact('mode','suppliers'));
    }

    public function create()
    {
        $mode = 'create';

        $suppliers = DB::table('supplier')->get();

        return view('suppliers', compact('mode','suppliers'));
    }
}
