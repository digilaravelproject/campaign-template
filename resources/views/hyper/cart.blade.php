@extends('hyper.layout')

@section('title', 'Shopping Cart — Hyper Garace')

@section('content')
<div class="hyper-container">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Your Shopping Cart</span>
    </nav>

    <header class="h-page-header">
        <h1>Your Cart (<span data-cart-count>0</span>)</h1>
        <p data-shipping-text>Add $500.00 more for free express shipping.</p>
    </header>

    <section class="h-section--tight" style="padding-bottom:7rem">
        <div style="display:grid;grid-template-columns:minmax(0,1.6fr) minmax(28rem,0.9fr);gap:4rem;align-items:start">
            <div>
                <div data-cart-page-items></div>
            </div>

            <aside style="background:var(--color-bg-card);padding:3rem;border-radius:1rem;display:grid;gap:1.8rem">
                <h2 style="font-size:2.2rem">Order Summary</h2>
                <div style="display:flex;justify-content:space-between;font-size:1.45rem">
                    <span>Discount</span>
                    <strong data-cart-page-discount>$0.00</strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:1.45rem">
                    <span>Estimated Shipping</span>
                    <strong data-cart-page-shipping>Free</strong>
                </div>
                <div style="display:flex;gap:0.8rem">
                    <input type="text" placeholder="Promo code (FLASH30)" data-coupon-input style="flex:1;height:4.4rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.6rem;background:#fff">
                    <button type="button" class="h-btn h-btn--secondary h-btn--sm" style="height:4.4rem" data-apply-coupon>Apply</button>
                </div>
                <div style="display:flex;justify-content:space-between;padding-top:1.4rem;border-top:1px solid var(--color-border);font-size:1.9rem;font-weight:700">
                    <span>Estimated Total</span>
                    <span data-cart-subtotal>$0.00 USD</span>
                </div>
                <a class="h-btn h-btn--dark" href="{{ route('hyper.checkout') }}" style="width:100%">Proceed to Checkout</a>
                <a class="h-btn h-btn--outline" href="{{ route('hyper.collection', 'all') }}" style="width:100%">Continue Shopping</a>
            </aside>
        </div>
    </section>

    <section class="h-section" style="border-top:1px solid var(--color-border-subtle)">
        <div class="h-section-head">
            <h2>Recommended For Your Space</h2>
        </div>
        <div class="h-catalog-grid" style="grid-template-columns:repeat(4,1fr)">
            @foreach($recommendations as $rec)
                @include('hyper.partials.product-card', ['product' => $rec])
            @endforeach
        </div>
    </section>
</div>
@endsection
