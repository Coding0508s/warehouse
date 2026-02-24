<?php

use App\Http\Controllers\ProductItemController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('warehouse.institutions');
});

// 교재 품목 관리
Route::resource('product-items', ProductItemController::class)->except(['show']);

// 물류센터 (웨어하우스 관리)
Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/institutions', [WarehouseController::class, 'institutions'])->name('institutions');
    Route::get('/institutions/order-statements', [WarehouseController::class, 'orderStatements'])->name('order-statements');
    Route::get('/institutions/{id}', [WarehouseController::class, 'detail'])->name('detail');
    Route::get('/institutions/{id}/order-statement', [WarehouseController::class, 'orderStatement'])->name('order-statement');
    Route::get('/packing-history', [WarehouseController::class, 'packingHistory'])->name('packing-history');
    Route::post('/institutions/{id}/complete', [WarehouseController::class, 'completePacking'])->name('complete-packing');
});

// 로그아웃 (세션 기반 인증 시 확장 가능)
Route::post('/logout', function () {
    // auth()->logout(); // 인증 사용 시
    return redirect()->route('warehouse.institutions');
})->name('logout');
