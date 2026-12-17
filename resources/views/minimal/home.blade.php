@extends('minimal.layout')

@section('title', 'Voltix - Minimal')

@section('content')
    {{-- 1. HERO BANNER (3 Slides + Bottom-Left Thumbnail Switcher) --}}
    <section class="shopify-section minimal-hb color-scheme-5" id="HeroBanner">
        <div class="hb">
            <div class="hb_inner" data-parallax-main="false">
                <div class="hb_widget is-draggable" data-hero-slider>
                    <div class="hb_stage">
                        @foreach ($heroSlides as $idx => $slide)
                            <div class="hb_slide {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}">
                                <div class="hb_slide_media">
                                    <picture>
                                        <source media="(max-width: 989px)" srcset="{{ \App\Support\MinimalCatalog::img($slide['mobile_image']) }}">
                                        <img src="{{ \App\Support\MinimalCatalog::img($slide['desktop_image']) }}" alt="{{ $slide['alt'] }}" {{ $idx === 0 ? 'fetchpriority=high' : 'loading=lazy' }}>
                                    </picture>
                                </div>
                                <div class="hb_overlay hb_pos-middle-left hb_mpos-bottom hb_clear-bottom">
                                    <div class="hb_content hb_align-left">
                                        @if ($idx === 0)
                                            <h1 class="hb_heading" style="color:#ffffff;">{{ $slide['heading'] }}</h1>
                                        @else
                                            <h2 class="hb_heading" style="color:#ffffff;">{{ $slide['heading'] }}</h2>
                                        @endif
                                        <p class="hb_text" style="color:#ffffff;">{{ $slide['subheading'] }}</p>
                                        <a href="{{ $slide['button_url'] }}" class="btn_a hb_button">{{ $slide['button_label'] }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="hb_widget_panel hb_widget_panel--bottom_left hb_widget_panel--m-left">
                        <ul class="hb_thumbs hb_thumbs--horizontal" role="tablist" aria-label="Hero slides">
                            @foreach ($heroSlides as $idx => $slide)
                                <li class="hb_thumb_item {{ $idx === 0 ? 'is-active' : '' }}" data-hero-thumb="{{ $idx }}">
                                    <button type="button" class="hb_thumb" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" aria-label="Show slide {{ $idx + 1 }}: {{ $slide['heading'] }}">
                                        <img src="{{ \App\Support\MinimalCatalog::img($slide['thumb_image']) }}" alt="{{ $slide['heading'] }}">
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SHOP BY CATEGORY (5-col desktop slider/grid, 20px border radius, dark bottom gradient) --}}
    <section class="shopify-section minimal-cl color-scheme-1">
        <div class="cl cl--bleed">
            <div class="container">
                <div class="cl_head cl_head--left">
                    <h2 class="cl_heading">SHOP BY CATEGORY</h2>
                </div>
                <div class="cl_list_wrap">
                    <div class="cl_grid cl_grid--slider">
                        <div class="minimal-hscroll" data-hscroll="categories">
                            @foreach ($shopCategories as $cat)
                                <div class="cl_card">
                                    <a href="{{ route('minimal.collection', $cat['slug']) }}" class="cl_card_link">
                                        <div class="cl_card_media cl_ratio--portrait">
                                            <img src="{{ \App\Support\MinimalCatalog::img($cat['image']) }}" alt="{{ $cat['label'] }}" loading="lazy">
                                            <div class="cl_overlay">
                                                <span class="cl_overlay_text">{{ $cat['label'] }}<span class="cl_overlay_count">({{ $cat['count'] }})</span></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="minimal-progressbar" data-hscroll-bar="categories">
                        <div class="minimal-progressbar-fill"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. THE STYLE EDIT (BESTSELLERS / JUST IN / SALE) --}}
    <section class="shopify-section pts-section minimal-pts-edit color-scheme-1">
        <div class="pts_wrapper pts--bleed">
            <div class="container">
                <div class="pts_head_row">
                    <div class="pts_header pts_header--left">
                        <h2 class="pts_heading h1 reveal">THE STYLE EDIT</h2>
                    </div>
                    <div class="pts_tablist pts_tablist--right" role="tablist" aria-label="Style Edit Collections">
                        @foreach ($styleEditTabs as $tabName => $tabProducts)
                            <button
                                type="button"
                                class="pts_tab {{ $loop->first ? 'is-active' : '' }}"
                                role="tab"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                data-pts-tab="style-{{ Str::slug($tabName) }}"
                            >{{ $tabName }}</button>
                        @endforeach
                    </div>
                </div>

                @foreach ($styleEditTabs as $tabName => $tabProducts)
                    @php $tabKey = 'style-' . Str::slug($tabName); @endphp
                    <div class="pts_panel" data-pts-panel="{{ $tabKey }}" @if (!$loop->first) hidden @endif>
                        <div class="pts_slider">
                            <div class="minimal-hscroll" data-hscroll="{{ $tabKey }}">
                                @foreach ($tabProducts as $prod)
                                    <div class="pts_slide_item">
                                        @include('minimal.partials.product-card', ['product' => $prod])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="minimal-progressbar" data-hscroll-bar="{{ $tabKey }}">
                            <div class="minimal-progressbar-fill"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. SEASONAL COLLECTIONS SHOWCASE (Full-bleed interactive backdrop + 4 collection links) --}}
    <section class="shopify-section category-showcase-section minimal-cts cts--centered color-scheme-5">
        <div class="cts">
            <div class="cts_widget" data-seasonal-showcase>
                <div class="cts_stage">
                    @foreach ($seasonalShowcase as $idx => $item)
                        <div class="cts_slide {{ $idx === 0 ? 'is-revealed' : '' }}" data-cts-slide="{{ $idx }}">
                            <div class="cts_slide_media">
                                <img src="{{ \App\Support\MinimalCatalog::img($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="cts_scrim"></div>
                <div class="cts_overlay">
                    <div class="container cts_overlay_inner">
                        <h2 class="cts_heading" style="color:#ffffff;">SEASONAL COLLECTIONS</h2>
                        <div class="cts_body">
                            <ul class="cts_nav" role="tablist" aria-label="Seasonal Collections">
                                @foreach ($seasonalShowcase as $idx => $item)
                                    <li>
                                        <a
                                            href="{{ route('minimal.collection', $item['slug']) }}"
                                            class="cts_nav_link {{ $idx === 0 ? 'is-active' : '' }}"
                                            data-cts-trigger="{{ $idx }}"
                                            style="color:#ffffff;"
                                        >
                                            <span class="cts_nav_label">{{ $item['title'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="cts_panels">
                                @foreach ($seasonalShowcase as $idx => $item)
                                    <div class="cts_panel {{ $idx === 0 ? 'is-animating' : '' }}" data-cts-panel="{{ $idx }}" @if ($idx !== 0) hidden @endif>
                                        <div class="cts_text"><p style="color:#ffffff;">{{ $item['description'] }}</p></div>
                                        <a href="{{ route('minimal.collection', $item['slug']) }}" class="btn_a cts_button">{{ $item['cta'] }}</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. EXCLUSIVE SALE EVENTS (3-column photo promo cards with red discount tag) --}}
    <section class="shopify-section minimal-fd color-scheme-1">
        <div class="fd">
            <div class="container">
                <div class="fd_head fd_head--center">
                    <h2 class="fd_heading">EXCLUSIVE SALE EVENTS</h2>
                </div>
                <div class="fd_widget">
                    <div class="fd_grid minimal-fd-grid">
                        @foreach ($saleEvents as $ev)
                            <div class="fd_card">
                                <a href="{{ route('minimal.collection', $ev['slug']) }}" class="fd_card_link">
                                    <div class="fd_card_media">
                                        <img src="{{ \App\Support\MinimalCatalog::img($ev['image']) }}" alt="{{ $ev['title'] }}" loading="lazy">
                                    </div>
                                    <div class="fd_card_scrim"></div>
                                    <div class="fd_overlay fd_overlay--center">
                                        <span class="fd_tag">{{ $ev['tag'] }}</span>
                                        <h3 class="fd_card_heading">{{ $ev['title'] }}</h3>
                                        <p class="fd_card_text">{{ $ev['subtitle'] }}</p>
                                        <span class="fd_card_button fd_card_button-a">{{ $ev['cta'] }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. FEATURED PRODUCT (Pale ice-blue #d3ddea background, Soft Knit Crewneck Sweater) --}}
    <section class="shopify-section minimal-fp-section color-scheme-1">
        <div class="minimal-fp">
            <div class="container">
                <div class="featured_product_inner has_side_thumbs media_right" data-fp-widget="{{ $featuredProduct['slug'] }}">
                    <!-- Left: Info Card -->
                    <div class="featured_product_info_wrapper">
                        <div class="featured_product_info_inner">
                            <div class="featured_product_title_wrapper">
                                <h2 style="margin:0;">{{ $featuredProduct['title'] }}</h2>
                            </div>
                            <div class="featured_product_price_wrapper">
                                <span class="main_product_regular_price" data-money="{{ $featuredProduct['price'] }}">${{ number_format($featuredProduct['price'], 2) }}</span>
                                <p class="product_page product_tax">Taxes included. <a href="{{ route('minimal.policy', 'shipping-policy') }}">Shipping</a> calculated at checkout.</p>
                            </div>
                            <div class="featured_product_inventory_wrapper" style="display:flex;align-items:center;gap:0.8rem;margin:1rem 0 1.4rem;">
                                <span style="width:1rem;height:1rem;border-radius:50%;background:#28af3d;box-shadow:0 0 0 4px rgba(40,175,61,0.2);"></span>
                                <span style="font-size:1.35rem;font-weight:600;color:#28af3d;">In stock ({{ $featuredProduct['stock_count'] }} items in Stock)</span>
                            </div>

                            <!-- Color Swatches -->
                            <div class="featured_product_variant_picker_wrapper">
                                <p style="font-size:1.35rem;margin-bottom:0.8rem;">Color: <strong data-fp-color-label>{{ $featuredProduct['colors'][0]['name'] ?? 'Beige' }}</strong></p>
                                <div style="display:flex;gap:0.8rem;flex-wrap:wrap;">
                                    @foreach ($featuredProduct['colors'] as $cIdx => $swatch)
                                        @php $swImg = $featuredProduct['images'][$cIdx] ?? $featuredProduct['images'][0]; @endphp
                                        <button
                                            type="button"
                                            class="pc_swatch {{ $cIdx === 0 ? 'pc_swatch--active' : '' }}"
                                            data-fp-swatch="{{ $swatch['name'] }}"
                                            data-fp-swatch-img="{{ \App\Support\MinimalCatalog::img($swImg) }}"
                                            data-fp-thumb-idx="{{ $cIdx }}"
                                            title="{{ $swatch['name'] }}"
                                            style="width:3.2rem;height:3.2rem;border-radius:6px;border:1px solid #cfd3dc;background:{{ $swatch['hex'] }};"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="featured_product_description_wrapper">
                                <p class="small-text" style="color:#4a4e54;">{{ \Illuminate\Support\Str::limit($featuredProduct['short_desc'], 240) }}</p>
                            </div>

                            <div class="featured_product_actions_wrapper">
                                <div class="featured_product_add_to_cart_btn_wrapper" style="width:100%;">
                                    <button type="button" class="btn_a" style="width:100%;text-align:center;" data-fp-add="{{ $featuredProduct['slug'] }}">ADD TO CART</button>
                                </div>
                            </div>

                            <div class="featured_product_full_details_wrapper">
                                <div class="fpfd">
                                    <a href="{{ route('minimal.product', $featuredProduct['slug']) }}">
                                        <span>View Full Product Detail</span>
                                        <span class="fpfd_arrow">
                                            <svg viewBox="0 0 24 24" width="18" height="18"><path d="M5 12h14m-6-6l6 6-6 6" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Media + Side Thumbnails -->
                    <div class="featured_product_media_wrapper">
                        <div class="product_desktop_media_wrapper fpm_side fpm_side--left">
                            <div class="fpm_side_rail">
                                <div style="display:flex;flex-direction:column;gap:0.8rem;height:100%;">
                                    @foreach (array_slice($featuredProduct['images'], 0, 5) as $tIdx => $imgName)
                                        <button
                                            type="button"
                                            class="product_desktop_thumb"
                                            data-fp-thumb="{{ $tIdx }}"
                                            data-fp-thumb-src="{{ \App\Support\MinimalCatalog::img($imgName) }}"
                                            aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}"
                                            style="padding:0;border:{{ $tIdx === 0 ? '2px solid #26292c' : '1px solid #d7dce4' }};border-radius:6px;overflow:hidden;background:#f3f3f6;aspect-ratio:4/5;"
                                        >
                                            <img src="{{ \App\Support\MinimalCatalog::img($imgName) }}" alt="{{ $featuredProduct['title'] }} thumb {{ $tIdx + 1 }}" style="width:100%;height:100%;object-fit:cover;">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="product_desktop_media_stage" style="background:#f3f3f6;border-radius:6px;overflow:hidden;aspect-ratio:4/5;">
                                <img src="{{ \App\Support\MinimalCatalog::img($featuredProduct['images'][0]) }}" alt="{{ $featuredProduct['title'] }}" data-fp-main-img style="width:100%;height:100%;object-fit:cover;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. PRICE-FILTER FEATURED COLLECTION (THE STYLE EDIT: UNDER $299 / UNDER $399 / UNDER $599) --}}
    <section class="shopify-section pts-section minimal-pts-price color-scheme-1">
        <div class="pts_wrapper pts--bleed">
            <div class="container">
                <div class="pts_head_row">
                    <div class="pts_header pts_header--left">
                        <h2 class="pts_heading h1 reveal">THE STYLE EDIT</h2>
                    </div>
                    <div class="pts_tablist pts_tablist--right" role="tablist" aria-label="Price Filter Collections">
                        @foreach ($priceEditTabs as $tabName => $tabProducts)
                            <button
                                type="button"
                                class="pts_tab {{ $loop->first ? 'is-active' : '' }}"
                                role="tab"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                data-pts-tab="price-{{ Str::slug($tabName) }}"
                            >{{ $tabName }}</button>
                        @endforeach
                    </div>
                </div>

                @foreach ($priceEditTabs as $tabName => $tabProducts)
                    @php $tabKey = 'price-' . Str::slug($tabName); @endphp
                    <div class="pts_panel" data-pts-panel="{{ $tabKey }}" @if (!$loop->first) hidden @endif>
                        <div class="pts_slider">
                            <div class="minimal-hscroll" data-hscroll="{{ $tabKey }}">
                                @foreach ($tabProducts as $prod)
                                    <div class="pts_slide_item">
                                        @include('minimal.partials.product-card', ['product' => $prod])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="minimal-progressbar" data-hscroll-bar="{{ $tabKey }}">
                            <div class="minimal-progressbar-fill"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FABRIC SCROLLING MARQUEE (Dark Charcoal strip with SVG icons) --}}
    <div class="shopify-section scroll-list-section minimal-sl-fabrics">
        <div class="scroll_list_wrapper color-scheme-4" style="background:#26292c;padding:2.8rem 0;overflow:hidden;">
            <div class="minimal-marquee-track" style="--marquee-speed:28s;">
                @for ($rep = 0; $rep < 2; $rep++)
                    <div class="minimal-marquee-group">
                        @foreach ([
                            ['icon' => 'cotton_1.svg', 'label' => 'COTTON LUXE'],
                            ['icon' => 'towels_1.svg', 'label' => 'LINEN EDIT'],
                            ['icon' => 'clothes_1.svg', 'label' => 'DENIM CLASSICS'],
                            ['icon' => 'Clip_path_group.svg', 'label' => 'WOOL SIGNATURES'],
                            ['icon' => 'silk_1.svg', 'label' => 'SILK SIGNATURES'],
                        ] as $mItem)
                            <div class="scroll_list_item" style="display:inline-flex;align-items:center;gap:1.6rem;padding-right:5.5rem;">
                                <img src="{{ \App\Support\MinimalCatalog::img($mItem['icon']) }}" alt="{{ $mItem['label'] }}" style="width:4.4rem;height:4.4rem;object-fit:contain;filter:brightness(0) invert(1);">
                                <p style="color:#ffffff;font-size:2.2rem;font-weight:700;letter-spacing:.03em;margin:0;">{{ $mItem['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- 9. BUILD YOUR OWN BUNDLE --}}
    <section class="shopify-section bundle-builder-section minimal-bnd color-scheme-1" data-bundle-builder>
        <div class="bnd">
            <div class="container">
                <div class="bnd_layout">
                    <!-- Left Sticky Editorial Card + Progress Panel -->
                    <div class="bnd_left">
                        <div class="bnd_banner">
                            <div class="bnd_banner_media">
                                <div class="bnd_banner_img">
                                    <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_150912.png') }}" alt="Build Your Own Bundle" loading="lazy">
                                </div>
                                <div class="bnd_banner_scrim"></div>
                            </div>
                            <div class="bnd_banner_content bnd_pos--top_left">
                                <h2 class="bnd_heading">BUILD YOUR OWN BUNDLE</h2>
                            </div>
                        </div>

                        <div class="bnd_panel">
                            <div>
                                <p class="bnd_panel_label">Your bundle (<span class="bnd_panel_count" data-bnd-count>0/4</span>)</p>
                                <ul class="bnd_slots" data-bnd-slots>
                                    @for ($s = 0; $s < 4; $s++)
                                        <li class="bnd_slot" data-bnd-slot="{{ $s }}">
                                            <span class="bnd_slot_empty">+</span>
                                        </li>
                                    @endfor
                                </ul>
                            </div>
                            <div class="bnd_panel_divider"></div>
                            <div class="bnd_panel_total">
                                <div>
                                    <p class="bnd_subtotal_label">Subtotal</p>
                                    <p class="bnd_subtotal_value" data-bnd-subtotal>$0.00</p>
                                </div>
                                <button type="button" class="btn_a bnd_submit" data-bnd-add-cart disabled>
                                    <span class="bnd_submit_text">Add to cart</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right 2-Col Selectable Product Grid -->
                    <div class="bnd_right">
                        <ul class="bnd_grid">
                            @foreach ($bundleProducts as $prod)
                                @php
                                    $mainImg = $prod['images'][0] ?? 'Rectangle_151016.png';
                                    $secImg = $prod['images'][1] ?? null;
                                @endphp
                                <li class="bnd_item">
                                    <div class="product_card_wrapper bpc">
                                        <div class="product_card_img {{ $secImg ? 'has_secondary_img' : '' }} ratio" style="--aspect-ratio: 142.85714285714286%; background:#f3f3f6;">
                                            <a href="{{ route('minimal.product', $prod['slug']) }}" class="product_card_img_link">
                                                <img src="{{ \App\Support\MinimalCatalog::img($mainImg) }}" alt="{{ $prod['title'] }}" class="main_pc_image" loading="lazy">
                                                @if ($secImg)
                                                    <img src="{{ \App\Support\MinimalCatalog::img($secImg) }}" alt="{{ $prod['title'] }}" class="secondary_pc_image" loading="lazy">
                                                @endif
                                            </a>
                                            @if ($prod['discount_pct'] > 0)
                                                <div style="position:absolute;top:1rem;left:1rem;z-index:3;">
                                                    <span style="background:#26292c;color:#fff;padding:0.35rem 0.8rem;font-size:1.1rem;font-weight:700;">{{ $prod['discount_pct'] }}% OFF</span>
                                                </div>
                                            @endif
                                            <button type="button" class="bpc_add" data-bnd-pick="{{ $prod['slug'] }}" title="Add {{ $prod['title'] }} to bundle" aria-label="Add {{ $prod['title'] }} to bundle">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                            </button>
                                        </div>
                                        <div class="product_card_info pc_info--left">
                                            <h3 class="small-text" style="margin:0.8rem 0 0.3rem;font-weight:500;">
                                                <a href="{{ route('minimal.product', $prod['slug']) }}" style="color:#26292c;text-decoration:none;">{{ $prod['title'] }}</a>
                                            </h3>
                                            <div style="display:flex;align-items:center;gap:0.8rem;">
                                                <span class="small-text" data-money="{{ $prod['price'] }}">${{ number_format($prod['price'], 2) }}</span>
                                                @if (!empty($prod['compare_at_price']))
                                                    <span class="small-text" style="text-decoration:line-through;color:#82868c;" data-money="{{ $prod['compare_at_price'] }}">${{ number_format($prod['compare_at_price'], 2) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. BENEFITS SCROLLING MARQUEE --}}
    <div class="shopify-section scroll-list-section minimal-sl-benefits">
        <div class="scroll_list_wrapper color-scheme-4" style="background:#26292c;padding:2.4rem 0;overflow:hidden;">
            <div class="minimal-marquee-track" style="--marquee-speed:24s;">
                @for ($rep = 0; $rep < 2; $rep++)
                    <div class="minimal-marquee-group">
                        @foreach ([
                            ['icon' => 'delivery_1_4.svg', 'label' => 'FREE SHIPPING'],
                            ['icon' => 'secured-payment_1_2.svg', 'label' => 'SECURE CHECKOUT'],
                            ['icon' => 'sale-return-icon_1_2.svg', 'label' => '30-DAY RETURNS'],
                            ['icon' => 'g2579_1.svg', 'label' => '24/7 SUPPORT'],
                            ['icon' => 'delivery_1_4.svg', 'label' => 'FREE SHIPPING'],
                            ['icon' => 'secured-payment_1_2.svg', 'label' => 'SECURE CHECKOUT'],
                        ] as $bItem)
                            <div class="scroll_list_item" style="display:inline-flex;align-items:center;gap:1.4rem;padding-right:5.5rem;">
                                <img src="{{ \App\Support\MinimalCatalog::img($bItem['icon']) }}" alt="{{ $bItem['label'] }}" style="width:3.8rem;height:3.8rem;object-fit:contain;filter:brightness(0) invert(1);">
                                <p style="color:#ffffff;font-size:2rem;font-weight:700;letter-spacing:.03em;margin:0;">{{ $bItem['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- 11. SHOP THE LOOK (HOTSPOT with 5 numbered pins) --}}
    <section class="shopify-section minimal-hs color-scheme-1" data-hotspot-section>
        <div class="container hs_container">
            <div class="hs_head hs_head--left">
                <h2 class="hs_heading">SHOP THE LOOK</h2>
            </div>
            <div class="hs_layout">
                <div class="hs_media hs_ratio--landscape is-in-view">
                    <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_771_4.png') }}" alt="Shop The Look" loading="lazy">
                    @foreach ($hotspots as $idx => $hs)
                        <button
                            type="button"
                            class="hs_pin btn-style-square {{ $idx === 0 ? 'is-active' : '' }}"
                            style="left: {{ $hs['left'] }}; top: {{ $hs['top'] }}; --hs-delay: {{ $idx }};"
                            data-hs-pin="{{ $idx }}"
                            aria-label="Hotspot {{ $hs['num'] }}"
                        >
                            <span class="hs_pin_ring"></span>
                            <span class="hs_pin_dot number-count-hs">{{ $hs['num'] }}</span>
                        </button>
                    @endforeach
                </div>

                <ul class="hs_list">
                    @foreach ($hotspots as $idx => $hs)
                        @php $hp = $products[$hs['slug']] ?? null; @endphp
                        @if ($hp)
                            <li class="hs_item {{ $idx === 0 ? 'is-active' : '' }}" data-hs-item="{{ $idx }}">
                                <div class="hs_item_media">
                                    <img src="{{ \App\Support\MinimalCatalog::img($hp['images'][0]) }}" alt="{{ $hp['title'] }}" loading="lazy">
                                </div>
                                <div class="hs_item_info" style="flex:1;min-width:0;">
                                    <h3 class="hs_item_title">
                                        <a href="{{ route('minimal.product', $hp['slug']) }}">{{ $hp['title'] }}</a>
                                    </h3>
                                    <div class="hs_item_price">
                                        <span data-money="{{ $hp['price'] }}">${{ number_format($hp['price'], 2) }}</span>
                                    </div>
                                </div>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 12. LOVED BY OUR CUSTOMERS (TESTIMONIALS) --}}
    <section class="shopify-section minimal-ts color-scheme-1">
        <div class="ts">
            <div class="container">
                <div class="ts_head ts_head--center">
                    <h2 class="ts_heading">LOVED BY OUR CUSTOMERS</h2>
                </div>
                <div class="ts_grid">
                    <div class="minimal-hscroll" data-hscroll="testimonials">
                        @foreach ($testimonials as $tm)
                            @php $tp = $products[$tm['product_slug']] ?? null; @endphp
                            <div class="ts_slide_item">
                                <div class="ts_card" style="background:#ffffff;padding:2.2rem;gap:2rem;">
                                    <div class="ts_card_text">
                                        <div class="ts_rating">
                                            <span class="ts_rating_stars" style="--rating-percent:100%;" aria-label="5 out of 5 stars"></span>
                                        </div>
                                        <div class="ts_quote">
                                            <p>{{ $tm['quote'] }}</p>
                                        </div>
                                        @if ($tp)
                                            <a href="{{ route('minimal.product', $tp['slug']) }}" class="ts_product" style="text-decoration:none;">
                                                <div class="ts_product_media">
                                                    <img src="{{ \App\Support\MinimalCatalog::img($tp['images'][0]) }}" alt="{{ $tp['title'] }}" loading="lazy">
                                                </div>
                                                <div class="ts_product_info">
                                                    <div class="ts_product_title">{{ $tp['title'] }}</div>
                                                    <div class="ts_product_price"><span data-money="{{ $tp['price'] }}">${{ number_format($tp['price'], 2) }}</span></div>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="ts_card_media">
                                        <img src="{{ \App\Support\MinimalCatalog::img($tm['lifestyle_image']) }}" alt="{{ $tm['customer'] }}" loading="lazy">
                                        <div class="ts_customer_badge">
                                            <span class="ts_badge_icon">
                                                <svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="9" fill="#25a539"/><path d="M6 10.5l2.5 2.5 5.5-5.5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </span>
                                            <span class="ts_customer_name">{{ $tm['customer'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="minimal-progressbar" data-hscroll-bar="testimonials">
                    <div class="minimal-progressbar-fill"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 13. THE STYLE JOURNAL --}}
    <section class="shopify-section minimal-spj color-scheme-1" data-journal-showcase>
        <div class="spj">
            <div class="container">
                <h2 class="spj_heading">THE STYLE JOURNAL</h2>

                <!-- Desktop Interactive 3-Column Editorial Stage -->
                <div class="spj_stage" style="height:auto;margin-bottom:2rem;">
                    <div class="spj_widget" style="position:relative;">
                        <ul class="spj_thumbs spj_thumbs-center">
                            @foreach (array_values($articles) as $idx => $art)
                                <li class="spj_thumb_item">
                                    <button type="button" class="spj_thumb {{ $idx === 0 ? 'is-active' : '' }}" data-spj-trigger="{{ $idx }}" aria-label="{{ $art['title'] }}">
                                        <span class="spj_thumb_frame">
                                            <img src="{{ \App\Support\MinimalCatalog::img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                                        </span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="spj_media" style="max-height:62rem;">
                            @foreach (array_values($articles) as $idx => $art)
                                <div class="spj_layer" data-spj-layer="{{ $idx }}" data-state="{{ $idx === 0 ? 'active' : 'next' }}">
                                    <img src="{{ \App\Support\MinimalCatalog::img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                                </div>
                            @endforeach
                        </div>

                        <div class="spj_copy">
                            @foreach (array_values($articles) as $idx => $art)
                                <div class="spj_panel" data-spj-panel="{{ $idx }}" data-state="{{ $idx === 0 ? 'active' : 'next' }}" @if ($idx !== 0) style="opacity:0;pointer-events:none;" @endif>
                                    <div class="spj_mask"><p class="spj_date" data-spj-roll style="--i:0;">{{ $art['date_short'] }}</p></div>
                                    <div class="spj_mask"><h3 class="spj_title" data-spj-roll style="--i:1;">{{ $art['home_title'] }}</h3></div>
                                    <div class="spj_mask"><div class="spj_desc" data-spj-roll style="--i:2;"><p>{{ $art['excerpt'] }}</p></div></div>
                                    <div class="spj_mask spj_mask--button">
                                        <a href="{{ route('minimal.article', ['slug' => 'news', 'article' => $art['slug']]) }}" class="btn_a spj_button" data-spj-roll style="--i:3;">READ ARTICLE</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Mobile Cards -->
                <div class="spj_mobile">
                    <ul class="spj_mobile_track">
                        @foreach ($articles as $art)
                            <li class="spj_mobile_slide">
                                <div class="spj_mobile_card">
                                    <img src="{{ \App\Support\MinimalCatalog::img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                                    <div class="spj_mobile_scrim"></div>
                                    <div class="spj_mobile_content">
                                        <p class="spj_date" style="color:#fff;">{{ $art['date_short'] }}</p>
                                        <h3 class="spj_title spj_title--mobile" style="color:#fff;">{{ $art['home_title'] }}</h3>
                                        <p class="spj_desc spj_desc--mobile" style="color:rgba(255,255,255,0.88);">{{ $art['excerpt'] }}</p>
                                        <a href="{{ route('minimal.article', ['slug' => 'news', 'article' => $art['slug']]) }}" class="btn_a spj_button spj_button--mobile">READ ARTICLE</a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. UGC GALLERY (5-column portrait strip with hover product tag chips + bottom bar) --}}
    <section class="shopify-section ugc-gallery-section minimal-ugc color-scheme-1">
        <div class="ugc ugc--bleed">
            <div class="container">
                <div class="ugc_widget">
                    <ul class="ugc_grid minimal-hscroll" data-hscroll="ugc">
                        @foreach ($ugcCards as $uIdx => $ugc)
                            @php $up = $products[$ugc['slug']] ?? null; @endphp
                            <li class="ugc_item">
                                <div class="ugc_card ugc_ratio--portrait">
                                    <div class="ugc_card_media">
                                        <img src="{{ \App\Support\MinimalCatalog::img($ugc['image']) }}" alt="Community Look {{ $uIdx + 1 }}" loading="lazy">
                                    </div>
                                    @if ($up)
                                        <div class="ugc_products">
                                            <a href="{{ route('minimal.product', $up['slug']) }}" class="ugc_product">
                                                <div class="ugc_product_media">
                                                    <img src="{{ \App\Support\MinimalCatalog::img($up['images'][0]) }}" alt="{{ $up['title'] }}" loading="lazy">
                                                </div>
                                                <div class="ugc_product_info">
                                                    <span class="ugc_product_title">{{ $up['title'] }}</span>
                                                    <span class="ugc_product_price" data-money="{{ $up['price'] }}">${{ number_format($up['price'], 2) }}</span>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="minimal-progressbar" data-hscroll-bar="ugc">
                        <div class="minimal-progressbar-fill"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
