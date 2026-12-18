@extends('precious.layout')

@section('title', 'Adorn Precious — Timeless Jewelry, Modern Elegance')
@section('description', 'Discover fine jewelry crafted with ethically sourced diamonds, luminous pearls, and timeless precious metals at Adorn Precious.')

@section('content')
    {{-- 1. HERO SLIDESHOW --}}
    <section class="pr-hero-section" id="prHeroSection" aria-label="Featured collections">
        <div class="pr-hero-track" id="prHeroTrack">
            @foreach($heroSlides as $idx => $slide)
                <div class="pr-hero-slide {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}">
                    <div class="pr-hero-media">
                        <img src="{{ \App\Support\PreciousCatalog::img($slide['desktop_image']) }}"
                             alt="{{ $slide['heading'] }}"
                             class="pr-hero-img-desk"
                             loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                        <img src="{{ \App\Support\PreciousCatalog::img($slide['mobile_image']) }}"
                             alt="{{ $slide['heading'] }}"
                             class="pr-hero-img-mob"
                             loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                    </div>
                    <div class="pr-hero-overlay"></div>
                    <div class="pr-hero-content">
                        <div class="pr-hero-content-inner" style="max-width: {{ $slide['max_width'] }}">
                            <h2 class="pr-hero-heading">{{ $slide['heading'] }}</h2>
                            <p class="pr-hero-text">{{ $slide['text'] }}</p>
                            <div class="pr-hero-btns">
                                @foreach($slide['buttons'] as $btn)
                                    @php
                                        $btnUrl = isset($btn['collection'])
                                            ? route('precious.collection', $btn['collection'])
                                            : route('precious.' . $btn['route']);
                                    @endphp
                                    <a href="{{ $btnUrl }}" class="pr-btn {{ $btn['style'] === 'outline' ? 'pr-btn-outline-white' : 'pr-btn-primary' }}">
                                        <span>{{ $btn['label'] }}</span>
                                        <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pr-hero-dots" role="tablist" aria-label="Slide pagination">
            @foreach($heroSlides as $idx => $slide)
                <button type="button"
                        class="pr-hero-dot {{ $idx === 0 ? 'is-active' : '' }}"
                        data-hero-goto="{{ $idx }}"
                        aria-label="Go to slide {{ $idx + 1 }}"></button>
            @endforeach
        </div>

        <div class="pr-hero-arrows">
            <button type="button" class="pr-hero-arrow" id="prHeroPrev" aria-label="Previous slide">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button type="button" class="pr-hero-arrow" id="prHeroNext" aria-label="Next slide">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </section>

    {{-- 2. COLLECTION LIST GRID (4 PORTRAIT CARDS) --}}
    <section class="pr-section pr-collection-grid-sec">
        <div class="pr-container">
            <div class="pr-section-head-right">
                <a href="{{ route('precious.collections') }}" class="pr-btn pr-btn-outline-dark">
                    <span>View All</span>
                    <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
            <div class="pr-primary-col-grid">
                @foreach($primaryCollections as $cIdx => $col)
                    <a href="{{ route('precious.collection', $col['slug']) }}" class="pr-primary-col-card pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: {{ $cIdx + 1 }};">
                        <div class="pr-primary-col-media">
                            <img src="{{ \App\Support\PreciousCatalog::img($col['image']) }}" alt="{{ $col['title'] }}" loading="lazy">
                        </div>
                        <div class="pr-primary-col-label">
                            <h3>{{ $col['title'] }}</h3>
                            <span class="pr-col-arrow" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. INTERACTIVE EXPANDING COLLECTION LIST SLIDER --}}
    <section class="pr-section pr-expanding-col-sec">
        <div class="pr-container">
            <div class="pr-section-header-row">
                <h2 class="pr-sec-heading pr-scroll-trigger pr-animate-slide-in">Collection List</h2>
                <a href="{{ route('precious.collections') }}" class="pr-btn pr-btn-outline-dark">
                    <span>View All</span>
                    <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <div class="pr-expanding-slider" id="prExpandingSlider">
                @foreach($expandingCollections as $idx => $ec)
                    <div class="pr-exp-slide {{ $idx === 1 ? 'is-expanded' : '' }}" data-exp-slide="{{ $idx }}">
                        <img src="{{ \App\Support\PreciousCatalog::img($ec['image']) }}" alt="{{ $ec['title'] }}" loading="lazy">
                        <div class="pr-exp-overlay"></div>
                        <div class="pr-exp-info">
                            <p class="pr-exp-eyebrow">{{ $ec['eyebrow'] }}</p>
                            <h3 class="pr-exp-title">{{ $ec['title'] }}</h3>
                            <a href="{{ route('precious.collection', $ec['slug']) }}" class="pr-btn pr-btn-white pr-exp-cta">
                                <span>Shop now</span>
                                <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. COLLECTION TABS PRODUCT CAROUSEL ("Your Are In [New In v]") --}}
    <section class="pr-section pr-collection-tabs-sec" id="prCollectionTabsSec">
        <div class="pr-container">
            <div class="pr-tabs-dropdown-head">
                <p class="pr-tabs-prefix">Your Are In</p>
                <div class="pr-tabs-select-wrap" id="prTabSelectWrap">
                    <button type="button" class="pr-tabs-select-btn" id="prTabSelectBtn" aria-expanded="false">
                        <span id="prActiveTabLabel">New In</span>
                        <svg width="12" height="7" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                            <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="pr-tabs-dropdown-list" role="menu">
                        @foreach($collectionTabs as $key => $tab)
                            <li role="menuitem">
                                <button type="button"
                                        class="pr-tab-opt-btn {{ $loop->first ? 'is-active' : '' }}"
                                        data-col-tab="{{ $key }}"
                                        data-tab-label="{{ $tab['label'] }}">
                                    {{ $tab['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @foreach($collectionTabs as $key => $tab)
                <div class="pr-tab-carousel-panel {{ $loop->first ? 'is-active' : '' }}" data-col-panel="{{ $key }}">
                    <div class="pr-carousel-wrap pr-scroll-trigger pr-animate-slide-in">
                        <button type="button" class="pr-carousel-arrow pr-carousel-prev" data-carousel-prev aria-label="Previous products">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="pr-product-carousel-track" data-carousel-track>
                            @foreach($tab['products'] as $product)
                                <div class="pr-carousel-slide">
                                    @include('precious.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="pr-carousel-arrow pr-carousel-next" data-carousel-next aria-label="Next products">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. EDITORIAL DUAL BANNER ("Diamond That Deserve You") --}}
    <section class="pr-section pr-editorial-dual-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center pr-scroll-trigger pr-animate-slide-in">Diamond That Deserve You</h2>
            <div class="pr-editorial-dual-grid">
                <div class="pr-editorial-card pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: 1;">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Image_3ea2384c-9e6b-4170-9abb-1ad240c2cab4.jpg') }}" alt="Sustainable Journey craftsmanship" loading="lazy">
                    <div class="pr-editorial-overlay"></div>
                    <div class="pr-editorial-info">
                        <h3>Sustainable Journey</h3>
                        <a href="{{ route('precious.about') }}" class="pr-btn pr-btn-outline-white">
                            <span>Explore</span>
                            <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="pr-editorial-card pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: 2;">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Image_1.jpg') }}" alt="Our Promise diamond inspection" loading="lazy">
                    <div class="pr-editorial-overlay"></div>
                    <div class="pr-editorial-info">
                        <h3>Our Promise</h3>
                        <a href="{{ route('precious.about') }}" class="pr-btn pr-btn-outline-white">
                            <span>Explore</span>
                            <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. TABBED SUBCOLLECTION CAROUSEL --}}
    <section class="pr-section pr-subcollection-sec" id="prSubcollectionSec">
        <div class="pr-container">
            <div class="pr-subcol-tabs" role="tablist" aria-label="Jewelry categories">
                @foreach($subcollectionTabs as $key => $tab)
                    <button type="button"
                            class="pr-subcol-tab-btn {{ $loop->first ? 'is-active' : '' }}"
                            data-subcol-tab="{{ $key }}"
                            role="tab"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>

            @foreach($subcollectionTabs as $key => $tab)
                <div class="pr-subcol-panel {{ $loop->first ? 'is-active' : '' }}" data-subcol-panel="{{ $key }}">
                    <div class="pr-carousel-wrap">
                        <button type="button" class="pr-carousel-arrow pr-carousel-prev" data-carousel-prev aria-label="Previous categories">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="pr-subcol-track" data-carousel-track>
                            @foreach($tab['items'] as $item)
                                <a href="{{ route('precious.collection', $item['slug']) }}" class="pr-subcol-card">
                                    <img src="{{ \App\Support\PreciousCatalog::img($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
                                    <div class="pr-subcol-overlay"></div>
                                    <div class="pr-subcol-text">
                                        <h3>{{ $item['title'] }}</h3>
                                        <p>{{ $item['subtitle'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <button type="button" class="pr-carousel-arrow pr-carousel-next" data-carousel-next aria-label="Next categories">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. FEATURED PRODUCT ("Aurora Pearl Necklaces") --}}
    <section class="pr-section pr-featured-product-sec">
        <div class="pr-container">
            <div class="pr-fp-grid">
                <div class="pr-fp-gallery" data-fp-gallery>
                    <div class="pr-fp-main-img">
                        <img src="{{ \App\Support\PreciousCatalog::img($featuredProduct['images'][0]) }}"
                             alt="{{ $featuredProduct['title'] }}"
                             id="prFpMainImage">
                    </div>
                    <div class="pr-fp-thumbs">
                        @foreach($featuredProduct['images'] as $tIdx => $img)
                            <button type="button"
                                    class="pr-fp-thumb {{ $tIdx === 0 ? 'is-active' : '' }}"
                                    data-fp-thumb="{{ \App\Support\PreciousCatalog::img($img) }}"
                                    aria-label="View image {{ $tIdx + 1 }}">
                                <img src="{{ \App\Support\PreciousCatalog::img($img) }}" alt="{{ $featuredProduct['title'] }} thumbnail {{ $tIdx + 1 }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pr-fp-details">
                    <p class="pr-fp-callout">&#10084;&#65039; Over 500+ women love this necklace!&rdquo;</p>
                    <h2 class="pr-fp-title">
                        <a href="{{ route('precious.product', $featuredProduct['slug']) }}">{{ $featuredProduct['title'] }}</a>
                    </h2>
                    <p class="pr-fp-subtitle">A timeless piece crafted with elegance and grace.</p>

                    <div class="pr-fp-price-row">
                        <span class="pr-fp-price" data-price-usd="{{ $featuredProduct['price'] }}">${{ number_format($featuredProduct['price'], 2) }}</span>
                        @if($featuredProduct['compare_at_price'])
                            <s class="pr-fp-compare" data-price-usd="{{ $featuredProduct['compare_at_price'] }}">${{ number_format($featuredProduct['compare_at_price'], 2) }}</s>
                        @endif
                        @if($featuredProduct['discount_pct'] > 0)
                            <span class="pr-fp-badge">{{ $featuredProduct['discount_pct'] }}% OFF</span>
                        @endif
                    </div>

                    <ul class="pr-fp-bullets">
                        <li><span class="pr-check-gold">&#10003;</span> Premium 18K Gold-Plated / Sterling Silver</li>
                        <li><span class="pr-check-gold">&#10003;</span> Adjustable Chain (16"&ndash;18")</li>
                        <li><span class="pr-check-gold">&#10003;</span> Hypoallergenic &amp; Skin-Friendly</li>
                        <li><span class="pr-check-gold">&#10003;</span> Handcrafted with Love</li>
                    </ul>

                    <div class="pr-fp-option-group">
                        <div class="pr-option-label">Size</div>
                        <div class="pr-size-pills" data-size-group>
                            @foreach($featuredProduct['sizes'] as $sIdx => $sz)
                                <button type="button"
                                        class="pr-size-pill {{ $sIdx === 0 ? 'is-active' : '' }}"
                                        data-size-val="{{ $sz }}">{{ $sz }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="pr-fp-option-group">
                        <div class="pr-option-label">Color: <strong id="prFpColorLabel">{{ $featuredProduct['colors'][0]['name'] ?? 'Gold' }}</strong></div>
                        <div class="pr-color-swatches" data-color-group>
                            @foreach($featuredProduct['colors'] as $cIdx => $col)
                                <button type="button"
                                        class="pr-swatch-circle {{ $cIdx === 0 ? 'is-active' : '' }}"
                                        data-color-val="{{ $col['name'] }}"
                                        aria-label="{{ $col['name'] }}"
                                        style="background-image:url('{{ \App\Support\PreciousCatalog::img($col['swatch']) }}'); background-color: {{ $col['hex'] }};">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="pr-fp-option-group">
                        <div class="pr-option-label">Quantity</div>
                        <div class="pr-qty-stepper">
                            <button type="button" data-qty-minus aria-label="Decrease quantity">&minus;</button>
                            <input type="number" id="prFpQty" value="1" min="1" max="20" aria-label="Quantity">
                            <button type="button" data-qty-plus aria-label="Increase quantity">+</button>
                        </div>
                    </div>

                    <div class="pr-fp-actions">
                        <button type="button"
                                class="pr-btn pr-btn-primary pr-btn-full"
                                id="prFpAddToCart"
                                data-product-slug="{{ $featuredProduct['slug'] }}">
                            ADD TO CART
                        </button>
                        <button type="button"
                                class="pr-btn pr-btn-black pr-btn-full"
                                id="prFpBuyNow"
                                data-product-slug="{{ $featuredProduct['slug'] }}">
                            BUY IT NOW
                        </button>
                    </div>

                    <div class="pr-fp-meta-bar">
                        <div class="pr-fp-share">
                            <span>Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('precious.product', $featuredProduct['slug'])) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">FB</a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('precious.product', $featuredProduct['slug'])) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X">X</a>
                            <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(route('precious.product', $featuredProduct['slug'])) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Pinterest">Pin</a>
                        </div>
                        <a href="{{ route('precious.product', $featuredProduct['slug']) }}" class="pr-fp-full-link">
                            View full details &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. IMAGE HOTSPOTS ("Shop the look") --}}
    <section class="pr-hotspots-sec" id="prHotspotsSec">
        <div class="pr-hotspots-bg">
            <img src="{{ \App\Support\PreciousCatalog::img('files/Shop_The_Look_Banner_86ac08e1-1f2f-4b4b-94bd-64f4bd7cd818.png') }}" alt="Shop the look jewelry portrait" loading="lazy">
            <div class="pr-hotspots-overlay"></div>
        </div>

        <button type="button" class="pr-hotspot-dot is-active" style="left: 17%; top: 68%;" data-hotspot-idx="0" aria-label="View Classic Pearl Drop Earrings">
            <span></span>
        </button>
        <button type="button" class="pr-hotspot-dot" style="left: 29%; top: 45%;" data-hotspot-idx="1" aria-label="View Pearl Drop Hoop Earrings">
            <span></span>
        </button>

        <div class="pr-hotspots-container">
            <div class="pr-hotspots-title-col">
                <h2>Shop the look</h2>
            </div>
            <div class="pr-hotspots-card-col">
                @foreach($hotspotProducts as $hIdx => $hp)
                    <div class="pr-hotspot-product {{ $hIdx === 0 ? 'is-active' : '' }}" data-hotspot-card="{{ $hIdx }}">
                        @include('precious.partials.product-card', ['product' => $hp])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. FEATURED COLLECTION ("Our Most Loved Pieces") --}}
    <section class="pr-section pr-loved-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center pr-scroll-trigger pr-animate-slide-in">Our Most Loved Pieces</h2>
            <div class="pr-loved-grid">
                @foreach($lovedProducts as $lp)
                    @include('precious.partials.product-card', ['product' => $lp])
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. COUNTDOWN TIMER BANNER --}}
    <section class="pr-countdown-sec">
        <div class="pr-countdown-bg">
            <img src="{{ \App\Support\PreciousCatalog::img('files/5251814_Necklace_Hands_3840x2160_1.jpg') }}" alt="Exclusive diamond necklace sale" loading="lazy">
            <div class="pr-countdown-overlay"></div>
        </div>
        <div class="pr-countdown-content pr-scroll-trigger pr-animate-slide-in">
            <span class="pr-countdown-eyebrow">LIMITED-TIME DEAL</span>
            <h2 class="pr-countdown-heading">Exclusive Sale - Up to 40% OFF</h2>
            <p class="pr-countdown-sub">Enjoy exclusive savings before they're gone</p>

            <div class="pr-countdown-timer" id="prCountdownTimer" data-target="2027-05-01T00:00:00">
                <div class="pr-cd-box"><span class="pr-cd-num" id="prCdDays">133</span><span class="pr-cd-lbl">DAYS</span></div>
                <span class="pr-cd-sep">:</span>
                <div class="pr-cd-box"><span class="pr-cd-num" id="prCdHrs">11</span><span class="pr-cd-lbl">HRS</span></div>
                <span class="pr-cd-sep">:</span>
                <div class="pr-cd-box"><span class="pr-cd-num" id="prCdMins">01</span><span class="pr-cd-lbl">MINS</span></div>
                <span class="pr-cd-sep">:</span>
                <div class="pr-cd-box"><span class="pr-cd-num" id="prCdSecs">26</span><span class="pr-cd-lbl">SEC</span></div>
            </div>

            <a href="{{ route('precious.collection', 'new-in') }}" class="pr-btn pr-btn-white">
                <span>Shop the Deal</span>
                <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </section>

    {{-- 11. TEXT MARQUEE 1 --}}
    <section class="pr-marquee-sec pr-marquee-text-sec" aria-label="Brand highlights">
        <div class="pr-marquee-track">
            @for($m = 0; $m < 4; $m++)
                <div class="pr-marquee-group">
                    <span class="pr-marquee-item">Handcrafted with Love, Worn with Pride</span>
                    <img src="{{ \App\Support\PreciousCatalog::img('files/star.png') }}" alt="" class="pr-marquee-star" aria-hidden="true">
                    <span class="pr-marquee-item">Discover Our New Collection: Elegant Pieces That Shine</span>
                    <img src="{{ \App\Support\PreciousCatalog::img('files/star.png') }}" alt="" class="pr-marquee-star" aria-hidden="true">
                </div>
            @endfor
        </div>
    </section>

    {{-- 12. EXPLORE DIAMONDS BY SHAPE --}}
    <section class="pr-section pr-shapes-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center pr-scroll-trigger pr-animate-slide-in">Explore Diamonds by Shape</h2>
            <div class="pr-carousel-wrap">
                <button type="button" class="pr-carousel-arrow pr-carousel-prev" data-carousel-prev aria-label="Previous shapes">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="pr-shapes-track" data-carousel-track>
                    @foreach($diamondShapes as $sIdx => $shape)
                        <a href="{{ route('precious.collection', $shape['slug']) }}" class="pr-shape-card pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: {{ $sIdx + 1 }};">
                            <div class="pr-shape-img">
                                <img src="{{ \App\Support\PreciousCatalog::img($shape['image']) }}" alt="{{ $shape['name'] }} diamond shape" loading="lazy">
                            </div>
                            <span>{{ $shape['name'] }}</span>
                        </a>
                    @endforeach
                </div>
                <button type="button" class="pr-carousel-arrow pr-carousel-next" data-carousel-next aria-label="Next shapes">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- 13. VIDEO BACKGROUND BANNER --}}
    <section class="pr-video-banner-sec" aria-label="Jewelry craftsmanship film">
        <video autoplay muted loop playsinline preload="metadata" poster="{{ \App\Support\PreciousCatalog::img('files/preview_images/0c3b286f76274682b79eab34498a0c57.thumbnail.0000000000_1920x.jpg') }}">
            <source src="{{ \App\Support\PreciousCatalog::img('videos/c/vp/0c3b286f76274682b79eab34498a0c57/0c3b286f76274682b79eab34498a0c57.HD-1080p-7.2Mbps-58780456.mp4') }}" type="video/mp4">
        </video>
    </section>

    {{-- 14. MULTI-COLUMN VALUE PROPS --}}
    <section class="pr-multicolumn-sec">
        <div class="pr-container">
            <div class="pr-multicolumn-grid">
                @foreach($valueColumns as $vIdx => $vc)
                    <div class="pr-multicolumn-item pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: {{ $vIdx + 1 }};">
                        <div class="pr-multicolumn-icon">
                            <img src="{{ \App\Support\PreciousCatalog::img($vc['icon']) }}" alt="{{ $vc['title'] }}" loading="lazy">
                        </div>
                        <h3>{{ $vc['title'] }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 15. FAQ SECTION --}}
    <section class="pr-section pr-faq-sec">
        <div class="pr-container">
            <div class="pr-faq-grid">
                <div class="pr-faq-media">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/sensual-woman-face-fashion-beauty-beautiful-girl-model-with-natural-makeup_1.jpg') }}" alt="Model wearing Adorn Precious layered jewelry" loading="lazy">
                </div>

                <div class="pr-faq-content">
                    <span class="pr-faq-eyebrow">FREQUENTLY ASKED QUESTIONS</span>
                    <h2 class="pr-sec-heading">Common Asked Questions</h2>

                    <div class="pr-faq-list" data-accordion-group>
                        @foreach($faqs as $fIdx => $faq)
                            <div class="pr-faq-item {{ $fIdx === 0 ? 'is-open' : '' }}">
                                <button type="button" class="pr-faq-q" aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}">
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="pr-faq-plus" aria-hidden="true"></span>
                                </button>
                                <div class="pr-faq-a">
                                    <div class="pr-faq-a-inner">{!! $faq['a'] !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pr-faq-cta-box">
                        <div>
                            <h3>Still have a questions?</h3>
                            <p>Our jewelry specialists are happy to guide you on sizing, metals, and custom gifting.</p>
                        </div>
                        <a href="{{ route('precious.contact') }}" class="pr-btn pr-btn-outline-white">
                            <span>Contact us Now</span>
                            <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 16. BRAND LOGO MARQUEE 2 --}}
    <section class="pr-marquee-sec pr-marquee-logos-sec" aria-label="Featured jewelry partners">
        <div class="pr-marquee-track">
            @for($m = 0; $m < 4; $m++)
                <div class="pr-marquee-group pr-logo-group">
                    @foreach($brandLogos as $logo)
                        <img src="{{ \App\Support\PreciousCatalog::img($logo) }}" alt="Partner brand logo" class="pr-marquee-brand-logo" loading="lazy">
                    @endforeach
                </div>
            @endfor
        </div>
    </section>

    {{-- 17. PRODUCT VIDEO SLIDER ("Shine with Us") --}}
    <section class="pr-section pr-video-slider-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center pr-scroll-trigger pr-animate-slide-in">Shine with Us</h2>
            <div class="pr-carousel-wrap">
                <button type="button" class="pr-carousel-arrow pr-carousel-prev" data-carousel-prev aria-label="Previous videos">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="pr-video-track" data-carousel-track>
                    @foreach($videoSlides as $vIdx => $vs)
                        @php $vp = $vs['product']; @endphp
                        <div class="pr-video-slide-card pr-scroll-trigger pr-animate-slide-in" data-cascade style="--animation-order: {{ $vIdx + 1 }};">
                            <div class="pr-video-box">
                                <video autoplay muted loop playsinline preload="metadata" poster="{{ \App\Support\PreciousCatalog::img($vs['poster']) }}">
                                    <source src="{{ \App\Support\PreciousCatalog::img($vs['video']) }}" type="video/mp4">
                                </video>
                            </div>
                            <div class="pr-video-product-pill">
                                <a href="{{ route('precious.product', $vp['slug']) }}" class="pr-vp-thumb">
                                    <img src="{{ \App\Support\PreciousCatalog::img($vp['images'][0]) }}" alt="{{ $vp['title'] }}" loading="lazy">
                                </a>
                                <div class="pr-vp-info">
                                    <a href="{{ route('precious.product', $vp['slug']) }}" class="pr-vp-title">{{ $vp['title'] }}</a>
                                    <div class="pr-vp-price">
                                        <span data-price-usd="{{ $vp['price'] }}">${{ number_format($vp['price'], 2) }}</span>
                                        @if($vp['compare_at_price'])
                                            <s data-price-usd="{{ $vp['compare_at_price'] }}">${{ number_format($vp['compare_at_price'], 2) }}</s>
                                        @endif
                                    </div>
                                </div>
                                <button type="button"
                                        class="pr-vp-add"
                                        data-quick-add="{{ $vp['slug'] }}"
                                        aria-label="Quick add {{ $vp['title'] }}">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="pr-carousel-arrow pr-carousel-next" data-carousel-next aria-label="Next videos">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- 18. NEWSLETTER BANNER ("Join Our Inner Circle") --}}
    <section class="pr-newsletter-banner-sec">
        <div class="pr-newsletter-bg">
            <img src="{{ \App\Support\PreciousCatalog::img('files/Background_3.jpg') }}" alt="Join Our Inner Circle luxury ring" loading="lazy">
            <div class="pr-newsletter-overlay"></div>
        </div>
        <div class="pr-container pr-newsletter-content">
            <div class="pr-newsletter-box">
                <h2>Join Our Inner Circle</h2>
                <p>Get exclusive offers &amp; early access to new collections.</p>
                <form class="pr-inner-circle-form" data-newsletter-form novalidate>
                    <input type="text" name="name" placeholder="Enter Your Full Name" aria-label="Full Name">
                    <input type="email" name="email" placeholder="Enter Your Email Address" aria-label="Email Address" required>
                    <button type="submit" class="pr-btn pr-btn-primary">Subscribe Now</button>
                    <p class="pr-form-feedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- 19. SOCIAL IMAGE GALLERY ("#Jewelry – Share Your Shine") --}}
    <section class="pr-section pr-ig-gallery-sec">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center pr-scroll-trigger pr-animate-slide-in">#Jewelry &ndash; Share Your Shine</h2>
            <div class="pr-carousel-wrap">
                <button type="button" class="pr-carousel-arrow pr-carousel-prev" data-carousel-prev aria-label="Previous gallery photos">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="pr-ig-track" data-carousel-track>
                    @foreach($instagramGallery as $igIdx => $ig)
                        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="pr-ig-card pr-scroll-trigger pr-animate-slide-in {{ $igIdx % 2 === 1 ? 'is-staggered' : '' }}" data-cascade style="--animation-order: {{ $igIdx + 1 }};">
                            <img src="{{ \App\Support\PreciousCatalog::img($ig['image']) }}" alt="{{ $ig['alt'] }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
                <button type="button" class="pr-carousel-arrow pr-carousel-next" data-carousel-next aria-label="Next gallery photos">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>

            <div class="pr-ig-follow-wrap">
                <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="pr-btn pr-btn-outline-dark">
                    <span>Follow US</span>
                    <svg class="pr-arrow-ne" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection
