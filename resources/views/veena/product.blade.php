@extends('veena.layout')

@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $all = \App\Support\VeenaCatalog::products();
    $p = $all[$slug] ?? reset($all);
    $firstColor = $p['colors'][0] ?? ['name' => 'Default', 'img' => $p['images'][0], 'price' => $p['price']];
    $hasDiscount = !empty($p['compare']) && $p['compare'] > $p['price'];
    $pct = $hasDiscount ? (int) round((($p['compare'] - $p['price']) / $p['compare']) * 100) : 0;
    $related = array_slice(array_values(array_filter($all, fn ($item) => $item['slug'] !== $p['slug'])), 0, 4);
@endphp

@section('title', $p['title'] . ' — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', [
        'items' => [
            'All Products' => route('veena.collection', 'all'),
            $p['title'] => null,
        ],
    ])

    <div class="veena-pdp__grid">
        <div class="veena-pdp__gallery">
            <div class="veena-pdp__thumbs">
                @foreach ($p['images'] as $idx => $img)
                    <button type="button" class="veena-pdp__thumb {{ $idx === 0 ? 'is-active' : '' }}" data-pdp-thumb="{{ $a($img) }}" aria-label="View image {{ $idx + 1 }}">
                        <img src="{{ $a($img) }}" alt="{{ $p['title'] }}">
                    </button>
                @endforeach
            </div>

            <div class="veena-pdp__main">
                <img src="{{ $a($p['images'][0]) }}" alt="{{ $p['title'] }}" id="pdp-main-img" data-base-price="{{ $p['price'] }}">
                @if (empty($p['in_stock']))
                    <span class="veena-badge veena-badge--soldout">Sold out</span>
                @elseif ($pct > 0)
                    <span class="veena-badge veena-badge--sale">{{ $pct }}% off</span>
                @endif
            </div>
        </div>

        <div>
            <h1 class="veena-pdp__title">{{ $p['title'] }}</h1>

            <div class="veena-pdp__price">
                <span id="pdp-price">Rs. {{ number_format($p['price'], 2) }}</span>
                @if ($hasDiscount)
                    <del>Rs. {{ number_format($p['compare'], 2) }}</del>
                @endif
            </div>

            <p style="margin:0 0 20px;color:var(--veena-muted);">{{ $p['description'] ?? 'Crafted from breathable natural-blend fabrics for everyday tailoring and lasting drape.' }}</p>

            @if (!empty($p['colors']))
                <div class="veena-modal__group">
                    <label>Color: <strong id="pdp-selected-color">{{ $firstColor['name'] }}</strong></label>
                    <div class="veena-swatches">
                        @foreach ($p['colors'] as $idx => $c)
                            <button type="button"
                                class="veena-swatch {{ $idx === 0 ? 'is-active' : '' }}"
                                style="--swatch-color:{{ $c['hex'] }};width:26px;height:26px;"
                                title="{{ $c['name'] }}"
                                data-pdp-swatch="{{ $c['name'] }}"
                                data-pdp-img="{{ $a($c['img']) }}"
                                data-pdp-price="{{ $c['price'] ?? $p['price'] }}"></button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!empty($p['sizes']))
                <div class="veena-modal__group">
                    <label>Size: <strong id="pdp-selected-size">{{ $p['sizes'][0] }}</strong></label>
                    <div class="veena-size-pills">
                        @foreach ($p['sizes'] as $idx => $size)
                            <button type="button" class="veena-size-pill {{ $idx === 0 ? 'is-active' : '' }}" data-pdp-size="{{ $size }}">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="veena-stock-bar">
                <p>
                    @if ($p['stock'] > 0)
                        Hurry! Only {{ $p['stock'] }} {{ $p['stock'] === 1 ? 'item' : 'items' }} left in stock
                    @else
                        Currently out of stock — restocking soon
                    @endif
                </p>
                <div class="veena-stock-bar__track">
                    <div class="veena-stock-bar__fill" style="width: {{ min(100, max(12, $p['stock'] * 6)) }}%;"></div>
                </div>
            </div>

            <div class="veena-pdp__buy-row">
                <div class="veena-qty" style="height:48px;">
                    <button type="button" id="pdp-qty-dec" aria-label="Decrease">&minus;</button>
                    <input type="number" id="pdp-qty-val" value="1" min="1" max="10" readonly>
                    <button type="button" id="pdp-qty-inc" aria-label="Increase">+</button>
                </div>
                <button type="button"
                    class="veena-btn veena-btn--dark veena-btn--full"
                    id="pdp-add-btn"
                    data-slug="{{ $p['slug'] }}"
                    data-title="{{ $p['title'] }}"
                    {{ empty($p['in_stock']) ? 'disabled' : '' }}>
                    {{ !empty($p['in_stock']) ? 'Add to bag' : 'Sold out' }}
                </button>
            </div>
            <a href="{{ route('veena.checkout') }}" class="veena-btn veena-btn--red veena-btn--full">Buy it now</a>

            <div class="veena-pdp__accordions">
                <details open>
                    <summary><span>Materials &amp; Craftsmanship</span><span>+</span></summary>
                    <p>Tailored from breathable natural fibers and double-needle stitched seams to retain drape and handfeel across dozens of washes.</p>
                </details>
                <details>
                    <summary><span>Shipping &amp; 30-Day Returns</span><span>+</span></summary>
                    <p>Complimentary express shipping on orders over Rs. 2,999. Enjoy free returns and size exchanges within 30 days of delivery.</p>
                </details>
                <details>
                    <summary><span>Wash &amp; Care Instructions</span><span>+</span></summary>
                    <p>Machine wash cold on gentle cycle with similar colors. Lay flat or hang dry on padded hangers; steam lightly if needed.</p>
                </details>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    <section class="veena-section" style="border-top:1px solid var(--veena-border);">
        <div class="veena-sec-head">
            <div>
                <h2 class="veena-sec-head__title">You May Also Like</h2>
                <p class="veena-sec-head__sub">Pair this silhouette with signature pieces from the current collection.</p>
            </div>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--red">Shop All</a>
        </div>

        <div class="veena-catalog-grid" data-cols="4">
            @foreach ($related as $rel)
                @include('veena.partials.product-card', ['product' => $rel])
            @endforeach
        </div>
    </section>
</div>
@endsection
