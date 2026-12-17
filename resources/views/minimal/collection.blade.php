@extends('minimal.layout')

@section('title', ($meta['title'] ?? 'Collection') . ' — Voltix - Minimal')

@section('content')
    @php
        $bannerImg = $meta['banner'] ?? 'Rectangle_151016.png';
        $colorSwatches = [
            'Beige' => '#e8dcc4',
            'Black' => '#1e1e1e',
            'Blue' => '#2b58de',
            'Chocolate Brown' => '#6b4228',
            'Grey' => '#84888d',
            'Sage' => '#189a48',
            'White' => '#ffffff',
            'Blush Pink' => '#f1c2cb',
            'Camel' => '#c19a6b',
            'Sand' => '#e4dccf',
        ];
        $hasAnyFilter = !empty($activeFilters['availability']) || !empty($activeFilters['color']) || !empty($activeFilters['size'])
            || !empty($activeFilters['fabric']) || !empty($activeFilters['fit']) || !empty($activeFilters['gender'])
            || !empty($activeFilters['type']) || $activeFilters['min_price'] !== '' || $activeFilters['max_price'] !== '';
    @endphp

    <!-- Collection Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img($bannerImg) }}" alt="{{ $meta['title'] }}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.18);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);text-transform:uppercase;margin:0 0 0.8rem;">{{ $meta['title'] }}</h1>
            @if (!empty($meta['description']))
                <p class="small-text" style="color:#ffffff;max-width:56rem;margin:0;">{{ $meta['description'] }}</p>
            @endif
        </div>
    </section>

    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs_wrapper breadcrumbs--left" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 0;">
            <ol class="breadcrumbs__list">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.collections') }}">Collections</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">{{ $meta['title'] }}</span></li>
            </ol>
        </div>

        <!-- Pill Filter & Sort Toolbar -->
        <div class="minimal-coll-toolbar">
            <div class="minimal-coll-pill">
                <button type="button" class="minimal-filter-trigger" data-open-filter-modal aria-haspopup="dialog">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M7 12h10M10 18h4" stroke-linecap="round"/></svg>
                    <span>Filters</span>
                </button>
                <span class="minimal-coll-count">{{ count($products) }} products</span>
            </div>

            <form method="get" action="{{ route('minimal.collection', $slug) }}" class="minimal-sort-pill" data-sort-form>
                @foreach ($activeFilters['availability'] as $v)<input type="hidden" name="availability[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['color'] as $v)<input type="hidden" name="color[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['size'] as $v)<input type="hidden" name="size[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['fabric'] as $v)<input type="hidden" name="fabric[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['fit'] as $v)<input type="hidden" name="fit[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['gender'] as $v)<input type="hidden" name="gender[]" value="{{ $v }}">@endforeach
                @foreach ($activeFilters['type'] as $v)<input type="hidden" name="type[]" value="{{ $v }}">@endforeach
                @if ($activeFilters['min_price'] !== '')<input type="hidden" name="min_price" value="{{ $activeFilters['min_price'] }}">@endif
                @if ($activeFilters['max_price'] !== '')<input type="hidden" name="max_price" value="{{ $activeFilters['max_price'] }}">@endif

                @php
                    $sortOptions = [
                        'relevant' => 'Most relevant',
                        'best-selling' => 'Best selling',
                        'title-asc' => 'Alphabetically, A-Z',
                        'title-desc' => 'Alphabetically, Z-A',
                        'price-asc' => 'Price, low to high',
                        'price-desc' => 'Price, high to low',
                        'date-desc' => 'Date, new to old',
                    ];
                    $currentSortLabel = $sortOptions[$activeSort] ?? 'Most relevant';
                @endphp
                <span class="minimal-sort-label">Sort by:</span>
                <input type="hidden" name="sort" value="{{ $activeSort }}" data-sort-input>
                <div class="minimal-sort-dropdown" data-sort-dropdown>
                    <button type="button" id="MinimalSortSelect" class="minimal-sort-trigger" data-sort-toggle aria-haspopup="listbox" aria-expanded="false">
                        <span>{{ $currentSortLabel }}</span>
                        <svg width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true"><path d="M1 1.5l5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div class="minimal-sort-menu" role="listbox" data-sort-menu>
                        @foreach ($sortOptions as $sVal => $sLabel)
                            <button type="button" role="option" data-sort-value="{{ $sVal }}" class="{{ $activeSort === $sVal ? 'is-active' : '' }}" aria-selected="{{ $activeSort === $sVal ? 'true' : 'false' }}">{{ $sLabel }}</button>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

        <!-- Active Filter Chips -->
        @if ($hasAnyFilter)
            <div class="minimal-active-chips">
                @foreach (['availability', 'color', 'size', 'fabric', 'fit', 'gender', 'type'] as $fkey)
                    @foreach ($activeFilters[$fkey] as $val)
                        <span class="minimal-chip">{{ ucfirst($fkey) }}: {{ $val }}</span>
                    @endforeach
                @endforeach
                @if ($activeFilters['min_price'] !== '' || $activeFilters['max_price'] !== '')
                    <span class="minimal-chip">Price: ${{ $activeFilters['min_price'] ?: '0' }} – ${{ $activeFilters['max_price'] ?: $maxPrice }}</span>
                @endif
                <a href="{{ route('minimal.collection', $slug) }}" class="minimal-chip" style="background:#26292c;color:#fff;border-color:#26292c;">Clear All &times;</a>
            </div>
        @endif

        <!-- Product Grid -->
        @if (count($products) === 0)
            <div style="text-align:center;padding:7rem 2rem;background:#f3f3f6;border-radius:10px;margin-bottom:6rem;">
                <h2 class="h3" style="margin-bottom:1rem;">No matching products found</h2>
                <p style="color:#5c6066;margin-bottom:2rem;">Try clearing one or more filters to view all items in {{ $meta['title'] }}.</p>
                <a href="{{ route('minimal.collection', $slug) }}" class="btn_a">RESET FILTERS</a>
            </div>
        @else
            <div class="minimal-coll-grid" data-coll-grid>
                @foreach (array_values($products) as $idx => $prod)
                    <div class="minimal-coll-item {{ $idx >= 16 ? 'hidden' : '' }}" data-coll-item="{{ $idx }}">
                        @include('minimal.partials.product-card', ['product' => $prod])
                    </div>
                @endforeach
            </div>

            @if (count($products) > 16)
                <div style="text-align:center;margin-bottom:6rem;" data-load-more-wrap>
                    <button type="button" class="btn_a" data-load-more-btn>LOAD MORE ({{ count($products) - 16 }} remaining)</button>
                </div>
            @endif
        @endif
    </div>

    <!-- Centered Filter Modal (9 Filter Groups matching Reference) -->
    <div class="minimal-modal-backdrop" id="minimal_filter_modal" aria-hidden="true" role="dialog" aria-label="Filters">
        <form method="get" action="{{ route('minimal.collection', $slug) }}" class="minimal-filter-modal">
            <input type="hidden" name="sort" value="{{ $activeSort }}">
            <div class="minimal-filter-head">
                <h2>Filters</h2>
                <button type="button" class="drawer_close_btn" data-close-filter-modal aria-label="Close filters">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>

            <div class="minimal-filter-body">
                <!-- 1. Availability -->
                <div class="minimal-filter-group">
                    <div class="minimal-filter-group-title">Availability</div>
                    <div class="minimal-filter-option">
                        <label><input type="checkbox" name="availability[]" value="in-stock" {{ in_array('in-stock', $activeFilters['availability'], true) ? 'checked' : '' }}> In stock</label>
                        <span>{{ $inStockCount }}</span>
                    </div>
                    <div class="minimal-filter-option">
                        <label><input type="checkbox" name="availability[]" value="out-of-stock" {{ in_array('out-of-stock', $activeFilters['availability'], true) ? 'checked' : '' }}> Out of stock</label>
                        <span>{{ $outStockCount }}</span>
                    </div>
                </div>

                <!-- 2. Color Swatches -->
                <div class="minimal-filter-group">
                    <div class="minimal-filter-group-title">Color</div>
                    <div class="minimal-filter-swatches">
                        @foreach ($colorSwatches as $cName => $cHex)
                            @php $checked = in_array($cName, $activeFilters['color'], true); @endphp
                            <label class="minimal-filter-swatch {{ $checked ? 'is-selected' : '' }}" title="{{ $cName }}" style="background:{{ $cHex }};">
                                <input type="checkbox" name="color[]" value="{{ $cName }}" {{ $checked ? 'checked' : '' }} style="position:absolute;opacity:0;pointer-events:none;" onchange="this.parentElement.classList.toggle('is-selected', this.checked)">
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Fit -->
                @if (!empty($facetFits))
                    <div class="minimal-filter-group">
                        <div class="minimal-filter-group-title">Fit</div>
                        @foreach ($facetFits as $fitName => $cnt)
                            <div class="minimal-filter-option">
                                <label><input type="checkbox" name="fit[]" value="{{ $fitName }}" {{ in_array($fitName, $activeFilters['fit'], true) ? 'checked' : '' }}> {{ $fitName }}</label>
                                <span>{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 4. Size -->
                @if (!empty($facetSizes))
                    <div class="minimal-filter-group">
                        <div class="minimal-filter-group-title">Size</div>
                        @foreach ($facetSizes as $szName => $cnt)
                            <div class="minimal-filter-option">
                                <label><input type="checkbox" name="size[]" value="{{ $szName }}" {{ in_array($szName, $activeFilters['size'], true) ? 'checked' : '' }}> {{ $szName }}</label>
                                <span>{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 5. Fabric -->
                @if (!empty($facetFabrics))
                    <div class="minimal-filter-group">
                        <div class="minimal-filter-group-title">Fabric</div>
                        @foreach ($facetFabrics as $fabName => $cnt)
                            <div class="minimal-filter-option">
                                <label><input type="checkbox" name="fabric[]" value="{{ $fabName }}" {{ in_array($fabName, $activeFilters['fabric'], true) ? 'checked' : '' }}> {{ $fabName }}</label>
                                <span>{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 6. Target Gender -->
                @if (!empty($facetGenders))
                    <div class="minimal-filter-group">
                        <div class="minimal-filter-group-title">Target gender</div>
                        @foreach ($facetGenders as $gName => $cnt)
                            <div class="minimal-filter-option">
                                <label><input type="checkbox" name="gender[]" value="{{ $gName }}" {{ in_array($gName, $activeFilters['gender'], true) ? 'checked' : '' }}> {{ $gName }}</label>
                                <span>{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 7. Product Type -->
                @if (!empty($facetTypes))
                    <div class="minimal-filter-group">
                        <div class="minimal-filter-group-title">Product type</div>
                        @foreach ($facetTypes as $tName => $cnt)
                            <div class="minimal-filter-option">
                                <label><input type="checkbox" name="type[]" value="{{ $tName }}" {{ in_array($tName, $activeFilters['type'], true) ? 'checked' : '' }}> {{ $tName }}</label>
                                <span>{{ $cnt }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 8. Price Range -->
                <div class="minimal-filter-group">
                    <div class="minimal-filter-group-title">Price</div>
                    <div class="minimal-price-row">
                        <div>
                            <label style="font-size:1.2rem;color:#5c6066;display:block;margin-bottom:0.4rem;">$ From</label>
                            <input type="number" name="min_price" min="0" max="{{ $maxPrice }}" value="{{ $activeFilters['min_price'] }}" placeholder="0" class="minimal-price-input">
                        </div>
                        <div>
                            <label style="font-size:1.2rem;color:#5c6066;display:block;margin-bottom:0.4rem;">$ To</label>
                            <input type="number" name="max_price" min="0" max="{{ $maxPrice }}" value="{{ $activeFilters['max_price'] }}" placeholder="{{ $maxPrice }}" class="minimal-price-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="minimal-filter-foot">
                <a href="{{ route('minimal.collection', $slug) }}" class="btn_a btn--secondary" style="text-align:center;">Clear</a>
                <button type="submit" class="btn_a" style="flex:1;text-align:center;">Apply Filters</button>
            </div>
        </form>
    </div>
@endsection
