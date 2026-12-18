@extends('precious.layout')

@section('title', 'Checkout Preview — Adorn Precious')
@section('description', 'Demo order summary and checkout preview for Adorn Precious.')

@section('content')
    <section class="pr-section pr-checkout-sec">
        <div class="pr-container">
            <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('precious.cart') }}">Cart</a>
                <span>/</span>
                <span>Checkout</span>
            </nav>

            <h1 class="pr-page-title" style="margin-bottom: 3rem;">Checkout Preview</h1>

            <div class="pr-checkout-grid">
                <div class="pr-checkout-form-card">
                    <div class="pr-demo-notice">
                        <strong>Storefront Demo Mode:</strong> Payment processing is disabled on this preview. Submitting below records a demo confirmation locally without charging any card.
                    </div>
                    <form id="prCheckoutForm" class="pr-contact-form" novalidate>
                        <h2>Contact &amp; Shipping</h2>
                        <div class="pr-form-row-2">
                            <div class="pr-field">
                                <label for="prCoName">Full Name *</label>
                                <input type="text" id="prCoName" required placeholder="Elena Vance">
                            </div>
                            <div class="pr-field">
                                <label for="prCoEmail">Email Address *</label>
                                <input type="email" id="prCoEmail" required placeholder="elena@example.com">
                            </div>
                        </div>
                        <div class="pr-field">
                            <label for="prCoAddr">Shipping Address *</label>
                            <input type="text" id="prCoAddr" required placeholder="418 Fifth Avenue, Suite 900">
                        </div>
                        <div class="pr-form-row-2">
                            <div class="pr-field">
                                <label for="prCoCity">City *</label>
                                <input type="text" id="prCoCity" required placeholder="New York">
                            </div>
                            <div class="pr-field">
                                <label for="prCoZip">Postal Code *</label>
                                <input type="text" id="prCoZip" required placeholder="10018">
                            </div>
                        </div>
                        <button type="submit" class="pr-btn pr-btn-primary pr-btn-full">Place Demo Order</button>
                        <p class="pr-form-feedback" id="prCheckoutFeedback" aria-live="polite"></p>
                    </form>
                </div>

                <div class="pr-checkout-summary-card">
                    <h2>Order Summary</h2>
                    <div id="prCheckoutSummaryItems"></div>
                    <div class="pr-summary-totals">
                        <div><span>Subtotal</span><strong id="prCoSubtotal">$0.00</strong></div>
                        <div><span>Shipping</span><span id="prCoShipping">Calculated</span></div>
                        <div class="pr-summary-grand"><span>Total</span><strong id="prCoTotal">$0.00</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
