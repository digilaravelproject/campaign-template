@extends('veena.layout')

@section('title', 'Outfit. — Veena Fashion Store')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $allProducts = \App\Support\VeenaCatalog::products();
    $modernProducts = array_slice(array_values($allProducts), 0, 6);
    $bestCol = array_slice(array_values($allProducts), 0, 3);
    $newCol = array_slice(array_values($allProducts), 3, 3);
    $articles = array_slice(array_values(\App\Support\VeenaCatalog::articles()), 0, 3);
    $faqs = array_slice(\App\Support\VeenaCatalog::faqs(), 0, 5);

    $sigCollections = [
        ['Casual Jackets', '8162ae77329c10cf.webp', 'jackets'],
        ['Summer Hats', '2a7b40cbf02eaa2e.webp', 'accessories'],
        ['Leather Bags', '794360ccd1ed10de.webp', 'bags'],
        ['Formal Shoes', '9158f1a24b1ef837.webp', 'shoes'],
        ["Men's Jacket", 'a48b37478c15dabc.webp', 'men'],
        ['Casual Tees', '6ab1a53858d2857a.webp', 't-shirts'],
    ];
@endphp

{{-- 1. Hero Slider --}}
<section class="veena-hero" aria-label="Featured seasonal lookbook">
    <div class="veena-hero__slides">
        <div class="veena-hero__slide is-active">
            <img src="{{ $a('bfb3bf19cb4df620.jpg') }}" alt="Tailored Autumn Essentials" class="veena-hero__img">
            <div class="veena-hero__scrim"></div>
            <div class="page-width veena-hero__overlay">
                <div class="veena-hero__content">
                    <span class="veena-hero__eyebrow">New Season Arrival</span>
                    <h1 class="veena-hero__title">Crafted For Modern Confidence</h1>
                    <p class="veena-hero__desc">Explore breathable cotton essentials, structured outer layers, and artisanal leather pieces built for daily versatility.</p>
                    <a href="{{ route('veena.collection', 'latest-styles') }}" class="veena-btn veena-btn--white">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="veena-hero__slide">
            <img src="{{ $a('4577c344031c33c7.jpg') }}" alt="Signature Streetwear Layers" class="veena-hero__img" loading="lazy">
            <div class="veena-hero__scrim"></div>
            <div class="page-width veena-hero__overlay">
                <div class="veena-hero__content">
                    <span class="veena-hero__eyebrow">Signature Capsule</span>
                    <h2 class="veena-hero__title">Elevated Utility In Every Silhouette</h2>
                    <p class="veena-hero__desc">Clean architectural tailoring paired with brushed organic fabrics for effortless day-to-evening dressing.</p>
                    <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-btn veena-btn--white">Explore Best Sellers</a>
                </div>
            </div>
        </div>

        <div class="veena-hero__slide">
            <img src="{{ $a('d9d67f2557aafa4e.jpg') }}" alt="Curated Wardrobe Edit" class="veena-hero__img" loading="lazy">
            <div class="veena-hero__scrim"></div>
            <div class="page-width veena-hero__overlay">
                <div class="veena-hero__content">
                    <span class="veena-hero__eyebrow">Limited Drop</span>
                    <h2 class="veena-hero__title">Timeless Form, Contemporary Edge</h2>
                    <p class="veena-hero__desc">Save up to 30% on curated multi-season outerwear, footwear, and tailored separates.</p>
                    <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--white">View All Products</a>
                </div>
            </div>
        </div>
    </div>

    <div class="veena-hero__controls">
        <button type="button" class="veena-hero__arrow" data-hero-prev aria-label="Previous slide">
            <svg width="13" height="13" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </button>
        <div class="veena-hero__dots">
            <button type="button" class="veena-hero__dot is-active" aria-label="Slide 1"></button>
            <button type="button" class="veena-hero__dot" aria-label="Slide 2"></button>
            <button type="button" class="veena-hero__dot" aria-label="Slide 3"></button>
        </div>
        <button type="button" class="veena-hero__arrow" data-hero-next aria-label="Next slide">
            <svg width="13" height="13" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6l-3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </button>
    </div>
</section>

{{-- 2. Editorial Manifesto --}}
<section class="veena-section veena-manifesto" data-reveal>
    <div class="page-width">
        <div class="veena-manifesto__inner">
            <h2 class="veena-manifesto__title">
                Fashion Emerges As A Universal
                <span class="veena-wave-word">
                    Language
                    <svg viewBox="0 0 140 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M2 8.5C28 2 52 2 72 6.5C92 11 116 10 138 3" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                    </svg>
                </span>
            </h2>
            <p class="veena-manifesto__copy">Transcending borders with quiet elegance and honest craftsmanship. Every garment in our studio collection is cut for lasting comfort and everyday expression.</p>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--red">Explore More</a>
        </div>
    </div>
</section>

{{-- 3. Dual Promotional Banners --}}
<section class="veena-section veena-dual-promo" data-reveal>
    <div class="page-width">
        <div class="veena-dual-promo__grid">
            <article class="veena-promo-tile">
                <img src="{{ $a('bc9feb5511d5ef1a.webp') }}" alt="Minimalist Workwear Layers" loading="lazy">
                <div class="veena-promo-tile__body">
                    <span class="veena-promo-tile__tag">Tailored Capsule</span>
                    <h3 class="veena-promo-tile__title">Minimalist Everyday Tailoring</h3>
                    <p class="veena-promo-tile__desc">Refined shirting and relaxed outerwear engineered for comfort from morning commute to late dinner.</p>
                    <a href="{{ route('veena.collection', 'jackets') }}" class="veena-btn veena-btn--dark">Explore Now</a>
                </div>
            </article>

            <article class="veena-promo-tile">
                <img src="{{ $a('f0a55f983c91f9a1.webp') }}" alt="Artisanal Leather Accessories" loading="lazy">
                <div class="veena-promo-tile__body">
                    <span class="veena-promo-tile__tag">Accessories Edit</span>
                    <h3 class="veena-promo-tile__title">Textured Craft &amp; Leather Goods</h3>
                    <p class="veena-promo-tile__desc">Full-grain carryalls, structured headwear, and hand-finished derby silhouettes.</p>
                    <a href="{{ route('veena.collection', 'bags') }}" class="veena-btn veena-btn--dark">Know More</a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 4. Signature Style Collection --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head">
            <div>
                <h2 class="veena-sec-head__title">Signature Style Collection</h2>
                <p class="veena-sec-head__sub">Explore timeless wardrobe categories designed for every season.</p>
            </div>
            <a href="{{ route('veena.collections') }}" class="veena-btn veena-btn--red">View All</a>
        </div>

        <div class="veena-carousel-wrap">
            <button type="button" class="veena-round-arrow veena-round-arrow--prev" data-track-prev="sig-track" aria-label="Previous collections">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 12.5L5.5 8 10 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>

            <div class="veena-sig-track" id="sig-track">
                @foreach ($sigCollections as [$label, $img, $slug])
                    <a href="{{ route('veena.collection', $slug) }}" class="veena-sig-card">
                        <img src="{{ $a($img) }}" alt="{{ $label }}" loading="lazy">
                        <span class="veena-sig-card__label">{{ $label }}</span>
                    </a>
                @endforeach
            </div>

            <button type="button" class="veena-round-arrow veena-round-arrow--next" data-track-next="sig-track" aria-label="Next collections">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- 5. Modern Style Collection --}}
<section class="veena-section" style="padding-top:0;" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head">
            <div>
                <h2 class="veena-sec-head__title">Modern Style Collection</h2>
                <p class="veena-sec-head__sub">Clean silhouettes, tactile fabrics, and instant quick look shopping.</p>
            </div>
            <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--red">See All Products</a>
        </div>

        <div class="veena-modern__grid">
            <a href="{{ route('veena.collection', 'women') }}" class="veena-modern__promo">
                <img src="{{ $a('58c40aff2cc5232f.webp') }}" alt="Women's Apparel" loading="lazy">
                <div class="veena-modern__promo-content">
                    <h3>Women's Apparel</h3>
                    <span class="veena-link-underline" style="color:#fff;">Shop the edit</span>
                </div>
            </a>

            <div class="veena-carousel-wrap">
                <div class="veena-modern__track" id="modern-track">
                    @foreach ($modernProducts as $product)
                        @include('veena.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <button type="button" class="veena-round-arrow veena-round-arrow--next" data-track-next="modern-track" aria-label="Next products">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- 6. Scrolling Promotional Marquee --}}
<div class="veena-marquee" aria-label="Promotional announcements">
    <div class="veena-marquee__track">
        @for ($repeat = 0; $repeat < 2; $repeat++)
            <div class="veena-marquee__group" {{ $repeat === 1 ? 'aria-hidden="true"' : '' }}>
                <span class="veena-marquee__text">USE CODE &lsquo;GET30OFF&rsquo; AT CHECKOUT</span>
                <span class="veena-marquee__pill">GRAB THIS OFFER</span>
                <span class="veena-marquee__text">FREE EXPRESS SHIPPING ABOVE RS. 2,999</span>
                <span class="veena-marquee__pill">EXPLORE</span>
                <span class="veena-marquee__text">CURATED SEASONAL WARDROBE ESSENTIALS</span>
                <span class="veena-marquee__pill">NEW ARRIVALS</span>
            </div>
        @endfor
    </div>
</div>

{{-- 7. Men's & Women's Split Feature Banners --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-gender__grid">
            <article class="veena-gender-card">
                <img src="{{ $a('8e5b2f5eb9c814ca.webp') }}" alt="Men's Apparel Edit" loading="lazy">
                <div class="veena-gender-card__content">
                    <span class="veena-gender-pill">&bull; Men's</span>
                    <h2>Structured Streetwear &amp; Tailoring</h2>
                    <a href="{{ route('veena.collection', 'men') }}" class="veena-btn veena-btn--white">View Insights</a>
                </div>
            </article>

            <article class="veena-gender-card">
                <img src="{{ $a('96ce2b1fdd62b2df.webp') }}" alt="Women's Apparel Edit" loading="lazy">
                <div class="veena-gender-card__content">
                    <span class="veena-gender-pill">&bull; Women's</span>
                    <h2>Effortless Seasonal Layers</h2>
                    <a href="{{ route('veena.collection', 'women') }}" class="veena-btn veena-btn--white">Explore Trends</a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 8. Flash Sale Countdown Banner --}}
<section class="veena-section veena-section--gray" data-reveal>
    <div class="page-width veena-countdown__inner">
        <div class="veena-countdown__copy">
            <span class="veena-countdown__eyebrow">Limited Time Event</span>
            <h2>Seasonal Flash Sale Ends Soon</h2>
            <p>Enjoy up to 30% savings across outerwear, crisp essentials, and handcrafted leather pieces before the timer resets.</p>
            <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-btn veena-btn--red">View All</a>
        </div>

        <div class="veena-timer" aria-label="Sale countdown">
            <div class="veena-timer__box"><span class="veena-timer__num" id="cd-days">14</span><span class="veena-timer__label">Days</span></div>
            <div class="veena-timer__box"><span class="veena-timer__num" id="cd-hours">08</span><span class="veena-timer__label">Hours</span></div>
            <div class="veena-timer__box"><span class="veena-timer__num" id="cd-mins">34</span><span class="veena-timer__label">Mins</span></div>
            <div class="veena-timer__box"><span class="veena-timer__num" id="cd-secs">50</span><span class="veena-timer__label">Secs</span></div>
        </div>
    </div>
</section>

{{-- 9. Asymmetric Video + White Block + 2 Collage Cards --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-collage__grid">
            <div class="veena-collage__video">
                <video autoplay muted loop playsinline poster="{{ $a('b1c27d29296452fd.jpg') }}">
                    <source src="{{ $a('7d7decc33f93ae64.mp4') }}" type="video/mp4">
                </video>
            </div>

            <div class="veena-collage__right">
                <div class="veena-collage__copy">
                    <h2>Elevate Your Everyday Style</h2>
                    <p>Thoughtfully proportioned knitwear, heavyweight denim, and versatile travel carry designed to move seamlessly through every part of your day.</p>
                    <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--outline">Shop Now</a>
                </div>

                <div class="veena-collage__subgrid">
                    <a href="{{ route('veena.collection', 'jackets') }}" class="veena-collage__subcard">
                        <img src="{{ $a('9e958a3b6fd0c3b7.webp') }}" alt="Layered Comfort" loading="lazy">
                        <span>Layered Comfort</span>
                    </a>
                    <a href="{{ route('veena.collection', 'bags') }}" class="veena-collage__subcard">
                        <img src="{{ $a('554a9c56a7ce4b2e.webp') }}" alt="Everyday Carry" loading="lazy">
                        <span>Everyday Carry</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 10. Three-Column Trio: Best Collection | Center Editorial | New Collection --}}
<section class="veena-section veena-trio" data-reveal>
    <div class="page-width">
        <div class="veena-trio__grid">
            <div>
                <h2 class="veena-trio__heading">Best Collection</h2>
                <div class="veena-mini-list">
                    @foreach ($bestCol as $item)
                        <div class="veena-mini-item">
                            <a href="{{ route('veena.product', $item['slug']) }}" class="veena-mini-item__img">
                                <img src="{{ $a($item['images'][0]) }}" alt="{{ $item['title'] }}" loading="lazy">
                            </a>
                            <div>
                                <a href="{{ route('veena.product', $item['slug']) }}" class="veena-mini-item__title">{{ $item['title'] }}</a>
                                <div class="veena-mini-item__price">Rs. {{ number_format($item['price'], 2) }}</div>
                            </div>
                            <button type="button" class="veena-mini-item__btn" data-quick-add="{{ $item['slug'] }}" aria-label="Quick add {{ $item['title'] }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="veena-trio__center">
                <img src="{{ $a('e293eb4df399a6c2.webp') }}" alt="Studio Editorial Portrait" loading="lazy">
            </div>

            <div>
                <h2 class="veena-trio__heading">New Collection</h2>
                <div class="veena-mini-list">
                    @foreach ($newCol as $item)
                        <div class="veena-mini-item">
                            <a href="{{ route('veena.product', $item['slug']) }}" class="veena-mini-item__img">
                                <img src="{{ $a($item['images'][0]) }}" alt="{{ $item['title'] }}" loading="lazy">
                            </a>
                            <div>
                                <a href="{{ route('veena.product', $item['slug']) }}" class="veena-mini-item__title">{{ $item['title'] }}</a>
                                <div class="veena-mini-item__price">Rs. {{ number_format($item['price'], 2) }}</div>
                            </div>
                            <button type="button" class="veena-mini-item__btn" data-quick-add="{{ $item['slug'] }}" aria-label="Quick add {{ $item['title'] }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 11. Trust & Service Highlights --}}
<section class="veena-section veena-section--gray" data-reveal>
    <div class="page-width">
        <div class="veena-trust__grid">
            <div class="veena-trust__item">
                <img src="{{ $a('defc06767d94b0e8.svg') }}" alt="Complimentary Shipping" loading="lazy">
                <h3>Free Express Shipping</h3>
                <p>Complimentary doorstep delivery on every order above Rs. 2,999.</p>
            </div>
            <div class="veena-trust__item">
                <img src="{{ $a('f319e730db3e3eb5.svg') }}" alt="30-Day Easy Returns" loading="lazy">
                <h3>30-Day Easy Returns</h3>
                <p>Hassle-free exchanges and instant store credit within 30 days.</p>
            </div>
            <div class="veena-trust__item">
                <img src="{{ $a('ccab407f83be3207.svg') }}" alt="Dedicated Client Care" loading="lazy">
                <h3>Dedicated Client Care</h3>
                <p>Personal sizing and styling support six days a week.</p>
            </div>
            <div class="veena-trust__item">
                <img src="{{ $a('8d187b8da58c9115.svg') }}" alt="Secured Checkout" loading="lazy">
                <h3>100% Secure Payment</h3>
                <p>256-bit SSL encrypted checkout across cards and wallets.</p>
            </div>
        </div>
    </div>
</section>

{{-- 12. Lookbook Shop the Look w/ Interactive Hotspots --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head veena-sec-head--center">
            <div>
                <h2 class="veena-sec-head__title">Shop The Look</h2>
                <p class="veena-sec-head__sub">Tap any dot to preview and shop featured wardrobe pieces directly.</p>
            </div>
        </div>

        <div class="veena-lookbook__grid">
            <div class="veena-lookbook__card">
                <img src="{{ $a('ea5bd1b33ea94c82.jpg') }}" alt="Look 1 Street Layering" class="veena-lookbook__bg" loading="lazy">
                <button type="button" class="veena-hotspot is-active" style="top: 34%; left: 48%;" data-hotspot="classic-denim-trucker-jacket" aria-label="View Classic Denim Trucker Jacket"></button>
                <button type="button" class="veena-hotspot" style="top: 46%; left: 66%;" data-hotspot="relaxed-fit-pullover-hoodie" aria-label="View Relaxed Fit Pullover Hoodie"></button>
                <div class="veena-hotspot-pop is-open">
                    <img src="{{ $a('hoodie-05.webp') }}" alt="Classic Denim Trucker Jacket">
                    <div class="veena-hotspot-pop__meta">
                        <h4>Classic Denim Trucker Jacket</h4>
                        <span>Rs. 1,499.00</span>
                        <a href="{{ route('veena.product', 'classic-denim-trucker-jacket') }}" class="veena-link-underline">View product</a>
                    </div>
                </div>
            </div>

            <div class="veena-lookbook__card">
                <img src="{{ $a('16bf66cec4724936.jpg') }}" alt="Look 2 Smart Casual Tailoring" class="veena-lookbook__bg" loading="lazy">
                <button type="button" class="veena-hotspot is-active" style="top: 34%; left: 52%;" data-hotspot="clean-cut-office-shirt" aria-label="View Clean Cut Office Shirt"></button>
                <button type="button" class="veena-hotspot" style="top: 52%; left: 68%;" data-hotspot="smart-leather-lace-shoes" aria-label="View Smart Leather Lace Shoes"></button>
                <div class="veena-hotspot-pop is-open">
                    <img src="{{ $a('hoodie-14.webp') }}" alt="Clean Cut Office Shirt">
                    <div class="veena-hotspot-pop__meta">
                        <h4>Clean Cut Office Shirt</h4>
                        <span>Rs. 1,599.00</span>
                        <a href="{{ route('veena.product', 'clean-cut-office-shirt') }}" class="veena-link-underline">View product</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 13. Featured Partner Brand Logos --}}
<section class="veena-section veena-section--gray" style="padding-block:44px;" data-reveal>
    <div class="page-width">
        <div class="veena-logos__grid" aria-label="Featured fashion partners">
            <div class="veena-logo-item">
                <svg viewBox="0 0 130 32" width="120" height="30" fill="currentColor"><text x="65" y="22" text-anchor="middle" font-family="Archivo, sans-serif" font-weight="600" font-size="18" letter-spacing="2">FSTUDIO</text></svg>
            </div>
            <div class="veena-logo-item">
                <svg viewBox="0 0 110 32" width="100" height="30" fill="currentColor"><text x="55" y="23" text-anchor="middle" font-family="Archivo, serif" font-style="italic" font-weight="600" font-size="22">Leeva</text></svg>
            </div>
            <div class="veena-logo-item">
                <svg viewBox="0 0 160 32" width="145" height="30" fill="currentColor"><text x="80" y="21" text-anchor="middle" font-family="DM Sans, sans-serif" font-weight="600" font-size="13" letter-spacing="3">ORCHID FASHION</text></svg>
            </div>
            <div class="veena-logo-item">
                <img src="{{ $a('256dbf0ccf794e59.png') }}" alt="Tulip Co." loading="lazy">
            </div>
            <div class="veena-logo-item">
                <svg viewBox="0 0 110 32" width="100" height="30" fill="currentColor"><text x="55" y="22" text-anchor="middle" font-family="Archivo, sans-serif" font-weight="600" font-size="18" letter-spacing="4">PEARL</text></svg>
            </div>
            <div class="veena-logo-item">
                <img src="{{ $a('d6702f7f57c440c7.png') }}" alt="Clothing Store" loading="lazy">
            </div>
            <div class="veena-logo-item">
                <img src="{{ $a('86929441880aa284.png') }}" alt="Fashion House" loading="lazy">
            </div>
            <div class="veena-logo-item">
                <svg viewBox="0 0 175 32" width="155" height="30" fill="currentColor"><text x="87" y="21" text-anchor="middle" font-family="DM Sans, sans-serif" font-weight="700" font-size="12" letter-spacing="2">MASSIVE DYNAMIC</text></svg>
            </div>
        </div>
    </div>
</section>

{{-- 14. Full-Width Editorial Statement Banner --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-full-banner">
            <img src="{{ $a('4ec67049b07c0645.webp') }}" alt="Autumn Winter Lookbook Story" loading="lazy">
            <div class="veena-full-banner__content">
                <h2>Conscious Craft, Enduring Silhouettes</h2>
                <p>Explore our studio philosophy rooted in breathable natural fibers, clean construction, and seasonless style.</p>
                <a href="{{ route('veena.about') }}" class="veena-btn veena-btn--outline-white">Show More</a>
            </div>
        </div>
    </div>
</section>

{{-- 15. Customer Testimonials (White cards on #f2f2f2, no stars) --}}
<section class="veena-section veena-section--gray" id="testimonials" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head veena-sec-head--center">
            <div>
                <h2 class="veena-sec-head__title">What Our Clients Say</h2>
                <p class="veena-sec-head__sub">Verified notes from customers wearing Outfit. every week.</p>
            </div>
        </div>

        <div class="veena-carousel-wrap">
            <div class="veena-testi-track" id="testi-track">
                <article class="veena-testi-card">
                    <img src="{{ $a('21e9cc86de7c8f4c.jpg') }}" alt="Ananya Verma" loading="lazy">
                    <h3>Ananya Verma</h3>
                    <span class="veena-testi-card__role">Creative Director, Mumbai</span>
                    <p>&ldquo;The cotton twill and brushed fleece weights feel remarkably substantial yet breathable. My denim trucker jacket looks even sharper after six months of wear.&rdquo;</p>
                </article>

                <article class="veena-testi-card">
                    <img src="{{ $a('63ba07534b382334.jpg') }}" alt="Rohan Deshmukh" loading="lazy">
                    <h3>Rohan Deshmukh</h3>
                    <span class="veena-testi-card__role">Architect, Bengaluru</span>
                    <p>&ldquo;Clean proportions with zero loud logos. Ordering two sizes and exchanging through support was effortless, and shipping reached me in two days.&rdquo;</p>
                </article>

                <article class="veena-testi-card">
                    <img src="{{ $a('5e73d9f28d9a6a4c.jpg') }}" alt="Meera Nair" loading="lazy">
                    <h3>Meera Nair</h3>
                    <span class="veena-testi-card__role">Stylist, New Delhi</span>
                    <p>&ldquo;Every staple pairs easily together. The Signature Shoulder Bag has become my daily carry for shoots and meetings alike.&rdquo;</p>
                </article>

                <article class="veena-testi-card">
                    <img src="{{ $a('21e9cc86de7c8f4c.jpg') }}" alt="Kabir Malhotra" loading="lazy">
                    <h3>Kabir Malhotra</h3>
                    <span class="veena-testi-card__role">Product Designer, Pune</span>
                    <p>&ldquo;Thoughtful detailing from collar structure to stitch durability. Truly feels like boutique tailoring at an honest everyday price.&rdquo;</p>
                </article>
            </div>

            <button type="button" class="veena-round-arrow veena-round-arrow--next" data-track-next="testi-track" aria-label="Next testimonials">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</section>

{{-- 16. The Style Journal (Horizontal cards) --}}
<section class="veena-section" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head">
            <div>
                <h2 class="veena-sec-head__title">The Style Journal</h2>
                <p class="veena-sec-head__sub">Notes on capsule wardrobing, textile care, and seasonal proportions.</p>
            </div>
            <a href="{{ route('veena.blog') }}" class="veena-btn veena-btn--red">Read All</a>
        </div>

        <div class="veena-journal__grid">
            @foreach ($articles as $art)
                <article class="veena-journal-card">
                    <a href="{{ route('veena.article', $art['slug']) }}" class="veena-journal-card__img">
                        <img src="{{ $a($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                    </a>
                    <div class="veena-journal-card__body">
                        <div>
                            <div class="veena-journal-card__meta">
                                <span class="veena-journal-card__tag">{{ $art['category'] }}</span>
                                <span class="veena-journal-card__date">{{ $art['date'] }}</span>
                            </div>
                            <h3><a href="{{ route('veena.article', $art['slug']) }}">{{ $art['title'] }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($art['excerpt'], 88) }}</p>
                        </div>
                        <a href="{{ route('veena.article', $art['slug']) }}" class="veena-link-underline">Read More</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 17. Frequently Asked Questions --}}
<section class="veena-section veena-section--gray" data-reveal>
    <div class="page-width">
        <div class="veena-sec-head">
            <div>
                <h2 class="veena-sec-head__title">Frequently Asked Questions</h2>
                <p class="veena-sec-head__sub">Everything you need to know about sizing, shipping, and care.</p>
            </div>
            <a href="{{ route('veena.faqs') }}" class="veena-link-underline">View all FAQs</a>
        </div>

        <div class="veena-faq__list">
            @foreach ($faqs as $idx => [$q, $ans])
                <details class="veena-faq__item" {{ $idx === 0 ? 'open' : '' }}>
                    <summary>
                        <span>{{ $q }}</span>
                        <span class="veena-faq__icon" aria-hidden="true"></span>
                    </summary>
                    <div class="veena-faq__answer">{{ $ans }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
