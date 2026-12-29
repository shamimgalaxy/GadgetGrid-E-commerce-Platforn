<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GadgetGridController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BannerController;

// Website (public)
Route::get('/', [GadgetGridController::class, 'index'])->name('home.index');
Route::get('/category', [GadgetGridController::class, 'category'])->name('product-category');
Route::get('/detail', [GadgetGridController::class, 'detail'])->name('product-detail');
Route::get('/show-cart', [CartController::class, 'index'])->name('show-cart');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::middleware('auth:customer')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment/{order}', [CheckoutController::class, 'pay'])->middleware('throttle:10,1')->name('checkout.pay');
});
Route::post('/review/{product}', [ReviewController::class, 'store'])->middleware('throttle:5,1')->name('review.store');

// Payment gateway callbacks (public)
// No session or CSRF here, so the gateway's POST can't replace the customer's login and cart.
Route::prefix('payment')->name('payment.')->withoutMiddleware('web')->group(function () {
    Route::post('/success', [PaymentController::class, 'success'])->name('success');
    Route::post('/fail', [PaymentController::class, 'fail'])->name('fail');
    Route::post('/cancel', [PaymentController::class, 'cancel'])->name('cancel');
    Route::post('/ipn', [PaymentController::class, 'ipn'])->name('ipn');
});

// Payment result page (protected by the signed URL from PaymentController)
Route::get('/checkout/result/{order}', [CheckoutController::class, 'result'])->middleware('signed')->name('checkout.result');

// Customer account (storefront)
Route::prefix('account')->name('account.')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');

    Route::get('/otp/verify', [CustomerAuthController::class, 'showVerify'])->name('otp.form');
    Route::post('/otp/verify', [CustomerAuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp.verify');
    Route::post('/otp/resend', [CustomerAuthController::class, 'resendOtp'])->middleware('throttle:10,1')->name('otp.resend');

    Route::middleware('auth:customer')->group(function () {
        Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    });
});

// Admin (web guard only, customers cannot enter)
Route::middleware(['auth:web', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Category
    Route::controller(CategoryController::class)
        ->prefix('category')
        ->name('category.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::get('/add', 'add')->name('add');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{category}', 'edit')->name('edit');
            Route::put('/update/{category}', 'update')->name('update');
            Route::delete('/delete/{category}', 'destroy')->name('destroy');
        });

    // Sub Category
    Route::controller(SubCategoryController::class)
        ->prefix('sub-category')
        ->name('sub-category.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{subCategory}', 'edit')->name('edit');
            Route::put('/update/{subCategory}', 'update')->name('update');
            Route::delete('/delete/{subCategory}', 'destroy')->name('destroy');
        });

    // Brand
    Route::controller(BrandController::class)
        ->prefix('brand')
        ->name('brand.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{brand}', 'edit')->name('edit');
            Route::put('/update/{brand}', 'update')->name('update');
            Route::delete('/delete/{brand}', 'destroy')->name('destroy');
        });

    // Unit
    Route::controller(UnitController::class)
        ->prefix('unit')
        ->name('unit.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{unit}', 'edit')->name('edit');
            Route::put('/update/{unit}', 'update')->name('update');
            Route::delete('/delete/{unit}', 'destroy')->name('destroy');
        });

    // Color
    Route::controller(ColorController::class)
        ->prefix('color')
        ->name('color.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{color}', 'edit')->name('edit');
            Route::put('/update/{color}', 'update')->name('update');
            Route::delete('/delete/{color}', 'destroy')->name('destroy');
        });

    // Size
    Route::controller(SizeController::class)
        ->prefix('size')
        ->name('size.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{size}', 'edit')->name('edit');
            Route::put('/update/{size}', 'update')->name('update');
            Route::delete('/delete/{size}', 'destroy')->name('destroy');
        });

    // Product
    Route::controller(ProductController::class)
        ->prefix('product')
        ->name('product.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{product}', 'edit')->name('edit');
            Route::put('/update/{product}', 'update')->name('update');
            Route::delete('/delete/{product}', 'destroy')->name('destroy');
        });

    Route::resource('banner', BannerController::class)->except(['create', 'show']);

    // Admin User
    Route::controller(UserController::class)
        ->prefix('user')
        ->name('user.')
        ->group(function () {
            Route::get('/index', 'index')->name('index');
            Route::get('/manage', 'manage')->name('manage');
            Route::post('/new', 'new')->name('new');
            Route::get('/edit/{user}', 'edit')->name('edit');
            Route::put('/update/{user}', 'update')->name('update');
            Route::delete('/delete/{user}', 'destroy')->name('destroy');
        });

    // Customer management (admin)
    Route::controller(CustomerController::class)
        ->prefix('customer')
        ->name('customer.')
        ->group(function () {
            Route::get('/manage', 'manage')->name('manage');
            Route::get('/show/{customer}', 'show')->name('show');
            Route::put('/status/{customer}', 'toggleStatus')->name('status');
        });
});

// Admin profile
Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/search', [\App\View\Components\HeaderSearch::class, 'results'])->name('search.index');
Route::get('/search/suggest', [\App\View\Components\HeaderSearch::class, 'suggest'])
    ->middleware('throttle:90,1')->name('search.suggest');


Route::view('/about-us', 'website.about')->name('about');
Route::view('/faq', 'website.faq')->name('faq');

require __DIR__ . '/auth.php';