<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class addsup extends Controller
{
    public function supadd() {
        return view('stock_add_supplier');
    }
}
