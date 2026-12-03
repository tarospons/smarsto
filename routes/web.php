<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Cashier\DashboardController;
use App\Http\Controllers\Cashier\KitchenController;
use App\Http\Controllers\Cashier\MenuController;
use App\Http\Controllers\Cashier\PosController;
use App\Http\Controllers\Cashier\ReportController;
use App\Http\Controllers\Cashier\SalesController;
use App\Http\Controllers\Cashier\ShiftController;
use App\Http\Controllers\Cashier\StockController;
use App\Http\Controllers\Member\CartController;
use App\Http\Controllers\Member\CheckoutController;
use App\Http\Controllers\Member\HomeController;
use App\Http\Controllers\Member\OrderController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Cart page can display a temporary guest cart; checkout actions are protected.
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/sync', [CartController::class, 'sync'])->name('cart.sync');

// Member routes
Route::middleware(['auth', 'role:MEMBER'])->group(function (): void {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/orders/{order}/confirm-qris', [CheckoutController::class, 'confirmQris'])->name('orders.confirm-qris');

    Route::get('/orders/active', [OrderController::class, 'active'])->name('orders.active');
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}/status', [OrderController::class, 'statusJson'])->name('orders.status');
    Route::get('/orders/{order}/pdf', [OrderController::class, 'receiptPdf'])->name('orders.pdf');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Cashier & Canteen Operational routes
Route::middleware(['auth', 'role:KASIR'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('cashier.dashboard');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/members/search', [PosController::class, 'searchMembers'])->name('pos.members.search');

    Route::get('/kitchen', [KitchenController::class, 'index'])->name('kitchen.index');
    Route::patch('/kitchen/{order}/status', [KitchenController::class, 'updateStatus'])->name('kitchen.update-status');
    Route::post('/kitchen/{order}/pay', [KitchenController::class, 'confirmPayment'])->name('kitchen.confirm-payment');

    Route::get('/manage/menu', [MenuController::class, 'index'])->name('manage.menu.index');
    Route::get('/manage/menu/create', [MenuController::class, 'create'])->name('manage.menu.create');
    Route::post('/manage/menu', [MenuController::class, 'store'])->name('manage.menu.store');
    Route::get('/manage/menu/{menu}/edit', [MenuController::class, 'edit'])->name('manage.menu.edit');
    Route::put('/manage/menu/{menu}', [MenuController::class, 'update'])->name('manage.menu.update');
    Route::delete('/manage/menu/{menu}', [MenuController::class, 'destroy'])->name('manage.menu.destroy');

    Route::get('/manage/stock', [StockController::class, 'index'])->name('manage.stock.index');
    Route::patch('/manage/stock/{menu}', [StockController::class, 'update'])->name('manage.stock.update');

    Route::get('/pos/shifts', [ShiftController::class, 'index'])->name('pos.shifts.index');
    Route::post('/pos/shifts/open', [ShiftController::class, 'open'])->name('pos.shifts.open');
    Route::get('/pos/shifts/{shift}', [ShiftController::class, 'show'])->name('pos.shifts.show');
    Route::post('/pos/shifts/{shift}/close', [ShiftController::class, 'close'])->name('pos.shifts.close');

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/sales/export', [ReportController::class, 'exportPdf'])->name('reports.sales.export');
});
