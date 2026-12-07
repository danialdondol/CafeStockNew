<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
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
    return view('welcome');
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