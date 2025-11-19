<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminController;

/* Public pages */
Route::get('/', function () {
    return view('welcome');
})->name('home');

/* Authentication */
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register');


/* Logout - used by the layout */
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

/* Protected dashboard */
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/flash-sale', [FlashSaleController::class, 'index'])->name('flash.sale')->middleware('auth');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show')->middleware('auth');
Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers')->middleware('auth');
Route::post('/vouchers/claim', [VoucherController::class, 'claim'])->name('vouchers.claim')->middleware('auth');
Route::get('/invoice', [InvoiceController::class, 'show'])->name('invoice')->middleware('auth');
Route::post('/favorite/toggle', [FavoriteController::class, 'toggle'])->name('favorite.toggle')->middleware('auth');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout')->middleware('auth');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process')->middleware('auth');
Route::get('/checkout/success', function(){ return view('checkout_success'); })->name('checkout.success')->middleware('auth');

/* Cart (session-based simple implementation) */
Route::get('/cart', [CartController::class, 'index'])->name('cart')->middleware('auth');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add')->middleware('auth');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update')->middleware('auth');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove')->middleware('auth');

/* Admin */
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('auth');
// Admin product management (demo, session-backed)
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products')->middleware('auth');
Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create')->middleware('auth');
Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store')->middleware('auth');
Route::get('/admin/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit')->middleware('auth');
Route::post('/admin/products/{id}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update')->middleware('auth');
Route::post('/admin/products/{id}/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete')->middleware('auth');
// Admin users & other features
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users')->middleware('auth');
Route::post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete')->middleware('auth');
Route::get('/admin/features', [AdminController::class, 'features'])->name('admin.features')->middleware('auth');

