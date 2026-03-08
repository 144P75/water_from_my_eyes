<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\PurchaseOrder;
use App\Models\PurchaseDetail;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{

    // public function index()
    // {

    //     $suppliers = DB::table('supplier')->get();
    //     $products = DB::table('products')->get();
    //     $categories = DB::table('categories')->get();

    //     $purchaseOrders = DB::table('purchase_orders')->orderBy('po_date', 'desc')->get();

    //     return view('suppliers', compact('purchaseOrders'));
    //     return view('stock_add_bill', compact('suppliers', 'products', 'categories', 'purchaseOrders'));
    // }



    // หน้า Add Bill
    public function create(Request $request)
    {
        $suppliers = Supplier::all();
        $categories = Category::all();

        $products = Product::with('category')
            ->when($request->search, function ($q) use ($request) {
                $q->where('p_name', 'like', '%' . $request->search . '%');
            })
            ->when($request->category_id, function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            })
            ->get();

        return view('stock_add_bill', compact('suppliers', 'products', 'categories'));
    }

    // Save Bill
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'supplier_id' => 'required|exists:supplier,id',
            'po_payment' => 'required|in:cash,transfer',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'pd_quantity.*' => 'required|integer|min:1',
            'pd_cost_per_pack.*' => 'required|numeric|min:0',
            'exp_date.*' => 'required|date|after_or_equal:today'
        ]);

        try {
            DB::beginTransaction();

            $total_cost = 0;

            // สร้าง Purchase Order
            $po = PurchaseOrder::create([
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
                'po_payment' => $request->po_payment,
                'po_total_cost' => 0,  // จะ update ทีหลัง
                'po_date' => now()
            ]);

            // บันทึก Product Details
            foreach ($request->product_id as $i => $product_id) {
                $qty = $request->pd_quantity[$i];
                $cost = $request->pd_cost_per_pack[$i];
                $exp = $request->exp_date[$i];

                $line_total = $qty * $cost;
                $total_cost += $line_total;

                // Save Purchase Detail
                $detail = PurchaseDetail::create([
                    'po_id' => $po->id,
                    'product_id' => $product_id,
                    'pd_quantity' => $qty,
                    'pd_cost_per_pack' => $cost,
                    'exp_date' => $exp
                ]);

                // เพิ่ม Stock
                Stock::create([
                    'product_id' => $product_id,
                    'purchase_detail_id' => $detail->id,
                    'received_date' => now(),
                    'quantity_received' => $qty,
                    'quantity_remaining' => $qty,
                    'cost_per_pack' => $cost,
                    'exp_date' => $exp
                ]);
            }

            // Update Total Cost
            $po->update([
                'po_total_cost' => $total_cost
            ]);

            DB::commit();

            $suppliers = DB::table('supplier')->get();
            $products = DB::table('products')->get();
            $categories = DB::table('categories')->get();

            $purchaseOrders = DB::table('purchase_orders')->orderBy('po_date', 'desc')->get();

            return redirect()->route('suppliers')
                ->with('success', 'Bill created successfully! Total: ฿' . number_format($total_cost, 2));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating bill: ' . $e->getMessage());
        }
    }
}
