@extends('precious.layout')

@section('title', $policy['title'] . ' — Adorn Precious')

@section('content')
    <section class="pr-page-banner">
        <div class="pr-container pr-article-narrow">
            <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <span>{{ $policy['title'] }}</span>
            </nav>
            <h1 class="pr-page-title">{{ $policy['title'] }}</h1>
        </div>
    </section>

    <section class="pr-section">
        <div class="pr-container pr-article-narrow">
            <div class="pr-rte">
                {!! $policy['body_html'] !!}
            </div>
        </div>
    </section>
@endsection
