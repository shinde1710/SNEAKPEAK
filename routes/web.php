<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:auth');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:auth');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/collections/{slug}', [ProductController::class, 'collection'])->name('collections.show');
Route::get('/brands/{slug}', [ProductController::class, 'brand'])->name('brands.show');
Route::post('/products/{product}/stock-alert', [ProductController::class, 'stockAlert'])->name('products.stock-alert');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply-coupon');
Route::delete('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.remove-coupon');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    // User Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
    
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware('throttle:checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process')->middleware('throttle:checkout');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/failed', [CheckoutController::class, 'failed'])->name('checkout.failed');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/return', [OrderController::class, 'return'])->name('orders.return');
    Route::post('/orders/{order}/exchange', [OrderController::class, 'exchange'])->name('orders.exchange');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Products Management
    Route::resource('products', AdminProductController::class)->middleware('can:manage-products');
    Route::post('products/{product}/variants', [AdminProductController::class, 'addVariant'])->name('products.variants.add');
    Route::put('products/{product}/variants/{variant}', [AdminProductController::class, 'updateVariant'])->name('products.variants.update');
    Route::delete('products/{product}/variants/{variant}', [AdminProductController::class, 'deleteVariant'])->name('products.variants.delete');
    Route::post('products/bulk-update', [AdminProductController::class, 'bulkUpdate'])->name('products.bulk-update');
    
    // Collections & Categories
    Route::get('collections', [AdminProductController::class, 'collections'])->name('collections.index');
    Route::post('collections', [AdminProductController::class, 'storeCollection'])->name('collections.store');
    Route::put('collections/{id}', [AdminProductController::class, 'updateCollection'])->name('collections.update');
    Route::delete('collections/{id}', [AdminProductController::class, 'deleteCollection'])->name('collections.delete');
    
    // Orders Management
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update'])->middleware('can:manage-orders');
    Route::post('orders/{order}/fulfill', [AdminOrderController::class, 'fulfill'])->name('orders.fulfill');
    Route::post('orders/{order}/refund', [AdminOrderController::class, 'refund'])->name('orders.refund');
    Route::post('orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Users Management
    Route::resource('users', AdminUserController::class)->middleware('role:super_admin');
    Route::post('users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
    Route::post('users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');
    
    // Coupons
    Route::resource('coupons', AdminCouponController::class);
    
    // Reports & Analytics
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index')->middleware('can:view-analytics');
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/products', [AdminReportController::class, 'products'])->name('reports.products');
    Route::get('reports/inventory', [AdminReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    
    // Settings
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index')->middleware('role:super_admin');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::put('settings/payment', [AdminSettingController::class, 'updatePayment'])->name('settings.payment');
    Route::put('settings/shipping', [AdminSettingController::class, 'updateShipping'])->name('settings.shipping');
    Route::put('settings/tax', [AdminSettingController::class, 'updateTax'])->name('settings.tax');
});

// Webhook Routes (excluded from CSRF)
Route::post('/webhook/razorpay', [CheckoutController::class, 'razorpayWebhook'])->name('webhook.razorpay');
Route::post('/webhook/stripe', [CheckoutController::class, 'stripeWebhook'])->name('webhook.stripe');
Route::post('/webhook/paypal', [CheckoutController::class, 'paypalWebhook'])->name('webhook.paypal');

// Theme Toggle
Route::post('/theme/toggle', function () {
    $theme = request()->cookie('theme', 'light') === 'light' ? 'dark' : 'light';
    return response()->json(['theme' => $theme])->cookie('theme', $theme, 60 * 24 * 365);
})->name('theme.toggle');
