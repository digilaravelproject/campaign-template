@extends('veena-new.layout')

@section('title', 'Checkout — Outfit.')

@section('content')
<div class="page-width" style="padding-bottom:6rem;">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('veena-new.cart') }}">Cart</a>
        <span>&rsaquo;</span>
        <span>Checkout</span>
    </nav>

    <div class="vn-page-head">
        <h1>Checkout</h1>
    </div>

    <div id="vnCheckoutFormWrap" class="vn-contact-grid">
        <form id="vnCheckoutForm" style="background:#fff;border:1px solid var(--vn-border);border-radius:8px;padding:2.8rem;">
            <h2 style="font-size:2.2rem;margin-bottom:1.6rem;">Contact &amp; Shipping</h2>
            <input type="email" class="vn-input" placeholder="Email address *" required>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;">
                <input type="text" class="vn-input" placeholder="First name *" required>
                <input type="text" class="vn-input" placeholder="Last name *" required>
            </div>
            <input type="text" class="vn-input" placeholder="Address *" required>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.2rem;">
                <input type="text" class="vn-input" placeholder="City *" required>
                <input type="text" class="vn-input" placeholder="State / Region *" required>
                <input type="text" class="vn-input" placeholder="PIN / Postal code *" required>
            </div>

            <h2 style="font-size:2.2rem;margin:1.6rem 0 1.2rem;">Payment</h2>
            <div style="border:1px solid var(--vn-border);border-radius:8px;padding:1.4rem;margin-bottom:2rem;">
                <label style="display:flex;align-items:center;gap:1rem;font-size:1.5rem;cursor:pointer;">
                    <input type="radio" name="payment" value="card" checked>
                    <span>Credit / Debit Card (Demo Checkout)</span>
                </label>
            </div>

            <button type="submit" class="vn-btn vn-btn--red vn-btn--full">Complete Order</button>
        </form>

        <div style="background:#f6f6f6;border-radius:8px;padding:2.6rem;height:fit-content;">
            <h2 style="font-size:2.2rem;margin-bottom:1.6rem;">Order Summary</h2>
            <div id="vnCheckoutItems" style="margin-bottom:1.6rem;"></div>
            <div style="display:flex;justify-content:space-between;font-size:1.8rem;padding-top:1.4rem;border-top:1px solid var(--vn-border);">
                <strong>Total</strong>
                <strong id="vnCheckoutTotal">Rs. 0.00</strong>
            </div>
        </div>
    </div>

    <div id="vnCheckoutDone" style="display:none;text-align:center;padding:6rem 2rem;background:#f7f7f7;border-radius:8px;">
        <h2 style="font-size:3rem;margin-bottom:1rem;">Thank You For Your Order!</h2>
        <p style="font-size:1.55rem;color:#444;margin-bottom:2.4rem;">Your demo order has been placed successfully.</p>
        <a href="{{ route('veena-new.home') }}" class="vn-btn vn-btn--red">Back To Store</a>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cart = JSON.parse(localStorage.getItem('veena_new_cart_v1') || '[]');
    const itemsEl = document.getElementById('vnCheckoutItems');
    const totalEl = document.getElementById('vnCheckoutTotal');
    let sum = 0;
    if (itemsEl) {
        itemsEl.innerHTML = cart.length ? cart.map(i => {
            sum += i.price * i.qty;
            return `<div style="display:flex;justify-content:space-between;gap:1rem;margin-bottom:1rem;font-size:1.4rem;"><span>${i.title} (${i.variant}) &times; ${i.qty}</span><strong>Rs. ${(i.price * i.qty).toLocaleString('en-US', {minimumFractionDigits:2})}</strong></div>`;
        }).join('') : '<p style="color:#666;">No items in cart.</p>';
    }
    if (totalEl) totalEl.textContent = 'Rs. ' + sum.toLocaleString('en-US', {minimumFractionDigits:2});

    document.getElementById('vnCheckoutForm')?.addEventListener('submit', e => {
        e.preventDefault();
        localStorage.setItem('veena_new_cart_v1', '[]');
        document.getElementById('vnCheckoutFormWrap').style.display = 'none';
        document.getElementById('vnCheckoutDone').style.display = 'block';
        document.querySelectorAll('[data-cart-count]').forEach(el => el.textContent = '0');
    });
});
</script>
@endpush
@endsection
