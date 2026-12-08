<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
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
    return auth()->check()
        ? redirect()->route('home')
        : redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// --- Categories (Member 1) ---
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});

// --- Suppliers (Ammar) ---
Route::middleware('auth')->group(function () {
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)->except(['show']);
});

// --- Ingredients (Member 3) ---
Route::middleware('auth')->group(function () {
    Route::resource('ingredients', IngredientController::class);
});

// --- Profile (Member 5) ---
Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// --- Stock log (Ammar) ---
Route::middleware('auth')->group(function () {
    Route::get('stock-records/export/pdf', [\App\Http\Controllers\StockRecordController::class, 'exportPdf'])
        ->name('stock-records.pdf');

    Route::resource('stock-records', \App\Http\Controllers\StockRecordController::class)
        ->only(['index', 'create', 'store']);
});

// --- Reports (Member 3) ---
Route::middleware('auth')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.low-stock');
    Route::get('reports/expiring', [ReportController::class, 'expiring'])->name('reports.expiring');
});