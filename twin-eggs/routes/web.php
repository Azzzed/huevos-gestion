<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;

// ══════════════════════════════════════════════════════════
// DASHBOARD
// ══════════════════════════════════════════════════════════
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ══════════════════════════════════════════════════════════
// VENTAS (POS)
// ══════════════════════════════════════════════════════════
Route::prefix('ventas')->name('sales.')->group(function () {
    Route::get('/', [SaleController::class, 'index'])->name('index');
    Route::post('/', [SaleController::class, 'store'])->name('store');
    Route::get('/historial', [SaleController::class, 'history'])->name('history');
    Route::get('/{sale}', [SaleController::class, 'show'])->name('show');
    Route::post('/{sale}/cancelar', [SaleController::class, 'cancel'])->name('cancel');
});

// ══════════════════════════════════════════════════════════
// CLIENTES / DEUDORES
// ══════════════════════════════════════════════════════════
Route::prefix('clientes')->name('customers.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/crear', [CustomerController::class, 'create'])->name('create');
    Route::post('/', [CustomerController::class, 'store'])->name('store');
    Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
    Route::get('/{customer}/editar', [CustomerController::class, 'edit'])->name('edit');
    Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
    Route::post('/{customer}/abono', [CustomerController::class, 'registerPayment'])->name('payment');
});

// ══════════════════════════════════════════════════════════
// PRODUCTOS
// ══════════════════════════════════════════════════════════
Route::prefix('productos')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/crear', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product}/editar', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::patch('/{product}/stock', [ProductController::class, 'updateStock'])->name('stock.update');
    Route::post('/{product}/agregar-stock', [ProductController::class, 'addStock'])->name('stock.add');
});

// ══════════════════════════════════════════════════════════
// API (AJAX)
// ══════════════════════════════════════════════════════════
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/deudores', [CustomerController::class, 'debtors'])->name('debtors');
});