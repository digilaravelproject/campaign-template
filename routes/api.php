<?php

use App\Http\Controllers\Api\MobileAppController;
use App\Http\Controllers\Api\MobileCheckoutController;
use App\Http\Controllers\Api\MobileOrderController;
use App\Http\Controllers\Api\ThemeApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Unified Theme API Routes
|--------------------------------------------------------------------------
|
| All endpoints below (except /api/themes) require `theme_name` (in body,
| query string, or X-Theme-Name header) to scope data to that theme.
|
*/

Route::get('/themes', [ThemeApiController::class, 'themes'])->name('api.themes');

Route::middleware('api.theme')->group(function () {
    Route::controller(MobileAppController::class)->group(function () {
        Route::get('app-config', 'config');
        Route::get('pages', 'pages');
        Route::get('pages/{slug}', 'page');
        Route::get('faqs', 'faqs');
        Route::get('support', 'support');
        Route::middleware('api.auth')->group(function () {
            Route::post('fcm-token', 'device');
            Route::delete('fcm-token', 'removeDevice');
            Route::get('notifications', 'notices');
            Route::post('notifications/{id}/read', 'read')->whereNumber('id');
            Route::get('support/tickets', 'tickets');
            Route::post('support/tickets', 'ticket')->middleware('throttle:10,1');
        });
    });
    Route::post('/register', [ThemeApiController::class, 'register'])->name('api.register');
    Route::post('/login', [ThemeApiController::class, 'login'])->name('api.login');
    Route::post('/forgot-password', [ThemeApiController::class, 'forgotPassword'])->name('api.password.forgot');
    Route::post('/verify-otp', [ThemeApiController::class, 'verifyOtp'])->name('api.password.verify-otp');
    Route::post('/reset-password', [ThemeApiController::class, 'resetPassword'])->name('api.password.reset');

    Route::get('/banners', [ThemeApiController::class, 'banners'])->name('api.banners.index');
    Route::get('/categories', [ThemeApiController::class, 'categories'])->name('api.categories.index');
    Route::get('/products', [ThemeApiController::class, 'products'])->name('api.products.index');
    Route::get('/categories/{id}/products', [ThemeApiController::class, 'categoryProducts'])
        ->whereNumber('id')
        ->name('api.categories.products');
    Route::get('/products/search', [ThemeApiController::class, 'searchProducts'])->name('api.products.search');
    Route::get('/products/{id}', [ThemeApiController::class, 'productShow'])
        ->whereNumber('id')
        ->name('api.products.show');

    Route::middleware('api.auth')->group(function () {
        Route::controller(MobileCheckoutController::class)->group(function () {
            Route::get('checkout/options', 'options');
            Route::post('addresses', 'saveAddress')->middleware('throttle:20,1');
            Route::get('coupons', 'coupons');
            Route::post('coupons/apply', 'apply');
            Route::post('checkout', 'create')->middleware('throttle:10,1');
            Route::post('payments/verify', 'verify')->middleware('throttle:30,1');
        });
        Route::controller(MobileOrderController::class)->group(function () {
            Route::get('orders', 'index');
            Route::get('orders/{number}', 'show');
            Route::get('orders/{number}/tracking', 'tracking');
            Route::post('orders/{number}/cancel', 'cancel');
            Route::post('orders/{number}/requests', 'requestReturn');
            Route::get('orders/{number}/invoice', 'invoice');
        });
        Route::post('/logout', [ThemeApiController::class, 'logout'])->name('api.logout');
        Route::get('/profile', [ThemeApiController::class, 'profile'])->name('api.profile.show');
        Route::match(['put', 'patch', 'post'], '/profile', [ThemeApiController::class, 'updateProfile'])
            ->name('api.profile.update');
        Route::post('/change-password', [ThemeApiController::class, 'changePassword'])->name('api.password.change');
        Route::delete('/account', [ThemeApiController::class, 'deleteAccount'])->name('api.account.delete');

        Route::get('/wishlist', [ThemeApiController::class, 'wishlist'])->name('api.wishlist.index');
        Route::post('/wishlist/toggle', [ThemeApiController::class, 'toggleWishlist'])->name('api.wishlist.toggle');
        Route::delete('/wishlist/{productId}', [ThemeApiController::class, 'removeWishlist'])
            ->whereNumber('productId')
            ->name('api.wishlist.remove');

        Route::get('/cart', [ThemeApiController::class, 'cart'])->name('api.cart.index');
        Route::post('/cart', [ThemeApiController::class, 'addToCart'])->name('api.cart.add');
        Route::match(['put', 'patch'], '/cart/{cartId}', [ThemeApiController::class, 'updateCartQuantity'])
            ->whereNumber('cartId')
            ->name('api.cart.update');
        Route::delete('/cart/{cartId}', [ThemeApiController::class, 'removeFromCart'])
            ->whereNumber('cartId')
            ->name('api.cart.remove');
        Route::delete('/cart', [ThemeApiController::class, 'clearCart'])->name('api.cart.clear');
    });
});
