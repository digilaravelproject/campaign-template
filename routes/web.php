<?php

use App\Http\Controllers\HyperController;
use App\Http\Controllers\MinimalController;
use App\Http\Controllers\PreciousController;
use App\Http\Controllers\VeenaNewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('hyper')->name('hyper.')->controller(HyperController::class)->group(function () {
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

    Route::get('/account', 'account')->name('account');
    Route::get('/account/login', 'login')->name('login');
    Route::get('/account/register', 'register')->name('register');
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

Route::prefix('minimal')->name('minimal.')->controller(MinimalController::class)->group(function () {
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

    Route::get('/account', 'account')->name('account');
    Route::get('/account/login', 'login')->name('login');
    Route::post('/account/login', 'doLogin')->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', 'doRegister')->name('register.post');
    Route::post('/account/logout', 'logout')->name('logout');
    Route::get('/account/logout', 'logout');

    Route::get('/blogs/{slug}', 'blog')->name('blog');
    Route::get('/blogs/{slug}/{article}', 'article')->name('article');
    Route::get('/pages/{slug}', 'page')->name('page');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/faq', 'faqs')->name('faq');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/policies/{slug}', 'policy')->name('policy');

    Route::fallback('fallback');
});

Route::prefix('veena-new')->name('veena-new.')->controller(VeenaNewController::class)->group(function () {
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
    Route::get('/account', 'account')->name('account');
    Route::get('/account/login', 'account')->name('login');
    Route::get('/account/register', 'register')->name('register');

    Route::fallback('fallback');
});

Route::prefix('precious')->name('precious.')->controller(PreciousController::class)->group(function () {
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

    Route::get('/account', 'account')->name('account');
    Route::get('/account/login', 'login')->name('login');
    Route::post('/account/login', 'doLogin')->name('login.post');
    Route::get('/account/register', 'register')->name('register');
    Route::post('/account/register', 'doRegister')->name('register.post');
    Route::post('/account/logout', 'logout')->name('logout');
    Route::get('/account/logout', 'logout');

    Route::fallback('fallback');
});
