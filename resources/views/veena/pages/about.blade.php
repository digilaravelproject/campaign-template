@extends('veena.layout')

@section('title', 'About Us — Outfit.')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
@endphp

<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['About Us' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>Crafted With Purpose</h1>
        <p>Outfit. builds timeless everyday clothing rooted in honest natural fibers, tailored proportions, and small-batch craft.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:36px;align-items:center;">
        <div style="border-radius:var(--radius);overflow:hidden;aspect-ratio:4/3;">
            <img src="{{ $a('about-story.jpg') }}" alt="Our Atelier Studio" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div>
            <h2 style="font-size:30px;margin-bottom:14px;">Quiet Elegance For Everyday Dressing</h2>
            <p style="color:var(--veena-muted);margin:0 0 14px;">Founded with the belief that great style belongs to durability rather than seasonal disposable trends, every collection starts at the fabric mill before touching a cutting table.</p>
            <p style="color:var(--veena-muted);margin:0 0 24px;">From heavyweight brushed fleece to full-grain vegetable-tanned leather goods, our garments balance utility, breathability, and crisp structure.</p>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--red">Explore Products</a>
        </div>
    </div>
</section>

<section class="veena-section veena-section--gray">
    <div class="page-width" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:36px;align-items:center;">
        <div>
            <h2 style="font-size:30px;margin-bottom:14px;">Designed By Independent Stylists</h2>
            <p style="color:var(--veena-muted);margin:0 0 20px;">Every silhouette is wear-tested across climates and commutes so colorways layer effortlessly from morning coffee to travel departures.</p>
            <a href="{{ route('veena.contact') }}" class="veena-btn veena-btn--outline">Visit Our Flagship</a>
        </div>
        <div style="border-radius:var(--radius);overflow:hidden;aspect-ratio:4/3;">
            <img src="{{ $a('about-stylist.jpg') }}" alt="Studio Fitting Session" style="width:100%;height:100%;object-fit:cover;">
        </div>
    </div>
</section>
@endsection
