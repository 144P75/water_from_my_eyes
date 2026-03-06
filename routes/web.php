<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\history2;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\addsup;
use App\Http\Controllers\addbill;
use App\Http\Controllers\Supplier;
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
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /* ----------------------------------Dashbroad-------------------------------------------- */

    Route::get('/dash', [Controller::class, 'dash'])->name('dash');


    /* ----------------------------------History-------------------------------------------- */
    Route::get('/history', [Controller::class, 'history'])->name('history');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/history2', [HistoryController::class, 'his2'])->name('history2');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');


    /* ----------------------------------Inventory-------------------------------------------- */
    Route::get('/inventory', [Controller::class, 'inventory'])->name('inventory');
    Route::get('/inventory', [CategoryController::class, 'inventoryDrop'])->name('inventory');


    /* ----------------------------------Sales-------------------------------------------- */
    Route::get('/sales', [Controller::class, 'sales'])->name('sales');


    /* ----------------------------------Customer-------------------------------------------- */
    Route::get('/customers', [Controller::class, 'customers'])->name('customers');
    Route::get('/suppliers', [Controller::class, 'suppliers'])->name('suppliers');
    // Route::get('/history2', [history2::class, 'his2'])->name('history2');
    Route::get('/customers/addcus', [Controller::class, 'addcus'])->name('addcus');

    /* ----------------------------------Supplier-------------------------------------------- */
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers');
    Route::post('/supplier/store', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/stockaddsup', [SupplierController::class, 'supadd'])->name('supadd');
    Route::get('/stockaddbill', [SupplierController::class, 'addbill'])->name('addbill');
   

    /* ----------------------------------User_Settings-------------------------------------------- */
    Route::get('/user_acc', [Controller::class, 'user_acc'])->name('user_acc');
    Route::get('/stock/add-bill', function () {
        return view('stock_add_bill');
    })->name('addbill');
});


// Route::get('/history', [Controller::class, 'history'])->name('history');
// Route::get('/inventory', [Controller::class, 'inventory'])->name('inventory');
// Route::get('/sales', [Controller::class, 'sales'])->name('sales');
// Route::get('/customers', [Controller::class, 'customers'])->name('customers');
// Route::get('/suppliers', [Controller::class, 'suppliers'])->name('suppliers');
// Route::get('/history2', [history2::class, 'his2'])->name('history2');
// */
