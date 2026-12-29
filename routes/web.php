<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GoKwikController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ThemeCartController;
use App\Http\Controllers\ThemeCustomerController;
use App\Http\Controllers\HyperController;
use App\Http\Controllers\MinimalController;
use App\Http\Controllers\PreciousController;
use App\Http\Controllers\VeenaNewController;
use Illuminate\Support\Facades\Route;

// Storefront Pages
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/lgbtq', 'lgbtq')->name('lgbtq');
    Route::get('/categories', 'categories')->name('categories');
    Route::get('/brands', 'brands')->name('brands');
    Route::get('/offers', 'offers')->name('offers');
    Route::get('/offer-products', 'offers')->name('offer.products');
    Route::get('/track-order', 'orderTrack')->name('order.track');
    Route::post('/track-order', 'orderTrack')->name('track.order');
    Route::get('/about-us', 'about')->name('about');
    Route::get('/our-services', 'services')->name('services');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact-submit', 'contactSubmit')->name('contact.submit');
    Route::get('/policy/{slug}', 'policyPages')->name('policy.pages');
    Route::post('/subscribe', 'subscribe')->name('subscribe');
    Route::post('/popup-submit', 'popupSubmit')->name('popup.submit');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::get('/cookie-policy', 'cookiePolicy')->name('cookie.policy');
});

// Products & Catalog
Route::middleware('storefront.theme')->controller(ProductController::class)->group(function () {
    Route::get('/products', 'products')->name('product.all');
    Route::get('/products/{slug}', 'productByCategory')->name('product.by.category');
    Route::get('/category/{slug}/{id?}', fn (string $slug) => redirect()->route('product.by.category', $slug));
    Route::get('/product/{slug?}', 'productDetails')->name('product.detail');
    Route::get('/product/{slug}/stock-by-variant', 'stockByVariant')->name('product.variant.stock');
    Route::get('/images-by-variant/{productId}', 'imagesByVariant')->name('product.variant.image');
    Route::post('/product/{productId}/review', 'submitReview')->name('product.review.store');

    // Recently Viewed Products
    Route::post('/recently-viewed/remove', 'removeRecentlyViewed')->name('recently-viewed.remove');
    Route::post('/recently-viewed/clear', 'clearRecentlyViewed')->name('recently-viewed.clear');
    Route::get('/recently-viewed', 'getRecentlyViewed')->name('recently-viewed.list');
});

// Cart & Coupons
Route::middleware('storefront.theme')->controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.page');
    Route::post('/add-to-cart/{productId?}', 'add')->name('cart.add');
    Route::get('/cart/partial', 'partial')->name('cart.partial');
    Route::post('/cart-update/{id?}', 'update')->name('cart.update');
    Route::post('/remove-from-cart/{id?}', 'remove')->name('cart.remove');
    Route::get('/cart-shortlist', 'shortlist')->name('cart.shortlist');
    Route::get('/cart-items-count', 'itemsCount')->name('cart.items.count');
    Route::get('/cart-subtotal', 'subtotal')->name('cart.items.subtotal');
    Route::post('/apply-coupon', 'applyCoupon')->name('cart.coupon.apply');
    Route::post('/remove-coupon', 'removeCoupon')->name('cart.coupon.remove');
});

// Wishlist & Compare
Route::controller(WishlistController::class)->group(function () {
    Route::get('/wishlist', 'index')->name('wishlist.page');
    Route::post('/add-to-wishlist/{productId?}', 'add')->name('wishlist.add');
    Route::post('/remove-from-wishlist/{id?}', 'remove')->name('wishlist.remove');
    Route::get('/wishlist-items-count', 'itemsCount')->name('wishlist.items.count');
    Route::get('/wishlist-shortlist', 'shortlist')->name('wishlist.shortlist');
    Route::post('/add-to-compare/{productId?}', 'compareAdd')->name('compare.add');
    Route::get('/compare-count', 'compareCount')->name('compare.count');
    Route::get('/compare-wishlist-cart-data', 'compareWishlistCartData')->name('product.compare.wishlist.cart.data');
});

// Checkout, Razorpay & GoKwik
Route::middleware('storefront.theme')->controller(CheckoutController::class)->group(function () {
    Route::get('/checkout', 'index')->name('checkout.index');
    Route::get('/checkout/shipping-info', 'shippingInfo')->name('checkout.shipping.info');
    Route::post('/checkout/guest-info', 'storeGuestInfo')->name('checkout.guest.info.store');
    Route::post('/checkout/guest-shipping-info', 'storeShippingInfo')->name('checkout.guest.shipping.info.store');
    Route::post('/checkout/shipping-info', 'storeShippingInfo')->name('checkout.shipping.info.add');
    Route::get('/checkout/delivery-methods', 'deliveryMethods')->name('checkout.delivery.methods');
    Route::post('/checkout/delivery-methods', 'selectDeliveryMethod')->name('checkout.delivery.method.add');
    Route::get('/checkout/payment-methods', 'paymentMethods')->name('checkout.payment.methods');
    Route::post('/checkout/complete', 'complete')->name('checkout.complete');
    Route::post('/checkout/place-order', 'placeOrder')->name('checkout.place');
    Route::post('/checkout/razorpay/verify', 'razorpayVerify')->name('checkout.razorpay.verify');
    Route::get('/order-confirmation/{orderNumber}', 'confirmation')->name('checkout.confirmation');
    Route::get('/order-invoice/{orderNumber}', 'invoice')->name('checkout.invoice');
    Route::post('/gokwik/session', 'gokwikSession')->name('gokwik.session');
});

Route::controller(GoKwikController::class)->group(function () {
    Route::post('/api/gokwik/user/login', 'userLogin')->name('api.gokwik.user.login');
    Route::post('/api/gokwik/user/create', 'userCreate')->name('api.gokwik.user.create');
    Route::get('/api/gokwik/cart/{cartToken}', 'cartDetails')->name('api.gokwik.cart');
    Route::post('/gokwik/session-login', 'sessionLogin')->name('gokwik.session_login');
    Route::post('/gokwik/verify-payment', 'verifyPayment')->name('gokwik.verify_payment');
});

// Webhooks (CSRF-exempt in bootstrap/app.php)
Route::prefix('webhooks')->name('webhooks.')->controller(WebhookController::class)->group(function () {
    Route::post('/razorpay', 'razorpay')->name('razorpay');
    Route::post('/shiprocket', 'shiprocket')->name('shiprocket');
    Route::post('/gokwik', 'gokwik')->name('gokwik');
});

// Customer Auth & Account
Route::middleware('storefront.theme')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::get('/account', fn () => redirect()->route('user.home'))->name('account.redirect');
    Route::get('/user/login', 'showLogin')->name('user.login');
    Route::post('/user/login', 'login')->middleware('throttle:10,1')->name('user.login.submit');
    Route::post('/user/send-otp', 'sendOtp')->middleware('throttle:6,1')->name('user.sendOtp');
    Route::get('/user/otp', 'showOtpForm')->name('user.otp.form');
    Route::post('/user/verify-otp', 'verifyOtp')->middleware('throttle:10,1')->name('user.verifyOtp');
    Route::get('/user/register', 'showRegister')->name('user.register');
    Route::post('/user/register', 'register')->middleware('throttle:6,1')->name('user.register.submit');
    Route::post('/user/check-user', 'checkUser')->middleware('throttle:10,1')->name('user.checkUser');
    Route::get('/user/social-login/{provider?}', 'socialLogin')->name('user.social.login');
    Route::get('/user/password/reset', 'passwordRequest')->name('user.password.request');
    Route::post('/user/password/email', 'sendResetEmail')->middleware('throttle:6,1')->name('user.password.email');
    Route::get('/user/password/reset/{token}', 'showResetForm')->name('user.password.reset');
    Route::post('/user/password/reset', 'resetPassword')->middleware('throttle:6,1')->name('user.password.update');

    Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/dashboard', 'dashboard')->name('home');
        Route::get('/orders', 'orders')->name('orders.all');
        Route::get('/orders/pending', fn () => app(AuthController::class)->orders('pending'))->name('orders.pending');
        Route::get('/orders/processing', fn () => app(AuthController::class)->orders('processing'))->name('orders.processing');
        Route::get('/orders/dispatched', fn () => app(AuthController::class)->orders('dispatched'))->name('orders.dispatched');
        Route::get('/orders/completed', fn () => app(AuthController::class)->orders('completed'))->name('orders.completed');
        Route::get('/orders/canceled', fn () => app(AuthController::class)->orders('canceled'))->name('orders.canceled');
        Route::get('/reviews', fn () => redirect()->route('user.orders.all'))->name('review.index');
        Route::get('/profile-setting', 'profile')->name('profile.setting');
        Route::post('/profile-setting', 'updateProfile')->name('data.submit');
        Route::get('/change-password', 'changePassword')->name('change.password');
        Route::post('/change-password', 'updatePassword')->name('change.password.submit');
        Route::get('/addresses', 'shippingAddresses')->name('addresses');
        Route::post('/shipping-address/store/{id?}', 'saveShippingAddress')->name('shipping.address.store');
        Route::post('/shipping-address/default/{id}', 'setDefaultShippingAddress')->name('shipping.address.default');
        Route::post('/shipping-address/delete/{id?}', 'deleteShippingAddress')->name('shipping.address.delete');
        Route::get('/notification/read/{id?}', 'notificationRead')->name('notification.read');
    });
});

Route::middleware('auth')->get('/user/order/{orderNumber}', [AuthController::class, 'orderDetails'])->name('orders.details');

// Admin Routes
require __DIR__.'/admin.php';

// Brand Products (keep near bottom so it doesn't shadow static routes)
Route::get('/{slug}/products', [ProductController::class, 'productsByBrand'])->name('product.by.brand');

Route::prefix('hyper')->name('hyper.')->middleware('theme.customize:hyper')->controller(HyperController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/collections', 'collections')->name('collections');
    Route::get('/collections/{slug}', 'collection')->name('collection');
    Route::get('/products/{slug}', 'product')->name('product');
    Route::get('/cart', 'cart')->name('cart');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/search', 'search')->name('search');
    Route::get('/api/search', 'searchSuggest')->name('api.search');

    Route::get('/about', 'about')->name('about');
    Route::get('/pages/about-us', 'about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/pages/contact', 'contact');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/pages/faqs', 'faqs');
    Route::get('/find-a-store', 'stores')->name('stores');
    Route::get('/pages/find-a-store', 'stores');
    Route::get('/customer-care', 'care')->name('care');
    Route::get('/pages/customer-care', 'care');

    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blogs/inspirations', 'blog');
    Route::get('/blog/{slug}', 'article')->name('article');
    Route::get('/blogs/inspirations/{slug}', 'article');

    Route::get('/account', fn () => app(ThemeCustomerController::class)->account('hyper'))->name('account');
    Route::post('/account/profile', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->updateProfile($request, 'hyper'))->name('profile.update');
    Route::get('/account/login', 'login')->name('login');
    Route::post('/account/login', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->login($request, 'hyper'))->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->register($request, 'hyper'))->name('register.post');
    Route::post('/account/logout', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->logout($request, 'hyper'))->name('logout');
    Route::post('/commerce/cart/import', fn (\Illuminate\Http\Request $request) => app(ThemeCartController::class)->import($request, 'hyper', app(\App\Services\ThemeCatalogImporter::class), app(\App\Services\CartService::class)))->name('cart.import');
    Route::get('/wishlist', 'wishlist')->name('wishlist');
    Route::get('/policies/{slug}', 'policy')->name('policy');

    Route::fallback('fallback');
});

// Route::prefix('veena-theme')->name('veena.')->group(function () {
//     Route::view('/', 'veena-theme')->name('home');
//     Route::view('/pages/about-us', 'veena.pages.about')->name('about');
//     Route::view('/pages/contact', 'veena.pages.contact')->name('contact');
//     Route::view('/pages/faqs', 'veena.pages.faqs')->name('faqs');
//     Route::view('/pages/feature', 'veena.pages.feature')->name('feature');
//     Route::view('/collections', 'veena.collections')->name('collections');
//     Route::get('/collections/{slug}', fn (string $slug) => view('veena.collection', compact('slug')))->name('collection');
//     Route::get('/products/{slug}', fn (string $slug) => view('veena.product', compact('slug')))->name('product');
//     Route::view('/blogs/news', 'veena.blog')->name('blog');
//     Route::get('/blogs/news/{slug}', fn (string $slug) => view('veena.article', compact('slug')))->name('article');
//     Route::view('/search', 'veena.search')->name('search');
//     Route::view('/account/login', 'veena.account')->name('account');
//     Route::view('/account/register', 'veena.register')->name('register');
//     Route::view('/cart', 'veena.cart')->name('cart');
//     Route::view('/checkout', 'veena.checkout')->name('checkout');
//     Route::get('/policies/{slug}', fn (string $slug) => view('veena.policy', compact('slug')))->name('policy');
// });

Route::redirect('/veena-theme/products', '/veena-theme/collections/best-selling');

Route::prefix('minimal')->name('minimal.')->middleware('theme.customize:minimal')->controller(MinimalController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/collections', 'collections')->name('collections');
    Route::get('/collections/{slug}', 'collection')->name('collection');
    Route::get('/products/{slug}', 'product')->name('product');
    Route::get('/search', 'search')->name('search');
    Route::get('/api/search', 'searchSuggest')->name('api.search');
    Route::post('/api/newsletter', 'newsletter')->name('api.newsletter');
    Route::post('/api/contact', 'submitContact')->name('api.contact');

    Route::get('/cart', 'cart')->name('cart');
    Route::get('/checkout', 'checkout')->name('checkout');

    Route::get('/account', fn () => app(ThemeCustomerController::class)->account('minimal'))->name('account');
    Route::post('/account/profile', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->updateProfile($request, 'minimal'))->name('profile.update');
    Route::get('/account/login', 'login')->name('login');
    Route::post('/account/login', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->login($request, 'minimal'))->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->register($request, 'minimal'))->name('register.post');
    Route::post('/account/logout', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->logout($request, 'minimal'))->name('logout');
    Route::post('/commerce/cart/import', fn (\Illuminate\Http\Request $request) => app(ThemeCartController::class)->import($request, 'minimal', app(\App\Services\ThemeCatalogImporter::class), app(\App\Services\CartService::class)))->name('cart.import');

    Route::get('/blogs/{slug}', 'blog')->name('blog');
    Route::get('/blogs/{slug}/{article}', 'article')->name('article');
    Route::get('/pages/{slug}', 'page')->name('page');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/faq', 'faqs')->name('faq');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/policies/{slug}', 'policy')->name('policy');

    Route::fallback('fallback');
});

Route::prefix('veena-new')->name('veena-new.')->middleware('theme.customize:veena-new')->controller(VeenaNewController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/collections', 'collections')->name('collections');
    Route::get('/collections/{slug}', 'collection')->name('collection');
    Route::get('/products', fn () => redirect()->route('veena-new.collection', 'all'));
    Route::get('/products/{slug}', 'product')->name('product');

    Route::get('/blogs/news', 'blog')->name('blog');
    Route::get('/blogs/news/tagged/{tag}', 'blog')->name('blog.tag');
    Route::get('/blogs/news/{slug}', 'article')->name('article');

    Route::get('/pages/about-us', 'about')->name('about');
    Route::get('/pages/contact', 'contact')->name('contact');
    Route::get('/pages/faqs', 'faqs')->name('faqs');
    Route::get('/pages/faq', 'faqs')->name('faq');
    Route::get('/pages/feature', 'feature')->name('feature');
    Route::get('/policies/{slug}', 'policy')->name('policy');

    Route::get('/search', 'search')->name('search');
    Route::get('/api/search', 'searchSuggest')->name('api.search');
    Route::post('/api/newsletter', 'newsletter')->name('api.newsletter');
    Route::post('/api/contact', 'submitContact')->name('api.contact');

    Route::get('/cart', 'cart')->name('cart');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/account', fn () => app(ThemeCustomerController::class)->account('veena-new'))->name('account');
    Route::post('/account/profile', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->updateProfile($request, 'veena-new'))->name('profile.update');
    Route::get('/account/login', 'account')->name('login');
    Route::post('/account/login', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->login($request, 'veena-new'))->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->register($request, 'veena-new'))->name('register.post');
    Route::post('/account/logout', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->logout($request, 'veena-new'))->name('logout');
    Route::post('/commerce/cart/import', fn (\Illuminate\Http\Request $request) => app(ThemeCartController::class)->import($request, 'veena-new', app(\App\Services\ThemeCatalogImporter::class), app(\App\Services\CartService::class)))->name('cart.import');

    Route::fallback('fallback');
});

Route::prefix('precious')->name('precious.')->middleware('theme.customize:precious')->controller(PreciousController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/collections', 'collections')->name('collections');
    Route::get('/collections/{slug}', 'collection')->name('collection');
    Route::get('/products', fn () => redirect()->route('precious.collection', 'all'));
    Route::get('/products/{slug}', 'product')->name('product');

    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{slug}', 'article')->name('article');
    Route::get('/blogs/news', 'blog')->name('blogs.news');
    Route::get('/blogs/news/{slug}', 'article')->name('blogs.article');

    Route::get('/about', 'about')->name('about');
    Route::get('/pages/about', 'about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/pages/contact', 'contact');
    Route::get('/policies/{slug}', 'policy')->name('policy');

    Route::get('/search', 'search')->name('search');
    Route::get('/api/search', 'searchSuggest')->name('api.search');
    Route::post('/api/newsletter', 'newsletter')->name('api.newsletter');
    Route::post('/api/contact', 'submitContact')->name('api.contact');

    Route::get('/cart', 'cart')->name('cart');
    Route::get('/checkout', 'checkout')->name('checkout');

    Route::get('/account', fn () => app(ThemeCustomerController::class)->account('precious'))->name('account');
    Route::post('/account/profile', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->updateProfile($request, 'precious'))->name('profile.update');
    Route::get('/account/login', 'login')->name('login');
    Route::post('/account/login', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->login($request, 'precious'))->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->register($request, 'precious'))->name('register.post');
    Route::post('/account/logout', fn (\Illuminate\Http\Request $request) => app(ThemeCustomerController::class)->logout($request, 'precious'))->name('logout');
    Route::post('/commerce/cart/import', fn (\Illuminate\Http\Request $request) => app(ThemeCartController::class)->import($request, 'precious', app(\App\Services\ThemeCatalogImporter::class), app(\App\Services\CartService::class)))->name('cart.import');

    Route::fallback('fallback');
});
