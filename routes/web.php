<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockRecordController;
use App\Http\Controllers\SupplierController;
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

Route::get('/home', [HomeController::class, 'index'])->name('home');

// --- Categories (Member 1) ---
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});

// --- Suppliers (Ammar) ---
Route::middleware('auth')->group(function () {
    Route::resource('suppliers', SupplierController::class)->except(['show']);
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
    Route::get('stock-records/export/pdf', [StockRecordController::class, 'exportPdf'])
        ->name('stock-records.pdf');

    Route::resource('stock-records', StockRecordController::class)
        ->only(['index', 'create', 'store']);
});

// --- Reports ---
Route::middleware('auth')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Old report URLs now land on the combined page
    Route::get('reports/low-stock', function (Request $request) {
        return redirect()->route('reports.index', array_filter([
            'status'      => 'Low stock',
            'category_id' => $request->query('category_id'),
        ]));
    })->name('reports.low-stock');

    Route::get('reports/expiring', function (Request $request) {
        $days = (int) $request->query('days');
        if (! in_array($days, [7, 14, 30], true)) {
            $days = 7;
        }

        return redirect()->route('reports.index', [
            'status' => 'Expiring soon',
            'days'   => $days,
        ]);
    })->name('reports.expiring');
});

Route::middleware('auth')->group(function () {

    // Extra routes first
    Route::post('purchase-orders/generate', [PurchaseOrderController::class, 'generate'])
        ->name('purchase-orders.generate');

    Route::post('purchase-orders/{purchase_order}/approve', [PurchaseOrderController::class, 'approve'])
        ->name('purchase-orders.approve');

    Route::get('purchase-orders/{purchase_order}/receive', [PurchaseOrderController::class, 'receiveForm'])
        ->name('purchase-orders.receive.form');

    Route::post('purchase-orders/{purchase_order}/receive', [PurchaseOrderController::class, 'receive'])
        ->name('purchase-orders.receive');

    Route::get('purchase-orders/{purchase_order}/pdf', [PurchaseOrderController::class, 'pdf'])
        ->name('purchase-orders.pdf');

    // Standard routes (no create, no store)
    Route::resource('purchase-orders', PurchaseOrderController::class)
        ->except(['create', 'store']);
});
