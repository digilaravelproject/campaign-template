<?php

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
    Route::post('/register', [ThemeApiController::class, 'register'])->name('api.register');
    Route::post('/login', [ThemeApiController::class, 'login'])->name('api.login');

    Route::get('/products', [ThemeApiController::class, 'products'])->name('api.products.index');
    Route::get('/products/{id}', [ThemeApiController::class, 'productShow'])
        ->whereNumber('id')
        ->name('api.products.show');

    Route::middleware('api.auth')->group(function () {
        Route::get('/profile', [ThemeApiController::class, 'profile'])->name('api.profile.show');
        Route::match(['put', 'patch', 'post'], '/profile', [ThemeApiController::class, 'updateProfile'])
            ->name('api.profile.update');
    });
});
