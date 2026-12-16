@extends('hyper.layout')

@section('title', 'My Account — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Account</span>
    </nav>

    <header class="h-page-header" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:2rem">
        <div>
            <h1>Welcome back, <span data-account-name>Studio Member</span></h1>
            <p data-account-email>member@garacestore.com</p>
        </div>
        <button type="button" class="h-btn h-btn--outline h-btn--sm" data-logout-btn>Sign Out</button>
    </header>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(28rem,1fr));gap:2.4rem">
        <section style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1.2rem">
            <h2 style="font-size:2rem">Recent Orders</h2>
            <div style="border-top:1px solid var(--color-border);padding-top:1.2rem;font-size:1.4rem">
                <strong>Order #HYP-48210</strong> · Delivered<br>
                <span style="color:var(--color-subtext)">Arc Chair (Light Beige, Pine) — $699.00</span>
            </div>
        </section>

        <section style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1.2rem">
            <h2 style="font-size:2rem">Default Address</h2>
            <p style="color:var(--color-subtext);font-size:1.4rem">142 Mercer Street, Suite 2B<br>New York, NY 10012 · United States</p>
            <a class="h-text-link" href="{{ route('hyper.wishlist') }}">View Saved Wishlist ›</a>
        </section>
    </div>
</div>
@endsection
