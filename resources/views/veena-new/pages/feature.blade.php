@extends('veena-new.layout')

@section('title', 'Theme Feature — Outfit.')

@section('content')
@php $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f); @endphp

<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>Feature</span>
    </nav>

    <div class="vn-page-head">
        <h1>Theme Feature</h1>
    </div>

    <div class="vn-feature-grid">
        @foreach ($features as $feat)
            <div class="vn-feature-card">
                <img src="{{ $img($feat['image']) }}" alt="{{ $feat['title'] }}" loading="lazy">
                <div class="vn-feature-card__body">
                    <h3>{{ $feat['title'] }}</h3>
                    <p style="color:#444;font-size:1.45rem;">{{ $feat['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <section style="background:#f6f6f6;border-radius:8px;padding:3.6rem;margin-bottom:6rem;">
        <h2 style="font-size:2.8rem;margin-bottom:1.6rem;">Theme highlights</h2>
        <ul style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.4rem;font-size:1.45rem;color:#333;">
            <li><strong>OS 2.0 Flexible sections everywhere:</strong> 20+ feature-rich sections that can be added and rearranged across any page.</li>
            <li><strong>Faceted product filtering:</strong> Filter collections by availability, color, size, price, and product type.</li>
            <li><strong>Predictive search:</strong> Dynamic live results for products, categories, and blog posts.</li>
            <li><strong>Quick buy &amp; Quick look:</strong> Add items to cart directly from product modals without leaving the page.</li>
            <li><strong>Multi Currency:</strong> Switch seamlessly between INR, USD, and EUR in the footer.</li>
            <li><strong>Cart drawer with upsells:</strong> Slide-over cart with free shipping progress bar and recommended products.</li>
        </ul>
    </section>
</div>
@endsection
