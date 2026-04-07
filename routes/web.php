<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\ProductController as UserProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [UserProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [UserProductController::class, 'show'])->name('product.detail');
Route::get('/product/{id}/detail', [UserProductController::class, 'getProductDetail'])->name('product.detail.json');
Route::get('/about', function () { return view('user.about'); })->name('about');

// Category routes
Route::get('/category/{category}', [UserProductController::class, 'byCategory'])->name('products.category');


// Search routes
Route::get('/products/search', [UserProductController::class, 'search'])->name('products.search');
Route::get('/api/products/search', [UserProductController::class, 'apiSearch'])->name('api.products.search');
// Add this route
Route::get('/products/category/{category}', [App\Http\Controllers\User\ProductController::class, 'byCategory'])->name('products.category');
// Auth routes
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Cart routes with ice and sugar options
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear/all', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/order/success', [CheckoutController::class, 'success'])->name('order.success');
    
    // User profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // User orders routes
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('my-orders');
    Route::get('/my-orders/{order}', [UserOrderController::class, 'show'])->name('my-orders.show');
    Route::get('/my-orders/track/{order}', [UserOrderController::class, 'track'])->name('my-orders.track');
});

// Admin routes (require authentication and admin role)
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('index');
    
    // Product management with categories
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('/products/category/{category}', [App\Http\Controllers\Admin\ProductController::class, 'byCategory'])->name('products.by-category');
    Route::post('/products/bulk-delete', [App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    
    // Order management
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/invoice/{order}', [App\Http\Controllers\Admin\OrderController::class, 'generateInvoice'])->name('orders.invoice');
    
    // User management
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-admin', [App\Http\Controllers\Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::post('/users/{user}/reset-password', [App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/bulk-delete', [App\Http\Controllers\Admin\UserController::class, 'bulkDelete'])->name('users.bulk-delete');
    
    // Slideshow management
    Route::get('/slides', [App\Http\Controllers\Admin\SlideController::class, 'index'])->name('slides.index');
    Route::get('/slides/create', [App\Http\Controllers\Admin\SlideController::class, 'create'])->name('slides.create');
    Route::post('/slides', [App\Http\Controllers\Admin\SlideController::class, 'store'])->name('slides.store');
    Route::get('/slides/{slide}/edit', [App\Http\Controllers\Admin\SlideController::class, 'edit'])->name('slides.edit');
    Route::put('/slides/{slide}', [App\Http\Controllers\Admin\SlideController::class, 'update'])->name('slides.update');
    Route::delete('/slides/{slide}', [App\Http\Controllers\Admin\SlideController::class, 'destroy'])->name('slides.destroy');
    Route::post('/slides/reorder', [App\Http\Controllers\Admin\SlideController::class, 'reorder'])->name('slides.reorder');
    
    // Reports
    Route::get('/reports/sales', [App\Http\Controllers\Admin\ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/products', [App\Http\Controllers\Admin\ReportController::class, 'products'])->name('reports.products');
    Route::get('/reports/categories', [App\Http\Controllers\Admin\ReportController::class, 'categories'])->name('reports.categories');
    Route::get('/reports/export/{type}', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
});

// Additional public routes
Route::get('/contact', function () { return view('user.contact'); })->name('contact');
Route::post('/contact', [App\Http\Controllers\User\ContactController::class, 'send'])->name('contact.send');
Route::get('/faq', function () { return view('user.faq'); })->name('faq');
Route::get('/terms', function () { return view('user.terms'); })->name('terms');
Route::get('/privacy', function () { return view('user.privacy'); })->name('privacy');