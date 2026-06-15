<?php

use Illuminate\Http\Request;use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SyncController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Rute Bawaan Laravel (Biarkan saja, jangan dihapus)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// 2. Rute Sinkronisasi SIKMP (Tambahkan di bawah sini)
Route::prefix('sync')->group(function () {
    
    // PUSH Endpoints (HP -> MySQL)
    Route::post('/users', [SyncController::class, 'syncUsers']);
    Route::post('/members', [SyncController::class, 'syncMembers']);
    Route::post('/products', [SyncController::class, 'syncProducts']);
    Route::post('/stock-movements', [SyncController::class, 'syncStockMovements']);
    Route::post('/movements', [SyncController::class, 'syncStockMovements']); // Alias for movements
    Route::post('/sales', [SyncController::class, 'syncSales']);
    Route::post('/settings', [SyncController::class, 'syncSettings']);
    Route::post('/audit-logs', [SyncController::class, 'syncAuditLogs']);
    Route::post('/audit', [SyncController::class, 'syncAuditLogs']); // Alias for audit
    Route::post('/promos', [SyncController::class, 'syncPromos']);
    Route::post('/categories', [SyncController::class, 'syncCategories']);
    
    // PULL Endpoints (MySQL -> HP)
    Route::get('/users', [SyncController::class, 'pullUsers']);
    Route::get('/members', [SyncController::class, 'pullMembers']);
    Route::get('/products', [SyncController::class, 'pullProducts']);
    Route::get('/stock-movements', [SyncController::class, 'pullStockMovements']);
    Route::get('/movements', [SyncController::class, 'pullStockMovements']); // Alias for movements
    Route::get('/sales', [SyncController::class, 'pullSales']);
    Route::get('/settings', [SyncController::class, 'pullSettings']);
    Route::get('/audit-logs', [SyncController::class, 'pullAuditLogs']);
    Route::get('/audit', [SyncController::class, 'pullAuditLogs']); // Alias for audit
    Route::get('/promos', [SyncController::class, 'pullPromos']);
    Route::get('/categories', [SyncController::class, 'pullCategories']);
    
    // DELETE Endpoints
    Route::delete('/users/{username}', [SyncController::class, 'deleteUser']);
    Route::delete('/members/{memberNo}', [SyncController::class, 'deleteMember']);
    Route::delete('/products/{barcode_or_name}', [SyncController::class, 'deleteProduct']);
    Route::delete('/promos/{code}', [SyncController::class, 'deletePromo']);
    Route::delete('/categories/{name}', [SyncController::class, 'deleteCategory']);
});

// Rute tes koneksi (opsional)
Route::get('/ping', function() {
    return response()->json(['message' => 'pong']);
});
