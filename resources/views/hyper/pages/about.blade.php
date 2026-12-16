@extends('hyper.layout')

@section('title', 'About Us — Hyper Garace')
@section('description', 'Learn about Hyper Garace: honest Scandinavian craftsmanship, eco-certified timber, and design-forward interiors.')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>About Us</span>
    </nav>

    <header class="h-page-header">
        <h1>Where Design Meets Function</h1>
        <p>Founded by designers and cabinetmakers, Hyper Garace bridges architectural minimalism with the warmth of everyday living.</p>
    </header>

    <section class="h-team-split" style="margin-bottom:6rem">
        <div class="h-team-media">
            <img src="{{ \App\Support\HyperCatalog::asset('team-studio.webp') }}" alt="Hyper Garace Studio Team">
        </div>
        <div style="display:grid;gap:1.8rem">
            <h2 style="font-size:var(--fs-h2);line-height:1.2">Honest materials, direct from Nordic workshops</h2>
            <p style="color:var(--color-subtext)">Traditional divides between personal and professional space are fading. Every chair, sofa, lamp, and table in our studio is proportioned to live effortlessly across calm living rooms and creative workspaces.</p>
            <div class="h-team-stats">
                <div class="h-team-stat">✓ 100% FSC-Certified Oak, Ash &amp; Walnut</div>
                <div class="h-team-stat">✓ 4.8 Average Verified Customer Rating</div>
                <div class="h-team-stat">✓ 10-Year Structural Frame Guarantee</div>
            </div>
            <div style="display:flex;gap:1.2rem;flex-wrap:wrap">
                <a class="h-btn h-btn--dark" href="{{ route('hyper.collection', 'all') }}">Explore Catalog</a>
                <a class="h-btn h-btn--outline" href="{{ route('hyper.stores') }}">Visit a Showroom</a>
            </div>
        </div>
    </section>

    <section style="background:var(--color-lime);border-radius:1rem;padding:4.8rem;margin-bottom:6rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(20rem,1fr));gap:3rem;text-align:center">
        <div><strong style="font-size:4.2rem;display:block;line-height:1">50+</strong><span>Studio Furniture Lines</span></div>
        <div><strong style="font-size:4.2rem;display:block;line-height:1">100%</strong><span>Eco-Certified Timber</span></div>
        <div><strong style="font-size:4.2rem;display:block;line-height:1">24h</strong><span>Express Warehouse Dispatch</span></div>
        <div><strong style="font-size:4.2rem;display:block;line-height:1">4.8★</strong><span>Client Satisfaction</span></div>
    </section>

    <section>
        <h2 style="font-size:var(--fs-h2);margin-bottom:2.4rem">Our Flagship Showrooms</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(26rem,1fr));gap:2.4rem">
            @foreach($stores as $st)
                <article style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:1rem">
                    <h3 style="font-size:2rem">{{ $st['name'] }}</h3>
                    <p style="color:var(--color-subtext)">{{ $st['address'] }}</p>
                    <p style="font-size:1.35rem">{{ $st['hours'] }}</p>
                    <a class="h-text-link" href="{{ route('hyper.stores') }}">Store Details ›</a>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
