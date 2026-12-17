@extends('minimal.layout')

@section('title', 'Your Shopping Cart — Voltix - Minimal')

@section('content')
    <section style="padding:4.5rem 0 7rem;">
        <div class="container">
            <div class="breadcrumbs_wrapper breadcrumbs--left" role="navigation" aria-label="breadcrumbs" style="padding:0 0 2rem;">
                <ol class="breadcrumbs__list">
                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                    <li class="separator" aria-hidden="true">|</li>
                    <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">Your Cart</span></li>
                </ol>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.6rem;margin-bottom:3rem;">
                <h1 class="h1" style="margin:0;">YOUR CART</h1>
                <a href="{{ route('minimal.collection', 'all') }}" style="color:#26292c;font-size:1.4rem;text-decoration:underline;">Continue shopping</a>
            </div>

            <!-- Free Shipping Progress -->
            <div style="background:#f3f3f6;border-radius:8px;padding:1.8rem 2.4rem;margin-bottom:3rem;">
                <p class="small-text" style="font-weight:600;margin-bottom:0.8rem;" data-page-free-ship-msg>SPEND $399.00 MORE FOR FREE SHIPPING!</p>
                <div style="width:100%;height:6px;background:#dfe1e8;border-radius:999px;overflow:hidden;">
                    <div data-page-free-ship-bar style="width:0%;height:100%;background:#26292c;border-radius:999px;transition:width .35s ease;"></div>
                </div>
            </div>

            <div class="minimal-cart-page-layout" data-cart-page-container>
                <!-- Populated dynamically by JS -->
            </div>

            <!-- Recommendations -->
            <div style="margin-top:6rem;">
                <h2 class="h2" style="margin-bottom:2.4rem;">RECOMMENDED FOR YOU</h2>
                <div class="minimal-coll-grid">
                    @foreach ($recommendations as $rec)
                        <div>@include('minimal.partials.product-card', ['product' => $rec])</div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
