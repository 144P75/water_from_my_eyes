<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class addbill extends Controller
{
    public function addbill() {
        return view('stock_add_bill');
    }
}
