@extends('veena-new.layout')

@section('title', 'Your Shopping Cart — Outfit.')

@section('content')
<div class="page-width" style="padding-bottom:6rem;">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>Your Shopping Cart</span>
    </nav>

    <div class="vn-sec-head">
        <h1 class="vn-sec-head__title">Your Cart</h1>
        <a href="{{ route('veena-new.collection', 'all') }}" style="text-decoration:underline;font-size:1.5rem;">Continue shopping</a>
    </div>

    <div id="vnCartPageEmpty" style="display:none;text-align:center;padding:6rem 2rem;background:#f7f7f7;border-radius:8px;margin-bottom:5rem;">
        <h2 style="font-size:2.8rem;margin-bottom:1.2rem;">Your cart is empty</h2>
        <p style="color:#555;margin-bottom:2rem;">Explore our latest arrivals and signature collections.</p>
        <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--red">Continue Shopping</a>
    </div>

    <div class="vn-pdp-grid" style="grid-template-columns:1.35fr 0.65fr;">
        <div id="vnCartPageBody"></div>

        <div id="vnCartPageSummary" style="background:#f6f6f6;border-radius:8px;padding:2.6rem;">
            <h2 style="font-size:2.2rem;margin-bottom:1.6rem;">Order Summary</h2>
            <div style="display:flex;justify-content:space-between;font-size:1.7rem;margin-bottom:1rem;">
                <span>Subtotal</span>
                <strong id="vnCartPageTotal">Rs. 0.00</strong>
            </div>
            <p style="font-size:1.35rem;color:#555;margin-bottom:2rem;">Taxes, discounts, and shipping calculated at checkout.</p>
            <a href="{{ route('veena-new.checkout') }}" class="vn-btn vn-btn--red vn-btn--full">Proceed To Checkout</a>
        </div>
    </div>

    <section class="vn-section-pad" style="margin-top:4rem;border-top:1px solid var(--vn-border);">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">Recommended For You</h2>
            <a href="{{ route('veena-new.collection', 'best-selling') }}" class="vn-btn vn-btn--primary">View All</a>
        </div>
        <div class="vn-product-grid cols-4">
            @foreach ($upsellProducts as $product)
                @include('veena-new.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
</div>
@endsection
