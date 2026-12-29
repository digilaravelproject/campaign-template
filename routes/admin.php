<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LgbtqController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\MobileController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\ThemeAppearanceController;
use App\Http\Controllers\Admin\ThemeContextController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::middleware(['auth:admin', 'admin.theme'])->group(function () {
        Route::controller(MobileController::class)->prefix('mobile')->name('mobile.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('settings', 'settings')->name('settings');
            Route::post('requests/{id}', 'review')->name('review');
            Route::post('tickets/{id}', 'reply')->name('reply');
            Route::post('notice', 'notice')->name('notice');
        });
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('theme-context', [ThemeContextController::class, 'update'])->name('theme_context.update');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('stats/refresh', [DashboardController::class, 'refreshStats'])->name('dashboard.stats_refresh');

        Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
        Route::get('products/out-of-stock', [ProductController::class, 'outOfStock'])->name('products.out_of_stock');
        Route::get('products/top-selling', [ProductController::class, 'topSelling'])->name('products.top_selling');
        Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
        Route::post('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force_delete');
        Route::get('products/bulk-import', [ProductController::class, 'bulkImportForm'])->name('products.bulk_import');
        Route::post('products/bulk-import', [ProductController::class, 'bulkImportStore'])->name('products.bulk_import.store');
        Route::get('products/bulk-import/sample', [ProductController::class, 'downloadSampleCsv'])->name('products.bulk_import.sample');
        Route::get('products/bulk-import/template', [ProductController::class, 'downloadTemplateCsv'])->name('products.bulk_import.template');
        Route::get('products/bulk-import/ref/{type}', [ProductController::class, 'downloadReferenceCsv'])->name('products.bulk_import.ref');
        Route::get('products/bulk-export', [ProductController::class, 'bulkExportForm'])->name('products.bulk_export');
        Route::post('products/bulk-export', [ProductController::class, 'bulkExportDownload'])->name('products.bulk_export.download');
        Route::get('products/reviews', [ProductController::class, 'reviews'])->name('products.reviews');
        Route::post('products/reviews/{review}/status', [ProductController::class, 'updateReviewStatus'])->name('products.reviews.status');
        Route::delete('products/reviews/{review}', [ProductController::class, 'destroyReview'])->name('products.reviews.destroy');

        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/duplicate', [ProductController::class, 'duplicate'])->name('products.duplicate');
        Route::post('products/{product}/toggle-publish', [ProductController::class, 'togglePublish'])->name('products.toggle_publish');
        Route::post('products/{product}/generate-variants', [ProductController::class, 'generateVariants'])->name('products.generate_variants');
        Route::delete('products/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('brands', BrandController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('attributes', AttributeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('attributes/{attribute}/values', [AttributeController::class, 'values'])->name('attributes.values');
        Route::post('attributes/{attribute}/values', [AttributeController::class, 'addValue'])->name('attributes.values.store');
        Route::put('attributes/values/{value}', [AttributeController::class, 'updateValue'])->name('attributes.values.update');
        Route::delete('attributes/values/{value}', [AttributeController::class, 'destroyValue'])->name('attributes.values.destroy');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::resource('users', UserController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::get('orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/tracking', [OrderController::class, 'updateTracking'])->name('orders.tracking');
        Route::post('orders/{order}/shiprocket', [OrderController::class, 'createShiprocket'])->name('orders.shiprocket.create');
        Route::post('orders/{order}/shiprocket/sync', [OrderController::class, 'syncShiprocket'])->name('orders.shiprocket.sync');
        Route::post('orders/{order}/shiprocket/cancel', [OrderController::class, 'cancelShiprocket'])->name('orders.shiprocket.cancel');

        Route::resource('coupons', CouponController::class)->except(['show']);
        Route::post('coupons/{coupon}/toggle', [CouponController::class, 'toggleStatus'])->name('coupons.toggle');

        Route::resource('offers', OfferController::class)->except(['show']);
        Route::post('offers/{offer}/toggle', [OfferController::class, 'toggleStatus'])->name('offers.toggle');

        Route::get('lgbtq-banners', [LgbtqController::class, 'bannersIndex'])->name('lgbtq_banners.index');
        Route::get('lgbtq-banners/create', [LgbtqController::class, 'bannersCreate'])->name('lgbtq_banners.create');
        Route::get('lgbtq-banners/{banner}/edit', [LgbtqController::class, 'bannersEdit'])->name('lgbtq_banners.edit');
        Route::resource('shipping', ShippingMethodController::class)->only(['index', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['shipping' => 'shippingMethod']);
        Route::resource('banners', BannerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::patch('banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');

        Route::get('lgbtq', [LgbtqController::class, 'index'])->name('lgbtq.index');
        Route::post('lgbtq/collections', [LgbtqController::class, 'storeCollection'])->name('lgbtq.collections.store');
        Route::put('lgbtq/collections/{collection}', [LgbtqController::class, 'updateCollection'])->name('lgbtq.collections.update');
        Route::delete('lgbtq/collections/{collection}', [LgbtqController::class, 'destroyCollection'])->name('lgbtq.collections.destroy');
        Route::post('lgbtq/banners', [LgbtqController::class, 'storePromoBanner'])->name('lgbtq.banners.store');
        Route::put('lgbtq/banners/{banner}', [LgbtqController::class, 'updatePromoBanner'])->name('lgbtq.banners.update');
        Route::delete('lgbtq/banners/{banner}', [LgbtqController::class, 'destroyPromoBanner'])->name('lgbtq.banners.destroy');

        Route::resource('pages', PageController::class)->only(['index', 'store', 'destroy']);

        Route::prefix('services')->name('services.')->controller(ServiceController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('page', 'updatePage')->name('page.update');
            Route::post('/', 'store')->name('store');
            Route::put('{service}', 'update')->name('update');
            Route::patch('{service}/toggle', 'toggle')->name('toggle');
            Route::delete('{service}', 'destroy')->name('destroy');
        });

        Route::prefix('appearance')->name('appearance.')->controller(ThemeAppearanceController::class)->group(function () {
            Route::get('themes', 'themes')->name('themes');
            Route::get('themes/{theme}/customize/{page?}', 'customize')->name('customize');
            Route::get('themes/{theme}/pages/{page}/document', 'document')->name('document');
            Route::post('themes/{theme}/customize/{page}/preview-draft', 'previewDraft')->name('preview_draft');
            Route::post('themes/{theme}/customize/{page}/publish', 'publish')->name('publish');
            Route::post('themes/{theme}/customize/{page}/reset', 'resetPage')->name('reset');
            Route::post('themes/{theme}/upload-image', 'uploadImage')->name('upload_image');
        });

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/gokwik/test', [SettingController::class, 'testGoKwik'])->name('settings.gokwik.test');
        Route::post('settings/sms/test', [SettingController::class, 'testSms'])->name('settings.sms.test');

        Route::get('profile', [AuthController::class, 'profile'])->name('profile');
        Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::put('profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

        Route::get('logs/sms', [LogController::class, 'smsLogs'])->name('logs.sms');
        Route::get('logs/payments', [LogController::class, 'paymentLogs'])->name('logs.payments');
    });
});
