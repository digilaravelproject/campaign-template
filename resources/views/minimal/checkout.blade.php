@extends('minimal.layout')

@section('title', 'Checkout — Voltix - Minimal')

@section('content')
    <section style="padding:5rem 0 8rem;">
        <div class="container" style="max-width:110rem;">
            <div class="breadcrumbs_wrapper breadcrumbs--left" style="padding:0 0 2rem;">
                <ol class="breadcrumbs__list">
                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                    <li class="separator" aria-hidden="true">|</li>
                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.cart') }}">Cart</a></li>
                    <li class="separator" aria-hidden="true">|</li>
                    <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">Checkout</span></li>
                </ol>
            </div>

            <h1 class="h1" style="margin-bottom:3rem;">CHECKOUT</h1>

            <div style="display:grid;grid-template-columns:1.3fr 0.9fr;gap:4rem;align-items:start;" class="minimal-checkout-grid">
                <form class="minimal-account-panel" data-checkout-form>
                    <h2 class="h4" style="margin-bottom:2rem;">Contact &amp; Shipping</h2>
                    <div class="minimal-form-field">
                        <label for="co_email">Email Address *</label>
                        <input id="co_email" type="email" required value="{{ session('minimal_customer.email', '') }}" placeholder="you@example.com">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.4rem;">
                        <div class="minimal-form-field">
                            <label for="co_fname">First Name *</label>
                            <input id="co_fname" type="text" required placeholder="Amelia">
                        </div>
                        <div class="minimal-form-field">
                            <label for="co_lname">Last Name *</label>
                            <input id="co_lname" type="text" required placeholder="Carter">
                        </div>
                    </div>
                    <div class="minimal-form-field">
                        <label for="co_addr">Street Address *</label>
                        <input id="co_addr" type="text" required placeholder="420 Mercer Street, Suite 4B">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.2rem;">
                        <div class="minimal-form-field"><label for="co_city">City *</label><input id="co_city" type="text" required placeholder="New York"></div>
                        <div class="minimal-form-field"><label for="co_state">State *</label><input id="co_state" type="text" required placeholder="NY"></div>
                        <div class="minimal-form-field"><label for="co_zip">ZIP *</label><input id="co_zip" type="text" required placeholder="10013"></div>
                    </div>
                    <button type="submit" class="btn_a" style="width:100%;text-align:center;margin-top:1rem;">COMPLETE ORDER</button>
                    <div class="hidden" data-checkout-success style="margin-top:2rem;padding:1.6rem;background:#e8f5eb;border:1px solid #28af3d;border-radius:6px;color:#145a22;font-size:1.4rem;"></div>
                </form>

                <div class="minimal-account-panel" data-checkout-summary>
                    <h2 class="h4" style="margin-bottom:2rem;">Order Summary</h2>
                    <div data-checkout-items></div>
                    <div style="border-top:1px solid #d9dce4;padding-top:1.4rem;margin-top:1.4rem;display:flex;justify-content:space-between;font-size:1.7rem;font-weight:700;">
                        <span>Total</span>
                        <span data-checkout-total>$0.00</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
