<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('veena-theme')->name('veena.')->group(function () {
    Route::view('/', 'veena-theme')->name('home');
    Route::view('/pages/about-us', 'veena.pages.about')->name('about');
    Route::view('/pages/contact', 'veena.pages.contact')->name('contact');
    Route::view('/pages/faqs', 'veena.pages.faqs')->name('faqs');
    Route::view('/pages/feature', 'veena.pages.feature')->name('feature');
    Route::get('/collections/{slug}', fn (string $slug) => view('veena.collection', compact('slug')))->name('collection');
    Route::get('/products/{slug}', fn (string $slug) => view('veena.product', compact('slug')))->name('product');
    Route::view('/blogs/news', 'veena.blog')->name('blog');
    Route::get('/blogs/news/{slug}', fn (string $slug) => view('veena.article', compact('slug')))->name('article');
    Route::view('/account/login', 'veena.account')->name('account');
    Route::view('/account/register', 'veena.register')->name('register');
    Route::view('/cart', 'veena.cart')->name('cart');
    Route::view('/checkout', 'veena.checkout')->name('checkout');
});

Route::redirect('/veena-theme/products', '/veena-theme/collections/best-selling');
