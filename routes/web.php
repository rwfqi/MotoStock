<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {

    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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
    Route::resource(
        'products',
        ProductController::class
    );
    Route::resource(
        'stock-ins',
        StockInController::class
    );
    Route::resource(
        'stock-outs',
        StockOutController::class
    );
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
    Route::get(
        '/activity-logs',
        [ActivityLogController::class, 'index']
    )->name('activity-logs.index');
});



require __DIR__.'/auth.php';
