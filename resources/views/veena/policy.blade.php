@extends('veena.layout')

@php
    $policies = [
        'refund-policy' => [
            'Refund Policy',
            'Returns, Exchanges & Credit Guarantees',
            [
                ['30-Day Return Window', 'You have 30 calendar days from delivery to initiate a return or size exchange. Items must be unworn, unwashed, and include original tags and packaging.'],
                ['Instant Exchange Processing', 'Exchange orders dispatch as soon as your return pickup is scanned, ensuring zero downtime waiting for the right fit.'],
                ['Refund Timeline', 'Approved refunds are credited back to your original payment method within 5–7 business days after inspection.'],
            ],
        ],
        'privacy-policy' => [
            'Privacy Policy',
            'How Outfit. Collects & Protects Customer Data',
            [
                ['Information We Collect', 'We collect only the contact, shipping, and preference information required to fulfill orders and personalize your shopping experience.'],
                ['Checkout & Security', 'All payment transactions are encrypted with 256-bit SSL security. We never sell or lease personal customer records to third parties.'],
                ['Your Controls', 'You may request access to, correction of, or deletion of your account information at any time via our Contact page.'],
            ],
        ],
        'terms-of-service' => [
            'Terms of Service',
            'Storefront Conditions & Customer Agreement',
            [
                ['Storefront Use', 'By browsing or ordering through the Outfit. Veena demo store, you agree to accurate order submissions and lawful use of site content.'],
                ['Pricing & Availability', 'All product prices are displayed in Indian Rupees (INR) inclusive of applicable demo tax calculations and are subject to inventory availability.'],
                ['Intellectual Property', 'All photography, editorial copy, and brand marks belong to Outfit. Studio and may not be redistributed without permission.'],
            ],
        ],
    ];
    [$title, $sub, $blocks] = $policies[$slug] ?? $policies['refund-policy'];
@endphp

@section('title', $title . ' — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => [$title => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>{{ $title }}</h1>
        <p>{{ $sub }}</p>
    </div>
</section>

<div class="page-width">
    <div class="veena-prose">
        @foreach ($blocks as [$heading, $body])
            <h2>{{ $heading }}</h2>
            <p>{{ $body }}</p>
        @endforeach
    </div>
</div>
@endsection
