<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Secure checkout for Veena Theme Fashion">
    <title>Checkout — Veena Theme Fashion</title>
    <link rel="stylesheet" href="{{ asset('css/veena-theme.css') }}">
</head>
<body class="checkout-shell">
<header class="checkout-header"><a href="{{ route('veena.home') }}">Veena Theme Fashion</a><a href="{{ route('veena.cart') }}" aria-label="Return to shopping cart"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V6a5 5 0 0 1 10 0v2M5 8h14l1 13H4L5 8Z"/></svg></a></header>
<button class="checkout-summary-toggle" type="button" aria-expanded="false"><span>Show order summary</span><b data-checkout-total>INR Rs. 0.00</b></button>
<main class="checkout-page">
    <form class="checkout-form" novalidate>
        <section class="checkout-section contact-section">
            <div class="checkout-section-title"><h1>Contact</h1><a href="{{ route('veena.account') }}">Sign in</a></div>
            <label class="checkout-control"><span>Email or mobile phone number</span><input type="email" name="email" autocomplete="email" required><i class="field-help">?</i><small class="field-error">Enter an email or phone number</small></label>
            <label class="checkout-check"><input type="checkbox" name="marketing"><span>Email me with news and offers</span></label>
        </section>

        <section class="checkout-section delivery-section">
            <h2>Delivery</h2>
            <div class="delivery-tabs" role="group" aria-label="Delivery type"><button class="active" type="button" data-delivery-type="ship" aria-pressed="true"><span>◈</span> Ship</button><button type="button" data-delivery-type="pickup" aria-pressed="false"><span>⌖</span> Pickup</button></div>
            <div class="checkout-fields" data-shipping-fields>
                <label class="checkout-control wide"><span>Country/Region</span><select name="country"><option>India</option><option>United States</option><option>France</option></select></label>
                <label class="checkout-control"><span>First name (optional)</span><input name="first_name" autocomplete="given-name"></label>
                <label class="checkout-control"><span>Last name</span><input name="last_name" autocomplete="family-name" required><small class="field-error">Enter a last name</small></label>
                <label class="checkout-control wide"><span>Address</span><input name="address" autocomplete="street-address" required><i class="address-search">⌕</i><small class="field-error">Enter an address</small></label>
                <label class="checkout-control wide"><span>Apartment, suite, etc. (optional)</span><input name="apartment" autocomplete="address-line2"></label>
                <label class="checkout-control"><span>City</span><input name="city" autocomplete="address-level2" required><small class="field-error">Enter a city</small></label>
                <label class="checkout-control"><span>State</span><select name="state" autocomplete="address-level1"><option>Maharashtra</option><option>Gujarat</option><option>Delhi</option><option>Karnataka</option></select></label>
                <label class="checkout-control"><span>PIN code</span><input name="pin" inputmode="numeric" autocomplete="postal-code" required pattern="[0-9]{6}"><small class="field-error">Enter a valid PIN code</small></label>
            </div>
            <div class="pickup-panel" data-pickup-panel hidden><h3>Shop location</h3><p><b>Winter Infotech</b><br>403 Amora Arcade, Surat, Gujarat</p><label class="checkout-check"><input type="radio" name="pickup_location" checked><span>Usually ready in 2 hours · Free</span></label></div>
            <label class="checkout-check save-info"><input type="checkbox" name="save"><span>Save this information for next time</span></label>
        </section>

        <section class="checkout-section shipping-method"><h2>Shipping method</h2><div>Enter your shipping address to view available shipping methods.</div></section>

        <section class="checkout-section payment-section">
            <div class="payment-heading"><div><h2>Pay with credit card</h2><p>All transactions are secure and encrypted.</p></div><span class="card-outline" aria-hidden="true"></span></div>
            <div class="testing-instruction"><b>Testing instruction</b><p>Use these values to test your checkout:</p><ul><li><b>1</b> to simulate an approved transaction</li><li><b>2</b> to simulate a declined transaction</li><li><b>3</b> to simulate a gateway failure</li></ul><p>Use any future expiration date and any 3-digit security code.</p><a href="#">Get support</a></div>
            <div class="payment-fields">
                <label class="checkout-control wide"><span>Card number</span><input name="card_number" inputmode="numeric" autocomplete="cc-number" required><i class="card-lock">♙</i><small class="field-error">Enter a card number</small></label>
                <label class="checkout-control"><span>Expiration date (MM / YY)</span><input name="expiry" autocomplete="cc-exp" required></label>
                <label class="checkout-control"><span>Security code</span><input name="security_code" inputmode="numeric" autocomplete="cc-csc" required maxlength="3"><i class="field-help">?</i></label>
                <label class="checkout-control wide"><span>Name on card</span><input name="card_name" autocomplete="cc-name" required></label>
            </div>
            <label class="checkout-check billing-check"><input type="checkbox" name="same_billing" checked><span>Use shipping address as billing address</span></label>
            <button class="checkout-pay" type="submit">Pay now</button>
            <div class="checkout-status" role="status" aria-live="polite"></div>
        </section>
        <a class="checkout-terms" href="#">Terms and policies</a>
    </form>

    <aside class="checkout-order" aria-label="Order summary">
        <div class="checkout-order-inner"><div class="checkout-items" data-checkout-items><p>Your cart is empty.</p></div><dl class="checkout-totals"><div><dt>Subtotal · <span data-checkout-count>0 items</span></dt><dd data-checkout-subtotal>Rs. 0.00</dd></div><div><dt>Shipping</dt><dd class="muted">Enter shipping address</dd></div><div><dt>Estimated taxes <i>?</i></dt><dd data-checkout-tax>Rs. 0.00</dd></div><div class="grand-total"><dt>Total</dt><dd><small>INR</small> <b data-checkout-total>Rs. 0.00</b></dd></div></dl></div>
    </aside>
</main>
<script src="{{ asset('js/veena-theme.js') }}" defer></script>
</body>
</html>
