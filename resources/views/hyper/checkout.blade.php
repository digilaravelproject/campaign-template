@extends('hyper.layout')

@section('title', 'Checkout — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('hyper.cart') }}">Cart</a>
        <span>/</span>
        <span>Checkout</span>
    </nav>

    <header class="h-page-header">
        <h1>Express Studio Checkout</h1>
        <p>Complimentary express freight applies automatically on orders over $500.</p>
    </header>

    <div data-checkout-success hidden style="background:var(--color-mint);padding:4rem;border-radius:1rem;text-align:center;max-width:64rem;margin:2rem auto">
        <h2 style="font-size:3rem;margin-bottom:1rem">Thank you for your order!</h2>
        <p style="font-size:1.6rem;color:var(--color-subtext-pastel);margin-bottom:2.4rem">Your Hyper Garace studio confirmation (#HYP-{{ rand(10420, 99810) }}) has been queued. Expected dispatch is within 24–48 business hours.</p>
        <a class="h-btn h-btn--dark" href="{{ route('hyper.home') }}">Return to Storefront</a>
    </div>

    <form data-checkout-form style="display:grid;grid-template-columns:minmax(0,1.3fr) minmax(30rem,0.9fr);gap:4rem;align-items:start">
        <div style="display:grid;gap:2.4rem">
            <section style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1.4rem">
                <h2 style="font-size:2rem">1. Contact &amp; Shipping</h2>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
                    <input type="text" required placeholder="First name" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                    <input type="text" required placeholder="Last name" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                </div>
                <input type="email" required placeholder="Email address for tracking" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                <input type="text" required placeholder="Street address" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.2rem">
                    <input type="text" required placeholder="City" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                    <input type="text" required placeholder="State" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                    <input type="text" required placeholder="ZIP code" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                </div>
            </section>

            <section style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1.4rem">
                <h2 style="font-size:2rem">2. Payment Method</h2>
                <input type="text" required placeholder="Card number (•••• •••• •••• 4242)" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
                    <input type="text" required placeholder="MM / YY" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                    <input type="text" required placeholder="CVC" style="height:4.6rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                </div>
                <button type="submit" class="h-btn h-btn--dark" style="width:100%;margin-top:0.8rem">Complete Order</button>
            </section>
        </div>

        <aside style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1.6rem">
            <h2 style="font-size:2rem">Order Summary</h2>
            <div data-checkout-items></div>
            <div style="display:flex;justify-content:space-between;font-size:1.8rem;font-weight:700;padding-top:1.2rem;border-top:1px solid var(--color-border)">
                <span>Total</span>
                <span data-cart-subtotal>$0.00 USD</span>
            </div>
        </aside>
    </form>
</div>
@endsection
