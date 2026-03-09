<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\history2;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Models\Category;
use App\Models\History;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
    // return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dash');
    // })->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth','verified'])
    ->name('dashboard');

    /* ----------------------------------Dashbroad-------------------------------------------- */
    Route::get('/dash', [Controller::class, 'showdash'])->name('dash');
    // Route::get('/dashboard', [DashboardController::class, 'index']);


    /* ----------------------------------History-------------------------------------------- */
    Route::get('/history', [HistoryController::class, 'index'])->name('history');

    Route::get('/history2/{id}', [HistoryController::class, 'his2'])->name('hisdetail');


    /* ----------------------------------Inventory-------------------------------------------- */
    // Route::get('/inventory', [Controller::class, 'inventory'])->name('inventory');
    // Route::get('/inventory', [CategoryController::class, 'inventoryDrop'])->name('inventory');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
    // Route::get('/inventorydetail', [InventoryController::class, 'inventorydetail'])->name('inventorydetail');
    Route::get('/inventory/{id}', [InventoryController::class, 'view_detail'])->name('inventory.view_detail'); // เพิ่ม


    /* ----------------------------------Sales-------------------------------------------- */
    // Route::get('/sales', [Controller::class, 'sales'])->name('sales');
    Route::get('/sales', [SalesController::class, 'index'])->name('sales');
    // Route::get('/customers/list',[SalesController::class,'customerList']);
    Route::post('/complete-sale', [SalesController::class, 'completeSale'])
        ->name('complete.sale');


    /* ----------------------------------Customer-------------------------------------------- */
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::get('/customer_detail/{id}', [CustomerController::class, 'customer_detail'])->name('customer_detail');
    Route::put('/customers/{id}/update', [CustomerController::class, 'update'])->name('customers.update');
    // Route::get('/customer_detail', [CustomerController::class, 'customer_detail'])->name('customer_detail');
    Route::post('/customers/addcus', [CustomerController::class, 'addcus'])->name('customers.addcus');

    /* ----------------------------------Supplier-------------------------------------------- */
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/stockaddsup', [SupplierController::class, 'supadd'])->name('supadd');
    // Route::get('/stockaddbill', [SupplierController::class, 'addbill'])->name('addbill');

    /* ----------------------------------Stock-------------------------------------------- */
    // Route::get('/stock_in', [StockController::class, 'index'])->name('stock_in');
    // Route::get('/stock_in/create', [StockController::class, 'create'])->name('stock_in.create');
    // Route::post('/stock_in/store', [StockController::class, 'store'])->name('stock_in.store');
    // Route::post('/stock_in/add_supplier', [StockController::class, 'Add_Supplier'])->name('stock_in.add_supplier');

    Route::get('/stock_in', [StockController::class, 'index'])->name('stock_in');

Route::get('/stock_in/create', [StockController::class, 'create'])->name('stock_in.create');
Route::post('/stock_in/store', [StockController::class, 'store'])->name('stock_in.store');

Route::get('/stock_in/{id}', [StockController::class, 'showdetail']);
Route::get('/stockdetail/{id}', [StockController::class, 'showdetail'])->name('stockdetail');

Route::put('/stock_in/{id}', [StockController::class, 'update'])->name('stock_in.update');
Route::get('/stock_in/{id}/edit', [StockController::class, 'edit'])->name('stock_in.edit');
Route::delete('/stock_in/{id}', [StockController::class, 'destroy'])->name('stock_in.destroy');

    /* ----------------------------------User_Settings-------------------------------------------- */
    Route::get('/user_acc', [UserController::class, 'user_acc'])->name('user_acc');
    Route::get('/users', [UserController::class, 'AllUser'])->name('users.AllUser');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');

    /* ---------------------------------- Add Product -------------------------------------------- */
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');


    /* ---------------------------------- Orders -------------------------------------------- */
    Route::get('/receipt/{id}', [OrderController::class, 'receipt'])->name('receipt');
});
