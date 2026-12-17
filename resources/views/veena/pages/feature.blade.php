@extends('veena.layout')

@section('title', 'Theme Feature — Outfit.')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $features = [
        ['High-Conversion Header & Mega Menus', 'Multi-column desktop mega menus with curated category imagery and nested mobile slide panels.', 'feature-header.webp'],
        ['Predictive Visual Search', 'Instant keyword filtering across catalog products, editorial journal entries, and curated collection tags.', 'feature-search.webp'],
        ['Interactive Swatches & Quick Look', 'Color swatch previews directly on product cards alongside modal Quick Look size & variant selection.', 'feature-color.jpg'],
        ['Flexible Editorial Collage & Lookbooks', 'Shoppable hotspot pins, muted autoplay video slots, and multi-column trio merchandise displays.', 'feature-flex.webp'],
        ['Free Shipping Progress Bar', 'Dynamic shopping bag threshold tracker engineered to boost average order value seamlessly.', 'feature-card.jpg'],
        ['Countdown Urgency & Trust Badges', 'Clean neutral gift-grade blocks paired with crisp vector trust badges and mobile-first grids.', 'feature-badges.webp'],
    ];
@endphp

<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Theme Feature' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>Veena Theme Architecture</h1>
        <p>Engineered for rapid merchandising, mobile responsiveness, and editorial storytelling.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width">
        <div class="veena-catalog-grid" data-cols="3">
            @foreach ($features as [$fTitle, $fDesc, $fImg])
                <article class="veena-card">
                    <div class="veena-card__media" style="aspect-ratio:16/10;">
                        <img src="{{ $a($fImg) }}" alt="{{ $fTitle }}" class="veena-card__img" loading="lazy">
                    </div>
                    <div class="veena-card__info">
                        <h2 class="veena-card__title" style="font-size:18px;">{{ $fTitle }}</h2>
                        <p style="margin:6px 0 0;font-size:14px;color:var(--veena-muted);">{{ $fDesc }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
