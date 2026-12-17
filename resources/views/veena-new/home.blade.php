@extends('veena-new.layout', ['isHome' => true])

@section('title', 'Veena Theme Fashion — Outfit.')

@section('content')
@php
    $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f);
    $allProducts = \App\Support\VeenaNewCatalog::products();
@endphp

{{-- 1. Hero Slideshow --}}
<section class="vn-hero" aria-label="Featured fashion lookbook">
    <div class="vn-hero__track">
        @foreach ($heroSlides as $idx => $slide)
            <div class="vn-hero__slide {{ $idx === 0 ? 'is-active' : '' }}">
                <img class="vn-hero__img-desktop" src="{{ $img($slide['desktop_image']) }}" alt="{{ $slide['heading'] }}">
                <img class="vn-hero__img-mobile" src="{{ $img($slide['mobile_image']) }}" alt="{{ $slide['heading'] }}">
                <div class="vn-hero__scrim"></div>
                <div class="vn-hero__content-wrap">
                    <div class="page-width">
                        <div class="vn-hero__box">
                            @if ($idx === 0)
                                <h1 class="vn-hero__heading">{{ $slide['heading'] }}</h1>
                            @else
                                <h2 class="vn-hero__heading">{{ $slide['heading'] }}</h2>
                            @endif
                            <p class="vn-hero__desc">{{ $slide['description'] }}</p>
                            <a href="{{ route('veena-new.collection', $slide['collection']) }}" class="vn-btn vn-btn--white">{{ $slide['button_label'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="vn-hero__controls">
            <button type="button" id="vnHeroPrev" class="vn-hero__arrow" aria-label="Previous slide">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="vn-hero__dots">
                @foreach ($heroSlides as $idx => $slide)
                    <button type="button" class="vn-hero__dot {{ $idx === 0 ? 'is-active' : '' }}" aria-label="Go to slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>
            <button type="button" id="vnHeroNext" class="vn-hero__arrow" aria-label="Next slide">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- 2. Centered Rich Text ("Fashion Emerges As A Universal Language") --}}
<section class="vn-richtext">
    <div class="page-width">
        <p class="vn-richtext__caption">Style In Every Wear</p>
        <h2 class="vn-richtext__heading">
            Fashion Emerges As A Universal
            <a href="{{ route('veena-new.collections') }}" class="vn-richtext__highlight">
                @foreach (str_split('Language') as $ch)<span class="letter">{{ $ch }}</span>@endforeach
            </a>
        </h2>
        <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--red">Explore More</a>
    </div>
</section>

{{-- 3. 2-Column Promo Image Banners --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-banner-2col">
            @foreach ($promoBannersTop as $banner)
                <div class="vn-banner-card">
                    <img class="vn-banner-card__bg" src="{{ $img($banner['image']) }}" alt="{{ $banner['heading'] }}" loading="lazy">
                    <div class="vn-banner-card__body">
                        <div class="vn-banner-card__eyebrow">{{ $banner['eyebrow'] }}</div>
                        <h3 class="vn-banner-card__heading">{{ $banner['heading'] }}</h3>
                        <p class="vn-banner-card__desc">{{ $banner['description'] }}</p>
                        <a href="{{ route('veena-new.collection', $banner['collection']) }}" class="vn-btn vn-btn--primary">{{ $banner['button_label'] }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Collection List Carousel ("Signature Style Collection") --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">Signature Style Collection</h2>
            <a href="{{ route('veena-new.collections') }}" class="vn-btn vn-btn--red">View All</a>
        </div>

        <div class="vn-carousel-wrap">
            <div id="vnSigColTrack" class="vn-col-track">
                @foreach ($signatureCollections as $col)
                    <a href="{{ route('veena-new.collection', $col['slug']) }}" class="vn-col-card">
                        <img src="{{ $img($col['image']) }}" alt="{{ $col['title'] }}" loading="lazy">
                        <span class="vn-col-card__title">{{ $col['title'] }}</span>
                    </a>
                @endforeach
            </div>
            <button type="button" class="vn-slider-next" data-carousel-next="vnSigColTrack" aria-label="Next collections">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- 5. Featured Collection with Promo Banner ("Modern Style Collection") --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">Modern Style Collection</h2>
            <a href="{{ route('veena-new.collection', 'mens') }}" class="vn-btn vn-btn--red">See All Products</a>
        </div>

        <div class="vn-modern-grid">
            <div class="vn-modern-banner">
                <img src="{{ $img('b5913d4d_product_banner.jpg') }}" alt="Women's Apparel" loading="lazy">
                <div class="vn-modern-banner__box">
                    <span class="vn-modern-banner__pill">&bull; Women's Apparel</span>
                    <h3 class="vn-modern-banner__title">Exclusive Best &amp; New Arrivals Collection</h3>
                    <a href="{{ route('veena-new.collection', 'womens-shirt') }}" class="vn-btn vn-btn--white vn-btn--sm">Explore</a>
                </div>
            </div>

            <div class="vn-carousel-wrap">
                <div id="vnModernProdTrack" class="vn-modern-track">
                    @foreach ($modernProducts as $product)
                        @include('veena-new.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <button type="button" class="vn-slider-next" data-carousel-next="vnModernProdTrack" aria-label="Next products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- 6. Scrolling Marquee Bar --}}
<section class="vn-marquee" aria-label="Promotional highlights">
    <div class="vn-marquee__track">
        @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
            <div class="vn-marquee__group">
                <div class="vn-marquee__item">
                    <span>Women's Clothing Collection</span>
                    <a href="{{ route('veena-new.collection', 'womens') }}" class="vn-marquee__pill">Explore</a>
                </div>
                <div class="vn-marquee__item">
                    <span>&#9734;</span>
                    <span>New Collection</span>
                    <a href="{{ route('veena-new.collections') }}" class="vn-marquee__pill">Grab This Offer</a>
                </div>
                <div class="vn-marquee__item">
                    <span>Men's Clothing Collection</span>
                    <a href="{{ route('veena-new.collection', 'mens') }}" class="vn-marquee__pill">Explore</a>
                </div>
                <div class="vn-marquee__item">
                    <span>Women's Clothing Collection</span>
                    <a href="{{ route('veena-new.collection', 'womens') }}" class="vn-marquee__pill">Explore</a>
                </div>
                <div class="vn-marquee__item">
                    <span>&#9734;</span>
                    <span>New Collection</span>
                    <a href="{{ route('veena-new.collections') }}" class="vn-marquee__pill">Grab This Offer</a>
                </div>
            </div>
        @endfor
    </div>
</section>

{{-- 7. 2-Column Tall Editorial Banners ("Men's" & "Women's") --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-banner-2col">
            @foreach ($editorialBanners as $banner)
                <div class="vn-banner-card vn-banner-card--tall">
                    <img class="vn-banner-card__bg" src="{{ $img($banner['image']) }}" alt="{{ $banner['pill'] }}" loading="lazy">
                    <div class="vn-banner-card__scrim"></div>
                    <div class="vn-banner-card__body">
                        <span class="vn-banner-card__pill">&bull; {{ $banner['pill'] }}</span>
                        <h3 class="vn-banner-card__heading">{{ $banner['heading'] }}</h3>
                        <a href="{{ route('veena-new.collection', $banner['collection']) }}" class="vn-btn vn-btn--white">{{ $banner['button_label'] }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. Countdown Timer Banner --}}
<section class="vn-countdown-band">
    <div class="page-width">
        <div class="vn-countdown-grid">
            <div class="vn-countdown-copy">
                <h2>Our Women's Clothing Collection.</h2>
                <p>Where fashion meets flair, and every outfit becomes a statement.</p>
                <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--red">View All</a>
            </div>
            <div class="vn-countdown-boxes" aria-label="Sale countdown">
                <div class="vn-cd-box"><span class="vn-cd-box__num" data-cd-days>8</span><span class="vn-cd-box__lbl">Days</span></div>
                <span class="vn-cd-colon">:</span>
                <div class="vn-cd-box"><span class="vn-cd-box__num" data-cd-hours>7</span><span class="vn-cd-box__lbl">Hours</span></div>
                <span class="vn-cd-colon">:</span>
                <div class="vn-cd-box"><span class="vn-cd-box__num" data-cd-mins>36</span><span class="vn-cd-box__lbl">Mins</span></div>
                <span class="vn-cd-colon">:</span>
                <div class="vn-cd-box"><span class="vn-cd-box__num" data-cd-secs>11</span><span class="vn-cd-box__lbl">Sec</span></div>
            </div>
        </div>
    </div>
</section>

{{-- 9. Asymmetric 4-Card Collage with Video --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-collage">
            <div class="vn-collage__video-card">
                <video autoplay muted loop playsinline poster="{{ $img('41718dfd_368d3879023b4093893483918baf2dc0.thumbnail.0000000000.jpg') }}">
                    <source src="{{ \App\Support\VeenaNewCatalog::asset('video/collage.mp4') }}" type="video/mp4">
                </video>
            </div>

            <div class="vn-collage__right">
                <div class="vn-collage__text-card">
                    <h3>Elevate Your Everyday Style</h3>
                    <p>Discover premium essentials designed for comfort, confidence, and timeless appeal. Our collection helps you look sharp wherever the day takes you.</p>
                    <a href="{{ route('veena-new.collections') }}" class="vn-btn vn-btn--outline">Shop Now</a>
                </div>

                <div class="vn-collage__subcards">
                    <div class="vn-collage__img-card">
                        <img src="{{ $img('610b057a_3-35.webp') }}" alt="Layered Comfort" loading="lazy">
                        <div class="vn-collage__img-body">
                            <h3>Layered Comfort</h3>
                            <p>Lightweight outerwear designed for effortless style.</p>
                            <a href="{{ route('veena-new.collection', 'belt-bags') }}" class="vn-btn vn-btn--outline-white vn-btn--sm">Explore Now</a>
                        </div>
                    </div>

                    <div class="vn-collage__img-card">
                        <img src="{{ $img('bfe09caa_2-62.webp') }}" alt="Everyday Carry" loading="lazy">
                        <div class="vn-collage__img-body">
                            <h3>Everyday Carry</h3>
                            <p>Timeless bags that blend everyday function.</p>
                            <a href="{{ route('veena-new.collections') }}" class="vn-btn vn-btn--outline-white vn-btn--sm">View Collection</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 10. Split Offer Banner + Two Product Lists ("Best Collection" / "New Collection") --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-split-offer">
            <div>
                <div class="vn-offer-col__head">
                    <h2>Best Collection</h2>
                    <a href="{{ route('veena-new.collection', 'accessories') }}">View all</a>
                </div>
                @foreach ($bestProducts as $p)
                    <div class="vn-offer-item">
                        <a href="{{ route('veena-new.product', $p['slug']) }}" class="vn-offer-item__img">
                            <img src="{{ $img($p['images'][0] ?? '') }}" alt="{{ $p['title'] }}" loading="lazy">
                        </a>
                        <div class="vn-offer-item__meta">
                            <a href="{{ route('veena-new.product', $p['slug']) }}" class="vn-offer-item__title">{{ $p['title'] }}</a>
                            <div>
                                <span class="vn-price-now">{{ $p['price_varies'] ? 'From ' : '' }}{{ \App\Support\VeenaNewCatalog::formatPrice($p['price']) }}</span>
                                @if ($p['compare_at_price'])
                                    <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($p['compare_at_price']) }}</span>
                                @endif
                            </div>
                        </div>
                        <button type="button" class="vn-offer-item__bag" data-add-to-cart="{{ $p['slug'] }}" aria-label="Add {{ $p['title'] }} to cart">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="vn-offer-center-img">
                <img src="{{ $img('116fe5a1_4_cd7cfd63-895a-460c-a25c-7812b0329b3b.jpg') }}" alt="Curated fashion edit" loading="lazy">
            </div>

            <div>
                <div class="vn-offer-col__head">
                    <h2>New Collection</h2>
                    <a href="{{ route('veena-new.collection', 'jackets') }}">View all</a>
                </div>
                @foreach ($newProducts as $p)
                    <div class="vn-offer-item">
                        <a href="{{ route('veena-new.product', $p['slug']) }}" class="vn-offer-item__img">
                            <img src="{{ $img($p['images'][0] ?? '') }}" alt="{{ $p['title'] }}" loading="lazy">
                        </a>
                        <div class="vn-offer-item__meta">
                            <a href="{{ route('veena-new.product', $p['slug']) }}" class="vn-offer-item__title">{{ $p['title'] }}</a>
                            <div>
                                <span class="vn-price-now">{{ $p['price_varies'] ? 'From ' : '' }}{{ \App\Support\VeenaNewCatalog::formatPrice($p['price']) }}</span>
                                @if ($p['compare_at_price'])
                                    <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($p['compare_at_price']) }}</span>
                                @endif
                            </div>
                        </div>
                        <button type="button" class="vn-offer-item__bag" data-add-to-cart="{{ $p['slug'] }}" aria-label="Add {{ $p['title'] }} to cart">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 11. Service Benefits (Text with Icons) --}}
<section class="vn-benefits-band">
    <div class="page-width">
        <div class="vn-benefits-grid">
            @foreach ($serviceBenefits as $ben)
                <div class="vn-benefit">
                    <div class="vn-benefit__icon">
                        @if ($ben['icon'] === 'deals')
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"><path d="M18 3c3 6 9 9 9 17a9 9 0 1 1-18 0c0-4 2-7.5 4-10 1 2 3 3 3 3S15 7 18 3z" fill="#ff9800"/><circle cx="15" cy="21" r="1.5" fill="#fff"/><circle cx="21" cy="25" r="1.5" fill="#fff"/><path d="M21 19l-6 8" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg>
                        @elseif ($ben['icon'] === 'shipping')
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"><rect x="6" y="6" width="22" height="22" rx="3" fill="#d99b66"/><path d="M14 6v7l3-2 3 2V6" fill="#fff4e6"/><circle cx="26" cy="26" r="6" fill="#4caf50"/><path d="M28 26h-4l1.5-1.5M24 26l1.5 1.5" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @elseif ($ben['icon'] === 'payment')
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"><rect x="10" y="6" width="16" height="12" rx="2" fill="#2bb673"/><rect x="6" y="13" width="24" height="16" rx="3" fill="#2563eb"/><circle cx="23" cy="21" r="3" fill="#fbbf24"/></svg>
                        @else
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"><path d="M7 10a4 4 0 0 1 4-4h14a4 4 0 0 1 4 4v9a4 4 0 0 1-4 4H15l-5 4v-4H11a4 4 0 0 1-4-4v-9z" fill="#ff707a"/><circle cx="14" cy="14.5" r="1.5" fill="#fff"/><circle cx="18" cy="14.5" r="1.5" fill="#fff"/><circle cx="22" cy="14.5" r="1.5" fill="#fff"/></svg>
                        @endif
                    </div>
                    <h2>{{ $ben['title'] }}</h2>
                    <p>{{ $ben['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. 2-Column Lookbook with Interactive Hotspots --}}
<section class="vn-section-pad">
    <div class="page-width">
        <div class="vn-lookbook-grid">
            @foreach ($lookbooks as $lb)
                <div>
                    <div class="vn-lookbook-media">
                        <img src="{{ $img($lb['image']) }}" alt="{{ $lb['heading'] }}" loading="lazy">
                        @foreach ($lb['dots'] as $dIdx => $dot)
                            @php $dp = $allProducts[$dot['slug']] ?? null; @endphp
                            @if ($dp)
                                <div class="vn-hotspot" style="top: {{ $dot['top'] }}; left: {{ $dot['left'] }};">
                                    <button type="button" class="vn-hotspot__dot" aria-label="View {{ $dot['title_override'] ?? $dp['title'] }}"></button>
                                    <a href="{{ route('veena-new.product', $dp['slug']) }}" class="vn-hotspot__card">
                                        <img src="{{ $img($dp['images'][0] ?? '') }}" alt="{{ $dp['title'] }}">
                                        <div>
                                            <div class="vn-hotspot__card-title">{{ $dot['title_override'] ?? $dp['title'] }}</div>
                                            <div class="vn-hotspot__card-price">{{ \App\Support\VeenaNewCatalog::formatPrice($dp['price']) }}</div>
                                        </div>
                                    </a>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="vn-lookbook-info">
                        <h3>{{ $lb['heading'] }}</h3>
                        <p>{{ $lb['description'] }}</p>
                        <a href="{{ route('veena-new.collection', $lb['collection']) }}" class="vn-btn vn-btn--red">{{ $lb['button_label'] }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 13. Brand Logo Bar --}}
<section class="vn-logobar" aria-label="Featured partner brands">
    <div class="page-width">
        <div class="vn-logobar__grid">
            @foreach ($brandLogos as $brand)
                <div class="vn-logobar__item">
                    <img src="{{ $img($brand['image']) }}" alt="{{ $brand['name'] }}" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 14. Full-Width Editorial Banner ("We Believe In The Power Of Fashion") --}}
<section class="vn-full-banner">
    <div class="page-width">
        <div class="vn-full-banner__box">
            <img src="{{ $img('39bb45c2_4-17.webp') }}" alt="We Believe In The Power Of Fashion" loading="lazy">
            <div class="vn-full-banner__content">
                <div class="vn-full-banner__caption">Trending New Arrivals</div>
                <h2 class="vn-full-banner__heading">We Believe In The Power Of Fashion</h2>
                <p class="vn-full-banner__desc">fashion emerges as the universal language that speaks volumes without words.</p>
                <a href="{{ route('veena-new.collection', 'best-selling') }}" class="vn-btn vn-btn--outline-white">Show More</a>
            </div>
        </div>
    </div>
</section>

{{-- 15. Testimonials ("Trusted By Customers") --}}
<section class="vn-testimonials">
    <div class="page-width">
        <h2 class="vn-testimonials__title">Trusted By Customers</h2>
        <div class="vn-carousel-wrap">
            <div id="vnTestiTrack" class="vn-testi-track">
                @foreach ($testimonials as $t)
                    <div class="vn-testi-card">
                        <img class="vn-testi-card__avatar" src="{{ $img($t['avatar']) }}" alt="{{ $t['name'] }}" loading="lazy">
                        <div class="vn-testi-card__name">{{ $t['name'] }}</div>
                        <div class="vn-testi-card__role">{{ $t['role'] }}</div>
                        <p class="vn-testi-card__quote">"{{ $t['quote'] }}"</p>
                    </div>
                @endforeach
            </div>
            <button type="button" class="vn-slider-next" data-carousel-next="vnTestiTrack" aria-label="Next testimonials">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- 16. Featured Blog ("The Style Journal") --}}
<section class="vn-blog-section">
    <div class="page-width">
        <div class="vn-sec-head">
            <h2 class="vn-sec-head__title">The Style Journal</h2>
            <a href="{{ route('veena-new.blog') }}" class="vn-btn vn-btn--red">Read All</a>
        </div>

        <div class="vn-blog-track">
            @foreach (array_slice($articles, 0, 2) as $art)
                <article class="vn-article-card">
                    <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__img">
                        <img src="{{ $img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                    </a>
                    <div class="vn-article-card__body">
                        <div>
                            <div class="vn-article-tags">
                                @foreach ($art['tags'] as $tag)
                                    <a href="{{ route('veena-new.blog.tag', strtolower($tag)) }}">{{ $tag }}</a>
                                @endforeach
                            </div>
                            <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__title">{{ $art['title'] }}</a>
                            <div class="vn-article-card__author">Publish by: {{ $art['author'] }}</div>
                            <p class="vn-article-card__excerpt">{{ $art['excerpt'] }}</p>
                        </div>
                        <div class="vn-article-card__foot">
                            <a href="{{ route('veena-new.article', $art['slug']) }}">Read More</a>
                            <span>{{ $art['date'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 17. Collapsible FAQ Accordion --}}
<section class="vn-faq-section">
    <div class="page-width">
        <h2>Frequently Asked Questions</h2>
        <p class="vn-faq-section__sub">Find answers to the most common questions about orders, shipping, returns, and more.</p>

        <div>
            @foreach ($faqs as $idx => $faq)
                <div class="vn-accordion-item {{ $idx === 0 ? 'is-open' : '' }}">
                    <button type="button" class="vn-accordion-btn">
                        <span>{{ $faq['q'] }}</span>
                        <span class="vn-acc-icon">{{ $idx === 0 ? '−' : '+' }}</span>
                    </button>
                    <div class="vn-accordion-panel">{{ $faq['a'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
