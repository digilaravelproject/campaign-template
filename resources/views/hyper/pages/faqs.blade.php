@extends('hyper.layout')

@section('title', 'FAQs — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>FAQs</span>
    </nav>

    <header class="h-page-header">
        <h1>Frequently Asked Questions</h1>
        <p>Everything you need to know about shipping, promo codes, FSC timber care, and 30-day returns.</p>
    </header>

    <div class="h-pdp-accordion" style="max-width:86rem">
        @foreach($faqs as $i => $faq)
            <details {{ $i === 0 ? 'open' : '' }}>
                <summary>{{ $faq['q'] }} <span>⌄</span></summary>
                <p style="padding-top:1.2rem;color:var(--color-subtext)">{{ $faq['a'] }}</p>
            </details>
        @endforeach
    </div>

    <div style="margin-top:4.8rem;background:var(--color-lime);padding:3.6rem;border-radius:1rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:2rem">
        <div>
            <h2 style="font-size:2.4rem">Still need help?</h2>
            <p>Our customer care specialists are available Mon–Sat, 9am–6pm EST.</p>
        </div>
        <a class="h-btn h-btn--dark" href="{{ route('hyper.contact') }}">Contact Support</a>
    </div>
</div>
@endsection
