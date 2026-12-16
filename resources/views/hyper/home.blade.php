@extends('hyper.layout')

@section('title', 'Hyper Garace — Scandinavian Furniture & Design Studio')
@section('description', 'Explore architectural sofas, Danish chairs, lighting, tables, and home decor crafted for modern spaces.')

@section('content')
@php
    $asset = fn(string $f) => \App\Support\HyperCatalog::asset($f);
@endphp

<!-- 1. Circular Category Slider -->
<section class="h-cat-slider" aria-label="Featured categories">
    <div class="hyper-container">
        <div class="h-cat-track">
            @foreach($categories as $cat)
                <a class="h-cat-circle" href="{{ route('hyper.collection', $cat['slug']) }}">
                    @if($cat['is_sale'])
                        <div class="h-cat-circle__thumb h-cat-circle__thumb--sale">Sale</div>
                    @else
                        <div class="h-cat-circle__thumb">
                            <img src="{{ $asset($cat['image']) }}" alt="{{ $cat['title'] }}" loading="eager">
                        </div>
                    @endif
                    <span>{{ $cat['title'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 2. Hero Slideshow -->
<section class="h-section--tight" aria-label="Hero showcase">
    <div class="hyper-container">
        <div class="h-hero" data-hero-slider>
            <div class="h-hero-slides">
                <article class="h-hero-slide is-active" data-hero-slide="0">
                    <img src="{{ $asset('hero-spoke-sofa.webp') }}" alt="Spoke Sofa in Scandinavian living room">
                    <div class="h-hero-slide__scrim"></div>
                    <div class="h-hero-slide__content">
                        <span class="h-hero-slide__sub">Modern Elegance</span>
                        <h1>Spoke Sofa</h1>
                        <a class="h-btn h-btn--light" href="{{ route('hyper.collection', 'spoke-sofa-v2') }}">Shop Collection</a>
                    </div>
                </article>

                <article class="h-hero-slide" data-hero-slide="1">
                    <img src="{{ $asset('hero-dining-kitchen.webp') }}" alt="Dining and Kitchen terracotta fluted side table">
                    <div class="h-hero-slide__scrim"></div>
                    <div class="h-hero-slide__content">
                        <span class="h-hero-slide__sub">Contemporary Grace</span>
                        <h2>Dining &amp; Kitchen</h2>
                        <a class="h-btn h-btn--light" href="{{ route('hyper.collection', 'dining-kitchen-v2') }}">Shop Collection</a>
                    </div>
                </article>
            </div>

            <div class="h-hero-controls">
                <button type="button" class="h-hero-arrow" data-hero-prev aria-label="Previous slide">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <div class="h-hero-dots">
                    <button type="button" class="h-hero-dot is-active" data-hero-dot="0" aria-label="Slide 1"></button>
                    <button type="button" class="h-hero-dot" data-hero-dot="1" aria-label="Slide 2"></button>
                </div>
                <button type="button" class="h-hero-arrow" data-hero-next aria-label="Next slide">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- 3. New Arrivals / Hot Items Tabbed Carousel -->
<section class="h-section h-reveal" data-tab-carousel>
    <div class="hyper-container">
        <div class="h-section-head">
            <div>
                <h2>New Arrivals</h2>
                <p>Traditional divides between personal and professional space.</p>
            </div>
            <div class="h-tabs-inline" role="tablist">
                <button type="button" class="h-tab-btn is-active" data-tab-switch="new-arrivals" role="tab" aria-selected="true">New Arrivals</button>
                <button type="button" class="h-tab-btn" data-tab-switch="hot-items" role="tab" aria-selected="false">Hot Items</button>
            </div>
        </div>

        <div data-tab-panel="new-arrivals" data-carousel-wrap>
            <div class="h-carousel-track" data-carousel-track>
                <a class="h-inline-promo" href="{{ route('hyper.collection', 'lighting') }}">
                    <img src="{{ $asset('promo-mushroom-lamp.webp') }}" alt="Soft Stools Design">
                    <div>
                        <span>Promotion</span>
                        <h3>Soft Stools Design</h3>
                    </div>
                    <span class="h-btn h-btn--light h-btn--sm" style="width:max-content">Shop Now</span>
                </a>
                @foreach($newArrivals as $prod)
                    @include('hyper.partials.product-card', ['product' => $prod])
                @endforeach
            </div>
            <div class="h-carousel-footer">
                <div class="h-progress-rail"><div class="h-progress-fill" data-carousel-progress></div></div>
                <div class="h-carousel-nav">
                    <button type="button" class="h-circle-arrow" data-carousel-prev aria-label="Previous products">‹</button>
                    <button type="button" class="h-circle-arrow" data-carousel-next aria-label="Next products">›</button>
                </div>
            </div>
        </div>

        <div data-tab-panel="hot-items" data-carousel-wrap hidden>
            <div class="h-carousel-track" data-carousel-track>
                <a class="h-inline-promo" href="{{ route('hyper.collection', 'sale-items-v2') }}">
                    <img src="{{ $asset('promo-steel-lamp.webp') }}" alt="Studio Favorites">
                    <div>
                        <span>Hot Selection</span>
                        <h3>Lighting &amp; Seating</h3>
                    </div>
                    <span class="h-btn h-btn--light h-btn--sm" style="width:max-content">Shop Now</span>
                </a>
                @foreach($hotItems as $prod)
                    @include('hyper.partials.product-card', ['product' => $prod])
                @endforeach
            </div>
            <div class="h-carousel-footer">
                <div class="h-progress-rail"><div class="h-progress-fill" data-carousel-progress></div></div>
                <div class="h-carousel-nav">
                    <button type="button" class="h-circle-arrow" data-carousel-prev aria-label="Previous products">‹</button>
                    <button type="button" class="h-circle-arrow" data-carousel-next aria-label="Next products">›</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Flash Sale Countdown Banner (#F4F691) -->
<section class="h-section--tight h-reveal">
    <div class="hyper-container">
        <div class="h-flash-banner">
            <div class="h-flash-banner__title">Flash Sale now on!</div>
            <div class="h-countdown" data-countdown="15:11:59:07" aria-label="Flash sale countdown">
                <span data-cd-days>15</span><i>:</i>
                <span data-cd-hours>11</span><i>:</i>
                <span data-cd-mins>59</span><i>:</i>
                <span data-cd-secs>07</span>
            </div>
            <div class="h-flash-banner__copy">Save on modern table office, best sellers + more</div>
            <button type="button" class="h-btn h-btn--dark" data-copy-code="FLASH30">Use Code: FLASH30</button>
        </div>
    </div>
</section>

<!-- 5. 4-Column Featured Showcase Cards -->
<section class="h-section h-reveal">
    <div class="hyper-container">
        <div class="h-showcase-grid">
            @foreach([
                ['Danish Design', 'Material Natural', 'promo-grid-chair.webp', 'grid-chair-frame', 'Grid Chair Frame', '$309.00', 'promo-grid-chair.webp'],
                ['Cotton Collection', 'Authority Design', 'promo-brass-candle.webp', 'lunara-brass-candle-holder', 'Lunara Brass Candle Holder', '$27.00', 'promo-brass-candle.webp'],
                ['Minimalism Style', 'Steels Lighting', 'promo-steel-lamp.webp', 'sculpt-table-lamp', 'Sculpt Table Lamp', '$415.00', 'promo-steel-lamp.webp'],
                ['Danish Design', 'Nightstand', 'promo-rattan-nightstand.webp', 'pixel-rattan-sideboard', 'Pixel Rattan Sideboard', '$85.00', 'prod-pixel-sideboard.webp'],
            ] as [$tag, $title, $bgImg, $slug, $prodName, $price, $thumb])
                <article class="h-showcase-card">
                    <img class="h-showcase-card__bg" src="{{ $asset($bgImg) }}" alt="{{ $title }}" loading="lazy">
                    <div class="h-showcase-card__content">
                        <span>{{ $tag }}</span>
                        <h3>{{ $title }}</h3>
                    </div>
                    <div class="h-showcase-card__bar">
                        <img src="{{ $asset($thumb) }}" alt="{{ $prodName }}" loading="lazy">
                        <div class="h-showcase-card__bar-meta">
                            <b>{{ $prodName }}</b>
                            <small>{{ $price }}</small>
                        </div>
                        <a class="h-btn h-btn--light h-btn--sm" href="{{ route('hyper.product', $slug) }}">Shop</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 6. Shop By Categories -->
<section class="h-section h-reveal">
    <div class="hyper-container">
        <div class="h-section-head">
            <h2>Shop By Categories</h2>
            <a class="h-text-link" href="{{ route('hyper.collections') }}">Shop All Products ›</a>
        </div>
        <div class="h-category-grid">
            @foreach($categories as $cat)
                <a class="h-category-box" href="{{ route('hyper.collection', $cat['slug']) }}">
                    @if($cat['is_sale'])
                        <div class="h-category-box__circle h-category-box__circle--sale">Sale</div>
                    @else
                        <div class="h-category-box__circle">
                            <img src="{{ $asset($cat['image']) }}" alt="{{ $cat['title'] }}" loading="lazy">
                        </div>
                    @endif
                    <span>{{ $cat['title'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 7. Featured Collections Interactive Split -->
<section class="h-section h-reveal" data-collection-tabs>
    <div class="hyper-container">
        <div class="h-featured-split">
            <div>
                <p style="font-size:1.4rem;font-weight:700;margin-bottom:0.6rem">Featured Collections</p>
                <div class="h-collection-tabs-list">
                    <button type="button" class="h-collection-tab-btn is-active" data-col-tab="0">Heritage Living</button>
                    <button type="button" class="h-collection-tab-btn" data-col-tab="1">The Haven Collection</button>
                    <button type="button" class="h-collection-tab-btn" data-col-tab="2">Solace Series</button>
                </div>

                @foreach([
                    [
                        'slug' => 'heritage-living',
                        'desc' => 'With a shape inspired by the bollards used to secure vessels to a jetty',
                        'thumbs' => ['plush-long-bench', 'espresso-leather-armchair', 'arc-chair', 'cross-chair-heritage'],
                        'hero' => 'lookbook-haven-sofa.webp',
                    ],
                    [
                        'slug' => 'the-haven-collection',
                        'desc' => 'Soft, grounded proportions crafted in solid timber and tactile boucle.',
                        'thumbs' => ['ray-sofa-basic', 'loop-sofa-armrest', 'beam-stool', 'rio-ottoman'],
                        'hero' => 'hero-spoke-sofa.webp',
                    ],
                    [
                        'slug' => 'solace-series',
                        'desc' => 'Warm ash, travertine silhouettes, and quiet sculptural accents.',
                        'thumbs' => ['cross-table-bark', 'atella-moon-vase', 'kura-table-lamp', 'sola-wood-bowl'],
                        'hero' => 'lookbook-terracotta-arch.webp',
                    ],
                ] as $idx => $col)
                    <div class="h-collection-tab-panel {{ $idx === 0 ? 'is-active' : '' }}" data-col-panel="{{ $idx }}" data-hero-src="{{ $asset($col['hero']) }}">
                        <div class="h-mini-thumbs">
                            @foreach($col['thumbs'] as $pSlug)
                                @if(isset($products[$pSlug]))
                                    <a class="h-mini-thumb" href="{{ route('hyper.product', $pSlug) }}" title="{{ $products[$pSlug]['title'] }}">
                                        <img src="{{ $asset($products[$pSlug]['images'][0]) }}" alt="{{ $products[$pSlug]['title'] }}" loading="lazy">
                                    </a>
                                @endif
                            @endforeach
                        </div>
                        <p class="h-collection-desc">{{ $col['desc'] }}</p>
                        <a class="h-btn h-btn--dark" href="{{ route('hyper.collection', $col['slug']) }}">Shop Collection</a>
                    </div>
                @endforeach
            </div>

            <div class="h-featured-split__media">
                <img src="{{ $asset('lookbook-haven-sofa.webp') }}" alt="Featured Collection Editorial View" data-col-hero loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- 8. Our Favorite Products Split Carousel -->
<section class="h-section--tight h-reveal" aria-label="Our Favorite Products">
    <div class="h-fav-wrap" data-fav-slider>
        <div class="h-fav-track" data-fav-track>
            @foreach([
                [
                    'bg' => 'hero-dining-kitchen.webp',
                    'slug' => 'turn-chair-vivid',
                    'quote' => '“All products are authentic and imported from the country of origin.”',
                    'author' => 'Jenny Wilson',
                    'location' => 'New Mexico',
                    'tone' => 'lavender',
                ],
                [
                    'bg' => 'lookbook-terracotta-arch.webp',
                    'slug' => 'swivel-table',
                    'quote' => '“Timeless oak grain and effortless lines that anchor our entire dining space.”',
                    'author' => 'Julie Mathers',
                    'location' => 'Australia',
                    'tone' => 'blush',
                ],
                [
                    'bg' => 'hero-spoke-sofa.webp',
                    'slug' => 'cross-chair-heritage',
                    'quote' => '“Every joinery detail feels deliberate—comfortable from morning coffee to late dinner.”',
                    'author' => 'John Doe',
                    'location' => 'New York',
                    'tone' => 'mint',
                ],
            ] as $i => $fav)
                <div class="h-fav-slide">
                    <div class="h-fav-slide__left">
                        <img class="h-fav-slide__bg" src="{{ $asset($fav['bg']) }}" alt="Favorite interior" loading="lazy">
                        @if(isset($products[$fav['slug']]))
                            <div class="h-fav-float-card">
                                @include('hyper.partials.product-card', ['product' => $products[$fav['slug']]])
                            </div>
                        @endif
                    </div>
                    <div class="h-fav-slide__right h-fav-slide__right--{{ $fav['tone'] }}">
                        <div class="h-fav-label">Our Favorite Products</div>
                        <div>
                            <blockquote class="h-fav-quote">{{ $fav['quote'] }}</blockquote>
                            <div class="h-fav-author">
                                <b>{{ $fav['author'] }}</b>
                                <span>{{ $fav['location'] }}</span>
                            </div>
                        </div>
                        <div class="h-fav-pager">
                            <button type="button" data-fav-prev aria-label="Previous favorite">‹</button>
                            <span>{{ $i + 1 }} / 3</span>
                            <button type="button" data-fav-next aria-label="Next favorite">›</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 9. Get Inspired by Spaces Lookbook -->
<section class="h-section h-reveal" data-carousel-wrap>
    <div class="hyper-container">
        <div class="h-section-head">
            <h2>Get Inspired by Spaces</h2>
        </div>

        <div class="h-lookbook-track" data-carousel-track>
            @foreach($lookbooks as $idx => $lb)
                <article class="h-lookbook-card">
                    <img src="{{ $asset($lb['image']) }}" alt="{{ $lb['title'] }}" loading="lazy">
                    <button type="button" class="h-lookbook-tag" data-open-lookbook="{{ $idx }}" aria-label="View {{ $lb['count'] }} tagged products in {{ $lb['title'] }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>
                        <span>{{ $lb['count'] }}</span>
                    </button>
                </article>
            @endforeach
        </div>

        <div class="h-carousel-footer">
            <div class="h-progress-rail"><div class="h-progress-fill" data-carousel-progress></div></div>
            <div class="h-carousel-nav">
                <button type="button" class="h-circle-arrow" data-carousel-prev aria-label="Previous space">‹</button>
                <button type="button" class="h-circle-arrow" data-carousel-next aria-label="Next space">›</button>
            </div>
        </div>
    </div>
</section>

<!-- 10. 2-Column Pastel Promo Banners -->
<section class="h-section--tight h-reveal">
    <div class="hyper-container">
        <div class="h-pastel-grid">
            <article class="h-pastel-banner h-pastel-banner--blush">
                <div class="h-pastel-banner__body">
                    <span class="h-pastel-banner__tag h-pastel-banner__tag--lime">Save 40%</span>
                    <h3>Turn Chairs</h3>
                    <p>Elevate your space with 40% off our timeless designs!</p>
                    <a class="h-btn h-btn--dark h-btn--sm" href="{{ route('hyper.collection', 'turn-chairs') }}">Shop Now</a>
                </div>
                <img class="h-pastel-banner__img" src="{{ $asset('prod-turn-chair-red.webp') }}" alt="Turn Chairs" loading="lazy">
            </article>

            <article class="h-pastel-banner h-pastel-banner--mint">
                <div class="h-pastel-banner__body">
                    <span class="h-pastel-banner__tag h-pastel-banner__tag--red">Save 30%</span>
                    <h3>Cross Chairs</h3>
                    <p>Get 30% off elegant, timeless seating—don’t miss out!</p>
                    <a class="h-btn h-btn--dark h-btn--sm" href="{{ route('hyper.collection', 'cross-chairs') }}">Shop Now</a>
                </div>
                <img class="h-pastel-banner__img" src="{{ $asset('prod-arc-chair-black.webp') }}" alt="Cross Chairs" loading="lazy">
            </article>
        </div>
    </div>
</section>

<!-- 11. Category Pill Strip -->
<section class="h-section--tight h-reveal">
    <div class="hyper-container">
        <div class="h-pill-strip">
            @foreach([
                ['Living Room', 'living-room', 'prod-cross-chair.webp'],
                ['Planters', 'outdoor', 'prod-botani-plant.webp'],
                ['Gravel Rug', 'accessories', 'prod-sola-bowl.webp'],
                ['Table Mirror', 'accessories', 'prod-moon-vase.webp'],
                ['Table Wears', 'dining-kitchen-v2', 'prod-grind-vessel.webp'],
                ['Dining Decor', 'dining-kitchen-v2', 'promo-brass-candle.webp'],
                ['Ray Table Lamp', 'lighting', 'prod-kura-lamp.webp'],
                ['Chairs', 'chairs', 'prod-sand-armchair.webp'],
            ] as [$label, $slug, $img])
                <a class="h-icon-pill" href="{{ route('hyper.collection', $slug) }}">
                    <img src="{{ $asset($img) }}" alt="{{ $label }}" loading="lazy">
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 12. Shop Our Offers -->
<section class="h-section h-reveal" data-carousel-wrap>
    <div class="hyper-container">
        <div class="h-section-head">
            <div>
                <h2>Shop Our Offers</h2>
                <p>Save up to 35% on signature furniture and home objects.</p>
            </div>
            <a class="h-text-link" href="{{ route('hyper.collection', 'sale-items-v2') }}">Shop All Products ›</a>
        </div>

        <div class="h-carousel-track" data-carousel-track>
            @foreach($offerProducts as $prod)
                @include('hyper.partials.product-card', ['product' => $prod])
            @endforeach
        </div>

        <div class="h-carousel-footer">
            <div class="h-progress-rail"><div class="h-progress-fill" data-carousel-progress></div></div>
            <div class="h-carousel-nav">
                <button type="button" class="h-circle-arrow" data-carousel-prev aria-label="Previous offer">‹</button>
                <button type="button" class="h-circle-arrow" data-carousel-next aria-label="Next offer">›</button>
            </div>
        </div>
    </div>
</section>

<!-- 13. Meet Our Team Split -->
<section class="h-section h-reveal">
    <div class="hyper-container">
        <div class="h-team-split">
            <div class="h-team-media">
                <img src="{{ $asset('team-studio.webp') }}" alt="Hyper Garace Design Team" loading="lazy">
                <svg class="h-team-stamp" viewBox="0 0 120 120" aria-hidden="true">
                    <defs>
                        <path id="stampCircle" d="M 60, 60 m -44, 0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0"/>
                    </defs>
                    <circle cx="60" cy="60" r="56" fill="rgba(255,255,255,0.88)"/>
                    <text font-size="8.2" font-weight="700" fill="#1d349a" letter-spacing="1.0">
                        <textPath href="#stampCircle">GARACE • WHERE DESIGN MEETS FUNCTION • </textPath>
                    </text>
                    <circle cx="60" cy="60" r="10" fill="#1d349a"/>
                </svg>
            </div>

            <div class="h-team-copy">
                <div class="h-team-copy__tag">Meet Our Team</div>
                <h2>The creative minds behind our studio</h2>
                <p>We’re passionate about minimalism and craftsmanship. Our designers work closely with Nordic workshops to shape honest furniture that endures across generations.</p>

                <div class="h-team-stats">
                    <div class="h-team-stat">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        <span>Produced locally in New York</span>
                    </div>
                    <div class="h-team-stat">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg>
                        <span>4.8 Review Score</span>
                    </div>
                    <div class="h-team-stat">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 20V8a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v12M6 14h12"/></svg>
                        <span>Over 50 Products</span>
                    </div>
                </div>

                <a class="h-btn h-btn--secondary" href="{{ route('hyper.contact') }}">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- 14. Full-Width Testimonials (#F4F691) -->
<section class="h-testimonials h-reveal" aria-label="Client testimonials" data-testimonials>
    <div class="h-testimonials__kicker">What Clients Talk About Us</div>
    <div class="h-testimonials__stage">
        <article class="h-testimonial-item" data-testi-item="0">
            <blockquote>“Every chair arrives like a masterpiece, balanced in weight and authenticity crafted thoughtfully.”</blockquote>
            <b>David Martinez</b>
            <span>Austin, Texas</span>
        </article>
        <article class="h-testimonial-item is-active" data-testi-item="1">
            <blockquote>“The products are artful, fun, have a story just as unique as the designers who made it.”</blockquote>
            <b>Jenny Wilson</b>
            <span>New Mexico</span>
        </article>
        <article class="h-testimonial-item" data-testi-item="2">
            <blockquote>“The best craftsmanship, natural colors and materials in one calm studio collection.”</blockquote>
            <b>Samantha Taylor</b>
            <span>Portland, Oregon</span>
        </article>
    </div>
</section>

<!-- 15. Hot Deals Slider + 2x2 Promo Grid -->
<section class="h-section h-reveal">
    <div class="hyper-container">
        <div class="h-deals-split">
            <div class="h-deals-slider" data-deals-slider>
                <article class="h-deals-slide is-active" data-deals-slide="0">
                    <img src="{{ $asset('promo-dining-croissant.webp') }}" alt="Difference in the Details">
                    <div class="h-deals-slide__content">
                        <span>Dining &amp; Kitchen</span>
                        <h3>Difference in the Details</h3>
                        <p>Highlighting the unique touches that set every piece apart, crafted to elevate your style effortlessly.</p>
                        <a class="h-btn h-btn--light" href="{{ route('hyper.collection', 'dining-kitchen-v2') }}">Shop Now</a>
                    </div>
                </article>
                <article class="h-deals-slide" data-deals-slide="1">
                    <img src="{{ $asset('promo-olive-sofa.webp') }}" alt="The Bow Chairs Under $200">
                    <div class="h-deals-slide__content">
                        <span>Hot Deals</span>
                        <h3>The Bow Chairs Under $200</h3>
                        <p>Curated upholstered and solid timber seating ready for rapid studio dispatch.</p>
                        <a class="h-btn h-btn--light" href="{{ route('hyper.collection', 'bend-chairs') }}">Shop Now</a>
                    </div>
                </article>
                <div class="h-hero-controls">
                    <button type="button" class="h-hero-arrow" data-deals-prev aria-label="Previous deal">‹</button>
                    <div class="h-hero-dots">
                        <button type="button" class="h-hero-dot is-active" data-deals-dot="0" aria-label="Deal 1"></button>
                        <button type="button" class="h-hero-dot" data-deals-dot="1" aria-label="Deal 2"></button>
                    </div>
                    <button type="button" class="h-hero-arrow" data-deals-next aria-label="Next deal">›</button>
                </div>
            </div>

            <div class="h-deals-grid">
                <a class="h-deal-tile" href="{{ route('hyper.collection', 'lighting') }}">
                    <img src="{{ $asset('prod-table-lamp.webp') }}" alt="Select Table Lamps" loading="lazy">
                    <div>
                        <h4>Select Table Lamps</h4>
                        <span>Get up to $100 Off</span>
                    </div>
                </a>
                <a class="h-deal-tile" href="{{ route('hyper.collection', 'lounge-chairs') }}">
                    <img src="{{ $asset('prod-plush-bench.webp') }}" alt="Select Lounge Chairs" loading="lazy">
                    <div>
                        <h4>Select Lounge Chairs</h4>
                        <span>From $200</span>
                    </div>
                </a>
                <a class="h-deal-tile" href="{{ route('hyper.collection', 'tables') }}">
                    <img src="{{ $asset('prod-swivel-table.webp') }}" alt="Select Side tables" loading="lazy">
                    <div>
                        <h4>Select Side tables</h4>
                        <span>Get up to $1,000</span>
                    </div>
                </a>
                <a class="h-deal-tile" href="{{ route('hyper.collection', 'accessories') }}">
                    <img src="{{ $asset('prod-beam-stool.webp') }}" alt="Select Home Decors" loading="lazy">
                    <div>
                        <h4>Select Home Decors</h4>
                        <span>Buy One Get One</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 16. Infinite Text + Thumbnail Marquee -->
<section class="h-marquee" aria-label="Featured seating lines">
    <div class="h-marquee__track">
        @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
            <a class="h-marquee__item" href="{{ route('hyper.collection', 'bend-chairs') }}">
                <span>Bow Chairs</span>
                <img src="{{ $asset('prod-arc-chair-beige.webp') }}" alt="Bow Chairs">
            </a>
            <a class="h-marquee__item" href="{{ route('hyper.collection', 'cross-chairs') }}">
                <span>Cross Chair</span>
                <img src="{{ $asset('prod-cross-chair.webp') }}" alt="Cross Chair">
            </a>
            <a class="h-marquee__item" href="{{ route('hyper.collection', 'lounge-chairs') }}">
                <span>Lounge Chairs</span>
                <img src="{{ $asset('prod-turn-chair-red.webp') }}" alt="Lounge Chairs">
            </a>
        @endfor
    </div>
</section>

<!-- 17. Value Proposition Statement + 4 Lime Pills -->
<section class="h-value-banner h-reveal">
    <div class="hyper-container">
        <h2>This approach resulted in the beautiful structure</h2>
        <div class="h-value-pills">
            <span class="h-value-pill">✓ All Eco-Certified</span>
            <span class="h-value-pill">✓ Product Protection</span>
            <span class="h-value-pill">✓ Make It Yours</span>
            <span class="h-value-pill">✓ Unique Tailored</span>
        </div>
    </div>
</section>

<!-- 18. 4-Column Editorial Features -->
<section class="h-section h-reveal">
    <div class="hyper-container">
        <div class="h-editorial-grid">
            @foreach([
                ['promo-grid-chair.webp', 'Comfortable', 'Ergonomic contours sculpted around natural posture for slow mornings and long gatherings.'],
                ['promo-brass-candle.webp', 'Price transparency', 'Direct-to-studio manufacturing eliminates showroom markups without compromising joinery.'],
                ['lookbook-haven-sofa.webp', 'All eco-certified', 'FSC-certified Nordic hardwoods paired with plant-oil finishes and recycled textiles.'],
                ['lookbook-terracotta-arch.webp', 'Sustainability', 'Modular replaceable parts designed to stay in your home for decades, not seasons.'],
            ] as [$img, $heading, $text])
                <article class="h-editorial-card">
                    <div class="h-editorial-card__img">
                        <img src="{{ $asset($img) }}" alt="{{ $heading }}" loading="lazy">
                    </div>
                    <h3>{{ $heading }}</h3>
                    <p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 19. "We're on Gram" Social Strip (#1D349A) -->
<section class="h-gram" aria-label="Instagram community gallery">
    <h2>We’re on Gram</h2>
    <div class="h-gram-track">
        @for($g = 0; $g < 2; $g++)
            @foreach([
                ['hero-spoke-sofa.webp', 'thisisaaccount', 'T'],
                ['promo-grid-chair.webp', 'furniturelover', 'F'],
                ['hero-dining-kitchen.webp', 'baddyjam', 'B'],
                ['team-studio.webp', 'liamwealthy', 'L'],
                ['lookbook-terracotta-arch.webp', 'nordichome', 'N'],
            ] as [$photo, $handle, $init])
                <a class="h-gram-card" href="{{ route('hyper.blog') }}">
                    <img class="h-gram-card__photo" src="{{ $asset($photo) }}" alt="{{ $handle }} post" loading="lazy">
                    <div class="h-gram-card__foot">
                        <span class="h-gram-card__user">
                            <span class="h-gram-card__avatar">{{ $init }}</span>
                            <span>{{ $handle }}</span>
                        </span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                    </div>
                </a>
            @endforeach
        @endfor
    </div>
    <a class="h-gram__handle" href="{{ route('hyper.blog') }}">@garage_store</a>
</section>
@endsection
