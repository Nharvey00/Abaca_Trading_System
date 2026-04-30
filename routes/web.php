<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('supplier', SupplierController::class);
    Route::resource('inventory', InventoryController::class);
    Route::resource('stock_in', StockInController::class);
    Route::resource('employee', EmployeeController::class);
    Route::resource('order', OrderController::class);
    Route::resource('customer', CustomerController::class);
    Route::resource('stock_out', StockOutController::class);
    Route::resource('delivery', DeliveryController::class);
    Route::resource('payment', PaymentController::class);
    Route::resource('expense', ExpenseController::class);
    Route::post('stock_in/{stockIn}/receive', [StockInController::class, 'receive'])->name('stock_in.receive');
    Route::post('delivery/{delivery}/finish', [DeliveryController::class, 'finish'])->name('delivery.finish');
});

require __DIR__.'/auth.php';
