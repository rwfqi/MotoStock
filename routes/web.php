<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');

});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
)
->middleware('auth')
->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'products',
        ProductController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Stock In
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'stock-ins',
        StockInController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Stock Out
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'stock-outs',
        StockOutController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reports/stock-in',
        [ReportController::class, 'stockIn']
    )->name('reports.stock-in');

    Route::get(
        '/reports/stock-out',
        [ReportController::class, 'stockOut']
    )->name('reports.stock-out');

    Route::get(
        '/reports/stock-in/export',
        [ReportController::class, 'exportStockIn']
    )->name('reports.stock-in.export');

    Route::get(
        '/reports/stock-out/export',
        [ReportController::class, 'exportStockOut']
    )->name('reports.stock-out.export');

    Route::get(
        '/reports/stock-in/pdf',
        [ReportController::class, 'exportStockInPdf']
    )->name('reports.stock-in.pdf');

    Route::get(
        '/reports/stock-out/pdf',
        [ReportController::class, 'exportStockOutPdf']
    )->name('reports.stock-out.pdf');

    Route::get(
        '/reports/stock-in/print',
        [ReportController::class, 'printStockIn']
    )->name('reports.stock-in.print');

    Route::get(
        '/reports/stock-out/print',
        [ReportController::class, 'printStockOut']
    )->name('reports.stock-out.print');

});

/*
|--------------------------------------------------------------------------
| Admin Only Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'admin'
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'categories',
        CategoryController::class
    );

    Route::get(
        '/categories-trash',
        [CategoryController::class, 'trash']
    )->name('categories.trash');

    Route::put(
        '/categories/{id}/restore',
        [CategoryController::class, 'restore']
    )->name('categories.restore');

    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'users',
        UserController::class
    );

    /*
    |--------------------------------------------------------------------------
    | Activity Logs
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/activity-logs',
        [ActivityLogController::class, 'index']
    )->name('activity-logs.index');

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';