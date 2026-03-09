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

   public function index()
{
    $purchaseOrders = DB::table('purchase_orders')
        ->join('supplier', 'purchase_orders.supplier_id', '=', 'supplier.id')
        ->whereNull('purchase_orders.deleted_at')
        ->select(
            'purchase_orders.*',
            'supplier.s_name'
        )
        ->orderBy('po_date', 'desc')
        ->get();

    return view('suppliers', compact('purchaseOrders'));
}




    // หน้า Add Bill
    public function create(Request $request)
    {
        $supplier = Supplier::all();
        $categories = Category::all();

        $products = Product::with('category')
            ->when($request->search, function ($q) use ($request) {
                $q->where('p_name', 'like', '%' . $request->search . '%');
            })
            ->when($request->category_id, function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            })
            ->get();

        return view('stock_add_bill', compact('supplier', 'products', 'categories'));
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

            $supplier = DB::table('supplier')->get();
            $products = DB::table('products')->get();
            $categories = DB::table('categories')->get();

            $purchaseOrders = DB::table('purchase_orders')->orderBy('po_date', 'desc')->get();

            return redirect()->route('stock_in')
                ->with('success', 'Bill created successfully! Total: ฿' . number_format($total_cost, 2));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating bill: ' . $e->getMessage());
        }
    }
    public function showdetail($id)
    {
        $bill = DB::table('purchase_orders')
            ->join('supplier', 'purchase_orders.supplier_id', '=', 'supplier.id')
            ->join('users', 'purchase_orders.user_id', '=', 'users.id')
            ->where('purchase_orders.id', $id)
            ->select(
                'purchase_orders.*',
                'supplier.s_name as supplier_name',
                'supplier.s_phone as s_phone',
                'supplier.s_email as s_email',
                'users.name as employee_name'
            )
            ->first();

       $items = DB::table('purchase_details')
    ->join('products', 'purchase_details.product_id', '=', 'products.id')
    ->where('purchase_details.po_id', $id)
    ->whereNull('purchase_details.deleted_at') // ← เพิ่มตรงนี้
    ->select(
        'purchase_details.id',
        'products.p_name as product_name',
        'purchase_details.pd_quantity',
        'purchase_details.pd_cost_per_pack',
        DB::raw('purchase_details.pd_quantity * purchase_details.pd_cost_per_pack as total')
    )
    ->get();
        $stockUsed = false;

            foreach ($items as $item) {

                $stock = DB::table('stocks')
                    ->where('purchase_detail_id', $item->id)
                    ->first();

                if ($stock) {
                    $used = $stock->quantity_received - $stock->quantity_remaining;

                    if ($used > 0) {
                        $stockUsed = true;
                        break;
                    }
                }
            }

        return view('stock_detail', compact('bill','items','stockUsed'));
    }
    public function edit($id)
    {
        $bill = DB::table('purchase_orders')->where('id', $id)->first();
        $products = DB::table('products')->get();
        $categories = DB::table('categories')->get();
        $supplier = DB::table('supplier')->get();
        $items = DB::table('purchase_details')
            ->join('products', 'purchase_details.product_id', '=', 'products.id')
            ->select(
                'purchase_details.*',
                'products.p_name'
            )
            ->where('purchase_details.po_id', $id)
            ->get();


        return view('stock_add_bill', compact('bill', 'supplier', 'categories', 'products', 'items'));
    }
    // Update Bill
    public function update(Request $request, $id)
    {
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

            $po = PurchaseOrder::findOrFail($id);

            // เช็ค stock เดิม
            $oldDetails = PurchaseDetail::where('po_id', $id)->get();

            foreach ($oldDetails as $detail) {

                $stock = Stock::where('purchase_detail_id', $detail->id)->first();

                if ($stock) {

                    $usedQty = $stock->quantity_received - $stock->quantity_remaining;

                    // ถ้ามีการใช้ stock ไปแล้ว
                    if ($usedQty > 0) {

                        return redirect()->route('stockdetail', $id)->with(
                            'error',
                            'This bill cannot be edited because some products have already been used in stock.'
                        );
                    }
                }
            }

            // update bill (ไม่แก้วันที่)
            $po->update([
                'supplier_id' => $request->supplier_id,
                'po_payment' => $request->po_payment
            ]);

            // ลบ stock เดิม
            foreach ($oldDetails as $detail) {
                Stock::where('purchase_detail_id', $detail->id)->delete();
            }

            // ลบ purchase details
            PurchaseDetail::where('po_id', $id)->delete();

            $total_cost = 0;

            foreach ($request->product_id as $i => $product_id) {

                $qty = $request->pd_quantity[$i];
                $cost = $request->pd_cost_per_pack[$i];
                $exp = $request->exp_date[$i];

                $line_total = $qty * $cost;
                $total_cost += $line_total;

                $detail = PurchaseDetail::create([
                    'po_id' => $id,
                    'product_id' => $product_id,
                    'pd_quantity' => $qty,
                    'pd_cost_per_pack' => $cost,
                    'exp_date' => $exp
                ]);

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

            $po->update([
                'po_total_cost' => $total_cost
            ]);

            DB::commit();

            return redirect()->route('stockdetail', $id)
                ->with('success', 'Bill updated successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating bill: ' . $e->getMessage());
        }
    }
    public function destroy($id)
{
    try {

        DB::beginTransaction();

        $po = PurchaseOrder::findOrFail($id);

        $details = PurchaseDetail::where('po_id',$id)->get();

        foreach ($details as $detail) {

            $stock = Stock::where('purchase_detail_id',$detail->id)->first();

            if($stock){

                $used = $stock->quantity_received - $stock->quantity_remaining;

                if($used > 0){
                    return redirect()->back()->with(
                        'error',
                        'This bill cannot be deleted because stock has already been used.'
                    );
                }

                $stock->delete();
            }

        }

        PurchaseDetail::where('po_id',$id)->delete();

        $po->delete();

        DB::commit();

        return redirect()->route('stock_in')
            ->with('success','Bill deleted successfully');

    } catch (\Exception $e) {

        DB::rollBack();

        return redirect()->back()
            ->with('error','Error deleting bill: '.$e->getMessage());
    }
}
}
