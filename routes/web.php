<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Clean1Controller;
use App\Http\Controllers\Clean2Controller;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'viewRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('marketplace')->name('marketplace.')->group(function () {
        Route::get('/', [MarketplaceController::class, 'index'])->name('index');
        Route::get('{collection}', [MarketplaceController::class, 'show'])->name('show');
        Route::post('{collection}/purchase', [PurchaseController::class, 'store']);
        Route::post('{collection}/reviews', [ReviewController::class, 'store']);
    });

    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('index');
        Route::post('/', [PurchaseController::class, 'store'])->name('store');
    });

    Route::prefix('collections')->name('collections.')->group(function () {
        Route::get('/', [CollectionController::class, 'index'])->name('index');
        Route::get('create', [CollectionController::class, 'create'])->name('create');
        Route::post('/', [CollectionController::class, 'store'])->name('store');
        Route::post('import', [UploadController::class, 'store'])->name('import');
        Route::get('{collection}/edit', [CollectionController::class, 'edit'])->name('edit');
        Route::put('{collection}', [CollectionController::class, 'update'])->name('update');
        Route::delete('{collection}', [CollectionController::class, 'destroy'])->name('destroy');
        Route::get('{collection}/export', [CollectionController::class, 'export'])->name('export');
        Route::post('{collection}/clean1', Clean1Controller::class)->name('clean1');
        Route::post('{collection}/clean2', Clean2Controller::class)->name('clean2');
        Route::get('{collection}/contribute', [EntryController::class, 'create'])->name('contribute');
        Route::post('{collection}/entries', [EntryController::class, 'store'])->name('entries');
    });

    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::post('topup', [WalletController::class, 'topup'])->name('topup');
    });

    Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
        Route::post('/', [PaymentMethodController::class, 'store'])->name('store');
        Route::delete('{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
    });

    Route::prefix('verification')->name('verification.')->group(function () {
        Route::get('/', [VerificationController::class, 'index'])->name('index');
        Route::post('/', [VerificationController::class, 'store'])->name('store');
    });

    Route::post('activities/read', [ActivityController::class, 'read'])->name('activities.read');
});
