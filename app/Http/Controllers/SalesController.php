<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('category_name', 'asc')->get();

        $query = Product::with('category', 'stock');

        // search
        if ($request->search) {
            $query->where('p_name', 'like', '%' . $request->search . '%')
                    ->orWhere('barcode', $request->search);
        }

        // filter category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->paginate(10);
        $customers = DB::table('customers')->get();

        return view('sale', compact('products', 'categories', 'customers'));
    }
    public function completeSale(Request $request)
    {
        DB::beginTransaction();


        try {

            // 1 ดึง cart
            $cart = json_decode($request->cart_data, true);

            if (empty($cart)) {
                return back()->with('error', 'Cart empty');
            }

            // 2 คำนวณ total
            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            // 3 สร้าง Order

            $method = $request->payment_method;

            $status = ($method == 'credit') ? 'pending' : 'paid';

            $order = Order::create([
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'o_date' => now(),
                'total_amount' => $total,
                'status' => $status
            ]);

            // 4 สร้าง Order Details
            foreach ($cart as $item) {

                $stocks = Stock::where('product_id', $item['id'])
                    ->where('quantity_remaining', '>', 0)
                    ->orderBy('exp_date', 'asc')
                    ->get();

                $qtyNeeded = $item['qty'];

                foreach ($stocks as $stock) {

                    if ($qtyNeeded <= 0) {
                        break;
                    }

                    if ($stock->quantity_remaining >= $qtyNeeded) {

                        $stock->quantity_remaining -= $qtyNeeded;
                        $stock->save();

                        $qtyNeeded = 0;
                    } else {

                        $qtyNeeded -= $stock->quantity_remaining;

                        $stock->quantity_remaining = 0;
                        $stock->save();
                    }
                }

                if ($qtyNeeded > 0) {
                    throw new \Exception('Stock not enough for product ID ' . $item['id']);
                }

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty']
                ]);
            }

            // 5 รับเงิน
            $receive = $request->receive;

            // 6 คำนวณเงินทอน
            $change = $receive - $total;

            if ($receive < $total) {
                return back()->with('error', 'Receive amount is not enough');
            }

            // 7 บันทึก Payment
            Payment::create([
                'order_id' => $order->id,
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'amount' => $total,
                'receive' => $receive,
                'change' => $change,
                'method' => $request->payment_method,
                'payment_date' => now()
            ]);

            // 8 ล้าง cart
            session()->forget('cart');

            DB::commit();

            return redirect()->back()->with('success', 'Sale Completed')
                         ->with('order_id', $order->id);
        } catch (\Exception $e) {

            DB::rollback();

            dd($e->getMessage());
        }
    }
}
