@extends('hyper.layout')

@section('title', $product['title'] . ' — Hyper Garace')
@section('description', $product['short_desc'])

@section('content')
@php
    $asset = fn(string $f) => \App\Support\HyperCatalog::asset($f);
    $hasSale = $product['compare_at_price'] !== null && $product['compare_at_price'] > $product['price'];
    $pctOff = $hasSale ? round((($product['compare_at_price'] - $product['price']) / $product['compare_at_price']) * 100) : 0;
    $defaultColor = $product['colors'][0]['name'] ?? 'Default';
    $defaultMat = '';
    foreach ($product['materials'] as $m) {
        if ($m['available']) { $defaultMat = $m['name']; break; }
    }
    $gallery = $product['images'];
    while (count($gallery) < 4) { $gallery[] = $gallery[count($gallery) % count($product['images'])]; }
@endphp

<div class="hyper-container" data-pdp-root data-slug="{{ $product['slug'] }}" data-default-color="{{ $defaultColor }}" data-default-material="{{ $defaultMat }}">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('hyper.collection', \Illuminate\Support\Str::slug($product['type'])) }}">{{ $product['type'] }}</a>
        <span>/</span>
        <span>{{ $product['title'] }}</span>
    </nav>

    <section class="h-pdp" style="padding-bottom:6rem">
        <!-- Left 2x2 Media Gallery -->
        <div class="h-pdp-gallery">
            @foreach(array_slice($gallery, 0, 4) as $gIdx => $img)
                <div class="h-pdp-gallery__item">
                    <img src="{{ $asset($img) }}" alt="{{ $product['title'] }} view {{ $gIdx + 1 }}" {{ $gIdx === 0 ? 'data-pdp-first-img' : '' }}>
                </div>
            @endforeach
        </div>

        <!-- Right Buy-Box -->
        <div class="h-pdp-info">
            @if($hasSale)
                <span class="h-badge h-badge--sale">Save {{ $pctOff }}%</span>
            @elseif(count($product['badges']) > 0)
                <span class="h-badge h-badge--{{ $product['badges'][0]['tone'] }}">{{ $product['badges'][0]['text'] }}</span>
            @endif

            <h1>{{ $product['title'] }}</h1>

            <div class="h-pdp-meta">
                <span>Vendor: <a href="{{ route('hyper.about') }}">{{ $product['vendor'] }}</a></span>
                <span>Type: <a href="{{ route('hyper.collection', \Illuminate\Support\Str::slug($product['type'])) }}">{{ $product['type'] }}</a></span>
            </div>

            <div class="h-pdp-price">
                <span class="{{ $hasSale ? 'h-price-sale' : '' }}" data-money="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</span>
                @if($hasSale)
                    <span class="h-price-old" style="font-size:1.8rem" data-money="{{ $product['compare_at_price'] }}">${{ number_format($product['compare_at_price'], 2) }}</span>
                @endif
            </div>

            <div class="h-pdp-checks">
                <span>✓ Modern</span>
                <span>✓ Eco-certified</span>
                <span>✓ Warranty</span>
            </div>

            @if($product['in_stock'])
                <p style="font-size:1.35rem;font-weight:700;color:var(--color-green)">
                    Hurry up, only {{ $product['stock_count'] }} items left in stock.
                </p>
                <div class="h-stock-bar"><i style="width:{{ min(92, max(18, $product['stock_count'] * 6)) }}%"></i></div>
            @elseif(!empty($product['coming_soon']))
                <p style="font-size:1.4rem;font-weight:700;color:var(--color-soon);margin-bottom:1.6rem">Coming Soon — Autumn Studio Release</p>
            @else
                <p style="font-size:1.4rem;font-weight:700;color:var(--color-primary);margin-bottom:1.6rem">Currently Out of Stock</p>
            @endif

            <p style="color:var(--color-subtext);margin-bottom:2rem">{{ $product['description'] }}</p>

            @if(count($product['colors']) > 0)
                <div style="margin-bottom:1.8rem">
                    <div style="font-size:1.4rem;font-weight:700">Color: <span style="font-weight:500;color:var(--color-subtext)" data-pdp-color-label>{{ $defaultColor }}</span></div>
                    <div class="h-swatches" style="margin-top:0.8rem">
                        @foreach($product['colors'] as $cIdx => $c)
                            <button type="button"
                                class="h-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                                style="--swatch:{{ $c['hex'] }};width:2.8rem;height:2.8rem"
                                data-pdp-color="{{ $c['name'] }}"
                                data-pdp-img="{{ $asset($c['image']) }}"
                                aria-label="Select color {{ $c['name'] }}"></button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(count($product['materials']) > 0)
                <div>
                    <div style="font-size:1.4rem;font-weight:700">Material: <span style="font-weight:500;color:var(--color-subtext)" data-pdp-material-label>{{ $defaultMat ?: $product['materials'][0]['name'] }}</span></div>
                    <div class="h-option-pills">
                        @foreach($product['materials'] as $m)
                            <button type="button"
                                class="h-option-pill {{ $m['name'] === $defaultMat ? 'is-active' : '' }} {{ !$m['available'] ? 'is-disabled' : '' }}"
                                data-pdp-material="{{ $m['name'] }}"
                                {{ !$m['available'] ? 'disabled' : '' }}>
                                {{ $m['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($product['in_stock'])
                <div class="h-pdp-buy-row">
                    <div class="h-qty" style="height:4.8rem;padding:0 1rem">
                        <button type="button" data-pdp-qty-dec aria-label="Decrease quantity">−</button>
                        <input type="text" readonly value="1" data-pdp-qty aria-label="Quantity">
                        <button type="button" data-pdp-qty-inc aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="h-btn h-btn--secondary" data-pdp-add>Add To Cart</button>
                </div>
                <button type="button" class="h-btn h-btn--dark" style="width:100%;margin-bottom:2rem" data-pdp-buy-now>Buy It Now</button>
            @else
                <button type="button" class="h-btn h-btn--secondary" style="width:100%;margin-bottom:2rem" data-wishlist-toggle="{{ $product['slug'] }}">Notify Me / Save To Wishlist</button>
            @endif

            <!-- Store Pickup & Shipping Notes -->
            <div style="background:var(--color-bg-card);border-radius:1rem;padding:1.8rem;display:grid;gap:1.2rem;font-size:1.35rem;margin-bottom:2rem">
                <div><strong>✓ Free Express Shipping</strong> on orders over $500 USD.</div>
                <div><strong>✓ Pickup available</strong> at Miami Flagship — usually ready in 24 hours.</div>
                <div><strong>✓ 30-Day Returns</strong> &amp; 10-year structural frame warranty.</div>
            </div>

            <!-- Limited Time Offer Box -->
            <div style="background:var(--color-lime);border-radius:1rem;padding:1.6rem 2rem;display:flex;align-items:center;justify-content:space-between;gap:1.2rem;margin-bottom:2rem">
                <div>
                    <strong style="display:block;font-size:1.45rem">Limited Time Offer</strong>
                    <span style="font-size:1.3rem">Use code FLASH30 at checkout for 30% off</span>
                </div>
                <button type="button" class="h-btn h-btn--dark h-btn--sm" data-copy-code="FLASH30">Apply</button>
            </div>

            <!-- Accordions -->
            <div class="h-pdp-accordion">
                <details open>
                    <summary>Specifications <span>⌄</span></summary>
                    <dl style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem 1.6rem;padding-top:1.4rem;font-size:1.4rem">
                        @foreach($product['specs'] as $k => $v)
                            <dt style="color:var(--color-subtext)">{{ $k }}</dt>
                            <dd style="margin:0;font-weight:600">{{ $v }}</dd>
                        @endforeach
                    </dl>
                </details>
                <details>
                    <summary>Materials &amp; Care <span>⌄</span></summary>
                    <p style="padding-top:1.2rem;color:var(--color-subtext);font-size:1.4rem">Wipe solid timber surfaces with a soft damp microfiber cloth and treat annually with natural hardwax oil. Avoid prolonged direct radiator heat.</p>
                </details>
                <details>
                    <summary>Payment &amp; Security <span>⌄</span></summary>
                    <p style="padding-top:1.2rem;color:var(--color-subtext);font-size:1.4rem">256-bit SSL encrypted checkout accepting Visa, Mastercard, American Express, PayPal, and Apple Pay.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- Customer Reviews -->
    <section class="h-section" style="border-top:1px solid var(--color-border-subtle)">
        <div class="h-section-head">
            <div>
                <h2>Customer Reviews</h2>
                <p>4.9 out of 5 based on verified studio buyers</p>
            </div>
        </div>
        <div class="h-editorial-grid">
            @foreach([
                ['★★★★★', 'Mads Lindqvist', 'Seattle, WA', 'The wood grain and curved joinery feel museum-grade right out of the box.'],
                ['★★★★★', 'Claire Moreau', 'Brooklyn, NY', 'Arrived within 3 days via express freight. Matches our dining table effortlessly.'],
                ['★★★★★', 'Hannah Reyes', 'Austin, TX', 'Incredible comfort for long studio days and dinner parties alike.'],
                ['★★★★☆', 'Jonas Weber', 'Chicago, IL', 'Solid weight, zero wobble, and gorgeous natural matte finish.'],
            ] as [$stars, $author, $city, $quote])
                <article style="background:var(--color-bg-card);padding:2.4rem;border-radius:1rem;display:grid;gap:1rem;align-content:start">
                    <div style="color:#000;font-size:1.5rem">{{ $stars }}</div>
                    <p style="font-size:1.45rem">“{{ $quote }}”</p>
                    <div><strong style="font-size:1.4rem">{{ $author }}</strong><br><span style="font-size:1.25rem;color:var(--color-subtext)">{{ $city }}</span></div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Related Products -->
    <section class="h-section" style="border-top:1px solid var(--color-border-subtle)">
        <div class="h-section-head">
            <h2>You May Also Like</h2>
            <a class="h-text-link" href="{{ route('hyper.collection', 'all') }}">View All ›</a>
        </div>
        <div class="h-catalog-grid" style="grid-template-columns:repeat(4,1fr)">
            @foreach(array_slice($related, 0, 4, true) as $rel)
                @include('hyper.partials.product-card', ['product' => $rel])
            @endforeach
        </div>
    </section>

    <!-- Recently Viewed -->
    <section class="h-section" style="border-top:1px solid var(--color-border-subtle)">
        <div class="h-section-head">
            <h2>Recently Viewed</h2>
        </div>
        <div class="h-catalog-grid" style="grid-template-columns:repeat(4,1fr)" data-recently-viewed data-exclude="{{ $product['slug'] }}"></div>
    </section>
</div>
@endsection
