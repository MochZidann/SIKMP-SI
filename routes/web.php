<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes — SIKMP Web Dashboard
|--------------------------------------------------------------------------
| These routes are for the web dashboard frontend.
| API routes in routes/api.php are STRICTLY OFF-LIMITS.
|--------------------------------------------------------------------------
*/

// ── Auth ────────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/login/forgot-password', [AuthController::class, 'requestPasswordReset'])->name('login.forgot-password');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to login or dashboard
Route::get('/', function () {
    if (session()->has('auth_user')) {
        $role = session('auth_user.role');
        return match ($role) {
            'ADMIN_SISTEM' => redirect()->route('admin.dashboard'),
            'ADMIN_GUDANG' => redirect()->route('gudang.dashboard'),
            'KASIR' => redirect()->route('kasir.dashboard'),
            'OWNER_PENGAWAS' => redirect()->route('owner.dashboard'),
            default => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
});

// ── ADMIN SISTEM ────────────────────────────────────────────────────────
Route::prefix('admin')->middleware('role:ADMIN_SISTEM')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Web\Admin\DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', \App\Http\Controllers\Web\Admin\UserController::class)->except(['show']);
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\Web\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('users/{user}/toggle-active', [\App\Http\Controllers\Web\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Member Management
    Route::resource('members', \App\Http\Controllers\Web\Admin\MemberController::class)->except(['show']);
    Route::post('members/{member}/toggle-active', [\App\Http\Controllers\Web\Admin\MemberController::class, 'toggleActive'])->name('members.toggle-active');
    Route::get('members-export/excel', [\App\Http\Controllers\Web\Admin\MemberController::class, 'exportExcel'])->name('members.export.excel');
    Route::get('members-export/pdf', [\App\Http\Controllers\Web\Admin\MemberController::class, 'exportPdf'])->name('members.export.pdf');

    // Promo Config
    Route::resource('promos', \App\Http\Controllers\Web\Admin\PromoController::class)->except(['show']);
    Route::post('promos/{promo}/toggle-active', [\App\Http\Controllers\Web\Admin\PromoController::class, 'toggleActive'])->name('promos.toggle-active');

    // Koperasi Profile
    Route::get('/profile', [\App\Http\Controllers\Web\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\Web\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/qris', [\App\Http\Controllers\Web\Admin\ProfileController::class, 'uploadQris'])->name('profile.qris');
    Route::delete('/profile/qris', [\App\Http\Controllers\Web\Admin\ProfileController::class, 'deleteQris'])->name('profile.qris.delete');

    // Audit Logs
    Route::get('/audit-logs', [\App\Http\Controllers\Web\Admin\AuditLogController::class, 'index'])->name('audit-logs');
    Route::get('/audit-logs/export/excel', [\App\Http\Controllers\Web\Admin\AuditLogController::class, 'exportExcel'])->name('audit-logs.export.excel');
    Route::get('/audit-logs/export/pdf', [\App\Http\Controllers\Web\Admin\AuditLogController::class, 'exportPdf'])->name('audit-logs.export.pdf');

    // Database Management
    Route::get('/database', [\App\Http\Controllers\Web\Admin\DatabaseController::class, 'index'])->name('database');
    Route::get('/database/export', [\App\Http\Controllers\Web\Admin\DatabaseController::class, 'export'])->name('database.export');
    Route::post('/database/import', [\App\Http\Controllers\Web\Admin\DatabaseController::class, 'import'])->name('database.import');
});

// ── ADMIN GUDANG ────────────────────────────────────────────────────────
Route::prefix('gudang')->middleware('role:ADMIN_GUDANG')->name('gudang.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Web\Gudang\DashboardController::class, 'index'])->name('dashboard');

    // Product Management
    Route::get('/products/barcode/{barcode}', [\App\Http\Controllers\Web\Gudang\ProductController::class, 'getByBarcode'])->name('products.by-barcode');
    Route::resource('products', \App\Http\Controllers\Web\Gudang\ProductController::class)->except(['show']);
    Route::get('products-export/excel', [\App\Http\Controllers\Web\Gudang\ProductController::class, 'exportExcel'])->name('products.export.excel');

    // Category Management
    Route::resource('categories', \App\Http\Controllers\Web\Gudang\CategoryController::class)->except(['show']);

    // Stock Management
    Route::get('/stock', [\App\Http\Controllers\Web\Gudang\StockController::class, 'index'])->name('stock');
    Route::post('/stock/{product}/in', [\App\Http\Controllers\Web\Gudang\StockController::class, 'stockIn'])->name('stock.in');
    Route::post('/stock/{product}/adjust', [\App\Http\Controllers\Web\Gudang\StockController::class, 'stockAdjust'])->name('stock.adjust');

    // Stock Mutation Reports
    Route::get('/reports', [\App\Http\Controllers\Web\Gudang\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export/excel', [\App\Http\Controllers\Web\Gudang\ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/chart-data', [\App\Http\Controllers\Web\Gudang\ReportController::class, 'chartData'])->name('reports.chart-data');

    // Shared modules (Members & Promos — reused from Admin logic)
    Route::resource('members', \App\Http\Controllers\Web\Admin\MemberController::class)->except(['show'])->names([
        'index' => 'members.index',
        'create' => 'members.create',
        'store' => 'members.store',
        'edit' => 'members.edit',
        'update' => 'members.update',
        'destroy' => 'members.destroy',
    ]);
    Route::resource('promos', \App\Http\Controllers\Web\Admin\PromoController::class)->except(['show'])->names([
        'index' => 'promos.index',
        'create' => 'promos.create',
        'store' => 'promos.store',
        'edit' => 'promos.edit',
        'update' => 'promos.update',
        'destroy' => 'promos.destroy',
    ]);
});

// ── KASIR ────────────────────────────────────────────────────────────────
Route::prefix('kasir')->middleware('role:KASIR')->name('kasir.')->group(function () {
    Route::get('/retur', fn() => redirect()->route('kasir.retur-barang.index'))->name('retur');
    Route::get('retur-barang/sale-items/{sale}', [\App\Http\Controllers\Web\Kasir\ReturBarangController::class, 'getSaleItems'])->name('retur-barang.sale-items');
    Route::resource('retur-barang', \App\Http\Controllers\Web\Kasir\ReturBarangController::class);
    Route::get('/dashboard', [\App\Http\Controllers\Web\Kasir\DashboardController::class, 'index'])->name('dashboard');

    // Point of Sale
    Route::get('/pos', [\App\Http\Controllers\Web\Kasir\PosController::class, 'index'])->name('pos');
    Route::post('/pos/checkout', [\App\Http\Controllers\Web\Kasir\PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/products', [\App\Http\Controllers\Web\Kasir\PosController::class, 'getProducts'])->name('pos.products');
    Route::post('/pos/validate-promo', [\App\Http\Controllers\Web\Kasir\PosController::class, 'validatePromo'])->name('pos.validate-promo');
    Route::get('/pos/receipt/{sale}', [\App\Http\Controllers\Web\Kasir\PosController::class, 'receipt'])->name('pos.receipt');
    Route::post('/pos/quick-product', [\App\Http\Controllers\Web\Kasir\PosController::class, 'quickStoreProduct'])->name('pos.quick-product');
    Route::post('/pos/quick-member', [\App\Http\Controllers\Web\Kasir\PosController::class, 'quickStoreMember'])->name('pos.quick-member');

    // Products (view only)
    Route::get('/products', [\App\Http\Controllers\Web\Kasir\ProductController::class, 'index'])->name('products');

    // Sales Reports
    Route::get('/reports', [\App\Http\Controllers\Web\Kasir\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/chart-data', [\App\Http\Controllers\Web\Kasir\ReportController::class, 'chartData'])->name('reports.chart-data');
    Route::get('/reports/export/pdf', [\App\Http\Controllers\Web\Kasir\ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/receipt/{sale}', [\App\Http\Controllers\Web\Kasir\ReportController::class, 'receiptPdf'])->name('reports.receipt');
});

// ── OWNER / PENGAWAS ────────────────────────────────────────────────────
Route::prefix('owner')->middleware('role:OWNER_PENGAWAS')->name('owner.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Web\Owner\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [\App\Http\Controllers\Web\Owner\DashboardController::class, 'chartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/export/pdf', [\App\Http\Controllers\Web\Owner\DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');
    Route::get('/dashboard/export/excel', [\App\Http\Controllers\Web\Owner\DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');

    // Sales Report
    Route::get('/sales-report', [\App\Http\Controllers\Web\Owner\SalesReportController::class, 'index'])->name('sales-report');
    Route::get('/sales-report/chart-data', [\App\Http\Controllers\Web\Owner\SalesReportController::class, 'chartData'])->name('sales-report.chart-data');
    Route::get('/sales-report/export/excel', [\App\Http\Controllers\Web\Owner\SalesReportController::class, 'exportExcel'])->name('sales-report.export.excel');
    Route::get('/sales-report/export/pdf', [\App\Http\Controllers\Web\Owner\SalesReportController::class, 'exportPdf'])->name('sales-report.export.pdf');

    // Stock Report
    Route::get('/stock-report', [\App\Http\Controllers\Web\Owner\StockReportController::class, 'index'])->name('stock-report');
    Route::get('/stock-report/chart-data', [\App\Http\Controllers\Web\Owner\StockReportController::class, 'chartData'])->name('stock-report.chart-data');
    Route::get('/stock-report/export/excel', [\App\Http\Controllers\Web\Owner\StockReportController::class, 'exportExcel'])->name('stock-report.export.excel');
    Route::get('/stock-report/export/pdf', [\App\Http\Controllers\Web\Owner\StockReportController::class, 'exportPdf'])->name('stock-report.export.pdf');

    // Inventory Health
    Route::get('/inventory-health', [\App\Http\Controllers\Web\Owner\InventoryHealthController::class, 'index'])->name('inventory-health');
});

// ── Settings API (shared, for AJAX calls from dashboard) ────────────────
Route::middleware('role:ADMIN_SISTEM,ADMIN_GUDANG,KASIR,OWNER_PENGAWAS')->group(function () {
    Route::get('/api-web/settings', function () {
        return response()->json(\App\Models\Setting::first());
    })->name('web.settings');
});
