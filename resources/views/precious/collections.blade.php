@extends('precious.layout')

@section('title', 'Our Collections — Adorn Precious')
@section('description', 'Browse all fine jewelry collections at Adorn Precious: necklaces, rings, earrings, bracelets, engagements, and bridal gifts.')

@section('content')
    <section class="pr-page-banner">
        <div class="pr-container">
            <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <span>Collections</span>
            </nav>
            <h1 class="pr-page-title">Our collections</h1>
            <p class="pr-page-subtitle">Discover timeless pieces crafted for everyday radiance and life’s most meaningful milestones.</p>
        </div>
    </section>

    <section class="pr-section pr-collections-index">
        <div class="pr-container">
            <div class="pr-collections-grid">
                @foreach($collections as $col)
                    <a href="{{ route('precious.collection', $col['slug']) }}" class="pr-col-index-card">
                        <div class="pr-col-index-img">
                            <img src="{{ \App\Support\PreciousCatalog::img($col['image']) }}" alt="{{ $col['title'] }}" loading="lazy">
                        </div>
                        <div class="pr-col-index-meta">
                            <h2>{{ $col['title'] }}</h2>
                            <span class="pr-col-index-link">Shop Collection &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
