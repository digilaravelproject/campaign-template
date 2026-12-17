@extends('minimal.layout')

@section('title', 'Search — Voltix - Minimal')

@section('content')
    <section class="minimal-search-page color-scheme-1">
        <div class="container">
            <div style="text-align:center;margin-bottom:3rem;">
                <h1 class="h1" style="margin-bottom:1.8rem;">SEARCH</h1>
                <form action="{{ route('minimal.search') }}" method="get" class="minimal-search-bar-form">
                    <input type="search" name="q" value="{{ $query }}" placeholder="Search products, fabrics, or categories..." aria-label="Search store">
                    <button type="submit" class="btn_a">SEARCH</button>
                </form>
            </div>

            <div class="minimal-coll-toolbar">
                <div class="minimal-coll-pill">
                    @if ($query !== '' || ($selectedType !== '' && strtolower($selectedType) !== 'all'))
                        <a href="{{ route('minimal.search') }}" class="minimal-filter-trigger" style="text-decoration:none;">Clear Filters</a>
                    @endif
                    <span class="minimal-coll-count">{{ count($results) }} {{ count($results) === 1 ? 'product' : 'products' }}</span>
                </div>

                <form method="get" action="{{ route('minimal.search') }}" class="minimal-sort-pill">
                    <input type="hidden" name="q" value="{{ $query }}">
                    <select name="type" class="minimal-sort-select" onchange="this.form.submit()" aria-label="Filter by product type">
                        <option value="all">All types</option>
                        @foreach ($types as $t)
                            <option value="{{ $t }}" {{ strtolower($selectedType) === strtolower($t) ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    <select name="sort" class="minimal-sort-select" onchange="this.form.submit()" aria-label="Sort search results">
                        <option value="relevance" {{ $activeSort === 'relevance' ? 'selected' : '' }}>Relevance</option>
                        <option value="price-asc" {{ $activeSort === 'price-asc' ? 'selected' : '' }}>Price, low to high</option>
                        <option value="price-desc" {{ $activeSort === 'price-desc' ? 'selected' : '' }}>Price, high to low</option>
                    </select>
                </form>
            </div>

            @if (count($results) === 0)
                <div style="text-align:center;padding:7rem 2rem;background:#f3f3f6;border-radius:10px;">
                    <h2 class="h3" style="margin-bottom:1rem;">No results found for “{{ $query }}”</h2>
                    <p style="color:#5c6066;margin-bottom:2rem;">Try searching for Coat, Sweater, Linen, Jeans, or Shirt.</p>
                    <a href="{{ route('minimal.collection', 'all') }}" class="btn_a">BROWSE ALL PRODUCTS</a>
                </div>
            @else
                <div class="minimal-coll-grid">
                    @foreach ($results as $prod)
                        <div>@include('minimal.partials.product-card', ['product' => $prod])</div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
