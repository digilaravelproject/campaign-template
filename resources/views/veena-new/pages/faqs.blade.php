@extends('veena-new.layout')

@section('title', 'FAQs — Outfit.')

@section('content')
<div class="page-width" style="padding-bottom:6rem;">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>FAQs</span>
    </nav>

    <div class="vn-page-head">
        <h1 style="margin-bottom:1rem;">Frequently Asked Questions</h1>
        <p style="font-size:1.55rem;color:#555;">Ensure that your FAQs are regularly updated based on common customer queries and changes in your business operations.</p>
    </div>

    <div>
        @foreach ($faqs as $idx => $faq)
            <div class="vn-accordion-item {{ $idx === 0 ? 'is-open' : '' }}">
                <button type="button" class="vn-accordion-btn">
                    <span>{{ $faq['q'] }}</span>
                    <span class="vn-acc-icon">{{ $idx === 0 ? '−' : '+' }}</span>
                </button>
                <div class="vn-accordion-panel">{{ $faq['a'] }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection
