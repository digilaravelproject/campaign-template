@extends('precious.layout')

@section('title', $collection['title'] . ' — Adorn Precious')
@section('description', $collection['description'])

@section('content')
    <section class="pr-collection-hero">
        <div class="pr-container">
            <div class="pr-collection-hero-grid">
                <div class="pr-collection-hero-text">
                    <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('precious.home') }}">Home</a>
                        <span>/</span>
                        <a href="{{ route('precious.collections') }}">Collections</a>
                        <span>/</span>
                        <span>{{ $collection['title'] }}</span>
                    </nav>
                    <h1 class="pr-page-title">{{ $collection['title'] }}</h1>
                    <p class="pr-page-subtitle">{{ $collection['description'] }}</p>
                </div>
                @if(!empty($collection['image']))
                    <div class="pr-collection-hero-media">
                        <img src="{{ \App\Support\PreciousCatalog::img($collection['image']) }}" alt="{{ $collection['title'] }}">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="pr-section pr-collection-main">
        <div class="pr-container">
            <div class="pr-collection-toolbar">
                <div class="pr-toolbar-left">
                    <button type="button" class="pr-btn pr-btn-outline-dark pr-btn-sm pr-mobile-filter-btn" id="prFilterToggleBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M4 6h16M7 12h10M10 18h4" stroke-linecap="round"/>
                        </svg>
                        <span>Filters</span>
                    </button>
                    <span class="pr-result-count">{{ $totalCount }} {{ $totalCount === 1 ? 'product' : 'products' }}</span>
                </div>

                <div class="pr-toolbar-right">
                    <div class="pr-grid-switcher" aria-label="Grid layout">
                        <button type="button" class="pr-grid-btn" data-grid-cols="2" aria-label="2 columns">2</button>
                        <button type="button" class="pr-grid-btn" data-grid-cols="3" aria-label="3 columns">3</button>
                        <button type="button" class="pr-grid-btn is-active" data-grid-cols="4" aria-label="4 columns">4</button>
                    </div>

                    <form method="get" action="{{ route('precious.collection', $collection['slug']) }}" class="pr-sort-form">
                        @foreach(array_filter($activeFilters, fn($v) => $v !== null && $v !== '') as $fk => $fv)
                            <input type="hidden" name="{{ $fk }}" value="{{ $fv }}">
                        @endforeach
                        <label for="prSortSelect" class="pr-sr-only">Sort by</label>
                        <select name="sort" id="prSortSelect" onchange="this.form.submit()">
                            <option value="featured" @selected($sort === 'featured')>Sort: Featured</option>
                            <option value="best-selling" @selected($sort === 'best-selling')>Best Selling</option>
                            <option value="title-asc" @selected($sort === 'title-asc')>Alphabetically, A-Z</option>
                            <option value="title-desc" @selected($sort === 'title-desc')>Alphabetically, Z-A</option>
                            <option value="price-asc" @selected($sort === 'price-asc')>Price, low to high</option>
                            <option value="price-desc" @selected($sort === 'price-desc')>Price, high to low</option>
                        </select>
                    </form>
                </div>
            </div>

            @php
                $hasActive = count(array_filter($activeFilters, fn($v) => $v !== null && $v !== '')) > 0;
            @endphp
            @if($hasActive)
                <div class="pr-active-filters">
                    @foreach($activeFilters as $fk => $fv)
                        @if($fv !== null && $fv !== '')
                            @php
                                $qWithout = request()->query();
                                unset($qWithout[$fk], $qWithout['page']);
                            @endphp
                            <a href="{{ route('precious.collection', array_merge(['slug' => $collection['slug']], $qWithout)) }}" class="pr-filter-chip">
                                <span>{{ ucfirst(str_replace('_', ' ', $fk)) }}: {{ str_replace('_', ' ', $fv) }}</span>
                                <span aria-hidden="true">&times;</span>
                            </a>
                        @endif
                    @endforeach
                    <a href="{{ route('precious.collection', ['slug' => $collection['slug'], 'sort' => $sort]) }}" class="pr-clear-filters">Clear all</a>
                </div>
            @endif

            <div class="pr-collection-layout">
                <aside class="pr-filter-sidebar" id="prFilterSidebar" aria-label="Filter products">
                    <div class="pr-filter-head-mob">
                        <h3>Filter By</h3>
                        <button type="button" class="pr-drawer-close" id="prFilterCloseBtn" aria-label="Close filters">&times;</button>
                    </div>

                    <form method="get" action="{{ route('precious.collection', $collection['slug']) }}" class="pr-filter-form">
                        <input type="hidden" name="sort" value="{{ $sort }}">

                        <div class="pr-filter-group">
                            <h4>Collections</h4>
                            <ul class="pr-filter-links">
                                @foreach($allCollections as $c)
                                    <li>
                                        <a href="{{ route('precious.collection', $c['slug']) }}" class="{{ $c['slug'] === $collection['slug'] ? 'is-active' : '' }}">
                                            {{ $c['title'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="pr-filter-group">
                            <h4>Availability</h4>
                            <label class="pr-check-label">
                                <input type="radio" name="availability" value="in_stock" @checked($activeFilters['availability'] === 'in_stock') onchange="this.form.submit()">
                                <span>In stock ({{ $availabilityCounts['in_stock'] }})</span>
                            </label>
                            <label class="pr-check-label">
                                <input type="radio" name="availability" value="out_of_stock" @checked($activeFilters['availability'] === 'out_of_stock') onchange="this.form.submit()">
                                <span>Out of stock ({{ $availabilityCounts['out_of_stock'] }})</span>
                            </label>
                            @if($activeFilters['availability'])
                                <label class="pr-check-label">
                                    <input type="radio" name="availability" value="" onchange="this.form.submit()">
                                    <span>All</span>
                                </label>
                            @endif
                        </div>

                        @if(!empty($typeCounts))
                            <div class="pr-filter-group">
                                <h4>Category</h4>
                                @foreach($typeCounts as $type => $cnt)
                                    <label class="pr-check-label">
                                        <input type="radio" name="type" value="{{ $type }}" @checked($activeFilters['type'] === $type) onchange="this.form.submit()">
                                        <span>{{ $type }} ({{ $cnt }})</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($colorCounts))
                            <div class="pr-filter-group">
                                <h4>Metal Color</h4>
                                @foreach($colorCounts as $cname => $cnt)
                                    <label class="pr-check-label">
                                        <input type="radio" name="color" value="{{ $cname }}" @checked($activeFilters['color'] === $cname) onchange="this.form.submit()">
                                        <span>{{ $cname }} ({{ $cnt }})</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        <div class="pr-filter-group">
                            <h4>Price (USD)</h4>
                            <div class="pr-price-inputs">
                                <input type="number" name="min_price" placeholder="Min" min="0" step="1" value="{{ $activeFilters['min_price'] }}">
                                <span>&ndash;</span>
                                <input type="number" name="max_price" placeholder="Max" min="0" step="1" value="{{ $activeFilters['max_price'] }}">
                            </div>
                            <button type="submit" class="pr-btn pr-btn-primary pr-btn-sm pr-btn-full" style="margin-top: 1rem;">Apply Filters</button>
                        </div>
                    </form>
                </aside>

                <div class="pr-collection-products-area">
                    @if(empty($products))
                        <div class="pr-empty-state">
                            <h2>No products matched your filters</h2>
                            <p>Try clearing one or more filters to view all pieces in {{ $collection['title'] }}.</p>
                            <a href="{{ route('precious.collection', $collection['slug']) }}" class="pr-btn pr-btn-primary">Reset Filters</a>
                        </div>
                    @else
                        <div class="pr-products-grid cols-4" id="prCollectionGrid">
                            @foreach($products as $product)
                                @include('precious.partials.product-card', ['product' => $product])
                            @endforeach
                        </div>

                        @if($totalPages > 1)
                            <nav class="pr-pagination" aria-label="Pagination">
                                @for($p = 1; $p <= $totalPages; $p++)
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}"
                                       class="pr-page-num {{ $p === $page ? 'is-active' : '' }}">{{ $p }}</a>
                                @endfor
                            </nav>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
