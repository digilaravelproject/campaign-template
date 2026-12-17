@extends('minimal.layout')

@section('title', $product['title'] . ' — Voltix - Minimal')

@section('content')
    @php
        $imgs = $product['images'] ?: ['Rectangle_151016.png'];
    @endphp

    <!-- Above The Fold 3-Column PDP (Left Info, Center Vertical Thumbnails, Right Main Gallery) -->
    <section class="color-scheme-1" style="padding:3.6rem 0 6rem;" data-pdp-root="{{ $product['slug'] }}">
        <div class="container">
            <div class="featured_product_inner has_side_thumbs media_right" style="--fp-side-media-width: 62%; --pdp_radius: 6px; align-items: start; gap: 3rem;">
                <!-- Left Column: Product Info & Purchase Controls -->
                <div class="featured_product_info_wrapper" style="padding: 1rem 2rem 1rem 0;">
                    <div class="featured_product_info_inner">
                        <div class="featured_product_title_wrapper" style="margin-top:0;">
                            <h1 class="h2" style="margin:0;font-size:clamp(2.4rem,2.6vw,3.2rem);">{{ $product['title'] }}</h1>
                        </div>

                        <div class="featured_product_price_wrapper" style="display:flex;align-items:baseline;gap:1rem;">
                            <span class="main_product_regular_price" style="font-size:2rem;" data-money="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</span>
                            @if (!empty($product['compare_at_price']))
                                <s class="main_product_cap" style="color:#82868c;" data-money="{{ $product['compare_at_price'] }}">${{ number_format($product['compare_at_price'], 2) }}</s>
                            @endif
                        </div>
                        <p class="product_page product_tax" style="margin-bottom:1.4rem;">
                            Taxes included. <a href="{{ route('minimal.policy', 'shipping-policy') }}">Shipping</a> calculated at checkout.
                        </p>

                        <div style="display:flex;align-items:center;gap:0.8rem;margin-bottom:1.6rem;">
                            <span style="width:1rem;height:1rem;border-radius:50%;background:#28af3d;box-shadow:0 0 0 4px rgba(40,175,61,0.18);"></span>
                            <span style="font-size:1.35rem;font-weight:600;color:#28af3d;">In stock ({{ $product['stock_count'] }} items in Stock)</span>
                        </div>

                        <!-- Short Description with Read More -->
                        <div class="featured_product_description_wrapper" style="margin:0 0 2rem;">
                            <p class="small-text" style="color:#43474d;margin-bottom:0.6rem;" data-pdp-desc-short>
                                {{ \Illuminate\Support\Str::limit($product['short_desc'], 200) }}
                            </p>
                            <div class="rte hidden" data-pdp-desc-full style="color:#43474d;margin-bottom:0.6rem;">
                                {!! $product['description_html'] !!}
                            </div>
                            <button type="button" data-pdp-read-more style="background:none;border:none;padding:0;font-weight:700;text-decoration:underline;color:#26292c;font-size:1.35rem;">Read More</button>
                        </div>

                        <!-- Color Swatches (if present) -->
                        @if (!empty($product['colors']))
                            <div style="margin-bottom:1.8rem;">
                                <p style="font-size:1.35rem;margin-bottom:0.8rem;">Color: <strong data-pdp-selected-color>{{ $product['colors'][0]['name'] }}</strong></p>
                                <div style="display:flex;gap:0.8rem;flex-wrap:wrap;">
                                    @foreach ($product['colors'] as $cIdx => $swatch)
                                        @php $swImg = $imgs[$cIdx] ?? $imgs[0]; @endphp
                                        <button
                                            type="button"
                                            class="pc_swatch {{ $cIdx === 0 ? 'pc_swatch--active' : '' }}"
                                            data-pdp-color="{{ $swatch['name'] }}"
                                            data-pdp-color-img="{{ \App\Support\MinimalCatalog::img($swImg) }}"
                                            data-pdp-thumb-target="{{ $cIdx }}"
                                            title="{{ $swatch['name'] }}"
                                            style="width:3.4rem;height:3.4rem;border-radius:6px;border:1px solid #cfd3dc;background:{{ $swatch['hex'] }};"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Size Pills -->
                        @if (!empty($product['sizes']))
                            <div style="margin-bottom:1.4rem;">
                                <p style="font-size:1.35rem;margin-bottom:0.8rem;">Size: <strong data-pdp-selected-size>{{ $product['sizes'][0] }}</strong></p>
                                <div style="display:flex;gap:0.8rem;flex-wrap:wrap;">
                                    @foreach ($product['sizes'] as $sIdx => $sz)
                                        <button
                                            type="button"
                                            class="btn_a {{ $sIdx === 0 ? '' : 'btn--secondary' }}"
                                            data-pdp-size="{{ $sz }}"
                                            style="padding:0.7rem 1.5rem;min-width:4.4rem;text-align:center;font-size:1.3rem;"
                                        >{{ $sz }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Size Chart Modal Trigger -->
                        <div style="margin-bottom:2rem;">
                            <button type="button" data-open-size-chart style="background:none;border:none;padding:0;display:inline-flex;align-items:center;gap:0.6rem;color:#26292c;font-size:1.35rem;text-decoration:underline;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="7" width="18" height="10" rx="1"/><path d="M7 7v4M11 7v3M15 7v4M19 7v3"/></svg>
                                <span>Size chart</span>
                            </button>
                        </div>

                        <!-- Quantity + ADD TO CART -->
                        <div style="display:grid;grid-template-columns:13rem 1fr;gap:1.2rem;align-items:stretch;margin-bottom:1.2rem;">
                            <div style="display:flex;align-items:center;justify-content:space-between;background:#f3f3f6;border-radius:6px;padding:0 1rem;">
                                <button type="button" data-pdp-qty-minus aria-label="Decrease quantity" style="width:3.2rem;height:4.6rem;background:none;border:none;font-size:1.8rem;">&minus;</button>
                                <input type="number" value="1" min="1" max="20" data-pdp-qty style="width:4rem;text-align:center;border:none;background:transparent;font-size:1.5rem;font-weight:700;" aria-label="Quantity">
                                <button type="button" data-pdp-qty-plus aria-label="Increase quantity" style="width:3.2rem;height:4.6rem;background:none;border:none;font-size:1.8rem;">+</button>
                            </div>
                            <button type="button" class="btn_a" style="width:100%;text-align:center;padding:1.4rem 2rem;" data-pdp-add="{{ $product['slug'] }}">ADD TO CART</button>
                        </div>

                        <!-- Buy It Now -->
                        <button type="button" data-pdp-buy-now="{{ $product['slug'] }}" style="width:100%;padding:1.35rem 2rem;border-radius:6px;background:#1990c6;border:none;color:#ffffff;font-size:1.45rem;font-weight:700;margin-bottom:2rem;">
                            Buy it now
                        </button>

                        <!-- Payment Methods -->
                        <div style="text-align:center;padding-top:0.8rem;">
                            <p style="font-size:1.25rem;font-weight:700;letter-spacing:.06em;margin-bottom:1rem;">PAYMENT METHOD</p>
                            <div style="display:flex;justify-content:center;gap:0.8rem;flex-wrap:wrap;">
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#1434CB"/><text x="19" y="15.5" text-anchor="middle" fill="#fff" font-size="9" font-weight="800" font-family="sans-serif">VISA</text></svg>
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#222"/><circle cx="15" cy="12" r="6" fill="#EB001B"/><circle cx="23" cy="12" r="6" fill="#F79E1B" fill-opacity="0.88"/></svg>
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#006FCF"/><text x="19" y="15" text-anchor="middle" fill="#fff" font-size="7.5" font-weight="800" font-family="sans-serif">AMEX</text></svg>
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#f3f3f6"/><text x="19" y="15" text-anchor="middle" fill="#003087" font-size="7.5" font-weight="800" font-family="sans-serif">PayPal</text></svg>
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#f3f3f6"/><circle cx="19" cy="12" r="7" fill="none" stroke="#0079BE" stroke-width="2"/></svg>
                                <svg width="38" height="24" viewBox="0 0 38 24"><rect width="38" height="24" rx="4" fill="#f3f3f6"/><text x="19" y="14.5" text-anchor="middle" fill="#FF6000" font-size="6.5" font-weight="800" font-family="sans-serif">DISCOVER</text></svg>
                            </div>
                        </div>

                        <!-- 4 Product Accordions -->
                        <div style="margin-top:2.8rem;border-top:1px solid #e4e6ec;">
                            @foreach ([
                                ['title' => 'DESCRIPTION', 'body' => $product['description_html'] ?: '<p>' . e($product['short_desc']) . '</p>'],
                                ['title' => 'MATERIALS & CARE', 'body' => '<p>Crafted from premium ' . e($product['fabric']) . ' fibers selected for breathability, drape, and longevity. Gentle cold wash or dry clean as indicated on garment care tag.</p>'],
                                ['title' => 'CRAFTSMANSHIP STORY', 'body' => '<p>Designed with architectural proportions and reinforced seams so every piece transitions seamlessly from workdays to weekends.</p>'],
                                ['title' => 'SHIPPING & RETURNS', 'body' => '<p>Complimentary shipping on orders over $399. Hassle-free 30-day returns and size exchanges on unworn items with original tags.</p>'],
                            ] as $acc)
                                <details style="border-bottom:1px solid #e4e6ec;padding:1.4rem 0;">
                                    <summary style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-size:1.4rem;font-weight:700;letter-spacing:.04em;list-style:none;">
                                        <span>{{ $acc['title'] }}</span>
                                        <span style="width:2.8rem;height:2.8rem;border:1px solid #d5d7dc;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;">&#8964;</span>
                                    </summary>
                                    <div class="rte" style="padding-top:1.2rem;color:#4a4e54;">{!! $acc['body'] !!}</div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Center Vertical Thumbnails + Right Large Main Stage -->
                <div class="featured_product_media_wrapper">
                    <div class="product_desktop_media_wrapper fpm_side fpm_side--left">
                        <div class="fpm_side_rail">
                            <div style="display:flex;flex-direction:column;gap:0.9rem;">
                                @foreach ($imgs as $tIdx => $imgName)
                                    <button
                                        type="button"
                                        class="product_desktop_thumb"
                                        data-pdp-thumb="{{ $tIdx }}"
                                        data-pdp-thumb-src="{{ \App\Support\MinimalCatalog::img($imgName) }}"
                                        aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}"
                                        style="padding:0;border:{{ $tIdx === 0 ? '2px solid #26292c' : '1px solid #d7dce4' }};border-radius:6px;overflow:hidden;background:#f3f3f6;aspect-ratio:4/5;"
                                    >
                                        <img src="{{ \App\Support\MinimalCatalog::img($imgName) }}" alt="{{ $product['title'] }} view {{ $tIdx + 1 }}" style="width:100%;height:100%;object-fit:cover;">
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="product_desktop_media_stage" style="position:relative;background:#f3f3f6;border-radius:6px;overflow:hidden;aspect-ratio:4/5;">
                            <img
                                src="{{ \App\Support\MinimalCatalog::img($imgs[0]) }}"
                                alt="{{ $product['title'] }}"
                                data-pdp-main-img
                                data-zoom-trigger
                                style="width:100%;height:100%;object-fit:cover;cursor:zoom-in;"
                            >
                            @if (count($imgs) > 1)
                                <button type="button" data-pdp-prev aria-label="Previous image" style="position:absolute;left:1.4rem;top:50%;transform:translateY(-50%);width:4rem;height:4rem;border-radius:50%;background:rgba(255,255,255,0.9);border:1px solid #d7d9df;display:flex;align-items:center;justify-content:center;">&larr;</button>
                                <button type="button" data-pdp-next aria-label="Next image" style="position:absolute;right:1.4rem;top:50%;transform:translateY(-50%);width:4rem;height:4rem;border-radius:50%;background:rgba(255,255,255,0.9);border:1px solid #d7d9df;display:flex;align-items:center;justify-content:center;">&rarr;</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Strip -->
    <section style="background:#f3f3f6;padding:3rem 0;">
        <div class="container">
            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:2rem;text-align:center;">
                <div>
                    <h3 class="h5" style="margin-bottom:0.4rem;">FREE SHIPPING</h3>
                    <p class="small-text" style="color:#5c6066;">Complimentary shipping on orders above $399</p>
                </div>
                <div>
                    <h3 class="h5" style="margin-bottom:0.4rem;">SECURE CHECKOUT</h3>
                    <p class="small-text" style="color:#5c6066;">Encrypted checkout with major cards &amp; PayPal</p>
                </div>
                <div>
                    <h3 class="h5" style="margin-bottom:0.4rem;">30-DAY RETURNS</h3>
                    <p class="small-text" style="color:#5c6066;">Easy returns and complimentary size exchanges</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Editorial Block: WEAR WITH PURPOSE -->
    <section style="padding:6rem 0;">
        <div class="container">
            <div class="minimal-contact-grid" style="margin:0;align-items:center;">
                <div style="border-radius:8px;overflow:hidden;aspect-ratio:4/3;">
                    <img src="{{ \App\Support\MinimalCatalog::img('Cinematic_Countryside_Tailoring_Duo_81f9be3a-dfd4-4ad6-9d9e-ce3079045a2a.png') }}" alt="Wear With Purpose" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div>
                    <p style="font-size:1.25rem;letter-spacing:.08em;text-transform:uppercase;color:#61676d;margin-bottom:1rem;">DESIGN PHILOSOPHY</p>
                    <h2 class="h2" style="margin-bottom:1.4rem;">WEAR WITH PURPOSE</h2>
                    <p class="small-text" style="color:#4a4e54;margin-bottom:2.2rem;">Every silhouette in our collection is tailored to pair effortlessly across seasons. Thoughtful textures, neutral palettes, and lasting construction ensure each garment earns a permanent place in your wardrobe.</p>
                    <a href="{{ route('minimal.page', 'fabric-and-size-guide') }}" class="btn_a">FABRIC &amp; SIZE GUIDE</a>
                </div>
            </div>
        </div>
    </section>

    <!-- You May Also Like -->
    @if (!empty($related))
        <section class="minimal-pts-edit" style="padding:5rem 0 7rem;background:#ffffff;">
            <div class="container">
                <div class="pts_head_row">
                    <h2 class="pts_heading h2">YOU MAY ALSO LIKE</h2>
                </div>
                <div class="pts_slider">
                    <div class="minimal-hscroll" data-hscroll="pdp-related">
                        @foreach ($related as $rel)
                            <div class="pts_slide_item">
                                @include('minimal.partials.product-card', ['product' => $rel])
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="minimal-progressbar" data-hscroll-bar="pdp-related">
                    <div class="minimal-progressbar-fill"></div>
                </div>
            </div>
        </section>
    @endif

    <!-- Recently Viewed (Populated dynamically via localStorage) -->
    <section class="hidden" data-recently-viewed-section style="padding:0 0 7rem;">
        <div class="container">
            <h2 class="h2" style="margin-bottom:2.8rem;">RECENTLY VIEWED</h2>
            <div class="minimal-coll-grid" data-recently-viewed-grid></div>
        </div>
    </section>

    <!-- Sticky Add To Cart Bar -->
    <div class="minimal-sticky-pdp" data-sticky-pdp>
        <div class="container minimal-sticky-pdp-inner">
            <div class="minimal-sticky-pdp-meta" style="display:flex;align-items:center;gap:1.4rem;">
                <img src="{{ \App\Support\MinimalCatalog::img($imgs[0]) }}" alt="{{ $product['title'] }}" style="width:4.8rem;height:5.8rem;object-fit:cover;border-radius:4px;">
                <div>
                    <div style="font-weight:700;font-size:1.5rem;">{{ $product['title'] }}</div>
                    <div style="font-size:1.35rem;color:#5c6066;" data-money="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</div>
                </div>
            </div>
            <button type="button" class="btn_a" data-pdp-add="{{ $product['slug'] }}">ADD TO CART</button>
        </div>
    </div>

    <!-- Size Chart Modal -->
    <div class="minimal-modal-backdrop" id="size_chart_modal" aria-hidden="true" role="dialog" aria-label="Size Chart">
        <div class="minimal-filter-modal" style="max-width:72rem;">
            <div class="minimal-filter-head">
                <h2>Size Chart (Inches)</h2>
                <button type="button" class="drawer_close_btn" data-close-size-chart aria-label="Close size chart">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="minimal-filter-body rte">
                <table>
                    <thead><tr><th>Size</th><th>Chest / Bust (in)</th><th>Waist (in)</th><th>Hips (in)</th><th>INT</th></tr></thead>
                    <tbody>
                        <tr><td>XS</td><td>32–35</td><td>24–29</td><td>34–35</td><td>XS</td></tr>
                        <tr><td>S</td><td>34–37</td><td>26–31</td><td>36–37</td><td>S</td></tr>
                        <tr><td>M</td><td>36–39</td><td>28–33</td><td>38–39</td><td>M</td></tr>
                        <tr><td>L</td><td>38–41</td><td>30–35</td><td>40–41</td><td>L</td></tr>
                        <tr><td>XL</td><td>40–43</td><td>32–37</td><td>42–43</td><td>XL</td></tr>
                        <tr><td>XXL</td><td>42–46</td><td>34–40</td><td>44–46</td><td>XXL</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
