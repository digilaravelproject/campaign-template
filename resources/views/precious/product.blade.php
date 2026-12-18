@extends('precious.layout')

@section('title', $product['title'] . ' — Adorn Precious')
@section('description', $product['short_desc'])

@section('content')
    <section class="pr-pdp-section" data-pdp-slug="{{ $product['slug'] }}">
        <div class="pr-container">
            <nav class="pr-breadcrumb pr-pdp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('precious.collection', 'all') }}">Shop</a>
                <span>/</span>
                <span>{{ $product['title'] }}</span>
            </nav>

            <div class="pr-pdp-grid">
                <div class="pr-pdp-gallery" data-fp-gallery>
                    <div class="pr-pdp-thumbs">
                        @foreach($product['images'] as $tIdx => $img)
                            <button type="button"
                                    class="pr-fp-thumb {{ $tIdx === 0 ? 'is-active' : '' }}"
                                    data-fp-thumb="{{ \App\Support\PreciousCatalog::img($img) }}"
                                    aria-label="Product image {{ $tIdx + 1 }}">
                                <img src="{{ \App\Support\PreciousCatalog::img($img) }}" alt="{{ $product['title'] }} view {{ $tIdx + 1 }}">
                            </button>
                        @endforeach
                    </div>

                    <div class="pr-pdp-main-media">
                        <img src="{{ \App\Support\PreciousCatalog::img($product['images'][0]) }}"
                             alt="{{ $product['title'] }}"
                             id="prPdpMainImg">
                        <button type="button" class="pr-zoom-btn" id="prZoomTrigger" aria-label="Zoom product image">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="M20 20l-4-4M11 8v6M8 11h6" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pr-pdp-info">
                    <div class="pr-pdp-vendor">{{ strtoupper($product['vendor']) }}</div>
                    <h1 class="pr-pdp-title">{{ $product['title'] }}</h1>

                    <div class="pr-pdp-rating">
                        <span class="pr-stars" aria-label="Rated {{ $product['rating'] }} out of 5">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                        <span>({{ $product['reviews_count'] }} reviews)</span>
                    </div>

                    <div class="pr-fp-price-row">
                        <span class="pr-fp-price" data-price-usd="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</span>
                        @if($product['compare_at_price'])
                            <s class="pr-fp-compare" data-price-usd="{{ $product['compare_at_price'] }}">${{ number_format($product['compare_at_price'], 2) }}</s>
                        @endif
                        @if(!$product['in_stock'])
                            <span class="pr-fp-badge pr-badge-sold">Sold Out</span>
                        @elseif($product['discount_pct'] > 0)
                            <span class="pr-fp-badge">{{ $product['discount_pct'] }}% OFF</span>
                        @endif
                    </div>

                    <p class="pr-pdp-availability">
                        @if($product['in_stock'])
                            <span class="pr-dot-stock is-in"></span> In stock &mdash; Ready to ship within 24&ndash;48 hours
                        @else
                            <span class="pr-dot-stock is-out"></span> Currently out of stock
                        @endif
                    </p>

                    <div class="pr-pdp-short-desc">{!! $product['body_html'] !!}</div>

                    @if(!empty($product['sizes']))
                        <div class="pr-fp-option-group">
                            <div class="pr-option-label">Size</div>
                            <div class="pr-size-pills" data-size-group>
                                @foreach($product['sizes'] as $sIdx => $sz)
                                    <button type="button" class="pr-size-pill {{ $sIdx === 0 ? 'is-active' : '' }}" data-size-val="{{ $sz }}">{{ $sz }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($product['colors']))
                        <div class="pr-fp-option-group">
                            <div class="pr-option-label">Color: <strong id="prPdpColorLabel">{{ $product['colors'][0]['name'] }}</strong></div>
                            <div class="pr-color-swatches" data-color-group>
                                @foreach($product['colors'] as $cIdx => $col)
                                    <button type="button"
                                            class="pr-swatch-circle {{ $cIdx === 0 ? 'is-active' : '' }}"
                                            data-color-val="{{ $col['name'] }}"
                                            aria-label="{{ $col['name'] }}"
                                            style="background-image:url('{{ \App\Support\PreciousCatalog::img($col['swatch']) }}'); background-color: {{ $col['hex'] }};">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pr-fp-option-group">
                        <div class="pr-option-label">Quantity</div>
                        <div class="pr-qty-stepper">
                            <button type="button" data-qty-minus aria-label="Decrease quantity">&minus;</button>
                            <input type="number" id="prPdpQty" value="1" min="1" max="20" aria-label="Quantity">
                            <button type="button" data-qty-plus aria-label="Increase quantity">+</button>
                        </div>
                    </div>

                    <div class="pr-fp-actions">
                        <button type="button"
                                class="pr-btn pr-btn-primary pr-btn-full"
                                id="prPdpAddToCart"
                                data-product-slug="{{ $product['slug'] }}"
                                @disabled(!$product['in_stock'])>
                            {{ $product['in_stock'] ? 'ADD TO CART' : 'SOLD OUT' }}
                        </button>
                        @if($product['in_stock'])
                            <button type="button"
                                    class="pr-btn pr-btn-black pr-btn-full"
                                    id="prPdpBuyNow"
                                    data-product-slug="{{ $product['slug'] }}">
                                BUY IT NOW
                            </button>
                        @endif
                    </div>

                    <div class="pr-pdp-shipping-info">
                        <div><strong>Free Shipping</strong> on all orders above $99</div>
                        <div><strong>14-Day Easy Returns</strong> &amp; exchanges on unworn pieces</div>
                        <div><strong>Certificate of Authenticity</strong> included with every order</div>
                    </div>

                    <div class="pr-pdp-accordions" data-accordion-group>
                        <div class="pr-faq-item is-open">
                            <button type="button" class="pr-faq-q" aria-expanded="true">
                                <span>Materials &amp; Craftsmanship</span>
                                <span class="pr-faq-plus" aria-hidden="true"></span>
                            </button>
                            <div class="pr-faq-a">
                                <div class="pr-faq-a-inner">
                                    <p>Crafted with ethically sourced gemstones and hypoallergenic, tarnish-resistant finishes. Each piece undergoes meticulous hand-polishing and quality inspection before leaving our studio.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pr-faq-item">
                            <button type="button" class="pr-faq-q" aria-expanded="false">
                                <span>Shipping &amp; Delivery</span>
                                <span class="pr-faq-plus" aria-hidden="true"></span>
                            </button>
                            <div class="pr-faq-a">
                                <div class="pr-faq-a-inner">
                                    <p>Orders are packed within 24&ndash;48 business hours. Domestic Standard delivery takes 3&ndash;7 business days; Express takes 1&ndash;3 business days; International shipping takes 7&ndash;14 business days.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pr-faq-item">
                            <button type="button" class="pr-faq-q" aria-expanded="false">
                                <span>Jewelry Care</span>
                                <span class="pr-faq-plus" aria-hidden="true"></span>
                            </button>
                            <div class="pr-faq-a">
                                <div class="pr-faq-a-inner">
                                    <p>Store in a cool, dry pouch away from direct sunlight. Avoid contact with perfumes, lotions, or chlorinated water, and gently buff with a soft microfiber cloth after wear.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pr-section pr-related-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center">You May Also Like</h2>
            <div class="pr-products-grid cols-4">
                @foreach(array_slice($related, 0, 4) as $rp)
                    @include('precious.partials.product-card', ['product' => $rp])
                @endforeach
            </div>
        </div>
    </section>

    <section class="pr-section pr-recent-sec" id="prRecentSection" style="display:none;">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center">Recently Viewed</h2>
            <div class="pr-products-grid cols-4" id="prRecentGrid"></div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="pr-modal" id="prLightboxModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Product image zoom">
        <div class="pr-lightbox-dialog">
            <button type="button" class="pr-drawer-close" data-close-modals aria-label="Close zoom">&times;</button>
            <img src="{{ \App\Support\PreciousCatalog::img($product['images'][0]) }}" alt="{{ $product['title'] }}" id="prLightboxImg">
        </div>
    </div>
@endsection
