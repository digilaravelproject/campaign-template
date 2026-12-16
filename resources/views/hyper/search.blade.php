@extends('hyper.layout')

@section('title', ($query ? 'Search: ' . $query : 'Search') . ' — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Search</span>
    </nav>

    <header class="h-page-header">
        <h1>{{ $query ? 'Results for “' . $query . '”' : 'Search Hyper Garace' }}</h1>
        <p>{{ count($results) }} {{ count($results) === 1 ? 'product' : 'products' }} found{{ $selectedType && $selectedType !== 'all' ? ' in ' . $selectedType : '' }}.</p>

        <form action="{{ route('hyper.search') }}" method="GET" class="h-search-pill" style="max-width:62rem;margin-top:2rem">
            <select class="h-search-select" name="type">
                <option value="all">All Categories</option>
                @foreach(['Chairs','Sofas','Tables','Lighting','Storage','Accessories','Benches','Bowls','Decor','Stools','Vases'] as $t)
                    <option value="{{ $t }}" {{ strtolower($selectedType) === strtolower($t) ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            <input class="h-search-input" type="search" name="q" value="{{ $query }}" placeholder="Search chairs, sofas, lamps, oak tables...">
            <button class="h-search-submit" type="submit" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7.5"/><path d="m20 20-3.5-3.5"/></svg>
            </button>
        </form>
    </header>

    @if(count($results) === 0)
        <div style="background:var(--color-bg-card);padding:5rem 2.4rem;border-radius:1rem;text-align:center">
            <h2 style="font-size:2.4rem;margin-bottom:0.8rem">No products matched “{{ $query }}”</h2>
            <p style="color:var(--color-subtext);margin-bottom:2.4rem">Try searching for “Chair”, “Sofa”, “Lamp”, or browse a popular category below.</p>
            <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem">
                @foreach(array_slice($categories, 0, 6) as $cat)
                    <a class="h-btn h-btn--outline h-btn--sm" href="{{ route('hyper.collection', $cat['slug']) }}">{{ $cat['title'] }}</a>
                @endforeach
            </div>
        </div>
    @else
        <div class="h-catalog-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:5rem">
            @foreach($results as $prod)
                @include('hyper.partials.product-card', ['product' => $prod])
            @endforeach
        </div>
    @endif

    @if(count($blogResults) > 0)
        <section style="border-top:1px solid var(--color-border-subtle);padding-top:4rem">
            <h2 style="font-size:2.4rem;margin-bottom:2.2rem">Journal &amp; Inspiration</h2>
            <div class="h-editorial-grid" style="grid-template-columns:repeat(auto-fill,minmax(26rem,1fr))">
                @foreach($blogResults as $post)
                    <a class="h-editorial-card" href="{{ route('hyper.article', $post['slug']) }}">
                        <div class="h-editorial-card__img" style="aspect-ratio:4/3">
                            <img src="{{ \App\Support\HyperCatalog::asset($post['image']) }}" alt="{{ $post['title'] }}" loading="lazy">
                        </div>
                        <span style="font-size:1.25rem;font-weight:700;color:var(--color-indigo)">{{ $post['category'] }}</span>
                        <h3>{{ $post['title'] }}</h3>
                        <p>{{ $post['excerpt'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
