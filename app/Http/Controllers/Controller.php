<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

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

    public function customers() {
        return view('customer');
    }

    public function suppliers() {
        return view('suppliers');
    }
    public function addcus() {
        return view('addCus');
    }

    public function user_acc() {
        return view('user_acc');
    }
    public function customer_detail() {
        return view('customer_detail');
    }

}


