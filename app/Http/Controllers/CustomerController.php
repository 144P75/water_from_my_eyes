<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function customers() {
        return view('customer');
    }
    // public function customer_detail() {
    //     return view('customer_detail');
    // }
   public function customer_detail($id) {
    $customer = Customer::findOrFail($id);
    return view('customer_detail', compact('customer'));
}
public function update(Request $request, $id)
{
    DB::table('customers')->where('id', $id)->update([
        'c_name'    => $request->c_name,
        'c_email'   => $request->c_email,
        'c_phone'   => $request->c_phone,
        'c_address' => $request->c_address,
    ]);

    return redirect()->back();
}
    public function index()
{
    $customers = Customer::all(); // หรือ query ที่ต้องการ
    
    return view('customer', ['customers' => $customers]);
}
public function addcus(Request $request)
{
    
    // dd($request->all());
    DB::table('customers')->insert([
        'c_name' => $request->c_name,
        'c_email' => $request->c_email,
        'c_phone' => $request->c_phone,
        'c_address' => $request->c_address
    ]);

    return redirect()->back();
}
}
