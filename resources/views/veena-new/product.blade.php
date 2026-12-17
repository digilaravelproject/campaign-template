@extends('veena-new.layout')

@section('title', $product['title'] . ' — Outfit.')

@section('content')
@php
    $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f);
@endphp

<div id="vnPdpRoot" class="page-width" data-slug="{{ $product['slug'] }}">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('veena-new.collection', 'all') }}">Products</a>
        <span>&rsaquo;</span>
        <span>{{ $product['title'] }}</span>
    </nav>

    <div class="vn-pdp-grid">
        {{-- Left Image Gallery --}}
        <div class="vn-pdp-gallery">
            @foreach ($product['images'] as $iIdx => $file)
                <div class="vn-pdp-gallery__item">
                    <img @if ($iIdx === 0) id="vnPdpHeroImg" @endif src="{{ $img($file) }}" alt="{{ $product['title'] }} — view {{ $iIdx + 1 }}" loading="{{ $iIdx === 0 ? 'eager' : 'lazy' }}">
                </div>
            @endforeach
        </div>

        {{-- Right Purchase Panel --}}
        <div class="vn-pdp-info">
            <h1 class="vn-pdp-title">{{ $product['title'] }}</h1>

            <div class="vn-pdp-price">
                <strong>{{ \App\Support\VeenaNewCatalog::formatPrice($product['price']) }}</strong>
                @if ($product['compare_at_price'])
                    <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($product['compare_at_price']) }}</span>
                @endif
                @if (!$product['in_stock'])
                    <span class="vn-badge vn-badge--soldout" style="position:static;">Sold Out</span>
                @elseif ($product['compare_at_price'])
                    <span class="vn-badge vn-badge--sale" style="position:static;">SALE</span>
                @endif
            </div>

            @if (!empty($product['colors']))
                <div style="margin-bottom:1.6rem;">
                    <div style="font-size:1.45rem;margin-bottom:0.8rem;">Color : <strong id="vnPdpColorLabel">{{ $product['colors'][0]['name'] }}</strong></div>
                    <div class="vn-swatches" style="justify-content:flex-start;">
                        @foreach ($product['colors'] as $cIdx => $c)
                            <button
                                type="button"
                                class="vn-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                                style="width:28px;height:28px;border-radius:6px;background:{{ $c['hex'] }};"
                                data-pdp-color="{{ $c['name'] }}"
                                data-pdp-img="{{ $img($product['images'][$c['image_index']] ?? $product['images'][0]) }}"
                                title="{{ $c['name'] }}"
                            ></button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!empty($product['sizes']))
                <div>
                    <div style="font-size:1.45rem;">Size : <strong id="vnPdpSizeLabel">{{ $product['sizes'][0] }}</strong></div>
                    <div class="vn-size-pills">
                        @foreach ($product['sizes'] as $sIdx => $sz)
                            <button type="button" class="vn-size-pill {{ $sIdx === 0 ? 'is-active' : '' }}" data-pdp-size="{{ $sz }}">{{ $sz }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($product['in_stock'])
                <div class="vn-stock-bar">
                    <div>&bull; In stock ({{ $product['stock_count'] }} units), ready to be shipped</div>
                    <div class="vn-stock-track"><div class="vn-stock-fill"></div></div>
                </div>
            @else
                <div class="vn-stock-bar" style="color:var(--vn-red);">&bull; Currently out of stock</div>
            @endif

            <div style="margin:1.2rem 0 1.8rem;">
                <a href="#size-guide" id="vnOpenSizeGuide" style="font-size:1.4rem;text-decoration:underline;">Size guide</a>
            </div>

            <div style="font-size:1.45rem;margin-bottom:0.6rem;">Quantity</div>
            <div class="vn-pdp-buy-row">
                <div class="vn-qty-box" style="height:4.4rem;">
                    <button type="button" id="vnPdpDec" aria-label="Decrease quantity">−</button>
                    <input type="text" id="vnPdpQty" value="1" readonly aria-label="Quantity">
                    <button type="button" id="vnPdpInc" aria-label="Increase quantity">+</button>
                </div>
                <button type="button" id="vnPdpAdd" class="vn-btn vn-btn--primary vn-btn--full" style="min-height:4.4rem;" {{ !$product['in_stock'] ? 'disabled' : '' }}>
                    <span>{{ $product['in_stock'] ? 'Add To Cart' : 'Sold Out' }}</span>
                    <span class="vn-btn__spinner" aria-hidden="true">
                        <svg class="vn-spinner" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg"><circle class="vn-spinner__path" fill="none" stroke-width="6" cx="33" cy="33" r="30"></circle></svg>
                    </span>
                </button>
            </div>

            <button type="button" id="vnPdpBuyNow" class="vn-btn vn-btn--red vn-btn--full" style="min-height:4.4rem;margin-bottom:1.8rem;" {{ !$product['in_stock'] ? 'disabled' : '' }}>
                Buy It Now
            </button>

            <div style="font-size:1.4rem;line-height:1.6;margin-bottom:1.6rem;">
                <div style="color:#198754;">&#10003; Pickup available at <strong>Shop location</strong></div>
                <div style="color:#555;padding-left:1.6rem;">Usually ready in 2 hours</div>
            </div>

            <div class="vn-pdp-trust">
                <div><strong>Daily deals</strong></div>
                <div><strong>Return policy</strong></div>
                <div><strong>Secure payment</strong></div>
                <div><strong>Help center 24/7</strong></div>
            </div>

            <div class="vn-offers-box">
                <div style="font-weight:600;margin-bottom:0.6rem;">Available Offers</div>
                <div>&bull; Instant 10% Discount On Win Banks Credit/Debit Cards</div>
                <div>&bull; Fastest Delivery Tomorrow With Vip Deal &mdash; Order within 1 hr 8 mins.</div>
            </div>

            <div style="margin-bottom:2rem;">
                <h3 style="font-size:1.8rem;margin-bottom:0.8rem;">About The Product</h3>
                <div style="font-size:1.45rem;color:#444;line-height:1.7;">{!! $product['body_html'] !!}</div>
            </div>

            <div class="vn-accordion-item is-open">
                <button type="button" class="vn-accordion-btn"><span>Product details</span><span class="vn-acc-icon">−</span></button>
                <div class="vn-accordion-panel">
                    Type: {{ $product['type'] }} &middot; Vendor: {{ $product['vendor'] }}. Crafted with breathable fabrics and reinforced stitching for everyday versatility.
                </div>
            </div>
            <div class="vn-accordion-item">
                <button type="button" class="vn-accordion-btn"><span>Shipping And Return</span><span class="vn-acc-icon">+</span></button>
                <div class="vn-accordion-panel">
                    For all orders exceeding Rs. 20,000.00 shipping is offered for free. Returns are accepted within 30 days on unworn items with original tags.
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    <section class="vn-section-pad" style="border-top:1px solid var(--vn-border);padding-top:4.8rem;">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">You May Also Like</h2>
            <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--red">View All</a>
        </div>
        <div class="vn-product-grid cols-4">
            @foreach (array_slice($related, 0, 4) as $rel)
                @include('veena-new.partials.product-card', ['product' => $rel])
            @endforeach
        </div>
    </section>

    {{-- Recently Viewed --}}
    <section id="vnRecentlyViewedSection" class="vn-section-pad" style="display:none;padding-bottom:6rem;">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">Recently Viewed</h2>
        </div>
        <div id="vnRecentlyViewedGrid" class="vn-product-grid cols-4"></div>
    </section>
</div>
@endsection
