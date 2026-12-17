@extends('veena.layout')

@section('title', 'FAQs — Outfit.')

@section('content')
@php
    $faqs = \App\Support\VeenaCatalog::faqs();
@endphp

<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['FAQs' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>Frequently Asked Questions</h1>
        <p>Quick answers on express shipping, easy 30-day exchanges, garment care, and international sizing.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width" style="max-width:860px;">
        <div class="veena-faq__list">
            @foreach ($faqs as $idx => [$q, $ans])
                <details class="veena-faq__item" {{ $idx === 0 ? 'open' : '' }}>
                    <summary>
                        <span>{{ $q }}</span>
                        <span class="veena-faq__icon" aria-hidden="true"></span>
                    </summary>
                    <div class="veena-faq__answer">{{ $ans }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
