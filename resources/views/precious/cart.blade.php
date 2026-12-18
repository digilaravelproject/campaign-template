@extends('precious.layout')

@section('title', 'Your Shopping Bag — Adorn Precious')
@section('description', 'Review your selected Adorn Precious jewelry items before proceeding to checkout.')

@section('content')
    <section class="pr-section pr-cart-page-sec">
        <div class="pr-container">
            <div class="pr-cart-page-head">
                <h1 class="pr-page-title">Review Your Order</h1>
                <a href="{{ route('precious.collection', 'all') }}" class="pr-link-underline">Continue shopping</a>
            </div>

            <div class="pr-cart-page-layout" id="prCartPageContainer">
                <!-- Populated dynamically by precious.js from localStorage cart -->
            </div>
        </div>
    </section>

    <section class="pr-section pr-related-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center">You May Also Like</h2>
            <div class="pr-products-grid cols-4">
                @foreach($upsellProducts as $up)
                    @include('precious.partials.product-card', ['product' => $up])
                @endforeach
            </div>
        </div>
    </section>
@endsection
