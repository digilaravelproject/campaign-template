@extends('hyper.layout')

@section('title', 'Customer Care — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Customer Care</span>
    </nav>

    <header class="h-page-header">
        <h1>Customer Care &amp; Warranty</h1>
        <p>Dedicated post-purchase support, timber care guidance, and white-glove delivery coordination.</p>
    </header>

    <div class="h-editorial-grid" style="grid-template-columns:repeat(auto-fit,minmax(24rem,1fr));margin-bottom:5rem">
        <div style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem">
            <h2 style="font-size:2rem;margin-bottom:0.8rem">Express Freight</h2>
            <p style="color:var(--color-subtext)">Free express shipping automatically unlocks at $500 USD with live SMS delivery windows.</p>
        </div>
        <div style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem">
            <h2 style="font-size:2rem;margin-bottom:0.8rem">30-Day Trial</h2>
            <p style="color:var(--color-subtext)">Live with your new piece for 30 days. Need a different finish? We arrange effortless exchanges.</p>
        </div>
        <div style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem">
            <h2 style="font-size:2rem;margin-bottom:0.8rem">10-Year Warranty</h2>
            <p style="color:var(--color-subtext)">All solid hardwood joinery and powder-coated steel frames carry a 10-year studio warranty.</p>
        </div>
    </div>

    <h2 style="font-size:2.4rem;margin-bottom:1.8rem">Quick Answers</h2>
    <div class="h-pdp-accordion" style="max-width:86rem">
        @foreach($faqs as $faq)
            <details>
                <summary>{{ $faq['q'] }} <span>⌄</span></summary>
                <p style="padding-top:1.2rem;color:var(--color-subtext)">{{ $faq['a'] }}</p>
            </details>
        @endforeach
    </div>
</div>
@endsection
