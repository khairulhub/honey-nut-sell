<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/lang/{locale}', [HomeController::class, 'switchLang'])->name('lang.switch');

// Public Order Tracking (no login needed)
Route::get('/track', [TrackController::class, 'index'])->name('track.index');
Route::post('/track', [TrackController::class, 'track'])->name('track.track');

// Shop
Route::prefix('shop')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/category/{slug}', [ShopController::class, 'category'])->name('shop.category');
    Route::get('/product/{slug}', [ShopController::class, 'product'])->name('shop.product');
});

// Cart
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::get('/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/count', [CartController::class, 'count'])->name('cart.count');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Account Routes (auth required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('my-orders')->group(function () {
    Route::get('/',                  [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/{orderNumber}',     [AccountController::class, 'orderShow'])->name('account.order-show');
});

/*
|--------------------------------------------------------------------------
| Checkout Routes (auth required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout',        [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',       [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/invoice/{orderNumber}',          [CheckoutController::class, 'invoice'])->name('checkout.invoice');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile',     [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile',    [ProfileController::class, 'update'])->name('profile.update');

        // Site Settings (dynamic homepage content)
        Route::get('/site-settings',   [SiteSettingController::class, 'index'])->name('site-settings.index');
        Route::post('/site-settings',  [SiteSettingController::class, 'update'])->name('site-settings.update');

        // Categories
        Route::resource('categories', CategoryController::class);

        // Products
        Route::resource('products', ProductController::class);

        // Orders
        Route::get('/orders',                 [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',         [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/verify', [OrderController::class, 'verifyPayment'])->name('orders.verify');
        Route::post('/orders/{order}/reject', [OrderController::class, 'rejectPayment'])->name('orders.reject');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

        // Payment Settings
        Route::resource('payment-settings', PaymentSettingController::class);
    });
