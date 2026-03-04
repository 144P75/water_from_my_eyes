<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\history2;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\addsup;
use App\Http\Controllers\addbill;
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


    Route::get('/d', [Controller::class, 'd'])->name('d');



    Route::get('/dash', [Controller::class, 'dash'])->name('dash');

    Route::get('/history', [Controller::class, 'history'])->name('history');
    Route::get('/inventory', [Controller::class, 'inventory'])->name('inventory');
    Route::get('/inventory', [CategoryController::class, 'inventoryDrop'])->name('inventory');
    //  Route::get('/first_inventory', [CategoryController::class, 'inventoryFirst'])->name('first_inventory');
//     Route::get('/first_inventory', function () {
//     $categories = Category::all();
//     return view('first_inventory', compact('categories'));
// });
    Route::get('/sales', [Controller::class, 'sales'])->name('sales');
    Route::get('/customers', [Controller::class, 'customers'])->name('customers');
    Route::get('/suppliers', [Controller::class, 'suppliers'])->name('suppliers');
    Route::get('/history2', [history2::class, 'his2'])->name('history2');
    Route::get('/stockaddsup', [addsup::class, 'supadd'])->name('supadd');
    Route::get('/stockaddbill', [addbill::class, 'addbill'])->name('addbill');
    Route::get('/customers/addcus', [Controller::class, 'addcus'])->name('addcus');
});

/*
Route::get('/dash', [Controller::class, 'dash'])->name('dash');

Route::get('/history', [Controller::class, 'history'])->name('history');
Route::get('/inventory', [Controller::class, 'inventory'])->name('inventory');
Route::get('/sales', [Controller::class, 'sales'])->name('sales');
Route::get('/customers', [Controller::class, 'customers'])->name('customers');
Route::get('/suppliers', [Controller::class, 'suppliers'])->name('suppliers');
Route::get('/history2', [history2::class, 'his2'])->name('history2');
*/
Route::get('/stock/add-bill', function () {
    return view('stock_add_bill');
})->name('addbill');