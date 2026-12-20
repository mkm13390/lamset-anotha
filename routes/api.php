<?php use Illuminate\Support\Facades\Route; Route::get('/test', function () { 
    return response()->json([
        'status' => 'ok' ]);
});

// Mobile apps API v1 (read-only catalog). Public, throttled, no customer data.
Route::prefix('v1')->middleware('throttle:60,1,catalog')->group(function () {
    Route::get('/home', [\App\Http\Controllers\Api\V1\CatalogController::class, 'home']);
    Route::get('/categories', [\App\Http\Controllers\Api\V1\CatalogController::class, 'categories']);
    Route::get('/products', [\App\Http\Controllers\Api\V1\CatalogController::class, 'products']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\V1\CatalogController::class, 'show'])->whereNumber('id');
});

// Mobile apps API v1: accounts, own orders, cart hand-off to the website checkout.
Route::prefix('v1')->group(function () {
    $acc = \App\Http\Controllers\Api\V1\AccountApiController::class;
    Route::post('/auth/register', [$acc, 'register'])->middleware('throttle:5,1,register');
    Route::post('/auth/login', [$acc, 'login'])->middleware('throttle:10,1,login');
    Route::post('/cart/handoff', [\App\Http\Controllers\Api\V1\CartHandoffController::class, 'create'])->middleware('throttle:30,1,handoff');

    Route::middleware(['auth:sanctum', 'throttle:60,1,account'])->group(function () use ($acc) {
        Route::get('/me', [$acc, 'me']);
        Route::post('/auth/logout', [$acc, 'logout']);
        Route::delete('/me', [$acc, 'destroy'])->middleware('throttle:5,1,delete');
        Route::get('/me/orders', [$acc, 'orders']);
        Route::get('/me/orders/{id}', [$acc, 'order'])->whereNumber('id');
    });

    // Staff app: orders + read-only stock. Needs a 'staff'-ability token of an active admin/staff user.
    Route::prefix('staff')->middleware(['auth:sanctum', \App\Http\Middleware\StaffAbility::class, 'throttle:120,1,staff'])->group(function () {
        $st = \App\Http\Controllers\Api\V1\StaffApiController::class;
        Route::get('/orders', [$st, 'orders']);
        Route::get('/orders/{id}', [$st, 'order'])->whereNumber('id');
        Route::patch('/orders/{id}/status', [$st, 'setStatus'])->whereNumber('id');
        Route::get('/stock', [$st, 'stock']);

        $ops = \App\Http\Controllers\Api\V1\StaffOpsController::class;
        Route::post('/stock/adjust', [$ops, 'adjustStock'])->middleware('throttle:30,1,staffwrite');
        Route::get('/pos/state', [$ops, 'posState']);
        Route::get('/pos/variants', [$ops, 'posVariants']);
        Route::post('/pos/shift/open', [$ops, 'openPosShift'])->middleware('throttle:10,1,staffwrite');
        Route::post('/pos/sales', [$ops, 'posSale'])->middleware('throttle:30,1,staffwrite');
    });
});
