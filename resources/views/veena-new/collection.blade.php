@extends('veena-new.layout')

@section('title', $collection['title'] . ' — Outfit.')

@section('content')
@php
    $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f);
    $currentQuery = request()->query();
    $buildFilterUrl = function (array $overrides) use ($collection, $currentQuery) {
        $merged = array_merge($currentQuery, $overrides, ['page' => 1]);
        $clean = array_filter($merged, fn ($v) => $v !== null && $v !== '');
        return route('veena-new.collection', $collection['slug']) . ($clean ? '?' . http_build_query($clean) : '');
    };
    $promos = [
        0 => ['eyebrow' => 'Flash Sale', 'title' => 'Glamorous Style Showcase', 'desc' => 'Curated seasonal favorites at special prices.', 'slug' => 'best-selling', 'img' => 'b5913d4d_product_banner.jpg'],
        5 => ['eyebrow' => 'Summer Vibes', 'title' => 'Exclusive Offers', 'desc' => 'Lightweight silhouettes built for all-day comfort.', 'slug' => 't-shirt', 'img' => '610b057a_3-35.webp'],
        10 => ['eyebrow' => 'Runway Ready', 'title' => 'Trendy Fashion Finds', 'desc' => 'Statement outerwear and everyday carry.', 'slug' => 'jackets', 'img' => '116fe5a1_4_cd7cfd63-895a-460c-a25c-7812b0329b3b.jpg'],
    ];
@endphp

<section class="vn-col-hero">
    @if (!empty($collection['image']))
        <img src="{{ $img($collection['image']) }}" alt="{{ $collection['title'] }}">
    @endif
    <h1 class="vn-col-hero__title">{{ $collection['title'] }}</h1>
</section>

<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>{{ $collection['title'] }}</span>
    </nav>

    <p style="font-size:1.5rem;color:#444;max-width:780px;margin-bottom:2.4rem;">{{ $collection['description'] }}</p>

    <div class="vn-col-layout">
        {{-- Left Faceted Sidebar --}}
        <aside aria-label="Collection filters">
            <a href="{{ route('veena-new.collections') }}" class="vn-sidebar-box" style="display:flex;justify-content:space-between;"><span>Trends</span><span>&rsaquo;</span></a>
            <a href="{{ route('veena-new.collection', 'mens') }}" class="vn-sidebar-box" style="display:block;">Men's</a>
            <a href="{{ route('veena-new.collection', 'womens') }}" class="vn-sidebar-box" style="display:block;">Women's</a>
            <a href="{{ route('veena-new.collection', 'best-selling') }}" class="vn-sidebar-box" style="display:flex;justify-content:space-between;"><span>Latest Styles</span><span>&rsaquo;</span></a>
            <a href="{{ route('veena-new.feature') }}" class="vn-sidebar-box" style="display:block;margin-bottom:2rem;">Theme Feature</a>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                <strong style="font-size:1.6rem;">Filter:</strong>
                @if (array_filter($activeFilters))
                    <a href="{{ route('veena-new.collection', $collection['slug']) }}" style="font-size:1.3rem;color:var(--vn-red);text-decoration:underline;">Clear all</a>
                @endif
            </div>

            <div class="vn-filter-group">
                <h4>Availability</h4>
                <a href="{{ $buildFilterUrl(['availability' => $activeFilters['availability'] === 'in_stock' ? null : 'in_stock']) }}" class="vn-filter-opt {{ $activeFilters['availability'] === 'in_stock' ? 'is-active' : '' }}">
                    <span>In stock ({{ $availabilityCounts['in_stock'] }})</span>
                </a>
                <a href="{{ $buildFilterUrl(['availability' => $activeFilters['availability'] === 'out_of_stock' ? null : 'out_of_stock']) }}" class="vn-filter-opt {{ $activeFilters['availability'] === 'out_of_stock' ? 'is-active' : '' }}">
                    <span>Out of stock ({{ $availabilityCounts['out_of_stock'] }})</span>
                </a>
            </div>

            @if (!empty($colorCounts))
                <div class="vn-filter-group">
                    <h4>Color</h4>
                    @foreach (array_slice($colorCounts, 0, 10, true) as $cname => $cnt)
                        <a href="{{ $buildFilterUrl(['color' => $activeFilters['color'] === $cname ? null : $cname]) }}" class="vn-filter-opt {{ $activeFilters['color'] === $cname ? 'is-active' : '' }}">
                            <span>{{ $cname }} ({{ $cnt }})</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if (!empty($sizeCounts))
                <div class="vn-filter-group">
                    <h4>Size</h4>
                    @foreach ($sizeCounts as $sz => $cnt)
                        <a href="{{ $buildFilterUrl(['size' => $activeFilters['size'] === $sz ? null : $sz]) }}" class="vn-filter-opt {{ $activeFilters['size'] === $sz ? 'is-active' : '' }}">
                            <span>{{ $sz }} ({{ $cnt }})</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if (!empty($typeCounts))
                <div class="vn-filter-group">
                    <h4>Product Type</h4>
                    @foreach ($typeCounts as $tp => $cnt)
                        <a href="{{ $buildFilterUrl(['type' => $activeFilters['type'] === $tp ? null : $tp]) }}" class="vn-filter-opt {{ $activeFilters['type'] === $tp ? 'is-active' : '' }}">
                            <span>{{ $tp }} ({{ $cnt }})</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>

        {{-- Right Main Grid --}}
        <div>
            <div class="vn-col-toolbar">
                <div class="vn-view-btns" role="group" aria-label="Grid columns">
                    <button type="button" class="vn-view-btn" data-grid-cols="4">4 Col</button>
                    <button type="button" class="vn-view-btn is-active" data-grid-cols="3">3 Col</button>
                    <button type="button" class="vn-view-btn" data-grid-cols="1">List</button>
                </div>

                <form method="GET" action="{{ route('veena-new.collection', $collection['slug']) }}" style="display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap;">
                    @foreach ($activeFilters as $fk => $fv)
                        @if ($fv) <input type="hidden" name="{{ $fk }}" value="{{ $fv }}"> @endif
                    @endforeach
                    <label for="vnSortSelect" style="font-size:1.4rem;">Sort by:</label>
                    <select id="vnSortSelect" name="sort" onchange="this.form.submit()" style="padding:0.6rem 1.2rem;border:1px solid rgba(9,9,9,0.2);border-radius:6px;font-size:1.4rem;background:#fff;">
                        <option value="featured" @selected($sort === 'featured')>Featured</option>
                        <option value="best-selling" @selected($sort === 'best-selling')>Best selling</option>
                        <option value="title-asc" @selected($sort === 'title-asc')>Alphabetically, A-Z</option>
                        <option value="title-desc" @selected($sort === 'title-desc')>Alphabetically, Z-A</option>
                        <option value="price-asc" @selected($sort === 'price-asc')>Price, low to high</option>
                        <option value="price-desc" @selected($sort === 'price-desc')>Price, high to low</option>
                    </select>
                    <span style="font-size:1.4rem;color:#555;">{{ $totalCount }} products</span>
                </form>
            </div>

            @if (empty($products))
                <div style="text-align:center;padding:5rem 2rem;background:#f8f8f8;border-radius:8px;">
                    <h2 style="font-size:2.4rem;margin-bottom:1rem;">No products match these filters</h2>
                    <a href="{{ route('veena-new.collection', $collection['slug']) }}" class="vn-btn vn-btn--red">Reset Filters</a>
                </div>
            @else
                <div id="vnColGrid" class="vn-product-grid">
                    @foreach ($products as $pIdx => $product)
                        @if ($page === 1 && isset($promos[$pIdx]) && !array_filter($activeFilters))
                            @php $pr = $promos[$pIdx]; @endphp
                            <div class="vn-promo-grid-card">
                                <img src="{{ $img($pr['img']) }}" alt="{{ $pr['title'] }}" loading="lazy">
                                <div class="vn-promo-grid-card__body">
                                    <div style="font-size:1.3rem;margin-bottom:0.4rem;">{{ $pr['eyebrow'] }}</div>
                                    <h3>{{ $pr['title'] }}</h3>
                                    <p style="font-size:1.35rem;color:rgba(255,255,255,0.9);margin-bottom:1.4rem;">{{ $pr['desc'] }}</p>
                                    <a href="{{ route('veena-new.collection', $pr['slug']) }}" class="vn-btn vn-btn--white vn-btn--sm">Shop Now</a>
                                </div>
                            </div>
                        @endif
                        @include('veena-new.partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="vn-pagination">
                    <span style="font-size:1.4rem;color:#555;">Showing {{ count($products) }} Of {{ $totalCount }}</span>
                    @if ($totalPages > 1)
                        <div class="vn-pagination__pages">
                            @for ($i = 1; $i <= $totalPages; $i++)
                                <a href="{{ route('veena-new.collection', array_merge(['slug' => $collection['slug']], request()->query(), ['page' => $i])) }}" class="vn-page-link {{ $i === $page ? 'is-active' : '' }}">{{ $i }}</a>
                            @endfor
                            @if ($page < $totalPages)
                                <a href="{{ route('veena-new.collection', array_merge(['slug' => $collection['slug']], request()->query(), ['page' => $page + 1])) }}" class="vn-page-link">Next</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('[data-grid-cols]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('[data-grid-cols]').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        const g = document.getElementById('vnColGrid');
        if (!g) return;
        g.classList.remove('cols-4', 'cols-1');
        if (btn.dataset.gridCols === '4') g.classList.add('cols-4');
        if (btn.dataset.gridCols === '1') g.classList.add('cols-1');
    });
});
</script>
@endpush
@endsection
