@extends('veena.layout')

@section('title', 'Checkout — Outfit.')
@section('hide_chrome', '1')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
@endphp
<div style="border-bottom:1px solid var(--veena-border);padding:20px 0;">
    <div class="page-width" style="display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('veena.home') }}">
            <img src="{{ $a('157d202b7a970628.svg') }}" alt="Outfit." height="22">
        </a>
        <a href="{{ route('veena.cart') }}" class="veena-link-underline">Return to bag</a>
    </div>
</div>

<div class="page-width" style="padding-block:42px;">
    <div style="display:grid;grid-template-columns:1.25fr 0.85fr;gap:48px;align-items:start;">
        <div>
            <h1 style="font-size:26px;margin-bottom:20px;">Contact &amp; Delivery</h1>
            <form onsubmit="event.preventDefault(); document.getElementById('checkout-done').style.display='block';">
                <div class="veena-field">
                    <label for="co-email">Email</label>
                    <input id="co-email" type="email" placeholder="you@example.com" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="veena-field"><label for="co-first">First name</label><input id="co-first" type="text" required></div>
                    <div class="veena-field"><label for="co-last">Last name</label><input id="co-last" type="text" required></div>
                </div>
                <div class="veena-field"><label for="co-addr">Address</label><input id="co-addr" type="text" placeholder="Street, apartment, suite" required></div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;">
                    <div class="veena-field"><label for="co-city">City</label><input id="co-city" type="text" required></div>
                    <div class="veena-field"><label for="co-state">State</label><input id="co-state" type="text" value="Maharashtra" required></div>
                    <div class="veena-field"><label for="co-pin">PIN Code</label><input id="co-pin" type="text" required></div>
                </div>
                <button type="submit" class="veena-btn veena-btn--red veena-btn--full" style="margin-top:10px;">Complete Demo Order</button>
                <p id="checkout-done" style="display:none;margin-top:14px;padding:12px 14px;background:#e8f8ee;color:#0e6232;border-radius:6px;font-size:14px;">
                    Demo order confirmation generated! No real payment was charged.
                </p>
            </form>
        </div>

        <aside style="background:var(--veena-gray-bg);padding:28px;border-radius:var(--radius);">
            <h2 style="font-size:18px;margin-bottom:18px;">Order Summary</h2>
            <div id="veena-checkout-items"></div>
            <div style="border-top:1px solid var(--veena-border-dark);padding-top:14px;margin-top:14px;">
                <div class="veena-cart-subtotal" style="font-size:14px;"><span>Subtotal</span><span id="veena-checkout-subtotal">Rs. 0.00</span></div>
                <div class="veena-cart-subtotal" style="font-size:14px;"><span>Shipping</span><span>Complimentary</span></div>
                <div class="veena-cart-subtotal" style="font-size:18px;margin-top:8px;"><strong>Total</strong><strong id="veena-checkout-total">Rs. 0.00</strong></div>
            </div>
        </aside>
    </div>
</div>
@endsection
