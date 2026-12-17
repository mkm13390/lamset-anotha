<?php

use App\Http\Controllers\Admin\SalesEditController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| تعديل المبيعات — للمدير أو لمن مُنح الصلاحية sales.edit
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,staff', 'permission:sales.edit'])
    ->prefix('admin/sales-edit')
    ->name('admin.sales-edit.')
    ->group(function () {
        Route::get('/', [SalesEditController::class, 'index'])->name('index');

        Route::get('/orders/{order}', [SalesEditController::class, 'editOrder'])->name('orders.edit');
        Route::put('/orders/{order}', [SalesEditController::class, 'updateOrder'])->name('orders.update');

        Route::get('/pos/{sale}', [SalesEditController::class, 'editSale'])->name('pos.edit');
        Route::put('/pos/{sale}', [SalesEditController::class, 'updateSale'])->name('pos.update');
    });
