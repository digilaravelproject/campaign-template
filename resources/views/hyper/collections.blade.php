@extends('hyper.layout')

@section('title', 'All Collections — Hyper Garace')
@section('description', 'Explore all curated furniture, lighting, seating, and Scandinavian decor collections.')

@section('content')
<div class="hyper-container">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Collections</span>
    </nav>

    <header class="h-page-header">
        <h1>Collections</h1>
        <p>Explore architectural sofas, Danish dining chairs, warm timber tables, lighting, and studio decor.</p>
    </header>

    <section class="h-section--tight" style="padding-bottom:6rem">
        <div class="h-editorial-grid" style="grid-template-columns:repeat(auto-fill,minmax(28rem,1fr))">
            @foreach($collections as $cSlug => $col)
                <a class="h-editorial-card" href="{{ route('hyper.collection', $cSlug) }}">
                    <div class="h-editorial-card__img" style="aspect-ratio:4/3">
                        <img src="{{ \App\Support\HyperCatalog::asset($col['banner']) }}" alt="{{ $col['title'] }}" loading="lazy">
                    </div>
                    <h3>{{ $col['title'] }}</h3>
                    <p>{{ $col['description'] }}</p>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
