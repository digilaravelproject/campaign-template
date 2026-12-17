@extends('veena-new.layout')

@section('title', 'About us — Outfit.')

@section('content')
@php $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f); @endphp

<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>About us</span>
    </nav>

    <div class="vn-page-head">
        <h1>About us</h1>
    </div>

    <div class="vn-about-grid">
        <div style="border-radius:8px;overflow:hidden;">
            <img src="{{ $img('5262f5c7_1_733cc724-b9ce-447a-851c-0c65a27f3952.jpg') }}" alt="Our Story" style="width:100%;height:auto;object-fit:cover;">
        </div>
        <div style="text-align:center;padding:0 2rem;">
            <h2 style="font-size:3.6rem;margin-bottom:1.6rem;">Our Story</h2>
            <p style="font-size:1.55rem;color:#444;max-width:500px;margin:0 auto 2.8rem;">
                Pair text with an image to focus on your chosen product, collection, or blog post. Add details on availability, style, or even provide a review.
            </p>
            <div style="display:inline-flex;align-items:center;gap:1.4rem;text-align:left;">
                <img src="{{ $img('909ec871_6_8c5043e6-310e-4705-b0f9-f47a1be61184.jpg') }}" alt="Emma Thompson" style="width:58px;height:58px;border-radius:50%;object-fit:cover;">
                <div>
                    <strong style="display:block;font-size:1.6rem;">Emma Thompson</strong>
                    <span style="font-size:1.35rem;color:#555;">Fashion Stylist</span>
                </div>
            </div>
        </div>
    </div>

    <div class="vn-stats-grid">
        <div class="vn-stat-card"><strong>200</strong><span>Years of experience</span></div>
        <div class="vn-stat-card"><strong>1843</strong><span>Happy customers</span></div>
        <div class="vn-stat-card"><strong>1007</strong><span>Products in stock</span></div>
        <div class="vn-stat-card"><strong>874</strong><span>Score on ecommerce</span></div>
    </div>
</div>

<section class="vn-testimonials">
    <div class="page-width">
        <h2 class="vn-testimonials__title" style="text-align:center;">Our Customers Review</h2>
        <div class="vn-testi-track">
            @foreach ($testimonials as $t)
                <div class="vn-testi-card">
                    <img class="vn-testi-card__avatar" src="{{ $img($t['avatar']) }}" alt="{{ $t['name'] }}">
                    <div class="vn-testi-card__name">{{ $t['name'] }}</div>
                    <div class="vn-testi-card__role">{{ $t['role'] }}</div>
                    <p class="vn-testi-card__quote">"{{ $t['quote'] }}"</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
