@extends('hyper.layout')

@section('title', 'Find a Store — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Find a Store</span>
    </nav>

    <header class="h-page-header">
        <h1>Find a Studio Showroom</h1>
        <p>Test our chairs and sofas in person, explore timber swatches, or pick up online orders in 2 hours.</p>
    </header>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(30rem,1fr));gap:2.4rem">
        @foreach($stores as $st)
            <article style="background:var(--color-bg-card);padding:3.2rem;border-radius:1rem;display:grid;gap:1.2rem;align-content:start">
                <span class="h-badge h-badge--hot" style="width:max-content">Open Today</span>
                <h2 style="font-size:2.2rem">{{ $st['name'] }}</h2>
                <p style="color:var(--color-subtext)">{{ $st['address'] }}</p>
                <p style="font-size:1.4rem"><strong>Hours:</strong> {{ $st['hours'] }}</p>
                <p style="font-size:1.4rem"><strong>Phone:</strong> {{ $st['phone'] }} · <strong>Email:</strong> {{ $st['email'] }}</p>
                <div style="display:flex;flex-wrap:wrap;gap:0.8rem;margin-top:0.6rem">
                    @foreach($st['services'] as $srv)
                        <span style="background:#fff;padding:0.5rem 1.2rem;border-radius:10rem;font-size:1.25rem;font-weight:600">✓ {{ $srv }}</span>
                    @endforeach
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
