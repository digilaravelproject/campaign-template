@extends('veena.layout')

@section('title', 'Shopping Bag — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Shopping Bag' => null]])
</div>

<section class="veena-section">
    <div class="page-width">
        <div class="veena-sec-head">
            <h1 class="veena-sec-head__title" style="font-size:34px;">Your Shopping Bag</h1>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-link-underline">Continue shopping</a>
        </div>

        <div id="veena-cart-page-empty" style="display:none;text-align:center;padding:56px 20px;background:var(--veena-gray-bg);border-radius:var(--radius);">
            <h2>Your bag is currently empty</h2>
            <p style="color:var(--veena-muted);margin:10px 0 22px;">Explore seasonal outerwear, crisp tees, and leather carryalls.</p>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--dark">Shop All Products</a>
        </div>

        <div id="veena-cart-page-filled" style="display:grid;grid-template-columns:1.5fr 1fr;gap:36px;align-items:start;">
            <div id="veena-cart-page-body" class="veena-cart-items"></div>

            <div style="background:var(--veena-gray-bg);padding:28px;border-radius:var(--radius);">
                <h2 style="font-size:20px;margin-bottom:16px;">Order Summary</h2>
                <div class="veena-cart-subtotal" style="margin-bottom:8px;">
                    <span>Subtotal</span>
                    <strong id="veena-cart-page-subtotal">Rs. 0.00</strong>
                </div>
                <p style="font-size:13px;color:var(--veena-muted);margin:0 0 20px;">Shipping, taxes, and discount codes calculated at checkout.</p>
                <a href="{{ route('veena.checkout') }}" class="veena-btn veena-btn--dark veena-btn--full">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</section>
@endsection
