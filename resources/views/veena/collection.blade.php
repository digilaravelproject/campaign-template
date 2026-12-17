@extends('veena.layout')

@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $aliases = ['men' => 'mens', 'women' => 'womens', 't-shirts' => 't-shirt'];
    $normalizedSlug = $aliases[$slug] ?? $slug;
    $meta = \App\Support\VeenaCatalog::collectionsMeta();
    [$colTitle, $colDesc, $colBanner] = $meta[$normalizedSlug] ?? [$meta['all'][0], $meta['all'][1], $meta['all'][2]];
    $items = \App\Support\VeenaCatalog::getCollectionProducts($normalizedSlug);
    $allSwatches = collect($items)->flatMap(fn ($p) => $p['colors'] ?? [])->unique('name')->values();
@endphp

@section('title', $colTitle . ' — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', [
        'items' => [
            'Collections' => route('veena.collections'),
            $colTitle => null,
        ],
    ])

    <div class="veena-col-banner">
        <img src="{{ $a($colBanner) }}" alt="{{ $colTitle }}">
        <div class="veena-col-banner__copy">
            <h1>{{ $colTitle }}</h1>
            <p style="margin:0;color:var(--veena-text);">{{ $colDesc }}</p>
        </div>
    </div>

    <div class="veena-col-layout">
        <aside class="veena-col-sidebar" id="col-sidebar" aria-label="Collection filters">
            <div class="veena-col-sidebar__box veena-col-nav">
                <div class="veena-col-sidebar__title">Collections</div>
                <details open>
                    <summary><span>Shop Categories</span><span>&#9662;</span></summary>
                    <div class="veena-col-nav__sub">
                        <a href="{{ route('veena.collection', 'all') }}" class="{{ $slug === 'all' ? 'is-active' : '' }}">All Products</a>
                        <a href="{{ route('veena.collection', 'men') }}" class="{{ $slug === 'men' ? 'is-active' : '' }}">Men's Clothing</a>
                        <a href="{{ route('veena.collection', 'women') }}" class="{{ $slug === 'women' ? 'is-active' : '' }}">Women's Clothing</a>
                        <a href="{{ route('veena.collection', 'best-selling') }}" class="{{ $slug === 'best-selling' ? 'is-active' : '' }}">Best Selling</a>
                        <a href="{{ route('veena.collection', 'latest-styles') }}" class="{{ $slug === 'latest-styles' ? 'is-active' : '' }}">Latest Styles</a>
                        <a href="{{ route('veena.collection', 'trends') }}" class="{{ $slug === 'trends' ? 'is-active' : '' }}">Trends</a>
                    </div>
                </details>
                <details>
                    <summary><span>By Category</span><span>&#9662;</span></summary>
                    <div class="veena-col-nav__sub">
                        <a href="{{ route('veena.collection', 'jackets') }}" class="{{ $slug === 'jackets' ? 'is-active' : '' }}">Jackets &amp; Coats</a>
                        <a href="{{ route('veena.collection', 't-shirts') }}" class="{{ $slug === 't-shirts' ? 'is-active' : '' }}">T-Shirts &amp; Tops</a>
                        <a href="{{ route('veena.collection', 'bags') }}" class="{{ $slug === 'bags' ? 'is-active' : '' }}">Leather Bags</a>
                        <a href="{{ route('veena.collection', 'shoes') }}" class="{{ $slug === 'shoes' ? 'is-active' : '' }}">Shoes &amp; Sandals</a>
                        <a href="{{ route('veena.collection', 'accessories') }}" class="{{ $slug === 'accessories' ? 'is-active' : '' }}">Hats &amp; Accessories</a>
                    </div>
                </details>
            </div>

            <div class="veena-col-sidebar__box">
                <div class="veena-col-sidebar__title">Availability</div>
                <div class="veena-filter-list">
                    <label class="veena-filter-check">
                        <input type="checkbox" data-filter-stock value="in-stock">
                        <span>In stock</span>
                    </label>
                    <label class="veena-filter-check">
                        <input type="checkbox" data-filter-stock value="out-of-stock">
                        <span>Out of stock</span>
                    </label>
                </div>
            </div>

            <div class="veena-col-sidebar__box">
                <div class="veena-col-sidebar__title">Max Price (Rs.)</div>
                <input type="number" id="filter-max-price" class="veena-select" style="width:100%;" placeholder="e.g. 2000" min="100" step="100">
            </div>

            <div class="veena-col-sidebar__box">
                <div class="veena-col-sidebar__title">Color</div>
                <div class="veena-filter-colors">
                    @foreach ($allSwatches as $sw)
                        <button type="button"
                            class="veena-filter-color-btn"
                            style="background:{{ $sw['hex'] }};"
                            title="{{ $sw['name'] }}"
                            aria-label="Filter by {{ $sw['name'] }}"
                            data-filter-color="{{ $sw['name'] }}"></button>
                    @endforeach
                </div>
            </div>

            <div class="veena-col-sidebar__box" style="border-bottom:0;">
                <div class="veena-col-sidebar__title">Product Type</div>
                <div class="veena-filter-list">
                    @foreach (['jackets' => 'Jackets & Knitwear', 'shirts' => 'Shirts & Tees', 'bags' => 'Bags', 'shoes' => 'Footwear', 'accessories' => 'Accessories'] as $tKey => $tLabel)
                        <label class="veena-filter-check">
                            <input type="checkbox" data-filter-type value="{{ $tKey }}">
                            <span>{{ $tLabel }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="button" class="veena-btn veena-btn--dark veena-btn--full veena-mobile-filter-btn" data-close-drawer>Apply Filters</button>
        </aside>

        <div>
            <div class="veena-toolbar">
                <div class="veena-toolbar__left">
                    <button type="button" class="veena-btn veena-btn--outline veena-mobile-filter-btn" data-open-filter>Filter</button>
                    <span id="catalog-count" style="font-size:14px;color:var(--veena-muted);">{{ count($items) }} products</span>
                </div>

                <div class="veena-toolbar__right">
                    <div class="veena-grid-switches" aria-label="Grid layout">
                        <button type="button" class="veena-grid-btn" data-grid-cols="2">2</button>
                        <button type="button" class="veena-grid-btn is-active" data-grid-cols="3">3</button>
                        <button type="button" class="veena-grid-btn" data-grid-cols="4">4</button>
                        <button type="button" class="veena-grid-btn" data-grid-cols="list">List</button>
                    </div>

                    <select id="catalog-sort" class="veena-select" aria-label="Sort products">
                        <option value="featured">Featured</option>
                        <option value="price-asc">Price, low to high</option>
                        <option value="price-desc">Price, high to low</option>
                        <option value="alpha-asc">Alphabetically, A-Z</option>
                        <option value="alpha-desc">Alphabetically, Z-A</option>
                    </select>
                </div>
            </div>

            <div class="veena-catalog-grid" id="catalog-grid" data-cols="3">
                @foreach ($items as $product)
                    @if ($loop->index === 2)
                        <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-grid-promo">
                            <img src="{{ $a('9e958a3b6fd0c3b7.webp') }}" alt="Flash Sale" loading="lazy">
                            <div class="veena-grid-promo__body">
                                <span>Flash Sale</span>
                                <h3>Glamorous Style Showcase</h3>
                                <span class="veena-link-underline" style="color:#fff;">Shop Offer</span>
                            </div>
                        </a>
                    @endif
                    @include('veena.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
