<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Supplier extends Controller
{
    public function index()
    {
        $mode = 'list';
        return view('suppliers', compact('mode'));
    }

    public function create()
    {
        $mode = 'create';
        return view('suppliers', compact('mode'));
    }
}
