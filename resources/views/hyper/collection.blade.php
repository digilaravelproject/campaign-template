@extends('hyper.layout')

@section('title', $meta['title'] . ' — Hyper Garace')
@section('description', $meta['description'])

@section('content')
<div class="hyper-container">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('hyper.collections') }}">Collections</a>
        <span>/</span>
        <span>{{ $meta['title'] }}</span>
    </nav>

    <header class="h-page-header">
        <h1>{{ $meta['title'] }}</h1>
        <p>{{ $meta['description'] }}</p>
    </header>

    <div class="h-collection-toolbar">
        <div class="h-toolbar-left">
            <button type="button" class="h-filter-pill" data-toggle-filters>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                <span>Filter</span>
            </button>
            <span style="color:var(--color-subtext);font-size:1.4rem" data-collection-count>{{ count($products) }} {{ count($products) === 1 ? 'product' : 'products' }}</span>
            <button type="button" class="h-btn h-btn--secondary h-btn--sm" data-reset-filters>Clear All Filters</button>
        </div>

        <div class="h-toolbar-right">
            <label style="display:flex;align-items:center;gap:0.8rem;font-size:1.4rem">
                <span style="color:var(--color-subtext)">Sort by:</span>
                <select class="h-filter-pill" data-collection-sort aria-label="Sort products">
                    <option value="best-selling" {{ $activeSort === 'best-selling' ? 'selected' : '' }}>Best selling</option>
                    <option value="price-asc" {{ $activeSort === 'price-asc' ? 'selected' : '' }}>Price, low to high</option>
                    <option value="price-desc" {{ $activeSort === 'price-desc' ? 'selected' : '' }}>Price, high to low</option>
                    <option value="title-asc" {{ $activeSort === 'title-asc' ? 'selected' : '' }}>Alphabetically, A–Z</option>
                </select>
            </label>

            <div style="display:flex;align-items:center;gap:0.8rem">
                <span style="font-size:1.35rem;color:var(--color-subtext)">View as:</span>
                <button type="button" class="h-view-btn is-active" data-view-mode="grid" aria-label="Grid view">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </button>
                <button type="button" class="h-view-btn" data-view-mode="list" aria-label="List view">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div class="h-collection-layout" style="padding-bottom:7rem">
        <!-- Filter Sidebar -->
        <aside class="h-filter-sidebar" data-filter-sidebar aria-label="Collection filters">
            <details class="h-filter-group" open>
                <summary>Availability <span>−</span></summary>
                <div class="h-filter-check">
                    <label><input type="checkbox" value="in-stock" data-filter-avail> In stock</label>
                    <span style="color:var(--color-subtext)">{{ $inStockCount }}</span>
                </div>
                <div class="h-filter-check">
                    <label><input type="checkbox" value="out-of-stock" data-filter-avail> Out of stock</label>
                    <span style="color:var(--color-subtext)">{{ $outStockCount }}</span>
                </div>
            </details>

            <details class="h-filter-group" open>
                <summary>Price <span>−</span></summary>
                <p style="font-size:1.35rem;color:var(--color-subtext);margin-bottom:1rem">The highest price is ${{ number_format($maxCatalogPrice, 2) }}</p>
                <input type="range" min="0" max="{{ $maxCatalogPrice }}" value="{{ $maxCatalogPrice }}" data-price-range style="width:100%;accent-color:#000">
                <div class="h-price-inputs">
                    <input type="number" min="0" value="0" data-filter-min-price aria-label="Minimum price">
                    <input type="number" min="0" value="{{ $maxCatalogPrice }}" data-filter-max-price aria-label="Maximum price">
                </div>
            </details>

            <details class="h-filter-group" open>
                <summary>Category <span>−</span></summary>
                @foreach($allTypes as $typeName => $cnt)
                    <div class="h-filter-check">
                        <label><input type="checkbox" value="{{ $typeName }}" data-filter-type> {{ $typeName }}</label>
                        <span style="color:var(--color-subtext)">{{ $cnt }}</span>
                    </div>
                @endforeach
            </details>

            <details class="h-filter-group">
                <summary>Color <span>+</span></summary>
                @foreach($allColors as $cName => $cHex)
                    <div class="h-filter-check">
                        <label>
                            <input type="checkbox" value="{{ $cName }}" data-filter-color>
                            <span style="width:1.4rem;height:1.4rem;border-radius:0.3rem;background:{{ $cHex }};border:1px solid rgba(0,0,0,.15);display:inline-block"></span>
                            {{ $cName }}
                        </label>
                    </div>
                @endforeach
            </details>

            <button type="button" class="h-btn h-btn--secondary h-btn--sm" data-reset-filters style="width:100%;margin-top:1.2rem">Clear All Filters</button>
        </aside>

        <!-- Product Grid -->
        <div>
            <div class="h-catalog-grid" data-catalog-grid>
                <a class="h-inline-promo" href="{{ route('hyper.collection', 'lighting') }}" style="min-height:36rem">
                    <img src="{{ \App\Support\HyperCatalog::asset('mega-home-decor.webp') }}" alt="Saving $30 for Lighting">
                    <div>
                        <span>Home &amp; Decor</span>
                        <h3>Saving $30 for Lighting</h3>
                    </div>
                    <span class="h-btn h-btn--light h-btn--sm" style="width:max-content">Shop Now</span>
                </a>

                @foreach($products as $prod)
                    @include('hyper.partials.product-card', ['product' => $prod])
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
